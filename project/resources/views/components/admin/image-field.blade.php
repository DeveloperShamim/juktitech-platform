@props([
    'name',                 // file input name
    'label',
    'current' => null,      // current image path relative to public/
    'hint' => null,
    'accept' => 'image/png,image/jpeg,image/webp',
    'removable' => true,
])
{{-- Image upload with a preview of the current image and an optional "remove" checkbox. --}}
<div {{ $attributes->merge(['class' => 'sm:col-span-2']) }}>
    <label for="{{ $name }}" class="block text-sm font-medium text-navy-900">{{ $label }}</label>
    <div class="mt-1.5 flex flex-col gap-4 sm:flex-row sm:items-center">
        @if ($current)
            <img src="{{ asset($current) }}" alt="" class="h-20 w-32 shrink-0 rounded-xl bg-surface object-contain ring-1 ring-line">
        @else
            <span class="inline-flex h-20 w-32 shrink-0 items-center justify-center rounded-xl bg-surface text-xs text-muted ring-1 ring-line">No image</span>
        @endif
        <div class="flex-1 space-y-2">
            <input id="{{ $name }}" type="file" name="{{ $name }}" accept="{{ $accept }}"
                   class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-full file:border-0 file:bg-navy-900 file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-navy-800">
            @if ($current && $removable)
                <label class="flex cursor-pointer items-center gap-2 text-sm text-slate-600">
                    <input type="checkbox" name="remove_{{ $name }}" value="1" class="rounded border-slate-300 text-brand-600"> Remove current image
                </label>
            @endif
            @if ($hint)<p class="text-xs text-muted">{{ $hint }}</p>@endif
        </div>
    </div>
    @error($name) <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
</div>
