import "./bootstrap";

const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

/* ---------- Toast ---------- */
const toast = document.querySelector("[data-toast]");
let toastTimer;
function showToast(message, isError = false) {
    if (!toast) return;
    toast.textContent = message;
    toast.classList.toggle("is-error", isError);
    toast.hidden = false;
    window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(() => (toast.hidden = true), 3200);
}

/* ---------- Flash messages ---------- */
document.querySelectorAll("[data-flash]").forEach((flash) => {
    flash
        .querySelector("[data-flash-close]")
        ?.addEventListener("click", () => flash.remove());
    if (flash.classList.contains("flash-success")) {
        window.setTimeout(() => flash.remove(), 6000);
    }
});

/* ---------- Dropdown menus (Shop, Brands) ---------- */
const dropdowns = Array.from(document.querySelectorAll("[data-dropdown]"));
function closeDropdowns(except) {
    dropdowns.forEach((dropdown) => {
        if (dropdown === except) return;
        dropdown
            .querySelector("[data-dropdown-toggle]")
            ?.setAttribute("aria-expanded", "false");
        const menu = dropdown.querySelector("[data-dropdown-menu]");
        if (menu) menu.hidden = true;
    });
}
dropdowns.forEach((dropdown) => {
    const toggle = dropdown.querySelector("[data-dropdown-toggle]");
    const menu = dropdown.querySelector("[data-dropdown-menu]");
    toggle?.addEventListener("click", () => {
        const open = toggle.getAttribute("aria-expanded") !== "true";
        closeDropdowns(dropdown);
        toggle.setAttribute("aria-expanded", String(open));
        menu.hidden = !open;
    });
});
document.addEventListener("click", (event) => {
    if (!event.target.closest("[data-dropdown]")) closeDropdowns();
});
document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") closeDropdowns();
});

/* ---------- Cart badge ---------- */
function setCartCount(count) {
    document.querySelectorAll("[data-cart-count]").forEach((badge) => {
        badge.textContent = String(count);
        badge.hidden = count === 0;
    });
    document.querySelectorAll("[data-cart-link]").forEach((link) => {
        link.setAttribute(
            "aria-label",
            `Shopping bag, ${count} ${count === 1 ? "item" : "items"}`,
        );
    });
}

async function postForm(form, submitter) {
    const body = new FormData(form, submitter);
    const response = await fetch(form.action, {
        method: "POST",
        headers: {
            Accept: "application/json",
            "X-CSRF-TOKEN": csrf,
            "X-Requested-With": "XMLHttpRequest",
        },
        body,
    });
    if (response.status === 401) {
        window.location.href = "/login";
        return null;
    }
    const data = await response.json().catch(() => ({}));
    if (!response.ok) {
        const firstError = data.errors
            ? Object.values(data.errors)[0]?.[0]
            : null;
        throw new Error(
            firstError ||
                data.message ||
                "Something went wrong. Please try again.",
        );
    }
    return data;
}

/* ---------- Add to bag without a page reload ---------- */
document.addEventListener("submit", async (event) => {
    const form = event.target.closest("[data-add-to-cart]");
    if (!form) return;
    const submitter = event.submitter;
    if (submitter?.hasAttribute("data-no-ajax")) return; // "Buy now" goes straight to checkout
    event.preventDefault();

    const button = submitter || form.querySelector('button[type="submit"]');
    const label = button.innerHTML;
    button.disabled = true;
    try {
        const data = await postForm(form, submitter);
        if (!data) return;
        setCartCount(data.count);
        showToast(data.message);
        button.textContent = "ADDED ✓";
        window.setTimeout(() => {
            button.innerHTML = label;
            button.disabled = false;
        }, 1400);
    } catch (error) {
        showToast(error.message, true);
        button.innerHTML = label;
        button.disabled = false;
    }
});

