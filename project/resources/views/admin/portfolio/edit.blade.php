<x-layouts.admin title="Edit Project">
    <div class="mx-auto max-w-3xl">
        <div>
            <a href="{{ route('admin.portfolio.index') }}" class="text-sm font-medium text-slate-500 hover:text-navy-900">← Back to portfolio</a>
            <h1 class="mt-1 text-2xl font-bold text-navy-900">Edit Project: {{ $item->title }}</h1>
        </div>

        <form method="POST" action="{{ route('admin.portfolio.update', $item) }}" enctype="multipart/form-data" class="card mt-6 p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="title_en" class="block text-sm font-medium text-navy-900">Title (English) *</label>
                    <input id="title_en" type="text" name="title_en" value="{{ old('title_en', $item->getTranslation('title', 'en', false)) }}" required class="form-input mt-1.5 w-full">
                    @error('title_en') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="title_bn" class="block text-sm font-medium text-navy-900">Title (Bangla)</label>
                    <input id="title_bn" type="text" name="title_bn" value="{{ old('title_bn', $item->getTranslation('title', 'bn', false)) }}" class="form-input mt-1.5 w-full">
                </div>

                <div>
                    <label for="slug" class="block text-sm font-medium text-navy-900">Slug *</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $item->slug) }}" required class="form-input mt-1.5 w-full font-mono text-sm">
                    @error('slug') <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium text-navy-900">Category</label>
                    <select id="category_id" name="category_id" class="form-input mt-1.5 w-full">
                        <option value="">None</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $item->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="project_url" class="block text-sm font-medium text-navy-900">Project URL</label>
                    <input id="project_url" type="url" name="project_url" value="{{ old('project_url', $item->project_url) }}" class="form-input mt-1.5 w-full">
                </div>

                <div class="sm:col-span-2">
                    <label for="description_en" class="block text-sm font-medium text-navy-900">Description (English)</label>
                    <textarea id="description_en" name="description_en" rows="3" class="form-input mt-1.5 w-full">{{ old('description_en', $item->getTranslation('description', 'en', false)) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label for="description_bn" class="block text-sm font-medium text-navy-900">Description (Bangla)</label>
                    <textarea id="description_bn" name="description_bn" rows="3" class="form-input mt-1.5 w-full">{{ old('description_bn', $item->getTranslation('description', 'bn', false)) }}</textarea>
                </div>

                <x-admin.image-field name="image" label="Project image" :current="$item->image" hint="JPG, PNG or WebP, up to 4 MB. Best size: 1600 × 1000. Without an image, an illustration is shown." />

                <div class="sm:col-span-2 flex items-center gap-6">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $item->is_published)) class="rounded border-slate-300 text-brand-600">
                        <span class="text-sm font-medium text-navy-900">Published</span>
                    </label>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_sample" value="1" @checked(old('is_sample', $item->is_sample)) class="rounded border-slate-300 text-brand-600">
                        <span class="text-sm font-medium text-navy-900">Mark as Sample Project</span>
                    </label>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-line">
                <a href="{{ route('admin.portfolio.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-surface">Cancel</a>
                <x-ui.button type="submit">Save Changes</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
