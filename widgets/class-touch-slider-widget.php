<?php
/**
 * Touch Slider Elementor widget.
 *
 * @package TouchSliderForElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Single advanced slider widget with multiple built-in templates.
 */
class TFS_EL_Touch_Slider_Widget extends \Elementor\Widget_Base {

	/**
	 * Constructor.
	 *
	 * @param array      $data Widget data.
	 * @param array|null $args Widget arguments.
	 */
	public function __construct( $data = array(), $args = null ) {
		parent::__construct( $data, $args );
		$this->register_assets();
	}

	/** Register widget-only assets. */
	private function register_assets() {
		wp_register_style(
			'tfsel-touch-slider',
			TFS_EL_PLUGIN_URL . 'assets/css/touch-slider.css',
			array( 'e-swiper' ),
			TFS_EL_VERSION
		);

		wp_register_script(
			'tfsel-touch-slider',
			TFS_EL_PLUGIN_URL . 'assets/js/touch-slider.js',
			array( 'elementor-frontend' ),
			TFS_EL_VERSION,
			true
		);
	}

	/** @return string */
	public function get_name() {
		return 'touch-slider';
	}

	/** @return string */
	public function get_title() {
		return esc_html__( 'Touch Slider', 'touch-fashion-slider-elementor-addon' );
	}

	/** @return string */
	public function get_icon() {
		return 'eicon-slider-push';
	}

	/** @return array */
	public function get_categories() {
		return array( 'touch-slider' );
	}

	/** @return array */
	public function get_keywords() {
		return array( 'slider', 'hero', 'carousel', 'fashion', 'touch', 'swiper', 'banner', 'showcase' );
	}

	/** @return array */
	public function get_style_depends() {
		return array( 'e-swiper', 'tfsel-touch-slider' );
	}

	/** @return array */
	public function get_script_depends() {
		return array( 'tfsel-touch-slider' );
	}

	/** Register controls. */
	protected function register_controls() {
		$this->register_template_controls();
		$this->register_slides_controls();
		$this->register_slider_controls();
		$this->register_layout_style_controls();
		$this->register_content_style_controls();
		$this->register_button_style_controls();
		$this->register_navigation_style_controls();
	}

