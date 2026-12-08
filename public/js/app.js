(() => {
    const nav = document.querySelector(".site-nav");
    if (!nav) return;

    const toggler = nav.querySelector(".navbar-toggler-custom");
    const panel = nav.querySelector("#publicNavbar");
    const backdrop = nav.querySelector(".nav-backdrop");
    const mq = window.matchMedia("(max-width: 991.98px)");

    const setDropdown = (dd, open) => {
        dd.classList.toggle("is-open", open);
        dd.querySelector(".dropdown-toggle")?.setAttribute(
            "aria-expanded",
            open,
        );
    };

    const setOpen = (open) => {
        if (open) {
            // submenu otomatis terbuka kalau halaman aktif ada di Produk
            nav.querySelectorAll(".nav-item.dropdown").forEach((dd) =>
                setDropdown(dd, !!dd.querySelector(".dropdown-toggle.active")),
            );
        }
        panel.classList.toggle("is-open", open);
        backdrop.classList.toggle("is-open", open);
        toggler.classList.toggle("is-open", open);
        toggler.setAttribute("aria-expanded", open);
        document.body.style.overflow = open ? "hidden" : "";
    };

    toggler.addEventListener("click", () =>
        setOpen(!panel.classList.contains("is-open")),
    );
    backdrop.addEventListener("click", () => setOpen(false));
    nav.querySelector("[data-nav-close]")?.addEventListener("click", () =>
        setOpen(false),
    );
    document.addEventListener(
        "keydown",
        (e) => e.key === "Escape" && setOpen(false),
    );

    // Link biasa / item dropdown / tombol CTA menutup panel
    panel.addEventListener("click", (e) => {
        if (!mq.matches) return;
        if (
            e.target.closest(
                ".nav-link:not(.dropdown-toggle), .dropdown-item, .btn",
            )
        )
            setOpen(false);
    });

    // Di mobile, toggle Produk ditangani sendiri (bukan Bootstrap dropdown)
    nav.addEventListener(
        "click",
        (e) => {
            const t = e.target.closest(".dropdown-toggle");
            if (!t || !mq.matches) return;
            e.preventDefault();
            e.stopImmediatePropagation();
            const dd = t.closest(".dropdown");
            setDropdown(dd, !dd.classList.contains("is-open"));
        },
        true,
    );

    // Kembali ke desktop: reset semua
    mq.addEventListener("change", () => {
        setOpen(false);
        nav.querySelectorAll(".dropdown.is-open").forEach((dd) =>
            setDropdown(dd, false),
        );
    });
})();

const Lightbox = {
    el: () => document.getElementById("lightboxOverlay"),
    open(src) {
        const overlay = this.el();
        if (!overlay) return;
        document.getElementById("lightboxImg").src = src;
        overlay.classList.add("active");
        document.body.style.overflow = "hidden";
    },
    close() {
        this.el()?.classList.remove("active");
        document.body.style.overflow = "";
    },
};
document.addEventListener("click", (e) => {
    const trigger = e.target.closest("[data-lightbox]");
    if (trigger) {
        e.preventDefault();
        return Lightbox.open(trigger.dataset.lightbox);
    }
    if (
        e.target.closest(".lightbox-close") ||
        e.target.id === "lightboxOverlay"
    )
        Lightbox.close();
});
document.addEventListener(
    "keydown",
    (e) => e.key === "Escape" && Lightbox.close(),
);

function initSlider(wrap) {
    const track = wrap.querySelector(".slider-track");
    const prev = wrap.querySelector(".slider-nav-prev");
    const next = wrap.querySelector(".slider-nav-next");
    if (!track || !prev || !next) return;

    const update = () => {
        const canScroll = track.scrollWidth > track.clientWidth + 4;
        prev.classList.toggle("is-hidden", !canScroll || track.scrollLeft <= 4);
        next.classList.toggle(
            "is-hidden",
            !canScroll ||
                track.scrollLeft + track.clientWidth >= track.scrollWidth - 4,
        );
    };
    const step = (dir) => {
        const w = track.firstElementChild?.offsetWidth || 320;
        track.scrollBy({ left: dir * (w + 16) * 2, behavior: "smooth" });
    };

    prev.addEventListener("click", () => step(-1));
    next.addEventListener("click", () => step(1));
    track.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    wrap._updateNav = update;

    window.addEventListener("load", update);

    const active = track.querySelector(".chip.active");
    if (active) {
        track.style.scrollBehavior = "auto";
        const a = active.getBoundingClientRect();
        const t = track.getBoundingClientRect();
        track.scrollLeft += a.left - t.left - (t.width - a.width) / 2;
        track.style.scrollBehavior = "";
    }

    update();
}
document.addEventListener("DOMContentLoaded", () =>
    document.querySelectorAll(".slider-wrap").forEach(initSlider),
);

document.addEventListener("slid.bs.carousel", (e) => {
    const carousel = e.target;
    const counter = document.querySelector(
        `[data-counter-for="${carousel.id}"]`,
    );
    if (!counter) return;
    const total = carousel.querySelectorAll(".carousel-item").length;
    counter.textContent = `${e.to + 1} / ${total}`;
});

document.addEventListener("shown.bs.tab", () => {
    document.querySelectorAll(".slider-wrap").forEach((w) => w._updateNav?.());
});

function initVGallery(el) {
    const track = el.querySelector(".vgallery__track");
    const prev = el.querySelector('[data-dir="-1"]');
    const next = el.querySelector('[data-dir="1"]');
    if (!track || !prev || !next) return;

    const isVertical = () => getComputedStyle(track).flexDirection === "column";

    const update = () => {
        const v = isVertical();
        const pos = v ? track.scrollTop : track.scrollLeft;
        const view = v ? track.clientHeight : track.clientWidth;
        const total = v ? track.scrollHeight : track.scrollWidth;
        prev.disabled = pos <= 2;
        next.disabled = pos + view >= total - 2;
    };

    const step = (dir) => {
        const item = track.firstElementChild;
        if (!item) return;
        const v = isVertical();
        const size = v ? item.offsetHeight : item.offsetWidth;
        const gap = parseFloat(getComputedStyle(track).gap) || 12;
        track.scrollBy({
            [v ? "top" : "left"]: dir * (size + gap),
            behavior: "smooth",
        });
    };

    prev.addEventListener("click", () => step(-1));
    next.addEventListener("click", () => step(1));
    track.addEventListener("scroll", update, { passive: true });
    window.addEventListener("resize", update);
    window.addEventListener("load", update);
    update();
}
document.addEventListener("DOMContentLoaded", () =>
    document.querySelectorAll("[data-vgallery]").forEach(initVGallery),
);

(() => {
    const nav = document.querySelector(".site-nav");
    if (!nav) return;
    const collapse = nav.querySelector(".navbar-collapse");

    const setNavHeight = () => {
        if (collapse?.classList.contains("show")) return;
        document.documentElement.style.setProperty(
            "--nav-h",
            nav.offsetHeight + "px",
        );
    };

    setNavHeight();
    window.addEventListener("resize", setNavHeight);
    window.addEventListener("load", setNavHeight);
    collapse?.addEventListener("hidden.bs.collapse", setNavHeight);
})();
