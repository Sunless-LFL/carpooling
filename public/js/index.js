document.addEventListener("DOMContentLoaded", function () {
    // 1. Scroll Reveal Animation
    const observerOptions = {
        threshold: 0.1 // Trigger when 10% of the item is visible
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add("scroll-visible");
            }
        });
    }, observerOptions);

    const hiddenElements = document.querySelectorAll(".scroll-hidden");
    hiddenElements.forEach((el) => observer.observe(el));

    // 2. Navbar Background on Scroll
    const navbar = document.querySelector(".navbar");
    window.addEventListener("scroll", () => {
        if (window.scrollY > 50) {
            navbar.style.background = "rgba(10, 10, 10, 0.9)";
            navbar.style.backdropFilter = "blur(10px)";
        } else {
            navbar.style.background = "transparent";
            navbar.style.backdropFilter = "none";
        }
    });
});