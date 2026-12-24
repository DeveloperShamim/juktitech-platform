<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-medium text-navy-900">Name *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required placeholder="bKash" class="form-input mt-1.5 w-full">
        @error('name') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="sort_order" class="block text-sm font-medium text-navy-900">Sort order</label>
        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" min="0" class="form-input mt-1.5 w-full">
        <p class="mt-1 text-xs text-muted">The first half of the list scrolls in the top row, the rest in the bottom row.</p>
    </div>

    <x-admin.image-field name="icon" label="Icon or logo" :current="$item->icon" accept="image/svg+xml,image/png,image/jpeg,image/webp"
                         hint="SVG or PNG with a transparent background works best. Up to 1 MB. Without an icon, the first letter is shown." />

    <div class="sm:col-span-2">
        <label class="flex cursor-pointer items-center gap-2">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published ?? true)) class="rounded border-slate-300 text-brand-600">
            <span class="text-sm font-medium text-navy-900">Show on the website</span>
        </label>
    </div>
</div>
