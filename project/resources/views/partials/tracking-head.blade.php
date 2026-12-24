@php
    use App\Support\TrackingConfig;
    $gtmId = TrackingConfig::gtmId();
    $ga4Id = TrackingConfig::ga4Id();
    $adsId = TrackingConfig::googleAdsId();
    $pixelId = TrackingConfig::metaPixelId();
    $capiReady = TrackingConfig::metaCapiReady();
    $tiktokId = TrackingConfig::tiktokPixelId();
    // Each tag runs once: when Tag Manager or a pasted script loads it, the site skips its own copy.
    $siteGa4 = $ga4Id && TrackingConfig::siteLoads('ga4');
    $siteAds = $adsId && TrackingConfig::siteLoads('google_ads');
    $sitePixel = $pixelId && TrackingConfig::siteLoads('meta_pixel');
    $siteTiktok = $tiktokId && TrackingConfig::siteLoads('tiktok');
    $gscCode = TrackingConfig::googleSiteVerification();
    $fbDomain = TrackingConfig::metaDomainVerification();
    $customHead = TrackingConfig::customHead();
    $flashedLead = session('tracking_lead_event');
    $flashedPurchase = session('tracking_purchase_event');
    $jtCfg = [
        'currency' => 'BDT',
        'dataLayer' => (bool) ($gtmId || $ga4Id),
        'adsLead' => TrackingConfig::googleAdsLeadSendTo(),
    ];
@endphp

@if ($fbDomain)
    <meta name="facebook-domain-verification" content="{{ $fbDomain }}">
@endif

@if ($gscCode)
    <meta name="google-site-verification" content="{{ $gscCode }}">
@endif

@if ($gtmId)
{{-- Google Tag Manager --}}
<script>
(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});
var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';
j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','{{ $gtmId }}');
</script>
@endif

@if ($siteGa4 || $siteAds)
{{-- Google Tag (GA4 & Google Ads) --}}
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $siteGa4 ? $ga4Id : $adsId }}"></script>
<script>
window.dataLayer = window.dataLayer || [];
function gtag(){dataLayer.push(arguments);}
gtag('js', new Date());
@if ($siteGa4)
gtag('config', '{{ $ga4Id }}');
@endif
@if ($siteAds)
gtag('config', '{{ $adsId }}');
@endif
</script>
@endif

@if ($pixelId)
{{-- Meta (Facebook) Pixel + Server-Side CAPI Deduplication Bridge --}}
<script>
@if ($sitePixel)
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script',
'https://connect.facebook.net/en_US/fbevents.js');
fbq('init', '{{ $pixelId }}');
@endif
window.jtEventId = function (name) {
  return name + '-' + Date.now() + '-' + Math.random().toString(36).slice(2, 10);
};
@if ($capiReady)
window.jtCapi = function (name, eventId, custom) {
  try {
    var t = document.querySelector('meta[name="csrf-token"]');
    fetch('{{ route('tracking.meta', [], false) }}', {
      method: 'POST', keepalive: true, credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': t ? t.content : ''
      },
      body: JSON.stringify({ event: name, event_id: eventId, url: location.href, custom: custom || {} })
    }).catch(function () {});
  } catch (e) {}
};
@endif
@if ($sitePixel)
(function () {
  var id = window.jtEventId('PageView');
  fbq('track', 'PageView', {}, { eventID: id });
  if (window.jtCapi) {
    document.addEventListener('DOMContentLoaded', function () { window.jtCapi('PageView', id); });
  }
})();
@endif
</script>
@endif

@if ($siteTiktok)
{{-- TikTok Pixel --}}
<script>
!function (w, d, t) {
  w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=d.createElement("script");n.type="text/javascript",n.async=!0,n.src=r+"?sdkid="+e+"&lib="+t;e=d.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};
  ttq.load('{{ $tiktokId }}');
  ttq.page();
}(window, document, 'ttq');
</script>
@endif

