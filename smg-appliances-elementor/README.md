# SMG Appliances — Elementor Widgets

Custom Elementor widgets that recreate the SMG *Bertazzoni Pro Series* product
landing page **pixel-for-pixel** — including its fonts, colours, animations and
mouse interactions — with **WooCommerce** product binding for the buy panel.

- **Zero-build:** plain PHP + hand-written CSS/JS. No npm, composer or webpack.
- **Elementor Free compatible:** built only on free base classes/controls.
- **Fully controllable:** every widget exposes typography, colour, background,
  border, radius, shadow, spacing and **hover** controls in Elementor.
- **Custom, not wrappers:** no stock Elementor widgets are reused.

---

## Requirements

| Dependency | Minimum |
|------------|---------|
| PHP | 7.4 |
| WordPress | 6.0 |
| Elementor (Free) | 3.5.0 |
| WooCommerce | any recent (only needed for product-bound widgets) |

## Install (local dev)

1. Copy this folder into `wp-content/plugins/` (or symlink it).
2. **Plugins → Activate** “SMG Appliances — Elementor Widgets”.
3. Edit a page with Elementor → the **SMG Appliances** widget category appears in
   the panel. Drag a widget onto a **full-width section with no padding** for an
   edge-to-edge band identical to the source page.

### Demo product (one click)

With WooCommerce active, go to **WooCommerce → SMG Demo Product → Create demo
product**. This creates the Bertazzoni oven as a variable product (global
"Finish" attribute, two variations with price/SKU/image, per-finish galleries,
photos imported into the Media Library — idempotent, never duplicates). The
**Hero Buy Panel** widget picks it up as its default product.

---

## How it fits together

```
smg-appliances-elementor.php     Bootstrap: constants + boot on plugins_loaded.
includes/
  class-plugin.php               Singleton; loads services; dependency notices.
  class-assets.php               Registers shared handles (tokens/base/engine/fonts).
  class-widgets-manager.php      Registers the panel category + each widget.
  class-woo.php                  WooCommerce: variation→finish resolver, AJAX
                                 add-to-cart, cart-count fragments.
  class-seeder.php               One-click demo-product creator (admin page).
  abstracts/abstract-base-widget.php  Base_Widget: assets + shared style helpers.
  traits/trait-style-controls.php     register_box_style_controls / register_text_style_controls.
widgets/<slug>/
  class-<slug>.php               The widget (content + style controls + render()).
  style.css                      Widget styles (loaded only when the widget is used).
  script.js                      Optional widget-specific JS.
assets/
  css/tokens.css                 The design system (--smg-* variables). Re-skin here.
  css/base.css                   Shared primitives (.smg-wrap, buttons, type, reveal…).
  js/engine.js                   Shared interactions (reveal, glow, parallax, FX, toast).
```

### The two ideas that make it pixel-perfect *and* fully controllable

1. **Central tokens (`tokens.css`) + per-widget overrides.** Each widget's
   `style.css` renders the original look using the `--smg-*` tokens, so with
   zero configuration it is identical to the source page. Change the palette or
   fonts once in `tokens.css` and every widget follows.

2. **The "variable bridge".** Elementor Style controls are left **empty by
   default**, so an untouched widget keeps the token-driven look. The moment you
   set a control, Elementor emits a `{{WRAPPER}} …` rule that overrides the base
   — no duplicated defaults, no fighting specificity, global cascade intact.

### Conditional asset loading

`Base_Widget` self-registers each widget's `style.css`/`script.js` and declares
them via `get_style_depends()` / `get_script_depends()`. Elementor therefore
loads a widget's assets **only on pages where that widget is present**.

### Editor-aware animations

`engine.js` exposes `SMGEngine.init(root)` and re-runs on Elementor's
`frontend/element_ready/global` hook, so reveals/glow/FX work live in the editor
and on the front end, and `prefers-reduced-motion` is always respected.

---

## Roadmap (build phases)

- **Phase 0 — foundation + Trust Row.** ✅
- **Phase 1 — Hero Buy Panel + WooCommerce binding + AJAX Add to Cart + product seeder.** ✅
- **Phase 2 — Interactive widgets (LCD function panel, testimonials, video showcase).** ✅
- **Phase 3 — Editorial widgets (why, finishes, included, specs, comparison, delivery, FAQ).** ✅
- **Phase 4 —** Header, announcement bar, footer, sticky CTA + toast globals.
- **Phase 5 —** Docs, accessibility / reduced-motion / responsive QA.

See [CONTRIBUTING.md](CONTRIBUTING.md) to add a widget.
