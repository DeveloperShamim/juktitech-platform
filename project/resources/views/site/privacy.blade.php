<x-layouts.site :title="__('Privacy Policy')" :description="__('Our commitment to privacy, data protection, and confidentiality.')">
    <x-site.page-hero :eyebrow="__('Legal & Compliance')" :title="__('Privacy Policy')" :text="__('Our commitment to privacy, data protection, and confidentiality.')">
        <x-slot:breadcrumb>
            <li aria-hidden="true">/</li>
            <li aria-current="page" class="font-medium text-navy-900">{{ __('Privacy Policy') }}</li>
        </x-slot:breadcrumb>
    </x-site.page-hero>

    <section class="section">
        <div class="container-site max-w-4xl">
            <article class="card p-8 sm:p-12 space-y-8 text-[0.9375rem] leading-relaxed text-slate-700">
                <div>
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Introduction') }}</h2>
                    <p class="mt-3 text-muted leading-relaxed">
                        {{ __('At :name, we respect your privacy and are committed to protecting the personal and business information you share with us. This Privacy Policy outlines how we collect, use, and protect your data across our website and software services.', ['name' => config('site.name')]) }}
                    </p>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Information We Collect') }}</h2>
                    <p class="mt-2 text-muted">
                        {{ __('We collect information you provide directly to us when contacting us, requesting a software demo, or applying for services:') }}
                    </p>
                    <ul class="mt-4 space-y-2.5 text-muted">
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Contact Information: Name, business name, email address, phone number, and physical address.') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Project Details: Business requirements, custom specifications, and communication records.') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('Technical Access (When Applicable): Temporary server or hosting credentials provided voluntarily for installation. These credentials are stored using AES-256 encryption and discarded upon project completion.') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('How We Use Your Information') }}</h2>
                    <p class="mt-2 text-muted">
                        {{ __('The information we collect is used strictly for legitimate business purposes:') }}
                    </p>
                    <ul class="mt-4 space-y-2.5 text-muted">
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('To evaluate requirements, provide quotations, and respond to inquiries.') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('To deliver, configure, and install purchased software solutions.') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('To provide ongoing technical support, bug fixes, and customer assistance.') }}</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <x-ui.icon name="check" class="size-4 mt-1 text-brand-600 shrink-0" />
                            <span>{{ __('To communicate project updates and maintenance notices.') }}</span>
                        </li>
                    </ul>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Data Protection & Security') }}</h2>
                    <p class="mt-2 text-muted leading-relaxed">
                        {{ __('We implement strict organizational and technical measures to secure your information against unauthorized access, disclosure, or misuse. We never sell, rent, or trade your personal or business data to third-party marketers.') }}
                    </p>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Third-Party Integrations') }}</h2>
                    <p class="mt-2 text-muted leading-relaxed">
                        {{ __('Our software can integrate with third-party service providers (such as payment gateways, courier APIs, and SMS gateways). When configuring these integrations, clients provide their own merchant API keys. Jukti Tech does not retain access to your live financial transactions or customer logs.') }}
                    </p>
                </div>

                <div class="border-t border-line pt-6">
                    <h2 class="text-xl font-bold text-navy-900">{{ __('Contact Us About Privacy') }}</h2>
                    <p class="mt-2 text-muted leading-relaxed">
                        {{ __('If you have questions regarding this Privacy Policy or wish to request an update to your records, please reach out to our team.') }}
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
