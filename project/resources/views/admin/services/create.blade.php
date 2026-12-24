<x-layouts.admin title="Add Service">
    <div class="mx-auto max-w-3xl">
        <div>
            <a href="{{ route('admin.services.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to services</a>
            <h1 class="mt-1 text-2xl font-bold text-navy-900">Add Service</h1>
        </div>

        <form method="POST" action="{{ route('admin.services.store') }}" class="card mt-6 p-6 space-y-6">
            @csrf

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="title_en" class="block text-sm font-medium text-navy-900">Title (English) *</label>
                    <input id="title_en" type="text" name="title_en" value="{{ old('title_en') }}" required class="form-input mt-1.5 w-full">
                    @error('title_en') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="title_bn" class="block text-sm font-medium text-navy-900">Title (Bangla)</label>
                    <input id="title_bn" type="text" name="title_bn" value="{{ old('title_bn') }}" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-navy-900">Slug *</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug') }}" required class="form-input mt-1.5 w-full font-mono text-sm">
                    @error('slug') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="icon" class="block text-sm font-medium text-navy-900">Icon Name</label>
                    <input id="icon" type="text" name="icon" value="{{ old('icon', 'code') }}" placeholder="code, globe, cart, workflow..." class="form-input mt-1.5 w-full">
                </div>

                <div class="sm:col-span-2">
                    <label for="summary_en" class="block text-sm font-medium text-navy-900">Summary (English)</label>
                    <textarea id="summary_en" name="summary_en" rows="2" class="form-input mt-1.5 w-full">{{ old('summary_en') }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label for="summary_bn" class="block text-sm font-medium text-navy-900">Summary (Bangla)</label>
                    <textarea id="summary_bn" name="summary_bn" rows="2" class="form-input mt-1.5 w-full">{{ old('summary_bn') }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="description_en" class="block text-sm font-medium text-navy-900">Full Description (English)</label>
                    <textarea id="description_en" name="description_en" rows="4" class="form-input mt-1.5 w-full">{{ old('description_en') }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label for="description_bn" class="block text-sm font-medium text-navy-900">Full Description (Bangla)</label>
                    <textarea id="description_bn" name="description_bn" rows="4" class="form-input mt-1.5 w-full">{{ old('description_bn') }}</textarea>
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-navy-900">Sort Order</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', 0) }}" min="0" class="form-input mt-1.5 w-full">
                </div>
                <div class="flex items-center pt-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', true)) class="rounded border-slate-300 text-brand-600">
                        <span class="text-sm font-medium text-navy-900">Published</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.services.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Create Service</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
