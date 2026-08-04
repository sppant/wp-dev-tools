<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Dev_Tools_Notices {


	/**
	 * Constructor
	 */
	public function __construct() {

		add_action(
			'admin_notices',
			array( $this, 'display_notice' )
		);

	}


	/**
	 * Display admin notices
	 */
	public function display_notice() {

		if ( ! isset( $_GET['page'] ) || $_GET['page'] !== 'wp-dev-tools' ) {
			return;
		}


		if ( ! isset( $_GET['message'] ) ) {
			return;
		}


		$message = sanitize_text_field( $_GET['message'] );


		switch ( $message ) {


			case 'cache-cleared':

				?>
				<div class="notice notice-success is-dismissible">
					<p>
						<strong>WP Dev Tools:</strong>
						Cache and transients cleared successfully.
					</p>
				</div>
				<?php

				break;


			case 'rewrites-flushed':

				?>
				<div class="notice notice-success is-dismissible">
					<p>
						<strong>WP Dev Tools:</strong>
						Rewrite rules flushed successfully.
					</p>
				</div>
				<?php

				break;

		}

	}

}