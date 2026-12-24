<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\SiteContent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'category' => ['nullable', 'string', 'max:60'],
        ]);

        $search = trim($validated['q'] ?? '');
        $category = $validated['category'] ?? null;

        $products = collect(SiteContent::products())
            ->when($category, fn ($items) => $items->where('category', $category))
            ->when($search !== '', fn ($items) => $items->filter(
                fn ($product) => Str::contains(Str::lower($product['name'].' '.$product['short']), Str::lower($search))
            ))
            ->values()
            ->all();

        return view('site.products.index', [
            'products' => $products,
            'categories' => SiteContent::categories(),
            'search' => $search,
            'activeCategory' => $category,
        ]);
    }

    public function show(string $slug): View
    {
        $product = SiteContent::product($slug);

        abort_if($product === null, 404);

        return view('site.products.show', [
            'product' => $product,
            'packages' => SiteContent::packages(),
        ]);
    }
}
