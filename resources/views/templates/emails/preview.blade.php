<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>{{ $current['label'] }} · Email Templates — {{ config('app.name', 'LazyUI') }}</title>

    <script src="{{ asset('lazy/theme.js') }}" data-navigate-once></script>
    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js'])
</head>
<body class="h-dvh overflow-hidden bg-sidebar font-sans text-primary antialiased">
    <div class="flex h-dvh flex-col lg:flex-row">
        {{-- Left Email List Sidebar --}}
        <aside class="flex w-full shrink-0 flex-col border-b border-subtle bg-sidebar lg:w-72 lg:border-r lg:border-b-0">
            <div class="flex h-13 shrink-0 items-center justify-between border-b border-subtle px-4">
                <a href="{{ route('docs.template', 'emails') }}" class="inline-flex items-center gap-2 text-xs font-medium text-secondary transition-colors hover:text-primary">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                    Back to Docs
                </a>
                <span class="rounded-md bg-elevated px-2 py-0.5 font-mono text-[11px] text-muted">19 emails</span>
            </div>

            {{-- Mobile Select Switcher --}}
            <div class="p-3 lg:hidden">
                <select
                    aria-label="Choose email template"
                    onchange="if (this.value) window.location.href = this.value"
                    class="lazy-control lazy-select-surface h-9 w-full rounded-lg border border-subtle bg-card px-3 text-sm text-primary focus:outline-none"
                >
                    @foreach ($catalog as $catKey => $group)
                        <optgroup label="{{ $group['label'] }}">
                            @foreach ($group['items'] as $itemSlug => $item)
                                <option
                                    value="{{ route('templates.emails.show', ['category' => $catKey, 'slug' => $itemSlug]) }}"
                                    @selected($catKey === $category && $itemSlug === $slug)
                                >
                                    {{ $item['label'] }}
                                </option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </select>
            </div>

            {{-- Desktop Sidebar Navigation --}}
            <div data-lazy-scroll class="hidden flex-1 overflow-y-auto px-3 py-3 lg:block">
                <x-lazy::layout.nav label="Email Templates">
                    @foreach ($catalog as $catKey => $group)
                        <x-lazy::layout.nav.group :label="$group['label']" variant="label" collapsible open>
                            @foreach ($group['items'] as $itemSlug => $item)
                                <x-lazy::layout.nav.item
                                    :href="route('templates.emails.show', ['category' => $catKey, 'slug' => $itemSlug])"
                                    :active="$catKey === $category && $itemSlug === $slug"
                                >
                                    {{ $item['label'] }}
                                </x-lazy::layout.nav.item>
                            @endforeach
                        </x-lazy::layout.nav.group>
                    @endforeach
                </x-lazy::layout.nav>
            </div>
        </aside>

        {{-- Right Main Email Client Canvas --}}
        <main class="flex min-h-0 min-w-0 flex-1 flex-col bg-canvas">
            {{-- Top Toolbar --}}
            <header class="flex shrink-0 flex-wrap items-center justify-between gap-3 border-b border-subtle bg-card px-4 py-2.5 sm:px-6">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-muted">{{ $categoryLabel }}</span>
                        <h1 class="truncate text-sm font-semibold text-primary">{{ $current['label'] }}</h1>
                    </div>
                    <p class="mt-0.5 truncate text-xs text-muted">{{ $current['description'] }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    {{-- View Tab Toggle --}}
                    <div class="inline-flex rounded-lg border border-subtle bg-elevated/60 p-0.5 text-xs">
                        <button
                            type="button"
                            data-email-tab="preview"
                            class="cursor-pointer rounded-md bg-card px-2.5 py-1 font-medium text-primary shadow-xs transition-colors"
                        >
                            Preview
                        </button>
                        <button
                            type="button"
                            data-email-tab="usage"
                            class="cursor-pointer rounded-md px-2.5 py-1 font-medium text-secondary transition-colors hover:text-primary"
                        >
                            Laravel Usage
                        </button>
                    </div>

                    {{-- Desktop / Mobile Viewport Toggle --}}
                    <div class="hidden items-center rounded-lg border border-subtle bg-elevated/60 p-0.5 text-xs sm:inline-flex" data-email-viewport-group>
                        <button
                            type="button"
                            data-email-viewport="desktop"
                            title="Desktop preview"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-md bg-card px-2 py-1 font-medium text-primary shadow-xs transition-colors"
                        >
                            Desktop
                        </button>
                        <button
                            type="button"
                            data-email-viewport="mobile"
                            title="Mobile 375px preview"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-md px-2 py-1 font-medium text-secondary transition-colors hover:text-primary"
                        >
                            Mobile
                        </button>
                    </div>

                    <a
                        href="{{ $rawUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex h-7.5 items-center gap-1.5 rounded-lg border border-subtle bg-card px-2.5 text-xs font-medium text-secondary transition-colors hover:bg-elevated hover:text-primary"
                    >
                        Raw HTML
                        <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M7 17 17 7M7 7h10v10" />
                        </svg>
                    </a>

                    <button
                        type="button"
                        onclick="window.LazySettings?.setTheme('toggle')"
                        aria-label="Toggle theme"
                        title="Toggle light / dark theme"
                        class="inline-flex size-7.5 cursor-pointer items-center justify-center rounded-lg border border-subtle bg-card text-secondary transition-colors hover:bg-elevated hover:text-primary"
                    >
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 3v18" />
                        </svg>
                    </button>
                </div>
            </header>

            {{-- Email Metadata Strip --}}
            <div class="shrink-0 border-b border-subtle bg-sidebar/50 px-4 py-2.5 text-xs sm:px-6">
                <div class="mx-auto flex max-w-4xl flex-wrap items-center gap-x-6 gap-y-1">
                    <div class="flex min-w-0 items-center gap-1.5">
                        <span class="text-muted">Subject:</span>
                        <span class="truncate font-medium text-primary">{{ $current['subject'] }}</span>
                    </div>
                    <div class="flex min-w-0 items-center gap-1.5">
                        <span class="text-muted">From:</span>
                        <span class="truncate font-mono text-[11px] text-secondary">{{ $current['from'] }}</span>
                    </div>
                    <div class="flex min-w-0 items-center gap-1.5">
                        <span class="text-muted">View:</span>
                        <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">emails.{{ $category }}.{{ $slug }}</code>
                    </div>
                </div>
            </div>

            {{-- Preview Pane --}}
            <div data-email-pane="preview" class="flex min-h-0 flex-1 justify-center overflow-y-auto p-4 sm:p-6">
                <div
                    data-email-frame-shell
                    class="flex h-full min-h-[600px] w-full max-w-[700px] flex-col overflow-hidden rounded-2xl border border-subtle bg-card shadow-sm transition-[max-width] duration-200"
                >
                    <iframe
                        src="{{ $rawUrl }}"
                        title="{{ $current['label'] }} email preview"
                        class="h-full min-h-[600px] w-full flex-1 border-0 bg-transparent"
                    ></iframe>
                </div>
            </div>

            {{-- Laravel Usage Code Pane --}}
            <div data-email-pane="usage" hidden class="min-h-0 flex-1 overflow-y-auto p-4 sm:p-6">
                <div class="mx-auto max-w-3xl space-y-4">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <h2 class="text-sm font-semibold text-primary">Plug-and-Play Laravel Usage</h2>
                            <p class="text-xs text-muted">Install via <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">php artisan lazy:template emails</code> and pass variables directly — no Blade edits needed.</p>
                        </div>
                        <button
                            type="button"
                            data-email-copy-usage
                            class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border border-subtle bg-card px-3 text-xs font-medium text-primary transition-colors hover:bg-elevated"
                        >
                            Copy PHP
                        </button>
                    </div>

                    <pre class="overflow-x-auto rounded-2xl border border-subtle bg-sidebar p-5 font-mono text-xs leading-relaxed text-primary"><code data-email-usage-code>{{ $usageCode }}</code></pre>
                </div>
            </div>
        </main>
    </div>

    <script>
        (() => {
            const tabBtns = document.querySelectorAll('[data-email-tab]');
            const panes = document.querySelectorAll('[data-email-pane]');
            const vpBtns = document.querySelectorAll('[data-email-viewport]');
            const vpGroup = document.querySelector('[data-email-viewport-group]');
            const shell = document.querySelector('[data-email-frame-shell]');
            const copyBtn = document.querySelector('[data-email-copy-usage]');
            const codeEl = document.querySelector('[data-email-usage-code]');

            tabBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const target = btn.getAttribute('data-email-tab');
                    tabBtns.forEach((b) => {
                        const active = b === btn;
                        b.classList.toggle('bg-card', active);
                        b.classList.toggle('text-primary', active);
                        b.classList.toggle('shadow-xs', active);
                        b.classList.toggle('text-secondary', !active);
                    });
                    panes.forEach((pane) => {
                        pane.hidden = pane.getAttribute('data-email-pane') !== target;
                    });
                    if (vpGroup) {
                        vpGroup.classList.toggle('opacity-40', target !== 'preview');
                        vpGroup.classList.toggle('pointer-events-none', target !== 'preview');
                    }
                });
            });

            vpBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const mode = btn.getAttribute('data-email-viewport');
                    vpBtns.forEach((b) => {
                        const active = b === btn;
                        b.classList.toggle('bg-card', active);
                        b.classList.toggle('text-primary', active);
                        b.classList.toggle('shadow-xs', active);
                        b.classList.toggle('text-secondary', !active);
                    });
                    if (shell) {
                        shell.classList.toggle('max-w-[375px]', mode === 'mobile');
                        shell.classList.toggle('max-w-[700px]', mode !== 'mobile');
                    }
                });
            });

            copyBtn?.addEventListener('click', async () => {
                if (!codeEl) return;
                try {
                    await navigator.clipboard.writeText(codeEl.textContent || '');
                    const prev = copyBtn.textContent;
                    copyBtn.textContent = 'Copied!';
                    setTimeout(() => {
                        copyBtn.textContent = prev;
                    }, 1500);
                } catch {}
            });
        })();
    </script>
</body>
</html>
