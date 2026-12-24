<x-layouts.admin title="Edit Product">
    <div class="mx-auto max-w-4xl">
        <div class="flex items-center justify-between">
            <div>
                <a href="{{ route('admin.products.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to products</a>
                <h1 class="mt-1 text-2xl font-bold text-navy-900">Edit Product: {{ $product->name }}</h1>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="card mt-6 p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="name_en" class="block text-sm font-medium text-navy-900">Name (English) *</label>
                    <input id="name_en" type="text" name="name_en" value="{{ old('name_en', $product->getTranslation('name', 'en', false)) }}" required class="form-input mt-1.5 w-full">
                    @error('name_en') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="name_bn" class="block text-sm font-medium text-navy-900">Name (Bangla)</label>
                    <input id="name_bn" type="text" name="name_bn" value="{{ old('name_bn', $product->getTranslation('name', 'bn', false)) }}" class="form-input mt-1.5 w-full">
                    @error('name_bn') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-navy-900">Slug *</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $product->slug) }}" required class="form-input mt-1.5 w-full font-mono text-sm">
                    @error('slug') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium text-navy-900">Category</label>
                    <select id="category_id" name="category_id" class="form-input mt-1.5 w-full">
                        <option value="">None</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="starting_price" class="block text-sm font-medium text-navy-900">Starting Price (BDT)</label>
                    <input id="starting_price" type="number" name="starting_price" value="{{ old('starting_price', $product->starting_price) }}" min="0" class="form-input mt-1.5 w-full">
                    @error('starting_price') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="status" class="block text-sm font-medium text-navy-900">Status *</label>
                    <select id="status" name="status" class="form-input mt-1.5 w-full">
                        @foreach ($statuses as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('status', $product->status->value) === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="demo_url" class="block text-sm font-medium text-navy-900">Live Demo URL</label>
                    <input id="demo_url" type="url" name="demo_url" value="{{ old('demo_url', $product->demo_url) }}" placeholder="https://demo.example.com" class="form-input mt-1.5 w-full">
                    @error('demo_url') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>

                <div class="sm:col-span-2">
                    <label for="short_description_en" class="block text-sm font-medium text-navy-900">Short Description (English)</label>
                    <textarea id="short_description_en" name="short_description_en" rows="2" class="form-input mt-1.5 w-full">{{ old('short_description_en', $product->getTranslation('short_description', 'en', false)) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label for="short_description_bn" class="block text-sm font-medium text-navy-900">Short Description (Bangla)</label>
                    <textarea id="short_description_bn" name="short_description_bn" rows="2" class="form-input mt-1.5 w-full">{{ old('short_description_bn', $product->getTranslation('short_description', 'bn', false)) }}</textarea>
                </div>

                <div class="sm:col-span-2">
                    <label for="description_en" class="block text-sm font-medium text-navy-900">Full Description (English)</label>
                    <textarea id="description_en" name="description_en" rows="4" class="form-input mt-1.5 w-full">{{ old('description_en', $product->getTranslation('description', 'en', false)) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label for="description_bn" class="block text-sm font-medium text-navy-900">Full Description (Bangla)</label>
                    <textarea id="description_bn" name="description_bn" rows="4" class="form-input mt-1.5 w-full">{{ old('description_bn', $product->getTranslation('description', 'bn', false)) }}</textarea>
                </div>

                <x-admin.image-field name="thumbnail" label="Thumbnail image" :current="$product->thumbnail" hint="JPG, PNG or WebP, up to 4 MB. Best size: 1600 × 1000. Without an image, an illustration is shown." />

                <div class="sm:col-span-2 flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured)) class="rounded border-slate-300 text-brand-600">
                        <span class="text-sm font-medium text-navy-900">Feature on homepage</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_sample" value="1" @checked(old('is_sample', $product->is_sample)) class="rounded border-slate-300 text-brand-600">
                        <span class="text-sm font-medium text-navy-900">Mark as Sample product</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.products.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Save Changes</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
