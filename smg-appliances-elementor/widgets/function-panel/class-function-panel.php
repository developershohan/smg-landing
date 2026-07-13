<?php
/**
 * Function Panel widget — the signature interactive LCD panel: tap/hover a
 * cooking-function chip and the LCD readout counts up to its temperature.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Function_Panel
 */
class Function_Panel extends Base_Widget {

	public function get_name() {
		return 'smg-function-panel';
	}

	public function get_title() {
		return esc_html__( 'SMG Function Panel (LCD)', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-device-desktop';
	}

	public function get_keywords() {
		return array( 'smg', 'lcd', 'functions', 'interactive', 'panel', 'oven' );
	}

	/**
	 * Default cooking functions (the original page's set).
	 *
	 * @return array
	 */
	private function default_functions() {
		$fns = array(
			array( 'Convection Bake', 180, 'Fan-assisted, even heat on every shelf' ),
			array( 'Bake', 200, 'Classic top + bottom heat' ),
			array( 'Turbo', 190, 'Fast, all-round roasting heat' ),
			array( 'Convection Grill', 220, 'Fan + grill for crisp finishes' ),
			array( 'Grill', 240, 'Infrared electric grill element' ),
			array( 'Fast Preheat', 200, 'Brings the cavity up to temperature quickly' ),
			array( 'Upper Bake', 170, 'Top element for browning and gratins' ),
			array( 'Bottom Bake', 160, 'Base heat for pastry and pizza' ),
			array( 'Convection', 175, 'Pure fan circulation' ),
			array( 'Defrost', 40, 'Gentle thawing, no cooking' ),
			array( 'Proofing', 35, 'Warm, steady environment for dough' ),
		);
		return array_map(
			static function ( $f ) {
				return array( 'fn_name' => $f[0], 'fn_temp' => $f[1], 'fn_hint' => $f[2] );
			},
			$fns
		);
	}

	protected function register_controls() {
		/* ---- Content ---- */
		$this->start_controls_section( 'section_content', array( 'label' => esc_html__( 'Content', 'smg-appliances' ) ) );

		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => '11 cooking functions' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'One oven, eleven ways to cook' ) );
		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML tag', 'smg-appliances' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h3',
				'options' => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4' ),
			)
		);
		$this->add_control( 'text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Tap a function to preview it on the display.' ) );
		$this->add_control( 'note', array( 'label' => esc_html__( 'Muted note', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Illustrative control preview — temperatures shown are typical starting points.' ) );
		$this->add_control( 'temp_unit', array( 'label' => esc_html__( 'Temperature unit', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => '°C' ) );

		$repeater = new Repeater();
		$repeater->add_control( 'fn_name', array( 'label' => esc_html__( 'Function', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Bake' ) );
		$repeater->add_control( 'fn_temp', array( 'label' => esc_html__( 'Temperature', 'smg-appliances' ), 'type' => Controls_Manager::NUMBER, 'default' => 200 ) );
		$repeater->add_control( 'fn_hint', array( 'label' => esc_html__( 'Hint', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => '' ) );

		$this->add_control(
			'functions',
			array(
				'label'       => esc_html__( 'Functions', 'smg-appliances' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ fn_name }}} · {{{ fn_temp }}}°',
				'default'     => $this->default_functions(),
			)
		);

		$this->end_controls_section();

		/* ---- Style ---- */
		$this->start_controls_section( 'style_panel', array( 'label' => esc_html__( 'Panel', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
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
			'panel_gap',
			array(
				'label'      => esc_html__( 'Inner gap', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 100 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-panel' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'chips_gap',
			array(
				'label'      => esc_html__( 'Chips gap', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-panel__fns' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->register_box_style_controls( 'panel', '{{WRAPPER}} .smg-fpanel' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_copy', array( 'label' => esc_html__( 'Copy', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-fpanel .smg-sec-title' );
		$this->add_control( 'text_color', array( 'label' => esc_html__( 'Text colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-panel__copy p' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_lcd', array( 'label' => esc_html__( 'LCD display', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'lcd_mode_color', array( 'label' => esc_html__( 'Function name', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-lcd__mode' => 'color:{{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'lcd_temp_typo', 'label' => esc_html__( 'Temperature typography', 'smg-appliances' ), 'selector' => '{{WRAPPER}} .smg-lcd__temp' ) );
		$this->add_control( 'lcd_temp_color', array( 'label' => esc_html__( 'Temperature', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-lcd__temp' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'lcd_hint_color', array( 'label' => esc_html__( 'Hint', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-lcd__hint' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'lcd_dot_color', array( 'label' => esc_html__( 'Pulse dot', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-lcd__dot' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'lcd_bg', array( 'label' => esc_html__( 'Screen background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-lcd' => 'background:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_chips', array( 'label' => esc_html__( 'Function chips', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'chip_typo', 'selector' => '{{WRAPPER}} .smg-fnchip' ) );
		$this->add_control( 'chip_color', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fnchip' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'chip_border', array( 'label' => esc_html__( 'Border', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fnchip' => 'border-color:{{VALUE}};' ) ) );
		$this->add_control( 'chip_color_h', array( 'label' => esc_html__( 'Text (hover)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fnchip:hover' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'chip_border_h', array( 'label' => esc_html__( 'Border (hover)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fnchip:hover' => 'border-color:{{VALUE}};' ) ) );
		$this->add_control( 'chip_color_a', array( 'label' => esc_html__( 'Text (selected)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fnchip[aria-selected="true"]' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'chip_bg_a', array( 'label' => esc_html__( 'Background (selected)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-fnchip[aria-selected="true"]' => 'background:{{VALUE}};border-color:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$fns = array();
		foreach ( (array) $s['functions'] as $f ) {
			if ( '' === trim( (string) $f['fn_name'] ) ) {
				continue;
			}
			$fns[] = array(
				'name' => (string) $f['fn_name'],
				'temp' => (int) $f['fn_temp'],
				'hint' => (string) $f['fn_hint'],
			);
		}
		if ( ! $fns ) {
			return;
		}
		$first = $fns[0];
		$tag   = in_array( $s['title_tag'], array( 'h2', 'h3', 'h4' ), true ) ? $s['title_tag'] : 'h3';
		?>
		<div class="smg-fpanel smg-section--dark" data-smg-fpanel data-smg-glow data-smg-reveal="up">
			<div class="smg-glow smg-glow--soft" aria-hidden="true"></div>
			<div class="smg-panel">
				<div class="smg-panel__copy">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<<?php echo esc_html( $tag ); ?> class="smg-sec-title smg-sec-title--light"><?php echo esc_html( $s['title'] ); ?></<?php echo esc_html( $tag ); ?>>
					<p><?php echo esc_html( $s['text'] ); ?><?php if ( $s['note'] ) : ?> <span class="smg-muted"><?php echo esc_html( $s['note'] ); ?></span><?php endif; ?></p>
				</div>

				<div class="smg-panel__display" aria-live="polite">
					<div class="smg-lcd">
						<div class="smg-lcd__row">
							<span class="smg-lcd__mode" data-smg-fn-name><?php echo esc_html( $first['name'] ); ?></span>
							<span class="smg-lcd__dot" aria-hidden="true"></span>
						</div>
						<div class="smg-lcd__temp"><span data-smg-fn-temp><?php echo esc_html( $first['temp'] ); ?></span><small><?php echo esc_html( $s['temp_unit'] ); ?></small></div>
						<div class="smg-lcd__hint" data-smg-fn-hint><?php echo esc_html( $first['hint'] ); ?></div>
					</div>
				</div>

				<div class="smg-panel__fns" data-smg-fn-list role="tablist" aria-label="<?php esc_attr_e( 'Cooking functions', 'smg-appliances' ); ?>">
					<?php foreach ( $fns as $i => $f ) : ?>
						<button class="smg-fnchip" type="button" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>"
							data-temp="<?php echo esc_attr( $f['temp'] ); ?>" data-hint="<?php echo esc_attr( $f['hint'] ); ?>">
							<?php echo esc_html( $f['name'] ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
