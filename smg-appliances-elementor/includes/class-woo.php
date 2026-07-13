<?php
/**
 * WooCommerce integration service.
 *
 * Responsibilities:
 *  - Resolve a WooCommerce product into the "finishes" config the widgets
 *    consume (variation → finish mapping, per-finish gallery/price/SKU/stock).
 *  - AJAX add-to-cart endpoint (variation-aware) used by the buy-panel widget.
 *  - Cart-count fragment so themes/widgets showing [data-smg-cart-count]
 *    update automatically after any add-to-cart.
 *
 * Every public method no-ops gracefully when WooCommerce is inactive, so the
 * rest of the plugin never needs to guard.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances;

defined( 'ABSPATH' ) || exit;

/**
 * Woo
 */
final class Woo {

	/**
	 * Singleton instance.
	 *
	 * @var Woo|null
	 */
	private static $instance = null;

	/**
	 * Retrieve / create the singleton.
	 *
	 * @return Woo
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
		add_action( 'wp_ajax_smg_add_to_cart', array( $this, 'ajax_add_to_cart' ) );
		add_action( 'wp_ajax_nopriv_smg_add_to_cart', array( $this, 'ajax_add_to_cart' ) );
		add_filter( 'woocommerce_add_to_cart_fragments', array( $this, 'cart_count_fragment' ) );
	}

	/**
	 * Is WooCommerce active?
	 *
	 * @return bool
	 */
	public static function is_active() {
		return class_exists( 'WooCommerce' );
	}

	/* =========================================================
	 * Product → finishes resolver
	 * ========================================================= */

	/**
	 * Build the widget-facing config for a product.
	 *
	 * For a variable product, each variation becomes a "finish": its label
	 * comes from the finish attribute term, model = variation SKU, gallery =
	 * variation image + `_smg_gallery_ids` variation meta (falling back to the
	 * parent product gallery), price is the tax-correct display price.
	 *
	 * @param int    $product_id  WooCommerce product ID.
	 * @param string $finish_attr Optional attribute (taxonomy) that represents
	 *                            the finish, e.g. "finish" or "pa_finish".
	 *                            Empty = auto-detect (an attribute containing
	 *                            "finish", else the first variation attribute).
	 * @return array|null  { product_id, currency, finishes: [ … ] } or null.
	 */
	public function get_product_config( $product_id, $finish_attr = '' ) {
		if ( ! self::is_active() || ! $product_id ) {
			return null;
		}

		$product = wc_get_product( $product_id );
		if ( ! $product ) {
			return null;
		}

		$finishes = array();

		if ( $product->is_type( 'variable' ) ) {
			$attr_key = $this->resolve_finish_attribute( $product, $finish_attr );

			foreach ( $product->get_children() as $variation_id ) {
				$variation = wc_get_product( $variation_id );
				if ( ! $variation || ! $variation->exists() || 'publish' !== $variation->get_status() ) {
					continue;
				}

				$attrs = $variation->get_attributes(); // e.g. [ 'pa_finish' => 'stainless-steel' ].
				$slug  = ( $attr_key && isset( $attrs[ $attr_key ] ) ) ? $attrs[ $attr_key ] : '';
				$label = $slug;

				if ( $slug && taxonomy_exists( $attr_key ) ) {
					$term = get_term_by( 'slug', $slug, $attr_key );
					if ( $term && ! is_wp_error( $term ) ) {
						$label = $term->name;
					}
				}
				if ( '' === $label ) {
					$label = $variation->get_name();
				}

				$price = (float) wc_get_price_to_display( $variation );

				$finishes[] = array(
					'id'              => $slug ? $slug : 'variation-' . $variation_id,
					'label'           => $label,
					'model'           => $variation->get_sku(),
					'price'           => $price,
					'price_formatted' => $this->format_price( $price ),
					'variation_id'    => $variation_id,
					'in_stock'        => $variation->is_in_stock() && $variation->is_purchasable(),
					'swatch'          => $this->get_swatch_css( $slug, $attr_key ),
					'images'          => $this->get_finish_images( $variation, $product ),
				);
			}
		}

		// Simple product (or variable with no usable variations): one pseudo-finish.
		if ( empty( $finishes ) ) {
			$price = (float) wc_get_price_to_display( $product );

			$finishes[] = array(
				'id'              => 'default',
				'label'           => $product->get_name(),
				'model'           => $product->get_sku(),
				'price'           => $price,
				'price_formatted' => $this->format_price( $price ),
				'variation_id'    => 0,
				'in_stock'        => $product->is_in_stock() && $product->is_purchasable(),
				'swatch'          => '',
				'images'          => $this->get_product_images( $product ),
			);
		}

		return array(
			'product_id' => $product->get_id(),
			'currency'   => html_entity_decode( get_woocommerce_currency_symbol(), ENT_QUOTES, 'UTF-8' ),
			'finishes'   => $finishes,
		);
	}

