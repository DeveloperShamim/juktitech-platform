<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\SiteContent;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('site.home', [
            'products' => collect(SiteContent::products())->where('featured', true)->all(),
            'services' => SiteContent::services(),
            'packages' => SiteContent::packages(),
            'portfolio' => SiteContent::portfolio(),
            'faqs' => SiteContent::faqs(),
        ]);
    }
}
