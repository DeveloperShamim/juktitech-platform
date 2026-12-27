<?php

/*
|--------------------------------------------------------------------------
| Site identity (temporary defaults)
|--------------------------------------------------------------------------
| In Phase 3 these values move to the `settings` table and become editable
| from Admin > Settings. Empty values are simply not shown on the website,
| so nothing here is invented.
*/
return [
    'name' => env('SITE_NAME', 'Jukti Tech'),
    'tagline' => 'Smart Technology Solutions for Growing Businesses',
    'description' => 'Ready-made software, custom development, and digital solutions designed to help your business grow.',

    // Search engines and link previews. People type the brand as one word ("juktitech"), and the logo
    // reads JuktiTech, so page titles and structured data use that spelling and list the others as
    // alternate names. Without it Google corrects "juktitech" to other companies' names.
    'seo' => [
        'brand' => env('SITE_SEO_BRAND', 'JuktiTech'),
        'alternate_names' => ['Jukti Tech', 'Juktitech', 'যুক্তিটেক', 'যুক্তি টেক'],
        'home_title' => 'JuktiTech (Jukti Tech) | Software, Website and E-commerce Solutions in Bangladesh',
        'home_description' => 'JuktiTech (Jukti Tech) is a software company in Dhaka, Bangladesh. Ready-made e-commerce websites, custom software and business automation, with clear pricing and source code included.',
        'image' => 'images/brand/juktitech-og.png',
        'logo' => 'images/brand/juktitech-mark.png',
    ],
    // Website languages. The default language has no URL prefix; others use /{code}.
    'default_locale' => env('SITE_DEFAULT_LOCALE', 'en'),
    'locales' => [
        'en' => ['name' => 'English', 'short' => 'EN', 'html' => 'en', 'og' => 'en_US'],
        'bn' => ['name' => 'বাংলা', 'short' => 'বাং', 'html' => 'bn', 'og' => 'bn_BD'],
    ],

    'demo_url' => env('SITE_DEMO_URL', 'https://vantor.juktitech.com'),

    'contact' => [
        'phone' => env('SITE_PHONE', '+880 1410-017015'),
        'email' => env('SITE_EMAIL', 'info@juktitech.com'),
        'whatsapp' => env('SITE_WHATSAPP', '+8801410017015'),
        'address' => env('SITE_ADDRESS', 'Dhaka, Bangladesh'),
    ],

    'social' => [
        'facebook' => env('SITE_FACEBOOK', 'https://facebook.com/juktitech'),
        'linkedin' => env('SITE_LINKEDIN', 'https://linkedin.com/company/juktitech'),
        'youtube' => env('SITE_YOUTUBE', 'https://youtube.com/@juktitech'),
    ],

    // Homepage project cards, the tools strip and homepage text are edited in the admin panel
    // (Website > Featured Projects, Tools Strip and Homepage).

    // Shows small "Sample" labels on demo content while the site is being built.
    'show_sample_labels' => env('SITE_SHOW_SAMPLE_LABELS', false),
];
