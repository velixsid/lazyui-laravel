@php
    $categories = config('docs.categories', []);
    $totalComponents = collect($categories)->sum(fn (array $items): int => count($items));

    $presets = [
        [
            'num' => '01',
            'slug' => 'sidebar-inset',
            'title' => 'Sidebar Inset',
            'description' => 'Collapsible sidebar with minimal icon rail, hover flyouts, and inset content frame.',
            'command' => 'php artisan lazy:preset admin --preset=sidebar-inset',
            'url' => route('presets.sidebar-inset'),
        ],
        [
            'num' => '02',
            'slug' => 'topbar',
            'title' => 'Topbar',
            'description' => 'Horizontal navigation bar with nested dropdowns, Priority+ overflow, and mobile drawer.',
            'command' => 'php artisan lazy:preset app --preset=topbar',
            'url' => route('presets.topbar'),
        ],
        [
            'num' => '03',
            'slug' => 'dual-sidebar',
            'title' => 'Dual Sidebar',
            'description' => 'Full-height icon rail module switcher paired with a contextual collapsible secondary panel.',
            'command' => 'php artisan lazy:preset workspace --preset=dual-sidebar',
            'url' => route('presets.dual-sidebar'),
        ],
    ];

    $templates = [
        [
            'slug' => 'crud',
            'title' => 'CRUD (Multi-Page)',
            'meta' => 'DataTable SSR · 5 Views',
            'description' => 'Full-page Index, Create, Show, and Edit views with automatic model & database introspection.',
            'docs' => route('docs.template', 'crud'),
            'demo' => route('templates.crud.index'),
        ],
        [
            'slug' => 'crud-single',
            'title' => 'CRUD (Single-Page)',
            'meta' => 'Slide-over Sheet · JSON',
            'description' => 'Single-page DataTable with slide-over Create, View, and Edit Sheets without page reloads.',
            'docs' => route('docs.template', 'crud-single'),
            'demo' => route('templates.crud-single.index'),
        ],
        [
            'slug' => 'auth-split',
            'title' => 'Auth (Split Screen)',
            'meta' => '7 Views · Pixel Canvas',
            'description' => 'Login, register, password reset, email verify, and 2FA OTP paired with a persisted pixel-space panel.',
            'docs' => route('docs.template', 'auth-split'),
            'demo' => route('templates.auth-split.login'),
        ],
        [
            'slug' => 'auth-full',
            'title' => 'Auth (Full Screen)',
            'meta' => '7 Views · Ambient Glow',
            'description' => 'Centered monochrome authentication screens with pill actions and direct Route::view() routes.',
            'docs' => route('docs.template', 'auth-full'),
            'demo' => route('templates.auth-full.login'),
        ],
        [
            'slug' => 'errors',
            'title' => 'HTTP Error Pages',
            'meta' => '401–503 · Laravel Native',
            'description' => 'All 8 standard Laravel error pages published straight into resources/views/errors/.',
            'docs' => route('docs.template', 'errors'),
            'demo' => route('templates.errors.show', '404'),
        ],
        [
            'slug' => 'skill',
            'title' => 'AI Agent Skill',
            'meta' => 'SKILL.md · lazy:skill',
            'description' => 'Publishes complete component, preset, and JS API references into .agents, .claude, or .cursor.',
            'docs' => route('docs.installation'),
            'demo' => null,
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>LazyUI — Blade, Tailwind CSS v4 &amp; Vanilla JS UI Kit for Laravel</title>
    <meta name="description" content="{{ $totalComponents }} accessible Blade components, {{ count($presets) }} layout presets, and 5 starter templates published directly into your Laravel app.">
    <meta name="keywords" content="LazyUI, Laravel Blade components, Tailwind CSS v4 UI kit, Livewire components, Laravel presets, velixs/lazyui, Vanilla JS UI">
    <meta name="author" content="Velixs">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url()->current() }}">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="LazyUI">
    <meta property="og:title" content="LazyUI — Blade, Tailwind CSS v4 &amp; Vanilla JS UI Kit for Laravel">
    <meta property="og:description" content="{{ $totalComponents }} accessible Blade components, {{ count($presets) }} layout presets, and 5 starter templates published directly into your Laravel app.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-lazyui.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="LazyUI — Blade UI components you actually own">

    {{-- Twitter / X Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="LazyUI — Blade, Tailwind CSS v4 &amp; Vanilla JS UI Kit for Laravel">
    <meta name="twitter:description" content="{{ $totalComponents }} accessible Blade components, {{ count($presets) }} layout presets, and 5 starter templates published directly into your Laravel app.">
    <meta name="twitter:image" content="{{ asset('images/og-lazyui.png') }}">

    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => 'LazyUI',
        'applicationCategory' => 'DeveloperApplication',
        'operatingSystem' => 'Cross-platform',
        'description' => "{$totalComponents} accessible Blade components, ".count($presets).' layout presets, and 5 starter templates for Laravel & Tailwind CSS v4.',
        'url' => url('/'),
        'author' => [
            '@type' => 'Organization',
            'name' => 'Velixs',
            'url' => 'https://velixs.com',
        ],
        'license' => 'https://opensource.org/licenses/MIT',
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    <script src="{{ asset('lazy/theme.js') }}?v={{ @filemtime(public_path('lazy/theme.js')) }}" data-navigate-once></script>

    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js'])
</head>
<body class="min-h-dvh bg-canvas font-sans text-primary antialiased selection:bg-accent selection:text-accent-foreground">
    {{-- Minimal Fixed Header --}}
    <header class="fixed inset-x-0 top-0 z-40 border-b border-subtle/50 bg-canvas/75 backdrop-blur-md">
        <div class="mx-auto flex h-14 w-full max-w-6xl items-center justify-between gap-4 px-5 sm:px-8">
            <div class="flex items-center gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 font-mono text-sm font-semibold tracking-tight text-primary transition-opacity hover:opacity-80">
                    <span>LAZYUI.</span>
                    <span class="rounded border border-subtle px-1.5 py-0.5 text-[10px] font-normal text-muted">v1.0</span>
                </a>

                <nav aria-label="Primary" class="hidden items-center gap-6 font-mono text-[11px] tracking-wide text-secondary uppercase md:flex">
                    <a href="#workbench" class="transition-colors hover:text-primary">Workbench</a>
                    <a href="#components" class="transition-colors hover:text-primary">Components</a>
                    <a href="#presets" class="transition-colors hover:text-primary">Presets</a>
                    <a href="#templates" class="transition-colors hover:text-primary">Templates</a>
                    <a href="{{ route('docs.installation') }}" class="transition-colors hover:text-primary">CLI</a>
                </nav>
            </div>

            <div class="flex items-center gap-1.5">
                <a
                    href="https://github.com/velixsid/lazyui-laravel"
                    target="_blank"
                    rel="noopener noreferrer"
                    aria-label="GitHub repository"
                    title="velixsid/lazyui-laravel"
                    class="inline-flex size-8 items-center justify-center rounded-lg text-muted transition-colors hover:bg-elevated hover:text-primary"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0 1 12 6.844a9.59 9.59 0 0 1 2.504.337c1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.02 10.02 0 0 0 22 12.017C22 6.484 17.522 2 12 2Z" />
                    </svg>
                </a>

                <button
                    type="button"
                    onclick="window.LazySettings?.setTheme('toggle')"
                    aria-label="Toggle theme"
                    title="Toggle theme (Ctrl + D)"
                    class="inline-flex size-8 cursor-pointer items-center justify-center rounded-lg text-muted transition-colors hover:bg-elevated hover:text-primary"
                >
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="8" />
                        <path d="M12 4v16" />
                    </svg>
                </button>

                <x-lazy::button href="{{ route('docs.index') }}" size="sm">
                    Docs
                </x-lazy::button>
            </div>
        </div>
    </header>

    <main>
        {{-- Full-Viewport Editorial Hero with Signature Per-Pixel Bayer-Dithered Space & Interactive Trail --}}
        <section class="relative flex min-h-dvh items-center overflow-hidden border-b border-subtle/60 pt-14">
            <canvas
                data-lazy-hero-pixels
                aria-hidden="true"
                class="pointer-events-none absolute inset-0 block h-full w-full select-none"
            ></canvas>

            <div class="relative z-10 mx-auto w-full max-w-6xl px-5 py-20 sm:px-8">
                <div class="max-w-xl">
                    <h1 class="text-5xl font-semibold tracking-[-0.04em] text-primary sm:text-6xl lg:text-[4.25rem] lg:leading-[0.98]">
                        LAZYUI.
                    </h1>
                    <p class="mt-3 text-2xl font-medium tracking-tight text-secondary sm:text-3xl lg:text-[2.15rem] lg:leading-[1.15]">
                        Blade components you actually own.
                    </p>

                    <p class="mt-6 max-w-md text-sm leading-relaxed text-muted sm:text-[15px]">
                        {{ $totalComponents }} accessible Blade components, {{ count($presets) }} application layout presets, and 5 starter templates for Laravel &amp; Tailwind CSS v4. Pure Vanilla JS — zero Alpine dependency.
                    </p>

                    <div class="mt-9 flex flex-wrap items-center gap-3">
                        <x-lazy::button href="{{ route('docs.index') }}" size="md">
                            Explore components &rarr;
                        </x-lazy::button>

                        <button
                            type="button"
                            data-copy-value="composer require velixs/lazyui"
                            class="inline-flex h-10 cursor-pointer items-center gap-2.5 rounded-lg border border-subtle bg-card/85 px-4 font-mono text-xs text-primary backdrop-blur-xs transition-colors hover:border-strong hover:bg-elevated"
                        >
                            <span class="text-muted select-none">$</span>
                            <span>composer require velixs/lazyui</span>
                            <svg class="size-3.5 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="9" y="9" width="13" height="13" rx="2" />
                                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            {{-- Quiet Right-Bottom Editorial Section Index (like velixs.com) --}}
            <nav aria-label="Page sections" class="pointer-events-auto absolute right-8 bottom-8 z-10 hidden flex-col items-end gap-1.5 font-mono text-[10px] tracking-widest text-muted uppercase lg:flex">
                <a href="#workbench" class="transition-colors hover:text-primary">01 · Workbench</a>
                <a href="#components" class="transition-colors hover:text-primary">02 · Components</a>
                <a href="#presets" class="transition-colors hover:text-primary">03 · Presets</a>
                <a href="#templates" class="transition-colors hover:text-primary">04 · Templates</a>
            </nav>
        </section>

        {{-- Section 01: Full-Width Interactive Component Showcase --}}
        <section id="workbench" class="mx-auto w-full max-w-6xl px-5 py-20 sm:px-8 lg:py-28">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-xl">
                    <p class="font-mono text-[11px] tracking-widest text-muted uppercase">01 · Workbench</p>
                    <h2 class="mt-3 text-2xl font-medium tracking-tight text-primary sm:text-3xl">
                        Real components, live surface switching
                    </h2>
                    <p class="mt-2.5 text-sm leading-relaxed text-secondary">
                        Every card, picker, slider, OTP field, and accordion below is live. Switch mode, surface style, or font to test adaptive CSS tokens in real time.
                    </p>
                </div>

                {{-- Compact Live Theme / Surface / Font Bar --}}
                <div class="flex flex-wrap items-center gap-2">
                    <div class="inline-flex rounded-lg border border-subtle bg-card p-0.5 text-xs">
                        <button type="button" data-theme-mode="light" onclick="window.LazySettings?.setTheme('light')" class="cursor-pointer rounded-md px-2.5 py-1 text-secondary transition-colors hover:text-primary data-active:bg-elevated data-active:font-medium data-active:text-primary">Light</button>
                        <button type="button" data-theme-mode="dark" onclick="window.LazySettings?.setTheme('dark')" class="cursor-pointer rounded-md px-2.5 py-1 text-secondary transition-colors hover:text-primary data-active:bg-elevated data-active:font-medium data-active:text-primary">Dark</button>
                    </div>

                    <div class="inline-flex rounded-lg border border-subtle bg-card p-0.5 text-xs">
                        <button type="button" data-theme-style="shadow" onclick="window.LazySettings?.setStyle('shadow')" class="cursor-pointer rounded-md px-2.5 py-1 text-secondary transition-colors hover:text-primary data-active:bg-elevated data-active:font-medium data-active:text-primary">Shadow</button>
                        <button type="button" data-theme-style="border" onclick="window.LazySettings?.setStyle('border')" class="cursor-pointer rounded-md px-2.5 py-1 text-secondary transition-colors hover:text-primary data-active:bg-elevated data-active:font-medium data-active:text-primary">Border</button>
                        <button type="button" data-theme-style="flat" onclick="window.LazySettings?.setStyle('flat')" class="cursor-pointer rounded-md px-2.5 py-1 text-secondary transition-colors hover:text-primary data-active:bg-elevated data-active:font-medium data-active:text-primary">Flat</button>
                    </div>

                    <div class="hidden rounded-lg border border-subtle bg-card p-0.5 text-xs sm:inline-flex">
                        <button type="button" data-theme-font="inter" onclick="window.LazySettings?.setFont('inter')" class="cursor-pointer rounded-md px-2.5 py-1 text-secondary transition-colors hover:text-primary data-active:bg-elevated data-active:font-medium data-active:text-primary">Inter</button>
                        <button type="button" data-theme-font="mono" onclick="window.LazySettings?.setFont('mono')" class="cursor-pointer rounded-md px-2.5 py-1 text-secondary transition-colors hover:text-primary data-active:bg-elevated data-active:font-medium data-active:text-primary">Mono</button>
                        <button type="button" data-theme-font="serif" onclick="window.LazySettings?.setFont('serif')" class="cursor-pointer rounded-md px-2.5 py-1 text-secondary transition-colors hover:text-primary data-active:bg-elevated data-active:font-medium data-active:text-primary">Serif</button>
                    </div>
                </div>
            </div>

            {{-- Full-Width 3-Column Interactive Bento Showcase --}}
            <div class="mt-10 grid grid-cols-1 gap-5 lg:grid-cols-12 lg:items-start">
                {{-- Column 1 (4 cols): Stats + Rich Pickers + Accordion --}}
                <div class="space-y-5 lg:col-span-4">
                    <div class="grid grid-cols-2 gap-4">
                        <x-lazy::stat
                            id="landing-stat-revenue"
                            label="Revenue"
                            value="$48,290"
                            delta="+12.4%"
                            variant="success"
                        />
                        <x-lazy::stat
                            id="landing-stat-deploys"
                            label="Deploys"
                            value="1,284"
                            delta="+8.1%"
                            variant="info"
                        />
                    </div>

                    <x-lazy::card title="Rich pickers & stepper" description="Date picker, HSV color picker, and number input">
                        <div class="space-y-4">
                            <x-lazy::date-picker
                                name="demo_launch_date"
                                label="Release date"
                                value="2026-12-14"
                                locale="en-US"
                            />

                            <x-lazy::color-picker
                                name="demo_brand_color"
                                label="Brand color"
                                value="#18181b"
                            />

                            <x-lazy::number-input
                                name="demo_seats"
                                label="Team seats"
                                :value="8"
                                :min="1"
                                :max="100"
                            />
                        </div>
                    </x-lazy::card>

                    <x-lazy::accordion id="landing-accordion" variant="default">
                        <x-lazy::accordion.item title="Zero Alpine lock-in" open>
                            <p class="text-xs leading-relaxed text-secondary">
                                Every interactive component runs on lightweight Vanilla JS with a uniform <code class="font-mono text-primary">LazyX.get(id)</code> instance API.
                            </p>
                        </x-lazy::accordion.item>
                        <x-lazy::accordion.item title="Full source ownership">
                            <p class="text-xs leading-relaxed text-secondary">
                                Components publish directly into <code class="font-mono text-primary">resources/views/lazy-components/</code> so you can edit every class and slot.
                            </p>
                        </x-lazy::accordion.item>
                    </x-lazy::accordion>
                </div>

                {{-- Column 2 (4 cols): Project Configuration Form Controls --}}
                <div class="lg:col-span-4">
                    <x-lazy::card title="Project configuration" description="Inputs, revealable secret, select, slider, and switches">
                        <div class="space-y-4">
                            <x-lazy::input
                                name="demo_project"
                                label="Workspace name"
                                value="Velixs Studio"
                                placeholder="Workspace name"
                            />

                            <x-lazy::input
                                name="demo_secret"
                                type="password"
                                label="API secret key"
                                value="lz_live_9f8a2c4e1b"
                                revealable
                            />

                            <x-lazy::select
                                name="demo_region"
                                label="Deployment region"
                                value="sin1"
                                :options="[
                                    'sin1' => 'Singapore (sin1)',
                                    'hnd1' => 'Tokyo (hnd1)',
                                    'fra1' => 'Frankfurt (fra1)',
                                    'iad1' => 'Virginia (iad1)',
                                ]"
                            />

                            <x-lazy::slider
                                id="landing-rate-slider"
                                name="demo_rate_limit"
                                label="API rate limit"
                                :min="100"
                                :max="2000"
                                :step="100"
                                :value="900"
                                suffix=" req/m"
                            />

                            <div class="space-y-3 border-t border-subtle/70 pt-3">
                                <x-lazy::switch
                                    name="demo_auto_deploy"
                                    align="right"
                                    label="Zero-downtime deploy"
                                    description="Roll out on push to main"
                                    checked
                                />
                                <x-lazy::switch
                                    name="demo_audit_log"
                                    align="right"
                                    label="Audit logs"
                                    description="Retain request traces for 90 days"
                                />
                            </div>

                            <div class="flex items-center justify-end gap-2 pt-1">
                                <x-lazy::button
                                    type="button"
                                    variant="outline"
                                    size="sm"
                                    onclick="window.LazyAlert?.confirm({ title: 'Reset configuration?', description: 'Restores default region, rate limits, and switches.', confirmText: 'Reset', cancelText: 'Cancel' }).then((ok) => ok && window.LazyToast?.info('Defaults restored', 'Workspace configuration reverted.'))"
                                >
                                    Reset
                                </x-lazy::button>
                                <x-lazy::button
                                    type="button"
                                    size="sm"
                                    onclick="window.LazyToast?.success('Saved', 'Workspace configuration updated.')"
                                >
                                    Save changes
                                </x-lazy::button>
                            </div>
                        </div>
                    </x-lazy::card>
                </div>

                {{-- Column 3 (4 cols): Security OTP + Team + Activity Timeline --}}
                <div class="space-y-5 lg:col-span-4">
                    <x-lazy::card title="Security & verification" description="6-digit OTP input, avatars, and interactive alerts">
                        <div class="space-y-4">
                            <x-lazy::otp-input
                                id="landing-otp"
                                name="demo_otp"
                                size="sm"
                                separator-at="3"
                                hint="Type or paste 6 digits"
                            />

                            <div class="flex items-center justify-between border-y border-subtle/70 py-3">
                                <x-lazy::avatar.group size="sm" :remainder="3">
                                    <x-lazy::avatar name="Nadia Pratama" variant="accent" />
                                    <x-lazy::avatar name="Hendra Santoso" variant="info" />
                                    <x-lazy::avatar name="Alya Putri" variant="success" />
                                </x-lazy::avatar.group>
                                <x-lazy::badge size="xs" variant="success" dot>All verified</x-lazy::badge>
                            </div>

                            <div class="flex flex-wrap items-center gap-2">
                                <x-lazy::button
                                    type="button"
                                    size="sm"
                                    variant="secondary"
                                    onclick="window.LazyToast?.success('Deployed', 'velixs/lazyui v1.0.0 is live.')"
                                >
                                    Success toast
                                </x-lazy::button>
                                <x-lazy::button
                                    type="button"
                                    size="sm"
                                    variant="outline"
                                    onclick="window.LazyAlert?.danger({ title: 'Revoke API secret?', description: 'Active integrations using this key will stop immediately.', confirmText: 'Revoke', cancelText: 'Cancel' })"
                                >
                                    Danger alert
                                </x-lazy::button>
                            </div>
                        </div>
                    </x-lazy::card>

                    <x-lazy::card title="Release activity" description="Zero-JS vertical timeline with semantic dots">
                        <x-lazy::timeline id="landing-timeline" line="solid" compact>
                            <x-lazy::timeline.item title="v1.0.0 released" description="Synced to velixs/lazyui" time="2m ago" variant="success">
                                <x-slot:meta><x-lazy::badge size="xs" variant="success">Live</x-lazy::badge></x-slot:meta>
                            </x-lazy::timeline.item>
                            <x-lazy::timeline.item title="Auth & Error templates" description="7 auth views and 8 error pages" time="1h ago" variant="info" />
                            <x-lazy::timeline.item title="Pest suite verified" description="55 feature tests passed" time="3h ago" />
                        </x-lazy::timeline>
                    </x-lazy::card>
                </div>
            </div>
        </section>

        {{-- Section 02: Architectural Hairline Component Catalog --}}
        <section id="components" class="border-t border-subtle/60">
            <div class="mx-auto w-full max-w-6xl px-5 py-20 sm:px-8 lg:py-28">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="font-mono text-[11px] tracking-widest text-muted uppercase">02 · Components</p>
                        <h2 class="mt-3 text-2xl font-medium tracking-tight text-primary sm:text-3xl">
                            {{ $totalComponents }} components, zero vendor lock-in
                        </h2>
                    </div>

                    <x-lazy::button href="{{ route('docs.index') }}" variant="outline" size="sm">
                        Browse all docs &rarr;
                    </x-lazy::button>
                </div>

                <div class="mt-8">
                    <x-lazy::tabs id="landing-catalog-tabs" default="display" variant="underline" size="sm">
                        <x-lazy::tabs.list>
                            @foreach ($categories as $category => $items)
                                @continue($items === [])
                                <x-lazy::tabs.tab :name="$category" :badge="count($items)">
                                    {{ ucfirst($category) }}
                                </x-lazy::tabs.tab>
                            @endforeach
                        </x-lazy::tabs.list>

                        @foreach ($categories as $category => $items)
                            @continue($items === [])
                            <x-lazy::tabs.panel :name="$category" class="pt-6">
                                <div class="grid grid-cols-1 gap-px overflow-hidden rounded-xl border border-subtle bg-subtle/70 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($items as $slug => $meta)
                                        <a
                                            href="{{ route('docs.show', ['category' => $category, 'slug' => $slug]) }}"
                                            class="group flex flex-col justify-between bg-canvas p-5 transition-colors hover:bg-card"
                                        >
                                            <div class="flex items-center justify-between gap-2">
                                                <h3 class="text-sm font-medium text-primary">{{ $meta['title'] }}</h3>
                                                @if (! empty($meta['component']))
                                                    <code class="truncate font-mono text-[11px] text-muted transition-colors group-hover:text-primary">{{ $meta['component'] }}</code>
                                                @endif
                                            </div>
                                            <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-secondary">
                                                {{ $meta['description'] ?? '' }}
                                            </p>
                                        </a>
                                    @endforeach
                                </div>
                            </x-lazy::tabs.panel>
                        @endforeach
                    </x-lazy::tabs>
                </div>
            </div>
        </section>

        {{-- Section 03: Layout Presets (Architectural Hairline Grid) --}}
        <section id="presets" class="border-t border-subtle/60">
            <div class="mx-auto w-full max-w-6xl px-5 py-20 sm:px-8 lg:py-28">
                <div class="max-w-xl">
                    <p class="font-mono text-[11px] tracking-widest text-muted uppercase">03 · Layout Presets</p>
                    <h2 class="mt-3 text-2xl font-medium tracking-tight text-primary sm:text-3xl">
                        Application shells in one command
                    </h2>
                    <p class="mt-3 text-sm leading-relaxed text-secondary">
                        Complete responsive layouts with persistent theme state, <kbd class="rounded border border-subtle bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">Ctrl+B</kbd> collapse, and mobile drawers.
                    </p>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-px overflow-hidden rounded-xl border border-subtle bg-subtle/70 md:grid-cols-3">
                    @foreach ($presets as $preset)
                        <a
                            href="{{ $preset['url'] }}"
                            class="group flex flex-col justify-between bg-canvas p-6 transition-colors hover:bg-card"
                        >
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-xs text-muted">{{ $preset['num'] }}</span>
                                    <span class="font-mono text-[11px] text-muted transition-colors group-hover:text-primary">Preview &rarr;</span>
                                </div>

                                <h3 class="mt-5 text-base font-medium text-primary">{{ $preset['title'] }}</h3>
                                <p class="mt-2 text-xs leading-relaxed text-secondary">{{ $preset['description'] }}</p>
                            </div>

                            <code class="mt-6 block truncate rounded-md border border-subtle/70 bg-elevated/50 px-2.5 py-1.5 font-mono text-[11px] text-secondary">
                                --preset={{ $preset['slug'] }}
                            </code>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Section 04: Feature Templates & AI Skill --}}
        <section id="templates" class="border-t border-subtle/60">
            <div class="mx-auto w-full max-w-6xl px-5 py-20 sm:px-8 lg:py-28">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div class="max-w-xl">
                        <p class="font-mono text-[11px] tracking-widest text-muted uppercase">04 · Templates &amp; Tooling</p>
                        <h2 class="mt-3 text-2xl font-medium tracking-tight text-primary sm:text-3xl">
                            Scaffold CRUD, Auth, Errors, and AI skills
                        </h2>
                    </div>

                    <code class="self-start rounded-md border border-subtle bg-card px-3 py-1.5 font-mono text-xs text-primary sm:self-auto">
                        php artisan lazy:template
                    </code>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-px overflow-hidden rounded-xl border border-subtle bg-subtle/70 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($templates as $tpl)
                        <div class="flex flex-col justify-between bg-canvas p-6 transition-colors hover:bg-card">
                            <div>
                                <p class="font-mono text-[11px] text-muted">{{ $tpl['meta'] }}</p>
                                <h3 class="mt-2 text-base font-medium text-primary">{{ $tpl['title'] }}</h3>
                                <p class="mt-2 text-xs leading-relaxed text-secondary">{{ $tpl['description'] }}</p>
                            </div>

                            <div class="mt-6 flex items-center gap-4 text-xs font-medium">
                                <a href="{{ $tpl['docs'] }}" class="text-primary underline-offset-4 hover:underline">
                                    Docs
                                </a>
                                @if ($tpl['demo'])
                                    <a href="{{ $tpl['demo'] }}" class="text-secondary transition-colors hover:text-primary">
                                        Live demo &rarr;
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>

    {{-- Quiet Footer --}}
    <footer class="border-t border-subtle/60">
        <div class="mx-auto flex w-full max-w-6xl flex-col items-start justify-between gap-4 px-5 py-10 text-xs text-muted sm:flex-row sm:items-center sm:px-8">
            <div class="flex items-center gap-2">
                <span class="font-mono font-semibold text-primary">LAZYUI.</span>
                <span>&middot;</span>
                <span>by <a href="https://velixs.com" target="_blank" rel="noopener noreferrer" class="text-secondary underline-offset-4 hover:text-primary hover:underline">Velixs</a></span>
                <span>&middot;</span>
                <span>MIT License</span>
            </div>

            <div class="flex flex-wrap items-center gap-6 text-secondary">
                <a href="{{ route('docs.index') }}" class="transition-colors hover:text-primary">Docs</a>
                <a href="{{ route('docs.installation') }}" class="transition-colors hover:text-primary">Installation</a>
                <a href="{{ route('docs.motion') }}" class="transition-colors hover:text-primary">Motion</a>
                <a href="https://github.com/velixsid/lazyui-laravel" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-primary">GitHub</a>
            </div>
        </div>
    </footer>

    <x-lazy::toast />
    @livewireScripts
    <script data-navigate-once>
        (() => {
            const BAYER_4X4 = [
                [0, 8, 2, 10],
                [12, 4, 14, 6],
                [3, 11, 1, 9],
                [15, 7, 13, 5],
            ];

            const isDarkMode = () =>
                document.documentElement.getAttribute('theme-mode') === 'dark' ||
                document.documentElement.classList.contains('dark');

            function initHeroPixelCanvas() {
                const canvas = document.querySelector('[data-lazy-hero-pixels]');
                if (!canvas || canvas.dataset.initialized === '1') {
                    return;
                }
                canvas.dataset.initialized = '1';

                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    return;
                }

                const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                const cell = 3;
                let width = 0;
                let height = 0;
                let cols = 0;
                let rows = 0;
                let rafId = 0;
                let px = 0;
                let py = 0;
                let tx = 0;
                let ty = 0;

                const trail = [];

                const stars = Array.from({ length: 44 }, () => ({
                    nx: 0.25 + Math.random() * 0.75,
                    ny: Math.random(),
                    phase: Math.random() * Math.PI * 2,
                    flare: Math.random() < 0.2,
                    size: Math.random() < 0.16 ? 2 : 1,
                }));

                const meteors = Array.from({ length: 5 }, (_, i) => ({
                    startX: 0.45 + ((i * 19) % 52) / 100,
                    startY: ((i * 17 + 6) % 42) / 100,
                    speed: 0.28 + (i % 3) * 0.06,
                    period: 5.4 + i * 1.7,
                    offset: i * 1.6,
                    tail: 9 + (i % 3) * 2,
                }));

                const resize = () => {
                    const rect = canvas.getBoundingClientRect();
                    if (rect.width < 10 || rect.height < 10) {
                        return;
                    }
                    width = Math.floor(rect.width);
                    height = Math.floor(rect.height);
                    canvas.width = width;
                    canvas.height = height;
                    cols = Math.ceil(width / cell);
                    rows = Math.ceil(height / cell);
                };

                const ro = new ResizeObserver(resize);
                ro.observe(canvas);
                resize();

                const onPointerMove = (e) => {
                    const rect = canvas.getBoundingClientRect();
                    if (!rect.width || !rect.height) {
                        return;
                    }
                    const mx = e.clientX - rect.left;
                    const my = e.clientY - rect.top;
                    tx = (mx / rect.width - 0.5) * 14;
                    ty = (my / rect.height - 0.5) * 14;

                    if (mx > rect.width * 0.35 && my >= 0 && my <= rect.height) {
                        trail.push({
                            gx: Math.floor(mx / cell),
                            gy: Math.floor(my / cell),
                            life: 1,
                        });
                        if (trail.length > 26) {
                            trail.shift();
                        }
                    }
                };
                window.addEventListener('pointermove', onPointerMove, { passive: true });

                const render = (now) => {
                    if (!canvas.isConnected) {
                        cancelAnimationFrame(rafId);
                        ro.disconnect();
                        window.removeEventListener('pointermove', onPointerMove);
                        return;
                    }

                    const t = now * 0.001;
                    px += (tx - px) * 0.05;
                    py += (ty - py) * 0.05;

                    const rgb = isDarkMode() ? '244, 244, 245' : '24, 24, 27';
                    ctx.clearRect(0, 0, width, height);

                    // 1. Soft drifting Bayer-dithered nebula clouds (concentrated on the right)
                    const neb1X = cols * 0.74 + Math.sin(t * 0.16) * cols * 0.05;
                    const neb1Y = rows * 0.36 + Math.cos(t * 0.14) * rows * 0.05;
                    const neb2X = cols * 0.60 + Math.cos(t * 0.13) * cols * 0.04;
                    const neb2Y = rows * 0.72 + Math.sin(t * 0.18) * rows * 0.04;

                    ctx.fillStyle = `rgba(${rgb}, 0.13)`;
                    const nebStartX = Math.floor(cols * 0.28);
                    for (let gy = 0; gy < rows; gy += 2) {
                        for (let gx = nebStartX; gx < cols; gx += 2) {
                            const fadeLeft = Math.min(1, (gx - nebStartX) / Math.max(1, cols * 0.28));
                            const d1 = Math.hypot(gx - neb1X, (gy - neb1Y) * 1.1) / (cols * 0.3);
                            const d2 = Math.hypot(gx - neb2X, (gy - neb2Y) * 1.2) / (cols * 0.26);
                            const intensity = (Math.max(0, 1 - d1) * 0.58 + Math.max(0, 1 - d2) * 0.42) * fadeLeft;
                            if (intensity > 0.05) {
                                const threshold = (BAYER_4X4[(gy >> 1) & 3][(gx >> 1) & 3] + 0.5) / 16;
                                if (intensity > threshold) {
                                    ctx.fillRect(gx * cell, gy * cell, cell - 0.5, cell - 0.5);
                                }
                            }
                        }
                    }

                    // 2. Twinkling pixel stars & crisp '+' flares
                    for (const star of stars) {
                        const sx = Math.floor(star.nx * cols);
                        const sy = Math.floor(star.ny * rows);
                        const fadeLeft = Math.min(1, Math.max(0, (star.nx - 0.24) / 0.22));
                        const twinkle = (0.28 + 0.72 * (0.5 + 0.5 * Math.sin(t * 1.9 + star.phase))) * fadeLeft;

                        ctx.fillStyle = `rgba(${rgb}, ${(twinkle * 0.65).toFixed(2)})`;
                        ctx.fillRect(sx * cell, sy * cell, cell * star.size, cell * star.size);

                        if (star.flare && twinkle > 0.55) {
                            const arm = Math.round(2 + twinkle * 2);
                            ctx.fillStyle = `rgba(${rgb}, ${(twinkle * 0.24).toFixed(2)})`;
                            for (let k = -arm; k <= arm; k++) {
                                if (k === 0) {
                                    continue;
                                }
                                ctx.fillRect((sx + k) * cell, sy * cell, cell, cell);
                                ctx.fillRect(sx * cell, (sy + k) * cell, cell, cell);
                            }
                        }
                    }

                    // 3. Diagonal falling pixel shooting stars
                    for (const meteor of meteors) {
                        const localT = (t + meteor.offset) % meteor.period;
                        const active = 1.5;
                        if (localT > active) {
                            continue;
                        }
                        const progress = localT / active;
                        const headX = Math.floor((meteor.startX - progress * meteor.speed * 1.3) * cols);
                        const headY = Math.floor((meteor.startY + progress * meteor.speed * 1.05) * rows);
                        const env = Math.sin(progress * Math.PI);

                        for (let s = 0; s < meteor.tail; s++) {
                            const mx = headX + s;
                            const my = headY - Math.round(s * 0.78);
                            if (mx < nebStartX || mx >= cols || my < 0 || my >= rows) {
                                continue;
                            }
                            const alpha = (1 - s / meteor.tail) * env * (s === 0 ? 0.9 : 0.6);
                            if (alpha > 0.04) {
                                ctx.fillStyle = `rgba(${rgb}, ${alpha.toFixed(2)})`;
                                ctx.fillRect(mx * cell, my * cell, cell, cell);
                            }
                        }
                    }

                    // 4. Per-pixel Bayer-dithered Ringed Eclipse Orb (zero holes, razor sharp)
                    const cx = (width >= 1024 ? cols * 0.76 : cols * 0.82) + px * 0.45;
                    const cy = rows * 0.54 + py * 0.45;
                    const radius = Math.min(cols, rows) * (width >= 1024 ? 0.145 : 0.12);
                    const tilt = -0.36;
                    const cosT = Math.cos(tilt);
                    const sinT = Math.sin(tilt);

                    const minX = Math.max(0, Math.floor(cx - radius * 2.5));
                    const maxX = Math.min(cols - 1, Math.ceil(cx + radius * 2.5));
                    const minY = Math.max(0, Math.floor(cy - radius * 1.5));
                    const maxY = Math.min(rows - 1, Math.ceil(cy + radius * 1.5));

                    for (let gy = minY; gy <= maxY; gy++) {
                        for (let gx = minX; gx <= maxX; gx++) {
                            const dx = gx - cx;
                            const dy = gy - cy;
                            const dist2 = dx * dx + dy * dy;
                            const inSphere = dist2 <= radius * radius;

                            const rx = dx * cosT - dy * sinT;
                            const ry = (dx * sinT + dy * cosT) * 3.1;
                            const ringDist = Math.hypot(rx, ry);
                            const inRing = ringDist >= radius * 1.3 && ringDist <= radius * 2.22;
                            const ringFront = ry > 0;

                            let shade = 0;

                            if (inSphere && (!inRing || !ringFront)) {
                                const nx = dx / radius;
                                const ny = dy / radius;
                                const nz = Math.sqrt(Math.max(0, 1 - nx * nx - ny * ny));
                                const light = Math.max(0, -nx * 0.56 - ny * 0.56 + nz * 0.61);
                                shade = 0.08 + light * 0.92;
                            } else if (inRing && (!inSphere || ringFront)) {
                                const band = Math.sin((ringDist / radius) * 20 + t * 0.95) * 0.16;
                                const edgeFade = 1 - Math.abs((ringDist - radius * 1.76) / (radius * 0.46));
                                shade = Math.max(0, edgeFade * 0.72 + band);
                            }

                            if (shade > 0.04) {
                                const threshold = (BAYER_4X4[gy & 3][gx & 3] + 0.5) / 16;
                                if (shade > threshold) {
                                    const alpha = Math.min(0.94, 0.24 + shade * 0.72);
                                    ctx.fillStyle = `rgba(${rgb}, ${alpha.toFixed(2)})`;
                                    ctx.fillRect(gx * cell, gy * cell, cell - 0.5, cell - 0.5);
                                }
                            }
                        }
                    }

                    // 5. Interactive cursor pixel trail
                    for (let i = trail.length - 1; i >= 0; i--) {
                        const pt = trail[i];
                        pt.life -= 0.045;
                        if (pt.life <= 0) {
                            trail.splice(i, 1);
                            continue;
                        }
                        ctx.fillStyle = `rgba(${rgb}, ${(pt.life * 0.45).toFixed(2)})`;
                        ctx.fillRect(pt.gx * cell, pt.gy * cell, cell, cell);
                    }

                    if (!reducedMotion) {
                        rafId = requestAnimationFrame(render);
                    }
                };

                if (reducedMotion) {
                    render(0);
                } else {
                    rafId = requestAnimationFrame(render);
                }
            }

            if (!window.__lazyLandingBound) {
                window.__lazyLandingBound = true;

                document.addEventListener('click', (event) => {
                    const copyBtn = event.target.closest('[data-copy-value]');
                    if (copyBtn) {
                        const val = copyBtn.getAttribute('data-copy-value') || '';
                        navigator.clipboard?.writeText(val).then(() => {
                            window.LazyToast?.success('Copied', val);
                        });
                    }
                });

                const initAll = () => {
                    initHeroPixelCanvas();

                    const otp = window.LazyOtpInput?.get('landing-otp');
                    if (otp && !otp.el?.dataset.landingWired) {
                        if (otp.el) {
                            otp.el.dataset.landingWired = '1';
                        }
                        otp.on('complete', ({ value }) => {
                            window.LazyToast?.success('OTP complete', `Entered code ${value}`);
                        });
                    }
                };

                document.addEventListener('DOMContentLoaded', initAll);
                document.addEventListener('livewire:navigated', initAll);
            }
        })();
    </script>
</body>
</html>
