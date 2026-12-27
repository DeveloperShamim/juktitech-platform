@php
    $isBn = app()->getLocale() === 'bn';
    $waDigits = preg_replace('/\D/', '', (string) $whatsapp);
    $itemTitle = $order->items->first()?->description ?? 'JuktiTech Package';
    $waText = "Hello JuktiTech, I just placed order {$order->order_number} ({$itemTitle} — ৳".number_format($order->total).'). Please confirm my setup.';
@endphp

<x-layouts.site noindex :title="$isBn ? 'অর্ডার কনফার্ম হয়েছে' : 'Order Confirmed'">
    <section class="bg-gradient-to-b from-brand-50/60 via-surface to-surface py-14 sm:py-20">
        <div class="container-site max-w-2xl">
            <div class="rounded-[2rem] bg-white p-7 text-center shadow-hero ring-1 ring-line/80 sm:p-10">
                <div class="mx-auto inline-flex size-16 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-8 ring-emerald-50/70">
                    <x-ui.icon name="check" class="size-8" />
                </div>

                <h1 class="mt-5 text-2xl font-bold text-navy-900 sm:text-3xl">
                    {{ $isBn ? 'ধন্যবাদ! আপনার অর্ডার সফলভাবে গ্রহণ করা হয়েছে' : 'Thank You! Your Order Is Received' }}
                </h1>
                <p class="mt-2 text-sm text-muted sm:text-base">
                    {{ $isBn ? 'আমাদের টিম খুব দ্রুত আপনার নাম্বারে কল বা হোয়াটসঅ্যাপে যোগাযোগ করে সেটআপ শুরু করবে।' : 'Our team will contact you shortly via phone or WhatsApp to start your setup.' }}
                </p>

                <div class="mt-6 rounded-2xl bg-surface p-5 text-left ring-1 ring-line/70">
                    <dl class="grid grid-cols-1 gap-3 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs text-muted">{{ $isBn ? 'অর্ডার নাম্বার' : 'Order Number' }}</dt>
                            <dd class="mt-0.5 font-mono text-base font-bold text-brand-700">{{ $order->order_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">{{ $isBn ? 'প্যাকেজ' : 'Package' }}</dt>
                            <dd class="mt-0.5 font-semibold text-navy-900">{{ $itemTitle }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">{{ $isBn ? 'মোট মূল্য' : 'Total Amount' }}</dt>
                            <dd class="mt-0.5 font-bold text-navy-900">৳{{ number_format($order->total) }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-muted">{{ $isBn ? 'কাস্টমার' : 'Customer' }}</dt>
                            <dd class="mt-0.5 font-semibold text-navy-900">{{ $order->customer?->name }} ({{ $order->customer?->phone }})</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-7 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    @if ($waDigits)
                        <x-ui.button
                            :href="'https://wa.me/'.$waDigits.'?text='.urlencode($waText)"
                            external
                            variant="primary"
                            size="lg"
                            icon="arrow-up-right"
                            class="w-full shadow-glow sm:w-auto"
                        >
                            {{ $isBn ? 'হোয়াটসঅ্যাপে দ্রুত কনফার্ম করুন' : 'Fast-Track on WhatsApp' }}
                        </x-ui.button>
                    @endif
                    <x-ui.button :href="lroute('home')" variant="secondary" size="lg" class="w-full sm:w-auto">
                        {{ $isBn ? 'হোম পেজে ফিরে যান' : 'Back to Home' }}
                    </x-ui.button>
                </div>
            </div>
        </div>
    </section>
</x-layouts.site>
