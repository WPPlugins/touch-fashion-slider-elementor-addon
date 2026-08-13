<?php
/**
 * Plugin Name:       Touch Slider Pro for Elementor
 * Description:       A premium, responsive slider for Elementor with multiple templates, advanced controls, and accessible navigation.
 * Version:           2.0.1
 * Author:            TechnoDigitz
 * Author URI:        https://codester.com/technodigitz?ref=technodigitz
 * Text Domain:       touch-fashion-slider
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Tested up to:      7.0
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Elementor tested up to: 4.2
 * Elementor Pro tested up to: 4.2
 * Update URI:        false
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 *
 * @package TouchSlider
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TFS_EL_VERSION', '2.0.1' );
define( 'TFS_EL_FILE', __FILE__ );
define( 'TFS_EL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TFS_EL_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'TFS_EL_DOMAIN', 'touch-fashion-slider' );

/**
 * Main plugin bootstrap.
 */
final class TFS_EL_Plugin {
	const MINIMUM_ELEMENTOR_VERSION = '3.16.0';
	const MINIMUM_PHP_VERSION       = '7.4';

	/** @var TFS_EL_Plugin|null */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return TFS_EL_Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Constructor.
	 */
	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'init' ) );
	}

	/**
	 * Initialize the add-on after plugins load.
	 *
	 * @return void
	 */
	public function init() {
		load_plugin_textdomain(
			TFS_EL_DOMAIN,
			false,
			dirname( plugin_basename( TFS_EL_FILE ) ) . '/languages'
		);

		if ( ! $this->is_compatible() ) {
			return;
		}

		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_assets' ), 5 );
		add_action( 'elementor/frontend/after_register_scripts', array( $this, 'register_assets' ) );
		add_action( 'elementor/frontend/after_register_styles', array( $this, 'register_assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( TFS_EL_FILE ), array( $this, 'action_links' ) );
	}

	/**
	 * Check runtime requirements.
	 *
	 * @return bool
	 */
	private function is_compatible() {
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_php' ) );
			return false;
		}

		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_missing_elementor' ) );
			return false;
		}

		if ( ! defined( 'ELEMENTOR_VERSION' ) || version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_elementor_version' ) );
			return false;
		}

		return true;
	}

	/**
	 * Register Elementor category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elements manager.
	 * @return void
	 */
	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			'touch-fashion-slider',
			array(
				'title' => esc_html__( 'Touch Fashion Slider', 'touch-fashion-slider' ),
				'icon'  => 'eicon-slider-push',
			)
		);
	}

	/**
	 * Register all widgets, including legacy widget IDs for backward compatibility.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Widgets manager.
	 * @return void
	 */
	public function register_widgets( $widgets_manager ) {
		require_once TFS_EL_PLUGIN_PATH . 'widgets/fashion-slider-pro-widget.php';
		require_once TFS_EL_PLUGIN_PATH . 'widgets/hero-slider-1-widget.php';
		require_once TFS_EL_PLUGIN_PATH . 'widgets/hero-slider-2-widget.php';

		$widgets_manager->register( new \TFS_Elementor\Fashion_Slider_Pro_Widget() );
		$widgets_manager->register( new \Elementor\Tfsel_Hero_Slider_1() );
		$widgets_manager->register( new \Elementor\Tfsel_Hero_Slider_2() );
	}

	/**
	 * Register assets. Widgets enqueue them only when rendered.
	 *
	 * @return void
	 */
	public function register_assets() {
		wp_register_style(
			'tfsel-slider',
			TFS_EL_PLUGIN_URL . 'assets/css/tfsel-slider.css',
			array(),
			TFS_EL_VERSION
		);

		wp_register_style(
			'tfsel-legacy-slider-1',
			TFS_EL_PLUGIN_URL . 'assets/css/hero-slider-1.css',
			array( 'tfsel-slider' ),
			TFS_EL_VERSION
		);

		wp_register_style(
			'tfsel-legacy-slider-2',
			TFS_EL_PLUGIN_URL . 'assets/css/hero-slider-2.css',
			array( 'tfsel-slider' ),
			TFS_EL_VERSION
		);

		wp_register_script(
			'tfsel-slider',
			TFS_EL_PLUGIN_URL . 'assets/js/tfsel-slider.js',
			array( 'jquery', 'elementor-frontend' ),
			TFS_EL_VERSION,
			true
		);
	}

	/**
	 * Add useful plugin action link.
	 *
	 * @param array $links Existing links.
	 * @return array
	 */
	public function action_links( $links ) {
		$edit_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'post-new.php?post_type=page' ) ),
			esc_html__( 'Create Slider Page', 'touch-fashion-slider' )
		);

		array_unshift( $links, $edit_link );
		return $links;
	}

	/** Admin notice: Elementor missing. */
	public function admin_notice_missing_elementor() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		$this->render_notice(
			esc_html__( 'Touch Fashion Slider Pro requires Elementor to be installed and activated.', 'touch-fashion-slider' )
		);
	}

	/** Admin notice: Elementor too old. */
	public function admin_notice_elementor_version() {
		$this->render_notice(
			sprintf(
				/* translators: %s: required Elementor version. */
				esc_html__( 'Touch Fashion Slider Pro requires Elementor version %s or newer.', 'touch-fashion-slider' ),
				esc_html( self::MINIMUM_ELEMENTOR_VERSION )
			)
		);
	}

	/** Admin notice: PHP too old. */
	public function admin_notice_php() {
		$this->render_notice(
			sprintf(
				/* translators: %s: required PHP version. */
				esc_html__( 'Touch Fashion Slider Pro requires PHP version %s or newer.', 'touch-fashion-slider' ),
				esc_html( self::MINIMUM_PHP_VERSION )
			)
		);
	}

	/**
	 * Render an admin error notice.
	 *
	 * @param string $message Notice text.
	 * @return void
	 */
	private function render_notice( $message ) {
		printf(
			'<div class="notice notice-error"><p><strong>%1$s</strong> %2$s</p></div>',
			esc_html__( 'Touch Fashion Slider Pro:', 'touch-fashion-slider' ),
			wp_kses_post( $message )
		);
	}
}

/**
 * Activation routine.
 *
 * @return void
 */
function tfsel_activate_plugin() {
	update_option( 'tfsel_version', TFS_EL_VERSION, false );
}
register_activation_hook( __FILE__, 'tfsel_activate_plugin' );

TFS_EL_Plugin::instance();
