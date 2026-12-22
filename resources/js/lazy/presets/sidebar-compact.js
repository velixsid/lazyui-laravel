// Layout JS for sidebar-compact preset (Centralized LazyUI.on + wire:navigate safe)
import { animate, LazyUI, prefersReducedMotion } from '../core/index.js';

const COMPACT_MODE_KEY = 'lazy_compact_sidebar_mode';
const getSidebar = () => document.getElementById('lazy-compact-sidebar');
const getSidebarScroller = () => getSidebar()?.querySelector('.overflow-y-auto') || null;
const getBackdrop = () => document.getElementById('lazy-compact-backdrop');
const getOpenBtn = () => document.getElementById('lazy-compact-open');

let savedScrollTop = 0;
let widthAnim = null;
let animToken = 0;
let isWireNavigating = false;
let pageAnimControl = null;
let activeFlyoutGroup = null;
let flyoutEl = null;
let flyoutAnimControl = null;

function getSidebarMode() {
    try {
        return localStorage.getItem(COMPACT_MODE_KEY) === 'minimal' ? 'minimal' : 'normal';
    } catch {
        return 'normal';
    }
}

function setSidebarMode(mode, shouldAnimate = true) {
    closeNavFlyout();
    const next = mode === 'minimal' ? 'minimal' : 'normal';
    const sidebar = getSidebar();
    const isDesktop = window.matchMedia('(min-width: 1024px)').matches;
    const canAnimate = Boolean(sidebar && shouldAnimate && isDesktop);
    const fromWidth = canAnimate ? sidebar.getBoundingClientRect().width : null;

    if (canAnimate) {
        widthAnim?.stop?.();
        sidebar.style.width = `${fromWidth}px`;
        sidebar.style.overflowX = 'hidden';
    }

    document.documentElement.setAttribute('compact-sidebar-mode', next);
    try {
        localStorage.setItem(COMPACT_MODE_KEY, next);
    } catch {
        // Storage unavailable
    }

    document.querySelectorAll('[data-lazy-compact-toggle]').forEach((btn) => {
        btn.setAttribute('aria-pressed', String(next === 'minimal'));
    });

    if (canAnimate) {
        const token = ++animToken;
        const targetWidth = next === 'minimal' ? '60px' : '272px';
        widthAnim = LazyUI.animate(
            sidebar,
            { width: [`${fromWidth}px`, targetWidth] },
            { type: 'spring', stiffness: 420, damping: 40, mass: 1 },
        );
        widthAnim.then(() => {
            if (token !== animToken) return;
            widthAnim?.cancel?.();
            sidebar.style.width = '';
            sidebar.style.overflowX = '';
            widthAnim = null;
        });
    }
}

function toggleSidebarMode() {
    if (!getSidebar()) return;
    setSidebarMode(getSidebarMode() === 'minimal' ? 'normal' : 'minimal', true);
}

function openSidebar() {
    const sidebar = getSidebar();
    if (!sidebar) return;
    sidebar.setAttribute('data-open', '');
    getBackdrop()?.removeAttribute('hidden');
    getOpenBtn()?.setAttribute('aria-expanded', 'true');
}

function closeSidebar() {
    const sidebar = getSidebar();
    if (!sidebar) return;
    sidebar.removeAttribute('data-open');
    getBackdrop()?.setAttribute('hidden', '');
    getOpenBtn()?.setAttribute('aria-expanded', 'false');
}

function closeNavFlyout() {
    flyoutAnimControl?.stop?.();
    flyoutAnimControl = null;
    if (flyoutEl) {
        flyoutEl.remove();
        flyoutEl = null;
    }
    if (activeFlyoutGroup) {
        activeFlyoutGroup.querySelector(':scope > summary')?.removeAttribute('data-flyout-open');
        activeFlyoutGroup = null;
    }
}

function openNavFlyout(group, summary) {
    if (activeFlyoutGroup === group && flyoutEl) {
        closeNavFlyout();
        return;
    }

    closeNavFlyout();

    const subitems = group.querySelector('[data-lazy-nav-subitems]');
    if (!subitems) return;

    const links = Array.from(subitems.querySelectorAll('a[data-lazy-nav-item]'));
    if (links.length === 0) return;

    const labelText = group.querySelector(':scope > summary [data-lazy-nav-label]')?.textContent?.trim() || '';

    const panel = document.createElement('div');
    panel.id = 'lazy-compact-flyout';
    panel.className = 'lazy-dropdown-panel fixed z-50 w-52 rounded-xl bg-card p-1.5';
    panel.setAttribute('role', 'menu');

    if (labelText) {
        const header = document.createElement('div');
        header.className = 'px-2.5 py-1.5 text-xs font-medium text-muted';
        header.textContent = labelText;
        panel.appendChild(header);
    }

    const list = document.createElement('div');
    list.className = 'relative space-y-0.5';
    list.setAttribute('data-lazy-nav', '');
    links.forEach((link) => {
        const clone = link.cloneNode(true);
        clone.addEventListener('click', () => closeNavFlyout());
        list.appendChild(clone);
    });
    panel.appendChild(list);

    document.body.appendChild(panel);
    flyoutEl = panel;
    activeFlyoutGroup = group;
    summary.setAttribute('data-flyout-open', 'true');

    const rect = summary.getBoundingClientRect();
    const pad = 8;
    const panelHeight = panel.offsetHeight || 160;
    const left = Math.min(rect.right + 8, window.innerWidth - (panel.offsetWidth || 208) - pad);
    const top = Math.max(pad, Math.min(rect.top, window.innerHeight - panelHeight - pad));

    panel.style.left = `${left}px`;
    panel.style.top = `${top}px`;

    if (!prefersReducedMotion()) {
        panel.style.transformOrigin = 'left top';
        flyoutAnimControl = animate(
            panel,
            { opacity: [0, 1], x: [-6, 0], scale: [0.96, 1] },
            { type: 'spring', stiffness: 450, damping: 24, mass: 0.55 },
        );
    }
}

