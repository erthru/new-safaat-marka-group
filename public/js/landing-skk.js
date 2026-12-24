(function () {
    "use strict";

    var nav = document.querySelector(".landing-nav");
    var collapse = document.getElementById("landingNav");

    function syncNav() {
        if (!nav) return;
        var menuOpen = collapse && collapse.classList.contains("show");
        nav.classList.toggle("is-top", window.scrollY < 40 && !menuOpen);
    }

    syncNav();
    window.addEventListener("scroll", syncNav, { passive: true });

    var navLinks = document.querySelectorAll(".landing-nav .nav-link");
    var sections = document.querySelectorAll("section[id]");

    function updateActiveNav() {
        var scrollPos = window.scrollY + 120;
        var currentSection = "beranda";
        sections.forEach(function (sec) {
            var top = sec.offsetTop;
            var height = sec.offsetHeight;
            if (scrollPos >= top && scrollPos < top + height) {
                currentSection = sec.getAttribute("id");
            }
        });
        navLinks.forEach(function (link) {
            var href = link.getAttribute("href");
            if (href === "#" + currentSection) {
                link.classList.add("active");
            } else {
                link.classList.remove("active");
            }
        });
    }

    updateActiveNav();
    window.addEventListener("scroll", updateActiveNav, { passive: true });
    if (collapse) {
        collapse.addEventListener("shown.bs.collapse", syncNav);
        collapse.addEventListener("hidden.bs.collapse", syncNav);
        collapse.addEventListener("click", function (event) {
            if (event.target.closest(".nav-link") && window.bootstrap) {
                var instance = bootstrap.Collapse.getOrCreateInstance(collapse, { toggle: false });
                instance.hide();
            }
        });
    }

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
        }, { threshold: 0.15, rootMargin: "0px 0px -40px 0px" });
        revealElements.forEach(function (el) { observer.observe(el); });
    }

    var modalEl = document.getElementById("perizinanModal");
    if (modalEl && window.bootstrap) {
        var modal = new bootstrap.Modal(modalEl);
        var image = document.getElementById("perizinanModalImage");
        var title = document.getElementById("perizinanModalLabel");

        document.querySelectorAll("[data-perizinan-src]").forEach(function (card) {
            card.addEventListener("click", function () {
                image.src = card.getAttribute("data-perizinan-src");
                image.alt = card.getAttribute("data-perizinan-title") || "Dokumen perizinan";
                title.textContent = card.getAttribute("data-perizinan-title") || "Perizinan";
                modal.show();
            });
        });

        modalEl.addEventListener("hidden.bs.modal", function () {
            image.removeAttribute("src");
            image.alt = "";
        });
    }
})();
