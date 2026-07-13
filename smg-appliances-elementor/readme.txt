=== SMG Appliances — Elementor Widgets ===
Contributors: smg
Requires at least: 6.0
Tested up to: 6.6
Requires PHP: 7.4
Stable tag: 0.4.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Custom Elementor widgets that recreate the SMG Bertazzoni Pro Series product
landing page pixel-for-pixel, with WooCommerce product binding.

== Description ==

A zero-build, Elementor Free–compatible plugin. Each section of the product
page is its own custom widget with full typography, colour, background, border,
shadow, spacing and hover controls. No stock Elementor widgets are reused.

Product-bound widgets (buy panel, finishes) integrate with WooCommerce variable
products, mapping product variations to the "finish" selector.

== Requirements ==

* Elementor 3.5.0+ (Free)
* WooCommerce (only for product-bound widgets)

== Changelog ==

= 0.4.1 =
* Responsive sweep: per-device controls added across widgets — trust divider
  Show/Hide (with a "Default" state that no longer overrides the built-in
  mobile behaviour), hero grid gap/padding + swatch columns, panel/chips gaps,
  testimonials gap + stage height, showcase content padding, why-grid gaps +
  stats columns, finish-cards columns/gap, checklist columns/row padding +
  grid gap, specs/FAQ gaps, comparison cell padding, delivery columns/padding.
* Trust divider mobile behaviour now matches the original (row-end dividers
  hidden at 2-column, all hidden on small phones).
* Reduced-motion glow hide hardened against control overrides.

= 0.4.0 =
* Phase 3, seven editorial widgets: "SMG Why Grid", "SMG Finish Cards"
  (syncs with the Hero Buy Panel), "SMG What's Included",
  "SMG Specifications" (grouped accordion, "On request" values),
  "SMG Comparison Table", "SMG Delivery & Support", "SMG FAQ" (optional
  FAQPage JSON-LD schema).
* Shared accordion styles + toggle behaviour added to base.css / engine.js.

= 0.3.0 =
* Phase 2: "SMG Function Panel (LCD)" — interactive cooking-function chips
  with animated temperature count-up.
* "SMG Testimonials" — rotating card carousel, dot navigation, autoplay
  (reduced-motion aware), brand logo row.
* "SMG Video Showcase" — full-bleed looping video, scrim, parallax, CTAs.

= 0.2.0 =
* Phase 1: "SMG Hero Buy Panel" widget — product gallery, LCD price, finish
  swatches, reassurance line, full style/hover controls.
* WooCommerce service: variation→finish resolver (per-finish galleries via
  `_smg_gallery_ids`), variation-aware AJAX add-to-cart, cart-count fragments.
* One-click demo-product seeder (WooCommerce → SMG Demo Product).
* Base: cursor-FX + image-placeholder + toast styles (original parity).

= 0.1.0 =
* Phase 0: plugin foundation (bootstrap, dependency checks, design tokens,
  shared interaction engine, base widget + reusable style-control helpers) and
  the first reference widget, "SMG Trust Row".
