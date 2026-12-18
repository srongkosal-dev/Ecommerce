// Storefront motion. Styles are in resources/css/motion.css.
// Nothing here is needed to shop: without it the page is simply still.
const still = window.matchMedia("(prefers-reduced-motion: reduce)");
export const motionOff = () => still.matches;

const all = (selector, root = document) =>
    Array.from(root.querySelectorAll(selector));
const wait = (ms) => new Promise((done) => setTimeout(done, ms));

/* ---------- Small helpers ---------- */
/** Adds a class so its animation plays again, then removes it. */
export function replay(element, className, duration) {
    if (!element) return;
    element.classList.remove(className);
    void element.offsetWidth;
    element.classList.add(className);
    if (duration)
        setTimeout(() => element.classList.remove(className), duration);
}

/** Gives each item its place in line, used for staggered delays. */
export const numberItems = (root, selector) =>
    all(selector, root).forEach((el, i) =>
        el.style.setProperty("--i", Math.min(i, 8)),
    );

/** Slides a removed row away before the list is drawn again. */
export async function collapse(row) {
    if (!row || motionOff()) return;
    row.style.overflow = "hidden";
    const away = { opacity: 0, transform: "translateX(48px)" };
    const animation = row.animate(
        [
            { height: `${row.offsetHeight}px`, opacity: 1 },
            { ...away, offset: 0.6 },
            { ...away, height: 0, paddingBlock: 0 },
        ],
        { duration: 320, easing: "ease-out", fill: "forwards" },
    );
    await Promise.race([animation.finished.catch(() => {}), wait(500)]);
}

/* ---------- Photo flies to the bag like a lofted pass ---------- */
export async function flyToBag(photo) {
    const bag = document.querySelector(".bag-button");
    if (motionOff() || !photo || !bag) return;
    const from = photo.getBoundingClientRect();
    const to = bag.getBoundingClientRect();
    const onScreen = from.bottom > 0 && from.top < window.innerHeight;
    if (!from.width || !to.width || !onScreen) return;

    const size = Math.min(from.width, from.height, 180);
    const x = from.left + from.width / 2 - size / 2;
    const y = from.top + from.height / 2 - size / 2;
    const dx = to.left + to.width / 2 - (x + size / 2);
    const dy = to.top + to.height / 2 - (y + size / 2);

    const holder = document.createElement("div");
    holder.className = "flying-photo";
    holder.style.cssText = `left:${x}px;top:${y}px;width:${size}px;height:${size}px`;
    const image = new Image();
    image.alt = "";
    image.src = photo.currentSrc || photo.src;
    holder.append(image);
    document.body.append(holder);

    // Steady sideways, slowing upwards: together the two make a curve.
    const timing = { duration: 650, fill: "forwards" };
    holder.animate({ transform: ["none", `translateX(${dx}px)`] }, timing);
    const flight = image.animate(
        [
            { transform: "none", borderRadius: "12px", easing: "ease-out" },
            {
                transform: `translateY(${dy * 0.85}px) scale(.45) rotate(160deg)`,
                borderRadius: "50%",
                offset: 0.6,
                easing: "ease-in",
            },
            {
                transform: `translateY(${dy}px) scale(.1) rotate(300deg)`,
                borderRadius: "50%",
                opacity: 0.7,
            },
        ],
        timing,
    );
    // Hidden tabs pause animations, so never wait for one for long.
    await Promise.race([flight.finished.catch(() => {}), wait(900)]);
    holder.remove();
}

/* ---------- Hero headline: one box per word ---------- */
if (!motionOff()) {
    all(".hero-slide h1, .hero-slide h2").forEach((heading) => {
        const words = heading.textContent.trim().split(/\s+/);
        heading.replaceChildren(
            ...words.flatMap((text, i) => {
                const box = document.createElement("span");
                const word = document.createElement("span");
                box.className = "word";
                word.textContent = text;
                word.style.setProperty("--i", i);
                box.append(word);
                return i ? [" ", box] : [box];
            }),
        );
        heading.classList.add("is-split");
    });
}

/* ---------- Reveal blocks as they scroll into view ---------- */
if (!motionOff() && "IntersectionObserver" in window) {
    const groups = new Map(); // watched element → the blocks it reveals
    const observer = new IntersectionObserver(
        (entries) =>
            entries.forEach(({ isIntersecting, target }) => {
                if (!isIntersecting) return;
                observer.unobserve(target);
                groups.get(target).forEach((block) => {
                    block.classList.add("is-in");
                    // Clean up so hover effects work normally afterwards.
                    setTimeout(
                        () => block.classList.remove("reveal", "is-in"),
                        2000,
                    );
                });
            }),
        { rootMargin: "0px 0px -8% 0px" },
    );

    all(
        ".section-head, .category-tile, .product-card, .promo, .team-tile, .quote-card, .perk",
    ).forEach((block) => {
        // Only hide what is still below the screen, so nothing visible blinks.
        if (block.getBoundingClientRect().top < window.innerHeight) return;
        const index = Array.from(block.parentElement.children).indexOf(block);
        // Sideways lists reveal together, so swiping never shows empty gaps.
        const sideways = block.closest(".rail-track, .category-tiles");
        const watched = sideways || block;
        block.style.setProperty(
            "--i",
            sideways ? Math.min(index, 7) : index % 4,
        );
        block.classList.add("reveal");
        if (!groups.has(watched)) {
            groups.set(watched, []);
            observer.observe(watched);
        }
        groups.get(watched).push(block);
    });
}

/* ---------- Product photo grows from the card into the product page ---------- */
let clickedCard = null;
document.addEventListener("click", (e) => {
    clickedCard = e.target.closest(".product-card");
});
window.addEventListener("pageswap", (e) => {
    const url = e.activation?.entry?.url;
    const link = clickedCard?.querySelector(".card-image");
    const photo = link?.querySelector("img:not(.is-placeholder)");
    if (!e.viewTransition || !url || !photo) return;
    if (new URL(url).pathname !== new URL(link.href).pathname) return;

    // Only one photo on the page may carry the name.
    const current = document.querySelector(".gallery-track figure img");
    if (current) current.style.viewTransitionName = "none";
    photo.style.viewTransitionName = "product-photo";
    e.viewTransition.finished.finally(() => {
        photo.style.viewTransitionName = "";
        if (current) current.style.viewTransitionName = "";
    });
});

/* ---------- Order confirmed: ribbons in the shop colours, once per order ---------- */
const success = document.querySelector(".page-success .success-icon");
const seenKey = `ribbons:${location.pathname}`;
if (success && !motionOff() && !sessionStorage.getItem(seenKey)) {
    sessionStorage.setItem(seenKey, "1");
    const colours = ["var(--accent)", "var(--blue)", "var(--ink)"];
    for (let i = 0; i < 42; i++) {
        const ribbon = document.createElement("i");
        ribbon.className = "ribbon";
        ribbon.style.left = `${Math.random() * 100}vw`;
        ribbon.style.background = colours[i % colours.length];
        document.body.append(ribbon);
        const drift = Math.random() * 160 - 80;
        const turn = 360 + Math.random() * 540;
        ribbon
            .animate(
                {
                    transform: [
                        "translateY(0) skewX(-14deg)",
                        `translate(${drift}px, 110vh) rotate(${turn}deg) skewX(-14deg)`,
                    ],
                    opacity: [1, 1, 0],
                },
                {
                    duration: 1800 + Math.random() * 1400,
                    delay: Math.random() * 500,
                    easing: "cubic-bezier(.3,.2,.6,1)",
                },
            )
            .finished.catch(() => {})
            .finally(() => ribbon.remove());
    }
}
