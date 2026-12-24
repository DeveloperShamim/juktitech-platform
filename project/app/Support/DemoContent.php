<?php

namespace App\Support;

/**
 * The website's starting content, written in English and translated through lang/bn.json.
 *
 * Since Phase 3 the live site reads everything from the database (App\Support\SiteContent).
 * This class is only the source for Database\Seeders\WebsiteContentSeeder, which copies it
 * into the database in both languages on a fresh install, and for the test that checks the
 * database copy matches it. Items marked 'sample' => true are placeholders, not real
 * Jukti Tech products or projects.
 */
class DemoContent
{
    public static function services(): array
    {
        return self::localize([
            ['slug' => 'custom-software-development', 'icon' => 'code', 'name' => 'Custom Software Development', 'summary' => 'Software built around how your business actually works, from internal tools to full management systems.'],
            ['slug' => 'website-development', 'icon' => 'globe', 'name' => 'Website Development', 'summary' => 'Fast, responsive company and business websites that are easy to update and built to be found on search.'],
            ['slug' => 'ecommerce-solutions', 'icon' => 'cart', 'name' => 'E-commerce Solutions', 'summary' => 'Online stores with product, order, courier and payment workflows set up for selling in Bangladesh.'],
            ['slug' => 'api-integration', 'icon' => 'plug', 'name' => 'API Integration', 'summary' => 'Connect your software to payment gateways, courier services, SMS providers and other third-party systems.'],
            ['slug' => 'business-automation', 'icon' => 'workflow', 'name' => 'Business Automation', 'summary' => 'Replace repetitive manual work with automated order, stock, reporting and notification flows.'],
            ['slug' => 'digital-solutions', 'icon' => 'layers', 'name' => 'Digital Solutions', 'summary' => 'Technical consultation and practical digital tools to plan, launch and improve your online presence.'],
        ]);
    }

    public static function categories(): array
    {
        return self::localize([
            ['slug' => 'ecommerce', 'name' => 'E-commerce'],
            ['slug' => 'business-management', 'name' => 'Business Management'],
            ['slug' => 'websites', 'name' => 'Websites'],
        ]);
    }

    public static function products(): array
    {
        return self::localize([
            [
                'slug' => 'ecommerce-software',
                'name' => 'E-commerce Software',
                'category' => 'ecommerce',
                'category_name' => 'E-commerce',
                'mock' => 'store',
                'image' => 'images/products/ecommerce/vantor-storefront.png',
                'image_small' => 'images/products/ecommerce/vantor-storefront.png',
                'short' => 'A complete Laravel online store with product, order, customer and courier management, ready to install on your own hosting.',
                'starting_price' => 5000,
                'demo_url' => 'https://vantor.juktitech.com',
                'admin_demo_url' => 'https://vantor.juktitech.com/admin',
                'featured' => true,
                'sample' => false,
                'tags' => ['Laravel', 'MySQL', 'Source code included'],
            ],
            [
                'slug' => 'grocery-organic-ecommerce',
                'name' => 'Grocery & Organic Food E-commerce',
                'category' => 'ecommerce',
                'category_name' => 'E-commerce',
                'mock' => 'store',
                'image' => 'images/products/ghorerbazar/ghorerbazar-storefront.png',
                'image_small' => 'images/products/ghorerbazar/ghorerbazar-storefront.png',
                'short' => 'A ready-made online grocery and organic food store built on Laravel with offer zones, best-sellers, cash on delivery, and courier management.',
                'starting_price' => 5000,
                'demo_url' => 'https://ghorerbazar.juktitech.com',
                'admin_demo_url' => 'https://ghorerbazar.juktitech.com/admin',
                'featured' => true,
                'sample' => false,
                'tags' => ['Laravel', 'Organic & Grocery', 'Source code included'],
            ],
            [
                'slug' => 'pos-inventory',
                'name' => 'POS & Inventory',
                'category' => 'business-management',
                'category_name' => 'Business Management',
                'mock' => 'dashboard',
                'short' => 'Sample product card. Add your next ready-made software product from the admin dashboard.',
                'starting_price' => null,
                'demo_url' => null,
                'featured' => true,
                'sample' => true,
                'tags' => ['Sample'],
            ],
            [
                'slug' => 'business-website',
                'name' => 'Business Website Package',
                'category' => 'websites',
                'category_name' => 'Websites',
                'mock' => 'site',
                'short' => 'Sample product card. Use it for a website package, or remove it from the admin dashboard.',
                'starting_price' => null,
                'demo_url' => null,
                'featured' => true,
                'sample' => true,
                'tags' => ['Sample'],
            ],
        ]);
    }

