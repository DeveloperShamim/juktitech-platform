@php
    /** @var \App\Models\FeaturedProject $project */
    $tr = fn (string $field, string $lang) => $project->exists ? $project->getTranslation($field, $lang, false) : '';
@endphp
<div class="grid gap-6 sm:grid-cols-2">
    <div>
        <label for="name" class="block text-sm font-medium text-navy-900">Website name *</label>
        <input id="name" type="text" name="name" value="{{ old('name', $project->name) }}" required placeholder="Vantor" class="form-input mt-1.5 w-full">
        @error('name') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="slug" class="block text-sm font-medium text-navy-900">Slug *</label>
        <input id="slug" type="text" name="slug" value="{{ old('slug', $project->slug) }}" required placeholder="vantor" class="form-input mt-1.5 w-full font-mono text-sm">
        @error('slug') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="type" class="block text-sm font-medium text-navy-900">Type *</label>
        <select id="type" name="type" class="form-input mt-1.5 w-full">
            @foreach (\App\Models\FeaturedProject::TYPES as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $project->type) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-muted">Ready-made websites get an orange badge and a "Get this store" button.</p>
    </div>
    <div>
        <label for="url" class="block text-sm font-medium text-navy-900">Website link</label>
        <input id="url" type="url" name="url" value="{{ old('url', $project->url) }}" placeholder="https://vantor.juktitech.com" class="form-input mt-1.5 w-full">
        @error('url') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
    </div>

    <x-admin.lang-field name="industry" label="Industry (shown on the folded strip)" required :en="$tr('industry', 'en')" :bn="$tr('industry', 'bn')" placeholder-en="Gadget Store" />
    <x-admin.lang-field name="headline" label="Headline" required :en="$tr('headline', 'en')" :bn="$tr('headline', 'bn')" />
    <x-admin.lang-field name="summary" label="Description" multiline :en="$tr('summary', 'en')" :bn="$tr('summary', 'bn')" />

    <div class="sm:col-span-2 rounded-2xl bg-surface/60 p-4 ring-1 ring-line">
        <p class="text-sm font-semibold text-navy-900">Two stats</p>
        <p class="text-xs text-muted">Shown side by side, for example "Industry: Electronics &amp; gadgets". Leave a stat empty to hide it.</p>
        <div class="mt-4 grid gap-6 sm:grid-cols-2">
            <x-admin.lang-field name="stat1_label" label="Stat 1 label" :en="$tr('stat1_label', 'en')" :bn="$tr('stat1_label', 'bn')" />
            <x-admin.lang-field name="stat1_value" label="Stat 1 value" :en="$tr('stat1_value', 'en')" :bn="$tr('stat1_value', 'bn')" />
            <x-admin.lang-field name="stat2_label" label="Stat 2 label" :en="$tr('stat2_label', 'en')" :bn="$tr('stat2_label', 'bn')" />
            <x-admin.lang-field name="stat2_value" label="Stat 2 value" :en="$tr('stat2_value', 'en')" :bn="$tr('stat2_value', 'bn')" />
        </div>
    </div>

    <x-admin.image-field name="image" label="Screenshot" :current="$project->image" hint="JPG, PNG or WebP, up to 4 MB. Best size: 1440 × 900 (16:10), top of the homepage." />

    <div>
        <label for="color" class="block text-sm font-medium text-navy-900">Card colour *</label>
        <div class="mt-1.5 flex items-center gap-3">
            <input id="color" type="color" name="color" value="{{ old('color', $project->color ?: '#ffe5d5') }}" class="h-11 w-16 cursor-pointer rounded-xl border border-line bg-white p-1">
            <span class="text-xs text-muted">Soft, light colours work best behind dark text.</span>
        </div>
        @error('color') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="sort_order" class="block text-sm font-medium text-navy-900">Sort order</label>
        <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0" class="form-input mt-1.5 w-full">
    </div>

    <div class="sm:col-span-2">
        <label class="flex cursor-pointer items-center gap-2">
            <input type="hidden" name="is_published" value="0">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->is_published ?? true)) class="rounded border-slate-300 text-brand-600">
            <span class="text-sm font-medium text-navy-900">Show on the website</span>
        </label>
    </div>
</div>
