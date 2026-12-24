<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $items = PortfolioItem::query()
            ->with('category')
            ->orderBy('sort_order')
            ->get();

        return view('admin.portfolio.index', [
            'items' => $items,
        ]);
    }

    public function create(): View
    {
        return view('admin.portfolio.create', [
            'categories' => PortfolioCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_en' => ['required', 'string', 'max:150'],
            'title_bn' => ['nullable', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:100', 'unique:portfolio_items,slug'],
            'category_id' => ['nullable', 'exists:portfolio_categories,id'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'description_bn' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
            'is_sample' => ['nullable', 'boolean'],
            'image' => ImageUpload::RULES,
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $item = PortfolioItem::create([
            'title' => [
                'en' => $validated['title_en'],
                'bn' => ($validated['title_bn'] ?? null) ?: $validated['title_en'],
            ],
            'slug' => Str::slug($validated['slug']),
            'category_id' => $validated['category_id'] ?? null,
            'project_url' => $validated['project_url'] ?? null,
            'description' => [
                'en' => $validated['description_en'] ?? '',
                'bn' => ($validated['description_bn'] ?? null) ?: ($validated['description_en'] ?? ''),
            ],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published', true),
            'is_sample' => $request->boolean('is_sample'),
        ]);

        if ($request->hasFile('image')) {
            $path = ImageUpload::store($request->file('image'), 'portfolio');
            $item->update(['image' => $path, 'image_small' => $path]);
        }

        ActivityLog::record('portfolio.create', "Created portfolio item {$item->slug}", $item);

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio project created successfully.');
    }

    public function edit(PortfolioItem $portfolio): View
    {
        return view('admin.portfolio.edit', [
            'item' => $portfolio,
            'categories' => PortfolioCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, PortfolioItem $portfolio): RedirectResponse
    {
        $validated = $request->validate([
            'title_en' => ['required', 'string', 'max:150'],
            'title_bn' => ['nullable', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('portfolio_items', 'slug')->ignore($portfolio->id)],
            'category_id' => ['nullable', 'exists:portfolio_categories,id'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'description_en' => ['nullable', 'string'],
            'description_bn' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
            'is_sample' => ['nullable', 'boolean'],
            'image' => ImageUpload::RULES,
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $portfolio->update([
            'title' => [
                'en' => $validated['title_en'],
                'bn' => ($validated['title_bn'] ?? null) ?: $validated['title_en'],
            ],
            'slug' => Str::slug($validated['slug']),
            'category_id' => $validated['category_id'] ?? null,
            'project_url' => $validated['project_url'] ?? null,
            'description' => [
                'en' => $validated['description_en'] ?? '',
                'bn' => ($validated['description_bn'] ?? null) ?: ($validated['description_en'] ?? ''),
            ],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published', true),
            'is_sample' => $request->boolean('is_sample'),
        ]);

        $image = ImageUpload::replace($request->file('image'), $portfolio->image, 'portfolio', $request->boolean('remove_image'));
        if ($image !== $portfolio->image) {
            $portfolio->update(['image' => $image, 'image_small' => $image]);
        }

        ActivityLog::record('portfolio.update', "Updated portfolio item {$portfolio->slug}", $portfolio);

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio project updated successfully.');
    }

    public function destroy(PortfolioItem $portfolio): RedirectResponse
    {
        $slug = $portfolio->slug;
        $portfolio->delete();

        ActivityLog::record('portfolio.delete', "Deleted portfolio item {$slug}");

        return redirect()->route('admin.portfolio.index')->with('success', 'Portfolio project deleted successfully.');
    }
}
