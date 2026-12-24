<?php

use App\Http\Controllers\Site\AboutController;
use App\Http\Controllers\Site\CampaignController;
use App\Http\Controllers\Site\ContactController;
use App\Http\Controllers\Site\FaqController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\OrderCheckoutController;
use App\Http\Controllers\Site\PortfolioController;
use App\Http\Controllers\Site\PricingController;
use App\Http\Controllers\Site\ProductController;
use App\Http\Controllers\Site\ServiceController;
use App\Http\Controllers\Site\SitemapController;
use App\Http\Controllers\Site\TrackingEventController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public website
|--------------------------------------------------------------------------
| The same routes are registered once per language:
|   Bangla (default)  /            route names: home, products.index, ...
|   English           /en          route names: en.home, en.products.index, ...
| Use lroute('home') in views so links stay in the visitor's language.
*/
$site = function (): void {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{slug}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/pricing', PricingController::class)->name('pricing');
    Route::get('/order/confirmed/{orderNumber}', [OrderCheckoutController::class, 'confirmed'])->name('checkout.confirmed');
    Route::get('/order/{slug}', [OrderCheckoutController::class, 'show'])->name('checkout');
    Route::post('/order/{slug}', [OrderCheckoutController::class, 'store'])->middleware('throttle:6,10')->name('checkout.store');
    Route::get('/free-website', [CampaignController::class, 'show'])->name('campaign');
    Route::post('/free-website', [CampaignController::class, 'store'])->middleware('throttle:5,10')->name('campaign.apply');

    // Dynamic Phase 4 Pages
    Route::get('/services', ServiceController::class)->name('services');
    Route::get('/portfolio', PortfolioController::class)->name('portfolio');
    Route::get('/about', AboutController::class)->name('about');
    Route::get('/contact', [ContactController::class, 'show'])->name('contact');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,10')->name('contact.send');
    Route::get('/faq', FaqController::class)->name('faq');
    Route::view('/privacy-policy', 'site.privacy')->name('privacy');
    Route::view('/terms-and-conditions', 'site.terms')->name('terms');
};

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::post('/_tracking/meta', TrackingEventController::class)->middleware('throttle:60,1')->name('tracking.meta');

foreach (array_keys(config('site.locales')) as $locale) {
    if ($locale === config('site.default_locale')) {
        Route::middleware("locale:$locale")->group($site);
    } else {
        Route::prefix($locale)->name("$locale.")->middleware("locale:$locale")->group($site);
    }
}
