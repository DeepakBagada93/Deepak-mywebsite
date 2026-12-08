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
    const $ = (sel, ctx) => (ctx || document).querySelector(sel);
    const $$ = (sel, ctx) => Array.from((ctx || document).querySelectorAll(sel));

    /* ---------- Ensure scroll is always unlocked & preloader hidden ---------- */
    unlockScroll();
    const preloaderEl = $("#preloader");
    if (preloaderEl) {
        preloaderEl.classList.add("is-hidden");
        preloaderEl.style.display = "none";
    }

    /* ---------- GSAP Choreography, Scroll Reveals, Store Motion & Counters ---------- */
    const revealEls = $$("[data-reveal]");
    const skillLines = $$(".skill__line span");
    const countEls = $$("[data-count]");
    const hasGSAP = typeof window.gsap !== "undefined";

    if (hasGSAP) {
        if (typeof window.ScrollTrigger !== "undefined") gsap.registerPlugin(window.ScrollTrigger);
        if (typeof window.Flip !== "undefined") gsap.registerPlugin(window.Flip);
        if (typeof window.ScrollToPlugin !== "undefined") gsap.registerPlugin(window.ScrollToPlugin);
    }

    if (prefersReduced || !hasGSAP) {
        revealEls.forEach((el) => {
            el.style.opacity = "1";
            el.style.transform = "none";
        });
        skillLines.forEach((line) => {
            line.style.width = line.style.getPropertyValue("--level").trim();
        });
        countEls.forEach((el) => {
            el.textContent = el.dataset.count || "0";
        });
    } else {
        document.documentElement.classList.add("js");

        /* 1. Top Editorial Scroll Progress Bar */
        if (typeof window.ScrollTrigger !== "undefined") {
            const progressBar = document.createElement("div");
            progressBar.className = "ep-scroll-progress";
            progressBar.setAttribute("aria-hidden", "true");
            document.body.appendChild(progressBar);
            gsap.to(progressBar, {
                scaleX: 1,
                ease: "none",
                scrollTrigger: {
                    trigger: document.documentElement,
                    start: "top top",
                    end: "bottom bottom",
                    scrub: 0.25,
                },
            });
        }

        /* 2. Homepage Hero Entrance Choreography */
        const heroSection = $(".ep-hero");
        if (heroSection) {
            const heroTl = gsap.timeline({ defaults: { ease: "power3.out", duration: 0.75 } });
            const heroEyebrow = $(".ep-eyebrow", heroSection);
            const heroTitle = $(".ep-hero__title", heroSection);
            const heroLede = $(".ep-hero__lede", heroSection);
            const heroActions = $$(".ep-hero__actions > *", heroSection);
            const heroMetrics = $$(".ep-hero__metrics > div", heroSection);
            const portraitCard = $(".ep-portrait-card", heroSection);

            if (heroEyebrow) heroTl.from(heroEyebrow, { y: 16, opacity: 0, duration: 0.55 });
            if (heroTitle) heroTl.from(heroTitle, { y: 28, opacity: 0, duration: 0.8 }, "-=0.35");
            if (heroLede) heroTl.from(heroLede, { y: 20, opacity: 0, duration: 0.65 }, "-=0.5");
            if (heroActions.length) heroTl.from(heroActions, { y: 16, opacity: 0, stagger: 0.08, duration: 0.55 }, "-=0.45");
            if (heroMetrics.length) heroTl.from(heroMetrics, { y: 18, opacity: 0, stagger: 0.08, duration: 0.55 }, "-=0.4");
            if (portraitCard) heroTl.from(portraitCard, { y: 28, scale: 0.96, opacity: 0, duration: 0.85 }, 0.15);

            // Subtle 3D cursor tilt on desktop portrait card
            if (portraitCard && window.matchMedia("(pointer: fine)").matches) {
                const rotX = gsap.quickTo(portraitCard, "rotateX", { duration: 0.45, ease: "power2.out" });
                const rotY = gsap.quickTo(portraitCard, "rotateY", { duration: 0.45, ease: "power2.out" });
                gsap.set(portraitCard, { transformPerspective: 900, transformStyle: "preserve-3d" });

                portraitCard.addEventListener("mousemove", (e) => {
                    const rect = portraitCard.getBoundingClientRect();
                    const nx = (e.clientX - rect.left) / rect.width - 0.5;
                    const ny = (e.clientY - rect.top) / rect.height - 0.5;
                    rotY(nx * 6);
                    rotX(-ny * 6);
                });
                portraitCard.addEventListener("mouseleave", () => {
                    rotX(0);
                    rotY(0);
                });
            }
        }

        /* 3. Dual-Funnel Cards */
        const funnelCards = $$(".ep-funnel-card");
        if (funnelCards.length && typeof window.ScrollTrigger !== "undefined") {
            gsap.from(funnelCards, {
                y: 28,
                opacity: 0,
                duration: 0.7,
                stagger: 0.12,
                ease: "power3.out",
                clearProps: "transform",
                scrollTrigger: {
                    trigger: ".ep-funnel-grid",
                    start: "top 86%",
                    once: true,
                },
            });
        }

        /* 4. Storefront Header & Flagship Spotlight */
        const storeSection = $("#store");
        if (storeSection) {
            const storeHeadItems = $$(".ep-section-head > div > *", storeSection);
            const spotlight = $(".ep-spotlight", storeSection);
            const filterBar = $("#store-filter-bar", storeSection);
            const storeTl = gsap.timeline({ defaults: { ease: "power3.out" } });

            if (storeHeadItems.length) {
                storeTl.from(storeHeadItems, { y: 20, opacity: 0, stagger: 0.08, duration: 0.65 });
            }
            if (spotlight) {
                storeTl.from(spotlight, { y: 26, scale: 0.985, opacity: 0, duration: 0.75 }, "-=0.35");
            }
            if (filterBar) {
                storeTl.from(filterBar, { y: 14, opacity: 0, duration: 0.5 }, "-=0.4");
            }
        }

        /* 5. Product Detail Page Entrance */
        const storeDetail = $(".store-detail");
        if (storeDetail) {
            const detailTl = gsap.timeline({ defaults: { ease: "power3.out" } });
            const headEls = $$(".store-detail__crumb, .store-detail__head > *", storeDetail);
            const heroVisual = $(".store-detail__hero-visual", storeDetail);
            const buyBox = $(".store-buybox", storeDetail);

            if (headEls.length) detailTl.from(headEls, { y: 18, opacity: 0, stagger: 0.06, duration: 0.6 });
            if (heroVisual) detailTl.from(heroVisual, { y: 24, scale: 0.98, opacity: 0, duration: 0.75 }, "-=0.35");
            if (buyBox) detailTl.from(buyBox, { y: 24, opacity: 0, duration: 0.7 }, 0.2);
        }

        /* 6. Interactive Radial Spotlight on Product Cards & Flagship Bundle */
        if (window.matchMedia("(pointer: fine)").matches) {
            $$(".ep-product-card, .ep-spotlight").forEach((card) => {
                card.addEventListener("mousemove", (e) => {
                    const rect = card.getBoundingClientRect();
                    card.style.setProperty("--mx", `${e.clientX - rect.left}px`);
                    card.style.setProperty("--my", `${e.clientY - rect.top}px`);
                });
            });
        }

        /* 7. Product Grid Staggered Scroll Reveals */
        if (typeof window.ScrollTrigger !== "undefined") {
            const productCards = $$(".ep-product-grid .ep-product-card");
            if (productCards.length) {
                gsap.set(productCards, { y: 26, opacity: 0 });
                ScrollTrigger.batch(productCards, {
                    start: "top 88%",
                    once: true,
                    onEnter: (batch) => {
                        gsap.to(batch, {
                            y: 0,
                            opacity: 1,
                            duration: 0.65,
                            stagger: 0.07,
                            ease: "power3.out",
                            clearProps: "transform",
                        });
                    },
                });
            }

            /* 8. Section Rules Draw-In */
            $$(".section__rule").forEach((rule) => {
                gsap.from(rule, {
                    scaleX: 0,
                    transformOrigin: "left center",
                    duration: 0.85,
                    ease: "power3.inOut",
                    scrollTrigger: {
                        trigger: rule,
                        start: "top 90%",
                        once: true,
                    },
                });
            });

            /* 9. Editorial [data-reveal] Batching */
            const scrollRevealEls = revealEls.filter((el) => !el.closest(".hero, .ep-hero, .masthead, .store-detail__hero-visual"));
            revealEls.forEach((el) => {
                if (el.closest(".hero, .ep-hero, .masthead")) {
                    el.style.opacity = "1";
                }
            });
            if (scrollRevealEls.length) {
                gsap.set(scrollRevealEls, { y: 24, opacity: 0 });
                ScrollTrigger.batch(scrollRevealEls, {
                    start: "top 88%",
                    once: true,
                    onEnter: (batch) => {
                        gsap.to(batch, {
                            y: 0,
                            opacity: 1,
                            duration: 0.65,
                            stagger: 0.08,
                            ease: "power3.out",
                            clearProps: "transform",
                        });
                    },
                });
            }

            /* 10. Skill Progress Bars */
            skillLines.forEach((line) => {
                const targetWidth = line.style.getPropertyValue("--level").trim();
                gsap.fromTo(
                    line,
                    { width: "0%" },
                    {
                        width: targetWidth,
                        duration: 1.05,
                        ease: "power3.out",
                        scrollTrigger: {
                            trigger: line,
                            start: "top 90%",
                            once: true,
                        },
                    }
                );
            });

            /* 11. Stat Counters */
            countEls.forEach((el) => {
                const target = parseInt(el.dataset.count, 10) || 0;
                const counter = { val: 0 };
                gsap.to(counter, {
                    val: target,
                    duration: 1.35,
                    ease: "power2.out",
                    scrollTrigger: {
                        trigger: el,
                        start: "top 88%",
                        once: true,
                    },
                    onUpdate: () => {
                        el.textContent = String(Math.round(counter.val));
                    },
                });
            });
        }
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

    /* ---------- Desktop Resources Dropdown (Library, Blueprints, Repos, Stack) ---------- */
    const resourcesTrigger = $("#resources-trigger");
    const resourcesPopover = $("#resources-popover");
    const resourcesNavItem = $("#resources-nav-item");

    if (resourcesTrigger && resourcesPopover) {
        const openResources = () => {
            if (window.innerWidth <= 1024) return;
            if (toolsPopover && toolsPopover.classList.contains("is-active")) {
                toolsPopover.classList.remove("is-active");
                if (toolsTrigger) {
                    toolsTrigger.classList.remove("is-active");
                    toolsTrigger.setAttribute("aria-expanded", "false");
                }
            }
            resourcesPopover.classList.add("is-active");
            resourcesTrigger.classList.add("is-active");
            resourcesTrigger.setAttribute("aria-expanded", "true");
        };

        const closeResources = () => {
            resourcesPopover.classList.remove("is-active");
            resourcesTrigger.classList.remove("is-active");
            resourcesTrigger.setAttribute("aria-expanded", "false");
        };

        resourcesTrigger.addEventListener("click", (e) => {
            e.preventDefault();
            e.stopPropagation();
            if (resourcesPopover.classList.contains("is-active")) {
                closeResources();
            } else {
                openResources();
            }
        });

        document.addEventListener("click", (e) => {
            if (!resourcesPopover.contains(e.target) && !resourcesTrigger.contains(e.target)) {
                closeResources();
            }
        });

        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape" && resourcesPopover.classList.contains("is-active")) {
                closeResources();
            }
        });

        resourcesPopover.addEventListener("click", (e) => {
            if (e.target.closest("a")) {
                closeResources();
            }
        });

        if (resourcesNavItem && window.matchMedia("(pointer: fine)").matches) {
            let resTimer;
            resourcesNavItem.addEventListener("mouseenter", () => {
                if (window.innerWidth > 1024) {
                    clearTimeout(resTimer);
                    openResources();
                }
            });
            resourcesNavItem.addEventListener("mouseleave", () => {
                if (window.innerWidth > 1024) {
                    resTimer = setTimeout(closeResources, 180);
                }
            });
            resourcesPopover.addEventListener("mouseenter", () => {
                clearTimeout(resTimer);
            });
            resourcesPopover.addEventListener("mouseleave", () => {
                if (window.innerWidth > 1024) {
                    resTimer = setTimeout(closeResources, 180);
                }
            });
        }

        window.addEventListener("resize", () => {
            if (window.innerWidth <= 1024 && resourcesPopover.classList.contains("is-active")) {
                closeResources();
            }
        });
    }

    /* ---------- Magnetic Buttons (GSAP quickTo on Desktop) ---------- */
    if (!prefersReduced && hasGSAP && window.matchMedia("(pointer: fine)").matches) {
        $$(".btn, .btn-ep-accent, .btn-ep-primary, .btn-ep-secondary, .ep-floating-consult").forEach((btn) => {
            const xTo = gsap.quickTo(btn, "x", { duration: 0.35, ease: "power3.out" });
            const yTo = gsap.quickTo(btn, "y", { duration: 0.35, ease: "power3.out" });

            btn.addEventListener("mousemove", (e) => {
                const r = btn.getBoundingClientRect();
                const x = (e.clientX - (r.left + r.width / 2)) * 0.14;
                const y = (e.clientY - (r.top + r.height / 2)) * 0.18;
                xTo(x);
                yTo(y);
            });
            btn.addEventListener("mouseleave", () => {
                gsap.to(btn, { x: 0, y: 0, duration: 0.55, ease: "elastic.out(1, 0.45)" });
            });
            btn.addEventListener("mousedown", () => {
                gsap.to(btn, { scale: 0.97, duration: 0.12, ease: "power2.out" });
            });
            btn.addEventListener("mouseup", () => {
                gsap.to(btn, { scale: 1, duration: 0.25, ease: "back.out(2)" });
            });
        });
    }

    /* ---------- Smooth Anchor Scrolling (GSAP ScrollToPlugin) ---------- */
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
                    if (hasGSAP && typeof window.ScrollToPlugin !== "undefined" && !prefersReduced) {
                        gsap.to(window, {
                            duration: 0.85,
                            scrollTo: { y: targetEl, offsetY: 84 },
                            ease: "power3.inOut",
                        });
                    } else {
                        targetEl.scrollIntoView({ behavior: "smooth", block: "start" });
                    }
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

    // Handle bfcache / back-forward restore where preloader may be cached
    window.addEventListener("pageshow", () => {
        unlockScroll();
    });

    // =========================================================================
    // CART ADD TACTILE FEEDBACK (GSAP Spring Pulse)
    // =========================================================================
    document.addEventListener("click", (e) => {
        const addBtn = e.target.closest("[data-add-cart]");
        if (!addBtn || !hasGSAP || prefersReduced) return;

        gsap.fromTo(
            addBtn,
            { scale: 0.94 },
            { scale: 1, duration: 0.38, ease: "back.out(2.5)" }
        );

        const cartFab = document.getElementById("cart-fab");
        const cartCount = document.getElementById("cart-count");
        if (cartFab && cartFab.style.display !== "none") {
            gsap.fromTo(
                cartFab,
                { scale: 1 },
                { scale: 1.08, duration: 0.18, yoyo: true, repeat: 1, ease: "power2.out" }
            );
        }
        if (cartCount) {
            gsap.fromTo(
                cartCount,
                { scale: 1.4 },
                { scale: 1, duration: 0.4, ease: "back.out(2.5)" }
            );
        }
    });

    // =========================================================================
    // STOREFRONT INTERACTIVE SEARCH & SORT (/products) WITH GSAP FLIP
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

            const canFlip = hasGSAP && typeof window.Flip !== "undefined" && !prefersReduced;
            const state = canFlip ? window.Flip.getState(cards) : null;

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
                if (matches) {
                    card.style.opacity = "1";
                    visibleCount++;
                }
                grid.appendChild(card);
            });

            if (canFlip && state) {
                window.Flip.from(state, {
                    duration: 0.42,
                    ease: "power2.inOut",
                    stagger: 0.025,
                    absolute: true,
                    nested: true,
                    onEnter: (els) =>
                        gsap.fromTo(
                            els,
                            { opacity: 0, scale: 0.94 },
                            { opacity: 1, scale: 1, duration: 0.32, ease: "power2.out" }
                        ),
                    onLeave: (els) =>
                        gsap.to(els, { opacity: 0, scale: 0.94, duration: 0.22, ease: "power2.in" }),
                });
            }

            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? "block" : "none";
                if (visibleCount === 0 && hasGSAP && !prefersReduced) {
                    gsap.fromTo(emptyState, { y: 10, opacity: 0 }, { y: 0, opacity: 1, duration: 0.35 });
                }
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
