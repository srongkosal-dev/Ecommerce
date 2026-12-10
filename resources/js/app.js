import "./bootstrap";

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
