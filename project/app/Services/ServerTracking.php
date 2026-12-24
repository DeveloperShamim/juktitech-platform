<?php

namespace App\Services;

use App\Models\Order;
use App\Support\TrackingConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Server-side event forwarding for Meta Conversions API (v21.0) and GA4
 * Measurement Protocol. Uses matching event_id values with the browser pixel
 * so Meta and GA4 deduplicate each conversion cleanly even when ad-blockers
 * or iOS privacy settings block browser scripts.
 */
class ServerTracking
{
    public const META_API = 'https://graph.facebook.com/v21.0';

    public const GA4_API = 'https://www.google-analytics.com/mp/collect';

    /** Browser events accepted by TrackingEventController and forwarded to Meta CAPI. */
    public const META_BROWSER_EVENTS = ['PageView', 'ViewContent', 'InitiateCheckout', 'Contact', 'Lead'];

    public static function purchaseEventId(Order $order): string
    {
        return 'purchase-'.$order->order_number;
    }

    /** Crawlers and link previews should not pollute ad attribution data. */
    public const BOT_AGENTS = '/bot|crawl|spider|slurp|facebookexternalhit|lighthouse|headless|preview|curl|wget|python|http-client|monitor|pingdom/i';

    public static function isBot(?string $userAgent): bool
    {
        if (! $userAgent) {
            return true;
        }

        return (bool) preg_match(self::BOT_AGENTS, $userAgent);
    }

    public static function context(Request $request): array
    {
        $fbc = (string) $request->cookie('_fbc', '');
        if ($fbc === '' && ($clickId = (string) session('fbclid', '')) !== '') {
            $fbc = 'fb.1.'.((int) session('fbclid_at') ?: (int) (microtime(true) * 1000)).'.'.$clickId;
        }

        return [
            'ip' => (string) $request->ip(),
            'user_agent' => (string) $request->userAgent(),
            'url' => (string) $request->headers->get('referer', $request->fullUrl()),
            'fbp' => (string) $request->cookie('_fbp', ''),
            'fbc' => $fbc,
            'ga' => (string) $request->cookie('_ga', ''),
            'utm_source' => (string) session('utm_source', ''),
            'utm_medium' => (string) session('utm_medium', ''),
            'utm_campaign' => (string) session('utm_campaign', ''),
            'utm_term' => (string) session('utm_term', ''),
            'utm_content' => (string) session('utm_content', ''),
            'gclid' => (string) session('gclid', ''),
        ];
    }

    /**
     * Build a Meta Conversions API event payload for browser-forwarded events
     * (PageView, ViewContent, Contact, Lead).
     */
    public function metaBrowserEvent(string $name, string $eventId, array $custom, array $context, array $user = []): array
    {
        $event = [
            'event_name' => $name,
            'event_time' => now()->timestamp,
            'event_id' => $eventId,
            'action_source' => 'website',
            'event_source_url' => $context['url'] ?? url('/'),
            'user_data' => array_filter([
                'ph' => self::hashed(self::phoneE164($user['phone'] ?? null)),
                'em' => self::hashed($user['email'] ?? null),
                'fn' => self::hashed(isset($user['name']) ? (strtok((string) $user['name'], ' ') ?: null) : null),
                'country' => self::hashed('bd'),
                'external_id' => self::hashed($user['external_id'] ?? null),
                'client_ip_address' => ($context['ip'] ?? '') ?: null,
                'client_user_agent' => ($context['user_agent'] ?? '') ?: null,
                'fbp' => ($context['fbp'] ?? '') ?: null,
                'fbc' => ($context['fbc'] ?? '') ?: null,
            ]),
        ];

        if ($name !== 'PageView') {
            $filtered = array_filter([
                'currency' => $custom['currency'] ?? 'BDT',
                'value' => isset($custom['value']) ? (float) $custom['value'] : null,
                'content_name' => $custom['content_name'] ?? null,
                'content_category' => $custom['content_category'] ?? null,
                'content_ids' => $custom['content_ids'] ?? null,
                'content_type' => $custom['content_type'] ?? null,
            ], fn ($v) => $v !== null && $v !== [] && $v !== '');

            if ($filtered !== []) {
                $event['custom_data'] = $filtered;
            }
        }

        return $event;
    }

    /**
     * Send a Purchase event to every configured server-side destination (Meta CAPI + GA4 MP).
     */
    public function sendPurchase(Order $order, array $context): void
    {
        $order->loadMissing(['customer', 'items']);
        $eventId = self::purchaseEventId($order);
        $customer = $order->customer;

        if (TrackingConfig::metaCapiReady()) {
            $itemIds = $order->items->map(fn ($i) => (string) ($i->package_id ?? $i->product_id ?? $i->id))->values()->all();
            $event = $this->metaBrowserEvent(
                'Purchase',
                $eventId,
                [
                    'currency' => 'BDT',
                    'value' => (float) $order->total,
                    'content_name' => $order->items->first()?->description ?? 'JuktiTech Package',
                    'content_category' => 'package',
                    'content_ids' => $itemIds,
                    'content_type' => 'product',
                ],
                $context,
                [
                    'name' => $customer?->name,
                    'email' => $customer?->email,
                    'phone' => $customer?->phone,
                    'external_id' => $customer ? 'customer-'.$customer->id : null,
                ]
            );
            $event['custom_data']['order_id'] = $order->order_number;
            $this->sendMeta([$event]);
        }

        if (TrackingConfig::ga4ServerReady()) {
            $this->sendGa4Event('purchase', [
                'transaction_id' => $order->order_number,
                'currency' => 'BDT',
                'value' => (float) $order->total,
                'utm_source' => ($context['utm_source'] ?? '') ?: null,
                'utm_campaign' => ($context['utm_campaign'] ?? '') ?: null,
            ], $context, $customer ? 'customer-'.$customer->id : null);
        }
    }

