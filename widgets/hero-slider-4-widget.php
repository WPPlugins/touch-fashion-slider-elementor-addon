<?php

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Full-bleed glass overlay slider template.
 */
class Tfsel_Hero_Slider_4 extends Tfsel_Slider_Widget_Base {

	public function get_name() { return 'touch-fashion-slider-hero-slider-4'; }
	public function get_title() { return esc_html__( 'Hero Slider 4 - Glass Cover', 'touch-fashion-slider' ); }
	public function get_icon() { return 'eicon-slides'; }
	public function get_keywords() { return array( 'glass', 'cover', 'fashion', 'hero', 'fade', 'slider', 'tfsel' ); }
	public function get_categories() { return array( 'touch-fashion-slider' ); }
	public function get_style_depends() { return array( 'tfsel-hero-slider-4' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => esc_html__( 'Slides', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_CONTENT ) );
		$repeater = new Repeater();
		$repeater->add_control( 'slide_badge', array( 'label' => esc_html__( 'Badge', 'touch-fashion-slider' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'FEATURED', 'touch-fashion-slider' ) ) );
		$repeater->add_control( 'slide_title', array( 'label' => esc_html__( 'Title', 'touch-fashion-slider' ), 'type' => Controls_Manager::TEXTAREA, 'dynamic' => array( 'active' => true ), 'default' => esc_html__( 'Full-bleed visuals. Glass-layer clarity.', 'touch-fashion-slider' ) ) );
		$repeater->add_control( 'slide_subtitle', array( 'label' => esc_html__( 'Description', 'touch-fashion-slider' ), 'type' => Controls_Manager::TEXTAREA, 'dynamic' => array( 'active' => true ), 'default' => esc_html__( 'A premium cover layout for campaigns, products and editorial launches.', 'touch-fashion-slider' ) ) );
		$repeater->add_control( 'slide_image', array( 'label' => esc_html__( 'Background Image', 'touch-fashion-slider' ), 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => Utils::get_placeholder_image_src() ) ) );
		$repeater->add_control( 'image_position', array( 'label' => esc_html__( 'Image Position', 'touch-fashion-slider' ), 'type' => Controls_Manager::SELECT, 'default' => 'center center', 'options' => array( 'center center' => esc_html__( 'Center', 'touch-fashion-slider' ), 'center top' => esc_html__( 'Top', 'touch-fashion-slider' ), 'center bottom' => esc_html__( 'Bottom', 'touch-fashion-slider' ), 'left center' => esc_html__( 'Left', 'touch-fashion-slider' ), 'right center' => esc_html__( 'Right', 'touch-fashion-slider' ) ) ) );
		$repeater->add_control( 'accent_color', array( 'label' => esc_html__( 'Accent Color', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'default' => '#ffffff' ) );
		$repeater->add_control( 'slide_btn_text', array( 'label' => esc_html__( 'Button Text', 'touch-fashion-slider' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'View Story', 'touch-fashion-slider' ) ) );
		$repeater->add_control( 'slide_url', array( 'label' => esc_html__( 'Button URL', 'touch-fashion-slider' ), 'type' => Controls_Manager::URL, 'show_external' => true, 'default' => array( 'url' => '#', 'is_external' => false, 'nofollow' => false ) ) );

		$this->add_control( 'tfsel_hero_4', array(
			'label' => esc_html__( 'Slides List', 'touch-fashion-slider' ), 'type' => Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'title_field' => '{{{ slide_title }}}',
			'default' => array(
				array( 'slide_badge' => 'LOOK 01', 'slide_title' => esc_html__( 'Campaign-ready motion with a premium glass layer.', 'touch-fashion-slider' ), 'slide_subtitle' => esc_html__( 'Use the fade transition for a calmer, cinematic presentation.', 'touch-fashion-slider' ), 'accent_color' => '#ffffff', 'slide_btn_text' => esc_html__( 'Explore Story', 'touch-fashion-slider' ) ),
				array( 'slide_badge' => 'LOOK 02', 'slide_title' => esc_html__( 'Make the content readable without hiding the image.', 'touch-fashion-slider' ), 'slide_subtitle' => esc_html__( 'Adjust blur, transparency, width, position, typography and navigation from Elementor.', 'touch-fashion-slider' ), 'accent_color' => '#d7ff70', 'slide_btn_text' => esc_html__( 'See Details', 'touch-fashion-slider' ) ),
			),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'layout_section', array( 'label' => esc_html__( 'Content Position', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_CONTENT ) );
		$this->add_control( 'card_position', array( 'label' => esc_html__( 'Card Position', 'touch-fashion-slider' ), 'type' => Controls_Manager::CHOOSE, 'default' => 'left', 'options' => array( 'left' => array( 'title' => esc_html__( 'Left', 'touch-fashion-slider' ), 'icon' => 'eicon-text-align-left' ), 'center' => array( 'title' => esc_html__( 'Center', 'touch-fashion-slider' ), 'icon' => 'eicon-text-align-center' ), 'right' => array( 'title' => esc_html__( 'Right', 'touch-fashion-slider' ), 'icon' => 'eicon-text-align-right' ) ) ) );
		$this->end_controls_section();

		$this->add_tfsel_slider_settings( array( 'navigation' => 'both', 'animation' => 'zoom', 'speed' => 1000, 'loop' => 'yes', 'autoplay' => 'yes', 'autoplay_delay' => 5500 ) );
		$this->add_tfsel_container_styles();
		$this->add_tfsel_navigation_styles();

		$this->start_controls_section( 'overlay_style', array( 'label' => esc_html__( 'Image & Overlay', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'overlay_color', array( 'label' => esc_html__( 'Overlay', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'default' => 'rgba(0,0,0,.34)', 'global' => array( 'active' => false ), 'selectors' => array( '{{WRAPPER}} .tfsel-hero-4 .tfsel-overlay' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'image_scale', array( 'label' => esc_html__( 'Base Image Scale', 'touch-fashion-slider' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 1.2, 'step' => 0.01, 'default' => 1.04, 'selectors' => array( '{{WRAPPER}} .tfsel-hero-4 .tfsel-hero-4-media' => 'transform: scale({{VALUE}});' ) ) );
		$this->end_controls_section();

		$this->start_controls_section( 'glass_style', array( 'label' => esc_html__( 'Glass Card', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'glass_background', array( 'label' => esc_html__( 'Glass Background', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'default' => 'rgba(20,20,20,.32)', 'global' => array( 'active' => false ), 'selectors' => array( '{{WRAPPER}} .tfsel-hero-4-card' => 'background: {{VALUE}};' ) ) );
		$this->add_control( 'glass_blur', array( 'label' => esc_html__( 'Backdrop Blur', 'touch-fashion-slider' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 50 ) ), 'default' => array( 'unit' => 'px', 'size' => 18 ), 'selectors' => array( '{{WRAPPER}} .tfsel-hero-4-card' => 'backdrop-filter: blur({{SIZE}}px); -webkit-backdrop-filter: blur({{SIZE}}px);' ) ) );
		$this->add_responsive_control( 'card_width', array( 'label' => esc_html__( 'Card Width', 'touch-fashion-slider' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( 'px', '%' ), 'range' => array( 'px' => array( 'min' => 280, 'max' => 900 ), '%' => array( 'min' => 30, 'max' => 92 ) ), 'default' => array( 'unit' => 'px', 'size' => 560 ), 'selectors' => array( '{{WRAPPER}} .tfsel-hero-4-card' => 'width: {{SIZE}}{{UNIT}};' ) ) );
		$this->add_responsive_control( 'card_padding', array( 'label' => esc_html__( 'Card Padding', 'touch-fashion-slider' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', 'em' ), 'default' => array( 'top' => 42, 'right' => 42, 'bottom' => 42, 'left' => 42, 'unit' => 'px', 'isLinked' => true ), 'selectors' => array( '{{WRAPPER}} .tfsel-hero-4-card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->add_control( 'card_radius', array( 'label' => esc_html__( 'Card Radius', 'touch-fashion-slider' ), 'type' => Controls_Manager::SLIDER, 'range' => array( 'px' => array( 'min' => 0, 'max' => 80 ) ), 'default' => array( 'unit' => 'px', 'size' => 24 ), 'selectors' => array( '{{WRAPPER}} .tfsel-hero-4-card' => 'border-radius: {{SIZE}}px;' ) ) );
		$this->add_group_control( Group_Control_Border::get_type(), array( 'name' => 'card_border', 'selector' => '{{WRAPPER}} .tfsel-hero-4-card' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'typography_style', array( 'label' => esc_html__( 'Typography', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'text_color', array( 'label' => esc_html__( 'Text Color', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'default' => '#ffffff', 'selectors' => array( '{{WRAPPER}} .tfsel-hero-4-card' => 'color: {{VALUE}};' ) ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'badge_typo', 'label' => esc_html__( 'Badge', 'touch-fashion-slider' ), 'selector' => '{{WRAPPER}} .tfsel-hero-4-badge' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'title_typo', 'label' => esc_html__( 'Title', 'touch-fashion-slider' ), 'selector' => '{{WRAPPER}} .tfsel-hero-4 h2' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'subtitle_typo', 'label' => esc_html__( 'Description', 'touch-fashion-slider' ), 'selector' => '{{WRAPPER}} .tfsel-hero-4-description' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'button_typo', 'label' => esc_html__( 'Button', 'touch-fashion-slider' ), 'selector' => '{{WRAPPER}} .tfsel-hero-4-button' ) );
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		include TFS_EL_PLUGIN_PATH . 'include/hero-slider/hero-4.php';
	}
}
