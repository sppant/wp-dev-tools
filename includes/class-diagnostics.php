<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


class WP_Dev_Tools_Diagnostics {


	/**
	 * Get theme information
	 */
	public function get_theme_info() {

		$theme = wp_get_theme();

		return array(
			'Name'    => $theme->get( 'Name' ),
			'Version' => $theme->get( 'Version' ),
			'Parent'  => $theme->parent()
				? $theme->parent()->get( 'Name' )
				: 'None',
		);

	}


	/**
	 * Get plugin information
	 */
	public function get_plugin_info() {

		$plugins = get_plugins();

		$active_plugins = get_option(
			'active_plugins',
			array()
		);


		return array(
			'Total Plugins'   => count( $plugins ),
			'Active Plugins'  => count( $active_plugins ),
			'Updates Available'=> $this->get_update_count(),
		);

	}


	/**
	 * Count available updates
	 */
	private function get_update_count() {

		$updates = get_site_transient(
			'update_plugins'
		);


		if ( empty( $updates->response ) ) {
			return 0;
		}


		return count(
			$updates->response
		);

	}


	/**
	 * Get everything
	 */
	public function get_all_info() {

		return array(
			'Theme'   => $this->get_theme_info(),
			'Plugins' => $this->get_plugin_info(),
		);

	}

}