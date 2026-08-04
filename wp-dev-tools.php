<?php
/**
 * Plugin Name: WP Dev Tools
 * Plugin URI: https://webxdevelop.com/
 * Description: A lightweight WordPress developer utility plugin for faster workflows.
 * Version: 1.0.0
 * Author: WebXDevelop
 * Author URI: https://webxdevelop.com/
 * License: GPL-2.0+
 * Text Domain: wp-dev-tools
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Plugin constants
 */
define( 'WP_DEV_TOOLS_VERSION', '1.0.0' );
define( 'WP_DEV_TOOLS_PATH', plugin_dir_path( __FILE__ ) );
define( 'WP_DEV_TOOLS_URL', plugin_dir_url( __FILE__ ) );


/**
 * Initialize plugin
 */
function wp_dev_tools_init() {

	require_once WP_DEV_TOOLS_PATH . 'includes/class-system-info.php';
	require_once WP_DEV_TOOLS_PATH . 'includes/class-actions.php';
	require_once WP_DEV_TOOLS_PATH . 'includes/class-notices.php';
	require_once WP_DEV_TOOLS_PATH . 'includes/class-assets.php';
	require_once WP_DEV_TOOLS_PATH . 'includes/class-admin-bar.php';
    require_once WP_DEV_TOOLS_PATH . 'includes/class-debug.php';
    require_once WP_DEV_TOOLS_PATH . 'includes/class-diagnostics.php';
	require_once WP_DEV_TOOLS_PATH . 'includes/class-admin-page.php';
    


	new WP_Dev_Tools_Actions();

	new WP_Dev_Tools_Notices();

	new WP_Dev_Tools_Assets();

	new WP_Dev_Tools_Admin_Bar();

    new WP_Dev_Tools_Debug();

    new WP_Dev_Tools_Diagnostics();

	new WP_Dev_Tools_Admin_Page();

}

add_action( 'plugins_loaded', 'wp_dev_tools_init' );