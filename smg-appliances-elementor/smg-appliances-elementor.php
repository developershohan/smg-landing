<?php
/**
 * Plugin Name:       SMG Appliances — Elementor Widgets
 * Plugin URI:        https://example.com/smg-appliances-elementor
 * Description:       Custom Elementor widgets that recreate the SMG "Bertazzoni Pro Series" product landing page pixel-for-pixel, with WooCommerce product binding. Zero-build, Elementor Free compatible.
 * Version:           0.4.1
 * Author:            SMG
 * Author URI:        https://example.com
 * Text Domain:       smg-appliances
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 *
 * @package SMG\Appliances
 *
 * ---------------------------------------------------------------------------
 * ARCHITECTURE (read me first)
 * ---------------------------------------------------------------------------
 * This plugin is intentionally "zero-build": plain PHP + hand-written CSS/JS,
 * no npm / composer / webpack. Any developer can open a widget folder and edit.
 *
 *   includes/            Core plumbing (bootstrap, assets, widget registry).
 *   includes/abstracts/  Base_Widget every widget extends.
 *   includes/traits/     Reusable Elementor control groups (style, hover, ...).
 *   widgets/<slug>/      One self-contained widget: class + style.css (+ script.js).
 *   assets/css/          tokens.css  = the design system (ported :root variables).
 *                        base.css    = shared primitives (.smg-wrap, buttons, type...).
 *   assets/js/engine.js  = shared interaction engine (reveal, glow, parallax, FX).
 *
 * FIDELITY MODEL ("variable bridge"): each widget's style.css reproduces the
 * original design using the central --smg-* tokens, so it is pixel-perfect with
 * zero configuration. Elementor Style controls then override on top (empty by
 * default → token look preserved; set a control → per-instance override).
 *
 * ADDING A WIDGET: see CONTRIBUTING.md — create widgets/<slug>/, add <slug> to
 * the list in includes/class-widgets-manager.php. That's it.
 * ---------------------------------------------------------------------------
 */

defined( 'ABSPATH' ) || exit;

define( 'SMG_APPLIANCES_VERSION', '0.4.1' );
define( 'SMG_APPLIANCES_FILE', __FILE__ );
define( 'SMG_APPLIANCES_PATH', plugin_dir_path( __FILE__ ) );
define( 'SMG_APPLIANCES_URL', plugin_dir_url( __FILE__ ) );
define( 'SMG_APPLIANCES_ASSETS', SMG_APPLIANCES_URL . 'assets/' );

// Minimum supported versions.
define( 'SMG_APPLIANCES_MIN_ELEMENTOR', '3.5.0' );
define( 'SMG_APPLIANCES_MIN_PHP', '7.4' );

require_once SMG_APPLIANCES_PATH . 'includes/class-plugin.php';

/**
 * Boot the plugin once all plugins are loaded (so Elementor / WooCommerce
 * availability can be detected reliably, regardless of plugin load order).
 */
add_action( 'plugins_loaded', array( '\SMG\Appliances\Plugin', 'instance' ) );
