# Changelog

All notable changes to `velixs/lazyui` will be documented in this file.

## v1.2.4 - 2026-12-25

### Fixed
- **DataTable Filter Reset for Custom Inputs (`datatable.js`):** Added `resetCustomFilterWidgets()` inside `[data-dt-filter-reset]` to clear all custom LazyUI inputs (`select`, `autocomplete`, `date-picker`, `time-picker`, `color-picker`, `number-input`, `otp-input`) both visually and in hidden fields, with a `form.dataset.dtResetting` guard so resetting multiple filters triggers only one AJAX reload.

### Documentation
- **Core JS Skill Reference (`skills/lazyui/SKILL.md`, `references/core.md`):** Added explicit guidance for `window.LazyUI.on` and `window.LazyUI.onNavigate` (`livewire:navigating`), and documented all core runtime utilities (`animate`, `spring`, `floating`, `scrollLock`, `scrollbar`, `BaseComponent`).

## v1.2.3 - 2026-12-24

### Added
- **Sticky / Fixed DataTable Columns (`<x-lazy::datatable.column fixed="left|right">`):** Added zero-plugin sticky column pinning (`>= 640px`, aliases `start`/`end`) using pure CSS `position: sticky` with automatic cumulative `left`/`right` offset calculation (`syncFixedColumns()`), solid theme-aware backgrounds across `thead`, `dt-col-search-row`, `tbody`, `striped`, `hover`, `selected`, and `expanded` states, plus hairline dividers and a subtle `12px` gradient scroll-edge fade.
- **Playground Controls (`/docs/external/datatable`):** Added an **Animate** preset selector (`Fade`, `Slide`, `Slide X`, `None`) with live replay and hidden-by-default `Email` & `Joined` columns for testing column toggle + horizontal scroll.

### Changed
- **Synced Row Borders on Animated Tables (`datatable.css`):** Switched `.lazy-datatable table.dataTable` to `border-collapse: separate; border-spacing: 0;` and moved `border-bottom` onto `tbody td` so row divider lines glide smoothly together with cell content during `slide` and `slide-x` animations.

### Fixed
- **Hidden Column Toggle Horizontal Scroll (`datatable.css`, `datatable.js`):** Replaced `width: 100% !important` with `width: auto !important; min-width: 100% !important;`, cleared stale inline `<col>`/`<th>` widths (respecting explicit `width`), and called `instance.columns.adjust()` on `[data-dt-col-toggle]` so newly revealed `:visible="false"` columns trigger smooth horizontal scrolling without squishing or rerendering.
- **`Col Control` Overlap on Sticky Columns (`datatable.css`, `datatable.js`):** Clipped per-column search cells (`position: relative; z-index: 1; overflow: hidden;`) so inputs such as `dd/mm/yyyy` never bleed over pinned columns, raised sticky header/search cells (`z-index: 6` with `overflow: visible`), and synced sticky offsets inside `setColumnControlPosition()`.

## v1.2.2 - 2026-12-24

### Changed
- **DataTable Animation Presets (`<x-lazy::datatable animate="...">`):** Upgraded `:animate` to accept transition presets — `'fade'` *(new default, pairs cleanly with collapsed borders)*, `'slide'` (vertical `translateY` + fade), `'slide-x'` (horizontal `translateX` + fade), and `'none'` / `false` (disable all motion). Backward compatible with `:animate="true|false"` and `:config="['animate' => '...']"`.
- **Docs & Skill References:** Updated `resources/docs/specs/datatable.php` and `skills/lazyui/references/components/external/datatable.md` with the new animation preset options.

## v1.2.1 - 2026-12-24

### Added
- **DataTable Pre-JS Skeleton Loader (`<x-lazy::datatable>`):** Added pure CSS monochrome shimmer skeleton (`.lazy-dt-skeleton`) supporting all densities (`compact`, `default`, `relaxed`) to prevent unstyled table FOUC on slow connections. For SSR/AJAX tables, the skeleton stays visible until the first `xhr.dt` + `draw.dt` (with `error.dt` fallback), and resets cleanly during `livewire:navigating`.
- **Toggleable DataTable Row & Height Animations (`:animate="true|false"`):** Added smooth GPU-accelerated row stagger reveal (`380ms`, `translateY(10px → 0)`, `45ms` stagger capped at 10 rows), synchronized `300ms` skeleton-to-table cross-fade, pagination `active:scale(0.95)` micro-feedback, and `340ms` height tweening when row counts change (e.g., pagination/search). Can be disabled per table via `:animate="false"` or `:config="['animate' => false]"`, and respects `prefers-reduced-motion: reduce`.

