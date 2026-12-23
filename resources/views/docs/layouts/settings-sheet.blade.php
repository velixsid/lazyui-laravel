<x-lazy::sheet id="lazy-settings-sheet" title="Preferences" description="Customize appearance, surface, radius, and font" side="right" size="md">
    <div id="lazySettings" class="space-y-4">
        <div class="lazy-surface divide-y divide-subtle/60 rounded-2xl bg-card dark:bg-elevated/40">
            {{-- Appearance --}}
            <div class="p-4">
                <div class="mb-3.5 flex items-center gap-2 text-primary">
                    <svg class="size-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2" />
                        <path d="M12 20v2" />
                        <path d="m4.93 4.93 1.41 1.41" />
                        <path d="m17.66 17.66 1.41 1.41" />
                        <path d="M2 12h2" />
                        <path d="M20 12h2" />
                        <path d="m6.34 17.66-1.41 1.41" />
                        <path d="m19.07 4.93-1.41 1.41" />
                    </svg>
                    <span class="text-sm font-medium">Appearance</span>
                </div>

                <div class="grid grid-cols-3 gap-2.5">
                    {{-- Light --}}
                    <button
                        type="button"
                        data-theme-mode="light"
                        onclick="window.LazySettings?.setTheme('light')"
                        class="group flex cursor-pointer flex-col items-center gap-2 focus:outline-hidden"
                    >
                        <div class="w-full rounded-xl p-1 ring-1 ring-transparent transition-[box-shadow,transform] duration-150 group-hover:ring-strong/60 group-active:scale-[0.97] group-data-active:ring-primary/80">
                            <div class="relative flex aspect-16/11 w-full flex-col justify-between overflow-hidden rounded-lg bg-zinc-200 p-2 inset-ring inset-ring-black/10 dark:bg-zinc-600/55 dark:inset-ring-white/10">
                                <div class="flex items-center gap-1">
                                    <span class="size-1 rounded-full bg-zinc-400"></span>
                                    <span class="size-1 rounded-full bg-zinc-400"></span>
                                    <span class="size-1 rounded-full bg-zinc-400"></span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="size-4.5 shrink-0 rounded-full bg-linear-to-br from-white to-zinc-300 shadow-xs ring-1 ring-black/10"></span>
                                    <div class="flex-1 space-y-1">
                                        <span class="block h-1.5 w-3/4 rounded-full bg-zinc-400/90"></span>
                                        <span class="block h-1 w-full rounded-full bg-zinc-400/50"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="text-xs font-medium text-muted transition-colors group-hover:text-secondary group-data-active:text-primary">Light</span>
                    </button>

                    {{-- Dark --}}
                    <button
                        type="button"
                        data-theme-mode="dark"
                        onclick="window.LazySettings?.setTheme('dark')"
                        class="group flex cursor-pointer flex-col items-center gap-2 focus:outline-hidden"
                    >
                        <div class="w-full rounded-xl p-1 ring-1 ring-transparent transition-[box-shadow,transform] duration-150 group-hover:ring-strong/60 group-active:scale-[0.97] group-data-active:ring-primary/80">
                            <div class="relative flex aspect-16/11 w-full flex-col justify-between overflow-hidden rounded-lg bg-zinc-800 p-2 inset-ring inset-ring-white/10 dark:bg-zinc-900">
                                <div class="flex items-center gap-1">
                                    <span class="size-1 rounded-full bg-zinc-600"></span>
                                    <span class="size-1 rounded-full bg-zinc-600"></span>
                                    <span class="size-1 rounded-full bg-zinc-600"></span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <span class="size-4.5 shrink-0 rounded-full bg-linear-to-br from-zinc-600 to-zinc-950 shadow-xs ring-1 ring-white/10"></span>
                                    <div class="flex-1 space-y-1">
                                        <span class="block h-1.5 w-3/4 rounded-full bg-zinc-500/80"></span>
                                        <span class="block h-1 w-full rounded-full bg-zinc-700/80"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="text-xs font-medium text-muted transition-colors group-hover:text-secondary group-data-active:text-primary">Dark</span>
                    </button>

                    {{-- Auto --}}
                    <button
                        type="button"
                        data-theme-mode="auto"
                        onclick="window.LazySettings?.setTheme('auto')"
                        class="group flex cursor-pointer flex-col items-center gap-2 focus:outline-hidden"
                    >
                        <div class="w-full rounded-xl p-1 ring-1 ring-transparent transition-[box-shadow,transform] duration-150 group-hover:ring-strong/60 group-active:scale-[0.97] group-data-active:ring-primary/80">
                            <div class="relative flex aspect-16/11 w-full flex-col justify-between overflow-hidden rounded-lg bg-zinc-800 p-2 inset-ring inset-ring-white/10 dark:bg-zinc-900">
                                <div class="pointer-events-none absolute inset-y-0 left-0 w-1/2 bg-zinc-200 dark:bg-zinc-600/55"></div>
                                <div class="relative flex items-center gap-1">
                                    <span class="size-1 rounded-full bg-zinc-400"></span>
                                    <span class="size-1 rounded-full bg-zinc-400"></span>
                                    <span class="size-1 rounded-full bg-zinc-400"></span>
                                </div>
                                <div class="relative flex items-center gap-1.5">
                                    <span class="size-4.5 shrink-0 rounded-full bg-linear-to-br from-zinc-200 to-zinc-500 shadow-xs ring-1 ring-black/15"></span>
                                    <div class="flex-1 space-y-1">
                                        <span class="block h-1.5 w-3/4 rounded-full bg-zinc-500/80"></span>
                                        <span class="block h-1 w-full rounded-full bg-zinc-700/80"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="text-xs font-medium text-muted transition-colors group-hover:text-secondary group-data-active:text-primary">Auto</span>
                    </button>
                </div>
            </div>

            {{-- Surface --}}
            <div class="flex items-center justify-between gap-3 px-4 py-3">
                <div class="flex shrink-0 items-center gap-2 text-primary">
                    <svg class="size-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="3" rx="3" />
                        <path d="M3 9h18" />
                    </svg>
                    <span class="text-sm font-medium">Surface</span>
                </div>

                <div class="inline-flex items-center gap-0.5 rounded-lg bg-elevated/65 p-1 inset-ring inset-ring-subtle/60 dark:bg-canvas/70">
                    <button
                        type="button"
                        data-theme-style="shadow"
                        onclick="window.LazySettings?.setStyle('shadow')"
                        class="h-7 cursor-pointer rounded-md px-2.5 text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Shadow
                    </button>
                    <button
                        type="button"
                        data-theme-style="border"
                        onclick="window.LazySettings?.setStyle('border')"
                        class="h-7 cursor-pointer rounded-md px-2.5 text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Border
                    </button>
                    <button
                        type="button"
                        data-theme-style="flat"
                        onclick="window.LazySettings?.setStyle('flat')"
                        class="h-7 cursor-pointer rounded-md px-2.5 text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Flat
                    </button>
                </div>
            </div>

            {{-- Radius (Stepped dot-bar control) --}}
            <div class="space-y-3 px-4 py-3.5">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 text-primary">
                        <svg class="size-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12v4a3 3 0 0 0 3 3h4" />
                            <path d="M19 12V8a3 3 0 0 0-3-3h-4" />
                        </svg>
                        <span class="text-sm font-medium">Radius</span>
                    </div>

                    <span
                        data-theme-radius-label
                        class="inline-flex h-6 items-center rounded-md bg-elevated/80 px-2.5 text-xs font-medium text-primary inset-ring inset-ring-subtle/60"
                    >
                        Compact
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        data-theme-radius-dec
                        aria-label="Decrease corner radius"
                        onclick="window.LazySettings?.stepRadius(-1)"
                        class="inline-flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-full bg-elevated/70 text-secondary inset-ring inset-ring-subtle/60 transition-[background-color,color,transform,opacity] duration-150 hover:bg-elevated hover:text-primary active:scale-95 disabled:cursor-not-allowed disabled:opacity-35"
                    >
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M5 12h14" />
                        </svg>
                    </button>

                    <div class="relative h-8 flex-1 overflow-hidden rounded-full bg-elevated/70 inset-ring inset-ring-subtle/60 transition-shadow focus-within:ring-2 focus-within:ring-primary/40 dark:bg-canvas/75">
                        {{-- Progress fill --}}
                        <div
                            data-theme-radius-fill
                            class="pointer-events-none absolute inset-y-0 left-0 bg-primary/18 transition-[width] duration-200 ease-out dark:bg-white/18"
                            style="width: calc(14px + (100% - 28px) * 0.3333);"
                        ></div>

                        {{-- Discrete dot markers --}}
                        <div class="pointer-events-none absolute inset-x-3.5 inset-y-0 flex items-center justify-between" aria-hidden="true">
                            <span class="size-1.5 rounded-full bg-muted/40"></span>
                            <span class="size-1.5 rounded-full bg-muted/40"></span>
                            <span class="size-1.5 rounded-full bg-muted/40"></span>
                            <span class="size-1.5 rounded-full bg-muted/40"></span>
                        </div>

                        {{-- Pill handle / thumb --}}
                        <div class="pointer-events-none absolute inset-x-3.5 inset-y-0 flex items-center" aria-hidden="true">
                            <span
                                data-theme-radius-thumb
                                class="absolute h-5 w-1.5 -translate-x-1/2 rounded-full bg-primary shadow-sm transition-[left] duration-200 ease-out"
                                style="left: 33.3333%;"
                            ></span>
                        </div>

                        <input
                            type="range"
                            min="0"
                            max="3"
                            step="1"
                            value="1"
                            aria-label="Corner radius"
                            data-theme-radius-slider
                            oninput="window.LazySettings?.setRadius(['sharp','compact','default','soft'][Number(this.value)])"
                            class="absolute inset-0 h-full w-full cursor-pointer opacity-0"
                        />
                    </div>

                    <button
                        type="button"
                        data-theme-radius-inc
                        aria-label="Increase corner radius"
                        onclick="window.LazySettings?.stepRadius(1)"
                        class="inline-flex size-8 shrink-0 cursor-pointer items-center justify-center rounded-full bg-elevated/70 text-secondary inset-ring inset-ring-subtle/60 transition-[background-color,color,transform,opacity] duration-150 hover:bg-elevated hover:text-primary active:scale-95 disabled:cursor-not-allowed disabled:opacity-35"
                    >
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M5 12h14" />
                            <path d="M12 5v14" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Palette --}}
            <div class="flex items-center justify-between gap-3 px-4 py-3">
                <div class="flex shrink-0 items-center gap-2 text-primary">
                    <svg class="size-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="13.5" cy="6.5" r=".5" fill="currentColor" />
                        <circle cx="17.5" cy="10.5" r=".5" fill="currentColor" />
                        <circle cx="8.5" cy="7.5" r=".5" fill="currentColor" />
                        <circle cx="6.5" cy="12.5" r=".5" fill="currentColor" />
                        <path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z" />
                    </svg>
                    <span class="text-sm font-medium">Palette</span>
                </div>

                <div class="inline-flex items-center gap-0.5 rounded-lg bg-elevated/65 p-1 inset-ring inset-ring-subtle/60 dark:bg-canvas/70">
                    <button
                        type="button"
                        data-theme-palette="default"
                        onclick="window.LazySettings?.setPalette('default')"
                        class="h-7 cursor-pointer rounded-md px-3 text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Default
                    </button>
                    <button
                        type="button"
                        data-theme-palette="soft"
                        onclick="window.LazySettings?.setPalette('soft')"
                        class="h-7 cursor-pointer rounded-md px-3 text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Soft
                    </button>
                </div>
            </div>

            {{-- Font --}}
            <div class="flex items-center justify-between gap-3 px-4 py-3">
                <div class="flex shrink-0 items-center gap-2 text-primary">
                    <svg class="size-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline points="4 7 4 4 20 4 20 7" />
                        <line x1="9" x2="15" y1="20" y2="20" />
                        <line x1="12" x2="12" y1="4" y2="20" />
                    </svg>
                    <span class="text-sm font-medium">Font</span>
                </div>

                <div class="inline-flex items-center gap-0.5 rounded-lg bg-elevated/65 p-1 inset-ring inset-ring-subtle/60 dark:bg-canvas/70">
                    <button
                        type="button"
                        data-theme-font="inter"
                        onclick="window.LazySettings?.setFont('inter')"
                        style="font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;"
                        class="h-7 cursor-pointer rounded-md px-2.5 text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Inter
                    </button>
                    <button
                        type="button"
                        data-theme-font="sans"
                        onclick="window.LazySettings?.setFont('sans')"
                        style="font-family: ui-sans-serif, system-ui, sans-serif;"
                        class="h-7 cursor-pointer rounded-md px-2.5 text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Sans
                    </button>
                    <button
                        type="button"
                        data-theme-font="mono"
                        onclick="window.LazySettings?.setFont('mono')"
                        class="h-7 cursor-pointer rounded-md px-2.5 font-mono text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Mono
                    </button>
                    <button
                        type="button"
                        data-theme-font="serif"
                        onclick="window.LazySettings?.setFont('serif')"
                        class="h-7 cursor-pointer rounded-md px-2.5 font-serif text-xs font-medium text-muted transition-[color,background-color,box-shadow] duration-150 hover:text-secondary data-active:bg-card data-active:text-primary data-active:shadow-xs dark:data-active:bg-elevated"
                    >
                        Serif
                    </button>
                </div>
            </div>
        </div>

        {{-- Quick Toggle --}}
        <div class="lazy-surface flex items-center justify-between gap-3 rounded-2xl bg-card px-4 py-3 dark:bg-elevated/40">
            <div class="flex items-center gap-2 text-primary">
                <svg class="size-4 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect width="20" height="16" x="2" y="4" rx="2" />
                    <path d="M6 8h.001" />
                    <path d="M10 8h.001" />
                    <path d="M14 8h.001" />
                    <path d="M18 8h.001" />
                    <path d="M8 12h.001" />
                    <path d="M12 12h.001" />
                    <path d="M16 12h.001" />
                    <path d="M7 16h10" />
                </svg>
                <span class="text-sm font-medium">Quick toggle</span>
            </div>
            <div class="flex items-center gap-1 text-xs text-muted">
                <kbd class="inline-flex h-6 items-center rounded-md bg-elevated/80 px-2 font-mono text-[11px] font-medium text-secondary inset-ring inset-ring-subtle/60">Ctrl</kbd>
                <span>+</span>
                <kbd class="inline-flex h-6 items-center rounded-md bg-elevated/80 px-2 font-mono text-[11px] font-medium text-secondary inset-ring inset-ring-subtle/60">D</kbd>
            </div>
        </div>
    </div>

    <x-slot:footer>
        <div class="flex items-center justify-between gap-3">
            <button
                type="button"
                onclick="window.LazySettings?.resetAppearance()"
                class="inline-flex h-9 cursor-pointer items-center gap-1.5 rounded-lg px-3 text-xs font-medium text-secondary transition-colors hover:bg-elevated hover:text-primary"
            >
                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                    <path d="M3 3v5h5" />
                </svg>
                <span>Reset default</span>
            </button>
            <button
                type="button"
                data-lazy-sheet-close
                class="inline-flex h-9 cursor-pointer items-center justify-center rounded-lg bg-accent px-5 text-xs font-medium text-accent-foreground transition-opacity hover:opacity-90 active:scale-[0.97]"
            >
                Done
            </button>
        </div>
    </x-slot:footer>
</x-lazy::sheet>
