<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::query()->orderBy('sort_order')->latest('id')->get();

        return view('admin.faqs.index', [
            'faqs' => $faqs,
        ]);
    }

    public function create(): View
    {
        return view('admin.faqs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question_en' => ['required', 'string', 'max:255'],
            'question_bn' => ['nullable', 'string', 'max:255'],
            'answer_en' => ['required', 'string'],
            'answer_bn' => ['nullable', 'string'],
            'group' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $faq = Faq::create([
            'question' => [
                'en' => $validated['question_en'],
                'bn' => ($validated['question_bn'] ?? null) ?: $validated['question_en'],
            ],
            'answer' => [
                'en' => $validated['answer_en'],
                'bn' => ($validated['answer_bn'] ?? null) ?: $validated['answer_en'],
            ],
            'group' => ($validated['group'] ?? null) ?: 'general',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('faq.create', "Created FAQ #{$faq->id}", $faq);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ created successfully.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.edit', [
            'faq' => $faq,
        ]);
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'question_en' => ['required', 'string', 'max:255'],
            'question_bn' => ['nullable', 'string', 'max:255'],
            'answer_en' => ['required', 'string'],
            'answer_bn' => ['nullable', 'string'],
            'group' => ['nullable', 'string', 'max:30'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $faq->update([
            'question' => [
                'en' => $validated['question_en'],
                'bn' => ($validated['question_bn'] ?? null) ?: $validated['question_en'],
            ],
            'answer' => [
                'en' => $validated['answer_en'],
                'bn' => ($validated['answer_bn'] ?? null) ?: $validated['answer_en'],
            ],
            'group' => ($validated['group'] ?? null) ?: 'general',
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('faq.update', "Updated FAQ #{$faq->id}", $faq);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $id = $faq->id;
        $faq->delete();

        ActivityLog::record('faq.delete', "Deleted FAQ #{$id}");

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ deleted successfully.');
    }
}
