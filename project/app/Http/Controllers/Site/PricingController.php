<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\SiteContent;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function __invoke(): View
    {
        return view('site.pricing', [
            'packages' => SiteContent::packages(),
            'comparison' => SiteContent::comparison(),
            'rules' => SiteContent::pricingRules(),
            'faqs' => array_slice(SiteContent::faqs(), 0, 4),
        ]);
    }
}
