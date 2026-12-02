/* ==========================================================================
   DEEPAK BAGADA — PORTFOLIO & JOURNAL
   GSAP: Smooth intro, buttery scroll reveals, and non-blocking interactions
   ========================================================================== */
(function () {
    "use strict";

    const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const lockScroll = () => {
        if (window.innerWidth <= 768) return;
        document.documentElement.classList.add("no-scroll");
        document.body.classList.add("no-scroll");
    };
    const unlockScroll = () => {
        document.documentElement.classList.remove("no-scroll");
        document.body.classList.remove("no-scroll");
    };
    const refreshScrollTriggers = () => {
        if (!window.ScrollTrigger) return;
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                ScrollTrigger.refresh();
            });
        });
    };

    if (!window.gsap || prefersReduced) {
        unlockScroll();
        const preloader = document.getElementById("preloader");
        if (preloader) {
            preloader.classList.add("is-hidden");
            preloader.style.display = "none";
        }
        return;
    }

    document.documentElement.classList.add("js");
    const { gsap } = window;
    if (window.ScrollTrigger) {
        gsap.registerPlugin(ScrollTrigger);
    } else {
        gsap.set("[data-reveal]", { opacity: 1, y: 0 });
    }

    const $ = (sel, ctx) => (ctx || document).querySelector(sel);
    const $$ = (sel, ctx) => Array.from((ctx || document).querySelectorAll(sel));

    const preloaderEl = $("#preloader");
    const heroTitle = $(".hero__title");
    const isHomePageWithPreloader = !!preloaderEl && !!heroTitle;
    let skipIntro = false;
    try {
        const isBot = /Chrome-Lighthouse|Googlebot|Lighthouse|Speed Insights/i.test(navigator.userAgent);
        const isSlowNet = navigator.connection && (navigator.connection.saveData || navigator.connection.effectiveType === "slow-2g" || navigator.connection.effectiveType === "2g");
        skipIntro = (isHomePageWithPreloader && sessionStorage.getItem("db_intro_seen") === "1") || isBot || isSlowNet;
    } catch (e) {}

    /* ---------- Ensure scroll is always unlocked on non-homepage / reload ---------- */
    if (!isHomePageWithPreloader || skipIntro) {
        unlockScroll();
        if (preloaderEl) {
            preloaderEl.classList.add("is-hidden");
            preloaderEl.style.display = "none";
        }
    }

    /* ---------- Split headline words (atomic replace to prevent layout shift) ---------- */
    $$(".split-lines").forEach((el) => {
        if (el.dataset.splitDone) return;
        el.dataset.splitDone = "1";
        const text = el.textContent.trim();
        const words = text.split(/\s+/);
        el.setAttribute("aria-label", text);
        const frag = document.createDocumentFragment();
        words.forEach((w, idx) => {
            const word = document.createElement("span");
            word.className = "word";
            const inner = document.createElement("span");
            inner.className = "word-inner";
            inner.textContent = w;
            word.appendChild(inner);
            frag.appendChild(word);
            if (idx < words.length - 1) {
                frag.appendChild(document.createTextNode(" "));
            }
        });
        if (typeof el.replaceChildren === "function") {
            el.replaceChildren(frag);
        } else {
            el.innerHTML = "";
            el.appendChild(frag);
        }
    });

    if (isHomePageWithPreloader && !skipIntro) {
        /* ---------- Preloader counter ---------- */
        const counter = { v: 0 };
        const countEl = $("#preloader-count");
        const fillEl = $("#preloader-fill");

        lockScroll();
        // prevent scroll bleed / touchmove while locked (iOS)
        const preventTouch = (e) => e.preventDefault();
        document.addEventListener("touchmove", preventTouch, { passive: false });

        // Failsafe: only fires if intro somehow stalls — keep until intro truly ends
        const unlockFailsafe = setTimeout(() => {
            unlockScroll();
            document.removeEventListener("touchmove", preventTouch);
            if (preloaderEl) {
                preloaderEl.classList.add("is-hidden");
                preloaderEl.style.display = "none";
            }
            refreshScrollTriggers();
        }, 5000);

        gsap.to(counter, {
            v: 100,
            duration: 0.9,
            ease: "power2.inOut",
            onUpdate: () => {
                if (countEl) countEl.textContent = String(Math.round(counter.v)).padStart(3, "0");
                if (fillEl) fillEl.style.width = counter.v + "%";
            },
        });

        /* ---------- Hero Intro Timeline ---------- */
        gsap.set(".masthead", { yPercent: -100, opacity: 0 });
        gsap.set(".hero__title .word-inner", { yPercent: 110, rotate: 1 });
        gsap.set([".hero__kicker", ".hero__roles", ".hero__lede", ".hero__cta", ".hero__figure", ".hero__scroll"], { opacity: 0 });
        gsap.set(".hero__rule", { scaleX: 0 });

        const intro = gsap.timeline({
            delay: 0.75,
            onComplete: () => {
                try { sessionStorage.setItem("db_intro_seen", "1"); } catch (e) {}
                clearTimeout(unlockFailsafe);
                document.removeEventListener("touchmove", preventTouch);
                if (preloaderEl) {
                    preloaderEl.classList.add("is-hidden");
                    preloaderEl.style.display = "none";
                }
                unlockScroll();
                // Force layout settle then refresh all ScrollTriggers — eliminates post-preloader "tuck"
                refreshScrollTriggers();
                // extra refresh after hero stagger settles
                setTimeout(refreshScrollTriggers, 280);
            }
        });

        intro
            .to(preloaderEl, { opacity: 0, duration: 0.4, ease: "power2.inOut" })
            .add(() => {
                // hide preloader visually but KEEP scroll locked until timeline fully completes
                if (preloaderEl) {
                    preloaderEl.classList.add("is-hidden");
                    preloaderEl.style.display = "none";
                }
            })
            .to(".masthead", { yPercent: 0, opacity: 1, duration: 0.6, ease: "power3.out" }, "-=0.2")
            .to(".hero__kicker", { opacity: 1, y: 0, duration: 0.5, ease: "power3.out" }, "-=0.3")
            .to(
                heroTitle.querySelectorAll(".word-inner"),
                { yPercent: 0, rotate: 0, duration: 0.9, ease: "power4.out", stagger: 0.06 },
                "-=0.3"
            )
            .to(".hero__roles", { opacity: 1, y: 0, duration: 0.5, ease: "power3.out" }, "-=0.5")
            .to(".hero__rule", { scaleX: 1, duration: 0.7, ease: "power2.inOut" }, "-=0.4")
            .to(".hero__lede", { opacity: 1, y: 0, duration: 0.6, ease: "power3.out" }, "-=0.4")
            .to(".hero__cta", { opacity: 1, y: 0, duration: 0.6, ease: "power3.out" }, "-=0.4")
            .to(".hero__figure", { opacity: 1, y: 0, duration: 0.7, ease: "power3.out" }, "-=0.7")
            .to(".hero__scroll", { opacity: 1, duration: 0.5 }, "-=0.3");

    } else {
        /* ---------- Smooth Subpage Entrance ---------- */
        if (skipIntro && preloaderEl) {
            preloaderEl.classList.add("is-hidden");
            preloaderEl.style.display = "none";
        }
        unlockScroll();
        if (!skipIntro) {
            gsap.set(".masthead", { yPercent: -100, opacity: 0 });
            gsap.to(".masthead", { yPercent: 0, opacity: 1, duration: 0.5, ease: "power2.out" });
            gsap.fromTo("main", { opacity: 0, y: 12 }, { opacity: 1, y: 0, duration: 0.5, ease: "power2.out", delay: 0.08 });
        }
    }

    /* ---------- Silky Smooth Scroll Reveals ---------- */
    if (window.ScrollTrigger) {
        const reveals = $$("[data-reveal]").filter((el) => !el.closest(".hero, .masthead"));
        reveals.forEach((el) => {
            gsap.fromTo(
                el,
                { opacity: 0, y: 24 },
                {
                    opacity: 1,
                    y: 0,
                    duration: 0.8,
                    ease: "power2.out",
                    delay: parseFloat(el.dataset.delay || 0),
                    scrollTrigger: {
                        trigger: el,
                        start: "top 88%",
                        toggleActions: "play none none none",
                        once: true
                    },
                }
            );
        });

        /* ---------- Split-line titles (below the fold) ---------- */
        $$(".split-lines")
            .filter((el) => !el.closest(".hero"))
            .forEach((el) => {
                const words = el.querySelectorAll(".word-inner");
                if (words.length > 0) {
                    gsap.fromTo(
                        words,
                        { yPercent: 110 },
                        {
                            yPercent: 0,
                            duration: 0.8,
                            ease: "power3.out",
                            stagger: 0.05,
                            scrollTrigger: { trigger: el, start: "top 88%", once: true },
                        }
                    );
                }
            });

        /* ---------- Skill progress lines ---------- */
        $$(".skill__line span").forEach((line) => {
            const level = line.style.getPropertyValue("--level").trim();
            gsap.to(line, {
                width: level,
                duration: 1.1,
                ease: "power2.out",
                scrollTrigger: { trigger: line, start: "top 92%", once: true },
            });
        });

        /* ---------- Animated stat counters ---------- */
        $$("[data-count]").forEach((el) => {
            const target = parseInt(el.dataset.count, 10) || 0;
            const obj = { val: 0 };
            gsap.to(obj, {
                val: target,
                duration: 1.4,
                ease: "power2.out",
                scrollTrigger: { trigger: el, start: "top 92%", once: true },
                onUpdate: () => {
                    el.textContent = Math.round(obj.val);
                },
            });
        });

        /* ---------- Hero video scroll shrink ---------- */
        const heroVideo = $(".hero__video-el");
        if (heroVideo && $("#top")) {
            gsap.fromTo(
                heroVideo,
                { scale: 1, yPercent: 0, opacity: 1 },
                {
                    scale: 0.92,
                    yPercent: 12,
                    opacity: 0.5,
                    ease: "none",
                    scrollTrigger: { trigger: "#top", start: "top top", end: "bottom top", scrub: 0.5 },
                }
            );
        }

        /* ---------- Parallax on figures ---------- */
        $$("[data-parallax]").forEach((el) => {
            const amt = parseFloat(el.dataset.parallax) || 0.03;
            gsap.fromTo(
                el,
                { yPercent: amt * 30 },
                {
                    yPercent: amt * -30,
                    ease: "none",
                    scrollTrigger: { trigger: el, start: "top bottom", end: "bottom top", scrub: 0.5 },
                }
            );
        });
    }

    /* ---------- Navbar Sticky Glassmorphism Shadow on Scroll ---------- */
    const masthead = $("#masthead");
    if (masthead) {
        let lastScrolled = false;
        const updateMastheadScroll = () => {
            const scrolled = window.scrollY > 10;
            if (scrolled !== lastScrolled) {
                lastScrolled = scrolled;
                masthead.classList.toggle("is-scrolled", scrolled);
            }
        };
        window.addEventListener("scroll", updateMastheadScroll, { passive: true });
        updateMastheadScroll();
    }

    /* ---------- Mobile navigation menu (Doc Style) ---------- */
    const burger = $("#burger");
    const mmenu = $("#mmenu");
    let toggleMenu = () => {};
    if (burger && mmenu) {
        const mmenuClose = $("#mmenu-close");
        toggleMenu = (force) => {
            const open = force !== undefined ? force : !mmenu.classList.contains("is-open");
            if (open) {
                mmenu.style.display = "flex";
                // Trigger reflow for smooth transition
                mmenu.offsetHeight;
                mmenu.classList.add("is-open");
                burger.setAttribute("aria-expanded", "true");
                burger.classList.add("is-active");
                lockScroll();
            } else {
                mmenu.classList.remove("is-open");
                burger.setAttribute("aria-expanded", "false");
                burger.classList.remove("is-active");
                unlockScroll();
                setTimeout(() => {
                    if (!mmenu.classList.contains("is-open")) {
                        mmenu.style.display = "none";
                    }
                }, 300);
            }
            if (window.ScrollTrigger) requestAnimationFrame(() => ScrollTrigger.refresh());
        };
        burger.addEventListener("click", () => toggleMenu());
        if (mmenuClose) {
            mmenuClose.addEventListener("click", () => toggleMenu(false));
        }

        // Close menu on any link click inside mmenu (except sub-buttons or search)
        mmenu.addEventListener("click", (e) => {
            const link = e.target.closest("a");
            if (link) {
                toggleMenu(false);
            }
        });

        // Close menu on Escape key
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && mmenu.classList.contains("is-open")) {
                toggleMenu(false);
            }
        });

        // Close menu if viewport resized to desktop width (> 1024px)
        window.addEventListener("resize", () => {
            if (window.innerWidth > 1024 && mmenu.classList.contains("is-open")) {
                toggleMenu(false);
            }
        });

        /* ---------- Mobile menu: expandable Tools submenu ---------- */
        $$(".mmenu__expand-btn").forEach((btn) => {
            btn.addEventListener("click", (e) => {
                e.preventDefault();
                e.stopPropagation();
                const parent = btn.closest(".mmenu__expandable");
                if (!parent) return;
                const isOpen = parent.getAttribute("data-open") === "true";
                parent.setAttribute("data-open", String(!isOpen));
                btn.setAttribute("aria-expanded", String(!isOpen));
            });
        });
    }

    /* ==========================================================================
       Documentation Command Palette & Global Search Modal (⌘K / / / Trigger)
       ========================================================================== */
    const docSearchModal = $("#doc-search-modal");
    if (docSearchModal) {
        const searchInput = $("#doc-search-input");
        const searchResults = $("#doc-search-results");
        const searchBackdrop = $("#doc-search-backdrop");
        const searchCloseBtn = $("#doc-search-close");
        const searchCountEl = $("#doc-search-count");
        const searchTriggers = [
            $("#doc-search-trigger"),
            $("#doc-search-trigger-mobile"),
            $("#mmenu-search-trigger")
        ].filter(Boolean);

        let searchData = [];
        try {
            const rawData = $("#doc-search-data");
            if (rawData) {
                searchData = JSON.parse(rawData.textContent || "[]");
            }
        } catch (err) {
            console.error("Failed to parse doc search index:", err);
        }

        let currentFilter = "all";
        let currentSelectedIndex = 0;
        let currentResultsList = [];

        const renderResults = () => {
            if (!searchResults) return;
            const query = (searchInput ? searchInput.value : "").trim().toLowerCase();

            currentResultsList = searchData.filter((item) => {
                if (currentFilter !== "all" && item.type !== currentFilter) {
                    return false;
                }
                if (!query) return true;
                const matchTitle = (item.title || "").toLowerCase().includes(query);
                const matchDesc = (item.desc || "").toLowerCase().includes(query);
                const matchCategory = (item.category || "").toLowerCase().includes(query);
                const matchKeywords = (item.keywords || "").toLowerCase().includes(query);
                return matchTitle || matchDesc || matchCategory || matchKeywords;
            });

            if (currentResultsList.length === 0) {
                searchResults.innerHTML = `
                    <div class="doc-search-empty">
                        <span class="doc-search-empty__icon">🔍</span>
                        <p class="doc-search-empty__title">No documentation or tools found</p>
                        <p class="doc-search-empty__hint">Try searching for "PDF", "GST", "Image", "Agents", "LangGraph", or "Store"</p>
                    </div>
                `;
                if (searchCountEl) searchCountEl.textContent = "0 items found";
                return;
            }

            if (currentSelectedIndex >= currentResultsList.length) {
                currentSelectedIndex = 0;
            }

            if (searchCountEl) {
                searchCountEl.textContent = `${currentResultsList.length} items found`;
            }

            let html = "";
            currentResultsList.forEach((item, index) => {
                const isSelected = index === currentSelectedIndex;
                const icon = item.icon || "📄";
                const badge = item.badge || "Doc";
                html += `
                    <a href="${item.url}" class="doc-search-item ${isSelected ? "is-selected" : ""}" data-index="${index}" role="option" aria-selected="${isSelected}">
                        <div class="doc-search-item-icon" aria-hidden="true">${icon}</div>
                        <div class="doc-search-item-info">
                            <div class="doc-search-item-title">
                                <span>${item.title}</span>
                                <span class="doc-search-item-tag mono">${badge}</span>
                            </div>
                            <div class="doc-search-item-desc">${item.desc}</div>
                        </div>
                        <span class="doc-search-item-arrow" aria-hidden="true">↵</span>
                    </a>
                `;
            });
            searchResults.innerHTML = html;

            const activeEl = searchResults.querySelector(".doc-search-item.is-selected");
            if (activeEl) {
                activeEl.scrollIntoView({ block: "nearest" });
            }
        };

        const openSearch = () => {
            if (mmenu && mmenu.classList.contains("is-open")) {
                toggleMenu(false);
            }
            docSearchModal.style.display = "flex";
            docSearchModal.offsetHeight;
            docSearchModal.classList.add("is-open");
            lockScroll();
            if (searchInput) {
                searchInput.value = "";
                searchInput.focus();
            }
            currentSelectedIndex = 0;
            renderResults();
        };

        const closeSearch = () => {
            docSearchModal.classList.remove("is-open");
            unlockScroll();
            setTimeout(() => {
                if (!docSearchModal.classList.contains("is-open")) {
                    docSearchModal.style.display = "none";
                }
            }, 180);
        };

        searchTriggers.forEach((btn) => {
            btn.addEventListener("click", (e) => {
                e.preventDefault();
                openSearch();
            });
        });

        if (searchBackdrop) {
            searchBackdrop.addEventListener("click", closeSearch);
        }
        if (searchCloseBtn) {
            searchCloseBtn.addEventListener("click", closeSearch);
        }

        if (searchInput) {
            searchInput.addEventListener("input", () => {
                currentSelectedIndex = 0;
                renderResults();
            });

            searchInput.addEventListener("keydown", (e) => {
                if (e.key === "ArrowDown") {
                    e.preventDefault();
                    if (currentResultsList.length > 0) {
                        currentSelectedIndex = (currentSelectedIndex + 1) % currentResultsList.length;
                        renderResults();
                    }
                } else if (e.key === "ArrowUp") {
                    e.preventDefault();
                    if (currentResultsList.length > 0) {
                        currentSelectedIndex = (currentSelectedIndex - 1 + currentResultsList.length) % currentResultsList.length;
                        renderResults();
                    }
                } else if (e.key === "Enter") {
                    e.preventDefault();
                    if (currentResultsList[currentSelectedIndex]) {
                        window.location.href = currentResultsList[currentSelectedIndex].url;
                    }
                } else if (e.key === "Escape") {
                    e.preventDefault();
                    closeSearch();
                }
            });
        }

        $$(".doc-search-filter-btn").forEach((chip) => {
            chip.addEventListener("click", () => {
                $$(".doc-search-filter-btn").forEach((c) => c.classList.remove("is-active"));
                chip.classList.add("is-active");
                currentFilter = chip.getAttribute("data-filter") || "all";
                currentSelectedIndex = 0;
                renderResults();
                if (searchInput) searchInput.focus();
            });
        });

        searchResults.addEventListener("click", (e) => {
            const item = e.target.closest(".doc-search-item");
            if (item) {
                closeSearch();
            }
        });

        searchResults.addEventListener("mousemove", (e) => {
            const item = e.target.closest(".doc-search-item");
            if (item) {
                const idx = parseInt(item.getAttribute("data-index"), 10);
                if (!isNaN(idx) && idx !== currentSelectedIndex) {
                    currentSelectedIndex = idx;
                    $$(".doc-search-item").forEach((el, i) => {
                        el.classList.toggle("is-selected", i === currentSelectedIndex);
                    });
                }
            }
        });

        document.addEventListener("keydown", (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === "k") {
                e.preventDefault();
                if (docSearchModal.classList.contains("is-open")) {
                    closeSearch();
                } else {
                    openSearch();
                }
            } else if (e.key === "/" && !docSearchModal.classList.contains("is-open")) {
                const tag = document.activeElement ? document.activeElement.tagName.toLowerCase() : "";
                if (tag !== "input" && tag !== "textarea" && !document.activeElement.isContentEditable) {
                    e.preventDefault();
                    openSearch();
                }
            } else if (e.key === "Escape" && docSearchModal.classList.contains("is-open")) {
                e.preventDefault();
                closeSearch();
            }
        });
    }

    /* ---------- Desktop Floating Tools Popover (Stripe/Doc Style) ---------- */
    const toolsTrigger = $("#tools-trigger");
    const toolsPopover = $("#tools-popover");
    const toolsPopoverClose = $("#tools-popover-close");
    const toolsNavItem = $("#tools-nav-item");

    if (toolsTrigger && toolsPopover) {
        const openPopover = () => {
            if (window.innerWidth <= 1024) return;
            toolsPopover.classList.add("is-active");
            toolsTrigger.classList.add("is-active");
            toolsTrigger.setAttribute("aria-expanded", "true");
        };

        const closePopover = () => {
            toolsPopover.classList.remove("is-active");
            toolsTrigger.classList.remove("is-active");
            toolsTrigger.setAttribute("aria-expanded", "false");
        };

        // Click to toggle
        toolsTrigger.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (toolsPopover.classList.contains("is-active")) {
                closePopover();
            } else {
                openPopover();
            }
        });

        // Close button inside popover
        if (toolsPopoverClose) {
            toolsPopoverClose.addEventListener("click", (e) => {
                e.preventDefault();
                e.stopPropagation();
                closePopover();
            });
        }

        // Clicking anywhere outside closes popover
        document.addEventListener("click", (e) => {
            if (!toolsPopover.contains(e.target) && !toolsTrigger.contains(e.target)) {
                closePopover();
            }
        });

        // Escape key closes
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && toolsPopover.classList.contains("is-active")) {
                closePopover();
            }
        });

        // Clicking any link inside closes popover
        toolsPopover.addEventListener("click", (e) => {
            if (e.target.closest("a")) {
                closePopover();
            }
        });

        // Desktop hover with debounce
        if (toolsNavItem && window.matchMedia("(pointer: fine)").matches) {
            let hoverTimer;
            toolsNavItem.addEventListener("mouseenter", () => {
                if (window.innerWidth > 1024) {
                    clearTimeout(hoverTimer);
                    openPopover();
                }
            });
            toolsNavItem.addEventListener("mouseleave", () => {
                if (window.innerWidth > 1024) {
                    hoverTimer = setTimeout(closePopover, 200);
                }
            });
            toolsPopover.addEventListener("mouseenter", () => {
                clearTimeout(hoverTimer);
            });
            toolsPopover.addEventListener("mouseleave", () => {
                if (window.innerWidth > 1024) {
                    hoverTimer = setTimeout(closePopover, 200);
                }
            });
        }

        // Close on resize
        window.addEventListener("resize", () => {
            if (window.innerWidth <= 1024 && toolsPopover.classList.contains("is-active")) {
                closePopover();
            }
        });
    }

    /* ---------- Magnetic buttons (Desktop) ---------- */
    if (window.matchMedia("(pointer: fine)").matches) {
        $$(".btn").forEach((btn) => {
            const xTo = gsap.quickTo(btn, "x", { duration: 0.25, ease: "power2.out" });
            const yTo = gsap.quickTo(btn, "y", { duration: 0.25, ease: "power2.out" });
            btn.addEventListener("mousemove", (e) => {
                const r = btn.getBoundingClientRect();
                xTo((e.clientX - (r.left + r.width / 2)) * 0.12);
                yTo((e.clientY - (r.top + r.height / 2)) * 0.15);
            });
            btn.addEventListener("mouseleave", () => {
                xTo(0);
                yTo(0);
            });
        });
    }

    /* ---------- Smooth Anchor Scrolling (Homepage) ---------- */
    const isHomePage = window.location.pathname === "/" || window.location.pathname === "";
    if (isHomePage) {
        $$('a[href^="/#"], a[href^="#"]').forEach((link) => {
            link.addEventListener("click", (e) => {
                const href = link.getAttribute("href");
                const hashIndex = href.indexOf("#");
                if (hashIndex === -1) return;
                const targetId = href.substring(hashIndex);
                if (targetId === "#" || targetId === "") return;
                const targetEl = document.querySelector(targetId);
                if (targetEl) {
                    e.preventDefault();
                    targetEl.scrollIntoView({ behavior: "smooth", block: "start" });
                    history.pushState(null, "", targetId);
                }
            });
        });
    }

    /* ---------- Newsletter Modal Popup ---------- */
    const newsletterModal = $("#newsletter-modal");
    if (newsletterModal) {
        const openModal = () => {
            if (mmenu && mmenu.classList.contains("is-open")) {
                mmenu.classList.remove("is-open");
                if (burger) {
                    burger.setAttribute("aria-expanded", "false");
                    burger.textContent = "Menu";
                }
                setTimeout(() => {
                    mmenu.style.display = "none";
                }, 300);
            }
            newsletterModal.style.display = "flex";
            newsletterModal.offsetHeight;
            newsletterModal.classList.add("is-active");
            lockScroll();
            const input = newsletterModal.querySelector(".newsletter-form__input");
            if (input) {
                setTimeout(() => input.focus(), 150);
            }
        };

        const closeModal = () => {
            newsletterModal.classList.remove("is-active");
            unlockScroll();
            setTimeout(() => {
                if (!newsletterModal.classList.contains("is-active")) {
                    newsletterModal.style.display = "none";
                }
            }, 250);
        };

        document.addEventListener("click", (e) => {
            if (e.target.closest("[data-newsletter-trigger]")) {
                e.preventDefault();
                openModal();
            } else if (e.target.closest("[data-newsletter-close]")) {
                e.preventDefault();
                closeModal();
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && newsletterModal.classList.contains("is-active")) {
                closeModal();
            }
        });
    }

    /* ---------- Newsletter Subscription (AJAX Progressive Enhancement) ---------- */
    document.addEventListener("submit", (e) => {
        const form = e.target.closest("[data-newsletter-form]");
        if (!form) return;

        e.preventDefault();

        const btn = form.querySelector(".newsletter-form__btn");
        const btnText = form.querySelector(".newsletter-form__btn-text");
        const btnLoading = form.querySelector(".newsletter-form__btn-loading");
        const feedback = form.querySelector(".newsletter-form__feedback");
        const input = form.querySelector(".newsletter-form__input");

        const setFeedback = (msg, type = "success") => {
            if (!feedback) return;
            feedback.innerHTML = `<p class="newsletter-form__message newsletter-form__message--${type}">${msg}</p>`;
        };

        if (btn) btn.disabled = true;
        if (btnText) btnText.style.display = "none";
        if (btnLoading) btnLoading.style.display = "inline";
        if (feedback) feedback.innerHTML = "";

        const formData = new FormData(form);

        fetch(form.action, {
            method: "POST",
            body: formData,
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "Accept": "application/json",
            },
        })
            .then(async (response) => {
                const data = await response.json().catch(() => ({}));
                if (response.ok && data.success) {
                    const isAlready = data.already_subscribed;
                    setFeedback(data.message || "Thank you for subscribing!", isAlready ? "info" : "success");
                    if (!isAlready && input) {
                        input.value = "";
                    }
                    if (typeof window.gtag === "function") {
                        window.gtag("event", "newsletter_subscribe", {
                            event_category: "engagement",
                            event_label: form.querySelector('[name="source"]')?.value || "website",
                        });
                    }
                } else {
                    const errorMsg = data.message || "Something went wrong. Please check your email and try again.";
                    setFeedback(errorMsg, "error");
                }
            })
            .catch(() => {
                setFeedback("Network connection error. Please try again later.", "error");
            })
            .finally(() => {
                if (btn) btn.disabled = false;
                if (btnText) btnText.style.display = "inline";
                if (btnLoading) btnLoading.style.display = "none";
            });
    });

    /* ---------- GA4 / DataLayer Custom Events ---------- */
    document.addEventListener("click", (e) => {
        const target = e.target.closest("[data-event]");
        if (target) {
            const eventName = target.getAttribute("data-event");
            const eventLabel = target.getAttribute("data-event-label") || target.innerText.trim();
            if (typeof window.gtag === "function") {
                window.gtag("event", eventName, {
                    event_category: "open_source_community",
                    event_label: eventLabel,
                });
            }
            if (window.dataLayer && Array.isArray(window.dataLayer)) {
                window.dataLayer.push({
                    event: eventName,
                    event_label: eventLabel,
                });
            }
        }
    });

    // Refresh triggers once page is fully loaded — double-rAF for post-preloader settle
    window.addEventListener("load", () => {
        refreshScrollTriggers();
        // iOS address-bar collapse changes viewport height — refresh after 400ms
        setTimeout(refreshScrollTriggers, 400);
    });
    // Handle bfcache / back-forward restore where preloader may be cached
    window.addEventListener("pageshow", () => {
        unlockScroll();
        refreshScrollTriggers();
    });

    /* =========================================================================
       MARVEL INTERACTIVE IMMERSION ENGINE
       1. Comic SFX Action Burst on clicks
       2. Jarvis Live Telemetry Typewriter
       3. Floating Arc Reactor FAB
       ========================================================================= */
    (function initMarvelImmersion() {
        // 1. Comic Action Burst on Button / Card clicks
        const burstWords = [
            "⚡ KABOOM!",
            "🚀 ASSEMBLED!",
            "💥 3000 WATTS!",
            "🛡️ IRONCLAD!",
            "🔥 UNLOCKED!",
            "⚡ JARVIS READY!",
            "✨ PRODUCTION GRADE!"
        ];

        document.addEventListener("click", function(e) {
            const target = e.target.closest(".btn--marvel, .btn--stark, .btn--solid, .store-card, [data-add-cart], .concentric-arc-reactor");
            if (!target) return;

            const burst = document.createElement("div");
            burst.className = "comic-action-burst";
            const randomWord = burstWords[Math.floor(Math.random() * burstWords.length)];
            burst.textContent = randomWord;

            const x = e.clientX || (target.getBoundingClientRect().left + target.offsetWidth / 2);
            const y = e.clientY || (target.getBoundingClientRect().top + target.offsetHeight / 2);

            burst.style.left = x + "px";
            burst.style.top = y + "px";

            document.body.appendChild(burst);
            setTimeout(() => {
                if (burst.parentNode) burst.parentNode.removeChild(burst);
            }, 900);
        });

        // 2. Jarvis Live Telemetry Ticker
        const tickerEl = document.getElementById("jarvis-ticker-text");
        if (tickerEl) {
            const telemetryLogs = [
                "14 Autonomous Agent Swarms Active [100% ONLINE]",
                "DPDP Sovereign Architecture: Gujarat Command Lab",
                "Enterprise Latency: P95 < 740ms [NOMINAL]",
                "Arc Core Output @ 100% [READY TO SHIP]",
                "Universal MCP Bridges Connected: LangGraph + n8n",
                "Comics Code AI Authority: 100% Production Code"
            ];
            let logIdx = 0;
            let charIdx = 0;
            let isDeleting = false;

            function typeTelemetry() {
                const currentText = telemetryLogs[logIdx];
                if (isDeleting) {
                    tickerEl.textContent = currentText.substring(0, charIdx - 1);
                    charIdx--;
                } else {
                    tickerEl.textContent = currentText.substring(0, charIdx + 1);
                    charIdx++;
                }

                let typingSpeed = isDeleting ? 25 : 55;

                if (!isDeleting && charIdx === currentText.length) {
                    typingSpeed = 2600; // Pause at end of text
                    isDeleting = true;
                } else if (isDeleting && charIdx === 0) {
                    isDeleting = false;
                    logIdx = (logIdx + 1) % telemetryLogs.length;
                    typingSpeed = 400; // Pause before typing next
                }

                setTimeout(typeTelemetry, typingSpeed);
            }
            setTimeout(typeTelemetry, 1200);
        }
    })();

    // =========================================================================
    // STOREFRONT INTERACTIVE SEARCH & SORT (/products)
    // =========================================================================
    (function initStoreFilter() {
        const grid = document.getElementById("store-product-grid");
        const searchInput = document.getElementById("store-search-input");
        const sortSelect = document.getElementById("store-sort-select");
        const emptyState = document.getElementById("store-empty-state");
        const resetBtn = document.getElementById("store-reset-filter");
        if (!grid) return;

        const cards = Array.from(grid.querySelectorAll("[data-product-card]"));

        function applyFilterAndSort() {
            const q = (searchInput?.value || "").trim().toLowerCase();
            const sortBy = sortSelect?.value || "featured";
            const currency = document.documentElement.getAttribute("data-store-currency") || "INR";

            const sorted = [...cards].sort((a, b) => {
                if (sortBy === "price-asc" || sortBy === "price-desc") {
                    const attr = currency === "USD" ? "data-price-usd" : "data-price-inr";
                    const pa = parseFloat(a.getAttribute(attr) || "0");
                    const pb = parseFloat(b.getAttribute(attr) || "0");
                    return sortBy === "price-asc" ? pa - pb : pb - pa;
                }
                const fa = parseInt(a.getAttribute("data-featured") || "0", 10);
                const fb = parseInt(b.getAttribute("data-featured") || "0", 10);
                return fb - fa;
            });

            let visibleCount = 0;
            sorted.forEach((card) => {
                const haystack = card.getAttribute("data-title") || "";
                const matches = !q || haystack.includes(q);
                card.style.display = matches ? "" : "none";
                if (matches) visibleCount++;
                grid.appendChild(card);
            });

            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? "block" : "none";
            }
        }

        if (searchInput) searchInput.addEventListener("input", applyFilterAndSort);
        if (sortSelect) sortSelect.addEventListener("change", applyFilterAndSort);
        if (resetBtn) {
            resetBtn.addEventListener("click", () => {
                if (searchInput) searchInput.value = "";
                if (sortSelect) sortSelect.value = "featured";
                applyFilterAndSort();
            });
        }
    })();
})();
