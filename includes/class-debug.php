<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


class WP_Dev_Tools_Debug {


	/**
	 * Get debug status
	 */
	public function is_debug_enabled() {

		return defined( 'WP_DEBUG' ) && WP_DEBUG;

	}


	/**
	 * Get debug log status
	 */
	public function is_log_enabled() {

		return defined( 'WP_DEBUG_LOG' ) && WP_DEBUG_LOG;

	}


	/**
	 * Get debug display status
	 */
	public function is_display_enabled() {

		return defined( 'WP_DEBUG_DISPLAY' ) && WP_DEBUG_DISPLAY;

	}


	/**
	 * Get configuration snippet
	 */
	public function get_debug_snippet() {

        return 
        "define( 'WP_DEBUG', true );\n"
        . "define( 'WP_DEBUG_LOG', true );\n"
        . "define( 'WP_DEBUG_DISPLAY', false );";

	}


	/**
	 * Get all debug information
	 */
	public function get_info() {

		return array(

			'WP_DEBUG' => $this->is_debug_enabled()
				? 'Enabled'
				: 'Disabled',

			'WP_DEBUG_LOG' => $this->is_log_enabled()
				? 'Enabled'
				: 'Disabled',

			'WP_DEBUG_DISPLAY' => $this->is_display_enabled()
				? 'Enabled'
				: 'Disabled',

		);

	}

}