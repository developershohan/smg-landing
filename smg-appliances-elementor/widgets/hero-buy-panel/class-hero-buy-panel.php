<?php
/**
 * Hero Buy Panel widget — gallery + price + finish swatches + Add to Cart.
 *
 * Data source is either a WooCommerce product (variations = finishes, live
 * price/SKU/stock, real AJAX add-to-cart) or a manual finishes repeater.
 * Server renders the full first-finish markup (SEO/no-JS); script.js takes
 * over for finish/gallery switching and cart calls.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use SMG\Appliances\Woo;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Hero_Buy_Panel
 */
class Hero_Buy_Panel extends Base_Widget {

	/**
	 * Phone SVG used by the Call CTA (same path as the original page).
	 */
	const PHONE_SVG = '<svg viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>';

	public function get_name() {
		return 'smg-hero-buy-panel';
	}

	public function get_title() {
		return esc_html__( 'SMG Hero Buy Panel', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-single-product';
	}

	public function get_keywords() {
		return array( 'smg', 'hero', 'product', 'buy', 'cart', 'gallery', 'woocommerce' );
	}

	protected function register_controls() {
		$this->register_product_controls();
		$this->register_copy_controls();
		$this->register_button_controls();
		$this->register_style_controls_all();
	}

	/* ------------------------------------------------------------ */
	/* Content: product source                                       */
	/* ------------------------------------------------------------ */
	private function register_product_controls() {
		$woo_active = Woo::is_active();

		$this->start_controls_section( 'section_product', array( 'label' => esc_html__( 'Product', 'smg-appliances' ) ) );

		$this->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Data source', 'smg-appliances' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $woo_active ? 'woo' : 'manual',
				'options' => array(
					'woo'    => esc_html__( 'WooCommerce product', 'smg-appliances' ),
					'manual' => esc_html__( 'Manual (no WooCommerce)', 'smg-appliances' ),
				),
			)
		);

