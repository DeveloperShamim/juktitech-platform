@php
    $whatsapp = \App\Models\Setting::get('contact.whatsapp', config('site.contact.whatsapp'));
    $whatsappDigits = preg_replace('/[^0-9]/', '', (string) $whatsapp);
@endphp
<nav aria-label="{{ __('Quick actions') }}" class="fixed inset-x-3 bottom-3 z-40 sm:hidden">
    <div class="mx-auto flex max-w-md items-center justify-between gap-1 rounded-full bg-brand-600 p-1.5 text-white shadow-glow ring-1 ring-white/20 backdrop-blur-md">
        <a href="{{ lroute('home') }}"
           @class(['flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full py-2 text-[0.6875rem] font-medium transition', 'bg-white text-brand-600 font-semibold' => lroute_is('home'), 'text-white/85 hover:text-white' => ! lroute_is('home')])>
            <x-ui.icon name="globe" class="size-4" />
            <span>{{ __('Home') }}</span>
        </a>
        <a href="{{ lroute('products.index') }}"
           @class(['flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full py-2 text-[0.6875rem] font-medium transition', 'bg-white text-brand-600 font-semibold' => lroute_is('products.*'), 'text-white/85 hover:text-white' => ! lroute_is('products.*')])>
            <x-ui.icon name="package" class="size-4" />
            <span>{{ __('Products') }}</span>
        </a>
        <a href="{{ lroute('pricing') }}"
           @class(['flex flex-1 flex-col items-center justify-center gap-0.5 rounded-full py-2 text-[0.6875rem] font-medium transition', 'bg-white text-brand-600 font-semibold' => lroute_is('pricing'), 'text-white/85 hover:text-white' => ! lroute_is('pricing')])>
            <x-ui.icon name="tag" class="size-4" />
            <span>{{ __('Pricing') }}</span>
        </a>
        @if ($whatsappDigits)
            <a href="https://wa.me/{{ $whatsappDigits }}" target="_blank" rel="noopener"
               class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white px-4 py-2.5 text-xs font-semibold text-brand-700 shadow-sm transition hover:bg-brand-50">
                <x-ui.icon name="message" class="size-4" />
                <span>WhatsApp</span>
            </a>
        @else
            <a href="{{ lroute('contact') }}"
               class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-white px-4 py-2.5 text-xs font-semibold text-brand-700 shadow-sm transition hover:bg-brand-50">
                <x-ui.icon name="arrow-up-right" class="size-4" />
                <span>{{ __('Let\'s Talk') }}</span>
            </a>
        @endif
    </div>
</nav>
