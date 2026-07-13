<?php
/**
 * Included widget — "in the box" head copy + two-column checklist.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Included
 */
class Included extends Base_Widget {

	const TICK_SVG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l4.5 4.5L19 7"/></svg>';

	public function get_name() {
		return 'smg-included';
	}

	public function get_title() {
		return esc_html__( 'SMG What’s Included', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-check-circle';
	}

	public function get_keywords() {
		return array( 'smg', 'included', 'checklist', 'box' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'In the box' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Everything you need to get cooking' ) );
		$this->add_control( 'text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Supplied ready to install in a standard 60cm built-in housing.' ) );
		$this->add_control( 'link_text', array( 'label' => esc_html__( 'Link text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Questions about fitting? Call us' ) );
		$this->add_control( 'link', array( 'label' => esc_html__( 'Link', 'smg-appliances' ), 'type' => Controls_Manager::URL, 'placeholder' => 'tel:+440000000000' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_items', array( 'label' => esc_html__( 'Items', 'smg-appliances' ) ) );
		$repeater = new Repeater();
		$repeater->add_control( 'item', array( 'label' => esc_html__( 'Item', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Item' ) );
		$repeater->add_control( 'note', array( 'label' => esc_html__( 'Note', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => '' ) );
		$this->add_control(
			'items',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ item }}}',
				'default'     => array(
					array( 'item' => 'Pro Series LCD 60cm oven', 'note' => 'Single built-in unit' ),
					array( 'item' => 'Heavy-duty flat shelf', 'note' => '1 × standard rack' ),
					array( 'item' => 'Heavy-duty shaped shelf', 'note' => '1 × roasting rack' ),
					array( 'item' => 'Enamelled tray', 'note' => '1 × bake / drip tray' ),
					array( 'item' => 'Food temperature probe', 'note' => 'Cook to a target temp' ),
					array( 'item' => 'Double oven lights', 'note' => 'Fitted as standard' ),
					array( 'item' => 'Removable inner door glass', 'note' => 'For easy cleaning' ),
					array( 'item' => 'User manual & documents', 'note' => 'Install + manufacturer docs' ),
				),
			)
		);
		$this->end_controls_section();

		/* ---- Style ---- */
		$this->start_controls_section( 'style_section', array( 'label' => esc_html__( 'Section', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'grid_gap',
			array(
				'label'      => esc_html__( 'Columns gap', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-included__grid' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-included' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-included .smg-sec-title' );
		$this->add_control( 'text_color', array( 'label' => esc_html__( 'Text colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-included__head p' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_list', array( 'label' => esc_html__( 'Checklist', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'list_columns',
			array(
				'label'     => esc_html__( 'Columns', 'smg-appliances' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 3,
				'selectors' => array( '{{WRAPPER}} .smg-checklist' => 'grid-template-columns:repeat({{VALUE}},1fr);' ),
			)
		);
		$this->add_responsive_control(
			'row_padding',
			array(
				'label'      => esc_html__( 'Row padding', 'smg-appliances' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array( '{{WRAPPER}} .smg-checklist li' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);
		$this->add_control( 'row_bg', array( 'label' => esc_html__( 'Row background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-checklist li' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'item_color', array( 'label' => esc_html__( 'Item colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-checklist b' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'note_color', array( 'label' => esc_html__( 'Note colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-checklist small' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'tick_color', array( 'label' => esc_html__( 'Tick colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-checklist__ic' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'tick_bg', array( 'label' => esc_html__( 'Tick background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-checklist__ic' => 'background:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['items'] ) ) {
			return;
		}
		?>
		<section class="smg-included smg-section">
			<div class="smg-wrap smg-included__grid">
				<div class="smg-included__head" data-smg-reveal="left">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow smg-eyebrow--ink"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h2 class="smg-sec-title"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php if ( $s['text'] ) : ?><p><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
					<?php if ( $s['link_text'] && ! empty( $s['link']['url'] ) ) : ?>
						<a class="smg-link-arrow" href="<?php echo esc_url( $s['link']['url'] ); ?>"><?php echo esc_html( $s['link_text'] ); ?><span aria-hidden="true">→</span></a>
					<?php endif; ?>
				</div>
				<ul class="smg-checklist" data-smg-stagger>
					<?php foreach ( (array) $s['items'] as $item ) : ?>
						<li>
							<span class="smg-checklist__ic" aria-hidden="true"><?php echo self::TICK_SVG; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><b><?php echo esc_html( $item['item'] ); ?></b><small><?php echo esc_html( $item['note'] ); ?></small></span>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
		<?php
	}
}
