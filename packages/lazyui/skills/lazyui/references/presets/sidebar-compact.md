---
title: Sidebar Compact Preset
description: Full-height slim sidebar paired with an aligned thin topbar and edge-to-edge full-content canvas.
preset: sidebar-compact
---

# Preset: `sidebar-compact`

Data-dense, edge-to-edge application shell inspired by modern CRMs: a full-height sidebar (`w-68` ↔ `60px` icon rail with flyouts) with an aligned `h-12` brand row, inline `⌘K` search, and bottom profile switcher, paired with a matching `h-12` topbar and zero-padding full-content `<main>`.

## Installation

```bash
php artisan lazy:preset admin --preset=sidebar-compact
```

## Published Files

- `resources/views/{path}/index.blade.php` (full-content starter page with hairline toolbar & KPI strip)
- `resources/views/{path}/layouts/app.blade.php`
- `resources/views/{path}/layouts/header.blade.php`
- `resources/views/{path}/layouts/sidebar.blade.php`
- `resources/views/{path}/layouts/settings-sheet.blade.php`
- `resources/js/lazy/presets/sidebar-compact.js`
- `routes/{path}.php` (optional, linked from `routes/web.php`)

## Layout Contract

- **Blade Sections:** `@section('title', '...')`, optional `@section('header-title', '...')`, optional `@section('header-icon')`, and `@section('content')`.
- **Full Content by Default:** `<main>` has zero outer padding (`p-0`) so tables, toolbars, stat strips, and split panes span edge-to-edge between hairline borders. Wrap individual pages in `<x-lazy::layout.container size="wide|xl|lg|md|sm">` when centered padding is preferred.
- **Aligned Hairlines:** Sidebar brand row and right topbar are both `h-12` with matching `border-subtle/70` dividers.

## Interactive Features (`presets/sidebar-compact.js`)

- **Desktop Minimal Rail (`html[compact-sidebar-mode="minimal"]`):** Press `Ctrl+B` / `Cmd+B` or click `[data-lazy-compact-toggle]` to animate smoothly between `272px` and `60px` icon rail, persisted in `localStorage` (`lazy_compact_sidebar_mode`).
- **Minimal Flyout Submenus:** Clicking a collapsible `<x-lazy::layout.nav.group>` in minimal mode opens a floating flyout (`#lazy-compact-flyout`) beside the icon without expanding the sidebar.
- **Command Search (`⌘K`):** Opens `#lazy-compact-command` from either the sidebar search button or the centered topbar search trigger.
- **`wire:navigate` Safe:** Sidebar is wrapped in `@persist('lazy-compact-sidebar')` and preserves scroll position across Livewire page transitions.
