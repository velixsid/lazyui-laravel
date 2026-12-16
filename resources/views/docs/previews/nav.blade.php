@php
$navCode = <<<'BLADE'
<x-lazy::layout.nav>
    <x-lazy::layout.nav.group label="Main">
        <x-lazy::layout.nav.item href="#" active>
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></svg>
            </x-slot:icon>
            Dashboard
        </x-lazy::layout.nav.item>
        <x-lazy::layout.nav.item href="#" badge="12">
            Orders
        </x-lazy::layout.nav.item>
    </x-lazy::layout.nav.group>

    <x-lazy::layout.nav.group label="Channels" collapsible open>
        <x-lazy::layout.nav.item href="#">Online store</x-lazy::layout.nav.item>
        <x-lazy::layout.nav.item href="#">Point of sale</x-lazy::layout.nav.item>
    </x-lazy::layout.nav.group>
</x-lazy::layout.nav>
BLADE;

$pinnableNavCode = <<<'BLADE'
<x-lazy::layout.nav id="admin-nav" label="Admin" pinnable pin-label="Pinned" :max-pins="3">
    <x-lazy::layout.nav.group label="Workspace">
        {{-- Opt-out item that should stay fixed --}}
        <x-lazy::layout.nav.item href="/admin" active :pinnable="false">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></svg>
            </x-slot:icon>
            Dashboard
        </x-lazy::layout.nav.item>

        <x-lazy::layout.nav.item href="/admin/orders" badge="12">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" /><path d="M3 6h18" /><path d="M16 10a4 4 0 0 1-8 0" /></svg>
            </x-slot:icon>
            Orders
        </x-lazy::layout.nav.item>

        <x-lazy::layout.nav.item href="/admin/customers" pin-id="customers">
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4" /><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0-3-3.85" /></svg>
            </x-slot:icon>
            Customers
        </x-lazy::layout.nav.item>

        <x-lazy::layout.nav.group label="Reports" collapsible open>
            <x-slot:icon>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18" /><path d="m19 9-5 5-4-4-3 3" /></svg>
            </x-slot:icon>
            <x-lazy::layout.nav.item href="/admin/reports/revenue">Revenue</x-lazy::layout.nav.item>
            <x-lazy::layout.nav.item href="/admin/reports/retention">Retention</x-lazy::layout.nav.item>
        </x-lazy::layout.nav.group>
    </x-lazy::layout.nav.group>
</x-lazy::layout.nav>
BLADE;
@endphp

<div class="space-y-8">
    <x-docs.preview
        title="Sidebar Navigation & Collapsible Groups"
        description="Vertical navigation with labeled groups, active highlight, badges, and zero-JS collapsible submenus powered by native <details>."
        :code="$navCode"
    >
        <div class="w-full max-w-xs rounded-xl border border-subtle bg-sidebar p-3">
            <x-lazy::layout.nav>
                <x-lazy::layout.nav.group label="Main">
                    <x-lazy::layout.nav.item href="#" active>
                        <x-slot:icon>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></svg>
                        </x-slot:icon>
                        Dashboard
                    </x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#" badge="12">
                        Orders
                    </x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>

                <x-lazy::layout.nav.group label="Channels" collapsible open>
                    <x-lazy::layout.nav.item href="#">Online store</x-lazy::layout.nav.item>
                    <x-lazy::layout.nav.item href="#">Point of sale</x-lazy::layout.nav.item>
                </x-lazy::layout.nav.group>
            </x-lazy::layout.nav>
        </div>
    </x-docs.preview>

    <x-docs.preview
        title="Pinnable Navigation Items"
        description="Opt-in sidebar pinning with automatic localStorage persistence, permission-safe DOM mirroring, badge-safe hover actions, and max pin limits. Hover any item below to pin or unpin."
        :code="$pinnableNavCode"
    >
        <div class="w-full max-w-xs space-y-2.5">
            <div class="rounded-xl border border-subtle bg-sidebar p-3">
                <x-lazy::layout.nav id="docs-pinnable-nav" label="Docs Demo Nav" pinnable pin-label="Pinned" :max-pins="3">
                    <x-lazy::layout.nav.group label="Workspace">
                        <x-lazy::layout.nav.item href="#dashboard" onclick="event.preventDefault()" active :pinnable="false">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" /></svg>
                            </x-slot:icon>
                            Dashboard
                        </x-lazy::layout.nav.item>

                        <x-lazy::layout.nav.item href="#orders" onclick="event.preventDefault()" pin-id="demo-orders" badge="12">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z" /><path d="M3 6h18" /><path d="M16 10a4 4 0 0 1-8 0" /></svg>
                            </x-slot:icon>
                            Orders
                        </x-lazy::layout.nav.item>

                        <x-lazy::layout.nav.item href="#customers" onclick="event.preventDefault()" pin-id="demo-customers">
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="7" r="4" /><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0-3-3.85" /></svg>
                            </x-slot:icon>
                            Customers
                        </x-lazy::layout.nav.item>

                        <x-lazy::layout.nav.group label="Reports" collapsible open>
                            <x-slot:icon>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18" /><path d="m19 9-5 5-4-4-3 3" /></svg>
                            </x-slot:icon>
                            <x-lazy::layout.nav.item href="#revenue" onclick="event.preventDefault()" pin-id="demo-revenue">Revenue</x-lazy::layout.nav.item>
                            <x-lazy::layout.nav.item href="#retention" onclick="event.preventDefault()" pin-id="demo-retention">Retention</x-lazy::layout.nav.item>
                        </x-lazy::layout.nav.group>
                    </x-lazy::layout.nav.group>
                </x-lazy::layout.nav>
            </div>

            <div class="flex items-center justify-between px-1 text-xs text-muted">
                <span>Max 3 pins · saved to localStorage</span>
                <button
                    type="button"
                    onclick="window.LazyNav?.clearPins('docs-pinnable-nav')"
                    class="cursor-pointer font-medium text-secondary transition-colors hover:text-primary"
                >
                    Clear pins
                </button>
            </div>
        </div>
    </x-docs.preview>
</div>
