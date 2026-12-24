<?php

namespace Tests\Feature\Site;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_sitemap_returns_valid_xml(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('<?xml version="1.0" encoding="UTF-8"?>', $response->getContent());
        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', $response->getContent());
    }

    public function test_sitemap_includes_core_pages_and_alternates(): void
    {
        $response = $this->get('/sitemap.xml');
        $content = $response->getContent();

        $this->assertStringContainsString('<loc>'.url('/').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/bn').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/products').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/bn/products').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/services').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/portfolio').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/about').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/contact').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/faq').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/privacy-policy').'</loc>', $content);
        $this->assertStringContainsString('<loc>'.url('/terms-and-conditions').'</loc>', $content);

        // Check alternate hreflang tags
        $this->assertStringContainsString('<xhtml:link rel="alternate" hreflang="bn"', $content);
        $this->assertStringContainsString('<xhtml:link rel="alternate" hreflang="en"', $content);
    }

    public function test_sitemap_includes_published_products(): void
    {
        $response = $this->get('/sitemap.xml');
        $content = $response->getContent();

        $this->assertStringContainsString('/products/ecommerce-software', $content);
        $this->assertStringContainsString('/bn/products/ecommerce-software', $content);
    }
}
