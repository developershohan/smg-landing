# Adding a widget

Every section of the landing page is one self-contained widget. Adding a new one
is three steps.

## 1. Create the folder

```
widgets/<slug>/
  class-<slug>.php     required
  style.css            optional (loaded only when the widget is used)
  script.js            optional (depends on the shared engine)
```

`<slug>` is kebab-case, e.g. `hero-buy-panel`.

## 2. Write the class

- Namespace: `SMG\Appliances\Widgets`
- Class name: StudlyCase of the slug, e.g. `Hero_Buy_Panel`
- Extend `SMG\Appliances\Abstracts\Base_Widget`
- `get_name()` **must** return `smg-<slug>` (the base class derives the folder,
  asset handles and CSS prefix from it).

```php
namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

class Hero_Buy_Panel extends Base_Widget {

    public function get_name()  { return 'smg-hero-buy-panel'; }
    public function get_title() { return esc_html__( 'SMG Hero Buy Panel', 'smg-appliances' ); }
    public function get_icon()  { return 'eicon-single-page'; }

    protected function register_controls() {
        // Content controls…

        // Style controls — reuse the shared helpers:
        $this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-hero' );
        $this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-hero__title' );
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        // Echo markup using .smg-* classes + data-smg-* engine hooks.
        // ALWAYS escape: esc_html(), esc_attr(), esc_url(), wp_kses_post().
    }
}
```

## 3. Register it

Add the slug to the `$widgets` array in
`includes/class-widgets-manager.php`:

```php
private $widgets = array(
    'trust-row',
    'hero-buy-panel', // ← new
);
```

That's it — no central asset list to touch.

---

## Conventions

- **CSS classes** are BEM under a `smg-` prefix: `.smg-hero`, `.smg-hero__title`,
  `.smg-hero--dark`.
- **Design tokens** come from `assets/css/tokens.css` (`--smg-*`). Use them in
  `style.css` so defaults stay pixel-perfect and re-skinnable.
- **The variable bridge:** don't hard-code control defaults that duplicate the
  tokens. Leave Style controls empty; the token look is the default, controls
  override on top.
- **Animations** are opt-in via attributes read by `engine.js`:
  `data-smg-reveal="up|left|right|mask"`, `data-smg-stagger`, `data-smg-glow`
  (with an inner `.smg-glow`), `data-smg-parallax`, `data-smg-fx="card|zoom"`.
- **Reuse the style helpers** in `trait-style-controls.php` for consistent
  Normal/Hover controls across widgets.
- **Escape all output** and wrap user-facing strings in `esc_html__( …,
  'smg-appliances' )` for i18n.
- **Reference widget:** copy `widgets/trust-row/` as a starting point — it shows
  a repeater, responsive controls, dividers, and the style helpers end to end.

## Coding standards

Follow the [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/).
Tabs for indentation, Yoda-free conditionals are fine, docblock every method.
