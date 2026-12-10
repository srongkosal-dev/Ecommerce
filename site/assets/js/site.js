const brandsToggle = document.querySelector(".brands-toggle");
const brandsDropdown = document.querySelector("#brands-dropdown");

function setBrandsOpen(isOpen) {
    if (!brandsToggle || !brandsDropdown) return;

    brandsToggle.setAttribute("aria-expanded", String(isOpen));
    brandsDropdown.hidden = !isOpen;
}

brandsToggle?.addEventListener("click", () => {
    setBrandsOpen(brandsToggle.getAttribute("aria-expanded") !== "true");
});

document.addEventListener("click", (event) => {
    if (
        brandsToggle &&
        brandsDropdown &&
        !event.target.closest(".brands-menu")
    ) {
        setBrandsOpen(false);
    }
});

document.addEventListener("keydown", (event) => {
    if (
        event.key === "Escape" &&
        brandsToggle?.getAttribute("aria-expanded") === "true"
    ) {
        setBrandsOpen(false);
        brandsToggle.focus();
    }
});

document.querySelectorAll("[data-wishlist]").forEach((button) => {
    button.addEventListener("click", () => {
        const isSaved = button.getAttribute("aria-pressed") !== "true";
        const productName =
            button
                .getAttribute("aria-label")
                ?.replace(/^Add /, "")
                .replace(/ to wishlist$/, "") ?? "item";

        button.setAttribute("aria-pressed", String(isSaved));
        button.setAttribute(
            "aria-label",
            `${isSaved ? "Remove" : "Add"} ${productName} ${isSaved ? "from" : "to"} wishlist`,
        );
        button.querySelector("span").textContent = isSaved ? "♥" : "♡";
    });
});

document.querySelectorAll("[data-best-seller-carousel]").forEach((carousel) => {
    const track = carousel.querySelector("[data-carousel-track]");
    const previous = carousel.querySelector("[data-carousel-prev]");
    const next = carousel.querySelector("[data-carousel-next]");

    if (!track || !previous || !next) return;

    const cards = Array.from(track.querySelectorAll(".best-seller-card"));
    if (cards.length === 0) return;

    function updateCarouselControls() {
        const maxScroll = track.scrollWidth - track.clientWidth;
        previous.hidden = track.scrollLeft <= 2;
        next.hidden = maxScroll <= 2 || track.scrollLeft >= maxScroll - 2;
    }

    function scrollByCard(direction) {
        const gap = Number.parseFloat(getComputedStyle(track).columnGap) || 0;
        track.scrollBy({
            left: direction * (cards[0].getBoundingClientRect().width + gap),
            behavior: "smooth",
        });
    }

    previous.addEventListener("click", () => scrollByCard(-1));
    next.addEventListener("click", () => scrollByCard(1));
    track.addEventListener("scroll", updateCarouselControls, { passive: true });
    window.addEventListener("resize", updateCarouselControls);
    updateCarouselControls();
});

document.querySelectorAll("[data-team-carousel]").forEach((carousel) => {
    const track = carousel.querySelector("[data-carousel-track]");
    const previous = carousel.querySelector("[data-carousel-prev]");
    const next = carousel.querySelector("[data-carousel-next]");

    if (!track || !previous || !next) return;

    const cards = Array.from(track.querySelectorAll(".team-card"));
    if (cards.length === 0) return;

    function updateCarouselControls() {
        const maxScroll = track.scrollWidth - track.clientWidth;
        previous.hidden = track.scrollLeft <= 2;
        next.hidden = maxScroll <= 2 || track.scrollLeft >= maxScroll - 2;
    }

    function scrollByCard(direction) {
        const gap = Number.parseFloat(getComputedStyle(track).columnGap) || 0;
        track.scrollBy({
            left: direction * (cards[0].getBoundingClientRect().width + gap),
            behavior: "smooth",
        });
    }

    previous.addEventListener("click", () => scrollByCard(-1));
    next.addEventListener("click", () => scrollByCard(1));
    track.addEventListener("scroll", updateCarouselControls, { passive: true });
    window.addEventListener("resize", updateCarouselControls);
    updateCarouselControls();
});

const heroCarousel = document.querySelector("[data-hero-carousel]");

