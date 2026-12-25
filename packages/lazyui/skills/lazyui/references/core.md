# Core JavaScript Utilities (`window.LazyUI`)

LazyUI exposes a shared runtime on `window.LazyUI` (and `window.LazyBaseComponent`) published via `php artisan lazy:install`. Always reuse these utilities instead of attaching duplicate `document` listeners or rewriting helpers.

---

## 1. Delegated Event Dispatcher (`LazyUI.on`)

Keeps **one** `document` listener per event type:

```js
const unsubscribe = window.LazyUI.on('click', '[data-my-action]', (el, event) => {
    event.preventDefault();
    console.log('Clicked:', el);
});

// Pass selector = null to receive every event of that type
const unsubKey = window.LazyUI.on('keydown', null, (target, event) => {
    if (event.key === 'Escape') {
        // ...
    }
});

// Stop listening
unsubscribe();
unsubKey();
```

- When `selector` is provided, `handler(matched, event)` runs only if `event.target.closest(selector)` matches.
- When `selector` is `null`, `handler(event.target, event)` runs for all events of `eventType`.
- Returns an `unsubscribe()` function.

---

## 2. Livewire Navigation Cleanup (`LazyUI.onNavigate`)

Registers a cleanup callback that executes on **`livewire:navigating`** (right before Livewire swaps the DOM), and returns an `unsubscribe()` function:

```js
const removeCleanup = window.LazyUI.onNavigate(() => {
    // Tear down timers, observers, open overlays, or external instances
});
```

> **Note:** `LazyUI.onNavigate` specifically hooks **`livewire:navigating`** (teardown/cleanup). If you need to re-initialize freshly swapped DOM nodes after navigation completes, listen to `livewire:navigated`. `LazySettings.autoInit()` and `LazyUI.scrollbar.init()` are already wired automatically.

---

## 3. Animation (`LazyUI.animate` & `LazyUI.spring`)

Thin wrapper around `motion` that automatically sets `duration: 0` when the user has `prefers-reduced-motion: reduce`:

```js
window.LazyUI.animate(el, { opacity: [0, 1], y: [8, 0] }, { duration: 0.24, ease: [0.22, 1, 0.36, 1] });
window.LazyUI.animate(el, { scale: [0.95, 1] }, { type: window.LazyUI.spring, stiffness: 420, damping: 32 });
```

Also exported as named ES module imports from `resources/js/lazy/core/index.js`: `animate`, `spring`, `prefersReducedMotion`.

---

## 4. Top-Layer Floating Manager (`LazyUI.floating`)

Promotes floating panels (dropdowns, selects, pickers, context menus, popovers) into the browser's Top Layer via native `popover="manual"` so they escape `overflow-hidden`, `contain`, `transform`, and paint above modal `<dialog>` / `<sheet>`:

| Method / Property | Signature | Description |
| :--- | :--- | :--- |
| `supportsPopover` | `boolean` | Whether the browser supports the native Popover API. |
| `promote` | `(panel, { onClose = null, dismissible = true })` | Shows `panel` in the Top Layer and tracks it on the dismiss stack. |
| `bringToTop` | `(panel)` | Re-promotes an already-open top-layer container (e.g., toasts) above modals opened after it. |
| `markClosing` | `(panel)` | Removes `panel` from stack checks immediately while keeping it in the Top Layer during exit animation. |
| `demote` | `(panel)` | Removes `panel` from stack and hides the popover after exit completes. |
| `hasOpen` | `(container = null, exclude = null): boolean` | Checks if any dismissible floating panel is open (optionally scoped inside `container`). |
| `closeTop` | `(container = null, exclude = null): boolean` | Closes the most recently opened dismissible panel. Returns `true` if one was closed. |
| `closeIn` | `(container)` | Immediately closes all open floating panels inside `container` (e.g. when a Dialog/Sheet closes). |

Automatically closes all tracked panels on `livewire:navigating` via `onNavigate()`.

---

## 5. Scroll Lock (`LazyUI.scrollLock`)

Idempotent `Set`-based scroll lock with scrollbar width compensation for both `<body>` and `<main>`:

```js
window.LazyUI.scrollLock.lock(this);    // Locks scrolling for owner
window.LazyUI.scrollLock.unlock(this);  // Unlocks when no owners remain
window.LazyUI.scrollLock.isLocked();    // boolean
window.LazyUI.scrollLock.reset();       // Clears all locks immediately
```

Automatically calls `scrollLock.reset()` on `livewire:navigating`.

---

## 6. Floating Overlay Scrollbar (`LazyUI.scrollbar`)

Zero-dependency auto-hiding overlay scrollbar for any element with `data-lazy-scroll`:

```js
window.LazyUI.scrollbar.init(root = document);
window.LazyUI.scrollbar.getInstance(el); // LazyScrollbar | null
window.LazyUI.scrollbar.refresh(el);     // Recalculates thumb size/position
```

Auto-initializes on `DOMContentLoaded` and `livewire:navigated`.

---

## 7. Base Component (`LazyUI.BaseComponent` / `window.LazyBaseComponent`)

Foundation class for all DOM-bound LazyUI components using a `WeakMap` instance store (leak-free when DOM nodes are removed):

- Static properties: `DATA_KEY` (`'lazy.component'`), `EVENT_PREFIX` (`''`).
- Static methods: `getInstance(element)`, `getOrCreateInstance(element)`.
- Instance methods:
  - `on(event, handler)` — auto-prefixes with `EVENT_PREFIX` (unless already prefixed or starting with `lazy-`), calls `handler(e.detail, e)`, and returns an `unsubscribe()` function.
  - `off(event, handler?)` — removes matching listener(s).
  - `emit(name, detail = null)` — dispatches a bubbling, cancelable `CustomEvent`.
  - `dispose()` — removes tracked listeners and deletes the instance from the `WeakMap`.
