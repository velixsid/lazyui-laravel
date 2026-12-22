<div class="flex min-h-0 flex-1 flex-col">
    {{-- Brand Header (aligned h-12 with right topbar) --}}
    <div data-lazy-compact-brand-row class="relative flex h-12 shrink-0 items-center justify-between gap-2 px-3">
        <a data-lazy-compact-brand href="{{ route('presets.sidebar-compact') }}" class="flex min-w-0 flex-1 items-center gap-2 rounded-md px-1 py-1 transition-colors hover:bg-elevated/60">
            <span class="flex size-6 shrink-0 items-center justify-center rounded-md bg-accent text-[11px] font-bold text-accent-foreground">
                {{ strtoupper(substr('presets.sidebar-compact', 0, 1)) }}
            </span>
            <span data-compact-hide class="truncate text-sm font-semibold tracking-tight text-primary">{{ 'Sidebar Compact' }}</span>
        </a>

        <button
            type="button"
            data-lazy-compact-toggle
            aria-label="Toggle sidebar"
            title="Toggle sidebar (Ctrl + B)"
            class="hidden size-7 shrink-0 cursor-pointer items-center justify-center rounded-md text-muted transition-colors hover:bg-elevated hover:text-primary lg:inline-flex"
        >
            <svg data-lazy-compact-toggle-icon class="size-3.5 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="16" rx="3" />
                <path d="M9 4v16" />
                <path d="m15 10-2 2 2 2" />
            </svg>
        </button>
    </div>

    {{-- Inline Quick Search Trigger --}}
    <div class="px-2.5 pt-1 pb-1.5">
        <button
            type="button"
            data-lazy-command-open="lazy-compact-command"
            data-lazy-compact-search
            aria-label="Search"
            title="Search (⌘K)"
            class="flex h-8 w-full cursor-pointer items-center justify-between gap-2 rounded-lg bg-elevated/55 px-2.5 text-xs text-muted transition-colors hover:bg-elevated hover:text-secondary"
        >
            <span class="flex min-w-0 items-center gap-2">
                <svg class="size-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="11" cy="11" r="7.5" />
                    <path d="m20 20-3.8-3.8" />
                </svg>
                <span data-compact-hide class="truncate">Search</span>
            </span>
            <kbd data-compact-hide class="shrink-0 font-mono text-[10px] text-muted">⌘K</kbd>
        </button>
    </div>

    {{-- Compact Scrollable Navigation --}}
    <div data-lazy-scroll class="flex-1 overflow-y-auto px-2 py-2">
        <x-lazy::layout.nav label="Navigation" pinnable pin-label="Pinned" :max-pins="4">
            <x-lazy::layout.nav.group>
                <x-lazy::layout.nav.item href="{{ route('presets.sidebar-compact') }}" :active="request()->routeIs('presets.sidebar-compact')" :pinnable="false">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.5" aria-hidden="true">
                            <path d="M7.88403 3.86687L5.88403 5.10813C3.98695 6.28551 3.0384 6.87421 2.5192 7.82274C2 8.77128 2 9.91549 2 12.2039V13.725C2 17.6258 2 19.5763 3.17157 20.7881C4.34315 22 6.22876 22 10 22H14C17.7712 22 19.6569 22 20.8284 20.7881C22 19.5763 22 17.6258 22 13.725V12.2039C22 9.91549 22 8.77128 21.4808 7.82274C20.9616 6.87421 20.0131 6.28551 18.116 5.10812L16.116 3.86687C14.1106 2.62229 13.1079 2 12 2C10.8921 2 9.88939 2.62229 7.88403 3.86687Z" />
                            <path d="M12 15L12 18" />
                        </svg>
                    </x-slot:icon>
                    Dashboard
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#" pin-id="compact-inbox" badge="39">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="22 12 16 12 14 15 10 15 8 12 2 12" />
                            <path d="M5.45 5.11 2 12v6a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-6l-3.45-6.89A2 2 0 0 0 16.76 4H7.24a2 2 0 0 0-1.79 1.11z" />
                        </svg>
                    </x-slot:icon>
                    Inbox
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#" pin-id="compact-messages" badge="17">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z" />
                        </svg>
                    </x-slot:icon>
                    Messages
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Your Space" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#" pin-id="compact-emails" badge="5">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                    </x-slot:icon>
                    Emails
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#" pin-id="compact-tasks" badge="15">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m9 11 3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                    </x-slot:icon>
                    Tasks
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#" pin-id="compact-notes">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <path d="M14 2v6h6M16 13H8M16 17H8" />
                        </svg>
                    </x-slot:icon>
                    Notes
                </x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>

            <x-lazy::layout.nav.group label="Company" variant="label" collapsible open>
                <x-lazy::layout.nav.item href="#" pin-id="compact-leads" badge="8">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 8v4l2.5 2.5" />
                        </svg>
                    </x-slot:icon>
                    Leads
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.item href="#" pin-id="compact-customers">
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="9" cy="7" r="3.5" />
                            <path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                            <path d="M16 4.5a3.5 3.5 0 0 1 0 6.5" />
                        </svg>
                    </x-slot:icon>
                    Customers
                </x-lazy::layout.nav.item>

                <x-lazy::layout.nav.group label="Management" collapsible>
                    <x-slot:icon>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                    </x-slot:icon>
                    <x-lazy::layout.nav.item href="#">Roles &amp; Permissions</x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#">Audit Logs</x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>
            </x-lazy::layout.nav.group>
        </x-lazy::layout.nav>
    </div>

    {{-- Bottom Profile Switcher & Upward Popover --}}
    <div class="shrink-0 p-2.5">
        <x-lazy::popover
            id="lazy-compact-account"
            data-lazy-compact-profile-wrap
            position="top-start"
            width="w-64"
            :offset="8"
            bare
            class="lazy-compact-profile-wrap block w-full"
        >
            <x-slot:trigger>
                <button
                    type="button"
                    data-lazy-compact-profile-btn
                    aria-label="Account menu"
                    class="flex w-full cursor-pointer items-center justify-between gap-2.5 rounded-2xl bg-elevated/45 p-2 text-left transition-colors hover:bg-elevated focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent"
                >
                    <span class="flex min-w-0 items-center gap-2.5">
                        <span class="relative inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-elevated text-xs font-semibold text-primary">
                            A
                            <span class="absolute right-0 bottom-0 size-2 rounded-full bg-success ring-2 ring-sidebar" aria-hidden="true"></span>
                        </span>
                        <span data-compact-hide class="min-w-0">
                            <span class="block truncate text-[13px] leading-tight font-medium text-primary">Administrator</span>
                            <span class="mt-0.5 block truncate text-[11px] leading-tight text-muted">admin@example.com</span>
                        </span>
                    </span>

                    <svg data-compact-hide class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m7 15 5 5 5-5" />
                        <path d="m7 9 5-5 5 5" />
                    </svg>
                </button>
            </x-slot:trigger>

            <div class="overflow-hidden rounded-xl">
                {{-- Workspace Header --}}
                <div class="flex items-center justify-between gap-2 border-b border-subtle/60 px-3.5 py-2.5">
                    <span class="flex min-w-0 items-center gap-2">
                        <span class="flex size-5 shrink-0 items-center justify-center rounded bg-accent text-[10px] font-bold text-accent-foreground">
                            {{ strtoupper(substr('presets.sidebar-compact', 0, 1)) }}
                        </span>
                        <span class="truncate text-xs font-semibold text-primary">{{ 'Sidebar Compact' }}</span>
                    </span>
                    <span class="shrink-0 font-mono text-[11px] text-muted">v2.1</span>
                </div>

                {{-- Account Actions --}}
                <div class="space-y-0.5 p-1.5">
                    <button
                        type="button"
                        data-lazy-popover-close
                        onclick="window.LazyToast?.info('Account settings opened')"
                        class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-[13px] text-secondary transition-colors hover:bg-elevated hover:text-primary"
                    >
                        <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="8" r="4" />
                            <path d="M5 20a7 7 0 0 1 14 0" />
                        </svg>
                        <span>Account Settings</span>
                    </button>

                    <button
                        type="button"
                        data-lazy-popover-close
                        data-lazy-sheet-open="lazy-settings-sheet"
                        class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-[13px] text-secondary transition-colors hover:bg-elevated hover:text-primary"
                    >
                        <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="4" />
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
                        </svg>
                        <span>Appearance</span>
                    </button>

                    <button
                        type="button"
                        data-lazy-popover-close
                        onclick="window.LazyToast?.success('Upgrade plans opened')"
                        class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-[13px] text-secondary transition-colors hover:bg-elevated hover:text-primary"
                    >
                        <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3Z" />
                        </svg>
                        <span class="flex flex-1 items-center justify-between gap-2">
                            <span>Upgrade to Pro</span>
                            <svg class="size-3.5 text-success" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M13 2 3 14h8l-1 8 10-12h-8l1-8z" />
                            </svg>
                        </span>
                    </button>

                    <button
                        type="button"
                        onclick="window.LazySettings?.setTheme('toggle')"
                        class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-[13px] text-secondary transition-colors hover:bg-elevated hover:text-primary"
                    >
                        <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                        </svg>
                        <span>Toggle Theme</span>
                    </button>

                    <a
                        href="{{ \Illuminate\Support\Facades\Route::has('docs.index') ? route('docs.index') : url('/') }}"
                        class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-[13px] text-secondary transition-colors hover:bg-elevated hover:text-primary"
                    >
                        <svg class="size-4 shrink-0 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20" />
                        </svg>
                        <span>Back to Docs</span>
                    </a>

                    <button
                        type="button"
                        data-lazy-popover-close
                        onclick="window.LazyToast?.warning('Signed out (demo)')"
                        class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-[13px] text-danger transition-colors hover:bg-danger/10"
                    >
                        <svg class="size-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                            <polyline points="16 17 21 12 16 7" />
                            <line x1="21" y1="12" x2="9" y2="12" />
                        </svg>
                        <span>Sign out</span>
                    </button>
                </div>

                {{-- Identity Footer --}}
                <div class="flex items-center justify-between gap-2 border-t border-subtle/60 px-3.5 py-2.5">
                    <div class="min-w-0">
                        <p class="truncate text-xs font-medium text-primary">Administrator</p>
                        <p class="mt-0.5 truncate text-[11px] text-muted">
                            <span class="text-info">Admin</span>
                            <span class="mx-1">·</span>
                            <span>admin@example.com</span>
                        </p>
                    </div>
                    <button
                        type="button"
                        data-lazy-popover-close
                        onclick="window.LazyToast?.info('Switch workspace account')"
                        aria-label="Switch account"
                        title="Switch account"
                        class="inline-flex size-7 shrink-0 cursor-pointer items-center justify-center rounded-md text-muted transition-colors hover:bg-elevated hover:text-primary"
                    >
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m17 2 4 4-4 4" />
                            <path d="M3 11v-1a4 4 0 0 1 4-4h14" />
                            <path d="m7 22-4-4 4-4" />
                            <path d="M21 13v1a4 4 0 0 1-4 4H3" />
                        </svg>
                    </button>
                </div>
            </div>
        </x-lazy::popover>
    </div>
</div>
