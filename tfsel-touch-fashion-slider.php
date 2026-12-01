<?php
/**
 * Plugin Name:       Touch Slider for Elementor
 * Description:       A flexible, touch-friendly slider widget for Elementor with multiple premium templates and advanced responsive controls.
 * Version:           2.0.4
 * Requires at least: 6.2
 * Requires PHP:      7.4
 * Requires Plugins:  elementor
 * Author:            TechnoDigitz
 * Author URI:        https://codester.com/technodigitz?ref=technodigitz
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       touch-fashion-slider-elementor-addon
 * Domain Path:       /languages
 * Elementor tested up to: 4.2
 * Elementor Pro tested up to: 4.2
 * Tested up to:      7.0.4
 *
 * @package TouchSliderForElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'TFS_EL_VERSION', '2.0.4' );
define( 'TFS_EL_PLUGIN_FILE', __FILE__ );
define( 'TFS_EL_PLUGIN_PATH', plugin_dir_path( __FILE__ ) );
define( 'TFS_EL_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'TFS_EL_PLUGIN_SLUG', 'touch-fashion-slider-elementor-addon' );

/**
 * Main plugin bootstrap.
 */
final class TFS_EL_Touch_Slider_Plugin {

	/** Minimum supported Elementor version. */
	const MINIMUM_ELEMENTOR_VERSION = '3.24.0';

	/** Minimum supported PHP version. */
	const MINIMUM_PHP_VERSION = '7.4';

	/** @var TFS_EL_Touch_Slider_Plugin|null */
	private static $instance = null;

	/**
	 * Get singleton instance.
	 *
	 * @return TFS_EL_Touch_Slider_Plugin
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
		add_action( 'plugins_loaded', array( $this, 'on_plugins_loaded' ), 20 );
	}

	/**
	 * Load translations and initialize when requirements are met.
	 */
	public function on_plugins_loaded() {
		load_plugin_textdomain(
			'touch-fashion-slider-elementor-addon',
			false,
			dirname( plugin_basename( TFS_EL_PLUGIN_FILE ) ) . '/languages'
		);

		if ( ! $this->is_compatible() ) {
			return;
		}

		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'admin_init', array( $this, 'maybe_run_upgrade' ) );
	}

	/**
	 * Check plugin requirements.
	 *
	 * @return bool
	 */
	private function is_compatible() {
		if ( version_compare( PHP_VERSION, self::MINIMUM_PHP_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_minimum_php' ) );
			return false;
		}

		if ( ! did_action( 'elementor/loaded' ) || ! defined( 'ELEMENTOR_VERSION' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_missing_elementor' ) );
			return false;
		}

		if ( version_compare( ELEMENTOR_VERSION, self::MINIMUM_ELEMENTOR_VERSION, '<' ) ) {
			add_action( 'admin_notices', array( $this, 'admin_notice_minimum_elementor' ) );
			return false;
		}

		return true;
	}

	/**
	 * Register Elementor widget category.
	 *
	 * @param \Elementor\Elements_Manager $elements_manager Elementor elements manager.
	 */
	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			'touch-slider',
			array(
				'title' => esc_html__( 'Touch Slider', 'touch-fashion-slider-elementor-addon' ),
				'icon'  => 'eicon-slider-push',
			)
		);
	}

	/**
	 * Register the single Elementor widget.
	 *
	 * @param \Elementor\Widgets_Manager $widgets_manager Elementor widgets manager.
	 */
	public function register_widgets( $widgets_manager ) {
		require_once TFS_EL_PLUGIN_PATH . 'widgets/class-touch-slider-widget.php';
		$widgets_manager->register( new \TFS_EL_Touch_Slider_Widget() );
	}

	/**
	 * Run one-time migration for legacy widget instances.
	 */
	public function maybe_run_upgrade() {
		$stored_version = get_option( 'tfsel_plugin_version', '1.0.0' );

		if ( version_compare( $stored_version, TFS_EL_VERSION, '>=' ) ) {
			return;
		}

		require_once TFS_EL_PLUGIN_PATH . 'includes/class-tfsel-upgrader.php';
		TFS_EL_Upgrader::migrate_legacy_elementor_data();
		update_option( 'tfsel_plugin_version', TFS_EL_VERSION, false );
	}

	/** Missing Elementor notice. */
	public function admin_notice_missing_elementor() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		?>
		<div class="notice notice-error">
			<p>
				<?php
			printf(
				/* translators: %s: plugin name. */
				esc_html__( '%s requires Elementor to be installed and activated.', 'touch-fashion-slider-elementor-addon' ),
				'<strong>' . esc_html__( 'Touch Slider for Elementor', 'touch-fashion-slider-elementor-addon' ) . '</strong>'
			);
			?>
			</p>
		</div>
		<?php
	}

	/** Minimum Elementor notice. */
	public function admin_notice_minimum_elementor() {
		if ( ! current_user_can( 'update_plugins' ) ) {
			return;
		}
		?>
		<div class="notice notice-error">
			<p>
				<?php
			printf(
				/* translators: 1: plugin name, 2: required Elementor version. */
				esc_html__( '%1$s requires Elementor version %2$s or newer.', 'touch-fashion-slider-elementor-addon' ),
				'<strong>' . esc_html__( 'Touch Slider for Elementor', 'touch-fashion-slider-elementor-addon' ) . '</strong>',
				esc_html( self::MINIMUM_ELEMENTOR_VERSION )
			);
			?>
			</p>
		</div>
		<?php
	}

	/** Minimum PHP notice. */
	public function admin_notice_minimum_php() {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		?>
		<div class="notice notice-error">
			<p>
				<?php
			printf(
				/* translators: 1: plugin name, 2: required PHP version. */
				esc_html__( '%1$s requires PHP version %2$s or newer.', 'touch-fashion-slider-elementor-addon' ),
				'<strong>' . esc_html__( 'Touch Slider for Elementor', 'touch-fashion-slider-elementor-addon' ) . '</strong>',
				esc_html( self::MINIMUM_PHP_VERSION )
			);
			?>
			</p>
		</div>
		<?php
	}
}

TFS_EL_Touch_Slider_Plugin::instance();
