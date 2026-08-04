<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WP_Dev_Tools_Admin_Page {


	/**
	 * System info instance
	 */
	private $system_info;
    private $debug;
    private $diagnostics;


	/**
	 * Constructor
	 */
public function __construct() {

	$this->system_info = new WP_Dev_Tools_System_Info();

	$this->debug = new WP_Dev_Tools_Debug();

    $this->diagnostics = new WP_Dev_Tools_Diagnostics();

	add_action(
		'admin_menu',
		array( $this, 'add_admin_menu' )
	);

}


	/**
	 * Add admin menu
	 */
	public function add_admin_menu() {

		add_menu_page(
			'WP Dev Tools',
			'WP Dev Tools',
			'manage_options',
			'wp-dev-tools',
			array( $this, 'render_page' ),
			'dashicons-admin-tools',
			80
		);

	}


	/**
	 * Render dashboard
	 */
	public function render_page() {

		$info = $this->system_info->get_all_info();
        $debug_info = $this->debug->get_info();
        $diagnostics = $this->diagnostics->get_all_info();

		?>

		<div class="wrap">

			<h1>WP Dev Tools</h1>

			<p>
				A lightweight WordPress developer utility toolkit.
			</p>


			<div class="wp-dev-tools-grid">


				<div class="wp-dev-tools-card">

					<h2>
						Environment
					</h2>

				<div class="wp-dev-tools-report">

                <table class="widefat striped">

						<tbody>

							<?php foreach ( $info as $label => $value ) : ?>

								<tr>

									<td>
										<strong>
											<?php echo esc_html( $label ); ?>
										</strong>
									</td>

									<td>
										<?php echo esc_html( $value ); ?>
									</td>

								</tr>

							<?php endforeach; ?>

						</tbody>

					</table>
                    </div>
                    <button 
                        id="wp-dev-tools-copy-report"
                        class="button button-primary"
                    >
                        Copy System Report
                    </button>

				</div>


				<div class="wp-dev-tools-card">

					<h2>
						Quick Actions
					</h2>

					<p>
						Developer shortcuts will be added here.
					</p>

                    <a 
                        class="button button-primary"
                        href="<?php echo esc_url( admin_url( 'admin-post.php?action=wp_dev_tools_clear_cache' ) ); ?>"
                    >
                        Clear Cache
                    </a>


                    <a 
                        class="button"
                        href="<?php echo esc_url( admin_url( 'admin-post.php?action=wp_dev_tools_flush_rewrites' ) ); ?>"
                    >
                        Flush Rewrite Rules
                    </a>
				</div>


			</div>
            <div class="wp-dev-tools-card">

	<h2>
		Debug
	</h2>


	<table class="widefat striped">

		<tbody>

			<?php foreach ( $debug_info as $label => $value ) : ?>

				<tr>

					<td>
						<strong>
							<?php echo esc_html( $label ); ?>
						</strong>
					</td>

					<td>
						<?php echo esc_html( $value ); ?>
					</td>

				</tr>

			<?php endforeach; ?>

		</tbody>

	</table>


<h3>
	Debug Configuration
</h3>


<button 
	type="button"
	class="button button-primary"
	id="wp-dev-tools-copy-debug"
	data-debug="<?php echo esc_attr( $this->debug->get_debug_snippet() ); ?>"
>
	Copy Debug Configuration
</button>


</div>

<div class="wp-dev-tools-card">

<h2>
	Diagnostics
</h2>

<h3>
	Theme
</h3>

<table class="widefat striped">

<tbody>

<?php foreach ( $diagnostics['Theme'] as $label => $value ) : ?>

<tr>
<td>
<strong><?php echo esc_html( $label ); ?></strong>
</td>

<td>
<?php echo esc_html( $value ); ?>
</td>
</tr>

<?php endforeach; ?>

</tbody>

</table>


<h3>
	Plugins
</h3>

<table class="widefat striped">

<tbody>

<?php foreach ( $diagnostics['Plugins'] as $label => $value ) : ?>

<tr>
<td>
<strong><?php echo esc_html( $label ); ?></strong>
</td>

<td>
<?php echo esc_html( $value ); ?></td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>


		</div>

		<?php

	}

}