<header class="lazy-compact-header sticky top-0 z-25 h-12 shrink-0 bg-canvas">
    <x-lazy::layout.container size="wide" padded class="flex h-full items-center justify-between gap-3">
    {{-- Left: Mobile Menu + Current Page Title --}}
    <div class="flex min-w-0 items-center gap-2">
        <button
            id="lazy-compact-open"
            type="button"
            aria-label="Open navigation"
            aria-expanded="false"
            aria-controls="lazy-compact-sidebar"
            class="inline-flex size-7 shrink-0 cursor-pointer items-center justify-center rounded-md text-muted transition-colors hover:bg-elevated hover:text-primary lg:hidden"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                <path d="M4 7h16M4 12h16M4 17h12" />
            </svg>
        </button>

        <div class="flex min-w-0 items-center gap-2">
            <span class="hidden size-4 shrink-0 items-center justify-center text-muted sm:inline-flex [&>svg]:size-4">
                @hasSection('header-icon')
                    @yield('header-icon')
                @else
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="6" cy="6" r="2.5" />
                        <circle cx="18" cy="6" r="2.5" />
                        <circle cx="12" cy="18" r="2.5" />
                        <path d="M8.5 6h7M7.2 8.2l3.6 7.6M16.8 8.2l-3.6 7.6" />
                    </svg>
                @endif
            </span>
            <span class="truncate text-sm font-medium text-primary">@yield('header-title', View::hasSection('title') ? View::yieldContent('title') : 'Sidebar Compact')</span>
        </div>
    </div>

    {{-- Center: Compact Search Trigger --}}
    <button
        type="button"
        data-lazy-command-open="lazy-compact-command"
        aria-label="Search"
        class="hidden h-7 w-full max-w-xs cursor-pointer items-center justify-between gap-2 rounded-lg bg-elevated/55 px-2.5 text-xs text-muted transition-colors hover:bg-elevated hover:text-secondary md:flex"
    >
        <span class="flex min-w-0 items-center gap-1.5">
            <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7.5" />
                <path d="m20 20-3.8-3.8" />
            </svg>
            <span class="truncate">Search...</span>
        </span>
        <kbd class="shrink-0 rounded bg-elevated px-1 py-0.5 font-mono text-[10px] leading-none text-muted">⌘K</kbd>
    </button>

    {{-- Right: Quick Actions --}}
    <div class="flex shrink-0 items-center gap-1">
        {{-- Mobile Search --}}
        <button
            type="button"
            data-lazy-command-open="lazy-compact-command"
            aria-label="Search"
            class="inline-flex size-7 cursor-pointer items-center justify-center rounded-md text-muted transition-colors hover:bg-elevated hover:text-primary md:hidden"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="11" cy="11" r="7.5" />
                <path d="m20 20-3.8-3.8" />
            </svg>
        </button>

        {{-- Fullscreen Toggle --}}
        <button
            type="button"
            data-lazy-fullscreen-toggle
            aria-label="Toggle fullscreen"
            title="Toggle fullscreen"
            class="hidden size-7 cursor-pointer items-center justify-center rounded-md text-muted transition-colors hover:bg-elevated hover:text-primary sm:inline-flex"
        >
            <svg data-fs-enter class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M8 3H5a2 2 0 0 0-2 2v3M21 8V5a2 2 0 0 0-2-2h-3M3 16v3a2 2 0 0 0 2 2h3M16 21h3a2 2 0 0 0 2-2v-3" />
            </svg>
            <svg data-fs-exit class="hidden size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M8 3v3a2 2 0 0 1-2 2H3M21 8h-3a2 2 0 0 1-2-2V3M3 16h3a2 2 0 0 1 2 2v3M16 21v-3a2 2 0 0 1 2-2h3" />
            </svg>
        </button>

        {{-- Notifications Popover --}}
        <x-lazy::popover position="bottom-end" width="w-72 max-w-[calc(100vw-2rem)]" title="Notifications" :close-button="true" class="inline-flex items-center">
            <x-slot:trigger>
                <button
                    type="button"
                    aria-label="Notifications"
                    title="Notifications"
                    class="relative inline-flex size-7 cursor-pointer items-center justify-center rounded-md text-muted transition-colors hover:bg-elevated hover:text-primary"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" />
                        <path d="M13.73 21a2 2 0 0 1-3.46 0" />
                    </svg>
                    <span class="absolute top-1.5 right-1.5 size-1.5 rounded-full bg-accent ring-2 ring-canvas"></span>
                </button>
            </x-slot:trigger>

            <div class="divide-y divide-subtle/40 pb-1">
                <a href="#" class="flex items-start gap-2.5 rounded-lg px-2 py-2 transition-colors hover:bg-elevated/60">
                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-accent"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-medium text-primary">New order #1042 received</p>
                        <p class="mt-0.5 truncate text-[11px] text-muted">2 minutes ago · Sales</p>
                    </div>
                </a>
                <a href="#" class="flex items-start gap-2.5 rounded-lg px-2 py-2 transition-colors hover:bg-elevated/60">
                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-success"></span>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-medium text-primary">Weekly backup completed</p>
                        <p class="mt-0.5 truncate text-[11px] text-muted">1 hour ago · System</p>
                    </div>
                </a>
            </div>
        </x-lazy::popover>

        {{-- Preferences / Settings Sheet Trigger --}}
        <button
            type="button"
            data-lazy-sheet-open="lazy-settings-sheet"
            aria-label="Appearance settings"
            title="Preferences"
            class="inline-flex size-7 cursor-pointer items-center justify-center rounded-md text-muted transition-colors hover:bg-elevated hover:text-primary"
        >
            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="3" />
                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.6.85 1 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1Z" />
            </svg>
        </button>
    </div>
    </x-lazy::layout.container>
</header>