/* ---------- Wishlist hearts ---------- */
document.addEventListener("submit", async (event) => {
    const form = event.target.closest("[data-wishlist-form]");
    if (!form) return;
    event.preventDefault();
    const button = form.querySelector("button");
    try {
        const data = await postForm(form);
        if (!data) return;
        const name = button
            .getAttribute("aria-label")
            .replace(/^(Add|Remove) /, "")
            .replace(/ (to|from) wishlist$/, "");
        button.setAttribute("aria-pressed", String(data.saved));
        button.setAttribute(
            "aria-label",
            `${data.saved ? "Remove" : "Add"} ${name} ${data.saved ? "from" : "to"} wishlist`,
        );
        const icon = button.querySelector("span");
        if (icon) icon.textContent = data.saved ? "♥" : "♡";
        const text = button.querySelector("em");
        if (text)
            text.textContent = data.saved
                ? "Saved to wishlist"
                : "Save to wishlist";
        showToast(data.message);
    } catch (error) {
        showToast(error.message, true);
    }
});

/* ---------- Horizontal carousels ---------- */
document.querySelectorAll("[data-carousel]").forEach((carousel) => {
    const track = carousel.querySelector("[data-carousel-track]");
    const previous = carousel.querySelector("[data-carousel-prev]");
    const next = carousel.querySelector("[data-carousel-next]");
    if (!track || !previous || !next || !track.firstElementChild) return;

    const update = () => {
        const maxScroll = track.scrollWidth - track.clientWidth;
        previous.hidden = track.scrollLeft <= 2;
        next.hidden = maxScroll <= 2 || track.scrollLeft >= maxScroll - 2;
    };
    const scrollByCard = (direction) => {
        const gap = Number.parseFloat(getComputedStyle(track).columnGap) || 0;
        track.scrollBy({
            left:
                direction *
                (track.firstElementChild.getBoundingClientRect().width + gap),
            behavior: "smooth",
        });
    };
    previous.addEventListener("click", () => scrollByCard(-1));
    next.addEventListener("click", () => scrollByCard(1));
    track.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    update();
});

/* ---------- Hero slideshow ---------- */
const heroCarousel = document.querySelector("[data-hero-carousel]");
if (heroCarousel) {
    const slides = Array.from(
        heroCarousel.querySelectorAll("[data-hero-slide]"),
    );
    const count = document.querySelector("[data-hero-count]");
    const caption = document.querySelector("[data-hero-caption]");
    const progress = document.querySelector(".hero-progress i");
    const toggle = document.querySelector("[data-hero-toggle]");
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    let current = 0;
    let paused = reducedMotion.matches;
    let timer;

    const show = (index) => {
        current = (index + slides.length) % slides.length;
        const active = slides[current];
        heroCarousel.style.setProperty(
            "--hero-slide-background",
            `url("${active.currentSrc || active.src}")`,
        );
        slides.forEach((slide, i) => {
            slide.classList.toggle("is-active", i === current);
            slide.setAttribute("aria-hidden", String(i !== current));
        });
        if (count)
            count.textContent = `${String(current + 1).padStart(2, "0")} / ${String(slides.length).padStart(2, "0")}`;
        if (caption) caption.textContent = active.dataset.caption ?? "";
        if (progress)
            progress.style.width = `${((current + 1) / slides.length) * 100}%`;
    };
    const autoplay = () => {
        window.clearInterval(timer);
        if (!paused && !document.hidden && slides.length > 1) {
            timer = window.setInterval(() => show(current + 1), 5000);
        }
        if (toggle) {
            toggle.textContent = paused ? "PLAY" : "PAUSE";
            toggle.setAttribute(
                "aria-label",
                `${paused ? "Play" : "Pause"} banner slideshow`,
            );
        }
    };

    heroCarousel
        .querySelector("[data-hero-prev]")
        ?.addEventListener("click", () => show(current - 1));
    heroCarousel
        .querySelector("[data-hero-next]")
        ?.addEventListener("click", () => show(current + 1));
    heroCarousel.addEventListener("click", (event) => {
        if (event.target.closest("button")) return;
        const link = slides[current]?.dataset.link;
        if (link) window.location.href = link;
    });
    toggle?.addEventListener("click", () => {
        paused = !paused;
        autoplay();
    });
    document.addEventListener("visibilitychange", autoplay);
    show(0);
    autoplay();
}

