<?php
/**
 * Plugin Name: OpenSlider
 * Description: Visual Swiper slider builder with responsive templates, motion controls and reusable shortcodes.
 * Plugin URI: https://wordpress.org/plugins/touch-fashion-slider-elementor-addon/
 * Version: 3.0.0
 * Author: Vynatics
 * Author URI: https://profiles.wordpress.org/vynatics/
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 * Text Domain: touch-fashion-slider-elementor-addon
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if (!defined('ABSPATH')) exit;
define('CSSL_VERSION','3.0.0');
define('CSSL_DIR',plugin_dir_path(__FILE__));
define('CSSL_URL',plugin_dir_url(__FILE__));
require_once CSSL_DIR.'includes/model.php';
require_once CSSL_DIR.'includes/render.php';
require_once CSSL_DIR.'includes/admin.php';
add_action('init',function(){
 register_post_type('cssl_slider',['label'=>'OpenSlider Sliders','public'=>false,'show_ui'=>false,'show_in_rest'=>false,'supports'=>['title'],'capabilities'=>array_fill_keys(['edit_post','read_post','delete_post','edit_posts','edit_others_posts','publish_posts','read_private_posts','delete_posts','delete_private_posts','delete_published_posts','delete_others_posts','edit_private_posts','edit_published_posts','create_posts'],'manage_options'),'map_meta_cap'=>false]);
 add_shortcode('corsys_slider','cssl_shortcode'); // Legacy alias for existing sites.
 add_shortcode('openslider','cssl_shortcode');
});
add_action('wp_enqueue_scripts','cssl_register_assets');
add_action('admin_enqueue_scripts','cssl_admin_assets');
add_action('admin_menu','cssl_admin_menu');
add_action('admin_post_cssl_save','cssl_save');
add_action('admin_post_cssl_action','cssl_action');
add_action('wp_ajax_cssl_preview','cssl_preview');
