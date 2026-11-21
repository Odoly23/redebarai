/*
 * Rede ba Rai — JavaScript ki'ik (la presiza library seluk husi Bootstrap).
 * 1. Simbolu interativu   2. Hero slider (hapara / movimentu redusidu)   3. Lightbox galeria
 */
(function () {
  "use strict";

  var $$ = function (sel) { return Array.prototype.slice.call(document.querySelectorAll(sel)); };
  var reduceMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  function pressGroup(buttons, active) {
    buttons.forEach(function (b) {
      var on = b === active;
      b.classList.toggle("is-active", on);
      b.setAttribute("aria-pressed", on ? "true" : "false");
    });
  }

  // 1. Simbolu: butaun hili parte simbolu → realsa iha SVG no hatudu testu.
  var stage = document.querySelector("[data-symbol-stage]");
  var symbolButtons = $$("[data-symbol]");
  var symbolTexts = $$("[data-symbol-text]");
  symbolButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var key = btn.getAttribute("data-symbol");
      if (stage) stage.setAttribute("data-focus", key);
      symbolTexts.forEach(function (t) { t.hidden = t.getAttribute("data-symbol-text") !== key; });
      pressGroup(symbolButtons, btn);
    });
  });

  document.addEventListener("DOMContentLoaded", function () {
    if (!window.bootstrap) return;

    // 2. Hero slider: butaun hapara/kontinua; la la'o mesak se uza movimentu redusidu.
    var heroEl = document.getElementById("rbrHeroCarousel");
    if (heroEl) {
      var hero = window.bootstrap.Carousel.getOrCreateInstance(heroEl, {
        ride: reduceMotion ? false : "carousel",
        interval: 7000,
      });
      var pauseBtn = heroEl.querySelector("[data-rbr-pause]");
      var paused = reduceMotion;
      var syncPause = function () {
        if (!pauseBtn) return;
        pauseBtn.setAttribute("aria-pressed", paused ? "true" : "false");
        pauseBtn.setAttribute("aria-label", paused ? "Kontinua slide" : "Hapara slide");
        pauseBtn.innerHTML = '<i class="bi ' + (paused ? "bi-play-fill" : "bi-pause-fill") + '" aria-hidden="true"></i>';
      };
      if (reduceMotion) hero.pause();
      syncPause();
      if (pauseBtn) {
        pauseBtn.addEventListener("click", function () {
          paused = !paused;
          paused ? hero.pause() : hero.cycle();
          syncPause();
        });
      }
    }

    // 3. Lightbox galeria: loke iha foto ne'ebé klik.
    var lb = document.getElementById("rbrLightboxCarousel");
    if (lb) {
      var lbCarousel = window.bootstrap.Carousel.getOrCreateInstance(lb, { interval: false, ride: false });
      $$("[data-bs-target='#rbrLightbox'][data-index]").forEach(function (btn) {
        btn.addEventListener("click", function () {
          lbCarousel.to(parseInt(btn.getAttribute("data-index"), 10));
        });
      });
      document.getElementById("rbrLightbox").addEventListener("keydown", function (e) {
        if (e.key === "ArrowLeft") lbCarousel.prev();
        if (e.key === "ArrowRight") lbCarousel.next();
      });
    }
  });
})();
