<?php
/**
 * Trust Row widget — the "Why buy from us" band (section 4 of the source page).
 *
 * This is the REFERENCE widget: it demonstrates every convention the rest of
 * the plugin follows (content repeater, responsive controls, the shared box /
 * text style helpers, the "variable bridge" for pixel-perfect defaults, and
 * data-smg-* engine hooks). Copy this folder to start a new widget.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Trust_Row
 */
class Trust_Row extends Base_Widget {

	/**
	 * Machine name. Folder slug = this minus "smg-" => "trust-row".
	 *
	 * @return string
	 */
	public function get_name() {
		return 'smg-trust-row';
	}

	/**
	 * Panel title.
	 *
	 * @return string
	 */
	public function get_title() {
		return esc_html__( 'SMG Trust Row', 'smg-appliances' );
	}

	/**
	 * Panel icon.
	 *
	 * @return string
	 */
	public function get_icon() {
		return 'eicon-check-circle-o';
	}

	/**
	 * Search keywords.
	 *
	 * @return string[]
	 */
	public function get_keywords() {
		return array( 'smg', 'trust', 'usp', 'features', 'row', 'reassurance' );
	}

	/**
	 * Register content + style controls.
	 */
	protected function register_controls() {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	/**
	 * CONTENT tab.
	 */
	private function register_content_controls() {
		$this->start_controls_section(
			'section_items',
			array( 'label' => esc_html__( 'Items', 'smg-appliances' ) )
		);

		$repeater = new Repeater();
		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Secure checkout', 'smg-appliances' ),
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'subtitle',
			array(
				'label'       => esc_html__( 'Subtitle', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Encrypted payment', 'smg-appliances' ),
				'label_block' => true,
			)
		);

		$this->add_control(
			'items',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array(
						'title'    => esc_html__( 'Secure checkout', 'smg-appliances' ),
						'subtitle' => esc_html__( 'Encrypted payment', 'smg-appliances' ),
					),
					array(
						'title'    => esc_html__( 'Call before ordering', 'smg-appliances' ),
						'subtitle' => esc_html__( 'Real product advice', 'smg-appliances' ),
					),
					array(
						'title'    => esc_html__( 'UK delivery support', 'smg-appliances' ),
						'subtitle' => esc_html__( 'Booked around you', 'smg-appliances' ),
					),
					array(
						'title'    => esc_html__( 'Expert help', 'smg-appliances' ),
						'subtitle' => esc_html__( 'Spec & fit guidance', 'smg-appliances' ),
					),
				),
			)
		);

		$this->add_responsive_control(
			'columns',
			array(
				'label'          => esc_html__( 'Columns', 'smg-appliances' ),
				'type'           => Controls_Manager::NUMBER,
				'min'            => 1,
				'max'            => 6,
				'default'        => 4,
				'tablet_default' => 2,
				'mobile_default' => 2,
				'selectors'      => array(
					'{{WRAPPER}} .smg-trust__row' => 'grid-template-columns:repeat({{VALUE}},1fr);',
				),
			)
		);

		$this->add_responsive_control(
			'align',
			array(
				'label'     => esc_html__( 'Alignment', 'smg-appliances' ),
				'type'      => Controls_Manager::CHOOSE,
				'options'   => array(
					'flex-start' => array(
						'title' => esc_html__( 'Left', 'smg-appliances' ),
						'icon'  => 'eicon-text-align-left',
					),
					'center'     => array(
						'title' => esc_html__( 'Center', 'smg-appliances' ),
						'icon'  => 'eicon-text-align-center',
					),
					'flex-end'   => array(
						'title' => esc_html__( 'Right', 'smg-appliances' ),
						'icon'  => 'eicon-text-align-right',
					),
				),
				'selectors' => array(
					'{{WRAPPER}} .smg-trust__item' => 'align-items:{{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * STYLE tab.
	 */
	private function register_style_controls() {
		// --- Section box (bg / border / shadow / padding, Normal + Hover) ---
		$this->start_controls_section(
			'style_section',
			array(
				'label' => esc_html__( 'Section', 'smg-appliances' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-trust' );
		$this->end_controls_section();

		// --- Items ---
		$this->start_controls_section(
			'style_items',
			array(
				'label' => esc_html__( 'Items', 'smg-appliances' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_responsive_control(
			'item_padding',
			array(
				'label'      => esc_html__( 'Item padding', 'smg-appliances' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .smg-trust__item' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		$this->add_responsive_control(
			'item_gap',
			array(
				'label'      => esc_html__( 'Title/subtitle gap', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array(
					'px'  => array( 'min' => 0, 'max' => 40 ),
					'rem' => array( 'min' => 0, 'max' => 3, 'step' => 0.1 ),
				),
				'selectors'  => array(
					'{{WRAPPER}} .smg-trust__item' => 'gap:{{SIZE}}{{UNIT}};',
				),
			)
		);
		$this->end_controls_section();

		// --- Divider ---
		$this->start_controls_section(
			'style_divider',
			array(
				'label' => esc_html__( 'Divider', 'smg-appliances' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->add_responsive_control(
			'divider_show',
			array(
				'label'       => esc_html__( 'Divider', 'smg-appliances' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => '',
				'options'     => array(
					''      => esc_html__( 'Default', 'smg-appliances' ),
					'block' => esc_html__( 'Show', 'smg-appliances' ),
					'none'  => esc_html__( 'Hide', 'smg-appliances' ),
				),
				'description' => esc_html__( '“Default” shows dividers on desktop and hides the row-end ones on mobile. Override per device if needed.', 'smg-appliances' ),
				'selectors'   => array(
					'{{WRAPPER}} .smg-trust__item:not(:last-child)::after' => 'display:{{VALUE}};',
				),
			)
		);
		$this->add_control(
			'divider_color',
			array(
				'label'     => esc_html__( 'Colour', 'smg-appliances' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .smg-trust__item::after' => 'background-color:{{VALUE}};',
				),
				'condition' => array( 'divider_show!' => 'none' ),
			)
		);
		$this->add_responsive_control(
			'divider_height',
			array(
				'label'      => esc_html__( 'Height', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'selectors'  => array(
					'{{WRAPPER}} .smg-trust__item::after' => 'height:{{SIZE}}{{UNIT}};',
				),
				'condition'  => array( 'divider_show!' => 'none' ),
			)
		);
		$this->end_controls_section();

		// --- Title ---
		$this->start_controls_section(
			'style_title',
			array(
				'label' => esc_html__( 'Title', 'smg-appliances' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-trust__title' );
		$this->end_controls_section();

		// --- Subtitle ---
		$this->start_controls_section(
			'style_subtitle',
			array(
				'label' => esc_html__( 'Subtitle', 'smg-appliances' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);
		$this->register_text_style_controls( 'subtitle', '{{WRAPPER}} .smg-trust__sub' );
		$this->end_controls_section();
	}

	/**
	 * Frontend output.
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$items    = isset( $settings['items'] ) ? $settings['items'] : array();

		if ( empty( $items ) ) {
			return;
		}
		?>
		<div class="smg-trust smg-section">
			<div class="smg-wrap">
				<div class="smg-trust__row" data-smg-stagger>
					<?php foreach ( $items as $item ) : ?>
						<div class="smg-trust__item">
							<?php if ( ! empty( $item['title'] ) ) : ?>
								<span class="smg-trust__title"><?php echo esc_html( $item['title'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $item['subtitle'] ) ) : ?>
								<small class="smg-trust__sub"><?php echo esc_html( $item['subtitle'] ); ?></small>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