@if (TrackingConfig::anyEnabled())
<script>
/* Unified JuktiTech tracking helper: sends deduplicated events to GTM, GA4, Google Ads, Meta Pixel + CAPI, and TikTok Pixel. */
window.jtTrack = function (name, data) {
  try {
    var d = data || {};
    var cfg = {!! json_encode($jtCfg, JSON_UNESCAPED_SLASHES) !!};

    if (cfg.dataLayer) {
      window.dataLayer = window.dataLayer || [];
      window.dataLayer.push({
        event: name,
        content_name: d.content_name || undefined,
        content_category: d.content_category || undefined,
        value: d.value != null ? Number(d.value) : undefined,
        currency: cfg.currency
      });
    }

    if (typeof gtag === 'function') {
      gtag('event', name, {
        event_category: d.content_category || 'engagement',
        event_label: d.content_name || undefined,
        value: d.value != null ? Number(d.value) : undefined,
        currency: cfg.currency
      });
      if (name === 'generate_lead' && cfg.adsLead) {
        gtag('event', 'conversion', { send_to: cfg.adsLead, value: Number(d.value || 0), currency: cfg.currency });
      }
    }

    var metaMap = { view_item: 'ViewContent', begin_checkout: 'InitiateCheckout', purchase: 'Purchase', generate_lead: 'Lead', contact: 'Contact' };
    var metaEvent = metaMap[name];
    if (metaEvent && typeof fbq === 'function') {
      var metaData = {
        content_name: d.content_name || undefined,
        content_category: d.content_category || undefined,
        content_ids: d.content_ids || undefined,
        content_type: d.content_type || 'product',
        currency: cfg.currency,
        value: d.value != null ? Number(d.value) : undefined
      };
      var eventId = d.event_id || (window.jtEventId ? window.jtEventId(metaEvent) : (metaEvent + '-' + Date.now()));
      fbq('track', metaEvent, metaData, { eventID: eventId });
      if (!d.server_sent && metaEvent !== 'Purchase' && window.jtCapi) {
        window.jtCapi(metaEvent, eventId, metaData);
      }
    }

    var ttMap = { view_item: 'ViewContent', begin_checkout: 'InitiateCheckout', purchase: 'CompletePayment', generate_lead: 'SubmitForm', contact: 'Contact' };
    var ttEvent = ttMap[name];
    if (ttEvent && window.ttq && typeof ttq.track === 'function') {
      ttq.track(ttEvent, {
        content_name: d.content_name || undefined,
        currency: cfg.currency,
        value: d.value != null ? Number(d.value) : undefined
      }, d.event_id ? { event_id: d.event_id } : undefined);
    }
  } catch (e) {}
};

/* Auto-track WhatsApp and phone CTA clicks as Contact events */
document.addEventListener('click', function (e) {
  var a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
  if (!a) return;
  var href = a.getAttribute('href') || '';
  if (href.indexOf('wa.me') !== -1 || href.indexOf('whatsapp.com') !== -1) {
    window.jtTrack('contact', { content_name: 'WhatsApp Click', content_category: 'whatsapp' });
  } else if (href.indexOf('tel:') === 0) {
    window.jtTrack('contact', { content_name: 'Phone Call Click', content_category: 'phone' });
  }
});
</script>
@endif

@if ($flashedLead && TrackingConfig::anyEnabled())
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jtTrack) {
    window.jtTrack('generate_lead', {!! json_encode(array_merge($flashedLead, ['server_sent' => true]), JSON_UNESCAPED_SLASHES) !!});
  }
});
</script>
@endif

@if ($flashedPurchase && TrackingConfig::anyEnabled())
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (window.jtTrack) {
    window.jtTrack('purchase', {!! json_encode(array_merge($flashedPurchase, ['server_sent' => true]), JSON_UNESCAPED_SLASHES) !!});
  }
});
</script>
@endif

@if ($customHead !== '')
{!! $customHead !!}
@endif

@stack('tracking-head')
