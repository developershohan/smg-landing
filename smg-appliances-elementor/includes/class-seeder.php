<?php
/**
 * Demo-product seeder.
 *
 * Adds a "SMG Demo Product" page under the WooCommerce admin menu with a
 * one-click button that creates the Bertazzoni demo oven as a proper
 * WooCommerce *variable* product:
 *
 *   - global "Finish" attribute (pa_finish) with two terms, each carrying a
 *     `smg_swatch` term meta (the CSS gradient used by the finish swatches),
 *   - the parent product with description, featured image + shared gallery,
 *   - two variations (Stainless Steel / Carbonio) with price, SKU, image and
 *     a per-variation `_smg_gallery_ids` meta (per-finish gallery — a concept
 *     core WooCommerce lacks; the Woo resolver reads it back),
 *   - images sideloaded once from assets/img/seed/ (re-used on re-run).
 *
 * Everything is idempotent: re-running never duplicates products, terms or
 * attachments.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances;

defined( 'ABSPATH' ) || exit;

/**
 * Seeder
 */
final class Seeder {

	const OPTION      = 'smg_appliances_demo_product_id';
	const PAGE_SLUG   = 'smg-demo-product';
	const ACTION      = 'smg_seed_demo_product';
	const PARENT_SKU  = 'F6011PRO';

	/**
	 * Singleton instance.
	 *
	 * @var Seeder|null
	 */
	private static $instance = null;

	/**
	 * Retrieve / create the singleton.
	 *
	 * @return Seeder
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
		add_action( 'admin_menu', array( $this, 'register_page' ), 60 );
		add_action( 'admin_post_' . self::ACTION, array( $this, 'handle_seed_request' ) );
	}

	/**
	 * The demo product's data (single source of truth for the seeder).
	 *
	 * @return array
	 */
	private function blueprint() {
		return array(
			'name'        => 'Bertazzoni Professional Series 60cm Built-In Pyrolytic Oven',
			'short'       => 'A professional-grade electric oven with a clear LCD display, 11 cooking functions and pyrolytic self-cleaning. Built to sit flush in a standard 60cm housing.',
			'description' => 'The Professional Series 60cm built-in pyrolytic oven pairs a flat metal front and clear LCD display with 11 cooking functions, a 76-litre cavity over 5 shelf levels, an infrared grill and a food probe. The quadruple-glazed, cool-touch door closes softly, and the pyrolytic cycle burns residue to a fine ash you simply wipe away.',
			'images'      => array(
				'oven-stainless'       => array( 'file' => 'oven-stainless.jpg', 'alt' => 'Bertazzoni Pro Series stainless steel oven, front view' ),
				'oven-carbonio'        => array( 'file' => 'oven-carbonio.jpg', 'alt' => 'Bertazzoni Pro Series Carbonio matt black oven, front view' ),
				'oven-detail'          => array( 'file' => 'oven-detail.jpg', 'alt' => 'Close-up of the oven door, handle and LCD display' ),
				'oven-builtin'         => array( 'file' => 'oven-builtin.jpg', 'alt' => 'Oven built into a fitted kitchen run' ),
				'oven-stainless-angle' => array( 'file' => 'oven-stainless-angle.jpg', 'alt' => 'Bertazzoni Pro Series stainless oven, angled view' ),
			),
			'gallery'     => array( 'oven-detail', 'oven-builtin', 'oven-stainless-angle' ),
			'finishes'    => array(
				array(
					'term'    => 'Stainless Steel',
					'swatch'  => 'linear-gradient(135deg,#e9e9ea,#b9bbbd 55%,#8f9193)',
					'sku'     => 'F6011PROPLX',
					'price'   => '845.06',
					'image'   => 'oven-stainless',
					'gallery' => array( 'oven-detail', 'oven-builtin', 'oven-stainless-angle' ),
				),
				array(
					'term'    => 'Carbonio (Matt Black)',
					'swatch'  => 'linear-gradient(135deg,#3a3a3c,#222224 55%,#161617)',
					'sku'     => 'F6011PROPLN',
					'price'   => '939.06',
					'image'   => 'oven-carbonio',
					'gallery' => array( 'oven-detail', 'oven-builtin' ),
				),
			),
		);
	}