    public static function product(string $slug): ?array
    {
        $product = collect(self::products())->firstWhere('slug', $slug);

        if (! $product) {
            return null;
        }

        $screenshots = match ($slug) {
            'ecommerce-software' => self::localize([
                ['label' => 'Storefront', 'src' => 'images/products/ecommerce/vantor-storefront.png', 'small' => 'images/products/ecommerce/vantor-storefront.png'],
                ['label' => 'Admin Panel', 'src' => 'images/products/ecommerce/vantor-admin.png', 'small' => 'images/products/ecommerce/vantor-admin.png'],
                ['label' => 'Categories and top sellers', 'src' => 'images/products/ecommerce/vantor-categories.png', 'small' => 'images/products/ecommerce/vantor-categories.png'],
                ['label' => 'Product page', 'src' => 'images/products/ecommerce/vantor-product.png', 'small' => 'images/products/ecommerce/vantor-product.png'],
                ['label' => 'Shopping cart', 'src' => 'images/products/ecommerce/vantor-cart.png', 'small' => 'images/products/ecommerce/vantor-cart.png'],
            ]),
            'grocery-organic-ecommerce' => self::localize([
                ['label' => 'Storefront', 'src' => 'images/products/ghorerbazar/ghorerbazar-storefront.png', 'small' => 'images/products/ghorerbazar/ghorerbazar-storefront.png'],
                ['label' => 'Shop & categories', 'src' => 'images/products/ghorerbazar/ghorerbazar-shop.png', 'small' => 'images/products/ghorerbazar/ghorerbazar-shop.png'],
                ['label' => 'Product page', 'src' => 'images/products/ghorerbazar/ghorerbazar-product.png', 'small' => 'images/products/ghorerbazar/ghorerbazar-product.png'],
                ['label' => 'Shopping cart', 'src' => 'images/products/ghorerbazar/ghorerbazar-cart.png', 'small' => 'images/products/ghorerbazar/ghorerbazar-cart.png'],
            ]),
            default => [],
        };

        $mobileScreenshots = match ($slug) {
            'ecommerce-software' => self::localize([
                ['label' => 'Mobile storefront', 'src' => 'images/products/ecommerce/vantor-mobile-home.png'],
                ['label' => 'Mobile product page', 'src' => 'images/products/ecommerce/vantor-mobile-product.png'],
                ['label' => 'Mobile shop & filters', 'src' => 'images/products/ecommerce/vantor-mobile-shop.png'],
                ['label' => 'Mobile shopping cart', 'src' => 'images/products/ecommerce/vantor-mobile-cart.png'],
            ]),
            'grocery-organic-ecommerce' => self::localize([
                ['label' => 'Mobile storefront', 'src' => 'images/products/ghorerbazar/ghorerbazar-mobile-home.png'],
                ['label' => 'Mobile product page', 'src' => 'images/products/ghorerbazar/ghorerbazar-mobile-product.png'],
            ]),
            default => [],
        };

        return $product + ['screenshots' => $screenshots, 'mobile_screenshots' => $mobileScreenshots] + self::localize([
            'intro' => 'Launch your own online store on your own domain and hosting. You get the full source code, an admin dashboard to run daily operations, and a storefront your customers can order from on any device.',
            'features' => [
                ['icon' => 'package', 'title' => 'Product & category management', 'text' => 'Add products, variations, images, stock and categories from one dashboard.'],
                ['icon' => 'cart', 'title' => 'Order management', 'text' => 'Track every order from placement to delivery with clear statuses.'],
                ['icon' => 'users', 'title' => 'Customer records', 'text' => 'Keep customer details and order history in one place.'],
                ['icon' => 'plug', 'title' => 'Courier integration ready', 'text' => 'Supported courier services can be connected with your own API credentials.'],
                ['icon' => 'chart', 'title' => 'Sales overview', 'text' => 'See orders and sales at a glance on the admin dashboard.'],
                ['icon' => 'sliders', 'title' => 'Brand customization', 'text' => 'Set your logo, favicon, colours and homepage content.'],
            ],
            'benefits' => [
                'You own the source code and host it on your own server.',
                'One-time price with clearly defined scope for each package.',
                'Built on Laravel, so any Laravel developer can extend it.',
                'Installation and customization available when you need them.',
            ],
            'tech' => [
                'Framework' => 'Laravel (PHP)',
                'Database' => 'MySQL',
                'Hosting' => 'cPanel shared hosting or VPS with PHP and MySQL',
                'Delivery' => 'Source code and installation documentation',
                'License' => 'Shown here once configured in admin',
            ],
        ]) + ['faqs' => array_slice(self::faqs(), 0, 4)];
    }