### Fixed
- **DataTable Height Jump on Equal-Size Redraws (`datatable.js`):** Standardized height measurement using `getBoundingClientRect().height` instead of mixing `offsetHeight` with `scrollHeight`, guarded against capturing mid-tween heights, and raised the minimum diff threshold to `4px` to eliminate false height shifts when horizontal scrollbars are present.

## v1.2.0 - 2026-12-23

### Added
- **Sidebar Compact Preset (`php artisan lazy:preset sidebar-compact`):** Added full-height collapsible single-sidebar preset (`272px` collapsing to `60px` icon rail with hover flyouts), aligned `h-12` topbar with `⌘K` search trigger, standard adaptive surface tokens, upward account popover, and pinnable navigation examples.
- **Global Border Radius Mode (`theme-radius`):** Added global corner radius customization (`sharp`, `compact`, `default`, `soft`) overriding Tailwind v4 `--radius-sm` through `--radius-3xl` in `theme.css`, with `window.LazySettings.setRadius()` / `stepRadius()` persisted in `localStorage` and **`compact`** set as the new default.
- **Global Shell Padding Token (`--shell-px` / `.lazy-shell-px`):** Unified responsive horizontal padding (`0.75rem / 1rem / 1.25rem`) across all layout presets and `<x-lazy::layout.container padded>` so headers and page content align consistently.
- **Dark / Light Mode View Transition:** Added synchronized `260ms` GPU opacity cross-fade (`document.startViewTransition` with `html[data-theme-transition="true"]`) when toggling theme modes, respecting `prefers-reduced-motion`.

### Changed
- **Preferences Sheet Redesign (`settings-sheet.blade.php`):** Replaced the previous radius buttons with a stepped monochrome **dot-bar slider** (`−` / `+` buttons, discrete step markers, animated fill bar, and vertical pill thumb) paired with clean segmented pill tabs for **Surface**, **Palette**, and **Font**, synced across all presets and docs.
- **Pinnable Navigation Animations:** Replaced Web Animations API height tweening with CSS `grid-template-rows` transitions for smooth expand/collapse, added a staggered per-item reveal with initial boot delay, and guarded against `livewire:navigated` double-initialization flicker using a `WeakSet`.

## v1.1.1 - 2026-12-17

### Added
- **Avatar Upload Component (`<x-lazy::avatar-upload>`):** Added zero-dependency avatar and workspace icon upload component (`php artisan lazy:component avatar-upload`) with instant client-side preview, drag & drop, initials fallback, `default` and `compact` variants, `circle`/`square` shapes, adaptive input surface styling (`shadow`, `border`, `flat`), secondary upload button, Motion spring transitions, and `window.LazyAvatarUpload` JS API.
- **Multi-Mode Upload Support:** Supports Standard Laravel Forms (with automatic `remove_{name}` hidden flag), Livewire `wire:model` (`lw.upload` / `lw.removeUpload`), and direct S3/R2 Presigned PUT uploads (`presignUrl`) with circular SVG progress ring, indeterminate spinner, and button `Uploading...` (`uploadingLabel`) loading state.
- **Docs & Skill References:** Added `/docs/input/avatar-upload` specification, interactive live presigned upload demo (`/docs/demo/presign`), and AI skill reference (`references/components/input/avatar-upload.md`).

## v1.1.0 - 2026-12-17

