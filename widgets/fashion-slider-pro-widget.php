<?php
/**
 * Premium fashion slider widget.
 *
 * @package TouchFashionSlider
 */

namespace TFS_Elementor;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Background;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Css_Filter;
use Elementor\Group_Control_Text_Shadow;
use Elementor\Group_Control_Typography;
use Elementor\Icons_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Touch Fashion Slider Pro widget.
 */
class Fashion_Slider_Pro_Widget extends Widget_Base {

	/** Get widget name. */
	public function get_name() {
		return 'touch-fashion-slider-pro';
	}

	/** Get widget title. */
	public function get_title() {
		return esc_html__( 'Fashion Slider Pro', 'touch-fashion-slider' );
	}

	/** Get widget icon. */
	public function get_icon() {
		return 'eicon-slider-push';
	}

	/** Get widget categories. */
	public function get_categories() {
		return array( 'touch-fashion-slider' );
	}

	/** Get widget keywords. */
	public function get_keywords() {
		return array( 'fashion', 'hero', 'slider', 'carousel', 'product', 'editorial', 'showcase', 'swiper' );
	}

	/** Get custom help URL. */
	public function get_custom_help_url() {
		return 'https://wordpress.org/plugins/touch-fashion-slider-elementor-addon/';
	}

	/** Widget script dependencies. */
	public function get_script_depends() {
		return array( 'swiper', 'tfsel-slider' );
	}

	/** Widget style dependencies. */
	public function get_style_depends() {
		return array( 'swiper', 'tfsel-slider', 'tfsel-legacy-slider-1', 'tfsel-legacy-slider-2' );
	}

	/** Register widget controls. */
	protected function register_controls() {
		$this->register_template_controls();
		$this->register_slide_controls();
		$this->register_behavior_controls();
		$this->register_layout_controls();
		$this->register_animation_controls();
		$this->register_container_style_controls();
		$this->register_content_style_controls();
		$this->register_typography_style_controls();
		$this->register_button_style_controls();
		$this->register_navigation_style_controls();
		$this->register_image_style_controls();
	}

