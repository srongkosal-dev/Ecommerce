import "./bootstrap";
import { collapse, flyToBag, motionOff, numberItems, replay } from "./motion";

const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) =>
    Array.from(root.querySelectorAll(selector));

/* ---------- Toast ---------- */
const toast = $("[data-toast]");
let toastTimer;
function showToast(message, isError = false) {
    if (!toast || !message) return;
    toast.textContent = message;
    toast.classList.toggle("is-error", isError);
    toast.hidden = false;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => (toast.hidden = true), 3200);
}

/* ---------- Requests ---------- */
async function request(url, { method = "GET", body } = {}) {
    const options = {
        method: method === "GET" ? "GET" : "POST",
        headers: {
            Accept: "application/json",
            "X-Requested-With": "XMLHttpRequest",
            "X-CSRF-TOKEN": csrf,
        },
    };
    if (method !== "GET") {
        const data = body instanceof FormData ? body : new FormData();
        if (!["GET", "POST"].includes(method)) data.set("_method", method);
        if (body && !(body instanceof FormData))
            Object.entries(body).forEach(([k, v]) => data.set(k, v));
        options.body = data;
    }
    const response = await fetch(url, options);
    if (response.status === 401) {
        window.location.href = "/login";
        return null;
    }
    if (response.status === 419) {
        window.location.reload();
        return null;
    }
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
        const first = data.errors ? Object.values(data.errors)[0]?.[0] : null;
        throw new Error(
            first || data.message || "Something went wrong. Please try again.",
        );
    }
    return data;
}

/* ---------- Flash ---------- */
$$("[data-flash]").forEach((flash) => {
    $("[data-flash-close]", flash)?.addEventListener("click", () =>
        flash.remove(),
    );
    if (flash.classList.contains("flash-success"))
        setTimeout(() => flash.remove(), 6000);
});

/* ---------- Announcement bar ---------- */
const announcement = $("[data-announcement]");
if (announcement) {
    const items = $$(".announcement-track p", announcement);
    let current = 0;
    if (items.length > 1) {
        setInterval(() => {
            const leaving = items[current];
            leaving.classList.remove("is-active");
            leaving.classList.add("is-leaving");
            setTimeout(() => leaving.classList.remove("is-leaving"), 500);
            current = (current + 1) % items.length;
            items[current].classList.add("is-active");
        }, 4500);
    }
}

/* ---------- Header shadow ---------- */
const header = $("[data-header]");
if (header) {
    const onScroll = () =>
        header.classList.toggle("is-scrolled", window.scrollY > 8);
    onScroll();
    window.addEventListener("scroll", onScroll, { passive: true });
}

/* ---------- Dropdowns ---------- */
const dropdowns = $$("[data-dropdown]");
function closeDropdowns(except) {
    dropdowns.forEach((d) => {
        if (d === except) return;
        $("[data-dropdown-toggle]", d)?.setAttribute("aria-expanded", "false");
        const menu = $("[data-dropdown-menu]", d);
        if (menu) menu.hidden = true;
    });
}
dropdowns.forEach((d) => {
    const toggle = $("[data-dropdown-toggle]", d);
    toggle?.addEventListener("click", () => {
        const open = toggle.getAttribute("aria-expanded") !== "true";
        closeDropdowns(d);
        toggle.setAttribute("aria-expanded", String(open));
        $("[data-dropdown-menu]", d).hidden = !open;
    });
});
document.addEventListener("click", (e) => {
    if (!e.target.closest("[data-dropdown]")) closeDropdowns();
});

/* ---------- Drawers (bag, mobile menu, filters) ---------- */
const backdrop = $("[data-drawer-backdrop]");
let openDrawer = null;
let lastFocus = null;

