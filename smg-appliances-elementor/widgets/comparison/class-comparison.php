<?php
/**
 * Comparison widget — "basic vs pro" table with a highlighted pro column.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Comparison
 */
class Comparison extends Base_Widget {

	public function get_name() {
		return 'smg-comparison';
	}

	public function get_title() {
		return esc_html__( 'SMG Comparison Table', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-table';
	}

	public function get_keywords() {
		return array( 'smg', 'comparison', 'table', 'versus' );
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Honest comparison' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'A basic built-in oven vs the Pro Series LCD' ) );
		$this->add_control( 'intro', array( 'label' => esc_html__( 'Intro', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => "Where the extra spend actually goes — so you can decide what's worth it for your kitchen." ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_table', array( 'label' => esc_html__( 'Table', 'smg-appliances' ) ) );
		$this->add_control( 'col_basic', array( 'label' => esc_html__( '"Basic" column label', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Basic built-in oven' ) );
		$this->add_control( 'col_pro', array( 'label' => esc_html__( '"Pro" column label', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Pro Series LCD' ) );

		$repeater = new Repeater();
		$repeater->add_control( 'feature', array( 'label' => esc_html__( 'Feature', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Feature' ) );
		$repeater->add_control( 'basic', array( 'label' => esc_html__( 'Basic', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => '' ) );
		$repeater->add_control( 'pro', array( 'label' => esc_html__( 'Pro', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => '' ) );
		$this->add_control(
			'rows',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ feature }}}',
				'default'     => array(
					array( 'feature' => 'Design', 'basic' => 'Plastic trims, dated look', 'pro' => 'Flat metal front, soft-close door' ),
					array( 'feature' => 'Functions', 'basic' => 'A handful of basic modes', 'pro' => '11 functions + special menu' ),
					array( 'feature' => 'Cleaning', 'basic' => 'Manual scrubbing', 'pro' => 'Pyrolytic — wipe away ash' ),
					array( 'feature' => 'Capacity', 'basic' => 'Often 60–65 L', 'pro' => '76 L over 5 levels' ),
					array( 'feature' => 'Controls', 'basic' => 'Basic dial or symbols', 'pro' => 'Clear LCD display' ),
					array( 'feature' => 'Before you buy', 'basic' => "You're on your own", 'pro' => 'Call-to-order fit advice' ),
				),
			)
		);
		$this->add_control( 'foot', array( 'label' => esc_html__( 'Footnote', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Comparison reflects typical entry-level built-in ovens. Your existing model may differ.' ) );
		$this->end_controls_section();

		/* ---- Style ---- */
		$this->start_controls_section( 'style_section', array( 'label' => esc_html__( 'Section', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-compare' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-compare .smg-sec-title' );
		$this->add_control( 'intro_color', array( 'label' => esc_html__( 'Intro colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-compare .smg-sec-intro' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_table', array( 'label' => esc_html__( 'Table', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'cell_padding',
			array(
				'label'      => esc_html__( 'Cell padding', 'smg-appliances' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .smg-ctable__row > span, {{WRAPPER}} .smg-ctable__head span' => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);
		$this->add_control( 'head_bg', array( 'label' => esc_html__( 'Header background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-ctable__head' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'head_color', array( 'label' => esc_html__( 'Header colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-ctable__head span' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'pro_head_bg', array( 'label' => esc_html__( 'Pro header background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-ctable__head .smg-ctable__pro' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'pro_cell_bg', array( 'label' => esc_html__( 'Pro cell background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-ctable__row .smg-ctable__pro' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'cell_color', array( 'label' => esc_html__( 'Cell colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-ctable__row > span' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['rows'] ) ) {
			return;
		}
		?>
		<section class="smg-compare smg-section">
			<div class="smg-wrap">
				<header class="smg-sec-head" data-smg-reveal="up">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow smg-eyebrow--ink"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h2 class="smg-sec-title"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php if ( $s['intro'] ) : ?><p class="smg-sec-intro"><?php echo esc_html( $s['intro'] ); ?></p><?php endif; ?>
				</header>

				<div class="smg-ctable" data-smg-reveal="up" role="table" aria-label="<?php echo esc_attr( $s['title'] ); ?>">
					<div class="smg-ctable__head" role="row">
						<span role="columnheader">&nbsp;</span>
						<span role="columnheader" class="smg-ctable__basic"><?php echo esc_html( $s['col_basic'] ); ?></span>
						<span role="columnheader" class="smg-ctable__pro"><?php echo esc_html( $s['col_pro'] ); ?></span>
					</div>
					<div class="smg-ctable__body">
						<?php foreach ( (array) $s['rows'] as $row ) : ?>
							<div class="smg-ctable__row" role="row">
								<span role="rowheader"><?php echo esc_html( $row['feature'] ); ?></span>
								<span role="cell"><?php echo esc_html( $row['basic'] ); ?></span>
								<span role="cell" class="smg-ctable__pro"><?php echo esc_html( $row['pro'] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<?php if ( $s['foot'] ) : ?><p class="smg-compare__foot"><?php echo esc_html( $s['foot'] ); ?></p><?php endif; ?>
			</div>
		</section>
		<?php
	}
}
