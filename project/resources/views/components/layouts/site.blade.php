@props([
    'title' => null,
    'description' => null,
    'seoTitle' => null, // a longer, search-friendly page title; the brand is added after it
    'noindex' => false, // pages such as checkout that should not show in search results
    'dock' => true, // the phone quick-actions bar; pages with their own bottom bar turn it off
])
@php
    $siteName = config('site.name');
    $brand = config('site.seo.brand') ?: $siteName;
    $pageTitle = $seoTitle ?? $title;
    $metaTitle = $pageTitle ? $pageTitle.' | '.$brand : __(config('site.seo.home_title'));
    $metaDescription = $description ?? __(config('site.seo.home_description'));
    $shareImage = asset(config('site.seo.image'));
    $locales = config('site.locales');
    $locale = app()->getLocale();
@endphp
<!DOCTYPE html>
<html lang="{{ $locales[$locale]['html'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="robots" content="{{ $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    @foreach ($locales as $code => $meta)
        <link rel="alternate" hreflang="{{ $meta['html'] }}" href="{{ locale_url($code) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ locale_url(config('site.default_locale')) }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $locales[$locale]['og'] }}">
    @foreach ($locales as $code => $meta)
        @if ($code !== $locale)
            <meta property="og:locale:alternate" content="{{ $meta['og'] }}">
        @endif
    @endforeach
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $shareImage }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $brand }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $shareImage }}">
    <meta name="theme-color" content="#0D0D14">
    <link rel="icon" href="{{ asset(\App\Models\Setting::get('brand.favicon') ?: 'images/brand/juktitech-mark.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon-180.png') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
    {{-- Scroll animations: hide [data-reveal] items only when JavaScript runs, and never for longer than 2.5 s. --}}
    <script>
        document.documentElement.classList.add('js');
        setTimeout(function () { if (!window.__juktiMotion) { document.documentElement.classList.remove('js'); } }, 2500);
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @include('partials.seo-schema')
    @include('partials.tracking-head')
</head>
<body class="flex min-h-screen flex-col pb-24 sm:pb-0">
    @include('partials.tracking-body')
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-[60] focus:rounded-lg focus:bg-navy-900 focus:px-4 focus:py-2 focus:text-white">{{ __('Skip to content') }}</a>

    <x-site.header />

    <main id="main" class="flex-1">
        {{ $slot }}
    </main>

    <x-site.footer />
    @if (isset($mobileBar) && $mobileBar->isNotEmpty())
        {{ $mobileBar }}
    @elseif ($dock)
        <x-site.mobile-dock />
    @endif
</body>
</html>
