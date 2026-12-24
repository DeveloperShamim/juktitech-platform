{{-- Marks demo content so it is never mistaken for a real product or project. --}}
@if (config('site.show_sample_labels'))
    <span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full bg-warning-50 px-2 py-0.5 text-[0.6875rem] font-semibold tracking-wide text-warning-600 uppercase ring-1 ring-inset ring-amber-200']) }}>{{ __('Sample') }}</span>
@endif
