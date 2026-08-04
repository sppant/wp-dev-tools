<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Dev_Tools_System_Info {


	/**
	 * Get WordPress version
	 */
	public function get_wp_version() {

		return get_bloginfo( 'version' );

	}


	/**
	 * Get PHP version
	 */
	public function get_php_version() {

		return PHP_VERSION;

	}


	/**
	 * Get active theme
	 */
	public function get_active_theme() {

		$theme = wp_get_theme();

		return $theme->get( 'Name' );

	}


	/**
	 * Get memory limit
	 */
	public function get_memory_limit() {

		return WP_MEMORY_LIMIT;

	}


	/**
	 * Get active plugins count
	 */
	public function get_active_plugins_count() {

		$plugins = get_option( 'active_plugins', array() );

		return count( $plugins );

	}


	/**
	 * Get debug status
	 */
	public function get_debug_status() {

		return defined( 'WP_DEBUG' ) && WP_DEBUG
			? 'Enabled'
			: 'Disabled';

	}


	/**
	 * Get server software
	 */
	public function get_server_software() {

		return isset( $_SERVER['SERVER_SOFTWARE'] )
			? sanitize_text_field( $_SERVER['SERVER_SOFTWARE'] )
			: 'Unknown';

	}


	/**
	 * Return all system information
	 */
	public function get_all_info() {

		return array(
			'WordPress Version' => $this->get_wp_version(),
			'PHP Version'       => $this->get_php_version(),
			'Active Theme'      => $this->get_active_theme(),
			'Memory Limit'      => $this->get_memory_limit(),
			'Active Plugins'    => $this->get_active_plugins_count(),
			'Debug Mode'        => $this->get_debug_status(),
			'Server'            => $this->get_server_software(),
		);

	}

}