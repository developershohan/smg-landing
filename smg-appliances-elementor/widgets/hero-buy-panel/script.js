/* =================================================================
   Widget: SMG Hero Buy Panel — behaviour
   Finish/gallery switching + AJAX add-to-cart. Reads its config from
   the inline <script type="application/json" data-smg-hero-config>.

   Cross-widget events (document-level):
     dispatches 'smg:finish-change' { id, finish } after a change
     listens   'smg:finish-select'  { id } to change from outside
   ================================================================= */
(function (w, d) {
  'use strict';

  function sprintf(str) {
    var args = Array.prototype.slice.call(arguments, 1);
    return str.replace(/%(\d+)\$s/g, function (_, n) { return args[n - 1]; });
  }

  // Broken image → labelled placeholder (parity with the original page).
  function attachFallback(img, label) {
    img.addEventListener('error', function () {
      if (img.dataset.fellback) { return; }
      img.dataset.fellback = '1';
      var ph = d.createElement('div');
      ph.className = 'smg-img-ph';
      ph.setAttribute('role', 'img');
      ph.setAttribute('aria-label', img.alt || label);
      ph.textContent = label;
      img.replaceWith(ph);
    }, { once: true });
  }

  function init(root) {
    var el = root.matches && root.matches('[data-smg-hero]') ? root : root.querySelector('[data-smg-hero]');
    if (!el || el.dataset.smgHeroReady) { return; }
    el.dataset.smgHeroReady = '1';

    var cfgEl = el.querySelector('[data-smg-hero-config]');
    if (!cfgEl) { return; }
    var cfg;
    try { cfg = JSON.parse(cfgEl.textContent); } catch (e) { return; }
    if (!cfg.finishes || !cfg.finishes.length) { return; }

    var i18n = cfg.i18n;
    var state = { finish: cfg.finishes[0], thumb: 0 };

    var stage = el.querySelector('.smg-gallery__stage');
    var thumbsWrap = el.querySelector('[data-smg-gallery-thumbs]');
    var swatchWrap = el.querySelector('[data-smg-swatches]');
    var priceEl = el.querySelector('[data-smg-price]');
    var modelEl = el.querySelector('[data-smg-model]');
    var labelEl = el.querySelector('[data-smg-finish-label]');
    var atcBtn = el.querySelector('[data-smg-add-to-cart]');

    /* ---------- gallery ---------- */
    function renderGallery() {
      var imgs = state.finish.images || [];
      var im = imgs[state.thumb] || imgs[0];

      var main = el.querySelector('[data-smg-gallery-main]');
      if (!main && im && stage) {
        // Placeholder was rendered (or main img fell back) — recreate it.
        stage.innerHTML = '';
        main = d.createElement('img');
        main.className = 'smg-gallery__main';
        main.setAttribute('data-smg-gallery-main', '');
        stage.appendChild(main);
      }
      if (main && im) {
        main.src = im.src;
        main.alt = im.alt || '';
        attachFallback(main, i18n.imgFallback);
      }

      if (!thumbsWrap) { return; }
      thumbsWrap.innerHTML = '';
      imgs.forEach(function (image, i) {
        var b = d.createElement('button');
        b.className = 'smg-gallery__thumb';
        b.type = 'button';
        b.setAttribute('role', 'tab');
        b.setAttribute('aria-selected', i === state.thumb ? 'true' : 'false');
        b.setAttribute('aria-label', 'View image ' + (i + 1) + (image.alt ? ': ' + image.alt : ''));
        var t = d.createElement('img');
        t.src = image.src; t.alt = ''; t.loading = 'lazy'; t.decoding = 'async';
        attachFallback(t, i18n.imgFallback);
        b.appendChild(t);
        b.addEventListener('click', function () { state.thumb = i; renderGallery(); });
        thumbsWrap.appendChild(b);
      });
    }

    /* ---------- finish ---------- */
    function syncSwatches() {
      if (!swatchWrap) { return; }
      Array.prototype.forEach.call(swatchWrap.querySelectorAll('.smg-swatch'), function (b) {
        b.setAttribute('aria-checked', b.getAttribute('data-finish') === state.finish.id ? 'true' : 'false');
      });
    }

    function syncBuyState() {
      if (priceEl) { priceEl.textContent = state.finish.price_formatted; }
      if (modelEl && state.finish.model) { modelEl.textContent = state.finish.model; }
      if (labelEl) { labelEl.textContent = state.finish.label; }
      if (atcBtn && !atcBtn.classList.contains('is-added')) {
        atcBtn.disabled = !state.finish.in_stock;
        atcBtn.textContent = state.finish.in_stock ? i18n.cart : i18n.outOfStock;
      }
    }

    function selectFinish(id, silent) {
      var next = null;
      cfg.finishes.forEach(function (f) { if (f.id === id) { next = f; } });
      if (!next) { return; }
      state.finish = next;
      state.thumb = 0;
      syncSwatches();
      syncBuyState();
      renderGallery();
      if (!silent) {
        d.dispatchEvent(new CustomEvent('smg:finish-change', { detail: { id: next.id, finish: next } }));
      }
    }

    if (swatchWrap) {
      swatchWrap.addEventListener('click', function (e) {
        var b = e.target.closest('.smg-swatch');
        if (b) { selectFinish(b.getAttribute('data-finish')); }
      });
    }
    d.addEventListener('smg:finish-select', function (e) {
      if (e.detail && e.detail.id) { selectFinish(e.detail.id, true); }
    });

    /* ---------- add to cart ---------- */
    function addedState(btn) {
      var original = btn.textContent;
      btn.classList.add('is-added');
      btn.textContent = i18n.added;
      setTimeout(function () {
        btn.classList.remove('is-added');
        btn.textContent = original;
        syncBuyState();
      }, 1600);
    }

    function bumpCounts(count) {
      Array.prototype.forEach.call(d.querySelectorAll('[data-smg-cart-count]'), function (c) {
        c.textContent = count;
      });
    }

    var localCount = 0;
    function addToCart() {
      var f = state.finish;
      if (!f.in_stock) { return; }
      var toastMsg = sprintf(i18n.toastAdded, f.label, cfg.currency + f.price_formatted);
      var isEditor = w.elementorFrontend && w.elementorFrontend.isEditMode();

      // Manual mode / editor preview: simulate (parity with the original page).
      if (!cfg.isWoo || isEditor) {
        localCount++;
        bumpCounts(localCount);
        addedState(atcBtn);
        if (w.SMGEngine) { w.SMGEngine.toast(toastMsg); }
        return;
      }

      atcBtn.disabled = true;
      var body = new URLSearchParams();
      body.append('action', 'smg_add_to_cart');
      body.append('product_id', cfg.productId);
      body.append('variation_id', f.variation_id || 0);

      fetch(cfg.ajaxUrl, { method: 'POST', credentials: 'same-origin', body: body })
        .then(function (r) { return r.json(); })
        .then(function (res) {
          atcBtn.disabled = false;
          if (res && res.success) {
            bumpCounts(res.data.count);
            // Let themes refresh their mini-cart (standard Woo event).
            if (w.jQuery && res.data.fragments) {
              Object.keys(res.data.fragments).forEach(function (sel) {
                w.jQuery(sel).replaceWith(res.data.fragments[sel]);
              });
              // No $button arg on purpose: passing it makes Woo core append a
              // "View basket" link after our button, breaking the CTA layout.
              w.jQuery(d.body).trigger('added_to_cart', [res.data.fragments, res.data.cart_hash]);
            }
            addedState(atcBtn);
            if (w.SMGEngine) { w.SMGEngine.toast(toastMsg); }
          } else {
            if (w.SMGEngine) { w.SMGEngine.toast((res && res.data && res.data.message) || i18n.error); }
          }
        })
        .catch(function () {
          atcBtn.disabled = false;
          if (w.SMGEngine) { w.SMGEngine.toast(i18n.error); }
        });
    }

    if (atcBtn) { atcBtn.addEventListener('click', addToCart); }

    // Wire the server-rendered thumbs, then normalise state.
    renderGallery();
    syncBuyState();

    var main = el.querySelector('[data-smg-gallery-main]');
    if (main) { attachFallback(main, i18n.imgFallback); }
  }

  function initAll(root) {
    Array.prototype.forEach.call((root || d).querySelectorAll('[data-smg-hero]'), init);
  }

  if (d.readyState === 'loading') {
    d.addEventListener('DOMContentLoaded', function () { initAll(d); });
  } else {
    initAll(d);
  }

  w.addEventListener('elementor/frontend/init', function () {
    if (!w.elementorFrontend || !w.elementorFrontend.hooks) { return; }
    w.elementorFrontend.hooks.addAction('frontend/element_ready/smg-hero-buy-panel.default', function ($scope) {
      init($scope && $scope[0] ? $scope[0] : d);
    });
  });
})(window, document);