### Added
- **Email Templates (`php artisan lazy:template emails`):** Added 19 plug-and-play monochrome Blade email templates + shared email-client-safe layout (`auth/`, `team/`, `billing/`, `broadcast/`) with interactive docs previewer.
- **Pinnable Navigation Items (`<x-lazy::layout.nav pinnable>`):** Opt-in sidebar item pinning with `pin-id`, `pin-label`, `max-pins`, `localStorage` persistence, and `window.LazyNav` JS API.
- **Remote Loading States & Search Polish (`select` & `autocomplete`):** Added `loadingText`, `emptyText`, and clear-search support for async remote option loading, plus a redesigned inset search bar on `select`.
- **Top-Layer Floating Manager (`core/floating.js`):** Added native `popover="manual"` Top Layer positioning across floating components (`select`, `autocomplete`, `date-picker`, `time-picker`, `color-picker`, `dropdown`, `popover`, `context-menu`, `dialog`, `sheet`, `toast`, `tiptap`, `tiptap-document`, `datatable`).
- **Landing & Docs Updates:** Redesigned welcome showcase with interactive component workbench, SEO meta tags, Open Graph image, and updated skill references (`emails.md`, `nav.md`, `select.md`, `autocomplete.md`).

### Fixed
- **Pinnable Nav Polish (`layout.css`, `group.blade.php`):** Synchronized hover transitions for badge fade-out and pin button reveal without layout shift, fixed Tailwind v4 `translate` vertical centering on `.lazy-nav-pin-btn`, and added `data-lazy-nav-icon` to collapsible group summaries so pinned sub-items inherit their parent group icon.
- **DataTables (`datatable.js`):** Fixed `tn/18: Incorrect column count` error on browser Back navigation after `wire:navigate` by resetting stale DataTable markup during cleanup and re-initialization.
- **Floating Overlay Clipping:** Prevented dropdowns, selects, and pickers from being clipped inside `<x-lazy::dialog>`, `<x-lazy::sheet>`, and `overflow-hidden` containers.

## v1.0.0 - 2026-12-14

Initial public release of **LazyUI** (`velixs/lazyui`) for Laravel, Tailwind CSS v4, and Vanilla JS.

### Components (43 Components)
- **Display:** `accordion`, `avatar`, `badge`, `breadcrumb`, `button`, `callout`, `card`, `pagination`, `stat`, `steps`, `table`, `tabs`, `timeline`.
- **Input & Form:** `autocomplete`, `checkbox`, `color-picker`, `date-picker`, `form`, `input`, `number-input`, `otp-input`, `radio`, `repeater`, `select`, `slider`, `switch`, `textarea`, `time-picker`.
- **Layout:** `layout.container`, `layout.nav` (with collapsible groups and sliding active/hover indicator).
- **Overlay:** `alert`, `command`, `context-menu`, `dialog`, `dropdown`, `popover`, `sheet`, `toast` (with `each`, `first`, and `summary` validation modes).
- **External Integrations:** `chart` (ApexCharts), `datatable` (DataTables.net + Yajra SSR), `filepond`, `tiptap`, `tiptap-document` (A4/Letter DOCX/PDF editor with AI writing tools).

### Layout Presets (`php artisan lazy:preset`)
- `sidebar-inset` — Collapsible sidebar with minimal icon rail and hover flyout.
- `topbar` — Horizontal navbar with nested dropdowns, Priority+ overflow, and auto-built mobile drawer.
- `dual-sidebar` — Full-height icon rail module switcher with collapsible secondary sidebar.
- `studio-rail` — Full-width topbar header with icon rail and floating searchable, collapsible panel card.

### Feature Templates (`php artisan lazy:template`)
- `crud` — Multi-page DataTable SSR CRUD (`index`, `create`, `show`, `edit`, `_form`) with model/table introspection.
- `crud-single` — Single-page DataTable SSR CRUD with slide-over Sheets and JSON endpoints.
- `auth-split` — Split-screen authentication views (`login`, `register`, `forgot-password`, `reset-password`, `verify-email`, `confirm-password`, `two-factor-challenge`) with an animated Bayer-dithered pixel canvas.
- `auth-full` — Centered full-screen authentication views with ambient monochrome glows.
- `errors` — Complete monochrome HTTP error pages (`401`, `402`, `403`, `404`, `419`, `429`, `500`, `503`) published directly to `resources/views/errors/`.

### CLI & AI Agent Tooling
- `lazy:install`, `lazy:component`, `lazy:preset`, `lazy:template`, and `lazy:skill` (publishes `SKILL.md` and component/preset/template references for AI coding agents).