function showDrawer(drawer) {
    if (!drawer) return;
    if (openDrawer && openDrawer !== drawer) hideDrawer(false);
    lastFocus = document.activeElement;
    openDrawer = drawer;
    drawer.classList.add("is-open");
    drawer.setAttribute("aria-hidden", "false");
    numberItems(drawer, ".drawer-line");
    numberItems(drawer, ".mobile-nav > :not(form)");
    replay(drawer, "is-entering", 1200);
    if (backdrop) backdrop.hidden = false;
    document.body.classList.add("is-locked");
    setTimeout(() => $("[data-drawer-close], button, a", drawer)?.focus(), 50);
}
function hideDrawer(restoreFocus = true) {
    if (!openDrawer) return;
    openDrawer.classList.remove("is-open");
    openDrawer.setAttribute("aria-hidden", "true");
    openDrawer = null;
    if (backdrop) backdrop.hidden = true;
    document.body.classList.remove("is-locked");
    if (restoreFocus) lastFocus?.focus?.();
}
backdrop?.addEventListener("click", () => hideDrawer());
document.addEventListener("click", (e) => {
    if (e.target.closest("[data-drawer-close]")) hideDrawer();
});
document.addEventListener("keydown", (e) => {
    if (e.key !== "Escape") return;
    closeDropdowns();
    closeSearch();
    hideDrawer();
});

/* ---------- Cart drawer ---------- */
const cartDrawer = $('[data-drawer="cart"]');
const cartBody = $("[data-cart-drawer-body]");
const onCartPage = document.body.classList.contains("page-cart");

function setCartCount(count) {
    $$("[data-cart-count]").forEach((badge) => {
        badge.textContent = String(count);
        badge.hidden = count === 0;
        badge.classList.remove("is-bump");
        void badge.offsetWidth;
        badge.classList.add("is-bump");
    });
    $$("[data-cart-link]").forEach((link) =>
        link.setAttribute(
            "aria-label",
            `Shopping bag, ${count} ${count === 1 ? "item" : "items"}`,
        ),
    );
    $$("[data-cart-count-text]").forEach(
        (el) => (el.textContent = count ? `(${count})` : ""),
    );
}
function renderDrawer(data) {
    if (!data) return;
    if (cartBody && data.drawer !== undefined) {
        const before = $(".progress span", cartBody)?.style.width || "0%";
        cartBody.innerHTML = data.drawer;
        numberItems(cartBody, ".drawer-line");
        // Let the free-delivery bar grow from where it was.
        const bar = $(".progress span", cartBody);
        if (bar) {
            const after = bar.style.width;
            bar.style.width = before;
            void bar.offsetWidth;
            bar.style.width = after;
        }
    }
    if (data.count !== undefined) setCartCount(data.count);
}
async function loadDrawer() {
    if (!cartDrawer) return;
    try {
        renderDrawer(await request(cartDrawer.dataset.cartDrawerUrl));
    } catch (error) {
        showToast(error.message, true);
    }
}
$$("[data-drawer-open]").forEach((trigger) =>
    trigger.addEventListener("click", (e) => {
        const name = trigger.dataset.drawerOpen;
        if (name === "cart" && onCartPage) return; // already on the bag page
        const drawer = $(`[data-drawer="${name}"]`);
        if (!drawer) return;
        e.preventDefault();
        showDrawer(drawer);
        if (name === "cart") loadDrawer();
    }),
);

cartBody?.addEventListener("click", async (e) => {
    const step = e.target.closest("[data-step]");
    const remove = e.target.closest("[data-cart-remove]");
    if (!step && !remove) return;
    try {
        if (step) {
            const box = step.closest("[data-cart-qty]");
            const qty =
                parseInt($("span", box).textContent, 10) +
                parseInt(step.dataset.step, 10);
            box.classList.add("is-busy");
            renderDrawer(
                await request(box.dataset.url, {
                    method: "PATCH",
                    body: { quantity: Math.max(0, qty) },
                }),
            );
        } else {
            const [data] = await Promise.all([
                request(remove.dataset.url, { method: "DELETE" }),
                collapse(remove.closest("li")),
            ]);
            renderDrawer(data);
            showToast(data?.message);
        }
    } catch (error) {
        showToast(error.message, true);
        loadDrawer();
    }
});

/* ---------- Add to bag ---------- */
// The photo that belongs to this form: the card's, or the one open in the gallery.
function photoFor(form) {
    const card = form.closest(".card-media");
    if (card) return $(".card-image img", card);
    const track = $(".gallery-track");
    if (!track) return null;
    const open = Math.round(track.scrollLeft / track.clientWidth) || 0;
    return $$("figure img", track)[open];
}

