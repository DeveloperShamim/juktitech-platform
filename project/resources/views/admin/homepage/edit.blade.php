@use('App\Support\HomeText')
@use('App\Http\Controllers\Admin\HomepageController')
<x-layouts.admin title="Homepage">
    <div class="mx-auto max-w-4xl">
        <div>
            <h1 class="text-2xl font-bold text-navy-900">Homepage Text</h1>
            <p class="mt-1 text-[0.9375rem] text-muted">
                Change the headings and text of each homepage section. Leave a field empty to keep the built-in text, shown in grey.
                Wrap words in <code class="rounded bg-surface px-1">*asterisks*</code> to show them in the orange italic style.
            </p>
        </div>

        @if (session('success'))
            <div class="mt-4 rounded-xl bg-success-50 p-4 text-sm font-medium text-success-600 ring-1 ring-green-200">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.homepage.update') }}" class="mt-6 space-y-4">
            @csrf
            @method('PUT')

            @foreach ($sections as $title => $fields)
                <details class="card group p-6" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between">
                        <h2 class="text-base font-bold text-navy-900">{{ $title }}</h2>
                        <x-ui.icon name="chevron-down" class="size-5 text-slate-400 transition group-open:rotate-180" />
                    </summary>
                    <div class="mt-5 grid gap-6 sm:grid-cols-2">
                        @foreach ($fields as $key => [$label, $default, $type])
                            @php $input = HomepageController::inputName($key); @endphp
                            @if ($type === 'number')
                                <div>
                                    <label for="{{ $input }}" class="block text-sm font-medium text-navy-900">{{ $label }}</label>
                                    <input id="{{ $input }}" type="text" name="{{ $input }}" value="{{ old($input, HomeText::override($key, 'en')) }}"
                                           placeholder="{{ $default }}" class="form-input mt-1.5 w-full">
                                    @error($input) <p class="mt-1 text-xs text-danger-600">{{ $message }}</p> @enderror
                                </div>
                            @else
                                <x-admin.lang-field :name="$input" :label="$label" :multiline="$type === 'text'"
                                                    :en="HomeText::override($key, 'en')" :bn="HomeText::override($key, 'bn')"
                                                    :placeholder-en="HomeText::fallback($key, 'en')" :placeholder-bn="HomeText::fallback($key, 'bn')"
                                                    :hint="$type === 'list' ? 'Separate items with commas.' : null" />
                            @endif
                        @endforeach
                    </div>
                </details>
            @endforeach

            <div class="sticky bottom-4 flex justify-end">
                <x-ui.button type="submit" class="shadow-lift">Save Homepage Text</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.admin>
