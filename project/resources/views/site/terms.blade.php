<x-layouts.site :title="__('Terms and Conditions')" :description="__('Clear and transparent terms for software purchases, custom development, and services.')">
    <x-site.page-hero :eyebrow="__('Legal & Compliance')" :title="__('Terms and Conditions')" :text="__('Clear and transparent terms for software purchases, custom development, and services.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('Terms and Conditions') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    <section class="section">
        <div class="container-site max-w-4xl">
            <article class="card p-8 sm:p-12 space-y-8 text-[0.9375rem] leading-relaxed text-slate-700">
                <div>
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Agreement to Terms') }}</h2>
                    <p class="mt-3 text-muted leading-relaxed">
                        {{ __('By accessing our website, purchasing our software packages, or commissioning custom development services from :name, you agree to be bound by these Terms and Conditions.', ['name' => config('site.name')]) }}
                    </p>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Software Licensing & Ownership') }}</h2>
                    <p class="mt-2 text-muted">
                        {{ __('We believe in transparent software ownership without hidden recurring fees:') }}
                    </p>
                    <ul class="mt-4 space-y-2.5 text-muted">
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Full Source Code: When purchasing our ready-made software (e.g. E-commerce Software), you receive full unencrypted source code upon completion of payment.') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Self-Hosting: You are granted perpetual rights to deploy, host, and customize the software on your own servers without paying per-user or recurring software license fees.') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Non-Redistribution: Unless explicitly agreed under a white-label or agency license, you may not resell, sub-license, or publicly distribute the core source code as an open template or competing product.') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Scope Confirmation & Change Requests') }}</h2>
                    <p class="mt-2 text-muted leading-relaxed">
                        {{ __('Before commencing any custom development or package setup, we agree on a written scope with you. Any features, third-party integrations, or modifications requested beyond the agreed scope will be evaluated and quoted separately.') }}
                    </p>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Client Responsibilities') }}</h2>
                    <p class="mt-2 text-muted">
                        {{ __('To ensure smooth delivery and installation, the client is responsible for providing:') }}
                    </p>
                    <ul class="mt-4 space-y-2.5 text-muted">
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Valid domain name and cPanel/VPS hosting environment meeting technical specifications (PHP 8+, MySQL).') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Necessary merchant credentials for third-party services (payment gateways, courier APIs, SMS gateways).') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Timely feedback, business content, and approval during the development and testing phases.') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Payment Terms & Delivery') }}</h2>
                    <p class="mt-2 text-muted leading-relaxed">
                        {{ __('Package prices are fixed and one-time. Standard payment structure requires an agreed initial deposit prior to work commencing, with the remaining balance due upon deployment and testing handover.') }}
                    </p>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Warranty & Technical Support') }}</h2>
                    <p class="mt-2 text-muted leading-relaxed">
                        {{ __('Every package includes defined handover and support terms. During the applicable support period (e.g. 30 days for Premium packages), we resolve any software bugs or configuration defects within the agreed scope at no extra charge.') }}
                    </p>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Questions About Our Terms') }}</h2>
                    <p class="mt-2 text-muted leading-relaxed">
                        {{ __('Have questions about our terms or need a custom agreement for your enterprise? Contact us today.') }}
                    </p>
                    <div class="mt-6">
                        <x-ui.button :href="lroute('contact')" icon="arrow-right">{{ __('Contact Us') }}</x-ui.button>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <x-site.cta-band />
</x-layouts.site>