document.addEventListener("submit", async (e) => {
    const form = e.target.closest("[data-add-to-cart]");
    if (!form) return;
    const submitter = e.submitter;

    // Product page: make sure a size is picked first.
    const picker = $("[data-size-picker]", form);
    if (picker && !$("input:checked", picker)) {
        e.preventDefault();
        replay(picker, "has-error");
        $("[data-size-error]", form).hidden = false;
        picker.scrollIntoView({ behavior: "smooth", block: "center" });
        showToast("Please choose a size.", true);
        return;
    }
    if (submitter?.hasAttribute("data-no-ajax")) return; // Buy now goes straight to checkout
    e.preventDefault();

    const button = submitter || $('button[type="submit"]', form);
    const label = button.innerHTML;
    button.disabled = true;
    try {
        const data = await request(form.action, {
            method: "POST",
            body: new FormData(form, submitter),
        });
        if (!data) return;
        if (onCartPage) {
            window.location.reload();
            return;
        }
        await flyToBag(photoFor(form));
        renderDrawer(data);
        if (cartDrawer) showDrawer(cartDrawer);
        else showToast(data.message);
    } catch (error) {
        showToast(error.message, true);
    } finally {
        button.innerHTML = label;
        button.disabled = false;
    }
});

/* ---------- Wishlist hearts ---------- */
document.addEventListener("submit", async (e) => {
    const form = e.target.closest("[data-wishlist-form]");
    if (!form) return;
    e.preventDefault();
    const button = e.submitter || $("button", form);
    try {
        const data = await request(form.action, {
            method: "POST",
            body: new FormData(form),
        });
        if (!data) return;
        button.setAttribute("aria-pressed", String(data.saved));
        if (data.saved) replay(button, "is-burst", 600);
        const label = button.getAttribute("aria-label") || "";
        if (label)
            button.setAttribute(
                "aria-label",
                data.saved
                    ? label.replace(
                          /^Add (.*) to wishlist$/,
                          "Remove $1 from wishlist",
                      )
                    : label.replace(
                          /^Remove (.*) from wishlist$/,
                          "Add $1 to wishlist",
                      ),
            );
        const text = $("[data-wish-text]", form);
        if (text) text.textContent = data.saved ? "Saved" : "Save";
        showToast(data.message);
        if (!data.saved && form.closest("[data-wishlist-page]"))
            form.closest("[data-product-card]")?.remove();
    } catch (error) {
        showToast(error.message, true);
    }
});

/* ---------- Search suggestions ---------- */
const search = $("[data-search]");
const searchInput = $("[data-search-input]");
const searchPanel = $("[data-search-panel]");
let searchTimer;
let searchController;
const escapeHtml = (s) =>
    String(s ?? "").replace(
        /[&<>"']/g,
        (c) =>
            ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;",
            })[c],
    );

function closeSearch() {
    if (searchPanel) searchPanel.hidden = true;
    search?.classList.remove("is-open");
}
$("[data-search-open]")?.addEventListener("click", () => {
    search.classList.add("is-open");
    searchInput.focus();
});
$("[data-search-close]")?.addEventListener("click", closeSearch);
document.addEventListener("click", (e) => {
    if (
        search &&
        !e.target.closest("[data-search]") &&
        !e.target.closest("[data-search-open]")
    ) {
        searchPanel.hidden = true;
        if (!searchInput.value) search.classList.remove("is-open");
    }
});
searchInput?.addEventListener("input", () => {
    clearTimeout(searchTimer);
    const q = searchInput.value.trim();
    if (q.length < 2) {
        searchPanel.hidden = true;
        return;
    }
    searchTimer = setTimeout(async () => {
        searchController?.abort();
        searchController = new AbortController();
        try {
            const res = await fetch(
                `/search/suggest?q=${encodeURIComponent(q)}`,
                {
                    headers: { Accept: "application/json" },
                    signal: searchController.signal,
                },
            );
            const data = await res.json();
            let html = "";
            if (data.categories?.length) {
                html += `<div class="search-group"><h4>Categories &amp; teams</h4><div class="search-chips">${data.categories.map((c) => `<a class="chip" href="${escapeHtml(c.url)}">${escapeHtml(c.name)}</a>`).join("")}</div></div>`;
            }
            if (data.products?.length) {
                html += `<div class="search-group"><h4>Products</h4>${data.products
                    .map(
                        (p) =>
                            `<a class="search-item" href="${escapeHtml(p.url)}"><img src="${escapeHtml(p.image)}" alt=""><div><strong>${escapeHtml(p.name)}</strong><small>${escapeHtml(p.meta)}</small></div><b>${escapeHtml(p.price)}</b></a>`,
                    )
                    .join(
                        "",
                    )}</div><a class="search-all" href="${escapeHtml(data.all)}">See all results for “${escapeHtml(q)}” →</a>`;
            }
            searchPanel.innerHTML =
                html ||
                `<p class="search-empty">No products match “${escapeHtml(q)}”. Try a team, brand or category.</p>`;
            searchPanel.hidden = false;
        } catch (error) {
            if (error.name !== "AbortError") searchPanel.hidden = true;
        }
    }, 220);
});
searchInput?.addEventListener("keydown", (e) => {
    if (!["ArrowDown", "ArrowUp"].includes(e.key) || searchPanel.hidden) return;
    const links = $$("a", searchPanel);
    if (!links.length) return;
    e.preventDefault();
    links[e.key === "ArrowDown" ? 0 : links.length - 1].focus();
});
searchPanel?.addEventListener("keydown", (e) => {
    if (!["ArrowDown", "ArrowUp"].includes(e.key)) return;
    e.preventDefault();
    const links = $$("a", searchPanel);
    const i =
        links.indexOf(document.activeElement) +
        (e.key === "ArrowDown" ? 1 : -1);
    if (i < 0) searchInput.focus();
    else links[Math.min(i, links.length - 1)].focus();
});

