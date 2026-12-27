@php
    $isBn = app()->getLocale() === 'bn';
    $pkgName = $package->name;
    $includedItems = $package->items->where('is_included', true);
    $waDigits = preg_replace('/\D/', '', (string) $whatsapp);
    $paymentNumber = $phone ?: '+880 1410-017015';
@endphp

<x-layouts.site :dock="false" noindex
    :title="($isBn ? 'অর্ডার করুন — ' : 'Buy Now — ').$pkgName"
    :description="$isBn ? 'মাত্র ৩–৫ দিনে আপনার ই-কমার্স ওয়েবসাইট অর্ডার করুন।' : 'Order your automated e-commerce website and launch in 3–5 days.'"
>
    @push('tracking-head')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jtTrack) {
            window.jtTrack('begin_checkout', {
                content_name: @json($package->getTranslation('name', 'en').' Package'),
                content_category: 'package',
                content_ids: [@json((string) $package->id)],
                value: {{ (int) $package->price }}
            });
        }
    });
    </script>
    @endpush

    <section class="relative overflow-hidden bg-gradient-to-b from-brand-50/70 via-surface to-surface py-6 sm:py-12 lg:py-14">
        <div class="container-site">
            {{-- Breadcrumb --}}
            <nav class="mb-4 text-xs text-muted sm:mb-6 sm:text-sm" aria-label="Breadcrumb">
                <ol class="inline-flex flex-wrap items-center gap-1.5 rounded-full bg-white/90 px-3.5 py-1.5 ring-1 ring-line/80">
                    <li><a href="{{ lroute('home') }}" class="hover:text-navy-900">{{ __('Home') }}</a></li>
                    <li aria-hidden="true" class="text-line">/</li>
                    <li><a href="{{ lroute('pricing') }}" class="hover:text-navy-900">{{ __('Pricing') }}</a></li>
                    <li aria-hidden="true" class="text-line">/</li>
                    <li class="font-semibold text-navy-900">{{ $isBn ? 'অর্ডার চেকআউট' : 'Buy Now Checkout' }}</li>
                </ol>
            </nav>

            {{-- Package Switcher Pills (horizontal scroll on mobile, wrap on desktop) --}}
            @if ($allPackages->count() > 1)
                <div class="mb-5 flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar sm:mb-6 sm:flex-wrap sm:overflow-visible sm:pb-0">
                    <span class="shrink-0 text-xs font-semibold tracking-wide text-muted uppercase">{{ $isBn ? 'প্যাকেজ:' : 'Package:' }}</span>
                    @foreach ($allPackages as $p)
                        <a href="{{ lroute('checkout', array_filter(['slug' => $p->slug, 'product' => $selectedStore])) }}"
                           @class([
                               'inline-flex shrink-0 items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold transition',
                               'bg-brand-600 text-white shadow-sm' => $p->id === $package->id,
                               'bg-white text-navy-900 ring-1 ring-line hover:bg-brand-50' => $p->id !== $package->id,
                           ])>
                            <span>{{ $p->name }}</span>
                            <span class="opacity-80">৳{{ number_format($p->price) }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Mobile Compact Order Strip (visible below lg) --}}
            <div class="mb-5 flex items-center justify-between gap-3 rounded-2xl bg-white p-4 shadow-card ring-1 ring-line/80 lg:hidden">
                <div class="min-w-0">
                    <span class="block text-[11px] font-bold tracking-wide text-brand-600 uppercase">{{ $isBn ? 'সিলেক্টেড প্যাকেজ' : 'Selected Package' }}</span>
                    <p class="truncate text-base font-bold text-navy-900">{{ $pkgName }}</p>
                </div>
                <div class="shrink-0 text-right">
                    <span class="block text-xl font-extrabold text-navy-900">৳{{ number_format($package->price) }}</span>
                    <span class="block text-[11px] font-medium text-brand-700">{{ $isBn ? 'এককালীন · ০% কমিশন' : 'One-time · 0% fee' }}</span>
                </div>
            </div>

            <div class="grid items-start gap-6 lg:grid-cols-[1.25fr_0.9fr] lg:gap-8">
                {{-- Left: Checkout Form --}}
                <div class="rounded-3xl bg-white p-5 shadow-card ring-1 ring-line/80 sm:rounded-[1.75rem] sm:p-8"
                     x-data="{ payment: '{{ old('payment_option', 'pay_later') }}' }">
                    <div class="border-b border-line pb-5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-700 ring-1 ring-brand-200/70">
                            {{ $isBn ? '৩–৫ দিনে ডেলিভারি · ০% কমিশন' : '3–5 Days Delivery · 0% Commission' }}
                        </span>
                        <h1 class="mt-3 text-2xl font-bold tracking-tight text-navy-900 sm:text-3xl">
                            {{ $isBn ? 'আপনার অর্ডার সম্পন্ন করুন' : 'Complete Your Order' }}
                        </h1>
                        <p class="mt-1.5 text-sm text-muted">
                            {{ $isBn ? 'নিচের তথ্য দিন—আমাদের টিম ৩০ মিনিটের মধ্যে কল বা হোয়াটসঅ্যাপে আপনার স্টোর সেটআপ শুরু করবে।' : 'Fill in your details below — our team will reach out within 30 minutes to begin your store setup.' }}
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="mt-5 rounded-2xl bg-danger-50 p-4 text-sm text-danger-700 ring-1 ring-danger-200">
                            <p class="font-semibold">{{ $isBn ? 'অনুগ্রহ করে নিচের তথ্যগুলো চেক করুন:' : 'Please check the form fields:' }}</p>
                            <ul class="mt-1.5 list-disc space-y-1 pl-5 text-xs">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ lroute('checkout.store', ['slug' => $package->slug]) }}" class="mt-6 space-y-6">
                        @csrf
                        {{-- Honeypot --}}
                        <input type="text" name="company_website" value="" class="hidden" tabindex="-1" autocomplete="off">

                        @php($n = count($stores) > 1 ? 1 : 0)
                        @if (count($stores) > 1)
                            {{-- 1. Store: the packages are the same for every ready-made store, so ask which one. --}}
                            <fieldset>
                                <legend class="text-sm font-bold tracking-wide text-navy-900 uppercase">
                                    {{ $isBn ? '১. কোন স্টোরটি চান?' : '1. Choose your store' }} <span class="text-danger-600">*</span>
                                </legend>
                                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    @foreach ($stores as $store)
                                        <label class="group relative flex cursor-pointer items-center gap-3 rounded-2xl bg-white p-3 ring-1 ring-line transition hover:ring-brand-300 has-[:checked]:bg-brand-50 has-[:checked]:ring-2 has-[:checked]:ring-brand-600">
                                            <input type="radio" name="product" value="{{ $store['slug'] }}" class="peer sr-only" required @checked($selectedStore === $store['slug'])>
                                            <span class="block h-14 w-20 shrink-0 overflow-hidden rounded-lg bg-surface ring-1 ring-line/70">
                                                @if (! empty($store['image_small']))
                                                    <img src="{{ asset($store['image_small']) }}" alt="" loading="lazy" class="size-full object-cover object-top">
                                                @endif
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block text-sm font-semibold leading-snug text-navy-900">{{ $store['name'] }}</span>
                                                @if (! empty($store['demo_url']))
                                                    <a href="{{ $store['demo_url'] }}" target="_blank" rel="noopener" class="mt-0.5 inline-flex items-center gap-1 text-xs font-medium text-brand-600 hover:text-brand-700">
                                                        {{ __('Live Demo') }} <x-ui.icon name="external" class="size-3.5" />
                                                    </a>
                                                @endif
                                            </span>
                                            <span class="inline-flex size-5 shrink-0 items-center justify-center rounded-full ring-1 ring-line peer-checked:bg-brand-600 peer-checked:ring-brand-600" aria-hidden="true">
                                                <x-ui.icon name="check" class="size-3 text-white" />
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endif

                        {{-- Customer Information --}}
                        <div>
                            <h2 class="text-sm font-bold tracking-wide text-navy-900 uppercase">
                                {{ $isBn ? ['১', '২'][$n].'. আপনার তথ্য' : ($n + 1).'. Your Information' }}
                            </h2>
                            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-navy-900">
                                        {{ $isBn ? 'আপনার নাম' : 'Full Name' }} <span class="text-danger-600">*</span>
                                    </label>
                                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                                           placeholder="{{ $isBn ? 'যেমন: মো. রাফি আহমেদ' : 'e.g. Rafi Ahmed' }}"
                                           class="form-input mt-1.5 w-full">
                                </div>

                                <div>
                                    <label for="phone" class="block text-sm font-medium text-navy-900">
                                        {{ $isBn ? 'মোবাইল / হোয়াটসঅ্যাপ নাম্বার' : 'Phone / WhatsApp Number' }} <span class="text-danger-600">*</span>
                                    </label>
                                    <input id="phone" name="phone" type="tel" required value="{{ old('phone') }}"
                                           placeholder="017XX-XXXXXX"
                                           class="form-input mt-1.5 w-full">
                                </div>

                                <div>
                                    <label for="business_name" class="block text-sm font-medium text-navy-900">
                                        {{ $isBn ? 'বিজনেস বা শপের নাম' : 'Business / Store Name' }} <span class="text-danger-600">*</span>
                                    </label>
                                    <input id="business_name" name="business_name" type="text" required value="{{ old('business_name') }}"
                                           placeholder="{{ $isBn ? 'যেমন: ভ্যান্টর শপ বিডি' : 'e.g. Vantor Shop BD' }}"
                                           class="form-input mt-1.5 w-full">
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-navy-900">
                                        {{ $isBn ? 'ইমেইল (ঐচ্ছিক)' : 'Email Address (Optional)' }}
                                    </label>
                                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                                           placeholder="you@example.com"
                                           class="form-input mt-1.5 w-full">
                                </div>

                                <div class="sm:col-span-2">
                                    <label for="domain_name" class="block text-sm font-medium text-navy-900">
                                        {{ $isBn ? 'পছন্দের ডোমেইন নাম (যদি থাকে)' : 'Preferred Domain Name (Optional)' }}
                                    </label>
                                    <input id="domain_name" name="domain_name" type="text" value="{{ old('domain_name') }}"
                                           placeholder="e.g. yourbrand.com"
                                           class="form-input mt-1.5 w-full">
                                </div>
                            </div>
                        </div>

                        {{-- 2. Payment Method --}}
                        <div class="border-t border-line pt-6">
                            <h2 class="text-sm font-bold tracking-wide text-navy-900 uppercase">
                                {{ $isBn ? ['২', '৩'][$n].'. পেমেন্ট মাধ্যম' : ($n + 2).'. Payment Option' }}
                            </h2>

                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl p-3.5 ring-1 transition sm:p-4"
                                       :class="payment === 'pay_later' ? 'bg-brand-50/70 ring-2 ring-brand-600' : 'bg-surface/60 ring-line hover:bg-surface'">
                                    <input type="radio" name="payment_option" value="pay_later" x-model="payment" class="mt-1 shrink-0 accent-brand-600">
                                    <div class="min-w-0">
                                        <span class="block text-sm font-bold text-navy-900">{{ $isBn ? 'আগে কল/কনফার্ম, পরে পেমেন্ট' : 'Confirm Order First' }}</span>
                                        <span class="mt-0.5 block text-xs text-muted">{{ $isBn ? 'কথা বলে নিশ্চিত হয়ে তারপর পেমেন্ট করুন' : 'Book now, pay after consultation' }}</span>
                                    </div>
                                </label>

                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl p-3.5 ring-1 transition sm:p-4"
                                       :class="payment === 'bkash' ? 'bg-brand-50/70 ring-2 ring-brand-600' : 'bg-surface/60 ring-line hover:bg-surface'">
                                    <input type="radio" name="payment_option" value="bkash" x-model="payment" class="mt-1 shrink-0 accent-brand-600">
                                    <div class="min-w-0">
                                        <span class="block text-sm font-bold text-navy-900">bKash</span>
                                        <span class="mt-0.5 block text-xs text-muted">{{ $isBn ? 'বিকাশ সেন্ড মানি / পেমেন্ট' : 'Instant bKash payment' }}</span>
                                    </div>
                                </label>

                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl p-3.5 ring-1 transition sm:p-4"
                                       :class="payment === 'nagad' ? 'bg-brand-50/70 ring-2 ring-brand-600' : 'bg-surface/60 ring-line hover:bg-surface'">
                                    <input type="radio" name="payment_option" value="nagad" x-model="payment" class="mt-1 shrink-0 accent-brand-600">
                                    <div class="min-w-0">
                                        <span class="block text-sm font-bold text-navy-900">Nagad</span>
                                        <span class="mt-0.5 block text-xs text-muted">{{ $isBn ? 'নগদ সেন্ড মানি / পেমেন্ট' : 'Instant Nagad payment' }}</span>
                                    </div>
                                </label>

                                <label class="flex cursor-pointer items-start gap-3 rounded-2xl p-3.5 ring-1 transition sm:p-4"
                                       :class="payment === 'bank' ? 'bg-brand-50/70 ring-2 ring-brand-600' : 'bg-surface/60 ring-line hover:bg-surface'">
                                    <input type="radio" name="payment_option" value="bank" x-model="payment" class="mt-1 shrink-0 accent-brand-600">
                                    <div class="min-w-0">
                                        <span class="block text-sm font-bold text-navy-900">{{ $isBn ? 'ব্যাংক ট্রান্সফার' : 'Bank Transfer' }}</span>
                                        <span class="mt-0.5 block text-xs text-muted">{{ $isBn ? 'অর্ডার কনফার্ম হলে ব্যাংক ডিটেইলস পাবেন' : 'Bank details shared upon confirmation' }}</span>
                                    </div>
                                </label>
                            </div>

                            {{-- bKash / Nagad Payment Instructions --}}
                            <div x-show="payment === 'bkash' || payment === 'nagad'" x-cloak
                                 class="mt-4 rounded-2xl bg-brand-50/80 p-4 ring-1 ring-brand-200/80">
                                <p class="text-sm font-semibold text-navy-900">
                                    {{ $isBn ? 'পেমেন্ট নাম্বার:' : 'Send payment to:' }}
                                    <span class="ml-1 font-bold text-brand-700">{{ $paymentNumber }}</span>
                                    <span class="ml-1 text-xs font-normal text-muted">({{ $isBn ? 'মোট: ' : 'Total: ' }}৳{{ number_format($package->price) }})</span>
                                </p>
                                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="sender_number" class="block text-xs font-semibold text-navy-900">{{ $isBn ? 'যে নাম্বার থেকে পাঠিয়েছেন' : 'Sender Number' }}</label>
                                        <input id="sender_number" name="sender_number" type="text" value="{{ old('sender_number') }}" placeholder="01XXXXXXXXX" class="form-input mt-1 w-full bg-white">
                                    </div>
                                    <div>
                                        <label for="transaction_ref" class="block text-xs font-semibold text-navy-900">{{ $isBn ? 'ট্রানজেকশন আইডি (TrxID)' : 'Transaction ID (TrxID)' }} <span class="text-danger-600">*</span></label>
                                        <input id="transaction_ref" name="transaction_ref" type="text" value="{{ old('transaction_ref') }}" placeholder="e.g. BKA9X2M4P1" class="form-input mt-1 w-full bg-white">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Additional Notes --}}
                        <div>
                            <label for="notes" class="block text-sm font-medium text-navy-900">
                                {{ $isBn ? 'বিশেষ কোনো চাহিদা বা নোট (ঐচ্ছিক)' : 'Project Notes (Optional)' }}
                            </label>
                            <textarea id="notes" name="notes" rows="3"
                                      placeholder="{{ $isBn ? 'আপনার প্রোডাক্ট ক্যাটাগরি বা কোনো বিশেষ ফিচারের কথা লিখুন...' : 'Tell us about your products or any custom feature needs...' }}"
                                      class="form-input mt-1.5 w-full rounded-2xl">{{ old('notes') }}</textarea>
                        </div>

                        <x-ui.button type="submit" variant="primary" size="lg" icon="arrow-up-right" class="w-full cursor-pointer font-semibold shadow-glow">
                            {{ $isBn ? 'অর্ডার কনফার্ম করুন — ৳'.number_format($package->price) : 'Place Order — ৳'.number_format($package->price) }}
                        </x-ui.button>
                    </form>
                </div>

                {{-- Right: Order Summary Card --}}
                <aside class="space-y-4 lg:sticky lg:top-24">
                    <div class="rounded-3xl bg-white p-5 shadow-card ring-1 ring-line/80 sm:rounded-[1.75rem] sm:p-6">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-bold tracking-wide text-brand-600 uppercase">{{ $isBn ? 'সিলেক্টেড প্যাকেজ' : 'Selected Package' }}</span>
                            @if ($package->is_highlighted)
                                <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-xs font-semibold text-brand-700">{{ __('Most popular') }}</span>
                            @endif
                        </div>

                        <h2 class="mt-2 text-2xl font-bold text-navy-900">{{ $pkgName }}</h2>
                        @if ($package->summary)
                            <p class="mt-1 text-sm text-muted">{{ $package->summary }}</p>
                        @endif

                        <div class="mt-5 rounded-2xl bg-brand-50 p-4 ring-1 ring-brand-200/70">
                            <div class="flex items-baseline justify-between">
                                <span class="text-sm font-medium text-muted">{{ $isBn ? 'এককালীন মূল্য' : 'One-time total' }}</span>
                                <span class="text-3xl font-extrabold text-navy-900">৳{{ number_format($package->price) }}</span>
                            </div>
                            <p class="mt-1 text-xs font-medium text-brand-700">
                                {{ $isBn ? 'কোনো মাসিক চার্জ বা সেলস কমিশন নেই।' : 'Zero monthly fee and 0% sales commission.' }}
                            </p>
                        </div>

                        @if ($includedItems->isNotEmpty())
                            <div class="mt-5 border-t border-line pt-5">
                                <p class="mb-3 text-xs font-bold tracking-wide text-muted uppercase">{{ $isBn ? 'এই প্যাকেজে যা যা থাকছে:' : 'Included features:' }}</p>
                                <ul class="space-y-2.5 text-sm text-ink">
                                    @foreach ($includedItems as $item)
                                        <li class="flex items-start gap-2.5">
                                            <span class="mt-0.5 inline-flex size-5 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600 ring-1 ring-brand-200/70">
                                                <x-ui.icon name="check" class="size-3" />
                                            </span>
                                            <span>{{ $item->label }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    {{-- Direct WhatsApp Help Box --}}
                    @if ($waDigits)
                        <div class="rounded-2xl bg-navy-900 p-5 text-white">
                            <p class="text-sm font-semibold">{{ $isBn ? 'অর্ডার করার আগে কথা বলতে চান?' : 'Have a question before ordering?' }}</p>
                            <p class="mt-1 text-xs text-white/75">{{ $isBn ? 'সরাসরি হোয়াটসঅ্যাপে মেসেজ করুন—আমাদের টিম আপনাকে গাইড করবে।' : 'Chat directly with our team on WhatsApp for instant guidance.' }}</p>
                            <a href="https://wa.me/{{ $waDigits }}?text={{ urlencode('Hello JuktiTech, I want to order the '.$package->getTranslation('name', 'en').' package.') }}"
                               target="_blank" rel="noopener"
                               class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-full bg-white px-4 py-2.5 text-xs font-bold text-navy-900 transition hover:bg-brand-50">
                                {{ $isBn ? 'হোয়াটসঅ্যাপে কথা বলুন' : 'Chat on WhatsApp' }}
                            </a>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
</x-layouts.site>
