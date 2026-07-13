<?php
/**
 * Delivery widget — dark "Delivery, returns & support" block grid + CTAs.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Delivery
 */
class Delivery extends Base_Widget {

	public function get_name() {
		return 'smg-delivery';
	}

	public function get_title() {
		return esc_html__( 'SMG Delivery & Support', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-truck';
	}

	public function get_keywords() {
		return array( 'smg', 'delivery', 'returns', 'support', 'aftercare' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Buying with confidence' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Delivery, returns & support' ) );
		$this->add_control( 'intro', array( 'label' => esc_html__( 'Intro', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => "We've kept the structure buyers look for before they commit." ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_blocks', array( 'label' => esc_html__( 'Blocks', 'smg-appliances' ) ) );
		$repeater = new Repeater();
		$repeater->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Block' ) );
		$repeater->add_control( 'text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$this->add_control(
			'blocks',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array( 'title' => 'Delivery', 'text' => 'UK delivery, booked around you. Add your lead times and install options here.' ),
					array( 'title' => 'Returns', 'text' => 'A clear, fair returns window for unused, boxed appliances.' ),
					array( 'title' => 'Help before you buy', 'text' => 'Unsure on size, power or fit? Talk it through with us first.' ),
					array( 'title' => 'Aftercare', 'text' => '2-year parts & labour warranty, with UK support after delivery.' ),
				),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_buttons', array( 'label' => esc_html__( 'Buttons', 'smg-appliances' ) ) );
		$this->add_control( 'btn1_show', array( 'label' => esc_html__( 'Primary button', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'btn1_text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Add to Cart', 'condition' => array( 'btn1_show' => 'yes' ) ) );
		$this->add_control( 'btn1_link', array( 'label' => esc_html__( 'Link', 'smg-appliances' ), 'type' => Controls_Manager::URL, 'placeholder' => '#buy', 'condition' => array( 'btn1_show' => 'yes' ) ) );
		$this->add_control( 'btn2_show', array( 'label' => esc_html__( 'Outline button', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'separator' => 'before' ) );
		$this->add_control( 'btn2_text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Call to Order', 'condition' => array( 'btn2_show' => 'yes' ) ) );
		$this->add_control( 'btn2_link', array( 'label' => esc_html__( 'Link', 'smg-appliances' ), 'type' => Controls_Manager::URL, 'placeholder' => 'tel:+440000000000', 'condition' => array( 'btn2_show' => 'yes' ) ) );
		$this->end_controls_section();

		/* ---- Style ---- */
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
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-delivery' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-delivery .smg-sec-title' );
		$this->add_control( 'intro_color', array( 'label' => esc_html__( 'Intro colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-delivery .smg-sec-intro' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_blocks', array( 'label' => esc_html__( 'Blocks', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'blocks_columns',
			array(
				'label'     => esc_html__( 'Columns', 'smg-appliances' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 4,
				'selectors' => array( '{{WRAPPER}} .smg-delivery__grid' => 'grid-template-columns:repeat({{VALUE}},1fr);' ),
			)
		);
		$this->add_responsive_control(
			'block_padding',
			array(
				'label'      => esc_html__( 'Block padding', 'smg-appliances' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array( '{{WRAPPER}} .smg-dblock' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);
		$this->add_control( 'block_bg', array( 'label' => esc_html__( 'Background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-dblock' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'block_bg_h', array( 'label' => esc_html__( 'Background (hover)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-dblock:hover' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'block_title_color', array( 'label' => esc_html__( 'Title colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-dblock h3' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'block_text_color', array( 'label' => esc_html__( 'Text colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-dblock p' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	/**
	 * href + rel/target attributes from a URL control value.
	 *
	 * @param array $link URL control value.
	 * @return string Escaped attribute string.
	 */
	private function link_attrs( $link ) {
		if ( empty( $link['url'] ) ) {
			return 'href="#"';
		}
		$attrs = 'href="' . esc_url( $link['url'] ) . '"';
		if ( ! empty( $link['is_external'] ) ) {
			$attrs .= ' target="_blank" rel="noopener"';
		}
		return $attrs;
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="smg-delivery smg-section smg-section--dark" data-smg-glow>
			<div class="smg-glow smg-glow--soft" aria-hidden="true"></div>
			<div class="smg-wrap">
				<header class="smg-sec-head" data-smg-reveal="up">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h2 class="smg-sec-title smg-sec-title--light"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php if ( $s['intro'] ) : ?><p class="smg-sec-intro smg-sec-intro--light"><?php echo esc_html( $s['intro'] ); ?></p><?php endif; ?>
				</header>

				<div class="smg-delivery__grid" data-smg-stagger>
					<?php foreach ( (array) $s['blocks'] as $block ) : ?>
						<article class="smg-dblock" data-smg-fx="card">
							<h3><?php echo esc_html( $block['title'] ); ?></h3>
							<p><?php echo esc_html( $block['text'] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>

				<?php if ( 'yes' === $s['btn1_show'] || 'yes' === $s['btn2_show'] ) : ?>
					<div class="smg-delivery__cta" data-smg-reveal="up">
						<?php if ( 'yes' === $s['btn1_show'] ) : ?>
							<a class="smg-btn smg-btn--primary smg-btn--lg" <?php echo $this->link_attrs( $s['btn1_link'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link_attrs(). ?>><?php echo esc_html( $s['btn1_text'] ); ?></a>
						<?php endif; ?>
						<?php if ( 'yes' === $s['btn2_show'] ) : ?>
							<a class="smg-btn smg-btn--line smg-btn--lg" <?php echo $this->link_attrs( $s['btn2_link'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link_attrs(). ?>><?php echo esc_html( $s['btn2_text'] ); ?></a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}
