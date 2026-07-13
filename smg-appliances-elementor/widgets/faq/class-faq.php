<?php
/**
 * FAQ widget — Q/A accordion with optional FAQPage JSON-LD schema.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Faq
 */
class Faq extends Base_Widget {

	public function get_name() {
		return 'smg-faq';
	}

	public function get_title() {
		return esc_html__( 'SMG FAQ', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-help-o';
	}

	public function get_keywords() {
		return array( 'smg', 'faq', 'questions', 'accordion' );
	}

	/**
	 * Original page FAQs.
	 *
	 * @return array
	 */
	private function default_faqs() {
		return array(
			array(
				'q' => 'Will this fit a standard 60cm built-in unit?',
				'a' => "Yes — it's built for a standard 60cm tall housing and measures 597 × 595 × 550 mm (H×W×D). If you're replacing an existing oven, send us your cut-out measurements and we'll confirm the fit before you order.",
			),
			array(
				'q' => 'Can I call before placing an order?',
				'a' => "Absolutely, and we'd encourage it for a built-in appliance. Call us and we'll check the finish, fit and power supply with you so there are no surprises on delivery.",
			),
			array(
				'q' => 'Do you offer delivery?',
				'a' => 'Yes, UK delivery is available and booked around you. Exact lead times and any installation options are shown at checkout — or just ask when you call.',
			),
			array(
				'q' => 'Can I order online?',
				'a' => 'Yes. Choose your finish, add it to the cart and check out securely. Prefer to talk it through first? Call to order and we\'ll place it for you.',
			),
			array(
				'q' => 'What finishes are available?',
				'a' => 'Two: Stainless Steel (F6011PROPLX) and Carbonio matt black (F6011PROPLN). The oven is identical inside — only the front finish changes.',
			),
			array(
				'q' => 'Does it have pyrolytic self-cleaning?',
				'a' => 'Yes. The pyrolytic cycle heats the cavity to break down grease and food residue into a fine ash you simply wipe away — no chemical oven cleaners needed.',
			),
			array(
				'q' => 'What is the oven capacity?',
				'a' => '76 litres of usable space across 5 shelf levels — enough to cook several dishes at once or fit a large roasting tray comfortably.',
			),
			array(
				'q' => 'What if I need help choosing?',
				'a' => "That's what we're here for. Tell us about your kitchen and how you cook, and we'll help you decide whether this is the right oven — no pressure to buy.",
			),
			array(
				'q' => 'What should I check before ordering?',
				'a' => "Three things: your cabinet cut-out size, that you have (or can arrange) a suitable hardwired electrical supply, and which finish suits your kitchen. We'll happily run through all three with you on the phone.",
			),
		);
	}

	protected function register_controls() {
		$this->start_controls_section( 'section_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Good to know' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Questions before you order' ) );
		$this->add_control(
			'intro',
			array(
				'label'       => esc_html__( 'Intro', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => "Can't see your question? <a href=\"tel:+440000000000\">Call us</a> — we're happy to check the details with you.",
				'description' => esc_html__( 'Basic HTML allowed (links).', 'smg-appliances' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'section_items', array( 'label' => esc_html__( 'Questions', 'smg-appliances' ) ) );
		$repeater = new Repeater();
		$repeater->add_control( 'q', array( 'label' => esc_html__( 'Question', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Question?' ) );
		$repeater->add_control( 'a', array( 'label' => esc_html__( 'Answer', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$this->add_control(
			'items',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ q }}}',
				'default'     => $this->default_faqs(),
			)
		);
		$this->add_control(
			'schema',
			array(
				'label'       => esc_html__( 'FAQ schema (JSON-LD)', 'smg-appliances' ),
				'type'        => Controls_Manager::SWITCHER,
				'default'     => '',
				'description' => esc_html__( 'Outputs structured data for rich results. Enable on one FAQ per page only.', 'smg-appliances' ),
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
				'selectors'  => array( '{{WRAPPER}} .smg-faq__grid' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-faq' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-faq .smg-sec-title' );
		$this->add_control( 'intro_color', array( 'label' => esc_html__( 'Intro colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-faq .smg-sec-intro' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_acc', array( 'label' => esc_html__( 'Accordion', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'acc_title', '{{WRAPPER}} .smg-acc__btn' );
		$this->add_control( 'acc_title_open', array( 'label' => esc_html__( 'Question (open)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-acc.open .smg-acc__btn' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'answer_color', array( 'label' => esc_html__( 'Answer colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-acc__inner' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = array();
		foreach ( (array) $s['items'] as $item ) {
			if ( '' !== trim( (string) $item['q'] ) ) {
				$items[] = $item;
			}
		}
		if ( ! $items ) {
			return;
		}
		$kses = array( 'a' => array( 'href' => array() ), 'strong' => array(), 'em' => array(), 'br' => array() );
		?>
		<section class="smg-faq smg-section smg-section--soft">
			<div class="smg-wrap smg-faq__grid">
				<header class="smg-sec-head smg-sec-head--left" data-smg-reveal="up">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow smg-eyebrow--ink"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h2 class="smg-sec-title"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php if ( $s['intro'] ) : ?><p class="smg-sec-intro"><?php echo wp_kses( $s['intro'], $kses ); ?></p><?php endif; ?>
				</header>

				<div class="smg-accordion" data-smg-acc>
					<?php foreach ( $items as $i => $item ) :
						$pid = 'smg-faq-' . $this->get_id() . '-' . $i;
						?>
						<div class="smg-acc">
							<h3 style="margin:0">
								<button class="smg-acc__btn" type="button" aria-expanded="false" aria-controls="<?php echo esc_attr( $pid ); ?>">
									<span><?php echo esc_html( $item['q'] ); ?></span><span class="smg-acc__sign" aria-hidden="true"></span>
								</button>
							</h3>
							<div class="smg-acc__panel" id="<?php echo esc_attr( $pid ); ?>" role="region">
								<div><div class="smg-acc__inner"><p><?php echo esc_html( $item['a'] ); ?></p></div></div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( 'yes' === $s['schema'] ) : ?>
				<script type="application/ld+json"><?php echo wp_json_encode( $this->build_schema( $items ), JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
			<?php endif; ?>
		</section>
		<?php
	}

	/**
	 * FAQPage structured data.
	 *
	 * @param array $items Q/A items.
	 * @return array
	 */
	private function build_schema( $items ) {
		return array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => array_map(
				static function ( $item ) {
					return array(
						'@type'          => 'Question',
						'name'           => (string) $item['q'],
						'acceptedAnswer' => array(
							'@type' => 'Answer',
							'text'  => (string) $item['a'],
						),
					);
				},
				$items
			),
		);
	}
}
