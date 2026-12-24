<?php

namespace App\Services;

use App\Models\Setting;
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

        return Cache::remember($key, now()->addDay(), function () use ($container, $ids) {
            $result = $this->check($container, $ids);
            if ($result['error'] === null) {
                $this->remember(array_column($result['duplicates'], 'key'));
            }

            return $result;
        });
    }

    /** Saves which tools Tag Manager already loads, so the site can switch its own copy off. */
    private function remember(array $tools): void
    {
        if ($tools === TrackingConfig::foundInGtm()) {
            return;
        }

        Setting::updateOrCreate(
            ['key' => 'tracking.gtm_found'],
            ['group' => 'tracking', 'value' => array_values($tools), 'is_translatable' => false]
        );
        Cache::forget(Setting::CACHE_KEY);
    }

    private function configuredIds(): array
    {
        $ids = [];
        foreach (array_keys(TrackingConfig::LOADABLE) as $tool) {
            if ($id = TrackingConfig::idFor($tool)) {
                $ids[$tool] = $id;
            }
        }

        return $ids;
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
                $result['duplicates'][] = ['key' => $tool, 'tool' => TrackingConfig::LOADABLE[$tool], 'id' => $id];
            }
        }

        return $result;
    }
}
