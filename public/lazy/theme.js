/*
 * Appearance
 * @author: Ilsya
 * @license: Licensed MIT
 * Copyright 2024 VELIXS
 */

const LazySettings = {
    defaultMode: window.defaultMode || 'auto',
    defaultStyle: window.defaultStyle || 'shadow',
    defaultPalette: window.defaultPalette || 'default',
    defaultAccent: window.defaultAccent || 'emerald',
    defaultFont: window.defaultFont || 'inter',
    defaultRadius: window.defaultRadius || 'compact',
    htmlElement: document.documentElement,
    localStorageKey: window.localStorageKey || 'lazy_settings',
    eventKey: window.eventKey || 'lazy-settings',
    autoInit() {
        this.setTheme(this._get('themeMode') || this.defaultMode, false, false);
        this.setStyle(this._get('themeStyle') || this.defaultStyle, false, false);
        this.setPalette(this._get('themePalette') || this.defaultPalette, false, false);
        this.setAccent(this._get('themeAccent') || this.defaultAccent, false, false);
        this.setFont(this._get('themeFont') || this.defaultFont, false, false);
        this.setRadius(this._get('themeRadius') || this.defaultRadius, false, false);
        this.sentEvent(true);
    },
    /*
        mode: 'light', 'dark', 'auto', 'toggle'
    */
    resetAppearance() {
        this.setTheme(this.defaultMode, true, false);
        this.setStyle(this.defaultStyle, true, false);
        this.setPalette(this.defaultPalette, true, false);
        this.setFont(this.defaultFont, true, false);
        this.setRadius(this.defaultRadius, true, false);
        this.setAccent(this.defaultAccent, true, false);
        this.sentEvent(true);
    },
    setTheme(mode = 'toggle', saveInStore = true, dispatchEvent = true) {
        const currentMode = this._get('themeMode') || this.defaultMode;
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        let setToHTML = currentMode;

        if (mode === 'auto') {
            setToHTML = prefersDark ? 'dark' : 'light';
        } else if (mode === 'toggle') {
            setToHTML = currentMode === 'auto'
                ? (prefersDark ? 'light' : 'dark')
                : (currentMode === 'dark' ? 'light' : 'dark');
        } else {
            setToHTML = mode;
        }

        if (this.htmlElement.getAttribute('theme-mode') !== setToHTML) {
            const canTransition =
                dispatchEvent &&
                typeof document.startViewTransition === 'function' &&
                !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            const applyTheme = () => {
                this.htmlElement.setAttribute('theme-mode', setToHTML);
            };

            if (canTransition) {
                this.htmlElement.setAttribute('data-theme-transition', 'true');
                const transition = document.startViewTransition(applyTheme);
                transition.finished.finally(() => {
                    this.htmlElement.removeAttribute('data-theme-transition');
                });
            } else {
                applyTheme();
            }
        }

        const original = mode === 'auto' ? 'auto' : setToHTML;
        this.DOMSettings({ themeMode: original });
        if (saveInStore) this._setLocalStorage('themeMode', original);
        this.sentEvent(dispatchEvent);
    },
    /*
        style: 'shadow', 'border', 'flat'
    */
    setStyle(style = 'shadow', saveInStore = true, dispatchEvent = true) {
        const themeStyle = ['shadow', 'border', 'flat'].includes(style) ? style : this.defaultStyle;
        this.htmlElement.setAttribute('theme-style', themeStyle);
        this.DOMSettings({ themeStyle });
        if (saveInStore) this._setLocalStorage('themeStyle', themeStyle);
        this.sentEvent(dispatchEvent);
    },
    /*
        palette: 'default', 'soft'
    */
    setPalette(palette = 'default', saveInStore = true, dispatchEvent = true) {
        const themePalette = ['default', 'soft'].includes(palette) ? palette : this.defaultPalette;
        this.htmlElement.setAttribute('theme-palette', themePalette);
        this.DOMSettings({ themePalette });
        if (saveInStore) this._setLocalStorage('themePalette', themePalette);
        this.sentEvent(dispatchEvent);
    },
    setAccent(accent, saveInStore = true, dispatchEvent = true) {
        const themeAccent = accent;
        this.htmlElement.setAttribute('theme-accent', themeAccent);
        this.DOMSettings({ themeAccent });
        if (saveInStore) this._setLocalStorage('themeAccent', themeAccent);
        this.sentEvent(dispatchEvent);
    },
    /*
        font: 'inter', 'sans', 'mono', 'serif'
    */
    setFont(font = 'inter', saveInStore = true, dispatchEvent = true) {
        const themeFont = ['inter', 'sans', 'mono', 'serif'].includes(font) ? font : this.defaultFont;
        this.htmlElement.setAttribute('theme-font', themeFont);
        this.DOMSettings({ themeFont });
        if (saveInStore) this._setLocalStorage('themeFont', themeFont);
        this.sentEvent(dispatchEvent);
    },
    /*
        radius: 'sharp', 'compact', 'default', 'soft'
    */
    setRadius(radius = 'compact', saveInStore = true, dispatchEvent = true) {
        const themeRadius = ['sharp', 'compact', 'default', 'soft'].includes(radius) ? radius : this.defaultRadius;
        this.htmlElement.setAttribute('theme-radius', themeRadius);
        this.DOMSettings({ themeRadius });
        if (saveInStore) this._setLocalStorage('themeRadius', themeRadius);
        this.sentEvent(dispatchEvent);
    },
    stepRadius(delta = 1) {
        const radiusLevels = ['sharp', 'compact', 'default', 'soft'];
        const current = this._get('themeRadius') || this.defaultRadius;
        const currentIndex = Math.max(0, radiusLevels.indexOf(current));
        const nextIndex = Math.min(radiusLevels.length - 1, Math.max(0, currentIndex + delta));
        this.setRadius(radiusLevels[nextIndex]);
    },
    DOMSettings(e) {
        const applySettings = () => {
            if (e?.themeMode) {
                document.querySelectorAll('[data-theme-mode]').forEach((el) => {
                    const isActive = el.getAttribute('data-theme-mode') === e.themeMode;
                    el.setAttribute('aria-pressed', String(isActive));
                    el.toggleAttribute('data-active', isActive);
                });
            }

            if (e?.themePalette) {
                document.querySelectorAll('[data-theme-palette]').forEach((el) => {
                    const isActive = el.getAttribute('data-theme-palette') === e.themePalette;
                    el.setAttribute('aria-pressed', String(isActive));
                    el.toggleAttribute('data-active', isActive);
                });
            }

            const setting = document.querySelector('#lazySettings');
            if (!setting) return;
            try {
                if (e?.themeMode) {
                    const toggleInput = setting.querySelector('#appearance-toggle input[type="checkbox"]');
                    const autoInput = setting.querySelector('#appearance-auto input[type="checkbox"]');
                    if (toggleInput) toggleInput.checked = e.themeMode === 'dark';
                    if (autoInput) autoInput.checked = e.themeMode === 'auto';
                }

                if (e?.themeStyle) {
                    setting.querySelectorAll('[data-theme-style]').forEach((el) => {
                        const isActive = el.getAttribute('data-theme-style') === e.themeStyle;
                        el.setAttribute('aria-pressed', String(isActive));
                        el.toggleAttribute('data-active', isActive);
                    });
                }

                if (e?.themeAccent) {
                    setting.querySelectorAll('[data-accents] [data-accent]').forEach((el) => el.classList.remove('active'));
                    setting.querySelector('[data-accents] [data-accent="' + e.themeAccent + '"]')?.classList.add('active');
                }

                if (e?.themeFont) {
                    setting.querySelectorAll('[data-theme-font]').forEach((el) => {
                        const isActive = el.getAttribute('data-theme-font') === e.themeFont;
                        el.setAttribute('aria-pressed', String(isActive));
                        el.toggleAttribute('data-active', isActive);
                    });
                }

                if (e?.themeRadius) {
                    const radiusLevels = ['sharp', 'compact', 'default', 'soft'];
                    const radiusPercents = [25, 50, 75, 100];
                    const radiusIndex = Math.max(0, radiusLevels.indexOf(e.themeRadius));
                    const radiusPercent = radiusPercents[radiusIndex];
                    const radiusRatio = radiusIndex / (radiusLevels.length - 1);
                    const radiusStop = `${radiusRatio * 100}%`;
                    const radiusFillWidth = radiusIndex === 0
                        ? '0px'
                        : (radiusIndex === radiusLevels.length - 1
                            ? '100%'
                            : `calc(14px + (100% - 28px) * ${radiusRatio})`);

                    setting.querySelectorAll('[data-theme-radius]').forEach((el) => {
                        const isActive = el.getAttribute('data-theme-radius') === e.themeRadius;
                        el.setAttribute('aria-pressed', String(isActive));
                        el.toggleAttribute('data-active', isActive);
                    });
                    setting.querySelectorAll('[data-theme-radius-slider]').forEach((el) => {
                        el.value = String(radiusIndex);
                    });
                    setting.querySelectorAll('[data-theme-radius-fill]').forEach((el) => {
                        el.style.width = radiusFillWidth;
                    });
                    setting.querySelectorAll('[data-theme-radius-thumb]').forEach((el) => {
                        el.style.left = radiusStop;
                    });
                    setting.querySelectorAll('[data-theme-radius-dec]').forEach((el) => {
                        el.disabled = radiusIndex === 0;
                    });
                    setting.querySelectorAll('[data-theme-radius-inc]').forEach((el) => {
                        el.disabled = radiusIndex === radiusLevels.length - 1;
                    });
                    setting.querySelectorAll('[data-theme-radius-label]').forEach((el) => {
                        el.textContent = e.themeRadius.charAt(0).toUpperCase() + e.themeRadius.slice(1);
                    });
                    setting.querySelectorAll('[data-theme-radius-percent]').forEach((el) => {
                        el.textContent = `${radiusPercent}%`;
                    });
                }
            } catch (err) {
                console.error('DOM Settings Error:', err);
            }
        };

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', applySettings);
        } else {
            applySettings();
        }
    },
    _get(key = null) {
        try {
            const value = JSON.parse(localStorage.getItem(this.localStorageKey) || '{}');
            return key ? value[key] : value;
        } catch {
            return key ? undefined : {};
        }
    },
    _setLocalStorage(key, value) {
        try {
            localStorage.setItem(this.localStorageKey, JSON.stringify({
                ...this._get(),
                [key]: value,
            }));
        } catch {
            // Storage unavailable
        }
    },
    sentEvent(dispatchEvent) {
        if (dispatchEvent) {
            window.dispatchEvent(new CustomEvent(this.eventKey, { detail: this._get() }));
        }
    },
};

