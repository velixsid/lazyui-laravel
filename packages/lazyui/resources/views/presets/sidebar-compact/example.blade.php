@extends('[path].layouts.app')

@section('title', 'Dashboard — ' . ucfirst('[path]'))
@section('header-title', 'Dashboard')

@section('content')
    <x-lazy::layout.container size="wide" padded class="space-y-6 py-5 lg:py-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-1.5 text-xs">
                <span class="rounded-md bg-elevated px-2.5 py-1 font-medium text-primary">All</span>
                <span class="px-2.5 py-1 text-muted">Active</span>
                <span class="px-2.5 py-1 text-muted">Archived</span>
            </div>

            <x-lazy::button variant="secondary" size="xs" data-lazy-sheet-open="lazy-settings-sheet">
                Customize Theme
            </x-lazy::button>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="lazy-surface rounded-2xl bg-card p-5">
                <p class="text-xs text-muted">Total Users</p>
                <p class="mt-1.5 text-2xl font-semibold tabular-nums text-primary">1,284</p>
            </div>
            <div class="lazy-surface rounded-2xl bg-card p-5">
                <p class="text-xs text-muted">Active Sessions</p>
                <p class="mt-1.5 text-2xl font-semibold tabular-nums text-primary">342</p>
            </div>
            <div class="lazy-surface rounded-2xl bg-card p-5">
                <p class="text-xs text-muted">Monthly Revenue</p>
                <p class="mt-1.5 text-2xl font-semibold tabular-nums text-primary">$24,500</p>
            </div>
        </div>

        <section class="lazy-surface rounded-2xl bg-card p-5">
            <h2 class="text-sm font-semibold text-primary">Getting Started</h2>
            <p class="mt-1 text-xs leading-relaxed text-secondary">
                Edit this page at <code class="rounded bg-elevated px-1 py-0.5 font-mono text-[11px] text-primary">resources/views/[path]/index.blade.php</code>
                or wrap any view in <code class="rounded bg-elevated px-1 py-0.5 font-mono text-[11px] text-primary">&lt;x-lazy::layout.container&gt;</code> when you want a centered layout.
            </p>
        </section>
    </x-lazy::layout.container>
@endsection
