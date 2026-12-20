/* ==========================================================================
   SaaSNext — homepage interactions
   Mobile navigation · copy-to-clipboard · workflow tabs · scroll reveals
   ========================================================================== */
(function () {
    'use strict';

    const $ = (selector, ctx) => (ctx || document).querySelector(selector);
    const $$ = (selector, ctx) => Array.from((ctx || document).querySelectorAll(selector));
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Sticky header state ---------- */
    const header = $('#sn-header');
    if (header) {
        const updateHeader = () => {
            header.classList.toggle('is-scrolled', window.scrollY > 8);
        };
        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    /* ---------- Mobile navigation ---------- */
    const burger = $('#sn-burger');
    const mobileMenu = $('#sn-mobile-menu');

    if (burger && mobileMenu) {
        const setMenu = (open) => {
            burger.classList.toggle('is-open', open);
            burger.setAttribute('aria-expanded', String(open));
            burger.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
            mobileMenu.classList.toggle('is-open', open);
            mobileMenu.setAttribute('aria-hidden', String(!open));
            document.body.classList.toggle('sn-menu-open', open);
        };

        burger.addEventListener('click', () => {
            setMenu(!mobileMenu.classList.contains('is-open'));
        });

        $$('a', mobileMenu).forEach((link) => {
            link.addEventListener('click', () => setMenu(false));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
                setMenu(false);
                burger.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 960 && mobileMenu.classList.contains('is-open')) {
                setMenu(false);
            }
        });
    }

    /* ---------- Copy commands ---------- */
    const copyText = async (text) => {
        if (navigator.clipboard && window.isSecureContext) {
            await navigator.clipboard.writeText(text);
            return;
        }

        const textarea = document.createElement('textarea');
        textarea.value = text;
        textarea.setAttribute('readonly', '');
        textarea.style.position = 'fixed';
        textarea.style.top = '-1000px';
        textarea.style.opacity = '0';
        document.body.appendChild(textarea);
        textarea.select();

        const copied = document.execCommand('copy');
        textarea.remove();

        if (!copied) {
            throw new Error('Copy failed');
        }
    };

    $$('[data-copy]').forEach((button) => {
        let resetTimer = null;

        button.addEventListener('click', async () => {
            const label = $('[data-copy-label]', button);
            const original = label ? label.textContent : 'Copy';

            try {
                await copyText(button.dataset.copy || '');
                button.classList.add('is-copied');
                if (label) label.textContent = 'Copied';
            } catch (error) {
                button.classList.remove('is-copied');
                if (label) label.textContent = 'Ctrl/⌘C';
            }

            window.clearTimeout(resetTimer);
            resetTimer = window.setTimeout(() => {
                button.classList.remove('is-copied');
                if (label) label.textContent = original;
            }, 1900);
        });
    });

    /* ---------- Workflow tabs ---------- */
    const tabsRoot = $('[data-sn-tabs]');

    if (tabsRoot) {
        const tabs = $$('[data-sn-tab]', tabsRoot);
        const panels = $$('[data-sn-panel]', tabsRoot);

        const activate = (id, moveFocus) => {
            tabs.forEach((tab) => {
                const active = tab.dataset.snTab === id;
                tab.classList.toggle('is-active', active);
                tab.setAttribute('aria-selected', String(active));
                tab.tabIndex = active ? 0 : -1;
                if (active && moveFocus) tab.focus();
            });

            panels.forEach((panel) => {
                const active = panel.dataset.snPanel === id;
                panel.hidden = !active;
                panel.classList.toggle('is-active', active);
            });
        };

        tabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activate(tab.dataset.snTab, false));

            tab.addEventListener('keydown', (event) => {
                let nextIndex = null;

                if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                    nextIndex = (index + 1) % tabs.length;
                } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                    nextIndex = (index - 1 + tabs.length) % tabs.length;
                } else if (event.key === 'Home') {
                    nextIndex = 0;
                } else if (event.key === 'End') {
                    nextIndex = tabs.length - 1;
                }

                if (nextIndex !== null) {
                    event.preventDefault();
                    activate(tabs[nextIndex].dataset.snTab, true);
                }
            });
        });
    }

    /* ---------- Active section in desktop nav ---------- */
    const navLinks = $$('[data-sn-nav]');

    if (navLinks.length && 'IntersectionObserver' in window) {
        const visibleSections = new Set();
        const navObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        visibleSections.add(entry.target.id);
                    } else {
                        visibleSections.delete(entry.target.id);
                    }
                });

                const activeId = Array.from(visibleSections)[0] || null;
                navLinks.forEach((link) => {
                    link.classList.toggle('is-current', link.dataset.snNav === activeId);
                });
            },
            { rootMargin: '-35% 0px -55% 0px', threshold: 0 }
        );

        $$('main > section[id]').forEach((section) => navObserver.observe(section));
    }

    /* ---------- Scroll reveals ---------- */
    const revealElements = $$('[data-sn-reveal]');

    if (prefersReduced || !('IntersectionObserver' in window)) {
        revealElements.forEach((el) => el.classList.add('is-visible'));
    } else {
        revealElements.forEach((el) => el.classList.add('will-reveal'));

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            },
            { rootMargin: '0px 0px -7% 0px', threshold: 0.08 }
        );

        revealElements.forEach((el) => revealObserver.observe(el));
    }
})();
