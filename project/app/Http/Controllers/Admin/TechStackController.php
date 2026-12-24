<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\TechStackItem;
use App\Support\ImageUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Admin > Website > Tools Strip: the logos in "Built with proven tools and local integrations". */
class TechStackController extends Controller
{
    public function index(): View
    {
        return view('admin.tech-stack.index', [
            'items' => TechStackItem::query()->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.tech-stack.create', [
            'item' => new TechStackItem(['is_published' => true, 'sort_order' => (int) TechStackItem::max('sort_order') + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);

        $item = TechStackItem::create([
            'name' => $validated['name'],
            'icon' => $request->hasFile('icon') ? ImageUpload::store($request->file('icon'), 'stack') : null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLog::record('tech_stack.create', "Added {$item->name} to the tools strip", $item);

        return redirect()->route('admin.tech-stack.index')->with('success', 'Tool added successfully.');
    }

    public function edit(TechStackItem $techStack): View
    {
        return view('admin.tech-stack.edit', [
            'item' => $techStack,
        ]);
    }

    public function update(Request $request, TechStackItem $techStack): RedirectResponse
    {
        $validated = $this->validated($request);

        $techStack->update([
            'name' => $validated['name'],
            'icon' => ImageUpload::replace($request->file('icon'), $techStack->icon, 'stack', $request->boolean('remove_icon')),
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_published' => $request->boolean('is_published'),
        ]);

        ActivityLog::record('tech_stack.update', "Updated {$techStack->name} in the tools strip", $techStack);

        return redirect()->route('admin.tech-stack.index')->with('success', 'Tool updated successfully.');
    }

    public function destroy(TechStackItem $techStack): RedirectResponse
    {
        $name = $techStack->name;
        ImageUpload::delete($techStack->icon);
        $techStack->delete();

        ActivityLog::record('tech_stack.delete', "Removed {$name} from the tools strip");

        return redirect()->route('admin.tech-stack.index')->with('success', 'Tool removed successfully.');
    }

    /** @return array<string, mixed> */
    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'icon' => ImageUpload::ICON_RULES,
            'remove_icon' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_published' => ['nullable', 'boolean'],
        ]);
    }
}
