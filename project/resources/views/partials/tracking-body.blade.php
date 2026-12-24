@php
    use App\Support\TrackingConfig;
    $gtmId = TrackingConfig::gtmId();
    $pixelId = TrackingConfig::metaPixelId();
    $customBody = TrackingConfig::customBody();
@endphp

@if ($customBody !== '')
{!! $customBody !!}
@endif

@if ($gtmId)
{{-- Google Tag Manager (noscript) --}}
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif

@if ($pixelId && TrackingConfig::siteLoads('meta_pixel'))
<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id={{ $pixelId }}&amp;ev=PageView&amp;noscript=1" /></noscript>
@endif
