/* =================================================================
   Widget: SMG Function Panel — chip selection + LCD temp count-up.
   Ported from the original renderFunctions()/animateTemp().
   ================================================================= */
(function (w, d) {
  'use strict';

  var reduce = w.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function animateTemp(el, target, store) {
    if (reduce) { el.textContent = target; return; }
    cancelAnimationFrame(store.raf);
    var start = parseInt(el.textContent, 10) || 0;
    var t0 = performance.now();
    var dur = 420;
    var step = function (now) {
      var p = Math.min(1, (now - t0) / dur);
      var e = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(start + (target - start) * e);
      if (p < 1) { store.raf = requestAnimationFrame(step); }
    };
    store.raf = requestAnimationFrame(step);
  }

  function init(root) {
    var el = root.matches && root.matches('[data-smg-fpanel]') ? root : root.querySelector('[data-smg-fpanel]');
    if (!el || el.dataset.smgFpanelReady) { return; }
    el.dataset.smgFpanelReady = '1';

    var nameEl = el.querySelector('[data-smg-fn-name]');
    var tempEl = el.querySelector('[data-smg-fn-temp]');
    var hintEl = el.querySelector('[data-smg-fn-hint]');
    var chips = el.querySelectorAll('.smg-fnchip');
    if (!nameEl || !tempEl || !chips.length) { return; }

    var store = { raf: 0 };

    Array.prototype.forEach.call(chips, function (chip) {
      var set = function () {
        Array.prototype.forEach.call(chips, function (c) { c.setAttribute('aria-selected', 'false'); });
        chip.setAttribute('aria-selected', 'true');
        nameEl.textContent = chip.textContent.trim();
        if (hintEl) { hintEl.textContent = chip.getAttribute('data-hint') || ''; }
        animateTemp(tempEl, parseInt(chip.getAttribute('data-temp'), 10) || 0, store);
      };
      chip.addEventListener('click', set);
      chip.addEventListener('mouseenter', function () { if (!reduce) { set(); } });
    });
  }

  function initAll(root) {
    Array.prototype.forEach.call((root || d).querySelectorAll('[data-smg-fpanel]'), init);
  }

  if (d.readyState === 'loading') {
    d.addEventListener('DOMContentLoaded', function () { initAll(d); });
  } else {
    initAll(d);
  }

  w.addEventListener('elementor/frontend/init', function () {
    if (!w.elementorFrontend || !w.elementorFrontend.hooks) { return; }
    w.elementorFrontend.hooks.addAction('frontend/element_ready/smg-function-panel.default', function ($scope) {
      init($scope && $scope[0] ? $scope[0] : d);
    });
  });
})(window, document);
