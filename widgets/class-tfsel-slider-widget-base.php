<?php

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Shared controls and rendering helpers for Touch Fashion Slider widgets.
 */
abstract class Tfsel_Slider_Widget_Base extends Widget_Base {

	public function get_script_depends() {
		return array( 'tfsel-slider-core' );
	}

	/**
	 * Add common slider behavior controls while retaining legacy control IDs.
	 *
	 * @param array $args Defaults/feature overrides.
	 */
	protected function add_tfsel_slider_settings( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'navigation'        => 'both',
				'animation'         => 'fade-up',
				'effect'            => 'slide',
				'speed'             => 800,
				'autoplay'          => 'no',
				'autoplay_delay'    => 5000,
				'loop'              => 'no',
				'pause_on_hover'    => 'yes',
				'keyboard'          => 'yes',
				'custom_height'     => 700,
				'navigation_options'=> array(
					'both'   => esc_html__( 'Arrows and Dots', 'touch-fashion-slider' ),
					'arrows' => esc_html__( 'Arrows', 'touch-fashion-slider' ),
					'dots'   => esc_html__( 'Dots', 'touch-fashion-slider' ),
					'none'   => esc_html__( 'None', 'touch-fashion-slider' ),
				),
			)
		);

		$this->start_controls_section(
			'settings_section',
			array(
				'label' => esc_html__( 'Slider Settings', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'slider_height',
			array(
				'label'   => esc_html__( 'Slider Height', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '100vh',
				'options' => array(
					'100vh'  => esc_html__( '100vh', 'touch-fashion-slider' ),
					'75vh'   => esc_html__( '75vh', 'touch-fashion-slider' ),
					'50vh'   => esc_html__( '50vh', 'touch-fashion-slider' ),
					'custom' => esc_html__( 'Custom Responsive Height', 'touch-fashion-slider' ),
				),
			)
		);

		$this->add_responsive_control(
			'custom_slider_height',
			array(
				'label'      => esc_html__( 'Custom Height', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 260, 'max' => 1400 ),
					'vh' => array( 'min' => 30, 'max' => 100 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => (int) $args['custom_height'] ),
				'condition'  => array( 'slider_height' => 'custom' ),
				'selectors'  => array(
					'{{WRAPPER}} .tfsel-slider-container' => 'height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_control(
			'navigation',
			array(
				'label'              => esc_html__( 'Navigation', 'touch-fashion-slider' ),
				'type'               => Controls_Manager::SELECT,
				'default'            => $args['navigation'],
				'options'            => $args['navigation_options'],
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'              => esc_html__( 'Slide Speed (ms)', 'touch-fashion-slider' ),
				'type'               => Controls_Manager::NUMBER,
				'min'                => 100,
				'max'                => 5000,
				'step'               => 50,
				'default'            => (int) $args['speed'],
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'content_animation',
			array(
				'label'   => esc_html__( 'Content Animation', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => $args['animation'],
				'options' => array(
					'fade-up'     => esc_html__( 'Fade Up', 'touch-fashion-slider' ),
					'slide-left'  => esc_html__( 'Slide from Left', 'touch-fashion-slider' ),
					'slide-right' => esc_html__( 'Slide from Right', 'touch-fashion-slider' ),
					'zoom'        => esc_html__( 'Zoom In', 'touch-fashion-slider' ),
					'clip-left'   => esc_html__( 'Reveal from Left', 'touch-fashion-slider' ),
				),
			)
		);

		$this->add_control(
			'content_animation_speed',
			array(
				'label'   => esc_html__( 'Content Animation Speed (ms)', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 180,
				'max'     => 5000,
				'step'    => 20,
				'default' => 900,
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Yes', 'touch-fashion-slider' ),
				'label_off'    => esc_html__( 'No', 'touch-fashion-slider' ),
				'return_value' => 'yes',
				'default'      => $args['autoplay'],
			)
		);

		$this->add_control(
			'autoplay_delay',
			array(
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'touch-fashion-slider' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 500,
				'max'       => 30000,
				'step'      => 100,
				'default'   => (int) $args['autoplay_delay'],
				'condition' => array( 'autoplay' => 'yes' ),
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'        => esc_html__( 'Pause on Hover', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => $args['pause_on_hover'],
				'condition'    => array( 'autoplay' => 'yes' ),
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Infinite Loop', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => $args['loop'],
			)
		);

		$this->add_control(
			'keyboard',
			array(
				'label'        => esc_html__( 'Keyboard Navigation', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => $args['keyboard'],
			)
		);

		$this->add_control(
			'force_motion_notice',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Slide/content animations use the plugin animation engine and remain active independently of Elementor/theme animation toggles.', 'touch-fashion-slider' ),
				'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Common container style controls.
	 */
	protected function add_tfsel_container_styles() {
		$this->start_controls_section(
			'general_section',
			array(
				'label' => esc_html__( 'Container', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'tfsel_hero_slider_box_shadow',
				'selector' => '{{WRAPPER}} .tfsel-slider-container',
			)
		);

		$this->add_responsive_control(
			'tfsel_hero_slider_area_margin',
			array(
				'label'      => esc_html__( 'Margin', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .tfsel-slider-container' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'tfsel_hero_slider_area_padding',
			array(
				'label'      => esc_html__( 'Padding', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .tfsel-slider-container' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'tfsel_hero_slider_area_border',
				'selector' => '{{WRAPPER}} .tfsel-slider-container',
			)
		);

		$this->add_responsive_control(
			'tfsel_hero_slider_area_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .tfsel-slider-container' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/**
	 * Shared navigation appearance controls.
	 */
	protected function add_tfsel_navigation_styles() {
		$this->start_controls_section(
			'navigation_style_section',
			array(
				'label' => esc_html__( 'Navigation', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'nav_arrow_color',
			array(
				'label' => esc_html__( 'Arrow Color', 'touch-fashion-slider' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tfsel-slider-container .tfsel-nav-button' => 'color: {{VALUE}};',
					'{{WRAPPER}} .tfsel-slider-container .tfsel-nav-button span' => 'border-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'nav_arrow_background',
			array(
				'label' => esc_html__( 'Arrow Background', 'touch-fashion-slider' ),
				'type' => Controls_Manager::COLOR,
				'global' => array( 'active' => false ),
				'selectors' => array(
					'{{WRAPPER}} .tfsel-slider-container .tfsel-nav-button' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'nav_arrow_size',
			array(
				'label' => esc_html__( 'Arrow Button Size', 'touch-fashion-slider' ),
				'type' => Controls_Manager::SLIDER,
				'range' => array( 'px' => array( 'min' => 28, 'max' => 100 ) ),
				'selectors' => array(
					'{{WRAPPER}} .tfsel-slider-container .tfsel-nav-button' => 'width: {{SIZE}}px; height: {{SIZE}}px;',
				),
			)
		);

		$this->add_control(
			'nav_dot_color',
			array(
				'label' => esc_html__( 'Dot / Line Color', 'touch-fashion-slider' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tfsel-slider-container .tfsel-pagination .swiper-pagination-bullet' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'nav_dot_active_color',
			array(
				'label' => esc_html__( 'Active Dot / Line Color', 'touch-fashion-slider' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => array(
					'{{WRAPPER}} .tfsel-slider-container .tfsel-pagination .swiper-pagination-bullet-active' => 'background-color: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	protected function tfsel_slider_options( $settings, $template, $effect = 'slide' ) {
		return array(
			'template'       => (int) $template,
			'speed'          => isset( $settings['speed'] ) ? (int) $settings['speed'] : 800,
			'contentSpeed'   => isset( $settings['content_animation_speed'] ) ? (int) $settings['content_animation_speed'] : 900,
			'animation'      => $settings['content_animation'] ?? 'fade-up',
			'effect'         => $effect,
			'autoplay'       => isset( $settings['autoplay'] ) && 'yes' === $settings['autoplay'],
			'autoplayDelay'  => isset( $settings['autoplay_delay'] ) ? (int) $settings['autoplay_delay'] : 5000,
			'pauseOnHover'   => ! isset( $settings['pause_on_hover'] ) || 'yes' === $settings['pause_on_hover'],
			'loop'           => isset( $settings['loop'] ) && 'yes' === $settings['loop'],
			'keyboard'       => ! isset( $settings['keyboard'] ) || 'yes' === $settings['keyboard'],
			'grabCursor'     => true,
			'parallax'       => isset( $settings['parallax_strength']['size'] ) ? (float) $settings['parallax_strength']['size'] / 100 : 0.7,
		);
	}

	protected function tfsel_inline_height( $settings ) {
		$height = $settings['slider_height'] ?? '100vh';
		return in_array( $height, array( '100vh', '75vh', '50vh' ), true ) ? $height : '';
	}

	protected function tfsel_nav_visibility( $settings ) {
		$navigation = $settings['navigation'] ?? 'both';
		return array(
			'arrows' => in_array( $navigation, array( 'arrows', 'both' ), true ),
			'dots'   => in_array( $navigation, array( 'dots', 'both' ), true ),
		);
	}

	protected function tfsel_link_attributes( $link ) {
		$attrs = '';
		$url   = isset( $link['url'] ) ? $link['url'] : '#';
		$attrs .= ' href="' . esc_url( $url ) . '"';
		if ( ! empty( $link['is_external'] ) ) {
			$attrs .= ' target="_blank"';
		}
		$rels = array();
		if ( ! empty( $link['nofollow'] ) ) {
			$rels[] = 'nofollow';
		}
		if ( ! empty( $link['is_external'] ) ) {
			$rels[] = 'noopener';
		}
		if ( $rels ) {
			$attrs .= ' rel="' . esc_attr( implode( ' ', array_unique( $rels ) ) ) . '"';
		}
		return $attrs;
	}
}
