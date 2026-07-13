<?php
/**
 * Reusable Elementor control groups shared by every widget.
 *
 * @package SMG\Appliances
 */

namespace SMG\Appliances\Traits;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Typography;

defined( 'ABSPATH' ) || exit;

/**
 * Style_Controls
 *
 * Small, composable helpers so each widget can add a full "box" style group
 * (padding, radius, background/border/shadow with Normal + Hover tabs) or a
 * "text" style group (typography + colour with Normal + Hover tabs) in one call.
 *
 * All defaults are intentionally left empty: the widget's style.css already
 * reproduces the original design via the --smg-* tokens, so an untouched
 * control changes nothing and the pixel-perfect default is preserved. Setting a
 * control overrides on top (Elementor's {{WRAPPER}} selector wins on specificity).
 */
trait Style_Controls {

	/**
	 * Padding + radius + Normal/Hover (background, border, box-shadow, transition)
	 * for a single "box" selector.
	 *
	 * @param string $prefix   Unique control-id prefix (e.g. 'section').
	 * @param string $selector CSS selector, usually '{{WRAPPER}} .smg-...'.
	 * @param array  $args     Optional. 'hover_selector' to override "$selector:hover".
	 */
	protected function register_box_style_controls( $prefix, $selector, $args = array() ) {
		$hover = isset( $args['hover_selector'] ) ? $args['hover_selector'] : $selector . ':hover';

		$this->add_responsive_control(
			$prefix . '_padding',
			array(
				'label'      => esc_html__( 'Padding', 'smg-appliances' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem', '%' ),
				'selectors'  => array(
					$selector => 'padding:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			$prefix . '_radius',
			array(
				'label'      => esc_html__( 'Border radius', 'smg-appliances' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					$selector => 'border-radius:{{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};overflow:hidden;',
				),
			)
		);

		$this->start_controls_tabs( $prefix . '_tabs' );

		// --- Normal ---
		$this->start_controls_tab( $prefix . '_tab_normal', array( 'label' => esc_html__( 'Normal', 'smg-appliances' ) ) );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => $prefix . '_bg',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $selector,
			)
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => $prefix . '_border',
				'selector' => $selector,
			)
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => $prefix . '_shadow',
				'selector' => $selector,
			)
		);

		$this->end_controls_tab();

		// --- Hover ---
		$this->start_controls_tab( $prefix . '_tab_hover', array( 'label' => esc_html__( 'Hover', 'smg-appliances' ) ) );

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => $prefix . '_bg_hover',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => $hover,
			)
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => $prefix . '_border_hover',
				'selector' => $hover,
			)
		);
		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => $prefix . '_shadow_hover',
				'selector' => $hover,
			)
		);
		$this->add_control(
			$prefix . '_transition',
			array(
				'label'     => esc_html__( 'Hover transition (ms)', 'smg-appliances' ),
				'type'      => Controls_Manager::SLIDER,
				'range'     => array( 'px' => array( 'min' => 0, 'max' => 1500 ) ),
				'selectors' => array(
					$selector => 'transition:background-color {{SIZE}}ms ease,border-color {{SIZE}}ms ease,box-shadow {{SIZE}}ms ease,transform {{SIZE}}ms ease;',
				),
			)
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();
	}

	/**
	 * Typography + Normal/Hover colour for a text selector.
	 *
	 * @param string $prefix   Unique control-id prefix (e.g. 'title').
	 * @param string $selector CSS selector, usually '{{WRAPPER}} .smg-...'.
	 * @param array  $args     Optional. 'hover_selector' to override "$selector:hover".
	 */
	protected function register_text_style_controls( $prefix, $selector, $args = array() ) {
		$hover = isset( $args['hover_selector'] ) ? $args['hover_selector'] : $selector . ':hover';

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array(
				'name'     => $prefix . '_typography',
				'selector' => $selector,
			)
		);

		$this->start_controls_tabs( $prefix . '_color_tabs' );

		$this->start_controls_tab( $prefix . '_color_tab_normal', array( 'label' => esc_html__( 'Normal', 'smg-appliances' ) ) );
		$this->add_control(
			$prefix . '_color',
			array(
				'label'     => esc_html__( 'Text colour', 'smg-appliances' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $selector => 'color:{{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		$this->start_controls_tab( $prefix . '_color_tab_hover', array( 'label' => esc_html__( 'Hover', 'smg-appliances' ) ) );
		$this->add_control(
			$prefix . '_color_hover',
			array(
				'label'     => esc_html__( 'Text colour', 'smg-appliances' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( $hover => 'color:{{VALUE}};' ),
			)
		);
		$this->end_controls_tab();

		$this->end_controls_tabs();
	}
}
