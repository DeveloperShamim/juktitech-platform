{{-- Structured data for search engines: who we are (Organization) and the site's name (WebSite).
     The alternate names teach Google that "juktitech", "Jukti Tech" and "যুক্তিটেক" are the same brand. --}}
@php
    $setting = fn (string $key, $default = null) => \App\Models\Setting::get($key) ?: $default;
    $homeUrl = url('/');
    $brand = config('site.seo.brand') ?: config('site.name');
    $alternateNames = array_values(array_unique(array_filter(array_merge(
        [config('site.name')],
        config('site.seo.alternate_names', []),
    ), fn ($name) => $name && $name !== $brand)));

    $phoneDigits = preg_replace('/\D/', '', (string) $setting('contact.phone', config('site.contact.phone')));
    $email = $setting('contact.email', config('site.contact.email'));
    $address = $setting('contact.address', config('site.contact.address'));
    $facebook = $setting('social.facebook', config('site.social.facebook'));

    $organization = array_filter([
        '@type' => 'Organization',
        '@id' => $homeUrl.'/#organization',
        'name' => $brand,
        'alternateName' => $alternateNames,
        'url' => $homeUrl,
        'logo' => asset(config('site.seo.logo')),
        'image' => asset(config('site.seo.image')),
        'description' => __(config('site.seo.home_description')),
        'email' => $email,
        'telephone' => $phoneDigits ? '+'.$phoneDigits : null,
        'address' => $address ? [
            '@type' => 'PostalAddress',
            'streetAddress' => $address,
            'addressLocality' => 'Dhaka',
            'addressCountry' => 'BD',
        ] : null,
        'areaServed' => 'BD',
        'sameAs' => $facebook ? [$facebook] : null,
        'contactPoint' => $phoneDigits ? [[
            '@type' => 'ContactPoint',
            'telephone' => '+'.$phoneDigits,
            'contactType' => 'customer service',
            'areaServed' => 'BD',
            'availableLanguage' => ['English', 'Bengali'],
        ]] : null,
    ]);

    $website = [
        '@type' => 'WebSite',
        '@id' => $homeUrl.'/#website',
        'name' => $brand,
        'alternateName' => $alternateNames,
        'url' => $homeUrl.'/',
        'inLanguage' => ['en', 'bn'],
        'publisher' => ['@id' => $homeUrl.'/#organization'],
    ];

    $schema = ['@context' => 'https://schema.org', '@graph' => [$organization, $website]];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