		$picker_options = $woo_active ? Woo::instance()->get_products_for_picker() : array();
		$this->add_control(
			'product_id',
			array(
				'label'       => esc_html__( 'Product', 'smg-appliances' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => $picker_options,
				'default'     => (string) get_option( 'smg_appliances_demo_product_id', '' ),
				'description' => $woo_active
					? esc_html__( 'Pick a variable product — its variations become the finishes.', 'smg-appliances' )
					: esc_html__( 'WooCommerce is not active.', 'smg-appliances' ),
				'condition'   => array( 'source' => 'woo' ),
			)
		);

		$this->add_control(
			'finish_attribute',
			array(
				'label'       => esc_html__( 'Finish attribute', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => esc_html__( 'auto-detect', 'smg-appliances' ),
				'description' => esc_html__( 'Attribute that represents the finish (e.g. "finish"). Leave empty to auto-detect.', 'smg-appliances' ),
				'condition'   => array( 'source' => 'woo' ),
			)
		);

		$repeater = new Repeater();
		$repeater->add_control( 'label', array( 'label' => esc_html__( 'Finish name', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Stainless Steel', 'label_block' => true ) );
		$repeater->add_control( 'model', array( 'label' => esc_html__( 'Model / SKU', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$repeater->add_control( 'price', array( 'label' => esc_html__( 'Price', 'smg-appliances' ), 'type' => Controls_Manager::NUMBER, 'default' => 845.06 ) );
		$repeater->add_control(
			'swatch_css',
			array(
				'label'       => esc_html__( 'Swatch background (CSS)', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => 'linear-gradient(135deg,#e9e9ea,#b9bbbd 55%,#8f9193)',
				'label_block' => true,
			)
		);
		$repeater->add_control( 'gallery', array( 'label' => esc_html__( 'Gallery', 'smg-appliances' ), 'type' => Controls_Manager::GALLERY, 'default' => array() ) );

		$this->add_control(
			'manual_finishes',
			array(
				'label'       => esc_html__( 'Finishes', 'smg-appliances' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'condition'   => array( 'source' => 'manual' ),
				'default'     => array(
					array(
						'label'      => 'Stainless Steel',
						'model'      => 'F6011PROPLX',
						'price'      => 845.06,
						'swatch_css' => 'linear-gradient(135deg,#e9e9ea,#b9bbbd 55%,#8f9193)',
					),
					array(
						'label'      => 'Carbonio (Matt Black)',
						'model'      => 'F6011PROPLN',
						'price'      => 939.06,
						'swatch_css' => 'linear-gradient(135deg,#3a3a3c,#222224 55%,#161617)',
					),
				),
			)
		);

		$this->add_control(
			'manual_currency',
			array(
				'label'     => esc_html__( 'Currency symbol', 'smg-appliances' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => '£',
				'condition' => array( 'source' => 'manual' ),
			)
		);

		$this->end_controls_section();
	}

	/* ------------------------------------------------------------ */
	/* Content: copy                                                 */
	/* ------------------------------------------------------------ */
	private function register_copy_controls() {
		$this->start_controls_section( 'section_copy', array( 'label' => esc_html__( 'Copy', 'smg-appliances' ) ) );

		$this->add_control( 'series', array( 'label' => esc_html__( 'Eyebrow / series', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Professional Series' ) );
		$this->add_control( 'show_model', array( 'label' => esc_html__( 'Show model code', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 2,
				'default'     => "Pro Series LCD\n60cm Built-In Oven",
				'description' => esc_html__( 'Line breaks are kept.', 'smg-appliances' ),
			)
		);
		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML tag', 'smg-appliances' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h1',
				'options' => array( 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4' ),
			)
		);
		$this->add_control(
			'lede',
			array(
				'label'   => esc_html__( 'Lede', 'smg-appliances' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'A professional-grade electric oven with a clear LCD display, 11 cooking functions and pyrolytic self-cleaning. Built to sit flush in a standard 60cm housing.',
			)
		);
		$this->add_control( 'price_label', array( 'label' => esc_html__( 'Price label', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Price' ) );
		$this->add_control( 'vat_text', array( 'label' => esc_html__( 'VAT note', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'incl. VAT' ) );
		$this->add_control( 'finish_prefix', array( 'label' => esc_html__( 'Finish label', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Finish:' ) );
		$this->add_control(
			'reassure',
			array(
				'label'       => esc_html__( 'Reassurance line', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => 'In stock · 2-yr warranty · Secure checkout · Not sure about your cabinet size? <a href="tel:+440000000000">Call us first</a> — we\'ll check it before you buy.',
				'description' => esc_html__( 'Basic HTML allowed (links, bold).', 'smg-appliances' ),
			)
		);

		$this->end_controls_section();
	}

	/* ------------------------------------------------------------ */
	/* Content: buttons                                              */
	/* ------------------------------------------------------------ */
	private function register_button_controls() {
		$this->start_controls_section( 'section_buttons', array( 'label' => esc_html__( 'Buttons', 'smg-appliances' ) ) );

		$this->add_control( 'cart_text', array( 'label' => esc_html__( 'Add-to-cart text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Add to Cart' ) );
		$this->add_control( 'added_text', array( 'label' => esc_html__( '"Added" text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Added ✓' ) );
		$this->add_control( 'out_of_stock_text', array( 'label' => esc_html__( 'Out-of-stock text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Out of stock' ) );
		$this->add_control( 'show_call', array( 'label' => esc_html__( 'Show call button', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'call_text', array( 'label' => esc_html__( 'Call button text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Call to Order', 'condition' => array( 'show_call' => 'yes' ) ) );
		$this->add_control( 'phone', array( 'label' => esc_html__( 'Phone number', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => '+440000000000', 'condition' => array( 'show_call' => 'yes' ) ) );

		$this->end_controls_section();
	}

	/* ------------------------------------------------------------ */
	/* Style tab                                                     */
	/* ------------------------------------------------------------ */
	private function register_style_controls_all() {
		// Section box.
		$this->start_controls_section( 'style_section', array( 'label' => esc_html__( 'Section', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control(
			'glow_show',
			array(
				'label'     => esc_html__( 'Mouse-follow glow', 'smg-appliances' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'block',
				'options'   => array( 'block' => esc_html__( 'Show', 'smg-appliances' ), 'none' => esc_html__( 'Hide', 'smg-appliances' ) ),
				'selectors' => array( '{{WRAPPER}} .smg-glow' => 'display:{{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'hero_gap',
			array(
				'label'      => esc_html__( 'Columns gap', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-hero__grid' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'hero_pad_block',
			array(
				'label'      => esc_html__( 'Inner vertical padding', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 160 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-hero__grid' => 'padding-block:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-hero' );
		$this->end_controls_section();

		// Eyebrow / Title / Lede / Reassure — shared text helper.
		foreach ( array(
			'eyebrow'  => array( esc_html__( 'Eyebrow', 'smg-appliances' ), '{{WRAPPER}} .smg-buy .smg-eyebrow' ),
			'title'    => array( esc_html__( 'Title', 'smg-appliances' ), '{{WRAPPER}} .smg-hero__title' ),
			'lede'     => array( esc_html__( 'Lede', 'smg-appliances' ), '{{WRAPPER}} .smg-hero__lede' ),
			'reassure' => array( esc_html__( 'Reassurance', 'smg-appliances' ), '{{WRAPPER}} .smg-buy__reassure' ),
		) as $key => $cfg ) {
			$this->start_controls_section( "style_{$key}", array( 'label' => $cfg[0], 'tab' => Controls_Manager::TAB_STYLE ) );
			$this->register_text_style_controls( $key, $cfg[1] );
			if ( 'reassure' === $key ) {
				$this->add_control(
					'reassure_link_color',
					array(
						'label'     => esc_html__( 'Link colour', 'smg-appliances' ),
						'type'      => Controls_Manager::COLOR,
						'selectors' => array( '{{WRAPPER}} .smg-buy__reassure a' => 'color:{{VALUE}};' ),
					)
				);
			}
			$this->end_controls_section();
		}

		// Price.
		$this->start_controls_section( 'style_price', array( 'label' => esc_html__( 'Price', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'price_typo', 'selector' => '{{WRAPPER}} .smg-price__lcd' ) );
		$this->add_control( 'price_color', array( 'label' => esc_html__( 'Colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-price__lcd' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'price_glow', array( 'label' => esc_html__( 'Glow colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-price__lcd' => 'text-shadow:0 0 18px {{VALUE}};' ) ) );
		$this->add_control( 'price_meta_color', array( 'label' => esc_html__( 'Label & VAT colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-price__label, {{WRAPPER}} .smg-price__vat' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		// Swatches.
		$this->start_controls_section( 'style_swatches', array( 'label' => esc_html__( 'Finish swatches', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'swatch_columns',
			array(
				'label'     => esc_html__( 'Columns', 'smg-appliances' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 4,
				'selectors' => array( '{{WRAPPER}} .smg-finish__swatches' => 'grid-template-columns:repeat({{VALUE}},1fr);' ),
			)
		);
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'swatch_typo', 'selector' => '{{WRAPPER}} .smg-swatch__name' ) );
		$this->add_control( 'swatch_name_color', array( 'label' => esc_html__( 'Name colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-swatch__name' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'swatch_border', array( 'label' => esc_html__( 'Border', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-swatch' => 'border-color:{{VALUE}};' ) ) );
		$this->add_control( 'swatch_border_hover', array( 'label' => esc_html__( 'Border (hover)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-swatch:hover' => 'border-color:{{VALUE}};' ) ) );
		$this->add_control( 'swatch_border_active', array( 'label' => esc_html__( 'Border (selected)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-swatch[aria-checked="true"]' => 'border-color:{{VALUE}};' ) ) );
		$this->add_control( 'swatch_bg_active', array( 'label' => esc_html__( 'Background (selected)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-swatch[aria-checked="true"]' => 'background-color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		// Buttons.
		$this->start_controls_section( 'style_buttons', array( 'label' => esc_html__( 'Buttons', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'btn_primary_heading', array( 'label' => esc_html__( 'Add to Cart', 'smg-appliances' ), 'type' => Controls_Manager::HEADING ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'btn_primary_typo', 'selector' => '{{WRAPPER}} .smg-btn--primary' ) );
		$this->add_control( 'btn_primary_color', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-btn--primary' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'btn_primary_bg', array( 'label' => esc_html__( 'Background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-btn--primary' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'btn_primary_color_h', array( 'label' => esc_html__( 'Text (hover)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-btn--primary:hover' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'btn_primary_bg_h', array( 'label' => esc_html__( 'Background (hover)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-btn--primary:hover' => 'background:{{VALUE}};' ) ) );
		$this->add_responsive_control( 'btn_radius', array( 'label' => esc_html__( 'Radius (both buttons)', 'smg-appliances' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ), 'selectors' => array( '{{WRAPPER}} .smg-btn' => 'border-radius:{{SIZE}}px;' ) ) );

		$this->add_control( 'btn_line_heading', array( 'label' => esc_html__( 'Call to Order', 'smg-appliances' ), 'type' => Controls_Manager::HEADING, 'separator' => 'before' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'btn_line_typo', 'selector' => '{{WRAPPER}} .smg-btn--line' ) );
		$this->add_control( 'btn_line_color', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-btn--line' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'btn_line_border', array( 'label' => esc_html__( 'Border', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-btn--line' => 'border-color:{{VALUE}};' ) ) );
		$this->add_control( 'btn_line_color_h', array( 'label' => esc_html__( 'Text (hover)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-btn--line:hover' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'btn_line_fill_h', array( 'label' => esc_html__( 'Fill (hover)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-btn--line::before' => 'background:{{VALUE}};' ) ) );
		$this->end_controls_section();

		// Gallery.
		$this->start_controls_section( 'style_gallery', array( 'label' => esc_html__( 'Gallery', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control( 'stage_radius', array( 'label' => esc_html__( 'Main image radius', 'smg-appliances' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ), 'selectors' => array( '{{WRAPPER}} .smg-gallery__stage' => 'border-radius:{{SIZE}}px;' ) ) );
		$this->add_control( 'stage_border', array( 'label' => esc_html__( 'Main image border', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-gallery__stage' => 'border-color:{{VALUE}};' ) ) );
		$this->add_responsive_control( 'thumb_size', array( 'label' => esc_html__( 'Thumbnail size', 'smg-appliances' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 40, 'max' => 140 ) ), 'selectors' => array( '{{WRAPPER}} .smg-gallery__thumb' => 'flex-basis:{{SIZE}}px;width:{{SIZE}}px;' ) ) );
		$this->add_responsive_control( 'thumbs_gap', array( 'label' => esc_html__( 'Thumbnail gap', 'smg-appliances' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 40 ) ), 'selectors' => array( '{{WRAPPER}} .smg-gallery__thumbs' => 'gap:{{SIZE}}px;' ) ) );
		$this->add_control( 'thumb_active_border', array( 'label' => esc_html__( 'Active thumb border', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-gallery__thumb[aria-selected="true"]' => 'border-color:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	/* ------------------------------------------------------------ */
	/* Render                                                        */
	/* ------------------------------------------------------------ */

	/**
	 * Build the config array consumed by both the PHP render and script.js.
	 *
	 * @param array $s Widget settings.
	 * @return array|null
	 */
	private function build_config( $s ) {
		if ( 'woo' === $s['source'] && Woo::is_active() ) {
			$config = Woo::instance()->get_product_config( absint( $s['product_id'] ), (string) $s['finish_attribute'] );
			if ( $config ) {
				$config['is_woo'] = true;
				return $config;
			}
			return null;
		}

		// Manual mode.
		$finishes = array();
		foreach ( (array) $s['manual_finishes'] as $item ) {
			$images = array();
			foreach ( (array) ( $item['gallery'] ?? array() ) as $img ) {
				if ( empty( $img['url'] ) ) {
					continue;
				}
				$images[] = array(
					'src' => $img['url'],
					'alt' => ! empty( $img['id'] ) ? (string) get_post_meta( $img['id'], '_wp_attachment_image_alt', true ) : '',
				);
			}
			$price      = (float) $item['price'];
			$finishes[] = array(
				'id'              => ! empty( $item['_id'] ) ? $item['_id'] : sanitize_title( $item['label'] ),
				'label'           => (string) $item['label'],
				'model'           => (string) $item['model'],
				'price'           => $price,
				'price_formatted' => number_format( $price, 2, '.', ',' ),
				'variation_id'    => 0,
				'in_stock'        => true,
				'swatch'          => (string) $item['swatch_css'],
				'images'          => $images,
			);
		}

		return $finishes ? array(
			'product_id' => 0,
			'currency'   => (string) $s['manual_currency'],
			'finishes'   => $finishes,
			'is_woo'     => false,
		) : null;
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$config = $this->build_config( $s );

		if ( ! $config ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div style="padding:2rem;text-align:center;font-family:monospace;background:#211d15;color:#b7b0a2;">'
					. esc_html__( 'Hero Buy Panel: choose a WooCommerce product (or add manual finishes) in the widget settings.', 'smg-appliances' )
					. '</div>';
			}
			return;
		}

		$finishes = $config['finishes'];
		$active   = $finishes[0];
		$currency = $config['currency'];
		$title    = nl2br( esc_html( $s['title'] ) );
		$tag      = in_array( $s['title_tag'], array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $s['title_tag'] : 'h1';
		$kses     = array(
			'a'      => array( 'href' => array() ),
			'strong' => array(),
			'em'     => array(),
			'br'     => array(),
		);

		// Everything script.js needs, embedded next to the markup.
		$js_config = array(
			'productId' => $config['product_id'],
			'isWoo'     => ! empty( $config['is_woo'] ),
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'currency'  => $currency,
			'finishes'  => $finishes,
			'i18n'      => array(
				'cart'       => (string) $s['cart_text'],
				'added'      => (string) $s['added_text'],
				'outOfStock' => (string) $s['out_of_stock_text'],
				'toastAdded' => __( 'Added — %1$s (%2$s)', 'smg-appliances' ),
				'error'      => __( 'Could not add to cart.', 'smg-appliances' ),
				'imgFallback' => __( 'Add product image', 'smg-appliances' ),
			),
		);
		?>
		<section class="smg-hero smg-section--dark" data-smg-hero data-smg-glow>
			<div class="smg-glow" aria-hidden="true"></div>
			<div class="smg-wrap smg-hero__grid">

				<div class="smg-gallery" data-smg-reveal="mask">
					<div class="smg-gallery__stage" data-smg-fx="zoom">
						<?php if ( ! empty( $active['images'] ) ) : ?>
							<img class="smg-gallery__main" data-smg-gallery-main
								src="<?php echo esc_url( $active['images'][0]['src'] ); ?>"
								alt="<?php echo esc_attr( $active['images'][0]['alt'] ); ?>" />
						<?php else : ?>
							<div class="smg-img-ph" role="img" aria-label="<?php esc_attr_e( 'Product image placeholder', 'smg-appliances' ); ?>"><?php esc_html_e( 'Add product image', 'smg-appliances' ); ?></div>
						<?php endif; ?>
					</div>
					<div class="smg-gallery__thumbs" data-smg-gallery-thumbs role="tablist" aria-label="<?php esc_attr_e( 'Product images', 'smg-appliances' ); ?>">
						<?php foreach ( $active['images'] as $i => $img ) : ?>
							<button class="smg-gallery__thumb" type="button" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: index, 2: alt */ __( 'View image %1$d: %2$s', 'smg-appliances' ), $i + 1, $img['alt'] ) ); ?>" data-index="<?php echo esc_attr( $i ); ?>">
								<img src="<?php echo esc_url( $img['src'] ); ?>" alt="" loading="lazy" decoding="async" />
							</button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="smg-buy" data-smg-reveal="up">
					<p class="smg-eyebrow">
						<span data-smg-series><?php echo esc_html( $s['series'] ); ?></span><?php if ( 'yes' === $s['show_model'] && $active['model'] ) : ?> · <span data-smg-model><?php echo esc_html( $active['model'] ); ?></span><?php endif; ?>
					</p>
					<<?php echo esc_html( $tag ); ?> class="smg-hero__title"><?php echo $title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html'd above, nl2br only adds <br>. ?></<?php echo esc_html( $tag ); ?>>
					<?php if ( $s['lede'] ) : ?>
						<p class="smg-hero__lede"><?php echo esc_html( $s['lede'] ); ?></p>
					<?php endif; ?>

					<div class="smg-price">
						<span class="smg-price__label"><?php echo esc_html( $s['price_label'] ); ?></span>
						<span class="smg-price__lcd"><span class="smg-price__cur"><?php echo esc_html( $currency ); ?></span><span data-smg-price><?php echo esc_html( $active['price_formatted'] ); ?></span></span>
						<span class="smg-price__vat"><?php echo esc_html( $s['vat_text'] ); ?></span>
					</div>

					<?php if ( count( $finishes ) > 1 ) : ?>
						<div class="smg-finish" aria-label="<?php esc_attr_e( 'Choose a finish', 'smg-appliances' ); ?>">
							<span class="smg-finish__label"><?php echo esc_html( $s['finish_prefix'] ); ?> <strong data-smg-finish-label><?php echo esc_html( $active['label'] ); ?></strong></span>
							<div class="smg-finish__swatches" data-smg-swatches role="radiogroup" aria-label="<?php esc_attr_e( 'Finish', 'smg-appliances' ); ?>">
								<?php foreach ( $finishes as $f ) : ?>
									<button class="smg-swatch" type="button" role="radio" aria-checked="<?php echo $f['id'] === $active['id'] ? 'true' : 'false'; ?>" data-finish="<?php echo esc_attr( $f['id'] ); ?>">
										<span class="smg-swatch__dot" style="background:<?php echo esc_attr( $f['swatch'] ); ?>"></span>
										<span class="smg-swatch__name"><?php echo esc_html( $f['label'] ); ?></span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<div class="smg-buy__cta">
						<button class="smg-btn smg-btn--primary smg-btn--lg" type="button" data-smg-add-to-cart <?php disabled( ! $active['in_stock'] ); ?>>
							<?php echo esc_html( $active['in_stock'] ? $s['cart_text'] : $s['out_of_stock_text'] ); ?>
						</button>
						<?php if ( 'yes' === $s['show_call'] ) : ?>
							<a class="smg-btn smg-btn--line smg-btn--lg" href="tel:<?php echo esc_attr( preg_replace( '/[^+\d]/', '', $s['phone'] ) ); ?>">
								<?php echo self::PHONE_SVG; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG constant. ?>
								<?php echo esc_html( $s['call_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>

					<?php if ( $s['reassure'] ) : ?>
						<p class="smg-buy__reassure"><?php echo wp_kses( $s['reassure'], $kses ); ?></p>
					<?php endif; ?>
				</div>
			</div>

			<script type="application/json" data-smg-hero-config><?php echo wp_json_encode( $js_config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?></script>
		</section>
		<?php
	}
}
