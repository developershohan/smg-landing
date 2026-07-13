<?php
/**
 * Shared asset registration (design tokens, base styles, interaction engine).
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the shared handles used across every widget.
 *
 * Nothing is *enqueued* here. Each widget declares its dependencies through
 * Base_Widget::get_style_depends() / get_script_depends(), so Elementor only
 * loads a handle on pages where a widget that needs it is actually present.
 */
final class Assets {

	const HANDLE_FONTS  = 'smg-fonts';
	const HANDLE_TOKENS = 'smg-tokens';
	const HANDLE_BASE   = 'smg-base';
	const HANDLE_ENGINE = 'smg-engine';

	/**
	 * Singleton instance.
	 *
	 * @var Assets|null
	 */
	private static $instance = null;

	/**
	 * Retrieve / create the singleton.
	 *
	 * @return Assets
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor. Registers on both the standard frontend hook and Elementor's
	 * frontend hook so the handles exist in the editor preview iframe too.
	 */
	private function __construct() {
		add_action( 'wp_enqueue_scripts', array( $this, 'register' ), 5 );
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register' ) );
	}

	/**
	 * Register shared styles/scripts (idempotent).
	 */
	public function register() {
		if ( wp_style_is( self::HANDLE_TOKENS, 'registered' ) ) {
			return;
		}

		/**
		 * Filter whether the Google Fonts stylesheet is enqueued.
		 * Return false to self-host fonts (drop them in assets/fonts/ and
		 * add @font-face rules to tokens.css).
		 *
		 * @param bool $enabled Default true.
		 */
		if ( apply_filters( 'smg_appliances_enqueue_google_fonts', true ) ) {
			wp_register_style(
				self::HANDLE_FONTS,
				'https://fonts.googleapis.com/css2?family=Archivo+Expanded:wght@600;700;800;900&family=Archivo:wght@500;600;700&family=DM+Mono:wght@400;500&family=Inter:wght@400;500;600&display=swap',
				array(),
				null // Google versions the URL itself.
			);
		}

		wp_register_style( self::HANDLE_TOKENS, SMG_APPLIANCES_ASSETS . 'css/tokens.css', array(), SMG_APPLIANCES_VERSION );

		$base_deps = array( self::HANDLE_TOKENS );
		if ( wp_style_is( self::HANDLE_FONTS, 'registered' ) ) {
			$base_deps[] = self::HANDLE_FONTS;
		}
		wp_register_style( self::HANDLE_BASE, SMG_APPLIANCES_ASSETS . 'css/base.css', $base_deps, SMG_APPLIANCES_VERSION );

		wp_register_script( self::HANDLE_ENGINE, SMG_APPLIANCES_ASSETS . 'js/engine.js', array(), SMG_APPLIANCES_VERSION, true );
	}
}