/* ---------- Product rails ---------- */
$$("[data-rail]").forEach((rail) => {
    const track = $(".rail-track", rail);
    const prev = $("[data-rail-prev]", rail.parentElement);
    const next = $("[data-rail-next]", rail.parentElement);
    const update = () => {
        if (prev) prev.disabled = track.scrollLeft < 8;
        if (next)
            next.disabled =
                track.scrollLeft + track.clientWidth >= track.scrollWidth - 8;
    };
    prev?.addEventListener("click", () =>
        track.scrollBy({ left: -track.clientWidth * 0.9 }),
    );
    next?.addEventListener("click", () =>
        track.scrollBy({ left: track.clientWidth * 0.9 }),
    );
    track.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    update();
});

/* ---------- Hero slider ---------- */
$$("[data-hero]").forEach((hero) => {
    const slides = $$(".hero-slide", hero);
    const dots = $$(".hero-dots button", hero);
    if (slides.length < 2) return;
    const delay = 6000;
    hero.style.setProperty("--hero-delay", `${delay}ms`);
    const pause = $("[data-hero-pause]", hero);
    let stopped = motionOff(); // less motion: slides only change when asked
    let index = 0;
    let timer;
    let wipeTimer;
    const go = (i, back = false) => {
        const next = (i + slides.length) % slides.length;
        dots[index]?.classList.remove("is-active");
        if (next !== index) {
            slides.forEach((s) => s.classList.remove("is-leaving"));
            slides[index].classList.remove("is-active");
            slides[index].classList.add("is-leaving");
            slides[index].setAttribute("aria-hidden", "true");
            index = next;
            slides[index].classList.add("is-active");
            slides[index].setAttribute("aria-hidden", "false");
            hero.classList.add("has-moved");
            hero.classList.toggle("is-back", back);
            replay(hero, "is-wiping");
            clearTimeout(wipeTimer);
            wipeTimer = setTimeout(() => {
                hero.classList.remove("is-wiping");
                slides.forEach((s) => s.classList.remove("is-leaving"));
            }, 1050);
        }
        const dot = dots[index];
        if (dot) {
            dot.classList.remove("is-active");
            void dot.offsetWidth;
            dot.classList.add("is-active");
        }
        restart();
    };
    const restart = () => {
        clearTimeout(timer);
        if (!stopped && !hero.classList.contains("is-paused"))
            timer = setTimeout(() => go(index + 1), delay);
    };
    const showPause = () => {
        hero.classList.toggle("is-stopped", stopped);
        pause?.setAttribute(
            "aria-label",
            stopped ? "Play slideshow" : "Pause slideshow",
        );
    };
    pause?.addEventListener("click", () => {
        stopped = !stopped;
        showPause();
        restart();
    });
    showPause();
    dots.forEach((dot, i) =>
        dot.addEventListener("click", () => go(i, i < index)),
    );
    $("[data-hero-prev]", hero)?.addEventListener("click", () =>
        go(index - 1, true),
    );
    $("[data-hero-next]", hero)?.addEventListener("click", () => go(index + 1));
    hero.addEventListener("mouseenter", () => {
        hero.classList.add("is-paused");
        clearTimeout(timer);
    });
    hero.addEventListener("mouseleave", () => {
        hero.classList.remove("is-paused");
        go(index);
    });
    let startX = null;
    hero.addEventListener(
        "touchstart",
        (e) => (startX = e.touches[0].clientX),
        { passive: true },
    );
    hero.addEventListener("touchend", (e) => {
        if (startX === null) return;
        const dx = e.changedTouches[0].clientX - startX;
        if (Math.abs(dx) > 50) go(index + (dx < 0 ? 1 : -1), dx > 0);
        startX = null;
    });
    restart();
});