	/**
	 * Work out which variation attribute is "the finish".
	 *
	 * @param \WC_Product_Variable $product     Variable product.
	 * @param string               $finish_attr User-supplied attribute name (may be '').
	 * @return string Attribute key as used in variation attribute arrays (e.g. 'pa_finish').
	 */
	private function resolve_finish_attribute( $product, $finish_attr ) {
		$keys = array_keys( $product->get_variation_attributes() );
		if ( empty( $keys ) ) {
			return '';
		}

		if ( $finish_attr ) {
			$wanted = sanitize_title( $finish_attr );
			foreach ( $keys as $key ) {
				if ( sanitize_title( $key ) === $wanted || sanitize_title( $key ) === 'pa_' . $wanted ) {
					return $key;
				}
			}
		}

		foreach ( $keys as $key ) {
			if ( false !== strpos( $key, 'finish' ) ) {
				return $key;
			}
		}

		return $keys[0];
	}

	/**
	 * Gallery for one variation: variation image first, then the variation's
	 * own `_smg_gallery_ids` meta, else the parent gallery. De-duplicated.
	 *
	 * @param \WC_Product $variation Variation product object.
	 * @param \WC_Product $parent    Parent product object.
	 * @return array[] Array of { src, alt }.
	 */
	private function get_finish_images( $variation, $parent ) {
		$ids = array();

		if ( $variation->get_image_id() ) {
			$ids[] = (int) $variation->get_image_id();
		}

		$meta = get_post_meta( $variation->get_id(), '_smg_gallery_ids', true );
		if ( is_array( $meta ) && $meta ) {
			$ids = array_merge( $ids, array_map( 'intval', $meta ) );
		} else {
			$ids = array_merge( $ids, array_map( 'intval', $parent->get_gallery_image_ids() ) );
			if ( empty( $ids ) && $parent->get_image_id() ) {
				$ids[] = (int) $parent->get_image_id();
			}
		}

		return $this->ids_to_images( array_values( array_unique( array_filter( $ids ) ) ) );
	}

	/**
	 * Featured image + gallery for a simple product.
	 *
	 * @param \WC_Product $product Product object.
	 * @return array[] Array of { src, alt }.
	 */
	private function get_product_images( $product ) {
		$ids = array();
		if ( $product->get_image_id() ) {
			$ids[] = (int) $product->get_image_id();
		}
		$ids = array_merge( $ids, array_map( 'intval', $product->get_gallery_image_ids() ) );

		return $this->ids_to_images( array_values( array_unique( array_filter( $ids ) ) ) );
	}

	/**
	 * Convert attachment IDs to { src, alt } pairs (placeholder if none).
	 *
	 * @param int[] $ids Attachment IDs.
	 * @return array[]
	 */
	private function ids_to_images( $ids ) {
		$images = array();

		foreach ( $ids as $id ) {
			$src = wp_get_attachment_image_url( $id, 'large' );
			if ( ! $src ) {
				continue;
			}
			$images[] = array(
				'src' => $src,
				'alt' => (string) get_post_meta( $id, '_wp_attachment_image_alt', true ),
			);
		}

		if ( empty( $images ) && function_exists( 'wc_placeholder_img_src' ) ) {
			$images[] = array(
				'src' => wc_placeholder_img_src( 'large' ),
				'alt' => '',
			);
		}

		return $images;
	}

	/**
	 * Swatch CSS background for a finish term. Order of precedence:
	 * term meta `smg_swatch` → built-in gradient map → filter.
	 *
	 * @param string $slug     Term slug (e.g. 'stainless-steel').
	 * @param string $taxonomy Attribute taxonomy (e.g. 'pa_finish').
	 * @return string CSS background value.
	 */
	private function get_swatch_css( $slug, $taxonomy ) {
		$css = '';

		if ( $slug && $taxonomy && taxonomy_exists( $taxonomy ) ) {
			$term = get_term_by( 'slug', $slug, $taxonomy );
			if ( $term && ! is_wp_error( $term ) ) {
				$css = (string) get_term_meta( $term->term_id, 'smg_swatch', true );
			}
		}

		if ( '' === $css && $slug ) {
			$map = array(
				'stainless' => 'linear-gradient(135deg,#e9e9ea,#b9bbbd 55%,#8f9193)',
				'steel'     => 'linear-gradient(135deg,#e9e9ea,#b9bbbd 55%,#8f9193)',
				'carbonio'  => 'linear-gradient(135deg,#3a3a3c,#222224 55%,#161617)',
				'black'     => 'linear-gradient(135deg,#3a3a3c,#222224 55%,#161617)',
				'white'     => 'linear-gradient(135deg,#ffffff,#eceae4 55%,#d8d4ca)',
			);
			foreach ( $map as $needle => $gradient ) {
				if ( false !== strpos( $slug, $needle ) ) {
					$css = $gradient;
					break;
				}
			}
		}

		if ( '' === $css ) {
			$css = '#c9c4b8';
		}

		/**
		 * Filter the swatch CSS background for a finish.
		 *
		 * @param string $css      CSS background value.
		 * @param string $slug     Finish term slug.
		 * @param string $taxonomy Attribute taxonomy.
		 */
		return apply_filters( 'smg_appliances_finish_swatch', $css, $slug, $taxonomy );
	}

