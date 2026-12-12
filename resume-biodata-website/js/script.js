$(document).ready(function () {
    // ===== Mobile Navigation Toggle =====
    $("#hamburger").on("click", function () {
        $(this).toggleClass("active");
        $("#navMenu").toggleClass("active");
    });

    // Close mobile menu when a nav link is clicked
    $(".nav-link").on("click", function () {
        $("#hamburger").removeClass("active");
        $("#navMenu").removeClass("active");
    });

    // ===== Navbar Scroll Effect =====
    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 50) {
            $(".navbar").addClass("scrolled");
        } else {
            $(".navbar").removeClass("scrolled");
        }
    });

    // ===== Animate Progress Bars on Scroll =====
    function animateProgressBars() {
        $(".progress").each(function () {
            var $this = $(this);
            if ($this.data("animated")) return;

            var elementTop = $this.offset().top;
            var windowBottom = $(window).scrollTop() + $(window).height();

            if (windowBottom > elementTop + 50) {
                var width = $this.data("width");
                $this.css("width", width + "%");
                $this.data("animated", true);
            }
        });
    }

    // Run on load and scroll
    animateProgressBars();
    $(window).on("scroll", animateProgressBars);

    // ===== Counter Animation =====
    function animateCounters() {
        $(".counter").each(function () {
            var $this = $(this);
            if ($this.data("animated")) return;

            var elementTop = $this.offset().top;
            var windowBottom = $(window).scrollTop() + $(window).height();

            if (windowBottom > elementTop + 50) {
                var target = parseInt($this.data("target"));
                var current = 0;
                var increment = target / 50;
                var timer = setInterval(function () {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    $this.text(Math.floor(current) + "+");
                }, 30);
                $this.data("animated", true);
            }
        });
    }

    animateCounters();
    $(window).on("scroll", animateCounters);

    // ===== Bio-data Tabs =====
    $(".tab-btn").on("click", function () {
        var tabId = $(this).data("tab");

        // Update active button
        $(".tab-btn").removeClass("active");
        $(this).addClass("active");

        // Update active content
        $(".tab-content").removeClass("active");
        $("#" + tabId).addClass("active");
    });

    // ===== Print Resume Functionality =====
    $("#printResume").on("click", function () {
        // Temporarily hide elements that shouldn't be printed
        var $btn = $(this);
        $btn.hide();

        // Trigger print dialog
        window.print();

        // Show button again after print dialog closes
        setTimeout(function () {
            $btn.show();
        }, 500);
    });

    // ===== Smooth Scroll for Anchor Links =====
    $('a[href^="#"]').on("click", function (e) {
        var target = $(this.getAttribute("href"));
        if (target.length) {
            e.preventDefault();
            $("html, body").stop().animate(
                {
                    scrollTop: target.offset().top - 70,
                },
                600
            );
        }
    });

    // ===== Active Nav Link Highlighting based on current page =====
    var currentPage = window.location.pathname.split("/").pop() || "index.html";
    $(".nav-link").each(function () {
        var href = $(this).attr("href");
        if (href === currentPage) {
            $(this).addClass("active");
        } else {
            $(this).removeClass("active");
        }
    });

    // ===== Skill Cards Hover Effect Enhancement =====
    $(".skill-card, .hobby-card").on("mouseenter", function () {
        $(this).css("transform", "translateY(-8px)");
    }).on("mouseleave", function () {
        $(this).css("transform", "translateY(0)");
    });

    // ===== Form validation placeholder (for future contact form) =====
    // Can be extended if a contact form is added

    console.log("Resume & Bio-data Website loaded successfully!");
});
