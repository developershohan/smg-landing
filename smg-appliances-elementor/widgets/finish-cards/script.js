/* =================================================================
   Widget: SMG Finish Cards — select a finish + sync with the buy panel.
   Dispatches 'smg:finish-select', listens for 'smg:finish-change'.
   ================================================================= */
(function (w, d) {
  'use strict';

  var reduce = w.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function init(root) {
    var el = root.matches && root.matches('[data-smg-finish-cards]') ? root : root.querySelector('[data-smg-finish-cards]');
    if (!el || el.dataset.smgFcardsReady) { return; }
    el.dataset.smgFcardsReady = '1';

    var cards = el.querySelectorAll('.smg-fcard');
    var target = el.getAttribute('data-scroll-target');

    function mark(id) {
      Array.prototype.forEach.call(cards, function (c) {
        c.setAttribute('aria-pressed', c.getAttribute('data-finish') === id ? 'true' : 'false');
      });
    }

    Array.prototype.forEach.call(cards, function (card) {
      card.addEventListener('click', function () {
        var id = card.getAttribute('data-finish');
        mark(id);
        d.dispatchEvent(new CustomEvent('smg:finish-select', { detail: { id: id } }));
        if (target) {
          var dest = d.querySelector(target);
          if (dest) { dest.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' }); }
        }
      });
    });

    // Stay in sync when the buy panel changes finish.
    d.addEventListener('smg:finish-change', function (e) {
      if (e.detail && e.detail.id) { mark(e.detail.id); }
    });
  }

  function initAll(root) {
    Array.prototype.forEach.call((root || d).querySelectorAll('[data-smg-finish-cards]'), init);
  }

  if (d.readyState === 'loading') {
    d.addEventListener('DOMContentLoaded', function () { initAll(d); });
  } else {
    initAll(d);
  }

  w.addEventListener('elementor/frontend/init', function () {
    if (!w.elementorFrontend || !w.elementorFrontend.hooks) { return; }
    w.elementorFrontend.hooks.addAction('frontend/element_ready/smg-finish-cards.default', function ($scope) {
      init($scope && $scope[0] ? $scope[0] : d);
    });
  });
})(window, document);