/* ---------- Tabs (home: national / club teams) ---------- */
$$("[data-tabs]").forEach((tabs) => {
    const buttons = $$("[role=tab]", tabs);
    buttons.forEach((btn) =>
        btn.addEventListener("click", () => {
            buttons.forEach((b) => {
                b.setAttribute("aria-selected", String(b === btn));
                const panel = $(`#${b.getAttribute("aria-controls")}`);
                panel.hidden = b !== btn;
                if (b !== btn) return;
                numberItems(panel, ".team-tile");
                replay(panel, "is-switching", 1200);
            });
        }),
    );
});

/* ---------- Shop filters ---------- */
const filterForm = $("[data-filter-form]");
const filterPanel = $("[data-filters]");
if (filterForm) {
    const isDesktop = () => window.matchMedia("(min-width: 1000px)").matches;
    filterForm.addEventListener(
        "change",
        () => isDesktop() && filterForm.requestSubmit(),
    );
    $$("[data-sort]").forEach((select) =>
        select.addEventListener("change", () => filterForm.requestSubmit()),
    );
    $$("[data-filters-open]").forEach((btn) =>
        btn.addEventListener("click", () => {
            filterPanel.classList.add("is-open");
            if (backdrop) backdrop.hidden = false;
            document.body.classList.add("is-locked");
            openDrawer = filterPanel;
        }),
    );
}

/* ---------- Product gallery ---------- */
$$("[data-gallery]").forEach((gallery) => {
    const track = $(".gallery-track", gallery);
    const figures = $$("figure", track);
    const thumbs = $$("[data-thumb]", gallery);
    const dots = $$(".gallery-dots span", gallery);
    const current = () => Math.round(track.scrollLeft / track.clientWidth);
    const goTo = (i) =>
        track.scrollTo({
            left:
                track.clientWidth *
                Math.max(0, Math.min(i, figures.length - 1)),
        });
    const sync = () => {
        const i = current();
        thumbs.forEach((t, n) => t.classList.toggle("is-active", n === i));
        dots.forEach((d, n) => d.classList.toggle("is-active", n === i));
    };
    thumbs.forEach((t, i) => t.addEventListener("click", () => goTo(i)));
    $("[data-gallery-prev]", gallery)?.addEventListener("click", () =>
        goTo(current() - 1),
    );
    $("[data-gallery-next]", gallery)?.addEventListener("click", () =>
        goTo(current() + 1),
    );
    track.addEventListener("scroll", () => requestAnimationFrame(sync), {
        passive: true,
    });

    // Click to zoom on devices with a mouse.
    if (window.matchMedia("(hover: hover)").matches) {
        figures.forEach((fig) => {
            const img = $("img", fig);
            fig.addEventListener("click", () =>
                fig.classList.toggle("is-zoomed"),
            );
            fig.addEventListener("mousemove", (e) => {
                if (!fig.classList.contains("is-zoomed")) return;
                const r = fig.getBoundingClientRect();
                img.style.transformOrigin = `${((e.clientX - r.left) / r.width) * 100}% ${((e.clientY - r.top) / r.height) * 100}%`;
            });
            fig.addEventListener("mouseleave", () =>
                fig.classList.remove("is-zoomed"),
            );
        });
    }
});

