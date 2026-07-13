/* =================================================================
   Widget: SMG Testimonials — rotating cards + dot navigation.
   Ported from the original renderTestimonials(). Autoplay pauses for
   prefers-reduced-motion users.
   ================================================================= */
(function (w, d) {
  'use strict';

  var reduce = w.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function init(root) {
    var el = root.matches && root.matches('[data-smg-tst]') ? root : root.querySelector('[data-smg-tst]');
    if (!el || el.dataset.smgTstReady) { return; }
    el.dataset.smgTstReady = '1';

    var cards = el.querySelectorAll('.smg-tcard');
    var dots = el.querySelectorAll('.smg-tst__dot');
    if (cards.length < 2) { return; }

    var autoplay = el.getAttribute('data-autoplay') === '1';
    var interval = parseInt(el.getAttribute('data-interval'), 10) || 6000;
    var active = 0;
    var timer;

    function show(i) {
      active = (i + cards.length) % cards.length;
      Array.prototype.forEach.call(cards, function (c, n) { c.classList.toggle('is-active', n === active); });
      Array.prototype.forEach.call(dots, function (dot, n) { dot.setAttribute('aria-selected', n === active ? 'true' : 'false'); });
    }

    function start() {
      if (reduce || !autoplay) { return; }
      clearInterval(timer);
      timer = setInterval(function () { show(active + 1); }, interval);
    }

    Array.prototype.forEach.call(dots, function (dot, i) {
      dot.addEventListener('click', function () { show(i); start(); });
    });

    start();
  }

  function initAll(root) {
    Array.prototype.forEach.call((root || d).querySelectorAll('[data-smg-tst]'), init);
  }

  if (d.readyState === 'loading') {
    d.addEventListener('DOMContentLoaded', function () { initAll(d); });
  } else {
    initAll(d);
  }

  w.addEventListener('elementor/frontend/init', function () {
    if (!w.elementorFrontend || !w.elementorFrontend.hooks) { return; }
    w.elementorFrontend.hooks.addAction('frontend/element_ready/smg-testimonials.default', function ($scope) {
      init($scope && $scope[0] ? $scope[0] : d);
    });
  });
})(window, document);
