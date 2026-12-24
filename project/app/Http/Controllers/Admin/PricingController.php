<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PricingPackageRequest;
use App\Models\ActivityLog;
use App\Models\PricingPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function index(): View
    {
        $packages = PricingPackage::query()
            ->with('items')
            ->orderBy('sort_order')
            ->get();

        return view('admin.pricing.index', [
            'packages' => $packages,
        ]);
    }

    public function edit(PricingPackage $package): View
    {
        return view('admin.pricing.edit', [
            'package' => $package,
        ]);
    }

    public function update(PricingPackageRequest $request, PricingPackage $package): RedirectResponse
    {
        $validated = $request->validated();

        $package->update([
            'price' => $validated['price'],
            'compare_price' => $validated['compare_price'] ?? null,
            'summary' => [
                'en' => $validated['summary_en'] ?? '',
                'bn' => ($validated['summary_bn'] ?? null) ?: ($validated['summary_en'] ?? ''),
            ],
            'billing_note' => [
                'en' => $validated['billing_note_en'] ?? '',
                'bn' => ($validated['billing_note_bn'] ?? null) ?: ($validated['billing_note_en'] ?? ''),
            ],
            'is_highlighted' => $request->boolean('is_highlighted'),
            'is_visible' => $request->boolean('is_visible'),
        ]);

        ActivityLog::record('pricing.update', "Updated pricing package {$package->slug}", $package);

        return redirect()->route('admin.pricing.index')->with('success', 'Pricing package updated successfully.');
    }
}