/* ---------- Shop filters: apply on change ---------- */
document.querySelectorAll("[data-auto-submit]").forEach((form) => {
    form.addEventListener("change", (event) => {
        if (event.target.matches("select, input[type=checkbox]"))
            form.requestSubmit();
    });
    form.addEventListener("submit", () => {
        // Keep URLs clean: drop empty fields.
        form.querySelectorAll("input, select").forEach((field) => {
            if (
                !field.value ||
                (field.name === "sort" && field.value === "featured")
            )
                field.disabled = true;
            if (field.type === "checkbox" && !field.checked)
                field.disabled = true;
        });
    });
});

/* ---------- Checkout: live delivery fee ---------- */
const checkout = document.querySelector("[data-checkout]");
if (checkout) {
    const subtotal = Number(checkout.dataset.subtotal);
    const discount = Number(checkout.dataset.discount);
    const freeOver = Number(checkout.dataset.freeOver);
    const money = (n) => `$${n.toFixed(2)}`;
    const recalc = () => {
        const zone = checkout.querySelector(
            'input[name="shipping_zone"]:checked',
        );
        if (!zone) return;
        const base = subtotal - discount;
        const fee = base >= freeOver ? 0 : Number(zone.dataset.fee);
        checkout
            .querySelectorAll("[data-shipping-amount]")
            .forEach((el) => (el.textContent = fee ? money(fee) : "FREE"));
        checkout
            .querySelectorAll("[data-total-amount]")
            .forEach((el) => (el.textContent = money(base + fee)));
    };
    checkout.addEventListener("change", (event) => {
        if (event.target.name === "shipping_zone") recalc();
    });
    checkout.addEventListener("submit", (event) => {
        const button = event.submitter;
        if (button) {
            window.setTimeout(() => {
                button.disabled = true;
                button.textContent = "PLACING ORDER…";
            }, 0);
        }
    });
    recalc();
}

/* ---------- Confirm destructive actions ---------- */
document.addEventListener("submit", (event) => {
    const message = event.target.dataset?.confirm;
    if (message && !window.confirm(message)) event.preventDefault();
});

// Admin: product sizes table (add / remove rows, presets, total stock).
document.querySelectorAll("[data-variants]").forEach((box) => {
    const rows = box.querySelector("[data-variant-rows]");
    const template = box.querySelector("[data-variant-template]");
    const plainStock = box.querySelector("[data-plain-stock]");
    const total = box.querySelector("[data-total-stock]");
    let index = rows.children.length + 100;

    const refresh = () => {
        const inputs = rows.querySelectorAll("input[type=number]");
        const has = rows.children.length > 0;
        plainStock.hidden = has;
        total.hidden = !has;
        total.querySelector("b").textContent = [...inputs].reduce(
            (sum, i) => sum + (parseInt(i.value, 10) || 0),
            0,
        );
    };
    const addRow = (size = "", stock = 10) => {
        const html = template.innerHTML.replaceAll("__i__", index++);
        rows.insertAdjacentHTML("beforeend", html);
        const row = rows.lastElementChild;
        row.querySelector("input:not([type=number])").value = size;
        row.querySelector("input[type=number]").value = stock;
        refresh();
        return row;
    };

    box.querySelector("[data-variant-add]").addEventListener("click", () =>
        addRow().querySelector("input").focus(),
    );
    box.querySelectorAll("[data-variant-preset]").forEach((btn) =>
        btn.addEventListener("click", () => {
            const existing = [
                ...rows.querySelectorAll("input:not([type=number])"),
            ].map((i) => i.value.trim());
            btn.dataset.variantPreset
                .split(",")
                .filter((s) => !existing.includes(s))
                .forEach((s) => addRow(s));
        }),
    );
    rows.addEventListener("click", (e) => {
        if (e.target.closest("[data-variant-remove]")) {
            e.target.closest("tr").remove();
            refresh();
        }
    });
    rows.addEventListener("input", refresh);
});
