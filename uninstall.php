<?php
/**
 * Uninstall cleanup.
 *
 * @package TouchFashionSlider
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'tfsel_version' );
