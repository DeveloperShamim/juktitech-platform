<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::query()->orderBy('sort_order')->get();

        return view('admin.services.index', [
            'services' => $services,
        ]);
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title_en' => ['required', 'string', 'max:150'],
            'title_bn' => ['nullable', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:100', 'unique:services,slug'],
            'icon' => ['nullable', 'string', 'max:40'],
            'summary_en' => ['nullable', 'string', 'max:300'],
            'summary_bn' => ['nullable', 'string', 'max:300'],
            'description_en' => ['nullable', 'string'],
            'description_bn' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $service = Service::create([
            'title' => [
                'en' => $validated['title_en'],
                'bn' => $validated['title_bn'] ?: $validated['title_en'],
            ],
            'slug' => Str::slug($validated['slug']),
            'icon' => ($validated['icon'] ?? null) ?: 'code',
            'summary' => [
                'en' => $validated['summary_en'] ?? '',
                'bn' => ($validated['summary_bn'] ?? null) ?: ($validated['summary_en'] ?? ''),
            ],
            'description' => [
                'en' => $validated['description_en'] ?? '',
                'bn' => ($validated['description_bn'] ?? null) ?: ($validated['description_en'] ?? ''),
            ],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published', true),
        ]);

        ActivityLog::record('service.create', "Created service {$service->slug}", $service);

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', [
            'service' => $service,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $request->validate([
            'title_en' => ['required', 'string', 'max:150'],
            'title_bn' => ['nullable', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:100', Rule::unique('services', 'slug')->ignore($service->id)],
            'icon' => ['nullable', 'string', 'max:40'],
            'summary_en' => ['nullable', 'string', 'max:300'],
            'summary_bn' => ['nullable', 'string', 'max:300'],
            'description_en' => ['nullable', 'string'],
            'description_bn' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $service->update([
            'title' => [
                'en' => $validated['title_en'],
                'bn' => $validated['title_bn'] ?: $validated['title_en'],
            ],
            'slug' => Str::slug($validated['slug']),
            'icon' => ($validated['icon'] ?? null) ?: 'code',
            'summary' => [
                'en' => $validated['summary_en'] ?? '',
                'bn' => ($validated['summary_bn'] ?? null) ?: ($validated['summary_en'] ?? ''),
            ],
            'description' => [
                'en' => $validated['description_en'] ?? '',
                'bn' => ($validated['description_bn'] ?? null) ?: ($validated['description_en'] ?? ''),
            ],
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published', true),
        ]);

        ActivityLog::record('service.update', "Updated service {$service->slug}", $service);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $slug = $service->slug;
        $service->delete();

        ActivityLog::record('service.delete', "Deleted service {$slug}");

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