window.LazySettings = LazySettings;
LazySettings.autoInit();

// OS Theme on Change
window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
    const currentMode = LazySettings._get('themeMode') || LazySettings.defaultMode;
    if (currentMode === 'auto') {
        LazySettings.setTheme('auto', false);
    }
});

// Keyboard Shortcuts Ctrl + D
document.addEventListener('keydown', (e) => {
    if (e.ctrlKey && e.key.toLowerCase() === 'd') {
        e.preventDefault();
        LazySettings.setTheme('toggle');
    }
});

document.addEventListener('livewire:navigated', () => {
    LazySettings.DOMSettings({
        themeMode: LazySettings._get('themeMode') || LazySettings.defaultMode,
        themeStyle: LazySettings._get('themeStyle') || LazySettings.defaultStyle,
        themePalette: LazySettings._get('themePalette') || LazySettings.defaultPalette,
        themeAccent: LazySettings._get('themeAccent') || LazySettings.defaultAccent,
        themeFont: LazySettings._get('themeFont') || LazySettings.defaultFont,
        themeRadius: LazySettings._get('themeRadius') || LazySettings.defaultRadius,
    });
});

document.addEventListener('alpine:init', () => {
    Alpine.store('lazy-settings', LazySettings);
    Alpine.magic('appearance', () => Alpine.store('lazy-settings'));
});
