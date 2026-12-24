<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\FeaturedProject;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Admin > Website > Featured Projects: the stacked project cards on the homepage. */
class FeaturedProjectController extends Controller
{
    /** Bilingual fields: form name prefix => [label, required in English]. */
    private const TRANSLATED = [
        'industry' => true,
        'headline' => true,
        'summary' => false,
        'stat1_label' => false,
        'stat1_value' => false,
        'stat2_label' => false,
        'stat2_value' => false,
    ];

    public function index(): View
    {
        return view('admin.featured-projects.index', [
            'projects' => FeaturedProject::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.featured-projects.create', [
            'project' => new FeaturedProject(['type' => 'client', 'color' => '#ffe5d5', 'is_published' => true]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $project = FeaturedProject::create([
            ...$this->attributes($validated, $request),
            'image' => $request->hasFile('image') ? ImageUpload::store($request->file('image'), 'projects') : null,
        ]);

        ActivityLog::record('featured_project.create', "Created featured project {$project->slug}", $project);

        return redirect()->route('admin.featured-projects.index')->with('success', 'Featured project created successfully.');
    }

    public function edit(FeaturedProject $featuredProject): View
    {
        return view('admin.featured-projects.edit', [
            'project' => $featuredProject,
        ]);
    }

    public function update(Request $request, FeaturedProject $featuredProject): RedirectResponse
    {
        $validated = $this->validated($request, $featuredProject);

        $featuredProject->update([
            ...$this->attributes($validated, $request),
            'image' => ImageUpload::replace($request->file('image'), $featuredProject->image, 'projects', $request->boolean('remove_image')),
        ]);

        ActivityLog::record('featured_project.update', "Updated featured project {$featuredProject->slug}", $featuredProject);

        return redirect()->route('admin.featured-projects.index')->with('success', 'Featured project updated successfully.');
    }

    public function destroy(FeaturedProject $featuredProject): RedirectResponse
    {
        $slug = $featuredProject->slug;
        ImageUpload::delete($featuredProject->image);
        $featuredProject->delete();

        ActivityLog::record('featured_project.delete', "Deleted featured project {$slug}");

        return redirect()->route('admin.featured-projects.index')->with('success', 'Featured project deleted successfully.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request, ?FeaturedProject $project = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('featured_projects', 'slug')->ignore($project?->id)],
            'type' => ['required', Rule::in(array_keys(FeaturedProject::TYPES))],
            'url' => ['nullable', 'url', 'max:255'],
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'image' => ImageUpload::RULES,
            'remove_image' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ];

        foreach (self::TRANSLATED as $field => $required) {
            $max = $field === 'summary' ? 600 : 160;
            $rules["{$field}_en"] = [$required ? 'required' : 'nullable', 'string', 'max:'.$max];
            $rules["{$field}_bn"] = ['nullable', 'string', 'max:'.$max];
        }

        return $request->validate($rules);
    }

    /** @return array<string, mixed> */
    private function attributes(array $validated, Request $request): array
    {
        $attributes = [
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'type' => $validated['type'],
            'url' => $validated['url'] ?? null,
            'color' => strtolower($validated['color']),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published'),
        ];

        foreach (array_keys(self::TRANSLATED) as $field) {
            $english = $validated["{$field}_en"] ?? '';
            $attributes[$field] = [
                'en' => $english,
                'bn' => ($validated["{$field}_bn"] ?? null) ?: $english,
            ];
        }

        return $attributes;
    }
}
