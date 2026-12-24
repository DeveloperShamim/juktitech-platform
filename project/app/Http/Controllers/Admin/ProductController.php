<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ProductStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\ActivityLog;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->with('category');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('slug', 'like', "%{$search}%")
                    ->orWhereRaw("LOWER(name) LIKE ?", ['%' . strtolower($search) . '%']);
            });
        }

        if ($categoryId = $request->input('category_id')) {
            $query->where('category_id', $categoryId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $products = $query->orderBy('sort_order')->latest('id')->paginate(15)->withQueryString();
        $categories = ProductCategory::query()->orderBy('name')->get();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
            'statuses' => ProductStatus::options(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'categories' => ProductCategory::query()->orderBy('name')->get(),
            'statuses' => ProductStatus::options(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $product = Product::create([
            'name' => [
                'en' => $validated['name_en'],
                'bn' => ($validated['name_bn'] ?? null) ?: $validated['name_en'],
            ],
            'slug' => Str::slug($validated['slug']),
            'category_id' => $validated['category_id'] ?? null,
            'starting_price' => $validated['starting_price'] ?? 0,
            'status' => $validated['status'],
            'demo_url' => $validated['demo_url'] ?? null,
            'short_description' => [
                'en' => $validated['short_description_en'] ?? '',
                'bn' => ($validated['short_description_bn'] ?? null) ?: ($validated['short_description_en'] ?? ''),
            ],
            'description' => [
                'en' => $validated['description_en'] ?? '',
                'bn' => ($validated['description_bn'] ?? null) ?: ($validated['description_en'] ?? ''),
            ],
            'is_featured' => $request->boolean('is_featured'),
            'is_sample' => $request->boolean('is_sample'),
        ]);

        if ($request->hasFile('thumbnail')) {
            $path = ImageUpload::store($request->file('thumbnail'), 'products');
            $product->update(['thumbnail' => $path, 'thumbnail_small' => $path]);
        }

        ActivityLog::record('product.create', "Created product {$product->slug}", $product);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => ProductCategory::query()->orderBy('name')->get(),
            'statuses' => ProductStatus::options(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $product->update([
            'name' => [
                'en' => $validated['name_en'],
                'bn' => ($validated['name_bn'] ?? null) ?: $validated['name_en'],
            ],
            'slug' => Str::slug($validated['slug']),
            'category_id' => $validated['category_id'] ?? null,
            'starting_price' => $validated['starting_price'] ?? 0,
            'status' => $validated['status'],
            'demo_url' => $validated['demo_url'] ?? null,
            'short_description' => [
                'en' => $validated['short_description_en'] ?? '',
                'bn' => ($validated['short_description_bn'] ?? null) ?: ($validated['short_description_en'] ?? ''),
            ],
            'description' => [
                'en' => $validated['description_en'] ?? '',
                'bn' => ($validated['description_bn'] ?? null) ?: ($validated['description_en'] ?? ''),
            ],
            'is_featured' => $request->boolean('is_featured'),
            'is_sample' => $request->boolean('is_sample'),
        ]);

        $thumbnail = ImageUpload::replace($request->file('thumbnail'), $product->thumbnail, 'products', $request->boolean('remove_thumbnail'));
        if ($thumbnail !== $product->thumbnail) {
            $product->update(['thumbnail' => $thumbnail, 'thumbnail_small' => $thumbnail]);
        }

        ActivityLog::record('product.update', "Updated product {$product->slug}", $product);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $slug = $product->slug;
        $product->delete();

        ActivityLog::record('product.delete', "Deleted product {$slug}");

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}
