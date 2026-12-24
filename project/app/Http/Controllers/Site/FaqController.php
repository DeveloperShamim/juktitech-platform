<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function __invoke(): View
    {
        $faqs = Faq::query()->where('is_active', true)->orderBy('sort_order')->get();

        $grouped = $faqs->groupBy(function (Faq $faq) {
            return $faq->group ?: 'general';
        });

        return view('site.faq', [
            'groupedFaqs' => $grouped,
        ]);
    }
}
