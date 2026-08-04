<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


class WP_Dev_Tools_Admin_Bar {


	/**
	 * Constructor
	 */
	public function __construct() {

		add_action(
			'admin_bar_menu',
			array( $this, 'add_admin_bar_item' ),
			100
		);

	}


	/**
	 * Add admin bar item
	 */
	public function add_admin_bar_item( $admin_bar ) {


		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}


		global $wpdb;


		$load_time = timer_stop( 0, 3 );

		$queries = $wpdb->num_queries;


		$memory = size_format(
			memory_get_usage()
		);


		$template = $this->get_template();


		$post_info = $this->get_current_post();


		$title = sprintf(
			'⚡ WP Dev Tools | %ss | %s queries | %s',
			$load_time,
			$queries,
			$memory
		);


		$meta = sprintf(
			'%s | %s',
			$template,
			$post_info
		);


		$admin_bar->add_node(
			array(
				'id'     => 'wp-dev-tools-performance',
				'title' => $title,
				'href'   => admin_url(
					'admin.php?page=wp-dev-tools'
				),
				'meta'   => array(
					'class' => 'wp-dev-tools-bar-item',
				),
			)
		);

	}


	/**
	 * Get current template
	 */

    private function get_template() {

        if ( is_admin() ) {
            return 'Admin';
        }


        $template = get_page_template();

        if ( ! empty( $template ) ) {

            return basename( $template );

        }


        return 'Unknown template';

    }


	/**
	 * Get current post information
	 */
	private function get_current_post() {


		if ( ! is_singular() ) {
			return 'No single post';
		}


		global $post;


		if ( ! $post ) {
			return 'No post';
		}


		return 'Post #' . $post->ID;

	}

}