    public static function packages(): array
    {
        return self::localize([
            [
                'slug' => 'starter',
                'name' => 'Starter',
                'price' => 5000,
                'summary' => 'The source code, for teams who can install and set it up themselves.',
                'highlighted' => false,
                'included' => [
                    'E-commerce software source code',
                    'Existing design and functionality',
                    'Installation documentation',
                    'Basic setup guidance',
                ],
                'excluded' => [
                    'Installation service',
                    'Custom development',
                ],
            ],
            [
                'slug' => 'business',
                'name' => 'Business',
                'price' => 10000,
                'summary' => 'We install and configure the store on your hosting, ready to hand over.',
                'highlighted' => true,
                'inherits' => 'Everything in Starter',
                'included' => [
                    'Initial installation on your hosting',
                    'Database configuration',
                    'Logo and favicon configuration',
                    'Brand colour / theme setup',
                    'Basic homepage configuration',
                    'One supported courier integration',
                    'Basic Meta Pixel setup, where applicable',
                    'Testing and handover',
                ],
                'excluded' => [
                    'Payment gateway integration',
                    'Custom features',
                ],
            ],
            [
                'slug' => 'premium',
                'name' => 'Premium',
                'price' => 35000,
                'summary' => 'A tailored launch with customization, integrations and priority development.',
                'highlighted' => false,
                'inherits' => 'Everything in Business',
                'included' => [
                    'Advanced homepage and brand UI customization',
                    'Limited initial product / category setup',
                    'One payment gateway integration',
                    'One courier integration',
                    'Basic SEO configuration',
                    'Meta Pixel and basic event configuration',
                    'Up to five agreed standard custom features',
                    'Priority development',
                    '30 days technical support',
                ],
                'excluded' => [
                    'Complex integrations (quoted separately)',
                    'Features beyond the agreed scope',
                ],
            ],
        ]);
    }

    /** Rows for the comparison table: label => [starter, business, premium]. true/false or a short string. */
    public static function comparison(): array
    {
        return self::localize([
            'Software' => [
                'E-commerce software source code' => [true, true, true],
                'Existing design and functionality' => [true, true, true],
                'Installation documentation' => [true, true, true],
            ],
            'Setup' => [
                'Setup guidance' => ['Basic', true, true],
                'Installation on your hosting' => [false, true, true],
                'Database configuration' => [false, true, true],
                'Logo, favicon and brand colours' => [false, true, true],
                'Homepage configuration' => [false, 'Basic', 'Advanced'],
                'Initial product / category setup' => [false, false, 'Limited'],
            ],
            'Integrations' => [
                'Courier integration' => [false, 'One supported', 'One'],
                'Payment gateway integration' => [false, false, 'One'],
                'Meta Pixel' => [false, 'Basic setup', 'Setup + basic events'],
                'Basic SEO configuration' => [false, false, true],
            ],
            'Development & support' => [
                'Custom features' => [false, false, 'Up to 5 agreed standard'],
                'Priority development' => [false, false, true],
                'Technical support' => [false, 'Testing and handover', '30 days'],
            ],
        ]);
    }

    public static function pricingRules(): array
    {
        return self::localize([
            ['icon' => 'server', 'title' => 'You provide', 'text' => 'Domain, hosting and any required third-party API credentials are provided by the customer.'],
            ['icon' => 'card', 'title' => 'Third-party charges are separate', 'text' => 'Fees charged by payment gateways, couriers, SMS or other providers are not part of our package price.'],
            ['icon' => 'file', 'title' => 'Scope is confirmed first', 'text' => 'We confirm the exact scope with you in writing before any development starts.'],
            ['icon' => 'tag', 'title' => 'Extra work is quoted separately', 'text' => 'Complex integrations and additional features need a separate quotation.'],
        ]);
    }

    public static function portfolio(): array
    {
        return self::localize([
            ['title' => 'E-commerce Software Demo', 'category_name' => 'E-commerce', 'mock' => 'store', 'image' => 'images/products/ecommerce/storefront-home.webp', 'image_small' => 'images/products/ecommerce/storefront-home-sm.webp', 'text' => 'Our own ready-made online store, available as a live demo.', 'tech' => ['Laravel', 'MySQL'], 'url' => config('site.demo_url'), 'sample' => false],
            ['title' => 'Sample project', 'category_name' => 'Website', 'mock' => 'site', 'text' => 'Placeholder card. Real projects are added from the admin dashboard.', 'tech' => ['Sample'], 'url' => null, 'sample' => true],
            ['title' => 'Sample project', 'category_name' => 'Custom software', 'mock' => 'dashboard', 'text' => 'Placeholder card. Real projects are added from the admin dashboard.', 'tech' => ['Sample'], 'url' => null, 'sample' => true],
        ]);
    }