/* ---------- Product page: sizes, quantity, sticky bar ---------- */
const buyForm = $("[data-buy-form]");
if (buyForm) {
    const picker = $("[data-size-picker]", buyForm);
    const hint = $("[data-size-hint]", buyForm);
    const stickyLabel = $("[data-sticky-size]");
    const qtyInput = $("[data-qty-input]", buyForm);
    const updateQtyLimit = (max) => {
        if (!qtyInput) return;
        qtyInput.max = max;
        if (parseInt(qtyInput.value, 10) > max) qtyInput.value = max;
    };
    picker?.addEventListener("change", (e) => {
        picker.classList.remove("has-error");
        $("[data-size-error]", buyForm).hidden = true;
        const stock = parseInt(e.target.dataset.stock, 10);
        const low = parseInt(picker.dataset.low, 10);
        if (hint)
            hint.textContent =
                stock <= low
                    ? `Only ${stock} left in size ${e.target.dataset.size} — order soon.`
                    : `Size ${e.target.dataset.size} is in stock.`;
        if (stickyLabel)
            stickyLabel.textContent = `Size ${e.target.dataset.size}`;
        updateQtyLimit(Math.min(10, stock));
    });
    $$("[data-qty-step]", buyForm).forEach((btn) =>
        btn.addEventListener("click", () => {
            const max = parseInt(qtyInput.max, 10) || 10;
            qtyInput.value = Math.max(
                1,
                Math.min(
                    max,
                    (parseInt(qtyInput.value, 10) || 1) +
                        parseInt(btn.dataset.qtyStep, 10),
                ),
            );
        }),
    );

    const sticky = $("[data-sticky-buy]");
    const mainButton = $("[data-main-buy]", buyForm);
    if (sticky && mainButton && "IntersectionObserver" in window) {
        new IntersectionObserver(([entry]) =>
            sticky.classList.toggle(
                "is-visible",
                !entry.isIntersecting && entry.boundingClientRect.top < 0,
            ),
        ).observe(mainButton);
        $("[data-sticky-add]", sticky)?.addEventListener("click", () => {
            if (picker && !$("input:checked", picker)) {
                picker.scrollIntoView({ behavior: "smooth", block: "center" });
                picker.classList.add("has-error");
                return;
            }
            buyForm.requestSubmit(mainButton);
        });
    }
}

/* ---------- Cart page quantity steppers ---------- */
$$("[data-qty-form]").forEach((form) => {
    const input = $("input[name=quantity]", form);
    $$("[data-qty-step]", form).forEach((btn) =>
        btn.addEventListener("click", () => {
            input.value = Math.max(
                0,
                Math.min(
                    parseInt(input.max, 10) || 10,
                    (parseInt(input.value, 10) || 1) +
                        parseInt(btn.dataset.qtyStep, 10),
                ),
            );
            form.requestSubmit();
        }),
    );
});

/* ---------- Checkout: live delivery fee ---------- */
const checkout = $("[data-checkout]");
if (checkout) {
    const money = (n) => `$${n.toFixed(2)}`;
    const base =
        parseFloat(checkout.dataset.subtotal) -
        parseFloat(checkout.dataset.discount);
    const freeOver = parseFloat(checkout.dataset.freeOver);
    const update = () => {
        const zone = $("input[name=shipping_zone]:checked", checkout);
        if (!zone) return;
        const fee =
            freeOver > 0 && base >= freeOver ? 0 : parseFloat(zone.dataset.fee);
        $$("[data-shipping]").forEach(
            (el) => (el.textContent = fee === 0 ? "Free" : money(fee)),
        );
        $$("[data-total]").forEach(
            (el) => (el.textContent = money(base + fee)),
        );
    };
    checkout.addEventListener("change", update);
    update();
    checkout.addEventListener("submit", () => {
        const btn = $("[data-place-order]", checkout);
        if (btn) {
            btn.disabled = true;
            btn.textContent = "Placing your order…";
        }
    });
}

/* ---------- Confirm prompts & password toggles ---------- */
document.addEventListener("submit", (e) => {
    const form = e.target.closest("[data-confirm]");
    if (form && !window.confirm(form.dataset.confirm)) e.preventDefault();
});
$$("[data-password-toggle]").forEach((btn) =>
    btn.addEventListener("click", () => {
        const input = btn.previousElementSibling;
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        btn.textContent = show ? "Hide" : "Show";
    }),
);

/* ---------- Star rating input label ---------- */
$$("[data-rating-input]").forEach((group) => {
    const out = $("[data-rating-label]", group.parentElement);
    const labels = ["", "Poor", "Fair", "Good", "Very good", "Excellent"];
    group.addEventListener(
        "change",
        (e) => out && (out.textContent = labels[e.target.value] || ""),
    );
});