	/** Register template controls. */
	private function register_template_controls() {
		$this->start_controls_section(
			'tfsel_template_section',
			array(
				'label' => esc_html__( 'Template', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'template_skin',
			array(
				'label'       => esc_html__( 'Design Template', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::SELECT,
				'default'     => 'editorial-split',
				'options'     => array(
					'editorial-split'   => esc_html__( 'Editorial Split', 'touch-fashion-slider' ),
					'cinematic'        => esc_html__( 'Cinematic Fullscreen', 'touch-fashion-slider' ),
					'product-spotlight' => esc_html__( 'Product Spotlight', 'touch-fashion-slider' ),
					'lookbook-cards'    => esc_html__( 'Lookbook Cards', 'touch-fashion-slider' ),
					'glass-luxury'      => esc_html__( 'Glass Luxury', 'touch-fashion-slider' ),
					'vertical-reveal'   => esc_html__( 'Vertical Reveal', 'touch-fashion-slider' ),
					'legacy-hero-1'     => esc_html__( 'Legacy Hero 1 — Color Panel', 'touch-fashion-slider' ),
					'legacy-hero-2'     => esc_html__( 'Legacy Hero 2 — Parallax Cover', 'touch-fashion-slider' ),
				),
				'description' => esc_html__( 'Switch templates without rebuilding your slide content.', 'touch-fashion-slider' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'slider_label',
			array(
				'label'       => esc_html__( 'Accessibility Label', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Featured collection', 'touch-fashion-slider' ),
				'placeholder' => esc_html__( 'Featured products', 'touch-fashion-slider' ),
			)
		);

		$this->add_control(
			'show_slide_counter',
			array(
				'label'        => esc_html__( 'Slide Counter', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'label_on'     => esc_html__( 'Show', 'touch-fashion-slider' ),
				'label_off'    => esc_html__( 'Hide', 'touch-fashion-slider' ),
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->end_controls_section();
	}

	/** Register slide repeater controls. */
	private function register_slide_controls() {
		$this->start_controls_section(
			'tfsel_slides_section',
			array(
				'label' => esc_html__( 'Slides', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'slide_kicker',
			array(
				'label'       => esc_html__( 'Kicker', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'New Collection', 'touch-fashion-slider' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'slide_title',
			array(
				'label'       => esc_html__( 'Title', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Modern essentials, designed to move.', 'touch-fashion-slider' ),
				'rows'        => 3,
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'slide_description',
			array(
				'label'       => esc_html__( 'Description', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::WYSIWYG,
				'default'     => esc_html__( 'Build a premium campaign hero with polished motion, responsive layouts, and conversion-focused calls to action.', 'touch-fashion-slider' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'slide_image',
			array(
				'label'   => esc_html__( 'Desktop Image', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => array( 'url' => Utils::get_placeholder_image_src() ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'slide_mobile_image',
			array(
				'label'       => esc_html__( 'Mobile Image', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::MEDIA,
				'description' => esc_html__( 'Optional portrait crop for phones.', 'touch-fashion-slider' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'image_position',
			array(
				'label'   => esc_html__( 'Image Focal Point', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'left top'      => esc_html__( 'Top Left', 'touch-fashion-slider' ),
					'center top'    => esc_html__( 'Top Center', 'touch-fashion-slider' ),
					'right top'     => esc_html__( 'Top Right', 'touch-fashion-slider' ),
					'left center'   => esc_html__( 'Center Left', 'touch-fashion-slider' ),
					'center center' => esc_html__( 'Center', 'touch-fashion-slider' ),
					'right center'  => esc_html__( 'Center Right', 'touch-fashion-slider' ),
					'left bottom'   => esc_html__( 'Bottom Left', 'touch-fashion-slider' ),
					'center bottom' => esc_html__( 'Bottom Center', 'touch-fashion-slider' ),
					'right bottom'  => esc_html__( 'Bottom Right', 'touch-fashion-slider' ),
				),
			)
		);

		$repeater->add_control(
			'slide_badge',
			array(
				'label'       => esc_html__( 'Badge', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'Limited', 'touch-fashion-slider' ),
				'placeholder' => esc_html__( 'New / Sale / Limited', 'touch-fashion-slider' ),
			)
		);

		$repeater->add_control(
			'slide_price',
			array(
				'label'       => esc_html__( 'Price / Meta', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => esc_html__( 'From $129', 'touch-fashion-slider' ),
				'placeholder' => esc_html__( 'From $129', 'touch-fashion-slider' ),
			)
		);

		$repeater->add_control(
			'primary_button_text',
			array(
				'label'   => esc_html__( 'Primary Button', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'Shop Collection', 'touch-fashion-slider' ),
			)
		);

		$repeater->add_control(
			'primary_button_url',
			array(
				'label'       => esc_html__( 'Primary Link', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://example.com',
				'default'     => array( 'url' => '#' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'primary_button_icon',
			array(
				'label' => esc_html__( 'Primary Icon', 'touch-fashion-slider' ),
				'type'  => Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-arrow-right',
					'library' => 'fa-solid',
				),
			)
		);

		$repeater->add_control(
			'secondary_button_text',
			array(
				'label'   => esc_html__( 'Secondary Button', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::TEXT,
				'default' => esc_html__( 'View Lookbook', 'touch-fashion-slider' ),
			)
		);

		$repeater->add_control(
			'secondary_button_url',
			array(
				'label'       => esc_html__( 'Secondary Link', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::URL,
				'placeholder' => 'https://example.com',
				'default'     => array( 'url' => '#' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'background_color',
			array(
				'label'   => esc_html__( 'Background Color', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#111111',
			)
		);

		$repeater->add_control(
			'text_color',
			array(
				'label'   => esc_html__( 'Text Color', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#ffffff',
			)
		);

		$repeater->add_control(
			'accent_color',
			array(
				'label'   => esc_html__( 'Accent Color', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#d8ff3e',
			)
		);

		$repeater->add_control(
			'overlay_color',
			array(
				'label'   => esc_html__( 'Overlay Color', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#000000',
			)
		);

		$repeater->add_control(
			'overlay_opacity',
			array(
				'label'   => esc_html__( 'Overlay Opacity', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ) ),
				'default' => array( 'size' => 0.38 ),
			)
		);

		$this->add_control(
			'slides',
			array(
				'label'       => esc_html__( 'Slides', 'touch-fashion-slider' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ slide_title }}}',
				'default'     => array(
					array(
						'slide_kicker'      => esc_html__( 'Spring / Summer 2026', 'touch-fashion-slider' ),
						'slide_title'       => esc_html__( 'Modern essentials, designed to move.', 'touch-fashion-slider' ),
						'slide_description' => esc_html__( 'Clean silhouettes, tactile fabrics, and confident color for everyday expression.', 'touch-fashion-slider' ),
						'slide_badge'       => esc_html__( 'New Drop', 'touch-fashion-slider' ),
						'slide_price'       => esc_html__( 'From $129', 'touch-fashion-slider' ),
						'background_color'  => '#171717',
						'text_color'        => '#ffffff',
						'accent_color'      => '#d8ff3e',
					),
					array(
						'slide_kicker'      => esc_html__( 'Tailored Movement', 'touch-fashion-slider' ),
						'slide_title'       => esc_html__( 'Structure without restriction.', 'touch-fashion-slider' ),
						'slide_description' => esc_html__( 'Premium wardrobe pieces balancing precision, comfort, and modern utility.', 'touch-fashion-slider' ),
						'slide_badge'       => esc_html__( 'Editor’s Pick', 'touch-fashion-slider' ),
						'slide_price'       => esc_html__( 'Explore the edit', 'touch-fashion-slider' ),
						'background_color'  => '#4b2424',
						'text_color'        => '#ffffff',
						'accent_color'      => '#ffc4a8',
					),
					array(
						'slide_kicker'      => esc_html__( 'After Dark', 'touch-fashion-slider' ),
						'slide_title'       => esc_html__( 'A sharper take on evening style.', 'touch-fashion-slider' ),
						'slide_description' => esc_html__( 'Statement layers and elevated essentials made for nights that keep moving.', 'touch-fashion-slider' ),
						'slide_badge'       => esc_html__( 'Exclusive', 'touch-fashion-slider' ),
						'slide_price'       => esc_html__( 'Limited release', 'touch-fashion-slider' ),
						'background_color'  => '#121a2f',
						'text_color'        => '#ffffff',
						'accent_color'      => '#9ec5ff',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	/** Register slider behavior controls. */
	private function register_behavior_controls() {
		$this->start_controls_section(
			'tfsel_behavior_section',
			array(
				'label' => esc_html__( 'Slider Behavior', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'effect',
			array(
				'label'   => esc_html__( 'Transition Effect', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'slide',
				'options' => array(
					'slide' => esc_html__( 'Slide', 'touch-fashion-slider' ),
					'fade'  => esc_html__( 'Fade', 'touch-fashion-slider' ),
				),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'   => esc_html__( 'Direction', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'horizontal',
				'options' => array(
					'horizontal' => esc_html__( 'Horizontal', 'touch-fashion-slider' ),
					'vertical'   => esc_html__( 'Vertical', 'touch-fashion-slider' ),
				),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'transition_speed',
			array(
				'label'   => esc_html__( 'Transition Speed (ms)', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::NUMBER,
				'min'     => 100,
				'max'     => 5000,
				'step'    => 50,
				'default' => 850,
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'        => esc_html__( 'Infinite Loop', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'        => esc_html__( 'Autoplay', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'autoplay_delay',
			array(
				'label'     => esc_html__( 'Autoplay Delay (ms)', 'touch-fashion-slider' ),
				'type'      => Controls_Manager::NUMBER,
				'min'       => 1000,
				'max'       => 20000,
				'step'      => 250,
				'default'   => 5000,
				'condition' => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'        => esc_html__( 'Pause on Hover', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'disable_on_interaction',
			array(
				'label'        => esc_html__( 'Stop After Interaction', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'condition'    => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'navigation',
			array(
				'label'   => esc_html__( 'Navigation', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'both',
				'options' => array(
					'both'       => esc_html__( 'Arrows + Pagination', 'touch-fashion-slider' ),
					'arrows'     => esc_html__( 'Arrows', 'touch-fashion-slider' ),
					'pagination' => esc_html__( 'Pagination', 'touch-fashion-slider' ),
					'none'       => esc_html__( 'None', 'touch-fashion-slider' ),
				),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'pagination_type',
			array(
				'label'   => esc_html__( 'Pagination Type', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bullets',
				'options' => array(
					'bullets'     => esc_html__( 'Bullets', 'touch-fashion-slider' ),
					'fraction'    => esc_html__( 'Fraction', 'touch-fashion-slider' ),
					'progressbar' => esc_html__( 'Progress Bar', 'touch-fashion-slider' ),
				),
				'condition' => array( 'navigation' => array( 'both', 'pagination' ) ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'keyboard',
			array(
				'label'        => esc_html__( 'Keyboard Navigation', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'mousewheel',
			array(
				'label'        => esc_html__( 'Mousewheel Navigation', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'touch_swipe',
			array(
				'label'        => esc_html__( 'Touch Swipe', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'grab_cursor',
			array(
				'label'        => esc_html__( 'Grab Cursor', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'frontend_available' => true,
			)
		);

		$this->end_controls_section();
	}

	/** Register layout controls. */
	private function register_layout_controls() {
		$this->start_controls_section(
			'tfsel_layout_section',
			array(
				'label' => esc_html__( 'Responsive Layout', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_responsive_control(
			'slider_height',
			array(
				'label'      => esc_html__( 'Slider Height', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh', 'rem' ),
				'range'      => array(
					'px'  => array( 'min' => 320, 'max' => 1200 ),
					'vh'  => array( 'min' => 35, 'max' => 100 ),
					'rem' => array( 'min' => 20, 'max' => 75 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 720 ),
				'tablet_default' => array( 'unit' => 'px', 'size' => 620 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 580 ),
				'selectors'  => array(
					'{{WRAPPER}} .tfsel-slider--pro' => '--tfsel-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_width',
			array(
				'label'      => esc_html__( 'Content Width', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%', 'rem' ),
				'range'      => array(
					'px'  => array( 'min' => 260, 'max' => 1000 ),
					'%'   => array( 'min' => 25, 'max' => 100 ),
					'rem' => array( 'min' => 16, 'max' => 60 ),
				),
				'default' => array( 'unit' => 'px', 'size' => 650 ),
				'selectors' => array(
					'{{WRAPPER}} .tfsel-content-panel' => 'max-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_alignment',
			array(
				'label'   => esc_html__( 'Text Alignment', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array( 'title' => esc_html__( 'Left', 'touch-fashion-slider' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Center', 'touch-fashion-slider' ), 'icon' => 'eicon-text-align-center' ),
					'right' => array( 'title' => esc_html__( 'Right', 'touch-fashion-slider' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default' => 'left',
				'toggle'  => false,
				'selectors' => array(
					'{{WRAPPER}} .tfsel-content-panel' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_items_alignment',
			array(
				'label'   => esc_html__( 'Content Items Alignment', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'flex-start' => array( 'title' => esc_html__( 'Start', 'touch-fashion-slider' ), 'icon' => 'eicon-h-align-left' ),
					'center'     => array( 'title' => esc_html__( 'Center', 'touch-fashion-slider' ), 'icon' => 'eicon-h-align-center' ),
					'flex-end'   => array( 'title' => esc_html__( 'End', 'touch-fashion-slider' ), 'icon' => 'eicon-h-align-right' ),
				),
				'default' => 'flex-start',
				'toggle'  => false,
				'selectors' => array(
					'{{WRAPPER}} .tfsel-content-panel' => 'align-items: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'button_alignment',
			array(
				'label'   => esc_html__( 'Button Alignment', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::CHOOSE,
				'options' => array(
					'flex-start' => array( 'title' => esc_html__( 'Start', 'touch-fashion-slider' ), 'icon' => 'eicon-h-align-left' ),
					'center'     => array( 'title' => esc_html__( 'Center', 'touch-fashion-slider' ), 'icon' => 'eicon-h-align-center' ),
					'flex-end'   => array( 'title' => esc_html__( 'End', 'touch-fashion-slider' ), 'icon' => 'eicon-h-align-right' ),
				),
				'default' => 'flex-start',
				'toggle'  => false,
				'selectors' => array(
					'{{WRAPPER}} .tfsel-buttons' => 'justify-content: {{VALUE}};',
				),
			)
		);

		$this->add_control(
			'content_position',
			array(
				'label'   => esc_html__( 'Content Position', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'start',
				'options' => array(
					'start'  => esc_html__( 'Start', 'touch-fashion-slider' ),
					'center' => esc_html__( 'Center', 'touch-fashion-slider' ),
					'end'    => esc_html__( 'End', 'touch-fashion-slider' ),
				),
			)
		);

		$this->add_control(
			'image_fit',
			array(
				'label'   => esc_html__( 'Image Fit', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'cover',
				'options' => array(
					'cover'   => esc_html__( 'Cover', 'touch-fashion-slider' ),
					'contain' => esc_html__( 'Contain', 'touch-fashion-slider' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .tfsel-slide-media img' => 'object-fit: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'cards_per_view',
			array(
				'label'   => esc_html__( 'Cards Per View', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '2.35',
				'tablet_default' => '1.55',
				'mobile_default' => '1.08',
				'options' => array(
					'1'    => '1',
					'1.08' => '1.08',
					'1.25' => '1.25',
					'1.55' => '1.55',
					'2'    => '2',
					'2.35' => '2.35',
					'3'    => '3',
				),
				'condition' => array( 'template_skin' => 'lookbook-cards' ),
				'frontend_available' => true,
			)
		);

		$this->add_responsive_control(
			'space_between',
			array(
				'label'   => esc_html__( 'Slide Gap', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default' => array( 'size' => 24 ),
				'tablet_default' => array( 'size' => 18 ),
				'mobile_default' => array( 'size' => 12 ),
				'condition' => array( 'template_skin' => 'lookbook-cards' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'centered_slides',
			array(
				'label'        => esc_html__( 'Centered Cards', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'template_skin' => 'lookbook-cards' ),
				'frontend_available' => true,
			)
		);

		$this->end_controls_section();
	}

	/** Register animation controls. */
	private function register_animation_controls() {
		$this->start_controls_section(
			'tfsel_animation_section',
			array(
				'label' => esc_html__( 'Motion Effects', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'text_animation',
			array(
				'label'   => esc_html__( 'Content Animation', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'fade-up',
				'options' => array(
					'none'      => esc_html__( 'None', 'touch-fashion-slider' ),
					'fade-up'   => esc_html__( 'Fade Up', 'touch-fashion-slider' ),
					'fade-left' => esc_html__( 'Fade Left', 'touch-fashion-slider' ),
					'reveal'    => esc_html__( 'Editorial Reveal', 'touch-fashion-slider' ),
					'zoom'      => esc_html__( 'Soft Zoom', 'touch-fashion-slider' ),
				),
			)
		);

		$this->add_control(
			'ken_burns',
			array(
				'label'        => esc_html__( 'Ken Burns Image Motion', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
			)
		);

		$this->add_control(
			'hover_lift',
			array(
				'label'        => esc_html__( 'Card Hover Lift', 'touch-fashion-slider' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => 'yes',
				'condition'    => array( 'template_skin' => 'lookbook-cards' ),
			)
		);

		$this->end_controls_section();
	}

	/** Container style controls. */
	private function register_container_style_controls() {
		$this->start_controls_section(
			'tfsel_container_style',
			array(
				'label' => esc_html__( 'Slider Frame', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'slider_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .tfsel-slider--pro',
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'slider_border',
				'selector' => '{{WRAPPER}} .tfsel-slider--pro',
			)
		);

		$this->add_responsive_control(
			'slider_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .tfsel-slider--pro' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'slider_shadow',
				'selector' => '{{WRAPPER}} .tfsel-slider--pro',
			)
		);

		$this->add_control(
			'overflow',
			array(
				'label'   => esc_html__( 'Overflow', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'hidden',
				'options' => array(
					'hidden'  => esc_html__( 'Hidden', 'touch-fashion-slider' ),
					'visible' => esc_html__( 'Visible', 'touch-fashion-slider' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .tfsel-slider--pro' => 'overflow: {{VALUE}};',
				),
			)
		);

		$this->end_controls_section();
	}

	/** Content panel style controls. */
	private function register_content_style_controls() {
		$this->start_controls_section(
			'tfsel_content_style',
			array(
				'label' => esc_html__( 'Content Panel', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Background::get_type(),
			array(
				'name'     => 'content_background',
				'types'    => array( 'classic', 'gradient' ),
				'selector' => '{{WRAPPER}} .tfsel-content-panel',
			)
		);

		$this->add_responsive_control(
			'content_padding',
			array(
				'label'      => esc_html__( 'Padding', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'rem' ),
				'default'    => array( 'top' => 48, 'right' => 48, 'bottom' => 48, 'left' => 48, 'unit' => 'px', 'isLinked' => true ),
				'mobile_default' => array( 'top' => 28, 'right' => 24, 'bottom' => 28, 'left' => 24, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array(
					'{{WRAPPER}} .tfsel-content-panel' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .tfsel-content-panel' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			Group_Control_Border::get_type(),
			array(
				'name'     => 'content_border',
				'selector' => '{{WRAPPER}} .tfsel-content-panel',
			)
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'content_shadow',
				'selector' => '{{WRAPPER}} .tfsel-content-panel',
			)
		);

		$this->add_control(
			'content_blur',
			array(
				'label'   => esc_html__( 'Backdrop Blur', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 40 ) ),
				'default' => array( 'size' => 14 ),
				'selectors' => array(
					'{{WRAPPER}} .tfsel-content-panel' => '-webkit-backdrop-filter: blur({{SIZE}}px); backdrop-filter: blur({{SIZE}}px);',
				),
			)
		);

		$this->end_controls_section();
	}

	/** Typography style controls. */
	private function register_typography_style_controls() {
		$this->start_controls_section(
			'tfsel_typography_style',
			array(
				'label' => esc_html__( 'Typography & Meta', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'kicker_color',
			array(
				'label'     => esc_html__( 'Kicker Color', 'touch-fashion-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .tfsel-kicker' => 'color: {{VALUE}};' ),
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array( 'name' => 'kicker_typography', 'selector' => '{{WRAPPER}} .tfsel-kicker' )
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'touch-fashion-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .tfsel-title' => 'color: {{VALUE}};' ),
				'separator' => 'before',
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array( 'name' => 'title_typography', 'selector' => '{{WRAPPER}} .tfsel-title' )
		);
		$this->add_group_control(
			Group_Control_Text_Shadow::get_type(),
			array( 'name' => 'title_shadow', 'selector' => '{{WRAPPER}} .tfsel-title' )
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Description Color', 'touch-fashion-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .tfsel-description' => 'color: {{VALUE}};' ),
				'separator' => 'before',
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array( 'name' => 'description_typography', 'selector' => '{{WRAPPER}} .tfsel-description' )
		);

		$this->add_control(
			'meta_color',
			array(
				'label'     => esc_html__( 'Price / Meta Color', 'touch-fashion-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .tfsel-price' => 'color: {{VALUE}};' ),
				'separator' => 'before',
			)
		);
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array( 'name' => 'meta_typography', 'selector' => '{{WRAPPER}} .tfsel-price' )
		);

		$this->add_control(
			'badge_text_color',
			array(
				'label'     => esc_html__( 'Badge Text', 'touch-fashion-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .tfsel-badge' => 'color: {{VALUE}};' ),
				'separator' => 'before',
			)
		);
		$this->add_control(
			'badge_background',
			array(
				'label'     => esc_html__( 'Badge Background', 'touch-fashion-slider' ),
				'type'      => Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .tfsel-badge' => 'background-color: {{VALUE}};' ),
			)
		);
		$this->add_responsive_control(
			'element_spacing',
			array(
				'label'   => esc_html__( 'Content Spacing', 'touch-fashion-slider' ),
				'type'    => Controls_Manager::SLIDER,
				'range'   => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default' => array( 'size' => 18 ),
				'selectors' => array( '{{WRAPPER}} .tfsel-content-panel' => '--tfsel-content-gap: {{SIZE}}px;' ),
			)
		);

		$this->end_controls_section();
	}

	/** Button style controls. */
	private function register_button_style_controls() {
		$this->start_controls_section(
			'tfsel_button_style',
			array(
				'label' => esc_html__( 'Buttons', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			array( 'name' => 'button_typography', 'selector' => '{{WRAPPER}} .tfsel-button' )
		);

		$this->add_responsive_control(
			'button_padding',
			array(
				'label'      => esc_html__( 'Padding', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'default'    => array( 'top' => 14, 'right' => 22, 'bottom' => 14, 'left' => 22, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array( '{{WRAPPER}} .tfsel-button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'button_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'touch-fashion-slider' ),
				'type'       => Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'rem' ),
				'selectors'  => array( '{{WRAPPER}} .tfsel-button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->start_controls_tabs( 'button_style_tabs' );
		$this->start_controls_tab( 'button_normal_tab', array( 'label' => esc_html__( 'Normal', 'touch-fashion-slider' ) ) );
		$this->add_control(
			'primary_text_color',
			array( 'label' => esc_html__( 'Primary Text', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-button--primary' => 'color: {{VALUE}};' ) )
		);
		$this->add_control(
			'primary_background',
			array( 'label' => esc_html__( 'Primary Background', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-button--primary' => 'background-color: {{VALUE}};' ) )
		);
		$this->add_control(
			'secondary_text_color',
			array( 'label' => esc_html__( 'Secondary Text', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-button--secondary' => 'color: {{VALUE}};' ) )
		);
		$this->add_control(
			'secondary_border_color',
			array( 'label' => esc_html__( 'Secondary Border', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-button--secondary' => 'border-color: {{VALUE}};' ) )
		);
		$this->end_controls_tab();

		$this->start_controls_tab( 'button_hover_tab', array( 'label' => esc_html__( 'Hover', 'touch-fashion-slider' ) ) );
		$this->add_control(
			'primary_hover_text_color',
			array( 'label' => esc_html__( 'Primary Text', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-button--primary:hover, {{WRAPPER}} .tfsel-button--primary:focus-visible' => 'color: {{VALUE}};' ) )
		);
		$this->add_control(
			'primary_hover_background',
			array( 'label' => esc_html__( 'Primary Background', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-button--primary:hover, {{WRAPPER}} .tfsel-button--primary:focus-visible' => 'background-color: {{VALUE}};' ) )
		);
		$this->add_control(
			'secondary_hover_text_color',
			array( 'label' => esc_html__( 'Secondary Text', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-button--secondary:hover, {{WRAPPER}} .tfsel-button--secondary:focus-visible' => 'color: {{VALUE}};' ) )
		);
		$this->add_control(
			'secondary_hover_background',
			array( 'label' => esc_html__( 'Secondary Background', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-button--secondary:hover, {{WRAPPER}} .tfsel-button--secondary:focus-visible' => 'background-color: {{VALUE}};' ) )
		);
		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			array( 'name' => 'button_shadow', 'selector' => '{{WRAPPER}} .tfsel-button', 'separator' => 'before' )
		);

		$this->end_controls_section();
	}

	/** Navigation style controls. */
	private function register_navigation_style_controls() {
		$this->start_controls_section(
			'tfsel_navigation_style',
			array(
				'label' => esc_html__( 'Navigation', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'arrow_color',
			array( 'label' => esc_html__( 'Arrow Color', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-nav-button' => 'color: {{VALUE}};' ) )
		);
		$this->add_control(
			'arrow_background',
			array( 'label' => esc_html__( 'Arrow Background', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-nav-button' => 'background-color: {{VALUE}};' ) )
		);
		$this->add_control(
			'arrow_hover_color',
			array( 'label' => esc_html__( 'Arrow Hover Color', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-nav-button:hover, {{WRAPPER}} .tfsel-nav-button:focus-visible' => 'color: {{VALUE}};' ) )
		);
		$this->add_control(
			'arrow_hover_background',
			array( 'label' => esc_html__( 'Arrow Hover Background', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-nav-button:hover, {{WRAPPER}} .tfsel-nav-button:focus-visible' => 'background-color: {{VALUE}};' ) )
		);
		$this->add_responsive_control(
			'arrow_size',
			array(
				'label' => esc_html__( 'Arrow Button Size', 'touch-fashion-slider' ),
				'type'  => Controls_Manager::SLIDER,
				'range' => array( 'px' => array( 'min' => 32, 'max' => 100 ) ),
				'default' => array( 'size' => 56 ),
				'mobile_default' => array( 'size' => 44 ),
				'selectors' => array( '{{WRAPPER}} .tfsel-nav-button' => 'width: {{SIZE}}px; height: {{SIZE}}px;' ),
			)
		);
		$this->add_responsive_control(
			'arrow_icon_size',
			array(
				'label' => esc_html__( 'Arrow Icon Size', 'touch-fashion-slider' ),
				'type'  => Controls_Manager::SLIDER,
				'range' => array( 'px' => array( 'min' => 10, 'max' => 42 ) ),
				'default' => array( 'size' => 18 ),
				'selectors' => array( '{{WRAPPER}} .tfsel-nav-button svg' => 'width: {{SIZE}}px; height: {{SIZE}}px;' ),
			)
		);

		$this->add_control(
			'pagination_color',
			array( 'label' => esc_html__( 'Pagination Color', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-pagination' => '--tfsel-pagination-color: {{VALUE}};' ), 'separator' => 'before' )
		);
		$this->add_control(
			'pagination_active_color',
			array( 'label' => esc_html__( 'Active Pagination Color', 'touch-fashion-slider' ), 'type' => Controls_Manager::COLOR, 'selectors' => array( '{{WRAPPER}} .tfsel-pagination' => '--tfsel-pagination-active: {{VALUE}};' ) )
		);
		$this->add_responsive_control(
			'pagination_size',
			array(
				'label' => esc_html__( 'Bullet Size', 'touch-fashion-slider' ),
				'type'  => Controls_Manager::SLIDER,
				'range' => array( 'px' => array( 'min' => 4, 'max' => 24 ) ),
				'default' => array( 'size' => 8 ),
				'selectors' => array( '{{WRAPPER}} .tfsel-pagination' => '--tfsel-pagination-size: {{SIZE}}px;' ),
			)
		);

		$this->end_controls_section();
	}

	/** Image style controls. */
	private function register_image_style_controls() {
		$this->start_controls_section(
			'tfsel_image_style',
			array(
				'label' => esc_html__( 'Images', 'touch-fashion-slider' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			array( 'name' => 'image_filters', 'selector' => '{{WRAPPER}} .tfsel-slide-media img' )
		);

		$this->add_control(
			'image_scale',
			array(
				'label' => esc_html__( 'Base Image Scale', 'touch-fashion-slider' ),
				'type'  => Controls_Manager::SLIDER,
				'range' => array( 'px' => array( 'min' => 1, 'max' => 1.3, 'step' => 0.01 ) ),
				'default' => array( 'size' => 1 ),
				'selectors' => array( '{{WRAPPER}} .tfsel-slide-media img' => '--tfsel-image-scale: {{SIZE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/** Render widget frontend. */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$slides   = isset( $settings['slides'] ) && is_array( $settings['slides'] ) ? $settings['slides'] : array();

		if ( empty( $slides ) ) {
			if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) {
				echo '<div class="tfsel-empty-state">' . esc_html__( 'Add at least one slide to display the slider.', 'touch-fashion-slider' ) . '</div>';
			}
			return;
		}

		$template = isset( $settings['template_skin'] ) ? sanitize_html_class( $settings['template_skin'] ) : 'editorial-split';

		if ( in_array( $template, array( 'legacy-hero-1', 'legacy-hero-2' ), true ) ) {
			$this->render_legacy_template( $template, $settings, $slides );
			return;
		}

		$position = isset( $settings['content_position'] ) ? sanitize_html_class( $settings['content_position'] ) : 'start';
		$animation = isset( $settings['text_animation'] ) ? sanitize_html_class( $settings['text_animation'] ) : 'fade-up';
		$navigation = isset( $settings['navigation'] ) ? $settings['navigation'] : 'both';
		$show_arrows = in_array( $navigation, array( 'both', 'arrows' ), true );
		$show_pagination = in_array( $navigation, array( 'both', 'pagination' ), true );
		$is_cards = 'lookbook-cards' === $template;

		$effect = isset( $settings['effect'] ) && in_array( $settings['effect'], array( 'slide', 'fade' ), true ) ? $settings['effect'] : 'slide';
		$options = array(
			'effect'               => $effect,
			'direction'            => isset( $settings['direction'] ) && 'vertical' === $settings['direction'] ? 'vertical' : 'horizontal',
			'speed'                => isset( $settings['transition_speed'] ) ? absint( $settings['transition_speed'] ) : 800,
			'loop'                 => isset( $settings['loop'] ) && 'yes' === $settings['loop'],
			'autoplay'             => isset( $settings['autoplay'] ) && 'yes' === $settings['autoplay'],
			'autoplayDelay'        => isset( $settings['autoplay_delay'] ) ? absint( $settings['autoplay_delay'] ) : 5000,
			'pauseOnHover'         => ! isset( $settings['pause_on_hover'] ) || 'yes' === $settings['pause_on_hover'],
			'disableOnInteraction' => isset( $settings['disable_on_interaction'] ) && 'yes' === $settings['disable_on_interaction'],
			'keyboard'             => ! isset( $settings['keyboard'] ) || 'yes' === $settings['keyboard'],
			'mousewheel'           => isset( $settings['mousewheel'] ) && 'yes' === $settings['mousewheel'],
			'touch'                => ! isset( $settings['touch_swipe'] ) || 'yes' === $settings['touch_swipe'],
			'grabCursor'           => ! isset( $settings['grab_cursor'] ) || 'yes' === $settings['grab_cursor'],
			'paginationType'       => isset( $settings['pagination_type'] ) ? $settings['pagination_type'] : 'bullets',
			'isCards'              => $is_cards,
			'centeredSlides'       => ! empty( $settings['centered_slides'] ) && 'yes' === $settings['centered_slides'],
			'slidesPerView'        => $is_cards ? $this->responsive_value( $settings, 'cards_per_view', 2.35 ) : 1,
			'slidesPerViewTablet'  => $is_cards ? $this->responsive_value( $settings, 'cards_per_view_tablet', 1.55 ) : 1,
			'slidesPerViewMobile'  => $is_cards ? $this->responsive_value( $settings, 'cards_per_view_mobile', 1.08 ) : 1,
			'spaceBetween'         => $is_cards ? $this->responsive_slider_size( $settings, 'space_between', 24 ) : 0,
			'spaceBetweenTablet'   => $is_cards ? $this->responsive_slider_size( $settings, 'space_between_tablet', 18 ) : 0,
			'spaceBetweenMobile'   => $is_cards ? $this->responsive_slider_size( $settings, 'space_between_mobile', 12 ) : 0,
		);

		$classes = array(
			'tfsel-slider',
			'tfsel-slider--pro',
			'swiper',
			'tfsel-template-' . $template,
			'tfsel-content-position-' . $position,
			'tfsel-animation-' . $animation,
		);
		if ( ! empty( $settings['ken_burns'] ) && 'yes' === $settings['ken_burns'] ) {
			$classes[] = 'tfsel-has-ken-burns';
		}
		if ( ! empty( $settings['hover_lift'] ) && 'yes' === $settings['hover_lift'] ) {
			$classes[] = 'tfsel-has-hover-lift';
		}

		$this->add_render_attribute( 'slider', 'class', $classes );
		$this->add_render_attribute( 'slider', 'data-tfsel-slider', 'true' );
		$this->add_render_attribute( 'slider', 'data-settings', wp_json_encode( $options ) );
		$this->add_render_attribute( 'slider', 'role', 'region' );
		$this->add_render_attribute( 'slider', 'aria-roledescription', 'carousel' );
		$this->add_render_attribute( 'slider', 'aria-label', ! empty( $settings['slider_label'] ) ? $settings['slider_label'] : esc_html__( 'Fashion slider', 'touch-fashion-slider' ) );
		?>
		<div <?php echo $this->get_render_attribute_string( 'slider' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> >
			<div class="swiper-wrapper">
				<?php foreach ( $slides as $index => $item ) : ?>
					<?php
					$slide_style = $this->build_slide_style( $item );
					$image_data = $this->get_image_data( isset( $item['slide_image'] ) ? $item['slide_image'] : array(), $item['slide_title'] );
					$mobile_data = $this->get_image_data( isset( $item['slide_mobile_image'] ) ? $item['slide_mobile_image'] : array(), $item['slide_title'] );
					$slide_number = $index + 1;
					?>
					<section class="swiper-slide tfsel-slide" style="<?php echo esc_attr( $slide_style ); ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: current slide, 2: total slides. */ esc_html__( '%1$d of %2$d', 'touch-fashion-slider' ), $slide_number, count( $slides ) ) ); ?>">
						<div class="tfsel-slide-media" aria-hidden="true">
							<?php if ( $image_data['url'] ) : ?>
								<picture>
									<?php if ( $mobile_data['url'] ) : ?>
										<source media="(max-width: 767px)" srcset="<?php echo esc_attr( $mobile_data['srcset'] ? $mobile_data['srcset'] : $mobile_data['url'] ); ?>">
									<?php endif; ?>
									<img src="<?php echo esc_url( $image_data['url'] ); ?>" <?php if ( $image_data['srcset'] ) : ?>srcset="<?php echo esc_attr( $image_data['srcset'] ); ?>" sizes="100vw"<?php endif; ?> alt="" loading="<?php echo 0 === $index ? 'eager' : 'lazy'; ?>" decoding="async" <?php echo 0 === $index ? 'fetchpriority="high"' : ''; ?> style="object-position: <?php echo esc_attr( ! empty( $item['image_position'] ) ? $item['image_position'] : 'center center' ); ?>;">
								</picture>
							<?php endif; ?>
						</div>
						<div class="tfsel-slide-overlay" aria-hidden="true"></div>
						<div class="tfsel-slide-decoration" aria-hidden="true"></div>
						<div class="tfsel-slide-inner">
							<div class="tfsel-content-panel">
								<div class="tfsel-meta-row">
									<?php if ( ! empty( $item['slide_kicker'] ) ) : ?><span class="tfsel-kicker"><?php echo esc_html( $item['slide_kicker'] ); ?></span><?php endif; ?>
									<?php if ( ! empty( $item['slide_badge'] ) ) : ?><span class="tfsel-badge"><?php echo esc_html( $item['slide_badge'] ); ?></span><?php endif; ?>
								</div>
								<?php if ( ! empty( $item['slide_title'] ) ) : ?>
									<h2 class="tfsel-title"><?php echo wp_kses( $item['slide_title'], array( 'br' => array(), 'span' => array( 'class' => array() ), 'strong' => array(), 'em' => array() ) ); ?></h2>
								<?php endif; ?>
								<?php if ( ! empty( $item['slide_description'] ) ) : ?><div class="tfsel-description"><?php echo wp_kses_post( $item['slide_description'] ); ?></div><?php endif; ?>
								<?php if ( ! empty( $item['slide_price'] ) ) : ?><div class="tfsel-price"><?php echo esc_html( $item['slide_price'] ); ?></div><?php endif; ?>
								<?php if ( ! empty( $item['primary_button_text'] ) || ! empty( $item['secondary_button_text'] ) ) : ?>
									<div class="tfsel-buttons">
										<?php $this->render_button( $item, $index, 'primary' ); ?>
										<?php $this->render_button( $item, $index, 'secondary' ); ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</section>
				<?php endforeach; ?>
			</div>

			<?php if ( $show_arrows ) : ?>
				<div class="tfsel-navigation">
					<button class="tfsel-nav-button tfsel-button-prev" type="button" aria-label="<?php echo esc_attr__( 'Previous slide', 'touch-fashion-slider' ); ?>">
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M15 18l-6-6 6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
					<button class="tfsel-nav-button tfsel-button-next" type="button" aria-label="<?php echo esc_attr__( 'Next slide', 'touch-fashion-slider' ); ?>">
						<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9 18l6-6-6-6" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
					</button>
				</div>
			<?php endif; ?>

			<?php if ( $show_pagination ) : ?><div class="tfsel-pagination swiper-pagination" aria-label="<?php echo esc_attr__( 'Slider pagination', 'touch-fashion-slider' ); ?>"></div><?php endif; ?>
			<?php if ( ! empty( $settings['show_slide_counter'] ) && 'yes' === $settings['show_slide_counter'] ) : ?>
				<div class="tfsel-counter" aria-live="polite"><span class="tfsel-current">01</span><span class="tfsel-counter-divider">/</span><span class="tfsel-total"><?php echo esc_html( str_pad( (string) count( $slides ), 2, '0', STR_PAD_LEFT ) ); ?></span></div>
			<?php endif; ?>
		</div>
		<?php
	}


	/**
	 * Render one of the original plugin templates from the Pro widget slide data.
	 *
	 * This intentionally reuses the maintained legacy template partials so the
	 * visual structure stays compatible with the original Hero Slider designs.
	 *
	 * @param string $template Selected legacy template slug.
	 * @param array  $settings Widget settings.
	 * @param array  $slides   Pro slide repeater data.
	 * @return void
	 */
	private function render_legacy_template( $template, $settings, $slides ) {
		$navigation = isset( $settings['navigation'] ) ? $settings['navigation'] : 'both';
		$legacy_navigation = $navigation;
		if ( 'pagination' === $navigation ) {
			$legacy_navigation = 'dots';
		}

		$options = array(
			'effect'               => isset( $settings['effect'] ) && in_array( $settings['effect'], array( 'slide', 'fade' ), true ) ? $settings['effect'] : 'slide',
			'direction'            => isset( $settings['direction'] ) && 'vertical' === $settings['direction'] ? 'vertical' : 'horizontal',
			'speed'                => isset( $settings['transition_speed'] ) ? max( 100, absint( $settings['transition_speed'] ) ) : 850,
			'loop'                 => isset( $settings['loop'] ) && 'yes' === $settings['loop'],
			'autoplay'             => isset( $settings['autoplay'] ) && 'yes' === $settings['autoplay'],
			'autoplayDelay'        => isset( $settings['autoplay_delay'] ) ? absint( $settings['autoplay_delay'] ) : 5000,
			'pauseOnHover'         => ! isset( $settings['pause_on_hover'] ) || 'yes' === $settings['pause_on_hover'],
			'disableOnInteraction' => isset( $settings['disable_on_interaction'] ) && 'yes' === $settings['disable_on_interaction'],
			'keyboard'             => ! isset( $settings['keyboard'] ) || 'yes' === $settings['keyboard'],
			'mousewheel'           => isset( $settings['mousewheel'] ) && 'yes' === $settings['mousewheel'],
			'touch'                => ! isset( $settings['touch_swipe'] ) || 'yes' === $settings['touch_swipe'],
			'grabCursor'           => ! isset( $settings['grab_cursor'] ) || 'yes' === $settings['grab_cursor'],
			'paginationType'       => isset( $settings['pagination_type'] ) ? $settings['pagination_type'] : 'bullets',
			'isCards'              => false,
			'forceMotion'          => true,
		);

		$legacy_settings = array(
			'_tfsel_is_pro'          => true,
			'_tfsel_options'         => $options,
			'_tfsel_use_numeric_marker' => true,
			'slider_height'          => 'var(--tfsel-height)',
			'navigation'             => $legacy_navigation,
			'speed'                  => $options['speed'],
		);

		if ( 'legacy-hero-1' === $template ) {
			$legacy_settings['tfsel_slide'] = array();
			foreach ( $slides as $slide ) {
				$legacy_settings['tfsel_slide'][] = array(
					'slide_title'        => ! empty( $slide['slide_title'] ) ? wp_strip_all_tags( $slide['slide_title'] ) : '',
					'slide_subtitle'     => ! empty( $slide['slide_description'] ) ? wp_strip_all_tags( $slide['slide_description'] ) : '',
					'slide_image'        => isset( $slide['slide_image'] ) ? $slide['slide_image'] : array(),
					'slide_btn_text'     => ! empty( $slide['primary_button_text'] ) ? $slide['primary_button_text'] : '',
					'slide_url'          => isset( $slide['primary_button_url'] ) ? $slide['primary_button_url'] : array(),
					'color_mod'          => 'Custom',
					'slide_custom_color' => ! empty( $slide['background_color'] ) ? $slide['background_color'] : '#e83e8c',
					'slide_color'        => ! empty( $slide['background_color'] ) ? $slide['background_color'] : '#e83e8c',
				);
			}
			$settings = $legacy_settings;
			include TFS_EL_PLUGIN_PATH . 'include/hero-slider/hero-1.php';
			return;
		}

		$options['legacyParallax'] = true;
		$legacy_settings['_tfsel_options'] = $options;
		$legacy_settings['tfsel_hero_2'] = array();
		foreach ( $slides as $slide ) {
			$legacy_settings['tfsel_hero_2'][] = array(
				'slide_title'         => ! empty( $slide['slide_title'] ) ? wp_strip_all_tags( $slide['slide_title'] ) : '',
				'slide_subtitle'      => ! empty( $slide['slide_description'] ) ? wp_strip_all_tags( $slide['slide_description'] ) : '',
				'hero_2_image'        => isset( $slide['slide_image'] ) ? $slide['slide_image'] : array(),
				'slide_btn_text'      => ! empty( $slide['primary_button_text'] ) ? $slide['primary_button_text'] : '',
				'slide_url'           => isset( $slide['primary_button_url'] ) ? $slide['primary_button_url'] : array(),
				'color_mod'           => 'Custom',
				'button_custom_color' => ! empty( $slide['accent_color'] ) ? $slide['accent_color'] : '#dc3545',
				'button_color'        => ! empty( $slide['accent_color'] ) ? $slide['accent_color'] : '#dc3545',
			);
		}
		$settings = $legacy_settings;
		include TFS_EL_PLUGIN_PATH . 'include/hero-slider/hero-2.php';
	}

	/** Render a slide button. */
	private function render_button( $item, $index, $type ) {
		$text_key = $type . '_button_text';
		$url_key  = $type . '_button_url';
		$icon_key = $type . '_button_icon';

		if ( empty( $item[ $text_key ] ) ) {
			return;
		}

		$link = isset( $item[ $url_key ] ) && is_array( $item[ $url_key ] ) ? $item[ $url_key ] : array();
		$key  = 'button_' . $type . '_' . absint( $index );
		$this->add_render_attribute( $key, 'class', array( 'tfsel-button', 'tfsel-button--' . sanitize_html_class( $type ) ) );
		$this->add_render_attribute( $key, 'href', ! empty( $link['url'] ) ? $link['url'] : '#' );
		if ( ! empty( $link['is_external'] ) ) {
			$this->add_render_attribute( $key, 'target', '_blank' );
		}
		$rels = array();
		if ( ! empty( $link['nofollow'] ) ) {
			$rels[] = 'nofollow';
		}
		if ( ! empty( $link['is_external'] ) ) {
			$rels[] = 'noopener';
		}
		if ( $rels ) {
			$this->add_render_attribute( $key, 'rel', implode( ' ', $rels ) );
		}
		?>
		<a <?php echo $this->get_render_attribute_string( $key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<span><?php echo esc_html( $item[ $text_key ] ); ?></span>
			<?php if ( 'primary' === $type && ! empty( $item[ $icon_key ]['value'] ) ) : ?>
				<span class="tfsel-button-icon" aria-hidden="true"><?php Icons_Manager::render_icon( $item[ $icon_key ], array( 'aria-hidden' => 'true' ) ); ?></span>
			<?php endif; ?>
		</a>
		<?php
	}

	/** Build safe inline CSS variables for one slide. */
	private function build_slide_style( $item ) {
		$background = ! empty( $item['background_color'] ) ? $item['background_color'] : '#111111';
		$text       = ! empty( $item['text_color'] ) ? $item['text_color'] : '#ffffff';
		$accent     = ! empty( $item['accent_color'] ) ? $item['accent_color'] : '#d8ff3e';
		$overlay    = ! empty( $item['overlay_color'] ) ? $item['overlay_color'] : '#000000';
		$opacity    = isset( $item['overlay_opacity']['size'] ) ? min( 1, max( 0, (float) $item['overlay_opacity']['size'] ) ) : 0.38;

		return sprintf(
			'--tfsel-slide-bg:%1$s;--tfsel-slide-text:%2$s;--tfsel-slide-accent:%3$s;--tfsel-overlay:%4$s;--tfsel-overlay-opacity:%5$s;',
			sanitize_hex_color( $background ) ? sanitize_hex_color( $background ) : '#111111',
			sanitize_hex_color( $text ) ? sanitize_hex_color( $text ) : '#ffffff',
			sanitize_hex_color( $accent ) ? sanitize_hex_color( $accent ) : '#d8ff3e',
			sanitize_hex_color( $overlay ) ? sanitize_hex_color( $overlay ) : '#000000',
			rtrim( rtrim( number_format( $opacity, 2, '.', '' ), '0' ), '.' )
		);
	}

	/** Get responsive image data. */
	private function get_image_data( $image, $fallback_alt ) {
		$data = array( 'url' => '', 'srcset' => '', 'alt' => wp_strip_all_tags( $fallback_alt ) );
		if ( empty( $image ) || ! is_array( $image ) ) {
			return $data;
		}

		$id = ! empty( $image['id'] ) ? absint( $image['id'] ) : 0;
		if ( $id ) {
			$url = wp_get_attachment_image_url( $id, 'full' );
			$data['url'] = $url ? $url : '';
			$data['srcset'] = (string) wp_get_attachment_image_srcset( $id, 'full' );
			$alt = get_post_meta( $id, '_wp_attachment_image_alt', true );
			if ( $alt ) {
				$data['alt'] = $alt;
			}
		} elseif ( ! empty( $image['url'] ) ) {
			$data['url'] = esc_url_raw( $image['url'] );
		}

		return $data;
	}

	/** Read a numeric responsive control value. */
	private function responsive_value( $settings, $key, $default ) {
		return isset( $settings[ $key ] ) && is_numeric( $settings[ $key ] ) ? (float) $settings[ $key ] : (float) $default;
	}

	/** Read a slider control size. */
	private function responsive_slider_size( $settings, $key, $default ) {
		return isset( $settings[ $key ]['size'] ) && is_numeric( $settings[ $key ]['size'] ) ? (float) $settings[ $key ]['size'] : (float) $default;
	}
}
