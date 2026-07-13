<?php
/**
 * Widget registry — registers the Elementor category and every SMG widget.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances;

defined( 'ABSPATH' ) || exit;

/**
 * Discovers and registers widgets.
 *
 * TO ADD A WIDGET: create widgets/<slug>/class-<slug>.php with a class named
 * SMG\Appliances\Widgets\<Studly_Slug> extending Base_Widget, then add '<slug>'
 * to the $widgets array below. (See CONTRIBUTING.md.)
 */
final class Widgets_Manager {

	const CATEGORY = 'smg-appliances';

	/**
	 * Ordered list of widget slugs to register.
	 *
	 * @var string[]
	 */
	private $widgets = array(
		'hero-buy-panel',
		'trust-row',
		'testimonials',
		'video-showcase',
		'function-panel',
		'why-grid',
		'finish-cards',
		'included',
		'specs',
		'comparison',
		'delivery',
		'faq',
		// Phase 4: 'header', 'announcement-bar', 'footer', 'sticky-cta'.
	);

	/**
	 * Singleton instance.
	 *
	 * @var Widgets_Manager|null
	 */
	private static $instance = null;

	/**
	 * Retrieve / create the singleton.
	 *
	 * @return Widgets_Manager
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor. Hooks are Elementor-gated: they only fire when Elementor is
	 * active, so this class never touches Elementor classes when it shouldn't.
	 */
	private function __construct() {
		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
	}

	/**
	 * Register the "SMG Appliances" panel category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			self::CATEGORY,
			array(
				'title' => esc_html__( 'SMG Appliances', 'smg-appliances' ),
				'icon'  => 'eicon-products',
			)
		);
	}

	/**
	 * Register every widget in $this->widgets.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		// Safe to require here: this hook only runs when Elementor is loaded.
		require_once SMG_APPLIANCES_PATH . 'includes/traits/trait-style-controls.php';
		require_once SMG_APPLIANCES_PATH . 'includes/abstracts/abstract-base-widget.php';

		foreach ( $this->widgets as $slug ) {
			$file = SMG_APPLIANCES_PATH . "widgets/{$slug}/class-{$slug}.php";
			if ( ! file_exists( $file ) ) {
				continue;
			}
			require_once $file;

			$class = $this->slug_to_class( $slug );
			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	}

	/**
	 * Convert a widget slug to its fully-qualified class name.
	 * e.g. "trust-row" => "SMG\Appliances\Widgets\Trust_Row".
	 *
	 * @param string $slug Widget slug.
	 * @return string
	 */
	private function slug_to_class( $slug ) {
		$studly = str_replace( ' ', '_', ucwords( str_replace( '-', ' ', $slug ) ) );
		return 'SMG\\Appliances\\Widgets\\' . $studly;
	}
}
