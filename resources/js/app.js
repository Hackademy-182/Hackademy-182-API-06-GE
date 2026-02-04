import "bootstrap";

const els = document.querySelectorAll("[data-reveal]");
const io = new IntersectionObserver(
    (entries) => {
        entries.forEach(
            (e) => e.isIntersecting && e.target.classList.add("is-in"),
        );
    },
    { threshold: 0.15 },
);
els.forEach((el) => io.observe(el));

const bar = document.querySelector("[data-scrollbar]");
window.addEventListener("scroll", () => {
    const h = document.documentElement,
        p = h.scrollTop / (h.scrollHeight - h.clientHeight);
    if (bar) bar.style.transform = `scaleX(${p || 0})`;
});