	/** Template selection controls. */
	private function register_template_controls() {
		$this->start_controls_section(
			'section_template',
			array(
				'label' => esc_html__( 'Template', 'touch-fashion-slider-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'template',
			array(
				'label'       => esc_html__( 'Slider Template', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::SELECT,
				'default'     => 'legacy-split',
				'options'     => array(
					'legacy-split'     => esc_html__( 'Classic Split — Original Template 1', 'touch-fashion-slider-elementor-addon' ),
					'legacy-cinematic' => esc_html__( 'Cinematic Cover — Original Template 2', 'touch-fashion-slider-elementor-addon' ),
					'editorial'        => esc_html__( 'Editorial Split', 'touch-fashion-slider-elementor-addon' ),
					'showcase'         => esc_html__( 'Product Showcase', 'touch-fashion-slider-elementor-addon' ),
					'glass'            => esc_html__( 'Glass Card', 'touch-fashion-slider-elementor-addon' ),
					'spotlight'        => esc_html__( 'Spotlight Frame', 'touch-fashion-slider-elementor-addon' ),
				),
				'description' => esc_html__( 'Switch templates without adding another Elementor widget.', 'touch-fashion-slider-elementor-addon' ),
				'render_type' => 'template',
			)
		);

		$this->add_control(
			'title_tag',
			array(
				'label'   => esc_html__( 'Title HTML Tag', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'h2',
				'options' => array(
					'h1'  => 'H1',
					'h2'  => 'H2',
					'h3'  => 'H3',
					'h4'  => 'H4',
					'h5'  => 'H5',
					'h6'  => 'H6',
					'div' => 'DIV',
				),
			)
		);

		$this->add_control(
			'slider_aria_label',
			array(
				'label'       => esc_html__( 'Accessible Label', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Featured content slider', 'touch-fashion-slider-elementor-addon' ),
				'placeholder' => esc_html__( 'Describe this slider', 'touch-fashion-slider-elementor-addon' ),
			)
		);

		$this->end_controls_section();
	}

	/** Slide repeater controls. */
	private function register_slides_controls() {
		$this->start_controls_section(
			'section_slides',
			array(
				'label' => esc_html__( 'Slides', 'touch-fashion-slider-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$repeater = new \Elementor\Repeater();

		$repeater->add_control(
			'eyebrow',
			array(
				'label'       => esc_html__( 'Eyebrow / Label', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'New Collection', 'touch-fashion-slider-elementor-addon' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'title',
			array(
				'label'       => esc_html__( 'Title', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Designed to Move', 'touch-fashion-slider-elementor-addon' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'description',
			array(
				'label'       => esc_html__( 'Description', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::TEXTAREA,
				'default'     => esc_html__( 'Create expressive slides with flexible content, responsive imagery and polished motion.', 'touch-fashion-slider-elementor-addon' ),
				'rows'        => 4,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'image',
			array(
				'label'   => esc_html__( 'Desktop Image', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::MEDIA,
				'default' => array( 'url' => \Elementor\Utils::get_placeholder_image_src() ),
				'dynamic' => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'mobile_image',
			array(
				'label'       => esc_html__( 'Mobile Image', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::MEDIA,
				'description' => esc_html__( 'Optional. Uses the desktop image when empty.', 'touch-fashion-slider-elementor-addon' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'icon',
			array(
				'label'   => esc_html__( 'Decorative Icon', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::ICONS,
				'default' => array(
					'value'   => 'fas fa-star',
					'library' => 'fa-solid',
				),
			)
		);

		$repeater->add_control(
			'button_text',
			array(
				'label'       => esc_html__( 'Primary Button Text', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => esc_html__( 'Explore Now', 'touch-fashion-slider-elementor-addon' ),
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'button_url',
			array(
				'label'       => esc_html__( 'Primary Button Link', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://example.com',
				'default'     => array( 'url' => '#' ),
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'secondary_button_text',
			array(
				'label'       => esc_html__( 'Secondary Button Text', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::TEXT,
				'default'     => '',
				'label_block' => true,
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'secondary_button_url',
			array(
				'label'       => esc_html__( 'Secondary Button Link', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::URL,
				'placeholder' => 'https://example.com',
				'dynamic'     => array( 'active' => true ),
			)
		);

		$repeater->add_control(
			'accent_color',
			array(
				'label'   => esc_html__( 'Accent Color', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#d9272e',
			)
		);

		$repeater->add_control(
			'background_color',
			array(
				'label'   => esc_html__( 'Slide Background', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#111318',
			)
		);

		$repeater->add_control(
			'text_color',
			array(
				'label'   => esc_html__( 'Slide Text Color', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#ffffff',
			)
		);

		$repeater->add_control(
			'overlay_color',
			array(
				'label'   => esc_html__( 'Overlay Color', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::COLOR,
				'default' => '#000000',
			)
		);

		$repeater->add_control(
			'overlay_opacity',
			array(
				'label'      => esc_html__( 'Overlay Opacity', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 1, 'step' => 0.05 ),
				),
				'default'    => array( 'size' => 0.35, 'unit' => 'px' ),
			)
		);

		$this->add_control(
			'slides',
			array(
				'label'       => esc_html__( 'Slides', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(
					array(
						'eyebrow'          => esc_html__( '01 / Essential', 'touch-fashion-slider-elementor-addon' ),
						'title'            => esc_html__( 'Designed to Move', 'touch-fashion-slider-elementor-addon' ),
						'description'      => esc_html__( 'A confident, touch-first hero slider built for modern Elementor websites.', 'touch-fashion-slider-elementor-addon' ),
						'button_text'      => esc_html__( 'Explore Now', 'touch-fashion-slider-elementor-addon' ),
						'accent_color'     => '#d9272e',
						'background_color' => '#2d3548',
						'text_color'       => '#ffffff',
					),
					array(
						'eyebrow'          => esc_html__( '02 / Editorial', 'touch-fashion-slider-elementor-addon' ),
						'title'            => esc_html__( 'Make Every Frame Count', 'touch-fashion-slider-elementor-addon' ),
						'description'      => esc_html__( 'Use focused copy, bold imagery and flexible styling without switching widgets.', 'touch-fashion-slider-elementor-addon' ),
						'button_text'      => esc_html__( 'View Collection', 'touch-fashion-slider-elementor-addon' ),
						'accent_color'     => '#c38b5f',
						'background_color' => '#2a211d',
						'text_color'       => '#ffffff',
					),
					array(
						'eyebrow'          => esc_html__( '03 / Flexible', 'touch-fashion-slider-elementor-addon' ),
						'title'            => esc_html__( 'One Widget. Many Directions.', 'touch-fashion-slider-elementor-addon' ),
						'description'      => esc_html__( 'Change the template, motion and visual system while keeping your slide content intact.', 'touch-fashion-slider-elementor-addon' ),
						'button_text'      => esc_html__( 'Discover More', 'touch-fashion-slider-elementor-addon' ),
						'accent_color'     => '#4e6ce8',
						'background_color' => '#111a33',
						'text_color'       => '#ffffff',
					),
				),
			)
		);

		$this->end_controls_section();
	}

	/** Slider behavior controls. */
	private function register_slider_controls() {
		$this->start_controls_section(
			'section_slider_settings',
			array(
				'label' => esc_html__( 'Slider Settings', 'touch-fashion-slider-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_CONTENT,
			)
		);

		$this->add_control(
			'effect',
			array(
				'label'              => esc_html__( 'Transition Effect', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SELECT,
				'default'            => 'slide',
				'options'            => array(
					'slide'     => esc_html__( 'Slide', 'touch-fashion-slider-elementor-addon' ),
					'fade'      => esc_html__( 'Fade', 'touch-fashion-slider-elementor-addon' ),
					'cube'      => esc_html__( '3D Cube', 'touch-fashion-slider-elementor-addon' ),
					'coverflow' => esc_html__( 'Coverflow', 'touch-fashion-slider-elementor-addon' ),
				),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'direction',
			array(
				'label'              => esc_html__( 'Direction', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SELECT,
				'default'            => 'horizontal',
				'options'            => array(
					'horizontal' => esc_html__( 'Horizontal', 'touch-fashion-slider-elementor-addon' ),
					'vertical'   => esc_html__( 'Vertical', 'touch-fashion-slider-elementor-addon' ),
				),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'navigation',
			array(
				'label'              => esc_html__( 'Navigation', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SELECT,
				'default'            => 'both',
				'options'            => array(
					'both'   => esc_html__( 'Arrows + Pagination', 'touch-fashion-slider-elementor-addon' ),
					'arrows' => esc_html__( 'Arrows', 'touch-fashion-slider-elementor-addon' ),
					'dots'   => esc_html__( 'Pagination', 'touch-fashion-slider-elementor-addon' ),
					'none'   => esc_html__( 'None', 'touch-fashion-slider-elementor-addon' ),
				),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'pagination_type',
			array(
				'label'              => esc_html__( 'Pagination Type', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SELECT,
				'default'            => 'bullets',
				'options'            => array(
					'bullets'     => esc_html__( 'Bullets', 'touch-fashion-slider-elementor-addon' ),
					'fraction'    => esc_html__( 'Fraction', 'touch-fashion-slider-elementor-addon' ),
					'progressbar' => esc_html__( 'Progress Bar', 'touch-fashion-slider-elementor-addon' ),
				),
				'condition'          => array( 'navigation' => array( 'both', 'dots' ) ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'speed',
			array(
				'label'              => esc_html__( 'Transition Speed (ms)', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::NUMBER,
				'default'            => 800,
				'min'                => 100,
				'max'                => 5000,
				'step'               => 50,
				'frontend_available' => true,
			)
		);


		$this->add_control(
			'force_motion',
			array(
				'label'              => esc_html__( 'Force Animation Engine', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'On', 'touch-fashion-slider-elementor-addon' ),
				'label_off'          => esc_html__( 'Off', 'touch-fashion-slider-elementor-addon' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'description'        => esc_html__( 'Forces slider motion even when theme, WordPress, Elementor, or optimization CSS disables transitions. Content/image motion uses the Web Animations API and slide changes use protected runtime transition properties.', 'touch-fashion-slider-elementor-addon' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'force_slide_transition',
			array(
				'label'              => esc_html__( 'Force Slide Change Transition', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'On', 'touch-fashion-slider-elementor-addon' ),
				'label_off'          => esc_html__( 'Off', 'touch-fashion-slider-elementor-addon' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'description'        => esc_html__( 'Forces the actual slide movement/fade even when the theme or Elementor disables CSS transitions globally. Uses the Transition Speed value above.', 'touch-fashion-slider-elementor-addon' ),
				'condition'          => array( 'force_motion' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'content_animation',
			array(
				'label'              => esc_html__( 'Animate Slide Content', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'return_value'       => 'yes',
				'default'            => 'yes',
				'condition'          => array( 'force_motion' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'animation_duration',
			array(
				'label'              => esc_html__( 'Content Animation Duration (ms)', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::NUMBER,
				'default'            => 750,
				'min'                => 100,
				'max'                => 3000,
				'step'               => 25,
				'condition'          => array( 'force_motion' => 'yes', 'content_animation' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'animation_stagger',
			array(
				'label'              => esc_html__( 'Content Stagger (ms)', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::NUMBER,
				'default'            => 90,
				'min'                => 0,
				'max'                => 600,
				'step'               => 10,
				'condition'          => array( 'force_motion' => 'yes', 'content_animation' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'image_motion',
			array(
				'label'              => esc_html__( 'Animate Active Image', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'return_value'       => 'yes',
				'default'            => 'yes',
				'condition'          => array( 'force_motion' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'image_animation_duration',
			array(
				'label'              => esc_html__( 'Image Animation Duration (ms)', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::NUMBER,
				'default'            => 1400,
				'min'                => 200,
				'max'                => 6000,
				'step'               => 50,
				'condition'          => array( 'force_motion' => 'yes', 'image_motion' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'respect_reduced_motion',
			array(
				'label'              => esc_html__( 'Respect Device Reduced Motion', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'return_value'       => 'yes',
				'default'            => '',
				'description'        => esc_html__( 'Off by default so forced slider animations remain active. Enable this if the site should follow the visitor\'s reduced-motion device preference.', 'touch-fashion-slider-elementor-addon' ),
				'condition'          => array( 'force_motion' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'loop',
			array(
				'label'              => esc_html__( 'Loop Slides', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'touch-fashion-slider-elementor-addon' ),
				'label_off'          => esc_html__( 'No', 'touch-fashion-slider-elementor-addon' ),
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'autoplay',
			array(
				'label'              => esc_html__( 'Autoplay', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'label_on'           => esc_html__( 'Yes', 'touch-fashion-slider-elementor-addon' ),
				'label_off'          => esc_html__( 'No', 'touch-fashion-slider-elementor-addon' ),
				'return_value'       => 'yes',
				'default'            => '',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'autoplay_delay',
			array(
				'label'              => esc_html__( 'Autoplay Delay (ms)', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::NUMBER,
				'default'            => 5000,
				'min'                => 1000,
				'max'                => 30000,
				'step'               => 250,
				'condition'          => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'pause_on_hover',
			array(
				'label'              => esc_html__( 'Pause on Hover', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'return_value'       => 'yes',
				'default'            => 'yes',
				'condition'          => array( 'autoplay' => 'yes' ),
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'allow_touch',
			array(
				'label'              => esc_html__( 'Touch / Drag', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'grab_cursor',
			array(
				'label'              => esc_html__( 'Grab Cursor', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'keyboard',
			array(
				'label'              => esc_html__( 'Keyboard Navigation', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'return_value'       => 'yes',
				'default'            => 'yes',
				'frontend_available' => true,
			)
		);

		$this->add_control(
			'mousewheel',
			array(
				'label'              => esc_html__( 'Mousewheel Control', 'touch-fashion-slider-elementor-addon' ),
				'type'               => \Elementor\Controls_Manager::SWITCHER,
				'return_value'       => 'yes',
				'default'            => '',
				'frontend_available' => true,
			)
		);

		$this->end_controls_section();
	}

	/** Layout style controls. */
	private function register_layout_style_controls() {
		$this->start_controls_section(
			'section_layout_style',
			array(
				'label' => esc_html__( 'Layout & Media', 'touch-fashion-slider-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_responsive_control(
			'slider_height',
			array(
				'label'      => esc_html__( 'Slider Height', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'vh' ),
				'range'      => array(
					'px' => array( 'min' => 300, 'max' => 1200, 'step' => 10 ),
					'vh' => array( 'min' => 30, 'max' => 100, 'step' => 1 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 680 ),
				'tablet_default' => array( 'unit' => 'px', 'size' => 600 ),
				'mobile_default' => array( 'unit' => 'px', 'size' => 560 ),
				'selectors'  => array(
					'{{WRAPPER}} .touch-slider' => '--ts-height: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'slider_margin',
			array(
				'label'      => esc_html__( 'Slider Margin', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .touch-slider' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'slider_padding',
			array(
				'label'      => esc_html__( 'Slider Padding', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'selectors'  => array(
					'{{WRAPPER}} .touch-slider' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_width',
			array(
				'label'      => esc_html__( 'Content Max Width', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 240, 'max' => 1000 ),
					'%'  => array( 'min' => 25, 'max' => 100 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 560 ),
				'selectors'  => array(
					'{{WRAPPER}} .touch-slider' => '--ts-content-width: {{SIZE}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_padding',
			array(
				'label'      => esc_html__( 'Content Padding', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%', 'em', 'rem' ),
				'default'    => array(
					'top' => 42, 'right' => 42, 'bottom' => 42, 'left' => 42, 'unit' => 'px', 'isLinked' => true,
				),
				'selectors'  => array(
					'{{WRAPPER}} .touch-slider__content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_responsive_control(
			'content_align',
			array(
				'label'   => esc_html__( 'Text Alignment', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::CHOOSE,
				'options' => array(
					'left' => array( 'title' => esc_html__( 'Left', 'touch-fashion-slider-elementor-addon' ), 'icon' => 'eicon-text-align-left' ),
					'center' => array( 'title' => esc_html__( 'Center', 'touch-fashion-slider-elementor-addon' ), 'icon' => 'eicon-text-align-center' ),
					'right' => array( 'title' => esc_html__( 'Right', 'touch-fashion-slider-elementor-addon' ), 'icon' => 'eicon-text-align-right' ),
				),
				'default' => 'left',
				'selectors' => array(
					'{{WRAPPER}} .touch-slider__content' => 'text-align: {{VALUE}};',
				),
			)
		);

		$this->add_responsive_control(
			'image_position',
			array(
				'label'   => esc_html__( 'Image Position', 'touch-fashion-slider-elementor-addon' ),
				'type'    => \Elementor\Controls_Manager::SELECT,
				'default' => 'center center',
				'options' => array(
					'center center' => esc_html__( 'Center Center', 'touch-fashion-slider-elementor-addon' ),
					'center top'    => esc_html__( 'Center Top', 'touch-fashion-slider-elementor-addon' ),
					'center bottom' => esc_html__( 'Center Bottom', 'touch-fashion-slider-elementor-addon' ),
					'left center'   => esc_html__( 'Left Center', 'touch-fashion-slider-elementor-addon' ),
					'right center'  => esc_html__( 'Right Center', 'touch-fashion-slider-elementor-addon' ),
				),
				'selectors' => array(
					'{{WRAPPER}} .touch-slider__image' => 'object-position: {{VALUE}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Border::get_type(),
			array(
				'name'     => 'slider_border',
				'selector' => '{{WRAPPER}} .touch-slider',
			)
		);

		$this->add_responsive_control(
			'slider_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'selectors'  => array(
					'{{WRAPPER}} .touch-slider' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Box_Shadow::get_type(),
			array(
				'name'     => 'slider_shadow',
				'selector' => '{{WRAPPER}} .touch-slider',
			)
		);

		$this->end_controls_section();
	}

	/** Content typography/color controls. */
	private function register_content_style_controls() {
		$this->start_controls_section(
			'section_content_style',
			array(
				'label' => esc_html__( 'Content Style', 'touch-fashion-slider-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'eyebrow_color',
			array(
				'label'     => esc_html__( 'Eyebrow Color', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-eyebrow-color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'eyebrow_typography',
				'label'    => esc_html__( 'Eyebrow Typography', 'touch-fashion-slider-elementor-addon' ),
				'selector' => '{{WRAPPER}} .touch-slider__eyebrow',
			)
		);

		$this->add_control(
			'title_color',
			array(
				'label'     => esc_html__( 'Title Color', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-title-color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'title_typography',
				'label'    => esc_html__( 'Title Typography', 'touch-fashion-slider-elementor-addon' ),
				'selector' => '{{WRAPPER}} .touch-slider__title',
			)
		);

		$this->add_responsive_control(
			'title_spacing',
			array(
				'label'      => esc_html__( 'Title Bottom Spacing', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', 'em' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 80 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 18 ),
				'selectors'  => array( '{{WRAPPER}} .touch-slider__title' => 'margin-bottom: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'description_color',
			array(
				'label'     => esc_html__( 'Description Color', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-description-color: {{VALUE}};' ),
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'description_typography',
				'label'    => esc_html__( 'Description Typography', 'touch-fashion-slider-elementor-addon' ),
				'selector' => '{{WRAPPER}} .touch-slider__description',
			)
		);

		$this->add_responsive_control(
			'content_gap',
			array(
				'label'      => esc_html__( 'Content Gap', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 60 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 18 ),
				'selectors'  => array( '{{WRAPPER}} .touch-slider' => '--ts-content-gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'global_overlay_color',
			array(
				'label'       => esc_html__( 'Global Overlay Tint', 'touch-fashion-slider-elementor-addon' ),
				'type'        => \Elementor\Controls_Manager::COLOR,
				'description' => esc_html__( 'Blends with each slide overlay for quick global art direction.', 'touch-fashion-slider-elementor-addon' ),
				'selectors'   => array( '{{WRAPPER}} .touch-slider' => '--ts-global-overlay: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/** Button controls. */
	private function register_button_style_controls() {
		$this->start_controls_section(
			'section_button_style',
			array(
				'label' => esc_html__( 'Buttons', 'touch-fashion-slider-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_group_control(
			\Elementor\Group_Control_Typography::get_type(),
			array(
				'name'     => 'button_typography',
				'selector' => '{{WRAPPER}} .touch-slider__button',
			)
		);

		$this->add_responsive_control(
			'button_padding',
			array(
				'label'      => esc_html__( 'Padding', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', 'em', 'rem' ),
				'default'    => array( 'top' => 13, 'right' => 22, 'bottom' => 13, 'left' => 22, 'unit' => 'px', 'isLinked' => false ),
				'selectors'  => array( '{{WRAPPER}} .touch-slider__button' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'button_gap',
			array(
				'label'      => esc_html__( 'Button Gap', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 0, 'max' => 50 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 12 ),
				'selectors'  => array( '{{WRAPPER}} .touch-slider__actions' => 'gap: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'button_radius',
			array(
				'label'      => esc_html__( 'Border Radius', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::DIMENSIONS,
				'size_units' => array( 'px', '%' ),
				'default'    => array( 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'unit' => 'px', 'isLinked' => true ),
				'selectors'  => array( '{{WRAPPER}} .touch-slider__button' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};' ),
			)
		);

		$this->start_controls_tabs( 'button_tabs' );
		$this->start_controls_tab( 'button_normal', array( 'label' => esc_html__( 'Normal', 'touch-fashion-slider-elementor-addon' ) ) );

		$this->add_control(
			'button_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-button-text: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'button_background',
			array(
				'label'     => esc_html__( 'Background', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-button-bg: {{VALUE}};' ),
			)
		);

		$this->end_controls_tab();
		$this->start_controls_tab( 'button_hover', array( 'label' => esc_html__( 'Hover', 'touch-fashion-slider-elementor-addon' ) ) );

		$this->add_control(
			'button_hover_text_color',
			array(
				'label'     => esc_html__( 'Text Color', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-button-hover-text: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'button_hover_background',
			array(
				'label'     => esc_html__( 'Background', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-button-hover-bg: {{VALUE}};' ),
			)
		);

		$this->end_controls_tab();
		$this->end_controls_tabs();

		$this->end_controls_section();
	}

	/** Navigation style controls. */
	private function register_navigation_style_controls() {
		$this->start_controls_section(
			'section_navigation_style',
			array(
				'label' => esc_html__( 'Navigation', 'touch-fashion-slider-elementor-addon' ),
				'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
			)
		);

		$this->add_control(
			'arrow_color',
			array(
				'label'     => esc_html__( 'Arrow Color', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#111111',
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-arrow-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'arrow_background',
			array(
				'label'     => esc_html__( 'Arrow Background', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-arrow-bg: {{VALUE}};' ),
			)
		);

		$this->add_responsive_control(
			'arrow_size',
			array(
				'label'      => esc_html__( 'Arrow Box Size', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px' ),
				'range'      => array( 'px' => array( 'min' => 34, 'max' => 100 ) ),
				'default'    => array( 'unit' => 'px', 'size' => 64 ),
				'selectors'  => array( '{{WRAPPER}} .touch-slider' => '--ts-arrow-size: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_responsive_control(
			'arrow_radius',
			array(
				'label'      => esc_html__( 'Arrow Radius', 'touch-fashion-slider-elementor-addon' ),
				'type'       => \Elementor\Controls_Manager::SLIDER,
				'size_units' => array( 'px', '%' ),
				'range'      => array(
					'px' => array( 'min' => 0, 'max' => 50 ),
					'%'  => array( 'min' => 0, 'max' => 50 ),
				),
				'default'    => array( 'unit' => 'px', 'size' => 0 ),
				'selectors'  => array( '{{WRAPPER}} .touch-slider' => '--ts-arrow-radius: {{SIZE}}{{UNIT}};' ),
			)
		);

		$this->add_control(
			'pagination_color',
			array(
				'label'     => esc_html__( 'Pagination Color', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => '#ffffff',
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-pagination-color: {{VALUE}};' ),
			)
		);

		$this->add_control(
			'pagination_inactive_color',
			array(
				'label'     => esc_html__( 'Inactive Pagination', 'touch-fashion-slider-elementor-addon' ),
				'type'      => \Elementor\Controls_Manager::COLOR,
				'default'   => 'rgba(255,255,255,.42)',
				'selectors' => array( '{{WRAPPER}} .touch-slider' => '--ts-pagination-inactive: {{VALUE}};' ),
			)
		);

		$this->end_controls_section();
	}

	/** Render widget. */
	protected function render() {
		$settings = $this->get_settings_for_display();
		$slides   = ! empty( $settings['slides'] ) && is_array( $settings['slides'] ) ? $settings['slides'] : array();

		if ( empty( $slides ) ) {
			return;
		}

		$template = $this->sanitize_template( isset( $settings['template'] ) ? $settings['template'] : 'legacy-split' );
		$title_tag = $this->sanitize_title_tag( isset( $settings['title_tag'] ) ? $settings['title_tag'] : 'h2' );
		$navigation = isset( $settings['navigation'] ) ? $settings['navigation'] : 'both';
		$show_arrows = in_array( $navigation, array( 'arrows', 'both' ), true );
		$show_pagination = in_array( $navigation, array( 'dots', 'both' ), true );

		$config = array(
			'effect'          => $this->sanitize_effect( isset( $settings['effect'] ) ? $settings['effect'] : 'slide' ),
			'direction'       => ( isset( $settings['direction'] ) && 'vertical' === $settings['direction'] ) ? 'vertical' : 'horizontal',
			'navigation'      => $navigation,
			'paginationType'  => $this->sanitize_pagination_type( isset( $settings['pagination_type'] ) ? $settings['pagination_type'] : 'bullets' ),
			'speed'           => max( 100, min( 5000, absint( isset( $settings['speed'] ) ? $settings['speed'] : 800 ) ) ),
			'forceMotion'     => ! isset( $settings['force_motion'] ) || 'yes' === $settings['force_motion'],
			'forceSlideTransition' => ! isset( $settings['force_slide_transition'] ) || 'yes' === $settings['force_slide_transition'],
			'contentAnimation' => ! isset( $settings['content_animation'] ) || 'yes' === $settings['content_animation'],
			'animationDuration' => max( 100, min( 3000, absint( isset( $settings['animation_duration'] ) ? $settings['animation_duration'] : 750 ) ) ),
			'animationStagger' => max( 0, min( 600, absint( isset( $settings['animation_stagger'] ) ? $settings['animation_stagger'] : 90 ) ) ),
			'imageMotion'     => ! isset( $settings['image_motion'] ) || 'yes' === $settings['image_motion'],
			'imageAnimationDuration' => max( 200, min( 6000, absint( isset( $settings['image_animation_duration'] ) ? $settings['image_animation_duration'] : 1400 ) ) ),
			'respectReducedMotion' => isset( $settings['respect_reduced_motion'] ) && 'yes' === $settings['respect_reduced_motion'],
			'loop'            => isset( $settings['loop'] ) && 'yes' === $settings['loop'],
			'autoplay'        => isset( $settings['autoplay'] ) && 'yes' === $settings['autoplay'],
			'autoplayDelay'   => max( 1000, min( 30000, absint( isset( $settings['autoplay_delay'] ) ? $settings['autoplay_delay'] : 5000 ) ) ),
			'pauseOnHover'    => isset( $settings['pause_on_hover'] ) && 'yes' === $settings['pause_on_hover'],
			'allowTouch'      => ! isset( $settings['allow_touch'] ) || 'yes' === $settings['allow_touch'],
			'grabCursor'      => ! isset( $settings['grab_cursor'] ) || 'yes' === $settings['grab_cursor'],
			'keyboard'        => ! isset( $settings['keyboard'] ) || 'yes' === $settings['keyboard'],
			'mousewheel'      => isset( $settings['mousewheel'] ) && 'yes' === $settings['mousewheel'],
			'template'        => $template,
		);

		$aria_label = ! empty( $settings['slider_aria_label'] ) ? sanitize_text_field( $settings['slider_aria_label'] ) : esc_html__( 'Featured content slider', 'touch-fashion-slider-elementor-addon' );
		?>
		<div
			class="touch-slider touch-slider--<?php echo esc_attr( $template ); ?>"
			data-touch-slider-settings="<?php echo esc_attr( wp_json_encode( $config ) ); ?>"
			role="region"
			aria-roledescription="carousel"
			aria-label="<?php echo esc_attr( $aria_label ); ?>"
		>
			<div class="swiper touch-slider__swiper">
				<div class="swiper-wrapper touch-slider__wrapper">
					<?php foreach ( $slides as $index => $slide ) : ?>
						<?php $this->render_slide( $slide, $index, $template, $title_tag ); ?>
					<?php endforeach; ?>
				</div>

				<?php if ( $show_pagination ) : ?>
					<div class="swiper-pagination touch-slider__pagination" aria-hidden="true"></div>
				<?php endif; ?>

				<?php if ( $show_arrows ) : ?>
					<div class="touch-slider__navigation">
						<button class="touch-slider__arrow touch-slider__prev" type="button" aria-label="<?php echo esc_attr__( 'Previous slide', 'touch-fashion-slider-elementor-addon' ); ?>">
							<span aria-hidden="true"></span>
						</button>
						<button class="touch-slider__arrow touch-slider__next" type="button" aria-label="<?php echo esc_attr__( 'Next slide', 'touch-fashion-slider-elementor-addon' ); ?>">
							<span aria-hidden="true"></span>
						</button>
					</div>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Render one slide.
	 *
	 * @param array  $slide     Slide settings.
	 * @param int    $index     Slide index.
	 * @param string $template Template key.
	 * @param string $title_tag Title tag.
	 */
	private function render_slide( array $slide, $index, $template, $title_tag ) {
		$accent = $this->safe_color( isset( $slide['accent_color'] ) ? $slide['accent_color'] : '#d9272e', '#d9272e' );
		$background = $this->safe_color( isset( $slide['background_color'] ) ? $slide['background_color'] : '#111318', '#111318' );
		$text_color = $this->safe_color( isset( $slide['text_color'] ) ? $slide['text_color'] : '#ffffff', '#ffffff' );
		$overlay = $this->safe_color( isset( $slide['overlay_color'] ) ? $slide['overlay_color'] : '#000000', '#000000' );
		$overlay_opacity = 0.35;
		if ( isset( $slide['overlay_opacity']['size'] ) ) {
			$overlay_opacity = max( 0, min( 1, (float) $slide['overlay_opacity']['size'] ) );
		}

		$style = sprintf(
			'--ts-slide-accent:%1$s;--ts-slide-bg:%2$s;--ts-slide-text:%3$s;--ts-slide-overlay:%4$s;--ts-slide-overlay-opacity:%5$s;',
			$accent,
			$background,
			$text_color,
			$overlay,
			$overlay_opacity
		);

		$slide_number = str_pad( (string) ( $index + 1 ), 2, '0', STR_PAD_LEFT );
		?>
		<div class="swiper-slide touch-slider__slide" style="<?php echo esc_attr( $style ); ?>" role="group" aria-label="<?php echo esc_attr( sprintf( /* translators: 1: current slide, 2: total is provided by Swiper dynamically. */ __( 'Slide %s', 'touch-fashion-slider-elementor-addon' ), $slide_number ) ); ?>">
			<?php
			switch ( $template ) {
				case 'legacy-cinematic':
					$this->render_media( $slide, $index, 'touch-slider__media touch-slider__media--cover' );
					$this->render_overlay();
					echo '<div class="touch-slider__legacy-cinematic-accent" aria-hidden="true"></div>';
					$this->render_slide_content( $slide, $index, $title_tag, $slide_number, 'touch-slider__content touch-slider__content--cinematic' );
					break;

				case 'editorial':
					echo '<div class="touch-slider__editorial-layout">';
					echo '<div class="touch-slider__editorial-copy">';
					$this->render_slide_content( $slide, $index, $title_tag, $slide_number, 'touch-slider__content touch-slider__content--editorial' );
					echo '</div>';
					$this->render_media( $slide, $index, 'touch-slider__media touch-slider__media--editorial' );
					echo '<div class="touch-slider__editorial-number" aria-hidden="true">' . esc_html( $slide_number ) . '</div>';
					echo '</div>';
					break;

				case 'showcase':
					$this->render_media( $slide, $index, 'touch-slider__media touch-slider__media--cover' );
					$this->render_overlay();
					echo '<div class="touch-slider__showcase-rail" aria-hidden="true"><span>' . esc_html( $slide_number ) . '</span></div>';
					$this->render_slide_content( $slide, $index, $title_tag, $slide_number, 'touch-slider__content touch-slider__content--showcase' );
					break;

				case 'glass':
					$this->render_media( $slide, $index, 'touch-slider__media touch-slider__media--cover' );
					$this->render_overlay();
					echo '<div class="touch-slider__glass-frame">';
					$this->render_slide_content( $slide, $index, $title_tag, $slide_number, 'touch-slider__content touch-slider__content--glass' );
					echo '</div>';
					break;

				case 'spotlight':
					echo '<div class="touch-slider__spotlight-layout">';
					echo '<div class="touch-slider__spotlight-media-frame">';
					$this->render_media( $slide, $index, 'touch-slider__media touch-slider__media--spotlight' );
					echo '</div>';
					echo '<div class="touch-slider__spotlight-copy">';
					$this->render_slide_content( $slide, $index, $title_tag, $slide_number, 'touch-slider__content touch-slider__content--spotlight' );
					echo '</div>';
					echo '<div class="touch-slider__spotlight-orbit" aria-hidden="true"></div>';
					echo '</div>';
					break;

				case 'legacy-split':
				default:
					$this->render_media( $slide, $index, 'touch-slider__media touch-slider__media--legacy-split' );
					echo '<div class="touch-slider__legacy-panel" aria-hidden="true"></div>';
					echo '<div class="touch-slider__legacy-icon" aria-hidden="true">';
					$this->render_icon( $slide );
					echo '</div>';
					$this->render_slide_content( $slide, $index, $title_tag, $slide_number, 'touch-slider__content touch-slider__content--legacy' );
					break;
			}
			?>
		</div>
		<?php
	}

	/** Render slide media. */
	private function render_media( array $slide, $index, $class ) {
		$image = isset( $slide['image'] ) && is_array( $slide['image'] ) ? $slide['image'] : array();
		$mobile = isset( $slide['mobile_image'] ) && is_array( $slide['mobile_image'] ) ? $slide['mobile_image'] : array();
		$desktop_url = $this->media_url( $image );
		$mobile_url  = $this->media_url( $mobile );
		$alt = $this->media_alt( $image );

		if ( empty( $desktop_url ) ) {
			$desktop_url = \Elementor\Utils::get_placeholder_image_src();
		}
		?>
		<div class="<?php echo esc_attr( $class ); ?>">
			<picture>
				<?php if ( ! empty( $mobile_url ) ) : ?>
					<source media="(max-width: 767px)" srcset="<?php echo esc_url( $mobile_url ); ?>">
				<?php endif; ?>
				<img
					class="touch-slider__image"
					src="<?php echo esc_url( $desktop_url ); ?>"
					alt="<?php echo esc_attr( $alt ); ?>"
					loading="<?php echo 0 === (int) $index ? 'eager' : 'lazy'; ?>"
					decoding="async"
					<?php if ( 0 === (int) $index ) : ?>fetchpriority="high"<?php endif; ?>
				>
			</picture>
		</div>
		<?php
	}

	/** Render overlay. */
	private function render_overlay() {
		echo '<div class="touch-slider__overlay" aria-hidden="true"></div>';
	}

	/** Render content. */
	private function render_slide_content( array $slide, $index, $title_tag, $slide_number, $classes ) {
		$eyebrow = isset( $slide['eyebrow'] ) ? $slide['eyebrow'] : '';
		$title = isset( $slide['title'] ) ? $slide['title'] : '';
		$description = isset( $slide['description'] ) ? $slide['description'] : '';
		?>
		<div class="<?php echo esc_attr( $classes ); ?>">
			<?php if ( '' !== trim( wp_strip_all_tags( $eyebrow ) ) ) : ?>
				<div class="touch-slider__eyebrow"><span><?php echo esc_html( $eyebrow ); ?></span></div>
			<?php endif; ?>

			<?php if ( '' !== trim( wp_strip_all_tags( $title ) ) ) : ?>
				<<?php echo tag_escape( $title_tag ); ?> class="touch-slider__title"><?php echo wp_kses_post( $title ); ?></<?php echo tag_escape( $title_tag ); ?>>
			<?php endif; ?>

			<?php if ( '' !== trim( wp_strip_all_tags( $description ) ) ) : ?>
				<div class="touch-slider__description"><?php echo wp_kses_post( nl2br( $description ) ); ?></div>
			<?php endif; ?>

			<?php $this->render_actions( $slide, $index ); ?>

			<div class="touch-slider__content-index" aria-hidden="true"><?php echo esc_html( $slide_number ); ?></div>
		</div>
		<?php
	}

	/** Render buttons. */
	private function render_actions( array $slide, $index ) {
		$primary_text = isset( $slide['button_text'] ) ? trim( (string) $slide['button_text'] ) : '';
		$secondary_text = isset( $slide['secondary_button_text'] ) ? trim( (string) $slide['secondary_button_text'] ) : '';

		if ( '' === $primary_text && '' === $secondary_text ) {
			return;
		}
		?>
		<div class="touch-slider__actions">
			<?php
			if ( '' !== $primary_text ) {
				$key = 'touch_primary_' . absint( $index );
				$this->add_render_attribute( $key, 'class', array( 'touch-slider__button', 'touch-slider__button--primary' ) );
				if ( ! empty( $slide['button_url'] ) && is_array( $slide['button_url'] ) ) {
					$this->add_link_attributes( $key, $slide['button_url'] );
				}
				?>
				<a <?php $this->print_render_attribute_string( $key ); ?>><?php echo esc_html( $primary_text ); ?><span aria-hidden="true">→</span></a>
				<?php
			}

			if ( '' !== $secondary_text ) {
				$key = 'touch_secondary_' . absint( $index );
				$this->add_render_attribute( $key, 'class', array( 'touch-slider__button', 'touch-slider__button--secondary' ) );
				if ( ! empty( $slide['secondary_button_url'] ) && is_array( $slide['secondary_button_url'] ) ) {
					$this->add_link_attributes( $key, $slide['secondary_button_url'] );
				}
				?>
				<a <?php $this->print_render_attribute_string( $key ); ?>><?php echo esc_html( $secondary_text ); ?></a>
				<?php
			}
			?>
		</div>
		<?php
	}

	/** Render decorative icon. */
	private function render_icon( array $slide ) {
		if ( empty( $slide['icon'] ) || ! is_array( $slide['icon'] ) || empty( $slide['icon']['value'] ) ) {
			echo '<span>✦</span>';
			return;
		}

		\Elementor\Icons_Manager::render_icon(
			$slide['icon'],
			array(
				'aria-hidden' => 'true',
			)
		);
	}

	/** Get media URL. */
	private function media_url( array $media ) {
		if ( ! empty( $media['id'] ) ) {
			$url = wp_get_attachment_image_url( absint( $media['id'] ), 'full' );
			if ( $url ) {
				return $url;
			}
		}

		return ! empty( $media['url'] ) ? esc_url_raw( $media['url'] ) : '';
	}

	/** Get media alt text. */
	private function media_alt( array $media ) {
		if ( ! empty( $media['id'] ) ) {
			$alt = get_post_meta( absint( $media['id'] ), '_wp_attachment_image_alt', true );
			if ( is_string( $alt ) && '' !== $alt ) {
				return $alt;
			}
		}

		return '';
	}

	/** Sanitize template key. */
	private function sanitize_template( $template ) {
		$allowed = array( 'legacy-split', 'legacy-cinematic', 'editorial', 'showcase', 'glass', 'spotlight' );
		return in_array( $template, $allowed, true ) ? $template : 'legacy-split';
	}

	/** Sanitize title tag. */
	private function sanitize_title_tag( $tag ) {
		$allowed = array( 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' );
		return in_array( $tag, $allowed, true ) ? $tag : 'h2';
	}

	/** Sanitize effect. */
	private function sanitize_effect( $effect ) {
		$allowed = array( 'slide', 'fade', 'cube', 'coverflow' );
		return in_array( $effect, $allowed, true ) ? $effect : 'slide';
	}

	/** Sanitize pagination type. */
	private function sanitize_pagination_type( $type ) {
		$allowed = array( 'bullets', 'fraction', 'progressbar' );
		return in_array( $type, $allowed, true ) ? $type : 'bullets';
	}

	/**
	 * Validate CSS colors conservatively.
	 *
	 * Accepts hex, rgb/rgba, hsl/hsla and named colors produced by Elementor.
	 */
	private function safe_color( $color, $fallback ) {
		$color = is_string( $color ) ? trim( $color ) : '';
		if ( '' === $color ) {
			return $fallback;
		}

		if ( preg_match( '/^#[0-9a-fA-F]{3,8}$/', $color ) ) {
			return $color;
		}
		if ( preg_match( '/^(rgba?|hsla?)\([0-9.,%\s+-]+\)$/i', $color ) ) {
			return $color;
		}
		if ( preg_match( '/^[a-zA-Z]+$/', $color ) ) {
			return $color;
		}

		return $fallback;
	}
}
