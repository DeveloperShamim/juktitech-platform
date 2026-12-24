<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $products = Product::query()->published()->orderBy('updated_at', 'desc')->get();
        $siteUrl = url('/');

        $staticPages = [
            ['path' => '', 'priority' => '1.0', 'changefreq' => 'weekly'],
            ['path' => 'products', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['path' => 'pricing', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => 'services', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => 'portfolio', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['path' => 'free-website', 'priority' => '0.8', 'changefreq' => 'weekly'],
            ['path' => 'about', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => 'contact', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['path' => 'faq', 'priority' => '0.6', 'changefreq' => 'monthly'],
            ['path' => 'privacy-policy', 'priority' => '0.4', 'changefreq' => 'yearly'],
            ['path' => 'terms-and-conditions', 'priority' => '0.4', 'changefreq' => 'yearly'],
        ];

        $urls = [];
        $today = now()->toIso8601String();

        $defaultLocale = config('site.default_locale', 'en');
        $altLocale = $defaultLocale === 'en' ? 'bn' : 'en';

        foreach ($staticPages as $page) {
            $defaultPath = $page['path'] ? $siteUrl.'/'.$page['path'] : $siteUrl;
            $altPath = $page['path'] ? $siteUrl.'/'.$altLocale.'/'.$page['path'] : $siteUrl.'/'.$altLocale;

            $urls[] = [
                'loc' => $defaultPath,
                'lastmod' => $today,
                'changefreq' => $page['changefreq'],
                'priority' => $page['priority'],
                'alternates' => [
                    ['hreflang' => $defaultLocale, 'href' => $defaultPath],
                    ['hreflang' => $altLocale, 'href' => $altPath],
                ],
            ];

            $urls[] = [
                'loc' => $altPath,
                'lastmod' => $today,
                'changefreq' => $page['changefreq'],
                'priority' => (string) max(0.1, round((float) $page['priority'] - 0.1, 1)),
                'alternates' => [
                    ['hreflang' => $defaultLocale, 'href' => $defaultPath],
                    ['hreflang' => $altLocale, 'href' => $altPath],
                ],
            ];
        }

        foreach ($products as $product) {
            $defaultProductUrl = $siteUrl.'/products/'.$product->slug;
            $altProductUrl = $siteUrl.'/'.$altLocale.'/products/'.$product->slug;
            $mod = ($product->updated_at ?? now())->toIso8601String();

            $urls[] = [
                'loc' => $defaultProductUrl,
                'lastmod' => $mod,
                'changefreq' => 'weekly',
                'priority' => '0.8',
                'alternates' => [
                    ['hreflang' => $defaultLocale, 'href' => $defaultProductUrl],
                    ['hreflang' => $altLocale, 'href' => $altProductUrl],
                ],
            ];

            $urls[] = [
                'loc' => $altProductUrl,
                'lastmod' => $mod,
                'changefreq' => 'weekly',
                'priority' => '0.7',
                'alternates' => [
                    ['hreflang' => $defaultLocale, 'href' => $defaultProductUrl],
                    ['hreflang' => $altLocale, 'href' => $altProductUrl],
                ],
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.htmlspecialchars($url['loc'])."</loc>\n";
            $xml .= '    <lastmod>'.$url['lastmod']."</lastmod>\n";
            $xml .= '    <changefreq>'.$url['changefreq']."</changefreq>\n";
            $xml .= '    <priority>'.$url['priority']."</priority>\n";
            foreach ($url['alternates'] as $alt) {
                $xml .= '    <xhtml:link rel="alternate" hreflang="'.$alt['hreflang'].'" href="'.htmlspecialchars($alt['href']).'"/>'."\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
        ]);
    }
}
