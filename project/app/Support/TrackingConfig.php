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

    public static function anyEnabled(): bool
    {
        return self::metaPixelId() !== null
            || self::gtmId() !== null
            || self::ga4Id() !== null
            || self::googleAdsId() !== null
            || self::tiktokPixelId() !== null;
    }
}