if (heroCarousel) {
    const slides = Array.from(heroCarousel.querySelectorAll("[data-hero-slide]"));
    const previous = heroCarousel.querySelector("[data-hero-prev]");
    const next = heroCarousel.querySelector("[data-hero-next]");
    const count = document.querySelector("[data-hero-count]");
    const caption = document.querySelector("[data-hero-caption]");
    const progress = document.querySelector(".hero-progress i");
    const toggle = document.querySelector("[data-hero-toggle]");
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
    let currentSlide = Math.max(0, slides.findIndex((slide) => slide.classList.contains("is-active")));
    let isPaused = reducedMotion.matches;
    let autoplayTimer;

    function showHeroSlide(index) {
        currentSlide = (index + slides.length) % slides.length;
        const activeImage = slides[currentSlide];
        heroCarousel.style.setProperty(
            "--hero-slide-background",
            `url("${activeImage.currentSrc || activeImage.src}")`,
        );
        slides.forEach((slide, slideIndex) => {
            const isActive = slideIndex === currentSlide;
            slide.classList.toggle("is-active", isActive);
            slide.setAttribute("aria-hidden", String(!isActive));
        });

        if (count) count.textContent = `${String(currentSlide + 1).padStart(2, "0")} / ${String(slides.length).padStart(2, "0")}`;
        if (caption) caption.textContent = slides[currentSlide].dataset.caption ?? "";
        if (progress) progress.style.width = `${((currentSlide + 1) / slides.length) * 100}%`;
    }

    function updateAutoplay() {
        window.clearInterval(autoplayTimer);
        if (!isPaused && !reducedMotion.matches && !document.hidden && slides.length > 1) {
            autoplayTimer = window.setInterval(() => showHeroSlide(currentSlide + 1), 5000);
        }

        if (toggle) {
            toggle.textContent = isPaused ? "PLAY" : "PAUSE";
            toggle.setAttribute("aria-label", `${isPaused ? "Play" : "Pause"} banner slideshow`);
        }
    }

    previous?.addEventListener("click", () => showHeroSlide(currentSlide - 1));
    next?.addEventListener("click", () => showHeroSlide(currentSlide + 1));
    toggle?.addEventListener("click", () => {
        isPaused = !isPaused;
        updateAutoplay();
    });
    reducedMotion.addEventListener("change", () => {
        isPaused = reducedMotion.matches;
        updateAutoplay();
    });
    document.addEventListener("visibilitychange", updateAutoplay);

    showHeroSlide(currentSlide);
    updateAutoplay();
}

const searchForm = document.querySelector(".search-form");
const searchInput = document.querySelector("#site-search");
const searchMessage = document.querySelector(".search-message");

searchForm?.addEventListener("submit", (event) => {
    event.preventDefault();
    searchMessage.textContent = searchInput.value.trim()
        ? "Search is a visual placeholder until a product catalog is connected."
        : "Enter a product name to search.";
});

const newsletterForm = document.querySelector("#newsletter-form");
const newsletterEmail = document.querySelector("#newsletter-email");
const newsletterMessage = document.querySelector("#newsletter-message");

newsletterForm?.addEventListener("submit", (event) => {
    event.preventDefault();
    newsletterMessage.classList.remove("is-success");

    if (!newsletterEmail.value.trim()) {
        newsletterMessage.textContent = "Please enter your email address.";
        newsletterEmail.focus();
        return;
    }

    if (!newsletterEmail.validity.valid) {
        newsletterMessage.textContent = "Please enter a valid email address.";
        newsletterEmail.focus();
        return;
    }

    newsletterMessage.textContent =
        "Thanks! This demo does not send or save your email.";
    newsletterMessage.classList.add("is-success");
    newsletterForm.reset();
});

const categoryUi = document.querySelector("[data-category-ui]");

