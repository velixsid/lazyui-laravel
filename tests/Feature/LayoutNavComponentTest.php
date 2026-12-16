<?php

use Illuminate\Support\Facades\Blade;

it('does not render pin wrappers when pinnable is disabled by default', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lazy::layout.nav label="Main">
            <x-lazy::layout.nav.item href="/dashboard">Dashboard</x-lazy::layout.nav.item>
        </x-lazy::layout.nav>
    BLADE);

    expect($html)
        ->not->toContain('data-lazy-nav-pinnable')
        ->not->toContain('data-lazy-nav-pinned')
        ->not->toContain('data-lazy-nav-pin-wrap')
        ->not->toContain('data-lazy-nav-pin=');
});

it('renders pinnable nav metadata, normalized pin ids, opt-outs, and excludes non-pinnable items', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lazy::layout.nav label="Admin Panel" pinnable pin-label="Favorites" :max-pins="4">
            <x-lazy::layout.nav.group label="General">
                <x-lazy::layout.nav.item href="https://example.test/admin/orders?tab=open">Orders</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="/admin/reports" pin-id="monthly-reports">Reports</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="/admin" :pinnable="false">Dashboard</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="#">Placeholder</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item href="/admin/locked" disabled>Locked</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item as="button">No Pin Id Button</x-lazy::layout.nav.item>
                <x-lazy::layout.nav.item as="button" pin-id="quick-action">Quick Action</x-lazy::layout.nav.item>
            </x-lazy::layout.nav.group>
        </x-lazy::layout.nav>
    BLADE);

    expect($html)
        ->toContain('data-lazy-nav-pinnable')
        ->toContain('data-pin-label="Favorites"')
        ->toContain('data-pin-storage-key="lazy_nav_pins:admin-panel"')
        ->toContain('data-max-pins="4"')
        ->toContain('data-lazy-nav-pinned hidden')
        ->toContain('data-lazy-nav-pin="/admin/orders?tab=open"')
        ->toContain('data-lazy-nav-pin="monthly-reports"')
        ->toContain('data-lazy-nav-pin="quick-action"')
        ->not->toContain('data-lazy-nav-pin="/admin"')
        ->not->toContain('data-lazy-nav-pin="#"')
        ->not->toContain('data-lazy-nav-pin="/admin/locked"');
});

it('ignores pinnable on horizontal navigation', function () {
    $html = Blade::render(<<<'BLADE'
        <x-lazy::layout.nav label="Topbar" orientation="horizontal" pinnable>
            <x-lazy::layout.nav.item href="/docs">Docs</x-lazy::layout.nav.item>
        </x-lazy::layout.nav>
    BLADE);

    expect($html)
        ->not->toContain('data-lazy-nav-pinnable')
        ->not->toContain('data-lazy-nav-pinned')
        ->not->toContain('data-lazy-nav-pin=');
});

it('serves the layout nav documentation page with pinnable preview', function () {
    $this->get('/docs/layout/nav')
        ->assertOk()
        ->assertSee('Pinnable Navigation Items')
        ->assertSee('data-lazy-nav-pinnable', false);
});
