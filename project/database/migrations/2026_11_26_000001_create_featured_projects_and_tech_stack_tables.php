<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Homepage content added with the agency redesign:
 *  - featured_projects: the stacked project cards (ready-made websites and client websites)
 *  - tech_stack_items:  the "Built with proven tools" logo strip
 * Both start with the content the redesign shipped with, so the homepage looks the same after migrating.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('featured_projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 120)->unique();
            $table->string('type', 20)->default('client'); // product | client
            $table->json('industry');
            $table->json('headline');
            $table->json('summary')->nullable();
            $table->json('stat1_label')->nullable();
            $table->json('stat1_value')->nullable();
            $table->json('stat2_label')->nullable();
            $table->json('stat2_value')->nullable();
            $table->string('url')->nullable();
            $table->string('color', 9)->default('#ffe5d5');
            $table->string('image')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        Schema::create('tech_stack_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });

        $this->seedStartingContent();
    }

    public function down(): void
    {
        Schema::dropIfExists('tech_stack_items');
        Schema::dropIfExists('featured_projects');
    }

    private function seedStartingContent(): void
    {
        $now = now();
        $bn = $this->banglaTranslations();
        $both = fn (string $en): string => json_encode(['en' => $en, 'bn' => $bn[$en] ?? $en], JSON_UNESCAPED_UNICODE);

        $projects = [
            ['Vantor', 'vantor', 'product', 'Gadget Store', 'A gadget store that is ready to sell', 'A complete online store for gadget and lifestyle retailers, with brand pages, category menus, offer banners, order tracking and local payment checkout.', ['Industry', 'Electronics & gadgets'], ['Payments', 'bKash, Nagad, Rocket & COD'], 'https://vantor.juktitech.com', '#ffd9c4'],
            ['Ghorer Bazar', 'ghorerbazar', 'product', 'Organic Food', 'Pure groceries, delivered nationwide', 'A grocery platform for natural and organic food sellers, with an offer zone, best-seller highlights, partner brands and nationwide cash on delivery.', ['Industry', 'Grocery & organic food'], ['Built for', 'Daily-order stores'], 'https://ghorerbazar.juktitech.com', '#ffe8a3'],
            ['UnilifeBD', 'unilifebd', 'client', 'Footwear & Fashion', 'Footwear and fashion, one tap away', 'An online store for footwear, watches, bags and accessories, with size guides, Google sign-in, voucher codes and order tracking.', ['Industry', 'Fashion & footwear'], ['We delivered', 'Full e-commerce store'], 'https://unilifebd.com', '#d7e7ff'],
            ['Vant Bangladesh', 'vantbd', 'client', 'Leather Goods', 'Handcrafted leather, sold online', 'A premium store for full-grain leather goods, with express delivery options, warranty details, Google sign-in and bKash checkout.', ['Industry', 'Leather goods'], ['We delivered', 'Premium brand store'], 'https://vantbd.com', '#e9dccb'],
        ];

        foreach ($projects as $i => [$name, $slug, $type, $industry, $headline, $summary, $stat1, $stat2, $url, $color]) {
            DB::table('featured_projects')->insert([
                'name' => $name,
                'slug' => $slug,
                'type' => $type,
                'industry' => $both($industry),
                'headline' => $both($headline),
                'summary' => $both($summary),
                'stat1_label' => $both($stat1[0]),
                'stat1_value' => $both($stat1[1]),
                'stat2_label' => $both($stat2[0]),
                'stat2_value' => $both($stat2[1]),
                'url' => $url,
                'color' => $color,
                'image' => "images/work/$slug.webp",
                'sort_order' => $i + 1,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $tools = [
            ['Laravel', 'laravel'], ['PHP', 'php'], ['MySQL', 'mysql'], ['Tailwind CSS', 'tailwindcss'],
            ['Alpine.js', 'alpinedotjs'], ['Livewire', 'livewire'], ['Google Sign-in', 'google'],
            ['Facebook Pixel', 'facebook'], ['WhatsApp', 'whatsapp'], ['bKash', 'bkash'], ['Nagad', 'nagad'],
            ['Rocket', 'rocket'], ['SSLCommerz', 'sslcommerz'], ['Steadfast', 'steadfast'], ['Pathao', 'pathao'],
            ['RedX', 'redx'], ['SMS Gateway', 'sms'], ['cPanel', 'cpanel'],
        ];

        foreach ($tools as $i => [$name, $icon]) {
            DB::table('tech_stack_items')->insert([
                'name' => $name,
                'icon' => "images/stack/$icon.svg",
                'sort_order' => $i + 1,
                'is_published' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /** @return array<string, string> */
    private function banglaTranslations(): array
    {
        $path = lang_path('bn.json');

        return is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
    }
};
