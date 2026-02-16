(function () {
  "use strict";

  function qs(sel, root) {
    return (root || document).querySelector(sel);
  }
  function qsa(sel, root) {
    return Array.from((root || document).querySelectorAll(sel));
  }

  // Sticky Header
  function initStickyHeader() {
    const header = qs(".hm-header");
    if (!header) return;

    const stickyPoint = 60;

    window.addEventListener("scroll", function () {
      if (window.scrollY > stickyPoint) header.classList.add("is-sticky");
      else header.classList.remove("is-sticky");
    });
  }

  // Offcanvas Menu
  function initOffcanvasMenu() {
    const offcanvas = qs("#hmOffcanvas");
    if (!offcanvas) return;

    const openButtons = qsa(".hm-burger, .hm-categories-btn"); // reuse categories btn to open menu
    const closeButtons = qsa("[data-hm-close]", offcanvas);

    function open() {
      offcanvas.classList.add("is-open");
      offcanvas.setAttribute("aria-hidden", "false");
      document.documentElement.classList.add("hm-lock");
    }

    function close() {
      offcanvas.classList.remove("is-open");
      offcanvas.setAttribute("aria-hidden", "true");
      document.documentElement.classList.remove("hm-lock");
    }

    openButtons.forEach((btn) => btn.addEventListener("click", open));
    closeButtons.forEach((btn) => btn.addEventListener("click", close));

    document.addEventListener("keydown", function (e) {
      if (e.key === "Escape") close();
    });
  }

  // WooCommerce cart count refresh (AJAX add_to_cart)
  function initWooCartCount() {
    const cartCount = qs(".hm-cart-count");
    if (!cartCount) return;

    document.body?.addEventListener?.("added_to_cart", function () {
      // Woo triggers fragments refresh, we just wait a bit then re-check
      setTimeout(function () {
        const refreshed = qs(".hm-cart-count");
        if (refreshed && refreshed.textContent) {
          cartCount.textContent = refreshed.textContent;
        }
      }, 600);
    });
  }

  // init
  document.addEventListener("DOMContentLoaded", function () {
    initStickyHeader();
    initOffcanvasMenu();
    initWooCartCount();
  });
})();
