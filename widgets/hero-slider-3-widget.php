<?php

namespace Elementor;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Split editorial slider template.
 */
class Tfsel_Hero_Slider_3 extends Tfsel_Slider_Widget_Base {

	public function get_name() { return 'touch-fashion-slider-hero-slider-3'; }
	public function get_title() { return esc_html__( 'Hero Slider 3 - Split Editorial', 'touch-fashion-slider' ); }
	public function get_icon() { return 'eicon-slider-3d'; }
	public function get_keywords() { return array( 'split', 'editorial', 'fashion', 'hero', 'slider', 'tfsel' ); }
	public function get_categories() { return array( 'touch-fashion-slider' ); }
	public function get_style_depends() { return array( 'tfsel-hero-slider-3' ); }

	protected function register_controls() {
		$this->start_controls_section( 'content_section', array( 'label' => esc_html__( 'Slides', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_CONTENT ) );

		$repeater = new Repeater();
		$repeater->add_control( 'slide_eyebrow', array( 'label' => esc_html__( 'Eyebrow', 'touch-fashion-slider' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'NEW COLLECTION', 'touch-fashion-slider' ) ) );
		$repeater->add_control( 'slide_title', array( 'label' => esc_html__( 'Title', 'touch-fashion-slider' ), 'type' => Controls_Manager::TEXTAREA, 'dynamic' => array( 'active' => true ), 'default' => esc_html__( 'Editorial movement for modern brands.', 'touch-fashion-slider' ) ) );
		$repeater->add_control( 'slide_subtitle', array( 'label' => esc_html__( 'Description', 'touch-fashion-slider' ), 'type' => Controls_Manager::TEXTAREA, 'dynamic' => array( 'active' => true ), 'default' => esc_html__( 'Use a high-impact split layout with precise responsive controls.', 'touch-fashion-slider' ) ) );
		$repeater->add_control( 'slide_image', array( 'label' => esc_html__( 'Image', 'touch-fashion-slider' ), 'type' => Controls_Manager::MEDIA, 'default' => array( 'url' => Utils::get_placeholder_image_src() ) ) );
		$repeater->add_control( 'image_position', array(
			'label' => esc_html__( 'Image Position', 'touch-fashion-slider' ), 'type' => Controls_Manager::SELECT, 'default' => 'center center',
			'options' => array( 'center center' => esc_html__( 'Center', 'touch-fashion-slider' ), 'center top' => esc_html__( 'Top', 'touch-fashion-slider' ), 'center bottom' => esc_html__( 'Bottom', 'touch-fashion-slider' ), 'left center' => esc_html__( 'Left', 'touch-fashion-slider' ), 'right center' => esc_html__( 'Right', 'touch-fashion-slider' ) ),
		) );
		$repeater->add_control( 'accent_color', array( 'label' => esc_html__( 'Accent Color', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'default' => '#ff5c5c' ) );
		$repeater->add_control( 'slide_btn_text', array( 'label' => esc_html__( 'Button Text', 'touch-fashion-slider' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'Explore Collection', 'touch-fashion-slider' ) ) );
		$repeater->add_control( 'slide_url', array( 'label' => esc_html__( 'Button URL', 'touch-fashion-slider' ), 'type' => Controls_Manager::URL, 'show_external' => true, 'default' => array( 'url' => '#', 'is_external' => false, 'nofollow' => false ) ) );

		$this->add_control( 'tfsel_hero_3', array(
			'label' => esc_html__( 'Slides List', 'touch-fashion-slider' ), 'type' => Controls_Manager::REPEATER, 'fields' => $repeater->get_controls(), 'title_field' => '{{{ slide_title }}}',
			'default' => array(
				array( 'slide_eyebrow' => 'DROP 01', 'slide_title' => esc_html__( 'A sharper way to tell the product story.', 'touch-fashion-slider' ), 'slide_subtitle' => esc_html__( 'Balanced image and content proportions with a fashion-editorial feel.', 'touch-fashion-slider' ), 'accent_color' => '#ff5c5c', 'slide_btn_text' => esc_html__( 'View Drop', 'touch-fashion-slider' ) ),
				array( 'slide_eyebrow' => 'DROP 02', 'slide_title' => esc_html__( 'Responsive by design, not as an afterthought.', 'touch-fashion-slider' ), 'slide_subtitle' => esc_html__( 'Control proportions, spacing, typography, colors and motion directly in Elementor.', 'touch-fashion-slider' ), 'accent_color' => '#705cff', 'slide_btn_text' => esc_html__( 'Discover', 'touch-fashion-slider' ) ),
			),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'layout_section', array( 'label' => esc_html__( 'Layout', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_CONTENT ) );
		$this->add_control( 'image_side', array( 'label' => esc_html__( 'Image Side', 'touch-fashion-slider' ), 'type' => Controls_Manager::SELECT, 'default' => 'right', 'options' => array( 'right' => esc_html__( 'Right', 'touch-fashion-slider' ), 'left' => esc_html__( 'Left', 'touch-fashion-slider' ) ) ) );
		$this->add_control( 'show_slide_number', array( 'label' => esc_html__( 'Show Slide Number', 'touch-fashion-slider' ), 'type' => Controls_Manager::SWITCHER, 'return_value' => 'yes', 'default' => 'yes' ) );
		$this->end_controls_section();

		$this->add_tfsel_slider_settings( array( 'navigation' => 'both', 'animation' => 'clip-left', 'speed' => 850, 'autoplay' => 'no', 'loop' => 'yes' ) );
		$this->add_tfsel_container_styles();
		$this->add_tfsel_navigation_styles();

		$this->start_controls_section( 'layout_style', array( 'label' => esc_html__( 'Split Layout', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_control( 'background_color', array( 'label' => esc_html__( 'Background', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'default' => '#f4f1ed', 'selectors' => array( '{{WRAPPER}} .tfsel-hero-3' => 'background-color: {{VALUE}};' ) ) );
		$this->add_control( 'text_color', array( 'label' => esc_html__( 'Text Color', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'default' => '#111111', 'selectors' => array( '{{WRAPPER}} .tfsel-hero-3 .tfsel-hero-3-content' => 'color: {{VALUE}};' ) ) );
		$this->add_responsive_control( 'image_width', array(
			'label' => esc_html__( 'Image Column Width', 'touch-fashion-slider' ), 'type' => Controls_Manager::SLIDER, 'size_units' => array( '%' ),
			'range' => array( '%' => array( 'min' => 35, 'max' => 75 ) ), 'default' => array( 'unit' => '%', 'size' => 56 ),
			'selectors' => array( '{{WRAPPER}} .tfsel-hero-3 .tfsel-hero-3-media' => 'flex-basis: {{SIZE}}%;', '{{WRAPPER}} .tfsel-hero-3 .tfsel-hero-3-content' => 'flex-basis: calc(100% - {{SIZE}}%);' ),
		) );
		$this->add_responsive_control( 'content_padding', array(
			'label' => esc_html__( 'Content Padding', 'touch-fashion-slider' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', '%', 'em' ),
			'default' => array( 'top' => 7, 'right' => 7, 'bottom' => 7, 'left' => 7, 'unit' => '%', 'isLinked' => true ),
			'selectors' => array( '{{WRAPPER}} .tfsel-hero-3 .tfsel-hero-3-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
		) );
		$this->end_controls_section();

		$this->start_controls_section( 'typography_style', array( 'label' => esc_html__( 'Typography & Button', 'touch-fashion-slider' ), 'tab' => Controls_Manager::TAB_STYLE ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'eyebrow_typo', 'label' => esc_html__( 'Eyebrow', 'touch-fashion-slider' ), 'selector' => '{{WRAPPER}} .tfsel-hero-3 .tfsel-eyebrow' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'title_typo', 'label' => esc_html__( 'Title', 'touch-fashion-slider' ), 'selector' => '{{WRAPPER}} .tfsel-hero-3 h2' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'subtitle_typo', 'label' => esc_html__( 'Description', 'touch-fashion-slider' ), 'selector' => '{{WRAPPER}} .tfsel-hero-3 .tfsel-description' ) );
		$this->add_group_control( Group_Control_Typography::get_type(), array( 'name' => 'button_typo', 'label' => esc_html__( 'Button', 'touch-fashion-slider' ), 'selector' => '{{WRAPPER}} .tfsel-hero-3 .tfsel-hero-3-button' ) );
		$this->add_responsive_control( 'button_padding', array( 'label' => esc_html__( 'Button Padding', 'touch-fashion-slider' ), 'type' => Controls_Manager::DIMENSIONS, 'size_units' => array( 'px', 'em' ), 'default' => array( 'top' => 13, 'right' => 22, 'bottom' => 13, 'left' => 22, 'unit' => 'px', 'isLinked' => false ), 'selectors' => array( '{{WRAPPER}} .tfsel-hero-3 .tfsel-hero-3-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ) ) );
		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		include TFS_EL_PLUGIN_PATH . 'include/hero-slider/hero-3.php';
	}
}
