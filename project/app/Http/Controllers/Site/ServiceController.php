<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Support\SiteContent;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function __invoke(): View
    {
        $services = Service::query()->where('is_published', true)->orderBy('sort_order')->get();

        return view('site.services', [
            'services' => $services,
            'faqs' => SiteContent::faqs('general'),
        ]);
    }
}
