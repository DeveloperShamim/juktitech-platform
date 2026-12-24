<?php

namespace Database\Seeders;

use App\Enums\ProductStatus;
use App\Models\PortfolioItem;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Models\TechStackItem;
use App\Support\HomeText;
use App\Support\SiteContent;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Idempotent sync seeder that applies production contact details, hides sample
 * placeholders, updates brand colors & tech stack icons, updates E-commerce
 * Software screenshots, and ensures the Grocery & Organic Food E-commerce
 * product is present with its gallery.
 */
class LiveSyncSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->syncContactSettings();
            $this->syncHeroHeadline();
            $this->hideSampleContent();
            $this->syncFeaturedProjectColors();
            $this->syncTechStackIcons();
            $this->syncEcommerceSoftware();
            $this->syncGhorerBazarProduct();
        });

        SiteContent::flush();
    }

    private function syncHeroHeadline(): void
    {
        $texts = Setting::get(HomeText::SETTING_KEY, []);
        if (! is_array($texts) || empty($texts['hero.headline'])) {
            return;
        }

        $texts['hero.headline'] = [
            'en' => 'Launch Your Online Store in Just *Days, Not Months*',
            'bn' => "মাস নয়, কয়েক দিনেই চালু করুন\nআপনার *অনলাইন স্টোর*",
        ];

        Setting::updateOrCreate(
            ['key' => HomeText::SETTING_KEY],
            ['group' => 'home', 'is_translatable' => false, 'value' => $texts]
        );
    }

    private function syncTechStackIcons(): void
    {
        $icons = [
            'bKash' => 'images/stack/bkash.svg',
            'Nagad' => 'images/stack/nagad.png',
            'Rocket' => 'images/stack/rocket.svg',
            'SSLCommerz' => 'images/stack/sslcommerz.png',
            'Steadfast' => 'images/stack/steadfast.png',
            'Pathao' => 'images/stack/pathao.png',
            'RedX' => 'images/stack/redx.png',
        ];

        foreach ($icons as $name => $icon) {
            TechStackItem::query()->where('name', $name)->update(['icon' => $icon]);
        }
    }

    private function syncFeaturedProjectColors(): void
    {
        $colors = [
            'vantor' => '#EEEBFF',
            'ghorerbazar' => '#E4DFFF',
            'unilifebd' => '#E6EEFF',
            'vantbd' => '#F2ECFF',
        ];

        foreach ($colors as $slug => $color) {
            DB::table('featured_projects')->where('slug', $slug)->update(['color' => $color]);
        }
    }

    private function syncContactSettings(): void
    {
        Setting::updateOrCreate(
            ['key' => 'contact.phone'],
            ['group' => 'contact', 'is_translatable' => false, 'value' => '+880 1410-017015']
        );

        Setting::updateOrCreate(
            ['key' => 'contact.whatsapp'],
            ['group' => 'contact', 'is_translatable' => false, 'value' => '+8801410017015']
        );
    }

    private function hideSampleContent(): void
    {
        Product::query()
            ->where('is_sample', true)
            ->update(['status' => ProductStatus::Draft->value]);

        PortfolioItem::query()
            ->where('is_sample', true)
            ->update(['is_published' => false]);
    }

    private function syncEcommerceSoftware(): void
    {
        $product = Product::query()->where('slug', 'ecommerce-software')->first();

        if (! $product) {
            return;
        }

        $product->update([
            'thumbnail' => 'images/products/ecommerce/vantor-storefront.png',
            'thumbnail_small' => 'images/products/ecommerce/vantor-storefront.png',
            'demo_url' => 'https://vantor.juktitech.com',
            'admin_demo_url' => 'https://vantor.juktitech.com/admin',
            'status' => ProductStatus::Published,
            'is_featured' => true,
            'is_sample' => false,
        ]);

        $product->images()->delete();

        $desktop = [
            ['path' => 'images/products/ecommerce/vantor-storefront.png', 'en' => 'Storefront', 'bn' => 'স্টোরফ্রন্ট'],
            ['path' => 'images/products/ecommerce/vantor-admin.png', 'en' => 'Admin Panel', 'bn' => 'অ্যাডমিন প্যানেল'],
            ['path' => 'images/products/ecommerce/vantor-categories.png', 'en' => 'Categories and top sellers', 'bn' => 'ক্যাটাগরি ও টপ সেলিং প্রোডাক্ট'],
            ['path' => 'images/products/ecommerce/vantor-product.png', 'en' => 'Product page', 'bn' => 'প্রোডাক্ট পেজ'],
            ['path' => 'images/products/ecommerce/vantor-cart.png', 'en' => 'Shopping cart', 'bn' => 'শপিং কার্ট'],
        ];

        foreach ($desktop as $i => $shot) {
            $product->images()->create([
                'path' => $shot['path'],
                'path_small' => $shot['path'],
                'label' => ['en' => $shot['en'], 'bn' => $shot['bn']],
                'kind' => 'desktop',
                'width' => 1440,
                'height' => 900,
                'sort_order' => $i + 1,
            ]);
        }

        $mobile = [
            ['path' => 'images/products/ecommerce/vantor-mobile-home.png', 'en' => 'Mobile storefront', 'bn' => 'মোবাইল স্টোরফ্রন্ট'],
            ['path' => 'images/products/ecommerce/vantor-mobile-product.png', 'en' => 'Mobile product page', 'bn' => 'মোবাইল প্রোডাক্ট পেজ'],
            ['path' => 'images/products/ecommerce/vantor-mobile-shop.png', 'en' => 'Mobile shop & filters', 'bn' => 'মোবাইল শপ ও ফিল্টার'],
            ['path' => 'images/products/ecommerce/vantor-mobile-cart.png', 'en' => 'Mobile shopping cart', 'bn' => 'মোবাইল শপিং কার্ট'],
        ];

        foreach ($mobile as $i => $shot) {
            $product->images()->create([
                'path' => $shot['path'],
                'path_small' => null,
                'label' => ['en' => $shot['en'], 'bn' => $shot['bn']],
                'kind' => 'mobile',
                'width' => 390,
                'height' => 844,
                'sort_order' => $i + 1,
            ]);
        }
    }

    private function syncGhorerBazarProduct(): void
    {
        $categoryId = ProductCategory::query()->where('slug', 'ecommerce')->value('id');

        $product = Product::updateOrCreate(
            ['slug' => 'grocery-organic-ecommerce'],
            [
                'category_id' => $categoryId,
                'name' => [
                    'en' => 'Grocery & Organic Food E-commerce',
                    'bn' => 'গ্রোসারি ও অর্গানিক ফুড ই-কমার্স',
                ],
                'short_description' => [
                    'en' => 'A ready-made online grocery and organic food store built on Laravel with offer zones, best-sellers, cash on delivery, and courier management.',
                    'bn' => 'অফার জোন, বেস্ট-সেলার, ক্যাশ অন ডেলিভারি ও কুরিয়ার ম্যানেজমেন্টসহ Laravel-এ তৈরি সম্পূর্ণ গ্রোসারি ও অর্গানিক ফুড অনলাইন স্টোর।',
                ],
                'description' => [
                    'en' => 'Launch your own grocery, organic food, or daily-order online store on your own domain and hosting. Includes full source code, a clean storefront built for fast repeat orders, and an admin panel for inventory, orders, and couriers.',
                    'bn' => 'নিজের ডোমেইন ও হোস্টিংয়ে গ্রোসারি, অর্গানিক ফুড বা প্রতিদিনের অর্ডারের অনলাইন স্টোর চালু করুন। এতে রয়েছে সম্পূর্ণ সোর্স কোড, দ্রুত অর্ডারের জন্য স্টোরফ্রন্ট এবং ইনভেন্টরি, অর্ডার ও কুরিয়ার পরিচালনার অ্যাডমিন প্যানেল।',
                ],
                'thumbnail' => 'images/products/ghorerbazar/ghorerbazar-storefront.png',
                'thumbnail_small' => 'images/products/ghorerbazar/ghorerbazar-storefront.png',
                'mock' => 'store',
                'demo_url' => 'https://ghorerbazar.juktitech.com',
                'admin_demo_url' => 'https://ghorerbazar.juktitech.com/admin',
                'starting_price' => 5000,
                'tech_info' => [
                    'en' => [
                        'Framework' => 'Laravel (PHP)',
                        'Database' => 'MySQL',
                        'Hosting' => 'cPanel shared hosting or VPS with PHP and MySQL',
                        'Delivery' => 'Source code and installation documentation',
                    ],
                    'bn' => [
                        'ফ্রেমওয়ার্ক' => 'Laravel (PHP)',
                        'ডাটাবেস' => 'MySQL',
                        'হোস্টিং' => 'PHP ও MySQL সহ cPanel শেয়ার্ড হোস্টিং অথবা VPS',
                        'ডেলিভারি' => 'সোর্স কোড ও ইনস্টলেশন ডকুমেন্টেশন',
                    ],
                ],
                'tags' => [
                    'en' => ['Laravel', 'Organic & Grocery', 'Source code included'],
                    'bn' => ['Laravel', 'অর্গানিক ও গ্রোসারি', 'সোর্স কোড সহ'],
                ],
                'status' => ProductStatus::Published,
                'is_featured' => true,
                'is_sample' => false,
                'sort_order' => 2,
            ]
        );

        $product->features()->delete();
        $product->images()->delete();

        $features = [
            ['icon' => 'layers', 'en_t' => 'Grocery & weight variants', 'bn_t' => 'ওজন ও প্যাক ভ্যারিয়েন্ট', 'en_d' => 'Sell items by weight or pack size (500g, 1kg, combo packs) with clear pricing.', 'bn_d' => '৫০০ গ্রাম, ১ কেজি বা কম্বো প্যাক অনুযায়ী আলাদা দাম সেট করুন।'],
            ['icon' => 'tag', 'en_t' => 'Offer zone & combos', 'bn_t' => 'অফার জোন ও কম্বো ডিল', 'en_d' => 'Highlight seasonal deals, discount badges, and best-selling organic items.', 'bn_d' => 'সিজনাল অফার, ডিসকাউন্ট ব্যাজ ও বেস্ট-সেলার পণ্য হাইলাইট করুন।'],
            ['icon' => 'cart', 'en_t' => 'Fast COD & local payments', 'bn_t' => 'দ্রুত ক্যাশ অন ডেলিভারি ও পেমেন্ট', 'en_d' => 'Frictionless checkout supporting Cash on Delivery, bKash, Nagad, and Rocket.', 'bn_d' => 'ক্যাশ অন ডেলিভারি, বিকাশ, নগদ ও রকেট পেমেন্টসহ সহজ চেকআউট।'],
            ['icon' => 'plug', 'en_t' => 'Courier & order tracking', 'bn_t' => 'কুরিয়ার ও অর্ডার ট্র্যাকিং', 'en_d' => 'Connect your courier API and let customers track their parcel status.', 'bn_d' => 'কুরিয়ার এপিআই যুক্ত করুন এবং কাস্টমারদের অর্ডার ট্র্যাকিং দিন।'],
            ['icon' => 'chart', 'en_t' => 'Daily order dashboard', 'bn_t' => 'দৈনিক অর্ডার ড্যাশবোর্ড', 'en_d' => 'Manage daily grocery orders, stock alerts, and customer repeat purchases.', 'bn_d' => 'প্রতিদিনের অর্ডার, স্টক এবং রিপিট কাস্টমার সহজে পরিচালনা করুন।'],
            ['icon' => 'sliders', 'en_t' => 'Full brand control', 'bn_t' => 'সম্পূর্ণ ব্র্যান্ড কাস্টমাইজেশন', 'en_d' => 'Customize your logo, colours, banners, and homepage sections from admin.', 'bn_d' => 'অ্যাডমিন প্যানেল থেকে লোগো, কালার, ব্যানার ও সেকশন পরিবর্তন করুন।'],
        ];

        foreach ($features as $i => $f) {
            $product->features()->create([
                'title' => ['en' => $f['en_t'], 'bn' => $f['bn_t']],
                'description' => ['en' => $f['en_d'], 'bn' => $f['bn_d']],
                'icon' => $f['icon'],
                'kind' => 'feature',
                'sort_order' => $i + 1,
            ]);
        }

        $benefits = [
            ['en' => 'Designed for daily-order grocery, honey, ghee, and organic food brands.', 'bn' => 'প্রতিদিনের অর্ডার নির্ভর গ্রোসারি, মধু, ঘি ও অর্গানিক ফুড ব্র্যান্ডের জন্য তৈরি।'],
            ['en' => 'You own the complete source code and host it on your own server.', 'bn' => 'সম্পূর্ণ সোর্স কোড আপনার নিজের এবং নিজের সার্ভারে হোস্ট করতে পারবেন।'],
            ['en' => 'One-time pricing with clear setup, courier, and payment options.', 'bn' => 'এককালীন মূল্য এবং স্পষ্ট সেটআপ, কুরিয়ার ও পেমেন্ট অপশন।'],
            ['en' => 'Mobile-first storefront so Facebook ad traffic converts smoothly.', 'bn' => 'মোবাইল-ফার্স্ট স্টোরফ্রন্ট, যাতে ফেসবুক অ্যাড থেকে আসা ভিজিটর সহজে অর্ডার করে।'],
        ];

        foreach ($benefits as $i => $b) {
            $product->features()->create([
                'title' => ['en' => $b['en'], 'bn' => $b['bn']],
                'kind' => 'benefit',
                'sort_order' => $i + 1,
            ]);
        }

        $desktop = [
            ['path' => 'images/products/ghorerbazar/ghorerbazar-storefront.png', 'en' => 'Storefront', 'bn' => 'স্টোরফ্রন্ট'],
            ['path' => 'images/products/ghorerbazar/ghorerbazar-shop.png', 'en' => 'Shop & categories', 'bn' => 'শপ ও ক্যাটাগরি'],
            ['path' => 'images/products/ghorerbazar/ghorerbazar-product.png', 'en' => 'Product page', 'bn' => 'প্রোডাক্ট পেজ'],
            ['path' => 'images/products/ghorerbazar/ghorerbazar-cart.png', 'en' => 'Shopping cart', 'bn' => 'শপিং কার্ট'],
        ];

        foreach ($desktop as $i => $shot) {
            $product->images()->create([
                'path' => $shot['path'],
                'path_small' => $shot['path'],
                'label' => ['en' => $shot['en'], 'bn' => $shot['bn']],
                'kind' => 'desktop',
                'width' => 1440,
                'height' => 900,
                'sort_order' => $i + 1,
            ]);
        }

        $mobile = [
            ['path' => 'images/products/ghorerbazar/ghorerbazar-mobile-home.png', 'en' => 'Mobile storefront', 'bn' => 'মোবাইল স্টোরফ্রন্ট'],
            ['path' => 'images/products/ghorerbazar/ghorerbazar-mobile-product.png', 'en' => 'Mobile product page', 'bn' => 'মোবাইল প্রোডাক্ট পেজ'],
        ];

        foreach ($mobile as $i => $shot) {
            $product->images()->create([
                'path' => $shot['path'],
                'path_small' => null,
                'label' => ['en' => $shot['en'], 'bn' => $shot['bn']],
                'kind' => 'mobile',
                'width' => 390,
                'height' => 844,
                'sort_order' => $i + 1,
            ]);
        }
    }
}
