<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use App\Support\SiteContent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function __invoke(Request $request): View
    {
        $categories = PortfolioCategory::query()->orderBy('name')->get();
        $items = SiteContent::portfolio();

        return view('site.portfolio', [
            'categories' => $categories,
            'portfolio' => $items,
        ]);
    }
}
