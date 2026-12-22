@extends('presets.sidebar-compact.layouts.app')

@section('title', 'Sidebar Compact — Presets')
@section('header-title', 'Sidebar Compact')

@section('content')
    <x-lazy::layout.container size="wide" padded class="space-y-6 py-5 lg:py-6">
        {{-- Page Header --}}
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-primary">Sidebar Compact</h1>
            <p class="mt-1 text-sm text-secondary">
                Full-height sidebar with aligned topbar, upward account popover, and edge-to-edge full-content canvas.
            </p>
        </div>

        {{-- Install Guide Card --}}
        <section class="lazy-surface rounded-2xl bg-card p-6">
            <div>
                <h2 class="text-base font-semibold text-primary">Install this preset</h2>
                <p class="mt-1 text-sm text-secondary">
                    Generate the layout files, starter view, and route file into your application using Artisan.
                </p>
            </div>

            <div class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-subtle/60 bg-elevated/60 px-4 py-3">
                <code id="preset-compact-install-cmd" class="truncate font-mono text-xs text-primary sm:text-[13px]">php artisan lazy:preset admin --preset=sidebar-compact</code>
                <button
                    type="button"
                    onclick="navigator.clipboard?.writeText(document.getElementById('preset-compact-install-cmd').textContent.trim()).then(() => window.LazyToast?.success?.('Copied', 'Artisan command copied to clipboard.'))"
                    class="inline-flex h-7 shrink-0 cursor-pointer items-center gap-1.5 rounded-lg border border-subtle/60 bg-card px-2.5 text-xs font-medium text-secondary transition-colors hover:text-primary"
                >
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="9" y="9" width="13" height="13" rx="2" />
                        <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1" />
                    </svg>
                    Copy
                </button>
            </div>

            <div class="mt-5 grid gap-4 border-t border-subtle/60 pt-5 text-xs sm:grid-cols-3">
                <div>
                    <p class="font-medium text-primary">1. Layout &amp; Partials</p>
                    <p class="mt-1 text-muted">
                        Published to <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">resources/views/admin/layouts/</code>
                    </p>
                </div>
                <div>
                    <p class="font-medium text-primary">2. Starter Page</p>
                    <p class="mt-1 text-muted">
                        Edit content in <code class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">resources/views/admin/index.blade.php</code>
                    </p>
                </div>
                <div>
                    <p class="font-medium text-primary">3. Shortcuts</p>
                    <p class="mt-1 text-muted">
                        Press <kbd class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">Ctrl+B</kbd> for minimal sidebar or <kbd class="rounded bg-elevated px-1.5 py-0.5 font-mono text-[11px] text-primary">⌘K</kbd> for command search
                    </p>
                </div>
            </div>
        </section>
    </x-lazy::layout.container>
@endsection
