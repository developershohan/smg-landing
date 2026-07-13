<?php
/**
 * Finish Cards widget — big selectable finish cards. Clicking a card selects
 * that finish in the Hero Buy Panel (via the `smg:finish-select` event) and
 * optionally scrolls to it; it stays in sync via `smg:finish-change`.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use SMG\Appliances\Woo;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Finish_Cards
 */
class Finish_Cards extends Base_Widget {

	public function get_name() {
		return 'smg-finish-cards';
	}

	public function get_title() {
		return esc_html__( 'SMG Finish Cards', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	public function get_keywords() {
		return array( 'smg', 'finish', 'variations', 'cards', 'selector' );
	}

	protected function register_controls() {
		/* ---- Header ---- */
		$this->start_controls_section( 'section_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Two finishes · pick yours' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Choose the look for your kitchen' ) );
		$this->add_control( 'intro', array( 'label' => esc_html__( 'Intro', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Both are the same oven inside. The difference is the front — selecting here updates your choice at checkout.' ) );
		$this->end_controls_section();

		/* ---- Source (mirrors the Hero Buy Panel) ---- */
		$woo_active = Woo::is_active();
		$this->start_controls_section( 'section_source', array( 'label' => esc_html__( 'Finishes', 'smg-appliances' ) ) );

		$this->add_control(
			'source',
			array(
				'label'   => esc_html__( 'Data source', 'smg-appliances' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $woo_active ? 'woo' : 'manual',
				'options' => array(
					'woo'    => esc_html__( 'WooCommerce product', 'smg-appliances' ),
					'manual' => esc_html__( 'Manual', 'smg-appliances' ),
				),
			)
		);
		$this->add_control(
			'product_id',
			array(
				'label'       => esc_html__( 'Product', 'smg-appliances' ),
				'type'        => Controls_Manager::SELECT2,
				'label_block' => true,
				'options'     => $woo_active ? Woo::instance()->get_products_for_picker() : array(),
				'default'     => (string) get_option( 'smg_appliances_demo_product_id', '' ),
				'description' => esc_html__( 'Use the same product as the Hero Buy Panel so selections stay in sync.', 'smg-appliances' ),
				'condition'   => array( 'source' => 'woo' ),
			)
		);
		$this->add_control( 'finish_attribute', array( 'label' => esc_html__( 'Finish attribute', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'placeholder' => esc_html__( 'auto-detect', 'smg-appliances' ), 'condition' => array( 'source' => 'woo' ) ) );

		$repeater = new Repeater();
		$repeater->add_control( 'label', array( 'label' => esc_html__( 'Finish name', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Stainless Steel' ) );
		$repeater->add_control( 'model', array( 'label' => esc_html__( 'Model / SKU', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => '' ) );
		$repeater->add_control( 'price', array( 'label' => esc_html__( 'Price', 'smg-appliances' ), 'type' => Controls_Manager::NUMBER, 'default' => 845.06 ) );
		$repeater->add_control( 'swatch_css', array( 'label' => esc_html__( 'Swatch background (CSS)', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'linear-gradient(135deg,#e9e9ea,#b9bbbd 55%,#8f9193)' ) );
		$repeater->add_control( 'image', array( 'label' => esc_html__( 'Image', 'smg-appliances' ), 'type' => Controls_Manager::MEDIA ) );
		$this->add_control(
			'manual_finishes',
			array(
				'label'       => esc_html__( 'Finishes', 'smg-appliances' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ label }}}',
				'condition'   => array( 'source' => 'manual' ),
				'default'     => array(
					array( 'label' => 'Stainless Steel', 'model' => 'F6011PROPLX', 'price' => 845.06, 'swatch_css' => 'linear-gradient(135deg,#e9e9ea,#b9bbbd 55%,#8f9193)' ),
					array( 'label' => 'Carbonio (Matt Black)', 'model' => 'F6011PROPLN', 'price' => 939.06, 'swatch_css' => 'linear-gradient(135deg,#3a3a3c,#222224 55%,#161617)' ),
				),
			)
		);
		$this->add_control( 'manual_currency', array( 'label' => esc_html__( 'Currency symbol', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => '£', 'condition' => array( 'source' => 'manual' ) ) );

		$this->add_control(
			'scroll_target',
			array(
				'label'       => esc_html__( 'Scroll to (CSS selector)', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '[data-smg-hero]',
				'description' => esc_html__( 'Scrolled into view after selecting a card. Empty = no scroll.', 'smg-appliances' ),
				'separator'   => 'before',
			)
		);

		$this->end_controls_section();

		/* ---- Style ---- */
		$this->start_controls_section( 'style_section', array( 'label' => esc_html__( 'Section', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-finishes' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-finishes .smg-sec-title' );
		$this->add_control( 'intro_color', array( 'label' => esc_html__( 'Intro colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-finishes .smg-sec-intro' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_cards', array( 'label' => esc_html__( 'Cards', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'columns',
			array(
				'label'     => esc_html__( 'Columns', 'smg-appliances' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 4,
				'selectors' => array( '{{WRAPPER}} .smg-finishcards' => 'grid-template-columns:repeat({{VALUE}},1fr);' ),
			)
		);
		$this->add_responsive_control(
			'cards_gap',
			array(
				'label'      => esc_html__( 'Gap', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-finishcards' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->register_box_style_controls( 'card', '{{WRAPPER}} .smg-fcard' );
		$this->add_control( 'card_border_active', array( 'label' => esc_html__( 'Border (selected)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fcard[aria-pressed="true"]' => 'border-color:{{VALUE}};' ) ) );
		$this->add_control( 'card_name_color', array( 'label' => esc_html__( 'Name colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fcard__name' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'card_model_color', array( 'label' => esc_html__( 'Model colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fcard__model' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'card_price_color', array( 'label' => esc_html__( 'Price colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fcard__price' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'check_bg', array( 'label' => esc_html__( 'Check badge background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fcard__check' => 'background:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	/**
	 * Resolve finishes from Woo or the manual repeater.
	 *
	 * @param array $s Settings.
	 * @return array { currency, finishes[] }|null
	 */
	private function build_config( $s ) {
		if ( 'woo' === $s['source'] && Woo::is_active() ) {
			$config = Woo::instance()->get_product_config( absint( $s['product_id'] ), (string) $s['finish_attribute'] );
			return $config ? $config : null;
		}

		$finishes = array();
		foreach ( (array) $s['manual_finishes'] as $item ) {
			$price      = (float) $item['price'];
			$finishes[] = array(
				'id'              => ! empty( $item['_id'] ) ? $item['_id'] : sanitize_title( $item['label'] ),
				'label'           => (string) $item['label'],
				'model'           => (string) $item['model'],
				'price_formatted' => number_format( $price, 2, '.', ',' ),
				'swatch'          => (string) $item['swatch_css'],
				'images'          => ! empty( $item['image']['url'] ) ? array( array( 'src' => $item['image']['url'], 'alt' => (string) $item['label'] ) ) : array(),
			);
		}
		return $finishes ? array( 'currency' => (string) $s['manual_currency'], 'finishes' => $finishes ) : null;
	}

	protected function render() {
		$s      = $this->get_settings_for_display();
		$config = $this->build_config( $s );
		if ( ! $config ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div style="padding:2rem;text-align:center;font-family:monospace;background:#ece7dc;color:#585247;">'
					. esc_html__( 'Finish Cards: choose a WooCommerce product (or add manual finishes).', 'smg-appliances' ) . '</div>';
			}
			return;
		}
		?>
		<section class="smg-finishes smg-section smg-section--soft" data-smg-finish-cards data-scroll-target="<?php echo esc_attr( $s['scroll_target'] ); ?>">
			<div class="smg-wrap">
				<header class="smg-sec-head" data-smg-reveal="up">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow smg-eyebrow--ink"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h2 class="smg-sec-title"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php if ( $s['intro'] ) : ?><p class="smg-sec-intro"><?php echo esc_html( $s['intro'] ); ?></p><?php endif; ?>
				</header>

				<div class="smg-finishcards">
					<?php foreach ( $config['finishes'] as $i => $f ) : ?>
						<button class="smg-fcard" type="button" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-finish="<?php echo esc_attr( $f['id'] ); ?>" data-smg-fx="card">
							<span class="smg-fcard__check" aria-hidden="true">
								<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l4.5 4.5L19 7"/></svg>
							</span>
							<span class="smg-fcard__img" data-smg-fx="zoom">
								<?php if ( ! empty( $f['images'][0]['src'] ) ) : ?>
									<img src="<?php echo esc_url( $f['images'][0]['src'] ); ?>" alt="<?php echo esc_attr( $f['images'][0]['alt'] ); ?>" loading="lazy" decoding="async" />
								<?php endif; ?>
							</span>
							<span class="smg-fcard__body">
								<span class="smg-fcard__dot" style="background:<?php echo esc_attr( $f['swatch'] ); ?>"></span>
								<span class="smg-fcard__meta">
									<span class="smg-fcard__name"><?php echo esc_html( $f['label'] ); ?></span>
									<?php if ( $f['model'] ) : ?><span class="smg-fcard__model"><?php echo esc_html( $f['model'] ); ?></span><?php endif; ?>
								</span>
								<span class="smg-fcard__price"><?php echo esc_html( $config['currency'] . $f['price_formatted'] ); ?></span>
							</span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
