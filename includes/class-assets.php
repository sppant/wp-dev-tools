<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Dev_Tools_Assets {


	/**
	 * Constructor
	 */
	public function __construct() {

		add_action(
			'admin_enqueue_scripts',
			array( $this, 'load_assets' )
		);

	}


	/**
	 * Load admin CSS
	 */
	public function load_assets( $hook ) {


		if ( $hook !== 'toplevel_page_wp-dev-tools' ) {
			return;
		}


		wp_enqueue_style(
			'wp-dev-tools-admin',
			WP_DEV_TOOLS_URL . 'assets/css/admin.css',
			array(),
			WP_DEV_TOOLS_VERSION
		);
        wp_enqueue_script(
            'wp-dev-tools-admin',
            WP_DEV_TOOLS_URL . 'assets/js/admin.js',
            array(),
            WP_DEV_TOOLS_VERSION,
            true
        );

	}

}