if (categoryUi) {
    const filterForm = categoryUi.querySelector("[data-ui-filter-form]");
    const productGrid = categoryUi.querySelector("[data-product-grid]");
    const productCards = Array.from(categoryUi.querySelectorAll("[data-product-card]"));
    const minPriceInput = categoryUi.querySelector("[data-min-price]");
    const maxPriceInput = categoryUi.querySelector("[data-max-price]");
    const sortInput = categoryUi.querySelector("[data-sort-products]");
    const countLabel = categoryUi.querySelector("[data-visible-count]");
    const emptyState = categoryUi.querySelector("[data-empty-state]");
    const loadMoreButton = categoryUi.querySelector("[data-load-more]");
    const endOfList = categoryUi.querySelector("[data-end-of-list]");
    const pageSize = 4;
    let visibleLimit = pageSize;

    function updateCatalog() {
        const minPrice = minPriceInput.value.trim() === "" ? null : Number(minPriceInput.value);
        const maxPrice = maxPriceInput.value.trim() === "" ? null : Number(maxPriceInput.value);
        const selectedFilters = Array.from(filterForm.querySelectorAll("[data-filter-key]"))
            .map((input) => [input.dataset.filterKey, input.value])
            .filter(([, value]) => value !== "");

        const matches = productCards.filter((card) => {
            const price = Number(card.dataset.price);
            if (minPrice !== null && price < minPrice) return false;
            if (maxPrice !== null && price > maxPrice) return false;

            return selectedFilters.every(([key, value]) => card.getAttribute(`data-filter-${key}`) === value);
        });

        if (sortInput.value === "price-asc") {
            matches.sort((a, b) => Number(a.dataset.price) - Number(b.dataset.price));
        } else if (sortInput.value === "price-desc") {
            matches.sort((a, b) => Number(b.dataset.price) - Number(a.dataset.price));
        } else if (sortInput.value === "name") {
            matches.sort((a, b) => a.dataset.name.localeCompare(b.dataset.name));
        }

        productCards.forEach((card) => { card.hidden = true; });
        matches.forEach((card, index) => {
            productGrid.append(card);
            card.hidden = index >= visibleLimit;
        });

        countLabel.textContent = String(matches.length);
        emptyState.hidden = matches.length > 0;
        loadMoreButton.hidden = matches.length <= visibleLimit;
        endOfList.hidden = matches.length === 0 || matches.length > visibleLimit;
    }

    filterForm.addEventListener("submit", (event) => {
        event.preventDefault();
        visibleLimit = pageSize;
        updateCatalog();
    });

    filterForm.addEventListener("change", () => {
        visibleLimit = pageSize;
        updateCatalog();
    });

    loadMoreButton.addEventListener("click", () => {
        visibleLimit += pageSize;
        updateCatalog();
    });

    filterForm.addEventListener("reset", () => {
        window.setTimeout(() => {
            visibleLimit = pageSize;
            updateCatalog();
        }, 0);
    });

    categoryUi.querySelector("[data-empty-reset]").addEventListener("click", () => filterForm.reset());
    updateCatalog();
}

const cartStorageKey = "spotshop.cart.v1";

function readCart() {
    try {
        const saved = JSON.parse(localStorage.getItem(cartStorageKey) ?? "[]");
        return Array.isArray(saved) ? saved : [];
    } catch {
        return [];
    }
}

let cartItems = readCart();

function saveCart(items) {
    try {
        localStorage.setItem(cartStorageKey, JSON.stringify(items));
        cartItems = items;
        updateCartLinks();
        return true;
    } catch {
        return false;
    }
}

function formatCartPrice(amount) {
    return `$${Number(amount || 0).toFixed(2)}`;
}

function updateCartLinks() {
    const itemCount = cartItems.reduce((count, item) => count + Number(item.quantity || 0), 0);

    document.querySelectorAll(".cart-link").forEach((link) => {
        let badge = link.querySelector(".cart-count-badge");
        if (!badge) {
            badge = document.createElement("span");
            badge.className = "cart-count-badge";
            link.append(badge);
        }

        badge.textContent = String(itemCount);
        badge.hidden = itemCount === 0;
        link.setAttribute("aria-label", `Shopping bag, ${itemCount} ${itemCount === 1 ? "item" : "items"}`);
    });
}

function addCardToCart(button) {
    const card = button.closest("[data-product-card], .product-card");
    if (!card) return;

    const name = card.dataset.name || card.querySelector("h3")?.textContent.trim();
    const priceText = card.dataset.price || card.querySelector(".price-line strong, .best-seller-price strong")?.textContent;
    const price = Number(String(priceText ?? "").replace(/[^0-9.]/g, ""));
    if (!name || !Number.isFinite(price)) return;

    const category = document.querySelector(".category-intro h1")?.textContent.trim() ||
        (card.closest("#new-arrivals") ? "New Arrivals" : "Best Sellers");
    const brand = card.dataset.brand || card.querySelector(".product-kicker")?.textContent.split("/")[0].trim() || "SpotShop";
    const imageSource = card.querySelector(".product-card-image")?.getAttribute("src") ||
        document.querySelector(".category-intro-image img")?.getAttribute("src") || "";
    const image = imageSource.replace(/^(\.\.\/)+/, "");
    const id = `${category}-${name}`.toLowerCase().replace(/[^a-z0-9]+/g, "-");
    const existing = cartItems.find((item) => item.id === id);
    const updated = existing
        ? cartItems.map((item) => item.id === id ? { ...item, quantity: item.quantity + 1 } : item)
        : [...cartItems, { id, name, price, brand, category, image, quantity: 1 }];

    const message = card.querySelector("[data-add-message]");
    if (saveCart(updated)) {
        button.textContent = "ADDED TO CART";
        button.setAttribute("aria-pressed", "true");
        if (message) message.textContent = `${name} added. View your cart from the bag icon.`;
        window.setTimeout(() => {
            button.textContent = button.hasAttribute("data-demo-add") ? "ADD TO CART" : "ADD TO BAG";
            button.setAttribute("aria-pressed", "false");
        }, 1400);
    } else if (message) {
        message.textContent = "Cart storage is unavailable in this browser context. Open the site on a local web server to save cart items.";
    }
}