	/* =========================================================
	 * Admin page
	 * ========================================================= */

	/**
	 * Register the submenu page under WooCommerce.
	 */
	public function register_page() {
		if ( ! Woo::is_active() ) {
			return;
		}

		add_submenu_page(
			'woocommerce',
			esc_html__( 'SMG Demo Product', 'smg-appliances' ),
			esc_html__( 'SMG Demo Product', 'smg-appliances' ),
			'manage_woocommerce',
			self::PAGE_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Render the admin page.
	 */
	public function render_page() {
		$product_id = $this->seeded_product_id();
		$result     = isset( $_GET['smg-seeded'] ) ? sanitize_text_field( wp_unslash( $_GET['smg-seeded'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- display only.
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'SMG Demo Product', 'smg-appliances' ); ?></h1>

			<?php if ( '1' === $result ) : ?>
				<div class="notice notice-success"><p><?php esc_html_e( 'Demo product created.', 'smg-appliances' ); ?></p></div>
			<?php elseif ( '0' === $result ) : ?>
				<div class="notice notice-error"><p><?php esc_html_e( 'Seeding failed — see the error below or your debug log.', 'smg-appliances' ); ?></p>
				<?php if ( isset( $_GET['smg-error'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
					<p><code><?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['smg-error'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?></code></p>
				<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( $product_id ) : ?>
				<p><?php esc_html_e( 'The demo oven exists as a WooCommerce variable product. The Hero Buy Panel widget uses it as its default product.', 'smg-appliances' ); ?></p>
				<p>
					<a class="button button-primary" href="<?php echo esc_url( get_edit_post_link( $product_id ) ); ?>"><?php esc_html_e( 'Edit product', 'smg-appliances' ); ?></a>
					<a class="button" href="<?php echo esc_url( get_permalink( $product_id ) ); ?>"><?php esc_html_e( 'View product', 'smg-appliances' ); ?></a>
				</p>
			<?php else : ?>
				<p><?php esc_html_e( 'One click creates the Bertazzoni Pro Series demo oven:', 'smg-appliances' ); ?></p>
				<ul style="list-style:disc;padding-left:1.4em">
					<li><?php esc_html_e( 'Global “Finish” attribute with Stainless Steel and Carbonio (Matt Black) terms (incl. swatch gradients)', 'smg-appliances' ); ?></li>
					<li><?php esc_html_e( 'Variable product with description, featured image and gallery', 'smg-appliances' ); ?></li>
					<li><?php esc_html_e( 'Two variations — £845.06 (F6011PROPLX) and £939.06 (F6011PROPLN) — each with its own image and per-finish gallery', 'smg-appliances' ); ?></li>
					<li><?php esc_html_e( 'Product photos imported into the Media Library (re-used, never duplicated)', 'smg-appliances' ); ?></li>
				</ul>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>" />
					<?php wp_nonce_field( self::ACTION ); ?>
					<?php submit_button( esc_html__( 'Create demo product', 'smg-appliances' ) ); ?>
				</form>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * admin-post handler.
	 */
	public function handle_seed_request() {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'You are not allowed to do that.', 'smg-appliances' ) );
		}
		check_admin_referer( self::ACTION );

		$back = admin_url( 'admin.php?page=' . self::PAGE_SLUG );

		try {
			$this->seed();
			$back = add_query_arg( 'smg-seeded', '1', $back );
		} catch ( \Exception $e ) {
			$back = add_query_arg(
				array(
					'smg-seeded' => '0',
					'smg-error'  => rawurlencode( $e->getMessage() ),
				),
				$back
			);
		}

		wp_safe_redirect( $back );
		exit;
	}

	/* =========================================================
	 * Seeding
	 * ========================================================= */

	/**
	 * ID of the seeded product, if it exists (option first, then parent SKU —
	 * so it survives option loss and never duplicates).
	 *
	 * @return int 0 when not seeded.
	 */
	public function seeded_product_id() {
		if ( ! Woo::is_active() ) {
			return 0;
		}

		$id = (int) get_option( self::OPTION, 0 );
		if ( $id && wc_get_product( $id ) ) {
			return $id;
		}

		$id = (int) wc_get_product_id_by_sku( self::PARENT_SKU );
		if ( $id ) {
			update_option( self::OPTION, $id );
		}
		return $id;
	}

	/**
	 * Create the demo product (idempotent).
	 *
	 * @return int Product ID.
	 * @throws \Exception When WooCommerce is missing or a step fails.
	 */
	public function seed() {
		if ( ! Woo::is_active() ) {
			throw new \Exception( 'WooCommerce is not active.' );
		}

		$existing = $this->seeded_product_id();
		if ( $existing ) {
			return $existing;
		}

		$blueprint = $this->blueprint();

		$taxonomy = $this->ensure_finish_attribute();
		$terms    = $this->ensure_finish_terms( $taxonomy, $blueprint['finishes'] );
		$images   = $this->import_images( $blueprint['images'] );

		// ---- Parent product -------------------------------------------------
		$attribute = new \WC_Product_Attribute();
		$attribute->set_id( wc_attribute_taxonomy_id_by_name( 'finish' ) );
		$attribute->set_name( $taxonomy );
		$attribute->set_options( wp_list_pluck( $terms, 'term_id' ) );
		$attribute->set_position( 0 );
		$attribute->set_visible( true );
		$attribute->set_variation( true );

		$product = new \WC_Product_Variable();
		$product->set_name( $blueprint['name'] );
		$product->set_sku( self::PARENT_SKU );
		$product->set_status( 'publish' );
		$product->set_short_description( $blueprint['short'] );
		$product->set_description( $blueprint['description'] );
		$product->set_attributes( array( $attribute ) );

		if ( isset( $images['oven-stainless'] ) ) {
			$product->set_image_id( $images['oven-stainless'] );
		}
		$gallery_ids = array();
		foreach ( $blueprint['gallery'] as $key ) {
			if ( isset( $images[ $key ] ) ) {
				$gallery_ids[] = $images[ $key ];
			}
		}
		$product->set_gallery_image_ids( $gallery_ids );

		$product_id = $product->save();
		if ( ! $product_id ) {
			throw new \Exception( 'Could not create the parent product.' );
		}

		// ---- Variations -----------------------------------------------------
		$default_slug = '';
		foreach ( $blueprint['finishes'] as $i => $finish ) {
			$slug = $terms[ $finish['term'] ]['slug'];
			if ( 0 === $i ) {
				$default_slug = $slug;
			}

			$variation = new \WC_Product_Variation();
			$variation->set_parent_id( $product_id );
			$variation->set_attributes( array( $taxonomy => $slug ) );
			$variation->set_regular_price( $finish['price'] );
			$variation->set_sku( $finish['sku'] );
			$variation->set_manage_stock( false );
			$variation->set_stock_status( 'instock' );
			$variation->set_status( 'publish' );

			if ( isset( $images[ $finish['image'] ] ) ) {
				$variation->set_image_id( $images[ $finish['image'] ] );
			}

			$variation_id = $variation->save();
			if ( ! $variation_id ) {
				throw new \Exception( sprintf( 'Could not create the "%s" variation.', $finish['term'] ) );
			}

			// Per-finish gallery (read back by Woo::get_finish_images()).
			$variation_gallery = array();
			foreach ( $finish['gallery'] as $key ) {
				if ( isset( $images[ $key ] ) ) {
					$variation_gallery[] = $images[ $key ];
				}
			}
			update_post_meta( $variation_id, '_smg_gallery_ids', $variation_gallery );
		}

		// Default to the first finish; sync price ranges.
		if ( $default_slug ) {
			$product = wc_get_product( $product_id );
			$product->set_default_attributes( array( $taxonomy => $default_slug ) );
			$product->save();
		}
		\WC_Product_Variable::sync( $product_id );

		update_option( self::OPTION, $product_id );

		return $product_id;
	}

	/**
	 * Make sure the global "Finish" attribute exists; return its taxonomy name.
	 *
	 * @return string e.g. 'pa_finish'.
	 * @throws \Exception On failure.
	 */
	private function ensure_finish_attribute() {
		$taxonomy = wc_attribute_taxonomy_name( 'finish' ); // 'pa_finish'.

		if ( ! wc_attribute_taxonomy_id_by_name( 'finish' ) ) {
			$result = wc_create_attribute(
				array(
					'name'         => 'Finish',
					'slug'         => 'finish',
					'type'         => 'select',
					'order_by'     => 'menu_order',
					'has_archives' => false,
				)
			);
			if ( is_wp_error( $result ) ) {
				throw new \Exception( 'Could not create the Finish attribute: ' . $result->get_error_message() );
			}
		}

		// Attribute taxonomies register on `init`; make it usable *this* request.
		if ( ! taxonomy_exists( $taxonomy ) ) {
			register_taxonomy( $taxonomy, array( 'product' ), array( 'hierarchical' => false, 'show_ui' => false ) );
		}

		return $taxonomy;
	}

	/**
	 * Insert (or fetch) the finish terms, storing the swatch gradient as
	 * `smg_swatch` term meta.
	 *
	 * @param string $taxonomy Attribute taxonomy.
	 * @param array  $finishes Blueprint finishes.
	 * @return array<string,array{term_id:int,slug:string}> Keyed by term name.
	 * @throws \Exception On failure.
	 */
	private function ensure_finish_terms( $taxonomy, $finishes ) {
		$terms = array();

		foreach ( $finishes as $finish ) {
			$name     = $finish['term'];
			$existing = get_term_by( 'name', $name, $taxonomy );

			if ( $existing && ! is_wp_error( $existing ) ) {
				$term_id = (int) $existing->term_id;
				$slug    = $existing->slug;
			} else {
				$inserted = wp_insert_term( $name, $taxonomy );
				if ( is_wp_error( $inserted ) ) {
					throw new \Exception( sprintf( 'Could not create term "%s": %s', $name, $inserted->get_error_message() ) );
				}
				$term_id = (int) $inserted['term_id'];
				$term    = get_term( $term_id, $taxonomy );
				$slug    = ( $term && ! is_wp_error( $term ) ) ? $term->slug : sanitize_title( $name );
			}

			update_term_meta( $term_id, 'smg_swatch', $finish['swatch'] );

			$terms[ $name ] = array(
				'term_id' => $term_id,
				'slug'    => $slug,
			);
		}

		return $terms;
	}

	/**
	 * Sideload the bundled photos into the Media Library. Attachments are
	 * tagged with `_smg_seed_image` meta so re-runs re-use them.
	 *
	 * @param array $images Blueprint images (key => { file, alt }).
	 * @return array<string,int> key => attachment ID.
	 * @throws \Exception When a file cannot be imported.
	 */
	private function import_images( $images ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$ids = array();

		foreach ( $images as $key => $image ) {
			// Re-use an already-imported copy.
			$found = get_posts(
				array(
					'post_type'      => 'attachment',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'meta_key'       => '_smg_seed_image', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				)
			);
			if ( $found ) {
				$ids[ $key ] = (int) $found[0];
				continue;
			}

			$path = SMG_APPLIANCES_PATH . 'assets/img/seed/' . $image['file'];
			if ( ! file_exists( $path ) ) {
				throw new \Exception( sprintf( 'Seed image missing: %s', $image['file'] ) );
			}

			$contents = file_get_contents( $path ); // phpcs:ignore WordPressVIPMinimum.Performance.FetchingRemoteData.FileGetContentsUnknown -- local bundled file.
			$upload   = wp_upload_bits( $image['file'], null, $contents );
			if ( ! empty( $upload['error'] ) ) {
				throw new \Exception( sprintf( 'Upload failed for %s: %s', $image['file'], $upload['error'] ) );
			}

			$attachment_id = wp_insert_attachment(
				array(
					'post_mime_type' => wp_check_filetype( $upload['file'] )['type'],
					'post_title'     => sanitize_text_field( $image['alt'] ),
					'post_status'    => 'inherit',
				),
				$upload['file']
			);
			if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
				throw new \Exception( sprintf( 'Could not create attachment for %s.', $image['file'] ) );
			}

			wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
			update_post_meta( $attachment_id, '_wp_attachment_image_alt', $image['alt'] );
			update_post_meta( $attachment_id, '_smg_seed_image', $key );

			$ids[ $key ] = (int) $attachment_id;
		}

		return $ids;
	}
}
