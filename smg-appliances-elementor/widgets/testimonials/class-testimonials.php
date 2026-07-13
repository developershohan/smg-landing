<?php
/**
 * Testimonials widget — rotating card carousel with dot navigation and an
 * optional brand "logo cloud" (text marks), ported from the original page.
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
 * Testimonials
 */
class Testimonials extends Base_Widget {

	const STAR_SVG = '<svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M12 2l2.9 6.3 6.9.7-5.1 4.6 1.4 6.8L12 17.8 5.9 20.4l1.4-6.8L2.2 9l6.9-.7z"/></svg>';

	public function get_name() {
		return 'smg-testimonials';
	}

	public function get_title() {
		return esc_html__( 'SMG Testimonials', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	public function get_keywords() {
		return array( 'smg', 'testimonials', 'reviews', 'carousel', 'brands' );
	}

	protected function register_controls() {
		/* ---- Intro ---- */
		$this->start_controls_section( 'section_intro', array( 'label' => esc_html__( 'Intro', 'smg-appliances' ) ) );
		$this->add_control( 'badge', array( 'label' => esc_html__( 'Badge', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Customer confidence' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'What buyers tell us' ) );
		$this->add_control( 'intro', array( 'label' => esc_html__( 'Intro', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => "Don't just take our word for it — see what customers say about ordering with us." ) );
		$this->end_controls_section();

		/* ---- Testimonials ---- */
		$this->start_controls_section( 'section_items', array( 'label' => esc_html__( 'Testimonials', 'smg-appliances' ) ) );

		$repeater = new Repeater();
		$repeater->add_control( 'name', array( 'label' => esc_html__( 'Name', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Customer name' ) );
		$repeater->add_control( 'role', array( 'label' => esc_html__( 'Role / location', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => '' ) );
		$repeater->add_control( 'rating', array( 'label' => esc_html__( 'Rating (1–5)', 'smg-appliances' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 5, 'default' => 5 ) );
		$repeater->add_control( 'quote', array( 'label' => esc_html__( 'Quote', 'smg-appliances' ), 'type' => Controls_Manager::TEXTAREA, 'default' => '' ) );

		$this->add_control(
			'items',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ name }}}',
				'default'     => array(
					array(
						'name'   => 'Hannah & Tom',
						'role'   => 'Kitchen renovation · Leeds',
						'rating' => 5,
						'quote'  => 'The team checked our cabinet measurements over the phone before we ordered, so it dropped straight in. The Carbonio finish looks incredible against our oak units.',
					),
					array(
						'name'   => 'Priya Sharma',
						'role'   => 'New-build owner · Manchester',
						'rating' => 5,
						'quote'  => "Genuinely the easiest appliance purchase we've made. Clear advice, no pushy sales, and the pyrolytic clean is as good as they said — I haven't scrubbed it once.",
					),
					array(
						'name'   => 'David Okafor',
						'role'   => 'Home cook · Bristol',
						'rating' => 5,
						'quote'  => 'Cooks evenly across both shelves, the door closes itself so quietly, and the display is dead simple. Worth the upgrade from our old basic oven.',
					),
				),
			)
		);

		$this->add_control( 'autoplay', array( 'label' => esc_html__( 'Autoplay', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'interval', array( 'label' => esc_html__( 'Interval (ms)', 'smg-appliances' ), 'type' => Controls_Manager::NUMBER, 'min' => 1500, 'default' => 6000, 'condition' => array( 'autoplay' => 'yes' ) ) );

		$this->end_controls_section();

		/* ---- Brands ---- */
		$this->start_controls_section( 'section_brands', array( 'label' => esc_html__( 'Brands', 'smg-appliances' ) ) );
		$this->add_control( 'show_brands', array( 'label' => esc_html__( 'Show brand row', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'brands_heading', array( 'label' => esc_html__( 'Heading', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'Premium appliance brands we supply', 'condition' => array( 'show_brands' => 'yes' ) ) );

		$brand = new Repeater();
		$brand->add_control( 'brand', array( 'label' => esc_html__( 'Brand', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Brand' ) );
		$this->add_control(
			'brands',
			array(
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $brand->get_controls(),
				'title_field' => '{{{ brand }}}',
				'condition'   => array( 'show_brands' => 'yes' ),
				'default'     => array(
					array( 'brand' => 'Bertazzoni' ),
					array( 'brand' => 'Smeg' ),
					array( 'brand' => 'Bosch' ),
					array( 'brand' => 'Neff' ),
					array( 'brand' => 'AEG' ),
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
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 120 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-tst__grid' => 'gap:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'stage_height',
			array(
				'label'      => esc_html__( 'Stage min height', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 200, 'max' => 700 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-tst__stage' => 'min-height:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->register_box_style_controls( 'section', '{{WRAPPER}} .smg-tst' );
		$this->end_controls_section();

		$this->start_controls_section( 'style_intro_s', array( 'label' => esc_html__( 'Intro', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-tst .smg-sec-title' );
		$this->add_control( 'intro_color', array( 'label' => esc_html__( 'Intro colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tst .smg-sec-intro' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'badge_color', array( 'label' => esc_html__( 'Badge colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tst__badge' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'badge_bg', array( 'label' => esc_html__( 'Badge background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tst__badge' => 'background:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_card', array( 'label' => esc_html__( 'Card', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_box_style_controls( 'card', '{{WRAPPER}} .smg-tcard' );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'quote_typo', 'label' => esc_html__( 'Quote typography', 'smg-appliances' ), 'selector' => '{{WRAPPER}} .smg-tcard__quote' ) );
		$this->add_control( 'quote_color', array( 'label' => esc_html__( 'Quote colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tcard__quote' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'stars_color', array( 'label' => esc_html__( 'Stars colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tcard__stars' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'name_color', array( 'label' => esc_html__( 'Name colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tcard__name' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'role_color', array( 'label' => esc_html__( 'Role colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tcard__role' => 'color:{{VALUE}};' ) ) );
		$this->add_control( 'avatar_bg', array( 'label' => esc_html__( 'Avatar background', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tcard__avatar' => 'background:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_dots', array( 'label' => esc_html__( 'Dots', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'dot_color', array( 'label' => esc_html__( 'Dot', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tst__dot' => 'background:{{VALUE}};' ) ) );
		$this->add_control( 'dot_color_a', array( 'label' => esc_html__( 'Dot (active)', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tst__dot[aria-selected="true"]' => 'background:{{VALUE}};' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'style_logos', array( 'label' => esc_html__( 'Brands', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE, 'condition' => array( 'show_brands' => 'yes' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'logo_typo', 'selector' => '{{WRAPPER}} .smg-tst__logos li' ) );
		$this->register_text_style_controls( 'logo', '{{WRAPPER}} .smg-tst__logos li' );
		$this->add_control( 'logos_heading_color', array( 'label' => esc_html__( 'Heading colour', 'smg-appliances' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .smg-tst__logos h3' => 'color:{{VALUE}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$items = (array) $s['items'];
		if ( ! $items ) {
			return;
		}
		$autoplay = 'yes' === $s['autoplay'];
		$interval = max( 1500, (int) $s['interval'] );
		?>
		<section class="smg-tst smg-section" data-smg-tst data-autoplay="<?php echo esc_attr( $autoplay ? '1' : '0' ); ?>" data-interval="<?php echo esc_attr( $interval ); ?>">
			<div class="smg-wrap smg-tst__grid">
				<div class="smg-tst__intro" data-smg-reveal="left">
					<?php if ( $s['badge'] ) : ?>
						<span class="smg-tst__badge"><?php echo self::STAR_SVG; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $s['badge'] ); ?></span>
					<?php endif; ?>
					<h2 class="smg-sec-title"><?php echo esc_html( $s['title'] ); ?></h2>
					<?php if ( $s['intro'] ) : ?><p class="smg-sec-intro"><?php echo esc_html( $s['intro'] ); ?></p><?php endif; ?>
					<div class="smg-tst__dots" data-smg-tst-dots role="tablist" aria-label="<?php esc_attr_e( 'Choose a testimonial', 'smg-appliances' ); ?>">
						<?php foreach ( $items as $i => $item ) : ?>
							<button class="smg-tst__dot" type="button" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: index */ __( 'Testimonial %d', 'smg-appliances' ), $i + 1 ) ); ?>"></button>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="smg-tst__stage" data-smg-tst-stage aria-live="polite">
					<span class="smg-tst__deco smg-tst__deco--a" aria-hidden="true"></span>
					<span class="smg-tst__deco smg-tst__deco--b" aria-hidden="true"></span>
					<?php foreach ( $items as $i => $item ) :
						$rating  = min( 5, max( 1, (int) $item['rating'] ) );
						$initial = strtoupper( mb_substr( trim( (string) $item['name'] ), 0, 1 ) );
						?>
						<article class="smg-tcard<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tabpanel">
							<div class="smg-tcard__stars" aria-label="<?php echo esc_attr( sprintf( /* translators: %d: rating */ __( '%d out of 5', 'smg-appliances' ), $rating ) ); ?>"><?php echo str_repeat( self::STAR_SVG, $rating ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
							<blockquote class="smg-tcard__quote"><span class="smg-tcard__qmark" aria-hidden="true">&ldquo;</span><?php echo esc_html( $item['quote'] ); ?></blockquote>
							<footer class="smg-tcard__foot">
								<span class="smg-tcard__avatar" aria-hidden="true"><?php echo esc_html( $initial ); ?></span>
								<span><span class="smg-tcard__name"><?php echo esc_html( $item['name'] ); ?></span><span class="smg-tcard__role"><?php echo esc_html( $item['role'] ); ?></span></span>
							</footer>
						</article>
					<?php endforeach; ?>
				</div>
			</div>

			<?php if ( 'yes' === $s['show_brands'] && ! empty( $s['brands'] ) ) : ?>
				<div class="smg-wrap smg-tst__logos" data-smg-reveal="up">
					<?php if ( $s['brands_heading'] ) : ?><h3><?php echo esc_html( $s['brands_heading'] ); ?></h3><?php endif; ?>
					<ul>
						<?php foreach ( (array) $s['brands'] as $b ) : ?>
							<li><?php echo esc_html( $b['brand'] ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}
