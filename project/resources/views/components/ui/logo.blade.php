@props(['tone' => 'dark']) {{-- dark: black + orange logo for light backgrounds | light: white + orange logo for dark backgrounds --}}
@php
    // An uploaded logo (Admin > Settings) replaces the bundled one.
    $uploaded = \App\Models\Setting::get($tone === 'light' ? 'brand.logo_light' : 'brand.logo_dark');
    $src = $uploaded ?: 'images/brand/logo-'.($tone === 'light' ? 'light' : 'dark').'.svg';
@endphp
<img src="{{ asset($src) }}"
     alt="{{ config('site.name') }}" @unless ($uploaded) width="900" height="228" @endunless decoding="async"
     {{ $attributes->merge(['class' => 'block h-9 w-auto sm:h-11']) }}>
