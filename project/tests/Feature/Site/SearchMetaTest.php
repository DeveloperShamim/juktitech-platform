<?php

namespace Tests\Feature\Site;

use App\Models\PricingPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchMetaTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_names_the_brand_the_way_people_search_for_it(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('<title>JuktiTech (Jukti Tech) | Software, Website and E-commerce Solutions in Bangladesh</title>', false)
            ->assertSee('<meta name="robots" content="index, follow, max-image-preview:large">', false)
            ->assertSee('<meta property="og:image" content="'.asset('images/brand/juktitech-og.png').'">', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"alternateName":["Jukti Tech","Juktitech","যুক্তিটেক","যুক্তি টেক"]', false);
    }

    public function test_bangla_home_page_has_a_bangla_title_and_description(): void
    {
        $this->get('/bn')
            ->assertOk()
            ->assertSee('<title>যুক্তিটেক (JuktiTech) | বাংলাদেশে সফটওয়্যার, ওয়েবসাইট ও ই-কমার্স সমাধান</title>', false)
            ->assertSee('<meta property="og:locale" content="bn_BD">', false)
            ->assertSee('<meta property="og:locale:alternate" content="en_US">', false);
    }

    public function test_inner_pages_end_their_title_with_the_brand(): void
    {
        $this->get('/services')
            ->assertOk()
            ->assertSee('<title>Custom Software and Website Development in Bangladesh | JuktiTech</title>', false);
    }

    public function test_checkout_page_is_kept_out_of_search_results(): void
    {
        $package = PricingPackage::query()->where('is_visible', true)->firstOrFail();

        $this->get(lroute('checkout', ['slug' => $package->slug]))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);
    }
}