    public static function faqs(): array
    {
        return self::localize([
            ['q' => 'What do I need before you can install the software?', 'a' => 'You need your own domain, hosting that supports PHP and MySQL, and the API credentials for any third-party service you want connected, such as a courier or payment gateway.'],
            ['q' => 'Are domain and hosting included in the price?', 'a' => 'No. Domain, hosting and third-party service charges are separate and are provided by the customer. We can advise on suitable hosting before you buy.'],
            ['q' => 'Can the software be customized for my business?', 'a' => 'Yes. The Premium package includes up to five agreed standard custom features. Anything beyond that, or any complex integration, is quoted separately after we understand your requirements.'],
            ['q' => 'Do I get the source code?', 'a' => 'Yes. Every package includes the e-commerce software source code along with installation documentation.'],
            ['q' => 'How does the process work after I contact you?', 'a' => 'We discuss your requirements, confirm the price and scope in writing, and start installation or development once payment is confirmed. The project is tested before handover.'],
            ['q' => 'What kind of support is included?', 'a' => 'Starter includes basic setup guidance. Business includes testing and handover. Premium includes 30 days of technical support after handover. Support outside these terms can be arranged separately.'],
        ]);
    }

    /**
     * Free Website Campaign content. Sample terms: the owner confirms the real
     * terms, and from Phase 5 they are edited in the admin dashboard.
     */
    public static function campaign(): array
    {
        return self::localize([
            'included' => [
                'Design and development of a business website of up to 5 pages',
                'Mobile-friendly layout',
                'Contact form and WhatsApp or call button',
                'Basic on-page SEO setup',
                'One round of revisions before handover',
            ],
            'excluded' => [
                'Domain name',
                'Web hosting',
                'Ongoing maintenance and content updates',
                'Custom features, online payment or e-commerce functionality',
                'Logo design, content writing and product photography',
                'Paid themes, plugins or third-party service charges',
            ],
            'eligibility' => [
                ['icon' => 'briefcase', 'title' => 'A real, operating business', 'text' => 'The campaign is for small businesses, shops, service providers and non-profit organisations based in Bangladesh.'],
                ['icon' => 'globe', 'title' => 'No professional website yet', 'text' => 'Priority is given to businesses that do not have a website or only have a social media page.'],
                ['icon' => 'file', 'title' => 'Content ready to share', 'text' => 'You can provide your business details, text and photos for the website.'],
                ['icon' => 'server', 'title' => 'Own domain and hosting', 'text' => 'You are able to arrange your own domain and hosting. We can advise you on what to buy.'],
            ],
            'steps' => [
                ['title' => 'Submit the application', 'text' => 'Fill in the form below with your business details and the website you need.'],
                ['title' => 'We review it', 'text' => 'Each application is reviewed against the eligibility criteria.'],
                ['title' => 'Selected businesses are contacted', 'text' => 'If you are selected, we contact you by phone to confirm the scope.'],
                ['title' => 'We build and hand over', 'text' => 'After you share the content, we build the website and hand it over to you.'],
            ],
            'notes' => [
                'Submitting an application does not guarantee selection.',
                'The number of websites in each round is limited.',
                'Only selected applicants are contacted.',
            ],
            'business_types' => [
                'retail' => 'Retail shop',
                'online_shop' => 'Online or Facebook shop',
                'restaurant' => 'Restaurant or food business',
                'service' => 'Service provider',
                'education' => 'Education or coaching',
                'health' => 'Health or clinic',
                'non_profit' => 'Non-profit organisation',
                'other' => 'Other',
            ],
            'faqs' => [
                ['q' => 'Is the website really free?', 'a' => 'The design and development work described on this page is free for selected businesses. Domain, hosting and anything listed under "Not included" are paid for by you.'],
                ['q' => 'Will everyone who applies get a website?', 'a' => 'No. The number of websites is limited, so applications are reviewed and only selected businesses are contacted.'],
                ['q' => 'What do I need to provide if I am selected?', 'a' => 'Your business information, text and photos for the website, and your own domain and hosting. We can guide you on buying them.'],
                ['q' => 'Can I ask for extra features later?', 'a' => 'Yes. Anything outside the campaign scope, such as online ordering or custom features, can be quoted separately as a paid service.'],
            ],
        ]);
    }

    /** Keys whose values are identifiers, never shown as text. */
    private const UNTRANSLATED = ['slug', 'icon', 'mock', 'category', 'demo_url', 'url', 'image', 'image_small', 'src', 'small'];

    /**
     * Translate every string value (and string array key) to the current language.
     * Text without a translation falls back to the English original.
     */
    private static function localize(array $items): array
    {
        $result = [];

        foreach ($items as $key => $value) {
            $newKey = is_string($key) && ! preg_match('/^[a-z_]+$/', $key) ? __($key) : $key;

            if (is_array($value)) {
                $result[$newKey] = self::localize($value);
            } elseif (is_string($value) && ! in_array($key, self::UNTRANSLATED, true)) {
                $result[$newKey] = __($value);
            } else {
                $result[$newKey] = $value;
            }
        }

        return $result;
    }
}
