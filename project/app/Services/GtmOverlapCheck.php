<?php

namespace App\Services;

use App\Support\TrackingConfig;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Inspects the published Google Tag Manager container for duplicate Meta Pixel,
 * GA4, Google Ads, or TikTok IDs that are already configured in Admin -> Integrations,
 * preventing double-counting and broken CAPI deduplication.
 */
class GtmOverlapCheck
{
    public const GTM_URL = 'https://www.googletagmanager.com/gtm.js';

    public function result(bool $fresh = false): ?array
    {
        $container = TrackingConfig::gtmId();
        if (! $container) {
            return null;
        }

        $ids = $this->configuredIds();
        $key = 'gtm-overlap:'.md5($container.'|'.json_encode($ids));
        if ($fresh) {
            Cache::forget($key);
        }

        return Cache::remember($key, now()->addDay(), fn () => $this->check($container, $ids));
    }

    private function configuredIds(): array
    {
        return array_filter([
            'Meta Pixel' => TrackingConfig::metaPixelId(),
            'GA4' => TrackingConfig::ga4Id(),
            'Google Ads' => TrackingConfig::googleAdsId(),
            'TikTok Pixel' => TrackingConfig::tiktokPixelId(),
        ]);
    }

    private function check(string $container, array $ids): array
    {
        $result = [
            'container' => $container,
            'duplicates' => [],
            'error' => null,
            'checked_at' => now()->timestamp,
        ];

        try {
            $res = Http::timeout(8)->get(self::GTM_URL, ['id' => $container]);
            if (! $res->successful()) {
                $result['error'] = $res->status() === 404
                    ? 'Tag Manager has no published container with this ID.'
                    : 'Tag Manager did not answer (HTTP '.$res->status().').';

                return $result;
            }
            $js = $res->body();
        } catch (\Throwable) {
            $result['error'] = 'Could not reach Tag Manager.';

            return $result;
        }

        foreach ($ids as $tool => $id) {
            if (stripos($js, (string) $id) !== false) {
                $result['duplicates'][] = ['tool' => $tool, 'id' => $id];
            }
        }

        return $result;
    }
}
