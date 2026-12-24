(function () {
    "use strict";

    // Navbar scroll state
    var nav = document.querySelector(".landing-nav");
    var collapse = document.getElementById("landingNav");

    function syncNav() {
        if (!nav) return;
        var menuOpen = collapse && collapse.classList.contains("show");
        nav.classList.toggle("is-top", window.scrollY < 40 && !menuOpen);
    }

    syncNav();
    window.addEventListener("scroll", syncNav, { passive: true });

    if (collapse) {
        collapse.addEventListener("shown.bs.collapse", syncNav);
        collapse.addEventListener("hidden.bs.collapse", syncNav);
        collapse.addEventListener("click", function (event) {
            if (event.target.closest(".nav-link:not(.dropdown-toggle)") || event.target.closest(".dropdown-item")) {
                if (window.bootstrap) {
                    var instance = bootstrap.Collapse.getOrCreateInstance(collapse, { toggle: false });
                    instance.hide();
                }
            }
        });
    }

    // Scroll reveal animation
    var revealElements = document.querySelectorAll(".reveal");
    if (!("IntersectionObserver" in window)) {
        revealElements.forEach(function (el) { el.classList.add("is-visible"); });
    } else {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add("is-visible");
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12, rootMargin: "0px 0px -30px 0px" });
        revealElements.forEach(function (el) { observer.observe(el); });
    }
})();
