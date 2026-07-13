<?php
/**
 * Specs widget — grouped specification accordion.
 *
 * Rows are entered one per line as "Label | Value" (Elementor Free has no
 * nested repeaters). A value of "?" renders as the muted "On request" state,
 * so figures are never invented.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Specs
 */
class Specs extends Base_Widget {

	public function get_name() {
		return 'smg-specs';
	}

	public function get_title() {
		return esc_html__( 'SMG Specifications', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-table-of-contents';
	}

	public function get_keywords() {
		return array( 'smg', 'specs', 'specifications', 'accordion', 'technical' );
	}

	/**
	 * Original spec groups as "Label | Value" line blocks.
	 *
	 * @return array
	 */
	private function default_groups() {
		return array(
			array(
				'group' => 'Main features',
				'open'  => 'yes',
				'rows'  => "Cooking functions | 11 + special menu\nOven type | Electric, built-in single\nDisplay | LCD\nShelf levels | 5\nInterior lights | Double",
			),
			array(
				'group' => 'Performance',
				'open'  => '',
				'rows'  => "Usable capacity | 76 litres\nGrill | Electric infrared\nFood probe | Included\nSpecial functions | Eco · Sabbath · Proofing · Defrost · Keep warm · Dehydrate",
			),
			array(
				'group' => 'Cleaning & safety',
				'open'  => '',
				'rows'  => "Cleaning system | Pyrolytic self-clean\nDoor | Quadruple-glazed, cool-touch\nDoor action | Soft open-and-close\nInner glass | Removable for cleaning",
			),
			array(
				'group' => 'Dimensions',
				'open'  => '',
				'rows'  => "Appliance (H×W×D) | 597 × 595 × 550 mm\nBuilt-in housing | Standard 60cm tall unit\nCabinet cut-out | ?\nNet weight | ?",
			),
			array(
				'group' => 'Power & energy',
				'open'  => '',
				'rows'  => "Energy class | A\nConnected load | 2,800 W (2.8 kW)\nVoltage / frequency | 220–240 V · 50/60 Hz\nSupply | Hardwired — fitting by a qualified electrician",
			),
			array(
				'group' => 'Warranty & support',
				'open'  => '',
				'rows'  => "Warranty | 2 years parts & labour\nBefore you buy | Call-to-order fit & spec advice\nAftercare | UK support — details on request",
			),
		);
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Specifications · F6011PROPLX' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'The full technical picture' ) );
		$this->add_control( 'intro', array( 'label' => esc_html__( 'Intro', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Real figures from the manufacturer where confirmed. Items marked “on request” will be supplied on enquiry rather than guessed.' ) );
		$this->add_control( 'disclaimer', array( 'label' => esc_html__( 'Disclaimer', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Specifications are provided in good faith and may be updated by the manufacturer. Confirm anything critical to your installation before ordering.' ) );
		$this->add_control( 'on_request_text', array( 'label' => esc_html__( '"On request" text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'On request' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_groups', array( 'label' => esc_html__( 'Spec groups', 'smg-appliances' ) ) );
		$repeater = new Repeater();
		$repeater->add_control( 'group', array( 'label' => esc_html__( 'Group title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Group' ) );
		$repeater->add_control( 'open', array( 'label' => esc_html__( 'Open by default', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => '' ) );
		$repeater->add_control(
			'rows',
			array(
				'label'       => esc_html__( 'Rows', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXTAREA,
				'rows'        => 8,
				'description' => esc_html__( 'One per line: Label | Value. Use "?" as the value for "On request".', 'smg-appliances' ),
				'default'     => '',
			)
		);
		$this->add_control(
			'groups',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ group }}}',
				'default'     => $this->default_groups(),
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
				'selectors'  => array( '{{WRAPPER}} .smg-specs__grid' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-specs' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-specs .smg-sec-title' );
		$this->add_control( 'intro_color', array( 'label' => esc_html__( 'Intro colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-specs .smg-sec-intro' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_acc', array( 'label' => esc_html__( 'Accordion', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'acc_title', '{{WRAPPER}} .smg-acc__btn' );
		$this->add_control( 'acc_title_open', array( 'label' => esc_html__( 'Title (open)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-acc.open .smg-acc__btn' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'label_color', array( 'label' => esc_html__( 'Row label colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-specrow dt' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'value_color', array( 'label' => esc_html__( 'Row value colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-specrow dd' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		if ( empty( $s['groups'] ) ) {
			return;
		}
		?>
		<section class="smg-specs smg-section smg-section--soft">
			<div class="smg-wrap smg-specs__grid">
				<header class="smg-sec-head smg-sec-head--left" data-smg-reveal="up">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow smg-eyebrow--ink"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h2 class="smg-sec-title"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php if ( $s['intro'] ) : ?><p class="smg-sec-intro"><?php echo esc_html( $s['intro'] ); ?></p><?php endif; ?>
					<?php if ( $s['disclaimer'] ) : ?><p class="smg-specs__disclaimer"><?php echo esc_html( $s['disclaimer'] ); ?></p><?php endif; ?>
				</header>

				<div class="smg-accordion" data-smg-acc>
					<?php foreach ( (array) $s['groups'] as $i => $group ) :
						$open = 'yes' === $group['open'];
						$pid  = 'smg-spec-' . $this->get_id() . '-' . $i;
						?>
						<div class="smg-acc<?php echo $open ? ' open' : ''; ?>">
							<h3 style="margin:0">
								<button class="smg-acc__btn" type="button" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $pid ); ?>">
									<span><?php echo esc_html( $group['group'] ); ?></span><span class="smg-acc__sign" aria-hidden="true"></span>
								</button>
							</h3>
							<div class="smg-acc__panel" id="<?php echo esc_attr( $pid ); ?>" role="region">
								<div><div class="smg-acc__inner">
									<dl style="margin:0">
										<?php foreach ( explode( "\n", (string) $group['rows'] ) as $line ) :
											$parts = array_map( 'trim', explode( '|', $line, 2 ) );
											if ( '' === $parts[0] ) {
												continue;
											}
											$value = isset( $parts[1] ) ? $parts[1] : '';
											$req   = '' === $value || '?' === $value;
											?>
											<div class="smg-specrow">
												<dt><?php echo esc_html( $parts[0] ); ?></dt>
												<dd class="<?php echo $req ? 'is-req' : ''; ?>"><?php echo esc_html( $req ? $s['on_request_text'] : $value ); ?></dd>
											</div>
										<?php endforeach; ?>
									</dl>
								</div></div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
