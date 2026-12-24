@props([
    'name',                 // base name: inputs are {name}_en and {name}_bn
    'label',
    'en' => '',
    'bn' => '',
    'multiline' => false,
    'required' => false,
    'placeholderEn' => null,
    'placeholderBn' => null,
    'hint' => null,
])
{{-- One field in English and Bangla, side by side. --}}
<div {{ $attributes->merge(['class' => 'sm:col-span-2']) }}>
    <div class="grid gap-4 sm:grid-cols-2">
        @foreach (['en' => 'English', 'bn' => 'Bangla'] as $lang => $language)
            @php
                $field = "{$name}_{$lang}";
                $value = old($field, $lang === 'en' ? $en : $bn);
                $placeholder = $lang === 'en' ? $placeholderEn : $placeholderBn;
            @endphp
            <div>
                <label for="{{ $field }}" class="block text-sm font-medium text-navy-900">
                    {{ $label }} ({{ $language }}){{ $required && $lang === 'en' ? ' *' : '' }}
                </label>
                @if ($multiline)
                    <textarea id="{{ $field }}" name="{{ $field }}" rows="3" @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                              @if ($lang === 'bn') lang="bn" @endif @required($required && $lang === 'en')
                              class="form-input mt-1.5 w-full !rounded-2xl">{{ $value }}</textarea>
                @else
                    <input id="{{ $field }}" type="text" name="{{ $field }}" value="{{ $value }}" @if ($placeholder) placeholder="{{ $placeholder }}" @endif
                           @if ($lang === 'bn') lang="bn" @endif @required($required && $lang === 'en')
                           class="form-input mt-1.5 w-full">
                @endif
                @error($field) <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
            </div>
        @endforeach
    </div>
    @if ($hint)<p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>@endif
</div>
