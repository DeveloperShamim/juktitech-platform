@props(['faqs'])
<div x-data="{ active: 0 }" {{ $attributes->merge(['class' => 'space-y-3']) }}>
    @foreach ($faqs as $i => $faq)
        <div class="rounded-[1.5rem] bg-white">
            <h3>
                <button type="button"
                        class="flex w-full items-center justify-between gap-4 px-5 py-4.5 text-left text-base font-medium text-navy-900 sm:px-6"
                        @click="active = active === {{ $i }} ? null : {{ $i }}"
                        :aria-expanded="(active === {{ $i }}).toString()"
                        aria-controls="faq-panel-{{ $i }}">
                    <span>{{ $faq['q'] }}</span>
                    <span class="inline-flex size-7 shrink-0 items-center justify-center rounded-full bg-surface text-navy-900 transition-transform duration-200" :class="active === {{ $i }} && 'rotate-180'">
                        <x-ui.icon name="chevron-down" class="size-4" />
                    </span>
                </button>
            </h3>
            <div id="faq-panel-{{ $i }}" x-show="active === {{ $i }}" x-collapse @if ($i !== 0) x-cloak @endif>
                <p class="px-5 pb-5 text-[0.9375rem] leading-relaxed text-muted sm:px-6 sm:pr-16">{{ $faq['a'] }}</p>
            </div>
        </div>
    @endforeach
</div>