	/**
	 * Format a price number using the store's decimal/thousand settings
	 * (symbol is rendered separately, LCD-style, like the original page).
	 *
	 * @param float $price Raw price.
	 * @return string
	 */
	public function format_price( $price ) {
		return number_format(
			(float) $price,
			wc_get_price_decimals(),
			wc_get_price_decimal_separator(),
			wc_get_price_thousand_separator()
		);
	}

	/**
	 * [ id => label ] options for the widget's product picker.
	 *
	 * @return array<int,string>
	 */
	public function get_products_for_picker() {
		if ( ! self::is_active() ) {
			return array();
		}

		/**
		 * Filter the query args used to populate the product picker.
		 * Raise 'limit' for large catalogues (or narrow by category).
		 *
		 * @param array $args wc_get_products() args.
		 */
		$args = apply_filters(
			'smg_appliances_product_picker_args',
			array(
				'status'  => 'publish',
				'limit'   => 200,
				'orderby' => 'title',
				'order'   => 'ASC',
				'type'    => array( 'variable', 'simple' ),
			)
		);

		$options = array();
		foreach ( wc_get_products( $args ) as $product ) {
			$options[ $product->get_id() ] = sprintf( '%s (#%d)', $product->get_name(), $product->get_id() );
		}
		return $options;
	}

	/* =========================================================
	 * AJAX add to cart
	 * ========================================================= */

	/**
	 * Variation-aware AJAX add-to-cart.
	 *
	 * Deliberately nonce-free, matching WooCommerce core's own public
	 * `wc-ajax=add_to_cart` endpoint: adding to cart is a non-privileged,
	 * non-destructive action, and nonces break on full-page-cached sites.
	 * All inputs are sanitised and the product/variation pair is validated.
	 */
	public function ajax_add_to_cart() {
		if ( ! self::is_active() ) {
			wp_send_json_error( array( 'message' => __( 'WooCommerce is not active.', 'smg-appliances' ) ), 400 );
		}

		// phpcs:disable WordPress.Security.NonceVerification.Missing -- see docblock.
		$product_id   = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
		$variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
		// phpcs:enable

		$target = wc_get_product( $variation_id ? $variation_id : $product_id );

		if ( ! $target || ! $target->is_purchasable() || ! $target->is_in_stock() ) {
			wp_send_json_error( array( 'message' => __( 'This product cannot be added to the cart.', 'smg-appliances' ) ), 400 );
		}

		if ( $variation_id && (int) $target->get_parent_id() !== $product_id ) {
			wp_send_json_error( array( 'message' => __( 'Invalid product variation.', 'smg-appliances' ) ), 400 );
		}

		$attributes    = $variation_id ? wc_get_product_variation_attributes( $variation_id ) : array();
		$cart_item_key = WC()->cart->add_to_cart( $product_id, 1, $variation_id, $attributes );

		if ( ! $cart_item_key ) {
			$notices = wc_get_notices( 'error' );
			wc_clear_notices();
			$message = $notices ? wp_strip_all_tags( $notices[0]['notice'] ) : __( 'Could not add to cart.', 'smg-appliances' );
			wp_send_json_error( array( 'message' => $message ), 400 );
		}

		wc_clear_notices();

		wp_send_json_success(
			array(
				'count'     => WC()->cart->get_cart_contents_count(),
				'cart_hash' => WC()->cart->get_cart_hash(),
				// Includes our own cart-count fragment plus any theme fragments
				// (mini-cart etc.), applied client-side like Woo core does.
				'fragments' => apply_filters( 'woocommerce_add_to_cart_fragments', array() ),
			)
		);
	}

	/**
	 * Keep every [data-smg-cart-count] element in sync via WooCommerce's
	 * standard cart-fragments mechanism.
	 *
	 * @param array $fragments Selector => HTML map.
	 * @return array
	 */
	public function cart_count_fragment( $fragments ) {
		if ( self::is_active() && WC()->cart ) {
			$fragments['span[data-smg-cart-count]'] = '<span class="smg-cart-count" data-smg-cart-count>' . esc_html( (string) WC()->cart->get_cart_contents_count() ) . '</span>';
		}
		return $fragments;
	}
}
