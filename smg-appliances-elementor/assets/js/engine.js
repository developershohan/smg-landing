/* =================================================================
   SMG Appliances — shared interaction engine
   Ported from the original app.js, made widget-scoped and
   Elementor-editor aware. No dependencies.

   Public API:
     SMGEngine.init(root)   Re-scan `root` (default document) and wire up any
                            not-yet-initialised elements. Safe to call repeatedly.
     SMGEngine.toast(msg)   Show the global [data-smg-toast] element (if present).

   Element hooks (add these attributes/classes in a widget's markup):
     [data-smg-reveal]="up|left|right|mask"   fade/slide in on scroll
     [data-smg-stagger]                       stagger direct children in
     [data-smg-glow] + inner .smg-glow        mouse-follow glow (dark sections)
     [data-smg-parallax]                      soft vertical parallax
     [data-smg-fx="card"]                     cursor spotlight (sets --smg-mx/my)
     [data-smg-fx="zoom"] (wraps an <img>)    zoom-to-cursor image

   Respects prefers-reduced-motion and coarse pointers throughout.
   ================================================================= */
(function (w, d) {
  'use strict';

  var reduce = w.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var coarse = w.matchMedia('(pointer: coarse)').matches;

  function all(sel, root) {
    return Array.prototype.slice.call((root || d).querySelectorAll(sel));
  }
  function unready(el) { return el.getAttribute('data-smg-ready') !== '1'; }
  function markReady(el) { el.setAttribute('data-smg-ready', '1'); }

  /* ---------- Scroll reveal + stagger ---------- */
  function initReveal(root) {
    var els = all('[data-smg-reveal],[data-smg-stagger]', root).filter(unready);
    if (!els.length) { return; }

    if (reduce || !('IntersectionObserver' in w)) {
      els.forEach(function (el) { markReady(el); el.classList.add('smg-in'); });
      return;
    }

    all('[data-smg-stagger]', root).forEach(function (s) {
      Array.prototype.slice.call(s.children).forEach(function (c, i) {
        c.style.transitionDelay = Math.min(i * 80, 480) + 'ms';
      });
    });

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (en.isIntersecting) { en.target.classList.add('smg-in'); io.unobserve(en.target); }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -8% 0px' });

    els.forEach(function (el) { markReady(el); io.observe(el); });

    // Safety sweep: reveal anything already in/above the fold once layout settles.
    var sweep = function () {
      var vh = w.innerHeight || d.documentElement.clientHeight;
      els.forEach(function (el) {
        if (!el.classList.contains('smg-in') && el.getBoundingClientRect().top < vh * 0.9) {
          el.classList.add('smg-in');
          io.unobserve(el);
        }
      });
    };
    setTimeout(sweep, 300);
    w.addEventListener('load', function () { sweep(); setTimeout(sweep, 400); });
  }

  /* ---------- Mouse-follow glow ---------- */
  function initGlow(root) {
    if (reduce || coarse) { return; }
    all('[data-smg-glow]', root).filter(unready).forEach(function (sec) {
      markReady(sec);
      var raf;
      sec.addEventListener('pointermove', function (e) {
        if (raf) { return; }
        raf = requestAnimationFrame(function () {
          var r = sec.getBoundingClientRect();
          sec.style.setProperty('--smg-mx', (e.clientX - r.left) + 'px');
          sec.style.setProperty('--smg-my', (e.clientY - r.top) + 'px');
          raf = null;
        });
      });
    });
  }

  /* ---------- Soft parallax (single shared scroll listener) ---------- */
  var parallaxEls = [];
  var parallaxBound = false;
  var parallaxRAF;
  function parallaxTick() {
    if (parallaxRAF) { return; }
    parallaxRAF = requestAnimationFrame(function () {
      var vh = w.innerHeight;
      parallaxEls.forEach(function (el) {
        var r = el.parentElement.getBoundingClientRect();
        if (r.bottom > 0 && r.top < vh) {
          var prog = (r.top + r.height / 2 - vh / 2) / vh; // ~ -1..1
          el.style.transform = 'translateY(' + (-prog * 40).toFixed(1) + 'px)';
        }
      });
      parallaxRAF = null;
    });
  }
  function initParallax(root) {
    if (reduce) { return; }
    var added = all('[data-smg-parallax]', root).filter(unready);
    if (!added.length) { return; }
    added.forEach(function (el) { markReady(el); parallaxEls.push(el); });
    if (!parallaxBound) {
      w.addEventListener('scroll', parallaxTick, { passive: true });
      parallaxBound = true;
    }
    parallaxTick();
  }

  /* ---------- Cursor FX: card spotlight + zoom-to-cursor image ---------- */
  function initCursorFX(root) {
    if (reduce || coarse) { return; }

    all('[data-smg-fx="card"]', root).filter(unready).forEach(function (card) {
      markReady(card);
      var raf;
      card.addEventListener('pointermove', function (e) {
        if (raf) { return; }
        raf = requestAnimationFrame(function () {
          var r = card.getBoundingClientRect();
          card.style.setProperty('--smg-mx', (e.clientX - r.left) + 'px');
          card.style.setProperty('--smg-my', (e.clientY - r.top) + 'px');
          raf = null;
        });
      });
    });

    all('[data-smg-fx="zoom"]', root).filter(unready).forEach(function (box) {
      var img = box.querySelector('img');
      if (!img) { return; }
      markReady(box);
      var raf;
      box.addEventListener('pointermove', function (e) {
        if (raf) { return; }
        raf = requestAnimationFrame(function () {
          var r = box.getBoundingClientRect();
          img.style.transformOrigin =
            (((e.clientX - r.left) / r.width) * 100).toFixed(1) + '% ' +
            (((e.clientY - r.top) / r.height) * 100).toFixed(1) + '%';
          raf = null;
        });
      });
      box.addEventListener('pointerleave', function () { img.style.transformOrigin = 'center'; });
    });
  }

  /* ---------- Accordions (specs / FAQ) ---------- */
  function initAccordions(root) {
    all('[data-smg-acc]', root).filter(unready).forEach(function (wrap) {
      markReady(wrap);
      wrap.addEventListener('click', function (e) {
        var btn = e.target.closest('.smg-acc__btn');
        if (!btn || !wrap.contains(btn)) { return; }
        var acc = btn.closest('.smg-acc');
        var open = acc.classList.toggle('open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      });
    });
  }

  /* ---------- Toast ---------- */
  var toastTimer;
  function toast(msg) {
    var t = d.querySelector('[data-smg-toast]');
    if (!t) { return; }
    t.textContent = msg;
    t.hidden = false;
    requestAnimationFrame(function () { t.classList.add('smg-show'); });
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      t.classList.remove('smg-show');
      setTimeout(function () { t.hidden = true; }, 300);
    }, 2600);
  }

  /* ---------- Public API + boot ---------- */
  var SMGEngine = {
    init: function (root) {
      initReveal(root);
      initGlow(root);
      initParallax(root);
      initCursorFX(root);
      initAccordions(root);
    },
    toast: toast
  };
  w.SMGEngine = SMGEngine;

  // Frontend.
  if (d.readyState === 'loading') {
    d.addEventListener('DOMContentLoaded', function () { SMGEngine.init(d); });
  } else {
    SMGEngine.init(d);
  }

  // Elementor editor / frontend: (re)initialise each widget as it becomes ready.
  w.addEventListener('elementor/frontend/init', function () {
    if (!w.elementorFrontend || !w.elementorFrontend.hooks) { return; }
    w.elementorFrontend.hooks.addAction('frontend/element_ready/global', function ($scope) {
      SMGEngine.init($scope && $scope[0] ? $scope[0] : d);
    });
  });
})(window, document);
