import './bootstrap';

// Scroll reveal (21st.dev "Blur Fade")
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            revealObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

document.documentElement.classList.add('reveal-ready');
const initReveal = () => document.querySelectorAll('[data-reveal]:not(.is-visible)').forEach((el) => revealObserver.observe(el));

// Cursor spotlight for cards (21st.dev "Spotlight Card")
document.addEventListener('pointermove', (e) => {
    const card = e.target.closest?.('.spotlight-card');
    if (!card) return;
    const r = card.getBoundingClientRect();
    card.style.setProperty('--mx', `${e.clientX - r.left}px`);
    card.style.setProperty('--my', `${e.clientY - r.top}px`);
});

document.addEventListener('DOMContentLoaded', initReveal);
document.addEventListener('livewire:navigated', initReveal);

document.addEventListener('alpine:init', () => {
    // Number ticker (Magic UI "Number Ticker")
    window.Alpine.data('numberTicker', (target, duration = 1800) => ({
        display: '0',
        init() {
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const fmt = (n) => Math.round(n).toLocaleString('en-MY');
            if (reduce) { this.display = fmt(target); return; }
            const io = new IntersectionObserver(([entry]) => {
                if (!entry.isIntersecting) return;
                io.disconnect();
                const start = performance.now();
                const tick = (now) => {
                    const p = Math.min((now - start) / duration, 1);
                    this.display = fmt(target * (1 - Math.pow(1 - p, 4)));
                    if (p < 1) requestAnimationFrame(tick);
                };
                requestAnimationFrame(tick);
            }, { threshold: 0.5 });
            io.observe(this.$el);
        },
    }));

    // Word rotate (21st.dev "Word Rotate")
    window.Alpine.data('wordRotate', (count, interval = 2600) => ({
        active: 0,
        init() {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            setInterval(() => { this.active = (this.active + 1) % count; }, interval);
        },
    }));
});

// Dithered footer: dots brighten around the cursor (21st.dev "Dithered Footer")
document.addEventListener('pointermove', (e) => {
    if (e.pointerType !== 'mouse') return;
    const band = e.target.closest?.('[data-df-band]');
    document.querySelectorAll('[data-df-band] .df-field.df-lit').forEach((f) => { if (!band || !band.contains(f)) f.classList.remove('df-lit'); });
    if (!band) return;
    const field = band.querySelector('.df-field');
    const r = band.getBoundingClientRect();
    requestAnimationFrame(() => {
        field.style.setProperty('--df-x', `${e.clientX - r.left}px`);
        field.style.setProperty('--df-y', `${e.clientY - r.top}px`);
        field.classList.add('df-lit');
    });
});

// Cloudflare Turnstile widget for the contact form
document.addEventListener('alpine:init', () => {
    window.Alpine.data('turnstile', (siteKey) => ({
        widgetId: null,
        init() {
            const render = () => {
                if (! window.turnstile) return setTimeout(render, 150);
                this.widgetId = window.turnstile.render(this.$refs.box, {
                    sitekey: siteKey,
                    size: 'flexible',
                    appearance: 'interaction-only',
                    theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
                    callback: (token) => { this.$wire.turnstileToken = token; },
                    'expired-callback': () => { this.$wire.turnstileToken = ''; },
                    'error-callback': () => { this.$wire.turnstileToken = ''; },
                });
            };
            render();
        },
        reset() {
            if (this.widgetId !== null && window.turnstile) window.turnstile.reset(this.widgetId);
        },
        destroy() {
            if (this.widgetId !== null && window.turnstile) window.turnstile.remove(this.widgetId);
        },
    }));
});

// Admin forms: notice unsaved changes and ask before leaving them.
// Each field is compared with its value at the last save. The server raises
// savedVersion on every save (App\Livewire\Admin\Concerns\TracksSaves), so rows
// added, moved or removed count as changes too until they are saved.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('unsavedChanges', (fields) => {
        let onNavigate;
        let onBeforeUnload;

        // A number typed into a box arrives as text, so numbers compare as text; null counts as empty.
        const normalise = (key, value) => (typeof value === 'number' ? String(value) : (value ?? ''));

        return {
            ready: false,
            saved: {},        // each field at the last save, as JSON
            leaving: false,   // the user chose to leave, or the page is going away (deleted)
            restoring: false, // coming back to this page after stopping Back or Forward
            pending: null,    // the navigation "Leave without saving" carries out
            entry: null,      // this page's place in the browser history
            path: null,       // this page's address

            init() {
                // Once the fields' controls have started, so their first values count as saved.
                this.$nextTick(() => {
                    this.remember(fields);
                    this.ready = true;
                });

                this.$wire.$watch('savedVersion', () => {
                    const saved = this.$wire.savedFields ?? [];
                    this.remember(saved.length ? saved : fields);
                });

                // Back or Forward may need to return here, so note where "here" is.
                this.$watch('dirty', (dirty) => {
                    if (! dirty) return;
                    this.entry = window.navigation?.currentEntry?.index ?? null;
                    this.path = location.pathname + location.search;
                });

                onNavigate = (event) => this.beforeNavigating(event);
                onBeforeUnload = (event) => this.beforeUnloading(event);
                document.addEventListener('livewire:navigate', onNavigate);
                window.addEventListener('beforeunload', onBeforeUnload);
            },

            destroy() {
                document.removeEventListener('livewire:navigate', onNavigate);
                window.removeEventListener('beforeunload', onBeforeUnload);
            },

            value(field) {
                return JSON.stringify(this.$wire.$get(field), normalise);
            },

            remember(list) {
                list.forEach((field) => { this.saved[field] = this.value(field); });
            },

            changed(...list) {
                return this.ready && list.some((field) => this.value(field) !== this.saved[field]);
            },

            get dirty() {
                return this.changed(...fields);
            },

            // Livewire's own navigation: wire:navigate links, redirects, Back and Forward.
            beforeNavigating(event) {
                if (! this.$root.isConnected) return;
                if (this.restoring) return event.preventDefault();
                if (this.leaving || ! this.dirty) return;

                const { url, history: fromHistory } = event.detail;

                if (fromHistory) {
                    if (url.pathname + url.search === this.path) return; // a #link on this page

                    const there = window.navigation?.currentEntry?.index;
                    const steps = this.entry !== null && there !== undefined ? this.entry - there : 1;
                    if (steps === 0) return;

                    // The address bar has already moved on: bring it back here, then ask.
                    event.preventDefault();
                    this.restoring = true;
                    window.addEventListener('popstate', () => { this.restoring = false; }, { once: true });
                    history.go(steps);
                    this.pending = () => history.go(-steps);
                } else {
                    event.preventDefault();
                    this.pending = () => window.Livewire.navigate(url.href);
                }

                this.$flux.modal('unsaved-changes').show();
            },

            // Reloading, closing the tab, typing an address or signing out: the browser asks.
            beforeUnloading(event) {
                if (this.leaving || ! this.dirty) return;
                event.preventDefault();
                event.returnValue = true;
            },

            leave() {
                this.leaving = true;
                this.$flux.modal('unsaved-changes').close();
                this.pending?.();
            },

            async saveAndLeave(method) {
                const version = this.$wire.savedVersion;
                this.$flux.modal('unsaved-changes').close();
                await this.$wire.$call(method);
                if (this.$wire.savedVersion !== version) this.leave();
            },
        };
    });
});
