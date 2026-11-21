/*
 * Rede ba Rai — JavaScript ki'ik (la presiza library seluk).
 * 1. Simbolu interativu   2. Filtru dokumentu   3. Loke modal kazu se iha erru
 */
(function () {
  "use strict";

  function pressGroup(buttons, active) {
    buttons.forEach(function (b) {
      var on = b === active;
      b.classList.toggle("is-active", on);
      b.setAttribute("aria-pressed", on ? "true" : "false");
    });
  }

  // 1. Simbolu: butaun hili parte simbolu → realsa iha SVG no hatudu testu.
  var stage = document.querySelector("[data-symbol-stage]");
  var symbolButtons = Array.prototype.slice.call(document.querySelectorAll("[data-symbol]"));
  var symbolTexts = Array.prototype.slice.call(document.querySelectorAll("[data-symbol-text]"));
  symbolButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var key = btn.getAttribute("data-symbol");
      if (stage) stage.setAttribute("data-focus", key);
      symbolTexts.forEach(function (t) { t.hidden = t.getAttribute("data-symbol-text") !== key; });
      pressGroup(symbolButtons, btn);
    });
  });

  // 2. Filtru dokumentu tuir kategoria.
  var filterButtons = Array.prototype.slice.call(document.querySelectorAll("[data-filter]"));
  var docs = Array.prototype.slice.call(document.querySelectorAll("[data-filter-list] [data-category]"));
  var empty = document.querySelector("[data-filter-empty]");
  filterButtons.forEach(function (btn) {
    btn.addEventListener("click", function () {
      var cat = btn.getAttribute("data-filter");
      var shown = 0;
      docs.forEach(function (d) {
        var match = cat === "all" || d.getAttribute("data-category") === cat;
        d.hidden = !match;
        if (match) shown++;
      });
      if (empty) empty.hidden = shown > 0;
      pressGroup(filterButtons, btn);
    });
  });

  // 3. Se form kazu fila ho erru, loke modal automatikamente.
  if (document.querySelector("[data-open-case-modal]") && window.bootstrap) {
    window.bootstrap.Modal.getOrCreateInstance("#rbrCaseModal").show();
  }
})();
