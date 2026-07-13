<?php
/**
 * Video Showcase widget — full-bleed looping video with scrim, parallax,
 * copy block and CTAs, ported from the original "showcase" section.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Widgets;

use SMG\Appliances\Abstracts\Base_Widget;
use Elementor\Controls_Manager;

defined( 'ABSPATH' ) || exit;

/**
 * Video_Showcase
 */
class Video_Showcase extends Base_Widget {

	public function get_name() {
		return 'smg-video-showcase';
	}

	public function get_title() {
		return esc_html__( 'SMG Video Showcase', 'smg-appliances' );
	}

	public function get_icon() {
		return 'eicon-video-camera';
	}

	public function get_keywords() {
		return array( 'smg', 'video', 'showcase', 'cinematic', 'parallax' );
	}

	protected function register_controls() {
		/* ---- Media ---- */
		$this->start_controls_section( 'section_media', array( 'label' => esc_html__( 'Media', 'smg-appliances' ) ) );

		$this->add_control(
			'video',
			array(
				'label'       => esc_html__( 'Video (MP4)', 'smg-appliances' ),
				'type'        => Controls_Manager::MEDIA,
				'media_types' => array( 'video' ),
			)
		);
		$this->add_control(
			'video_url',
			array(
				'label'       => esc_html__( 'External video URL', 'smg-appliances' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'description' => esc_html__( 'Used when no Media Library video is chosen.', 'smg-appliances' ),
			)
		);
		$this->add_control(
			'poster',
			array(
				'label' => esc_html__( 'Poster image', 'smg-appliances' ),
				'type'  => Controls_Manager::MEDIA,
			)
		);
		$this->add_control( 'parallax', array( 'label' => esc_html__( 'Parallax', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );

		$this->end_controls_section();

		/* ---- Copy ---- */
		$this->start_controls_section( 'section_copy', array( 'label' => esc_html__( 'Copy', 'smg-appliances' ) ) );

		$this->add_control( 'eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'In the kitchen' ) );
		$this->add_control( 'title', array( 'label' => esc_html__( 'Title', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'label_block' => true, 'default' => 'It looks like it was always meant to be there' ) );
		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML tag', 'smg-appliances' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array( 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4' ),
			)
		);
		$this->add_control(
			'text',
			array(
				'label'   => esc_html__( 'Text', 'smg-appliances' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Warm cavity light, a readable display at eye level, and a door that closes itself quietly. The Professional Series was made to feel calm to use and tidy to live with — the kind of appliance you stop noticing because it just works.',
			)
		);

		$this->end_controls_section();

		/* ---- Buttons ---- */
		$this->start_controls_section( 'section_buttons', array( 'label' => esc_html__( 'Buttons', 'smg-appliances' ) ) );

		$this->add_control( 'btn1_show', array( 'label' => esc_html__( 'Primary button', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control( 'btn1_text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Add to Cart', 'condition' => array( 'btn1_show' => 'yes' ) ) );
		$this->add_control(
			'btn1_link',
			array(
				'label'       => esc_html__( 'Link', 'smg-appliances' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => '#buy',
				'description' => esc_html__( 'e.g. an anchor to the Hero Buy Panel section.', 'smg-appliances' ),
				'condition'   => array( 'btn1_show' => 'yes' ),
			)
		);
		$this->add_control( 'btn2_show', array( 'label' => esc_html__( 'Outline button', 'smg-appliances' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'separator' => 'before' ) );
		$this->add_control( 'btn2_text', array( 'label' => esc_html__( 'Text', 'smg-appliances' ), 'type' => Controls_Manager::TEXT, 'default' => 'Call to Order', 'condition' => array( 'btn2_show' => 'yes' ) ) );
		$this->add_control(
			'btn2_link',
			array(
				'label'       => esc_html__( 'Link', 'smg-appliances' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'tel:+440000000000',
				'condition'   => array( 'btn2_show' => 'yes' ),
			)
		);

		$this->end_controls_section();

		/* ---- Style ---- */
		$this->start_controls_section( 'style_section', array( 'label' => esc_html__( 'Section', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_responsive_control(
			'min_height',
			array(
				'label'      => esc_html__( 'Min height', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 200, 'max' => 1200 ),
					'vh' => array( 'min' => 20, 'max' => 100 ),
				),
				'selectors'  => array( '{{WRAPPER}} .smg-showcase' => 'min-height:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_responsive_control(
			'inner_pad',
			array(
				'label'      => esc_html__( 'Content vertical padding', 'smg-appliances' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'rem' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 200 ) ),
				'selectors'  => array( '{{WRAPPER}} .smg-showcase__inner' => 'padding-block:{{SIZE}}{{UNIT}};' ),
			)
		);
		$this->add_control(
			'scrim_show',
			array(
				'label'     => esc_html__( 'Scrim overlay', 'smg-appliances' ),
				'type'      => Controls_Manager::SELECT,
				'default'   => 'block',
				'options'   => array( 'block' => esc_html__( 'Show', 'smg-appliances' ), 'none' => esc_html__( 'Hide', 'smg-appliances' ) ),
				'selectors' => array( '{{WRAPPER}} .smg-showcase__scrim' => 'display:{{VALUE}};' ),
			)
		);
		$this->add_control(
			'scrim_color',
			array(
				'label'       => esc_html__( 'Scrim tint', 'smg-appliances' ),
				'type'        => Controls_Manager::COLOR,
				'description' => esc_html__( 'Replaces the default gradient with a flat tint.', 'smg-appliances' ),
				'selectors'   => array( '{{WRAPPER}} .smg-showcase__scrim' => 'background:{{VALUE}};' ),
				'condition'   => array( 'scrim_show' => 'block' ),
			)
		);
		$this->end_controls_section();

		$this->start_controls_section( 'style_copy', array( 'label' => esc_html__( 'Copy', 'smg-appliances' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->register_text_style_controls( 'eyebrow', '{{WRAPPER}} .smg-showcase .smg-eyebrow' );
		$this->register_text_style_controls( 'title', '{{WRAPPER}} .smg-showcase .smg-sec-title' );
		$this->register_text_style_controls( 'text', '{{WRAPPER}} .smg-showcase__copy p' );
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
			$attrs .= ' target="_blank"';
		}
		$rel = array();
		if ( ! empty( $link['is_external'] ) ) {
			$rel[] = 'noopener';
		}
		if ( ! empty( $link['nofollow'] ) ) {
			$rel[] = 'nofollow';
		}
		if ( $rel ) {
			$attrs .= ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"';
		}
		return $attrs;
	}

	protected function render() {
		$s   = $this->get_settings_for_display();
		$src = ! empty( $s['video']['url'] ) ? $s['video']['url'] : (string) $s['video_url'];
		$tag = in_array( $s['title_tag'], array( 'h2', 'h3', 'h4' ), true ) ? $s['title_tag'] : 'h2';
		?>
		<section class="smg-showcase smg-section--dark">
			<div class="smg-showcase__media">
				<?php if ( $src ) : ?>
					<video class="smg-showcase__video" <?php echo 'yes' === $s['parallax'] ? 'data-smg-parallax' : ''; ?>
						autoplay muted loop playsinline preload="metadata"
						<?php if ( ! empty( $s['poster']['url'] ) ) : ?>poster="<?php echo esc_url( $s['poster']['url'] ); ?>"<?php endif; ?>
						aria-hidden="true">
						<source src="<?php echo esc_url( $src ); ?>" type="video/mp4" />
					</video>
				<?php elseif ( ! empty( $s['poster']['url'] ) ) : ?>
					<img class="smg-showcase__video" <?php echo 'yes' === $s['parallax'] ? 'data-smg-parallax' : ''; ?> src="<?php echo esc_url( $s['poster']['url'] ); ?>" alt="" aria-hidden="true" />
				<?php endif; ?>
				<div class="smg-showcase__scrim" aria-hidden="true"></div>
			</div>
			<div class="smg-wrap smg-showcase__inner">
				<div class="smg-showcase__copy" data-smg-reveal="up">
					<?php if ( $s['eyebrow'] ) : ?><p class="smg-eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p><?php endif; ?>
					<<?php echo esc_html( $tag ); ?> class="smg-sec-title smg-sec-title--light"><?php echo esc_html( $s['title'] ); ?></<?php echo esc_html( $tag ); ?>>
					<?php if ( $s['text'] ) : ?><p><?php echo esc_html( $s['text'] ); ?></p><?php endif; ?>
					<?php if ( 'yes' === $s['btn1_show'] || 'yes' === $s['btn2_show'] ) : ?>
						<div class="smg-showcase__cta">
							<?php if ( 'yes' === $s['btn1_show'] ) : ?>
								<a class="smg-btn smg-btn--primary smg-btn--lg" <?php echo $this->link_attrs( $s['btn1_link'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link_attrs(). ?>><?php echo esc_html( $s['btn1_text'] ); ?></a>
							<?php endif; ?>
							<?php if ( 'yes' === $s['btn2_show'] ) : ?>
								<a class="smg-btn smg-btn--line smg-btn--lg" <?php echo $this->link_attrs( $s['btn2_link'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in link_attrs(). ?>><?php echo esc_html( $s['btn2_text'] ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</section>
		<?php
	}
}
