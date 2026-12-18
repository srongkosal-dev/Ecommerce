// KHQR payment page: countdown, automatic confirmation and "save image".
const page = document.querySelector("[data-pay]");

if (page) {
    const find = (selector) => page.querySelector(selector);
    const statusText = find("[data-pay-status] span");
    const endsAt = performance.now() + Number(page.dataset.seconds) * 1000;
    const openedAt = performance.now();
    let state = page.dataset.state;

    const say = (message) => {
        if (statusText && statusText.textContent !== message)
            statusText.textContent = message;
    };

    const showExpired = () => {
        state = "expired";
        page.querySelectorAll(
            "[data-khqr], .pay-timer, [data-save-qr], .pay-card > form",
        ).forEach((el) => (el.hidden = true));
        find("[data-expired]").hidden = false;
        say("Still checking for a payment you already sent…");
    };

    const tick = () => {
        if (state !== "waiting") return;
        const left = Math.max(0, Math.round((endsAt - performance.now()) / 1000));
        const minutes = String(Math.floor(left / 60)).padStart(2, "0");
        find("[data-timer]").textContent =
            `${minutes}:${String(left % 60).padStart(2, "0")}`;
        if (left === 0) showExpired();
    };

    const check = async () => {
        try {
            const response = await fetch(page.dataset.statusUrl, {
                headers: { Accept: "application/json" },
            });
            if ([401, 404].includes(response.status)) return window.location.reload();
            if (!response.ok) throw new Error();
            const data = await response.json();
            if (data.redirect) {
                say(data.state === "paid" ? "Payment received. Thank you!" : "This order was cancelled.");
                window.location.replace(data.redirect);
                return;
            }
            if (data.state === "review" && state !== "review")
                return window.location.reload();
            if (data.state === "expired" && state === "waiting") showExpired();
            if (state === "waiting")
                say(
                    data.delayed
                        ? "The bank is slow to answer. If you already paid, keep this page open."
                        : data.note || "Waiting for your payment…",
                );
        } catch {
            say("No connection. We will keep trying…");
        }
        schedule();
    };

    // Every 4 seconds at first, slower for pages left open a long time.
    const schedule = () => {
        const minutesOpen = (performance.now() - openedAt) / 60000;
        setTimeout(check, minutesOpen < 20 ? 4000 : 30000);
    };

    if (state === "expired") say("Still checking for a payment you already sent…");
    if (state === "waiting") {
        tick();
        setInterval(tick, 1000);
    }
    schedule();

    // Phones often pause timers while the bank app is open.
    document.addEventListener("visibilitychange", () => {
        if (!document.hidden) tick();
    });

    find("[data-save-qr]")?.addEventListener("click", () => {
        const svg = new XMLSerializer().serializeToString(find(".khqr-code svg"));
        const image = new Image();
        image.onload = () => {
            const canvas = document.createElement("canvas");
            canvas.width = 800;
            canvas.height = 1040;
            const ctx = canvas.getContext("2d");
            ctx.fillStyle = "#fff";
            ctx.fillRect(0, 0, 800, 1040);
            ctx.fillStyle = "#e1232e";
            ctx.fillRect(0, 0, 800, 100);
            ctx.textAlign = "center";
            ctx.fillStyle = "#fff";
            ctx.font = "bold 48px sans-serif";
            ctx.fillText("KHQR", 400, 67);
            ctx.fillStyle = "#171717";
            ctx.font = "32px sans-serif";
            ctx.fillText(find("[data-khqr-shop]").textContent, 400, 165);
            ctx.font = "bold 60px sans-serif";
            ctx.fillText(find("[data-khqr-amount]").textContent, 400, 238);
            ctx.drawImage(image, 30, 280, 740, 740);
            const link = document.createElement("a");
            link.download = page.dataset.file;
            link.href = canvas.toDataURL("image/png");
            link.click();
        };
        image.src = `data:image/svg+xml;charset=utf-8,${encodeURIComponent(svg)}`;
    });
}
