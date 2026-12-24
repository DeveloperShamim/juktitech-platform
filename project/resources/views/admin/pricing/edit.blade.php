<x-layouts.admin title="Edit Package">
    <div class="mx-auto max-w-2xl">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.pricing.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to pricing</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">Edit Package: {{ $package->name }}</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pricing.update', $package) }}" class="card mt-6 p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="price" class="block text-sm font-medium text-navy-900">Price (BDT) *</label>
                    <input id="price" type="number" name="price" value="{{ old('price', $package->price) }}" min="0" required class="form-input mt-1.5 w-full">
                    @error('price') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="compare_price" class="block text-sm font-medium text-navy-900">Compare Price (Optional)</label>
                    <input id="compare_price" type="number" name="compare_price" value="{{ old('compare_price', $package->compare_price) }}" min="0" class="form-input mt-1.5 w-full">
                    @error('compare_price') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="summary_en" class="block text-sm font-medium text-navy-900">Summary (English)</label>
                    <input id="summary_en" type="text" name="summary_en" value="{{ old('summary_en', $package->getTranslation('summary', 'en', false)) }}" class="form-input mt-1.5 w-full">
                </div>
                <div class="sm:col-span-2">
                    <label for="summary_bn" class="block text-sm font-medium text-navy-900">Summary (Bangla)</label>
                    <input id="summary_bn" type="text" name="summary_bn" value="{{ old('summary_bn', $package->getTranslation('summary', 'bn', false)) }}" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="billing_note_en" class="block text-sm font-medium text-navy-900">Billing Note (English)</label>
                    <input id="billing_note_en" type="text" name="billing_note_en" value="{{ old('billing_note_en', $package->getTranslation('billing_note', 'en', false)) }}" placeholder="e.g. one-time" class="form-input mt-1.5 w-full">
                </div>
                <div>
                    <label for="billing_note_bn" class="block text-sm font-medium text-navy-900">Billing Note (Bangla)</label>
                    <input id="billing_note_bn" type="text" name="billing_note_bn" value="{{ old('billing_note_bn', $package->getTranslation('billing_note', 'bn', false)) }}" placeholder="e.g. এককালীন" class="form-input mt-1.5 w-full">
                </div>

                <div class="sm:col-span-2 flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_highlighted" value="1" @checked(old('is_highlighted', $package->is_highlighted)) class="rounded border-slate-300 text-brand-600">
                        <span class="text-sm font-medium text-navy-900">Highlight as Popular</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $package->is_visible)) class="rounded border-slate-300 text-brand-600">
                        <span class="text-sm font-medium text-navy-900">Visible on site</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.pricing.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Update Package</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
