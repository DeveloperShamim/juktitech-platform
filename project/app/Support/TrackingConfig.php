<?php

namespace App\Support;

use App\Models\Setting;

/**
 * Clean, validated accessors for all marketing & server-side tracking settings
 * managed from Admin -> Integrations.
 */
class TrackingConfig
{
    public static function metaPixelId(): ?string
    {
        $val = trim((string) Setting::get('tracking.meta_pixel_id', ''));

        return preg_match('/^\d{8,20}$/', $val) ? $val : null;
    }

    public static function metaCapiToken(): ?string
    {
        $val = trim((string) Setting::get('tracking.meta_capi_token', ''));

        return $val !== '' ? $val : null;
    }

    public static function metaCapiTestCode(): ?string
    {
        $val = trim((string) Setting::get('tracking.meta_capi_test_code', ''));

        return $val !== '' ? $val : null;
    }

    public static function metaCapiReady(): bool
    {
        return self::metaPixelId() !== null && self::metaCapiToken() !== null;
    }

    public static function metaDomainVerification(): ?string
    {
        $val = trim((string) Setting::get('tracking.meta_domain_verification', ''));

        return $val !== '' ? $val : null;
    }

    public static function gtmId(): ?string
    {
        $val = strtoupper(trim((string) Setting::get('tracking.gtm_id', '')));

        return preg_match('/^GTM-[A-Z0-9]{4,16}$/', $val) ? $val : null;
    }

    public static function ga4Id(): ?string
    {
        $val = strtoupper(trim((string) Setting::get('tracking.ga4_id', '')));

        return preg_match('/^G-[A-Z0-9]{6,16}$/', $val) ? $val : null;
    }

    public static function ga4ApiSecret(): ?string
    {
        $val = trim((string) Setting::get('tracking.ga4_api_secret', ''));

        return $val !== '' ? $val : null;
    }

    public static function ga4ServerReady(): bool
    {
        return self::ga4Id() !== null && self::ga4ApiSecret() !== null;
    }

    public static function googleAdsId(): ?string
    {
        $val = strtoupper(trim((string) Setting::get('tracking.google_ads_id', '')));

        return preg_match('/^AW-\d{6,16}$/', $val) ? $val : null;
    }

    public static function googleAdsLeadLabel(): ?string
    {
        $val = trim((string) Setting::get('tracking.google_ads_lead_label', ''));

        return $val !== '' ? $val : null;
    }

    public static function googleAdsLeadSendTo(): ?string
    {
        $id = self::googleAdsId();
        $label = self::googleAdsLeadLabel();

        return ($id && $label) ? "{$id}/{$label}" : null;
    }

    public static function googleSiteVerification(): ?string
    {
        $val = trim((string) Setting::get('tracking.google_site_verification', ''));

        return $val !== '' ? $val : null;
    }

    public static function tiktokPixelId(): ?string
    {
        $val = strtoupper(trim((string) Setting::get('tracking.tiktok_pixel_id', '')));

        return preg_match('/^[A-Z0-9]{8,30}$/', $val) ? $val : null;
    }

    public static function customHead(): string
    {
        return (string) Setting::get('tracking.custom_head', '');
    }

    public static function customBody(): string
    {
        return (string) Setting::get('tracking.custom_body', '');
    }

    /** Tools that can be loaded either by this site or through Tag Manager. */
    public const LOADABLE = [
        'meta_pixel' => 'Meta Pixel',
        'ga4' => 'Google Analytics 4',
        'google_ads' => 'Google Ads',
        'tiktok' => 'TikTok Pixel',
    ];

    public const SOURCES = ['auto', 'site', 'gtm'];

    public static function idFor(string $tool): ?string
    {
        return match ($tool) {
            'meta_pixel' => self::metaPixelId(),
            'ga4' => self::ga4Id(),
            'google_ads' => self::googleAdsId(),
            'tiktok' => self::tiktokPixelId(),
            default => null,
        };
    }

    /** The admin's choice for who loads this tool: auto, site or gtm. */
    public static function sourceFor(string $tool): string
    {
        $val = (string) Setting::get("tracking.{$tool}_source", 'auto');

        return in_array($val, self::SOURCES, true) ? $val : 'auto';
    }

    /** Tools last found inside the published Tag Manager container. */
    public static function foundInGtm(): array
    {
        $val = Setting::get('tracking.gtm_found', []);

        return is_array($val) ? array_values(array_intersect($val, array_keys(self::LOADABLE))) : [];
    }

    /**
     * Who actually loads the tool, so each tag only ever runs once:
     * 'site', 'gtm', 'custom' (pasted in Custom Scripts) or null when not set.
     * Automatic mode lets Tag Manager or a pasted script win and switches off the site's own copy.
     */
    public static function activeLoader(string $tool): ?string
    {
        $id = self::idFor($tool);
        if ($id === null) {
            return null;
        }

        $source = self::sourceFor($tool);
        $hasGtm = self::gtmId() !== null;

        if ($source === 'gtm') {
            return $hasGtm ? 'gtm' : 'site';
        }
        if ($source === 'site') {
            return 'site';
        }

        if (stripos(self::customHead().self::customBody(), $id) !== false) {
            return 'custom';
        }
        if ($hasGtm && in_array($tool, self::foundInGtm(), true)) {
            return 'gtm';
        }

        return 'site';
    }

    public static function siteLoads(string $tool): bool
    {
        return self::activeLoader($tool) === 'site';
    }

    /** True when the site loads the tool itself but it is also found elsewhere (only possible when forced to "site"). */
    public static function loadedTwice(string $tool): bool
    {
        $id = self::idFor($tool);
        if ($id === null || ! self::siteLoads($tool)) {
            return false;
        }

        return stripos(self::customHead().self::customBody(), $id) !== false
            || (self::gtmId() !== null && in_array($tool, self::foundInGtm(), true));
    }

    public static function anyEnabled(): bool
    {
        return self::metaPixelId() !== null
            || self::gtmId() !== null
            || self::ga4Id() !== null
            || self::googleAdsId() !== null
            || self::tiktokPixelId() !== null;
    }
}