function restoreSidebarScroll() {
    const scroller = getSidebarScroller();
    if (!scroller) return;
    scroller.scrollTop = savedScrollTop;
}

if (getSidebar()) {
    setSidebarMode(getSidebarMode(), false);
}

LazyUI.on('click', '#lazy-compact-open', openSidebar);
LazyUI.on('click', '#lazy-compact-backdrop', closeSidebar);
LazyUI.on('click', '[data-lazy-compact-toggle]', toggleSidebarMode);

LazyUI.on('click', '#lazy-compact-sidebar details[data-lazy-nav-group] > summary', (summary, event) => {
    if (getSidebarMode() === 'minimal' && window.matchMedia('(min-width: 1024px)').matches) {
        event.preventDefault();
        const group = summary.closest('details[data-lazy-nav-group]');
        if (group) {
            openNavFlyout(group, summary);
        }
    }
});

LazyUI.on('click', '#lazy-compact-sidebar a[data-lazy-nav-item]', () => {
    if (!window.matchMedia('(min-width: 1024px)').matches) {
        closeSidebar();
    }
});

LazyUI.on('click', '[data-lazy-sheet-open]', () => {
    closeNavFlyout();
    if (getSidebar()?.hasAttribute('data-open')) {
        closeSidebar();
    }
});

LazyUI.on('click', null, (target) => {
    if (flyoutEl && target instanceof Element && !target.closest('#lazy-compact-flyout') && !target.closest('#lazy-compact-sidebar details[data-lazy-nav-group] > summary')) {
        closeNavFlyout();
    }
});

LazyUI.on('keydown', null, (_, event) => {
    if (!getSidebar()) return;

    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'b' && window.matchMedia('(min-width: 1024px)').matches) {
        const tag = event.target?.tagName;
        if (tag !== 'INPUT' && tag !== 'TEXTAREA' && !event.target?.isContentEditable) {
            event.preventDefault();
            toggleSidebarMode();
            return;
        }
    }

    if (event.key !== 'Escape') return;

    if (flyoutEl) {
        closeNavFlyout();
        return;
    }

    if (getSidebar()?.hasAttribute('data-open')) {
        closeSidebar();
    }
});

window.addEventListener('resize', closeNavFlyout);
document.addEventListener('scroll', closeNavFlyout, true);

window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => {
    if (event.matches) {
        closeSidebar();
    }
});

LazyUI.onNavigate(() => {
    ++animToken;
    widthAnim?.stop?.();
    widthAnim = null;
    const sidebar = getSidebar();
    if (sidebar) {
        sidebar.style.width = '';
        sidebar.style.overflowX = '';
    }
    const scroller = getSidebarScroller();
    savedScrollTop = scroller ? scroller.scrollTop : 0;
    closeNavFlyout();
    closeSidebar();
});

document.addEventListener('livewire:navigate', () => {
    if (!getSidebar()) return;
    isWireNavigating = true;
    const scroller = getSidebarScroller();
    savedScrollTop = scroller ? scroller.scrollTop : 0;
});

document.addEventListener('livewire:navigated', () => {
    if (!getSidebar()) {
        isWireNavigating = false;
        return;
    }

    setSidebarMode(getSidebarMode(), false);
    restoreSidebarScroll();

    if (isWireNavigating && !prefersReducedMotion()) {
        isWireNavigating = false;
        const main = document.querySelector('.lazy-compact-main');
        const targets = main ? Array.from(main.children) : [];
        if (targets.length > 0) {
            pageAnimControl?.stop?.();
            targets.forEach((el) => {
                el.style.opacity = '0';
            });
            pageAnimControl = animate(
                targets,
                { opacity: [0, 1], y: [8, 0] },
                { duration: 0.22, ease: [0.22, 1, 0.36, 1] },
            );
            pageAnimControl.then(() => {
                targets.forEach((el) => {
                    el.style.opacity = '';
                    el.style.transform = '';
                });
            });
        }
    } else {
        isWireNavigating = false;
    }

    requestAnimationFrame(restoreSidebarScroll);
});
