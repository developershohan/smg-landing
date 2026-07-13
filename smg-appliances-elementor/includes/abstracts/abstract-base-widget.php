<?php
/**
 * Base class every SMG widget extends.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Abstracts;

use Elementor\Widget_Base;
use SMG\Appliances\Traits\Style_Controls;

defined( 'ABSPATH' ) || exit;

/**
 * Base_Widget
 *
 * Centralises the things every widget shares:
 *   - the "SMG Appliances" panel category,
 *   - self-registration of the widget's own style.css / script.js (convention:
 *     widgets/<slug>/style.css and script.js, where <slug> = get_name() minus
 *     the "smg-" prefix),
 *   - dependency wiring so Elementor conditionally loads assets only when the
 *     widget is on the page,
 *   - the reusable Style_Controls helper methods.
 */
abstract class Base_Widget extends Widget_Base {

	use Style_Controls;

	/**
	 * Constructor. Registers this widget's own assets on instantiation.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget args.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->register_widget_assets();
	}

	/**
	 * All SMG widgets live in one panel category.
	 *
	 * @return string[]
	 */
	public function get_categories() {
		return array( \SMG\Appliances\Widgets_Manager::CATEGORY );
	}

	/**
	 * Whether this widget uses the shared interaction engine (reveal, glow,
	 * parallax, cursor FX). Override and return false for purely static widgets.
	 *
	 * @return bool
	 */
	protected function uses_engine() {
		return true;
	}

	/**
	 * Folder slug for this widget (get_name() without the "smg-" prefix).
	 *
	 * @return string
	 */
	protected function slug() {
		return str_replace( 'smg-', '', $this->get_name() );
	}

	/**
	 * Register the per-widget style.css / script.js if present.
	 */
	protected function register_widget_assets() {
		$slug = $this->slug();

		$style_rel = "widgets/{$slug}/style.css";
		if ( file_exists( SMG_APPLIANCES_PATH . $style_rel ) ) {
			wp_register_style(
				"smg-widget-{$slug}",
				SMG_APPLIANCES_URL . $style_rel,
				array( \SMG\Appliances\Assets::HANDLE_BASE ),
				SMG_APPLIANCES_VERSION
			);
		}

		$script_rel = "widgets/{$slug}/script.js";
		if ( file_exists( SMG_APPLIANCES_PATH . $script_rel ) ) {
			wp_register_script(
				"smg-widget-{$slug}",
				SMG_APPLIANCES_URL . $script_rel,
				array( \SMG\Appliances\Assets::HANDLE_ENGINE ),
				SMG_APPLIANCES_VERSION,
				true
			);
		}
	}

	/**
	 * Styles this widget needs. Elementor enqueues these only on pages where
	 * the widget is present.
	 *
	 * @return string[]
	 */
	public function get_style_depends() {
		$slug = $this->slug();
		$deps = array( \SMG\Appliances\Assets::HANDLE_BASE );

		if ( wp_style_is( "smg-widget-{$slug}", 'registered' ) ) {
			$deps[] = "smg-widget-{$slug}";
		}
		return $deps;
	}

	/**
	 * Scripts this widget needs.
	 *
	 * @return string[]
	 */
	public function get_script_depends() {
		$slug = $this->slug();
		$deps = array();

		if ( $this->uses_engine() ) {
			$deps[] = \SMG\Appliances\Assets::HANDLE_ENGINE;
		}
		if ( wp_script_is( "smg-widget-{$slug}", 'registered' ) ) {
			$deps[] = "smg-widget-{$slug}";
		}
		return $deps;
	}
}