    /**
     * Send a Lead event to every configured server-side destination (Meta CAPI + GA4 MP).
     */
    public function sendLead(string $eventId, array $lead, array $context): void
    {
        if (TrackingConfig::metaCapiReady()) {
            $event = $this->metaBrowserEvent(
                'Lead',
                $eventId,
                [
                    'currency' => 'BDT',
                    'value' => $lead['value'] ?? null,
                    'content_name' => $lead['source'] ?? 'Website Lead',
                    'content_category' => $lead['category'] ?? 'lead',
                ],
                $context,
                [
                    'name' => $lead['name'] ?? null,
                    'email' => $lead['email'] ?? null,
                    'phone' => $lead['phone'] ?? null,
                    'external_id' => $lead['external_id'] ?? null,
                ]
            );
            $this->sendMeta([$event]);
        }

        if (TrackingConfig::ga4ServerReady()) {
            $this->sendGa4Event('generate_lead', [
                'currency' => 'BDT',
                'value' => (float) ($lead['value'] ?? 0),
                'lead_source' => (string) ($lead['source'] ?? 'website'),
                'utm_source' => ($context['utm_source'] ?? '') ?: null,
                'utm_campaign' => ($context['utm_campaign'] ?? '') ?: null,
            ], $context, $lead['external_id'] ?? null);
        }
    }

    /**
     * Post one or more events to Meta Conversions API. Never throws.
     */
    public function sendMeta(array $events): array
    {
        $pixelId = TrackingConfig::metaPixelId();
        $token = TrackingConfig::metaCapiToken();

        if (! $pixelId || ! $token) {
            return ['ok' => false, 'message' => 'Meta Pixel ID and Conversions API Access Token are both required.'];
        }

        $payload = [
            'data' => $events,
            'access_token' => $token,
        ];

        if ($testCode = TrackingConfig::metaCapiTestCode()) {
            $payload['test_event_code'] = $testCode;
        }

        try {
            $res = Http::timeout(6)
                ->asJson()
                ->post(self::META_API.'/'.$pixelId.'/events', $payload);

            if ($res->successful()) {
                $received = (int) $res->json('events_received', 0);

                return ['ok' => true, 'message' => "Meta received {$received} event(s) successfully."];
            }

            $message = (string) $res->json('error.message', 'HTTP '.$res->status());
        } catch (\Throwable $e) {
            $message = $e->getMessage();
        }

        Log::warning('Meta Conversions API error: '.$message);

        return ['ok' => false, 'message' => $message];
    }

    /**
     * Post a server-side event to GA4 Measurement Protocol. Never throws.
     */
    public function sendGa4Event(string $name, array $params, array $context, ?string $userId = null): bool
    {
        $measurementId = TrackingConfig::ga4Id();
        $secret = TrackingConfig::ga4ApiSecret();

        if (! $measurementId || ! $secret) {
            return false;
        }

        $body = [
            'client_id' => self::gaClientId($context['ga'] ?? '') ?? ('server.'.now()->timestamp),
            'events' => [[
                'name' => $name,
                'params' => array_filter($params, fn ($v) => $v !== null && $v !== ''),
            ]],
        ];

        if ($userId) {
            $body['user_id'] = $userId;
        }

        try {
            $res = Http::timeout(6)->asJson()->post(self::GA4_API.'?'.http_build_query([
                'measurement_id' => $measurementId,
                'api_secret' => $secret,
            ]), $body);

            return $res->successful();
        } catch (\Throwable $e) {
            Log::warning('GA4 Measurement Protocol error: '.$e->getMessage());

            return false;
        }
    }

    /** "GA1.1.123456.1700000000" -> "123456.1700000000" */
    public static function gaClientId(string $cookie): ?string
    {
        return preg_match('/^GA\d+\.\d+\.(\d+\.\d+)$/', trim($cookie), $m) ? $m[1] : null;
    }

    /** Bangladeshi mobile number in Meta E.164 digits format: 8801XXXXXXXXX. */
    public static function phoneE164(?string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if (preg_match('/^(?:880|0)?(1\d{9})$/', $digits, $m)) {
            return '880'.$m[1];
        }

        return $digits !== '' ? $digits : null;
    }

    public static function hashed(?string $value): ?string
    {
        $value = strtolower(trim((string) $value));

        return $value === '' ? null : hash('sha256', $value);
    }
}
