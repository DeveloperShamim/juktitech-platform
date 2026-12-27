<?php

namespace Tests\Feature\Site;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public static function englishPages(): array
    {
        return [
            'home' => ['/', 'Software, Website and E-commerce Solutions'],
            'products' => ['/products', 'Ready-made software for your business'],
            'product details' => ['/products/ecommerce-software', 'E-commerce Software'],
            'pricing' => ['/pricing', 'Package comparison'],
            'services' => ['/services', 'Services'],
            'portfolio' => ['/portfolio', 'Portfolio'],
            'campaign' => ['/free-website', 'Free Website Campaign'],
            'about' => ['/about', 'About'],
            'contact' => ['/contact', 'Contact'],
            'faq' => ['/faq', 'FAQ'],
            'privacy' => ['/privacy-policy', 'Privacy Policy'],
            'terms' => ['/terms-and-conditions', 'Terms and Conditions'],
        ];
    }

    public static function banglaPages(): array
    {
        return [
            'home' => ['/bn', 'সফটওয়্যার, ওয়েবসাইট ও ই-কমার্স সমাধান'],
            'products' => ['/bn/products', 'আপনার ব্যবসার জন্য রেডিমেড সফটওয়্যার'],
            'product details' => ['/bn/products/ecommerce-software', 'ই-কমার্স সফটওয়্যার'],
            'pricing' => ['/bn/pricing', 'প্যাকেজ তুলনা'],
            'services' => ['/bn/services', 'সার্ভিস'],
            'portfolio' => ['/bn/portfolio', 'পোর্টফোলিও'],
            'campaign' => ['/bn/free-website', 'ফ্রি ওয়েবসাইট ক্যাম্পেইন'],
            'about' => ['/bn/about', 'আমাদের সম্পর্কে'],
            'contact' => ['/bn/contact', 'যোগাযোগ'],
            'faq' => ['/bn/faq', 'সাধারণ জিজ্ঞাসা'],
            'privacy' => ['/bn/privacy-policy', 'প্রাইভেসি পলিসি'],
            'terms' => ['/bn/terms-and-conditions', 'শর্তাবলি'],
        ];
    }

    #[DataProvider('englishPages')]
    public function test_english_page_loads(string $url, string $text): void
    {
        $this->get($url)->assertOk()->assertSee($text)->assertSee('<html lang="en">', false);
    }

    #[DataProvider('banglaPages')]
    public function test_bangla_page_loads(string $url, string $text): void
    {
        $this->get($url)->assertOk()->assertSee($text)->assertSee('<html lang="bn">', false);
    }

    public function test_english_is_the_default_language(): void
    {
        $this->get('/')->assertSee('Let&#039;s Talk', false);
    }

    public function test_every_english_string_used_on_the_site_has_a_bangla_translation(): void
    {
        $translations = json_decode(file_get_contents(lang_path('bn.json')), true);
        $this->assertIsArray($translations);

        $missing = [];
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views')));

        foreach ($files as $file) {
            $path = (string) $file;

            if (! str_ends_with($path, '.blade.php') || str_contains($path, DIRECTORY_SEPARATOR.'admin')) {
                continue;
            }

            preg_match_all("/(?:__|trans_choice)\('((?:[^'\\\\]|\\\\.)+)'/", file_get_contents($path), $matches);

            foreach ($matches[1] as $key) {
                $key = stripslashes($key);

                if (! array_key_exists($key, $translations)) {
                    $missing[] = $key;
                }
            }
        }

        $this->assertSame([], array_values(array_unique($missing)), 'Strings missing from lang/bn.json');
    }

    public function test_pages_link_to_their_other_language_version(): void
    {
        $this->get('/pricing')
            ->assertSee('hreflang="bn" href="'.url('/bn/pricing').'"', false)
            ->assertSee('hreflang="en" href="'.url('/pricing').'"', false);

        $this->get('/bn/products/ecommerce-software')
            ->assertSee('href="'.url('/products/ecommerce-software').'"', false);
    }

    public function test_links_stay_in_the_current_language(): void
    {
        $this->get('/bn')->assertSee('href="'.url('/bn/pricing').'"', false);
        $this->get('/')->assertSee('href="'.url('/pricing').'"', false)->assertDontSee('href="'.url('/bn/pricing').'" class', false);
    }

    public function test_unknown_language_prefix_returns_404(): void
    {
        $this->get('/fr')->assertNotFound();
        $this->get('/fr/pricing')->assertNotFound();
    }

    public function test_homepage_contains_every_required_section(): void
    {
        $response = $this->get('/')->assertOk();

        foreach ([
            'Ready-made online stores for Bangladesh', 'Pick your store', 'Talk on WhatsApp',
            'Selected work', 'Vantor', 'DeshiBazar', 'UnilifeBD', 'Vant Bangladesh',
            'What we do', 'How we work', 'Start from a store that', 'Why Jukti Tech', 'Pricing',
            'Apply for a free business website', 'FAQ',
            'Privacy Policy', 'Terms and Conditions',
        ] as $text) {
            $response->assertSee($text);
        }
    }

    public function test_pricing_shows_the_three_package_prices_in_both_languages(): void
    {
        foreach (['/pricing', '/bn/pricing'] as $url) {
            $this->get($url)->assertSee('৳5,000')->assertSee('৳10,000')->assertSee('৳35,000');
        }

        $this->get('/pricing')->assertSee('Not included');
        $this->get('/bn/pricing')->assertSee('যা থাকছে না');
    }

    public function test_unknown_product_returns_404(): void
    {
        $this->get('/products/does-not-exist')->assertNotFound();
        $this->get('/bn/products/does-not-exist')->assertNotFound();
    }

    public function test_product_search_filters_results(): void
    {
        $this->get('/products?q=pos')->assertOk()->assertSee('POS &amp; Inventory', false)->assertDontSee('Business Website Package');
        $this->get('/products?q=zzzz')->assertOk()->assertSee('No products found');
        $this->get('/bn/products?q='.urlencode('ইনভেন্টরি'))->assertOk()->assertSee('POS ও ইনভেন্টরি')->assertDontSee('বিজনেস ওয়েবসাইট প্যাকেজ');
    }

    public function test_product_search_rejects_oversized_input(): void
    {
        $this->get('/products?q='.str_repeat('a', 200))->assertSessionHasErrors('q');
    }
}
