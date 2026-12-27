@props(['title' => 'Dashboard'])
@php
    $user = auth()->user();
    // Sidebar navigation. Each item is shown only if the user has its permission.
    $nav = [
        'Overview' => [
            ['label' => 'Dashboard', 'icon' => 'dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'can' => 'dashboard.view'],
        ],
        'Sales' => [
            ['label' => 'Orders', 'icon' => 'cart', 'route' => 'admin.orders.index', 'active' => 'admin.orders.*', 'can' => 'orders.view'],
            ['label' => 'Customers', 'icon' => 'users', 'route' => 'admin.customers.index', 'active' => 'admin.customers.*', 'can' => 'customers.view'],
            ['label' => 'Payments', 'icon' => 'card', 'route' => 'admin.payments.index', 'active' => 'admin.payments.*', 'can' => 'payments.view'],
            ['label' => 'Installations', 'icon' => 'server', 'route' => 'admin.installations.index', 'active' => 'admin.installations.*', 'can' => 'delivery.view'],
            ['label' => 'Customizations', 'icon' => 'wrench', 'route' => 'admin.customizations.index', 'active' => 'admin.customizations.*', 'can' => 'delivery.view'],
        ],
        'Catalog' => [
            ['label' => 'Products', 'icon' => 'package', 'route' => 'admin.products.index', 'active' => 'admin.products.*', 'can' => 'products.view'],
            ['label' => 'Pricing', 'icon' => 'tag', 'route' => 'admin.pricing.index', 'active' => 'admin.pricing.*', 'can' => 'pricing.view'],
            ['label' => 'Services', 'icon' => 'layers', 'route' => 'admin.services.index', 'active' => 'admin.services.*', 'can' => 'content.manage'],
            ['label' => 'Portfolio', 'icon' => 'image', 'route' => 'admin.portfolio.index', 'active' => 'admin.portfolio.*', 'can' => 'content.manage'],
        ],
        'Engagement' => [
            ['label' => 'Campaign', 'icon' => 'gift', 'route' => 'admin.campaign.index', 'active' => 'admin.campaign.*', 'can' => 'applications.view'],
            ['label' => 'Inbox', 'icon' => 'mail', 'route' => 'admin.inbox.index', 'active' => 'admin.inbox.*', 'can' => 'messages.view'],
            ['label' => 'Messages', 'icon' => 'message', 'route' => 'admin.messages.index', 'active' => 'admin.messages.*', 'can' => 'messages.view'],
            ['label' => 'FAQs', 'icon' => 'help', 'route' => 'admin.faqs.index', 'active' => 'admin.faqs.*', 'can' => 'content.manage'],
        ],
        'Website' => [
            ['label' => 'Homepage', 'icon' => 'dashboard', 'route' => 'admin.homepage.edit', 'active' => 'admin.homepage.*', 'can' => 'content.manage'],
            ['label' => 'Featured Projects', 'icon' => 'briefcase', 'route' => 'admin.featured-projects.index', 'active' => 'admin.featured-projects.*', 'can' => 'content.manage'],
            ['label' => 'Tools Strip', 'icon' => 'layers', 'route' => 'admin.tech-stack.index', 'active' => 'admin.tech-stack.*', 'can' => 'content.manage'],
            ['label' => 'Integrations', 'icon' => 'server', 'route' => 'admin.integrations.index', 'active' => 'admin.integrations.*', 'can' => 'settings.view'],
            ['label' => 'Settings', 'icon' => 'settings', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'can' => 'settings.view'],
        ],
        'Team' => [
            ['label' => 'Employees', 'icon' => 'users', 'route' => 'admin.employees.index', 'active' => 'admin.employees.*', 'can' => 'users.manage'],
            ['label' => 'Roles & Access', 'icon' => 'shield', 'route' => 'admin.roles.index', 'active' => 'admin.roles.*', 'can' => 'roles.manage'],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title }} | {{ config('site.name') }} Admin</title>
    <link rel="icon" href="{{ asset(\App\Models\Setting::get('brand.favicon') ?: 'images/brand/juktitech-mark.png') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-surface" x-data="{ sidebar: false }" @keydown.escape.window="sidebar = false">
    {{-- Mobile overlay --}}
    <div x-show="sidebar" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-navy-950/50 lg:hidden" @click="sidebar = false" aria-hidden="true"></div>

    {{-- Sidebar --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-white transition-transform duration-200 lg:translate-x-0"
           :class="sidebar && '!translate-x-0'" aria-label="Admin navigation">
        <div class="flex h-16 shrink-0 items-center justify-between px-5">
            <a href="{{ route('admin.dashboard') }}"><x-ui.logo /></a>
            <button type="button" class="inline-flex size-9 items-center justify-center rounded-full text-navy-900 hover:bg-surface lg:hidden" @click="sidebar = false" aria-label="Close menu">
                <x-ui.icon name="x" />
            </button>
        </div>
        <nav class="flex-1 space-y-6 overflow-y-auto px-3 pt-2 pb-6">
            @foreach ($nav as $group => $items)
                @php
                    $visibleItems = array_filter($items, function ($item) use ($user) {
                        return empty($item['can']) || ($user && $user->can($item['can']));
                    });
                @endphp
                @if (count($visibleItems) > 0)
                    <div>
                        <p class="px-3 text-xs font-medium text-slate-400">{{ $group }}</p>
                        <ul class="mt-2 space-y-0.5">
                            @foreach ($visibleItems as $item)
                                @php
                                    $active = isset($item['active']) ? request()->routeIs($item['active']) : false;
                                    $url = isset($item['route']) ? route($item['route']) : null;
                                @endphp
                                <li>
                                    @if ($url)
                                        <a href="{{ $url }}" @if ($active) aria-current="page" @endif
                                           class="flex items-center gap-3 rounded-full px-3.5 py-2 text-[0.9375rem] transition-colors {{ $active ? 'bg-navy-900 font-medium text-white' : 'text-slate-600 hover:bg-surface hover:text-navy-900' }}">
                                            <x-ui.icon :name="$item['icon']" class="size-[1.125rem] {{ $active ? '' : 'text-slate-400' }}" />
                                            {{ $item['label'] }}
                                        </a>
                                    @else
                                        <span class="flex items-center gap-3 rounded-full px-3.5 py-2 text-[0.9375rem] text-slate-400" title="Coming soon">
                                            <x-ui.icon :name="$item['icon']" class="size-[1.125rem] text-slate-300" />
                                            {{ $item['label'] }}
                                        </span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
        </nav>
        <div class="shrink-0 border-t border-line p-3">
            <a href="{{ url('/') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-full px-3.5 py-2 text-[0.9375rem] text-slate-600 hover:bg-surface hover:text-navy-900">
                <x-ui.icon name="external" class="size-[1.125rem] text-slate-400" /> View website
            </a>
        </div>
    </aside>

    <div class="flex min-h-full min-w-0 flex-col lg:pl-64">
        {{-- Top navigation --}}
        <header class="sticky top-0 z-30 flex h-16 shrink-0 items-center gap-3 bg-surface/90 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button type="button" class="inline-flex size-10 items-center justify-center rounded-full bg-white text-navy-900 lg:hidden" @click="sidebar = true" aria-label="Open menu">
                <x-ui.icon name="menu" class="size-6" />
            </button>
            <div class="relative hidden max-w-md flex-1 sm:block">
                <label for="admin-search" class="sr-only">Search</label>
                <x-ui.icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-[1.125rem] -translate-y-1/2 text-slate-400" />
                <input id="admin-search" type="search" placeholder="Search orders, customers, products" class="form-input h-10 !border-transparent !pl-11">
            </div>
            <div class="ml-auto flex items-center gap-1.5">
                <span class="relative inline-flex size-10 items-center justify-center rounded-full bg-white text-slate-600">
                    <x-ui.icon name="bell" />
                    <span class="absolute top-2.5 right-2.5 size-2 rounded-full bg-brand-600 ring-2 ring-white"></span>
                </span>
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" class="flex items-center gap-2.5 rounded-full bg-white py-1.5 pr-3 pl-1.5" @click="open = !open" :aria-expanded="open.toString()">
                        <span class="inline-flex size-8 items-center justify-center rounded-full bg-navy-900 text-xs font-semibold text-white">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(auth()->user()?->name ?? 'A', 0, 1)) }}</span>
                        <span class="hidden text-left sm:block">
                            <span class="block text-sm leading-tight font-semibold text-navy-900">{{ auth()->user()?->name ?? 'Admin' }}</span>
                            <span class="block text-xs leading-tight text-muted">{{ auth()->user()?->getRoleNames()->first() ?? 'No role' }}</span>
                        </span>
                        <x-ui.icon name="chevron-down" class="size-4 text-slate-400" />
                    </button>
                    <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-48 rounded-2xl bg-white p-1.5 shadow-lift ring-1 ring-line/70">
                        <p class="truncate px-3 py-2 text-xs text-muted">{{ auth()->user()?->email }}</p>
                        <a href="{{ route('admin.password.edit') }}" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm text-navy-900 hover:bg-surface">
                            <x-ui.icon name="lock" class="size-4" /> My account
                        </a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-3 py-2 text-left text-sm text-danger-600 hover:bg-danger-50">
                                <x-ui.icon name="logout" class="size-4" /> Log out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="min-w-0 flex-1 p-4 pt-2 sm:p-6 sm:pt-2 lg:p-8 lg:pt-3">
            @if (session('success'))
                <div class="mb-4 flex items-center gap-3 rounded-2xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
                    <x-ui.icon name="check" class="size-5 shrink-0 text-emerald-600" />
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 flex items-center gap-3 rounded-2xl bg-danger-50 px-4 py-3 text-sm font-medium text-danger-700 ring-1 ring-danger-200">
                    <x-ui.icon name="x" class="size-5 shrink-0 text-danger-600" />
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 rounded-2xl bg-danger-50 px-4 py-3 text-sm text-danger-700 ring-1 ring-danger-200">
                    <div class="flex items-center gap-2 font-semibold">
                        <x-ui.icon name="x" class="size-5 shrink-0 text-danger-600" />
                        Please check the form for errors:
                    </div>
                    <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-xs text-danger-600 pl-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>
</body>
</html>
