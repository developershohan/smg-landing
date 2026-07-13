<?php
/**
 * Plugin bootstrap.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances;

defined( 'ABSPATH' ) || exit;

/**
 * Main plugin controller (singleton).
 *
 * Loads the core services and prints admin notices when a dependency is
 * missing. Nothing here references Elementor's PHP classes at load time —
 * those are only touched inside Elementor-gated hooks (see Widgets_Manager) —
 * so this file is safe to load even when Elementor is inactive.
 */
final class Plugin {

	/**
	 * Singleton instance.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Retrieve / create the singleton.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		$this->includes();
		$this->hooks();
	}

	/**
	 * Load core service classes.
	 */
	private function includes() {
		require_once SMG_APPLIANCES_PATH . 'includes/class-assets.php';
		require_once SMG_APPLIANCES_PATH . 'includes/class-widgets-manager.php';
		require_once SMG_APPLIANCES_PATH . 'includes/class-woo.php';
		require_once SMG_APPLIANCES_PATH . 'includes/class-seeder.php';
	}

	/**
	 * Register WordPress hooks.
	 */
	private function hooks() {
		Assets::instance();
		Widgets_Manager::instance();
		Woo::instance();    // No-ops internally when WooCommerce is absent.
		Seeder::instance(); // Same.

		add_action( 'init', array( $this, 'load_textdomain' ) );
		add_action( 'admin_notices', array( $this, 'admin_notices' ) );
	}

	/**
	 * Load translations.
	 */
	public function load_textdomain() {
		load_plugin_textdomain(
			'smg-appliances',
			false,
			dirname( plugin_basename( SMG_APPLIANCES_FILE ) ) . '/languages'
		);
	}

	/**
	 * Dependency notices. Runs late (admin_notices), by which point every
	 * plugin is loaded, so the checks are accurate.
	 */
	public function admin_notices() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$name = 'SMG Appliances — Elementor Widgets';

		if ( ! did_action( 'elementor/loaded' ) ) {
			$this->notice(
				sprintf(
					/* translators: 1: plugin name, 2: dependency name. */
					esc_html__( '“%1$s” requires %2$s to be installed and active.', 'smg-appliances' ),
					$name,
					'Elementor'
				)
			);
			return;
		}

		if ( defined( 'ELEMENTOR_VERSION' ) && ! version_compare( ELEMENTOR_VERSION, SMG_APPLIANCES_MIN_ELEMENTOR, '>=' ) ) {
			$this->notice(
				sprintf(
					/* translators: 1: plugin name, 2: required version. */
					esc_html__( '“%1$s” requires Elementor %2$s or higher.', 'smg-appliances' ),
					$name,
					SMG_APPLIANCES_MIN_ELEMENTOR
				)
			);
		}

		if ( ! class_exists( 'WooCommerce' ) ) {
			$this->notice(
				sprintf(
					/* translators: %s: plugin name. */
					esc_html__( '“%s”: WooCommerce is not active. Editorial widgets work fine, but product-bound widgets (buy panel, finishes) need WooCommerce.', 'smg-appliances' ),
					$name
				),
				'warning'
			);
		}
	}

	/**
	 * Print a dismissible-less admin notice.
	 *
	 * @param string $message Notice text (already translated/escaped by caller for placeholders).
	 * @param string $type    WordPress notice type: error|warning|success|info.
	 */
	private function notice( $message, $type = 'error' ) {
		printf(
			'<div class="notice notice-%1$s"><p>%2$s</p></div>',
			esc_attr( $type ),
			esc_html( $message )
		);
	}
}
