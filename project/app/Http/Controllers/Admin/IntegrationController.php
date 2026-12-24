<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Services\GtmOverlapCheck;
use App\Services\ServerTracking;
use App\Support\TrackingConfig;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class IntegrationController extends Controller
{
    public function index(GtmOverlapCheck $gtmCheck): View
    {
        $settings = Setting::query()->where('group', 'tracking')->get()->keyBy('key');

        return view('admin.integrations.index', [
            'settings' => $settings,
            'metaCapiReady' => TrackingConfig::metaCapiReady(),
            'ga4ServerReady' => TrackingConfig::ga4ServerReady(),
            'gtmOverlap' => $gtmCheck->result(false),
        ]);
    }

    public function update(Request $request, GtmOverlapCheck $gtmCheck): RedirectResponse
    {
        $validated = $request->validate([
            'meta_pixel_id' => ['nullable', 'string', 'max:30', 'regex:/^(\d{8,20})?$/'],
            'meta_capi_token' => ['nullable', 'string', 'max:500'],
            'meta_capi_test_code' => ['nullable', 'string', 'max:60'],
            'meta_domain_verification' => ['nullable', 'string', 'max:120'],
            'ga4_id' => ['nullable', 'string', 'max:30', 'regex:/^(G-[A-Za-z0-9]{6,16})?$/'],
            'ga4_api_secret' => ['nullable', 'string', 'max:120'],
            'gtm_id' => ['nullable', 'string', 'max:30', 'regex:/^(GTM-[A-Za-z0-9]{4,16})?$/'],
            'google_ads_id' => ['nullable', 'string', 'max:30', 'regex:/^(AW-\d{6,16})?$/'],
            'google_ads_lead_label' => ['nullable', 'string', 'max:120'],
            'google_site_verification' => ['nullable', 'string', 'max:120'],
            'tiktok_pixel_id' => ['nullable', 'string', 'max:40', 'regex:/^([A-Za-z0-9]{8,30})?$/'],
            'custom_head' => ['nullable', 'string', 'max:10000'],
            'custom_body' => ['nullable', 'string', 'max:10000'],
            'meta_pixel_source' => ['nullable', 'in:auto,site,gtm'],
            'ga4_source' => ['nullable', 'in:auto,site,gtm'],
            'google_ads_source' => ['nullable', 'in:auto,site,gtm'],
            'tiktok_source' => ['nullable', 'in:auto,site,gtm'],
        ], [
            'meta_pixel_id.regex' => 'Meta Pixel ID must be 8–20 digits.',
            'ga4_id.regex' => 'GA4 Measurement ID must look like G-XXXXXXXXXX.',
            'gtm_id.regex' => 'GTM Container ID must look like GTM-XXXXXXX.',
            'google_ads_id.regex' => 'Google Ads ID must look like AW-123456789.',
        ]);

        foreach ($validated as $field => $value) {
            $cleaned = is_string($value) ? trim($value) : null;
            Setting::updateOrCreate(
                ['key' => "tracking.{$field}"],
                [
                    'group' => 'tracking',
                    'value' => $cleaned === '' ? null : $cleaned,
                    'is_translatable' => false,
                ]
            );
        }

        Cache::forget(Setting::CACHE_KEY);

        if (TrackingConfig::gtmId()) {
            $gtmCheck->result(true);
        }

        $notes = [];
        foreach (TrackingConfig::LOADABLE as $tool => $label) {
            $loader = TrackingConfig::activeLoader($tool);
            if ($loader === 'gtm') {
                $notes[] = "{$label} is loaded by Tag Manager, so the website's own copy is switched off.";
            } elseif ($loader === 'custom') {
                $notes[] = "{$label} is already in your Custom Scripts, so the website's own copy is switched off.";
            } elseif (TrackingConfig::loadedTwice($tool)) {
                $notes[] = "Warning: {$label} is set to load from this website but is also in Tag Manager or Custom Scripts, so it will count twice.";
            }
        }

        ActivityLog::record('integrations.update', 'Updated marketing & server-side tracking integrations');

        return redirect()->route('admin.integrations.index')
            ->with('success', trim('Tracking & marketing integrations saved successfully. '.implode(' ', $notes)));
    }

    public function testMetaCapi(Request $request, ServerTracking $tracking): RedirectResponse
    {
        if (! TrackingConfig::metaCapiReady()) {
            return redirect()->route('admin.integrations.index')
                ->with('error', 'Save both a valid Meta Pixel ID and Conversions API Access Token before sending a test event.');
        }

        $context = ServerTracking::context($request);
        $context['url'] = url('/');

        $event = $tracking->metaBrowserEvent(
            'PageView',
            'test-'.now()->timestamp.'-'.substr(md5((string) microtime(true)), 0, 8),
            [],
            $context,
        );

        $res = $tracking->sendMeta([$event]);

        return redirect()->route('admin.integrations.index')
            ->with($res['ok'] ? 'success' : 'error', 'Meta CAPI Test: '.$res['message']);
    }

    public function checkGtm(GtmOverlapCheck $gtmCheck): RedirectResponse
    {
        $result = $gtmCheck->result(true);

        if (! $result) {
            return redirect()->route('admin.integrations.index')
                ->with('error', 'Enter and save a GTM Container ID first to run the overlap check.');
        }

        if ($result['error']) {
            return redirect()->route('admin.integrations.index')
                ->with('error', 'GTM Check: '.$result['error']);
        }

        $twice = array_values(array_filter(array_keys(TrackingConfig::LOADABLE), fn ($t) => TrackingConfig::loadedTwice($t)));
        if ($twice !== []) {
            $names = implode(', ', array_map(fn ($t) => TrackingConfig::LOADABLE[$t], $twice));

            return redirect()->route('admin.integrations.index')
                ->with('error', "{$names} load from this website and also through Tag Manager or Custom Scripts, so they count twice. Set them to Automatic or remove the copy.");
        }

        if ($result['duplicates'] !== []) {
            $names = implode(', ', array_column($result['duplicates'], 'tool'));

            return redirect()->route('admin.integrations.index')
                ->with('success', "Found in {$result['container']}: {$names}. Tools set to Automatic now load only through Tag Manager, so nothing is counted twice.");
        }

        return redirect()->route('admin.integrations.index')
            ->with('success', "GTM Check passed: no overlapping tags found inside {$result['container']}.");
    }
}
