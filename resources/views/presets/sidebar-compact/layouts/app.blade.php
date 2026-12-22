<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="color-scheme" content="light dark">

    <title>@yield('title', 'Sidebar Compact' . ' — ' . config('app.name', 'Laravel'))</title>

    <script src="{{ asset('lazy/theme.js') }}?v={{ @filemtime(public_path('lazy/theme.js')) }}" data-navigate-once></script>
    <script data-navigate-once>if(localStorage.getItem('lazy_compact_sidebar_mode')==='minimal')document.documentElement.setAttribute('compact-sidebar-mode','minimal');</script>

    @vite(['resources/css/lazy/app.css', 'resources/js/lazy/app.js'])
    @stack('styles')
</head>
<body class="bg-canvas font-sans text-primary antialiased selection:bg-accent selection:text-accent-foreground">
    <div class="flex h-dvh overflow-hidden bg-canvas">
        {{-- Mobile Backdrop --}}
        <div
            id="lazy-compact-backdrop"
            hidden
            aria-hidden="true"
            class="fixed inset-0 z-40 bg-black/50 transition-opacity duration-200 lg:hidden"
        ></div>

        {{-- Full-Height Compact Left Sidebar --}}
        @persist('lazy-compact-sidebar')
            <aside
                id="lazy-compact-sidebar"
                class="fixed inset-y-0 left-0 z-50 flex w-68 max-w-[82vw] shrink-0 -translate-x-full flex-col bg-sidebar transition-transform duration-200 ease-out data-open:translate-x-0 lg:relative lg:z-30 lg:max-w-none lg:translate-x-0 lg:transition-none"
            >
                @include('presets.sidebar-compact.layouts.sidebar')
            </aside>
        @endpersist

        {{-- Full-Content Right Column (Aligned Topbar + Edge-to-Edge Main) --}}
        <div class="flex min-h-0 min-w-0 flex-1 flex-col bg-canvas">
            @include('presets.sidebar-compact.layouts.header')

            <main data-lazy-scroll class="lazy-compact-main min-h-0 min-w-0 flex-1 overflow-y-auto bg-canvas">
                @yield('content')
                {{ $slot ?? '' }}
            </main>
        </div>
    </div>

    {{-- Command Palette --}}
    <x-lazy::command id="lazy-compact-command" placeholder="Search pages, records, or actions...">
        <x-lazy::command.group heading="Navigation">
            <x-lazy::command.item href="{{ route('presets.sidebar-compact') }}" onclick="LazyCommand.close('lazy-compact-command')">Dashboard</x-lazy::command.item>
            <x-lazy::command.item href="#orders" onclick="event.preventDefault(); LazyCommand.close('lazy-compact-command')">Orders</x-lazy::command.item>
            <x-lazy::command.item href="#customers" onclick="event.preventDefault(); LazyCommand.close('lazy-compact-command')">Customers</x-lazy::command.item>
            <x-lazy::command.item href="#reports" onclick="event.preventDefault(); LazyCommand.close('lazy-compact-command')">Reports</x-lazy::command.item>
        </x-lazy::command.group>
        <x-lazy::command.group heading="Preferences">
            <x-lazy::command.item onclick="LazyCommand.close('lazy-compact-command'); window.LazySettings?.setTheme('toggle')">Toggle light / dark mode</x-lazy::command.item>
            <x-lazy::command.item onclick="LazyCommand.close('lazy-compact-command'); LazySheet.open('lazy-settings-sheet')">Open appearance settings</x-lazy::command.item>
        </x-lazy::command.group>
    </x-lazy::command>

    @include('presets.sidebar-compact.layouts.settings-sheet')
    <x-lazy::toast />

    @livewireScripts
    @stack('scripts')
</body>
</html>
