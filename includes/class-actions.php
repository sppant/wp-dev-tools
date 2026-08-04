<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Dev_Tools_Actions {


	/**
	 * Constructor
	 */
	public function __construct() {

		add_action( 'admin_post_wp_dev_tools_clear_cache', array( $this, 'clear_cache' ) );

		add_action( 'admin_post_wp_dev_tools_flush_rewrites', array( $this, 'flush_rewrites' ) );

	}


	/**
	 * Clear WordPress cache and transients
	 */
	public function clear_cache() {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized action.' );
		}


		global $wpdb;


		// Delete expired transients
		delete_expired_transients();


		// Delete all transients
		$wpdb->query(
			"DELETE FROM {$wpdb->options} 
			WHERE option_name LIKE '_transient_%'"
		);


		// Flush object cache if available
		wp_cache_flush();


		wp_safe_redirect(
			add_query_arg(
				'message',
				'cache-cleared',
				admin_url( 'admin.php?page=wp-dev-tools' )
			)
		);

		exit;

	}


	/**
	 * Flush rewrite rules
	 */
	public function flush_rewrites() {

		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Unauthorized action.' );
		}


		flush_rewrite_rules();


		wp_safe_redirect(
			add_query_arg(
				'message',
				'rewrites-flushed',
				admin_url( 'admin.php?page=wp-dev-tools' )
			)
		);

		exit;

	}

}