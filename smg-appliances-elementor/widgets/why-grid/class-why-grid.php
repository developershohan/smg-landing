<?php
/**
 * Why Grid widget — editorial asymmetric grid: lead image card, two small
 * cards, and a dark wide card with a stats block.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;
use Elementor\Repeater;

defined( 'ABSPATH' ) || exit;

/**
 * Why_Grid
 */
class Why_Grid extends Base_Widget {

	public function get_name() {
		return 'smg-why-grid';
	}

	public function get_title() {
		return esc_html__( 'SMG Why Grid', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-inner-section';
	}

	public function get_keywords() {
		return array( 'smg', 'why', 'benefits', 'grid', 'stats' );
	}

	protected function register_controls() {
		/* ---- Header ---- */
		$this->start_controls_section( 'section_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ) ) );
		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Why it earns its place' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'A practical upgrade for a premium kitchen finish' ) );
		$this->add_control( 'intro', array( 'label' => esc_html__( 'Intro', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => "No jargon, no overselling — just the things you'll notice every week once it's installed." ) );
		$this->end_controls_section();

		/* ---- Lead card ---- */
		$this->start_controls_section( 'section_lead', array( 'label' => esc_html__( 'Lead card', 'smg-appliances' ) ) );
		$this->add_control( 'lead_image', array( 'label' => esc_html__( 'Image', 'smg-appliances' ), 'type' => Controls_Manager::MEDIA ) );
		$this->add_control( 'lead_title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Designed for modern built-in kitchens' ) );
		$this->add_control( 'lead_text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Flush-fitting in a standard 60cm housing, with a flat metal front and clean LCD panel — it looks deliberate next to your run, not bolted on.' ) );
		$this->add_control( 'lead_link_text', array( 'label' => esc_html__( 'Link text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'See both finishes' ) );
		$this->add_control( 'lead_link', array( 'label' => esc_html__( 'Link', 'smg-appliances' ), 'type' => Controls_Manager::URL, 'placeholder' => '#finishes' ) );
		$this->end_controls_section();

		/* ---- Small cards ---- */
		$this->start_controls_section( 'section_cards', array( 'label' => esc_html__( 'Cards', 'smg-appliances' ) ) );
		$card = new Repeater();
		$card->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Card title' ) );
		$card->add_control( 'text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );
		$this->add_control(
			'cards',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $card->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array( 'title' => 'Flexible everyday cooking', 'text' => 'Eleven functions — fan baking, grilling, turbo roasting, fast preheat, plus eco, proofing and defrost.' ),
					array( 'title' => 'Less scrubbing, genuinely', 'text' => 'Run the pyrolytic cycle and grease burns down to a fine ash you wipe away. No chemicals, no elbow grease.' ),
				),
			)
		);
		$this->end_controls_section();

		/* ---- Wide card + stats ---- */
		$this->start_controls_section( 'section_wide', array( 'label' => esc_html__( 'Wide card & stats', 'smg-appliances' ) ) );
		$this->add_control( 'wide_title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Reliable performance you can trust' ) );
		$this->add_control( 'wide_text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'A 2,800W element, infrared grill and even fan circulation for steady, repeatable results — backed by a 2-year warranty.' ) );
		$stat = new Repeater();
		$stat->add_control( 'value', array( 'label' => esc_html__( 'Value', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => '76 L' ) );
		$stat->add_control( 'label', array( 'label' => esc_html__( 'Label', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Usable capacity' ) );
		$this->add_control(
			'stats',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $stat->get_controls(),
				'title_field' => '{{{ value }}} — {{{ label }}}',
				'default'     => array(
					array( 'value' => '76 L', 'label' => 'Usable capacity' ),
					array( 'value' => '11', 'label' => 'Cooking functions' ),
					array( 'value' => '5', 'label' => 'Shelf levels' ),
					array( 'value' => '2 yr', 'label' => 'Warranty' ),
				),
			)
		);
		$this->end_controls_section();

		/* ---- Style ---- */
		$this->start_controls_section( 'style_section', array( 'label' => esc_html__( 'Section', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'grid_gap',
			array(
				'label'      => esc_html__( 'Grid gap', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-why__grid' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-why' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_head', array( 'label' => esc_html__( 'Header', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-why .smg-sec-title' );
		$this->add_control( 'intro_color', array( 'label' => esc_html__( 'Intro colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-why .smg-sec-intro' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_cards', array( 'label' => esc_html__( 'Cards', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_box_style_controls( 'card', '{{WRAPPER}} .smg-why__card' );
		$this->add_control( 'card_title_color', array( 'label' => esc_html__( 'Card title colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-why__card h3, {{WRAPPER}} .smg-why__lead-copy h3' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'card_text_color', array( 'label' => esc_html__( 'Card text colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-why__card p, {{WRAPPER}} .smg-why__lead-copy p' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_wide', array( 'label' => esc_html__( 'Wide card', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'wide_gap',
			array(
				'label'      => esc_html__( 'Inner gap', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-why__wide' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'stats_columns',
			array(
				'label'     => esc_html__( 'Stats columns', 'smg-appliances' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1,
				'max'       => 4,
				'selectors' => array( '{{WRAPPER}} .smg-why__stats' => 'grid-template-columns:repeat({{VALUE}},1fr);' ),
			)
		);
		$this->register_box_style_controls( 'wide', '{{WRAPPER}} .smg-why__wide' );
		$this->add_control( 'stat_value_color', array( 'label' => esc_html__( 'Stat value colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-why__stats strong' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'stat_label_color', array( 'label' => esc_html__( 'Stat label colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-why__stats span' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		?>
		<section class="smg-why smg-section">
			<div class="smg-wrap">
				<header class="smg-sec-head" data-smg-reveal="up">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow smg-eyebrow--ink"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<h2 class="smg-sec-title"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php if ( $s['intro'] ) : ?><p class="smg-sec-intro"><?php echo esc_html( $s['intro'] ); ?></p><?php endif; ?>
				</header>

				<div class="smg-why__grid">
					<article class="smg-why__lead" data-smg-reveal="left">
						<div class="smg-why__lead-img" data-smg-fx="zoom">
							<?php if ( ! empty( $s['lead_image']['url'] ) ) : ?>
								<img src="<?php echo esc_url( $s['lead_image']['url'] ); ?>" alt="<?php echo esc_attr( $s['lead_title'] ); ?>" loading="lazy" decoding="async" />
							<?php endif; ?>
						</div>
						<div class="smg-why__lead-copy">
							<h3><?php echo esc_html( $s['lead_title'] ); ?></h3>
							<p><?php echo esc_html( $s['lead_text'] ); ?></p>
							<?php if ( $s['lead_link_text'] && ! empty( $s['lead_link']['url'] ) ) : ?>
								<a class="smg-link-arrow" href="<?php echo esc_url( $s['lead_link']['url'] ); ?>"><?php echo esc_html( $s['lead_link_text'] ); ?><span aria-hidden="true">→</span></a>
							<?php endif; ?>
						</div>
					</article>

					<?php foreach ( (array) $s['cards'] as $card ) : ?>
						<article class="smg-why__card" data-smg-reveal="up" data-smg-fx="card">
							<h3><?php echo esc_html( $card['title'] ); ?></h3>
							<p><?php echo esc_html( $card['text'] ); ?></p>
						</article>
					<?php endforeach; ?>

					<article class="smg-why__wide" data-smg-reveal="up">
						<div>
							<h3><?php echo esc_html( $s['wide_title'] ); ?></h3>
							<p><?php echo esc_html( $s['wide_text'] ); ?></p>
						</div>
						<?php if ( ! empty( $s['stats'] ) ) : ?>
							<ul class="smg-why__stats" data-smg-stagger>
								<?php foreach ( (array) $s['stats'] as $stat ) : ?>
									<li><strong><?php echo esc_html( $stat['value'] ); ?></strong><span><?php echo esc_html( $stat['label'] ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</article>
				</div>
			</div>
		</section>
		<?php
	}
}