document.querySelectorAll(".product-card:not([data-product-card])").forEach((card) => {
    const details = card.querySelector(".product-details");
    if (!details) return;

    const button = document.createElement("button");
    button.className = "button button-red home-add-button";
    button.type = "button";
    button.dataset.cartQuickAdd = "";
    button.setAttribute("aria-pressed", "false");
    button.textContent = "ADD TO BAG";
    details.append(button);
});

document.addEventListener("click", (event) => {
    const button = event.target.closest("[data-demo-add], [data-cart-quick-add]");
    if (button) addCardToCart(button);

    const quantityButton = event.target.closest("[data-cart-quantity]");
    if (quantityButton) {
        const itemId = quantityButton.dataset.cartId;
        const change = Number(quantityButton.dataset.cartQuantity);
        const nextItems = cartItems
            .map((item) => item.id === itemId ? { ...item, quantity: item.quantity + change } : item)
            .filter((item) => item.quantity > 0);
        saveCart(nextItems);
        renderCartPage();
    }

    const removeButton = event.target.closest("[data-cart-remove]");
    if (removeButton) {
        saveCart(cartItems.filter((item) => item.id !== removeButton.dataset.cartId));
        renderCartPage();
    }
});

function renderCartPage() {
    const cartPage = document.querySelector("[data-cart-page]");
    if (!cartPage) return;

    const list = cartPage.querySelector("[data-cart-items]");
    const content = cartPage.querySelector("[data-cart-content]");
    const empty = cartPage.querySelector("[data-cart-empty]");
    const feedback = cartPage.querySelector("[data-cart-feedback]");
    const quantity = cartItems.reduce((count, item) => count + Number(item.quantity || 0), 0);
    const subtotal = cartItems.reduce((sum, item) => sum + Number(item.price) * Number(item.quantity), 0);

    list.replaceChildren();
    content.hidden = cartItems.length === 0;
    empty.hidden = cartItems.length > 0;
    cartPage.querySelector("[data-cart-total-count]").textContent = String(quantity);
    cartPage.querySelector("[data-cart-subtotal]").textContent = formatCartPrice(subtotal);
    if (feedback) feedback.textContent = "";

    cartItems.forEach((item) => {
        const row = document.createElement("article");
        row.className = "cart-item";

        const imageFrame = document.createElement("div");
        imageFrame.className = "cart-item-image";
        if (item.image) {
            const image = document.createElement("img");
            image.src = item.image;
            image.alt = item.name;
            image.loading = "lazy";
            imageFrame.append(image);
        }

        const details = document.createElement("div");
        details.className = "cart-item-details";
        const title = document.createElement("h2");
        title.textContent = item.name;
        const meta = document.createElement("p");
        meta.textContent = `${item.brand} · ${item.category} · Demo item`;
        const price = document.createElement("strong");
        price.textContent = formatCartPrice(item.price);
        details.append(title, meta, price);

        const controls = document.createElement("div");
        controls.className = "cart-item-controls";
        const decrement = document.createElement("button");
        decrement.type = "button";
        decrement.dataset.cartQuantity = "-1";
        decrement.dataset.cartId = item.id;
        decrement.setAttribute("aria-label", `Remove one ${item.name}`);
        decrement.textContent = "−";
        const count = document.createElement("span");
        count.textContent = String(item.quantity);
        const increment = document.createElement("button");
        increment.type = "button";
        increment.dataset.cartQuantity = "1";
        increment.dataset.cartId = item.id;
        increment.setAttribute("aria-label", `Add one ${item.name}`);
        increment.textContent = "+";
        const remove = document.createElement("button");
        remove.type = "button";
        remove.className = "cart-item-remove";
        remove.dataset.cartRemove = "";
        remove.dataset.cartId = item.id;
        remove.textContent = "Remove";
        controls.append(decrement, count, increment, remove);

        const lineTotal = document.createElement("strong");
        lineTotal.className = "cart-item-total";
        lineTotal.textContent = formatCartPrice(item.price * item.quantity);
        row.append(imageFrame, details, controls, lineTotal);
        list.append(row);
    });
}

updateCartLinks();
renderCartPage();

document.querySelector("[data-cart-clear]")?.addEventListener("click", () => {
    saveCart([]);
    renderCartPage();
});

document.querySelector("[data-cart-checkout]")?.addEventListener("click", () => {
    const feedback = document.querySelector("[data-cart-feedback]");
    if (feedback) feedback.textContent = "Checkout is a frontend demo. No order or payment was created.";
});

window.addEventListener("storage", (event) => {
    if (event.key === cartStorageKey) {
        cartItems = readCart();
        updateCartLinks();
        renderCartPage();
    }
});
