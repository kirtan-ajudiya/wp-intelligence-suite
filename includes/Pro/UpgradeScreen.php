<?php
namespace WPIntelligenceSuite\Includes\Pro;

/**
 * Handles the license activation screen.
 */
class UpgradeScreen {

	/**
	 * Render the page.
	 */
	public static function render() {
		// Handle Form Submission
		if ( isset( $_POST['wpis_license_key'], $_POST['wpis_activate_nonce'] ) ) {
			if ( wp_verify_nonce( $_POST['wpis_activate_nonce'], 'wpis_activate_license' ) ) {
				$key = sanitize_text_field( $_POST['wpis_license_key'] );
				LicenseManager::activate_license( $key );
			}
		}

		$status = LicenseManager::get_status();
		if ( is_multisite() ) {
			$license = get_site_option( 'wpis_pro_license', array() );
		} else {
			$license = get_option( 'wpis_pro_license', array() );
		}
		$key_val = isset( $license['key'] ) ? $license['key'] : '';

		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">WP Intelligence Suite Pro <?php echo is_network_admin() ? '(Network)' : ''; ?></h1>
			<hr class="wp-header-end">

			<div class="card" style="max-width: 600px; padding: 20px; margin-top: 20px;">
				<h2>License Activation</h2>
				
				<?php if ( 'valid' === $status ) : ?>
					<div class="notice notice-success inline"><p><strong>License Active</strong>. Pro features unlocked.</p></div>
				<?php elseif ( 'invalid' === $status ) : ?>
					<div class="notice notice-error inline"><p><strong>Invalid License</strong>. Please check your key.</p></div>
				<?php endif; ?>

				<form method="post" action="">
					<?php wp_nonce_field( 'wpis_activate_license', 'wpis_activate_nonce' ); ?>
					<table class="form-table">
						<tr>
							<th scope="row"><label for="wpis_license_key">License Key</label></th>
							<td>
								<input name="wpis_license_key" type="password" id="wpis_license_key" value="<?php echo esc_attr( $key_val ); ?>" class="regular-text" <?php disabled( 'valid', $status ); ?> />
								<p class="description">Enter your offline license key.</p>
							</td>
						</tr>
					</table>
					<?php if ( 'valid' !== $status ) : ?>
						<?php submit_button( 'Activate License' ); ?>
					<?php else : ?>
						<p><button type="submit" name="wpis_license_key" value="" class="button">Deactivate / Remove Key</button></p>
					<?php endif; ?>
				</form>
			</div>

			<div class="card" style="max-width: 600px; padding: 20px; margin-top: 20px;">
				<h2>Pro Features</h2>
				<ul>
					<li><?php echo FeatureGate::allows( 'advanced_alerts' ) ? '✅' : '🔒'; ?> Advanced Alerts</li>
					<li><?php echo FeatureGate::allows( 'webhooks' ) ? '✅' : '🔒'; ?> Webhooks</li>
					<li><?php echo FeatureGate::allows( 'multisite_aggregation' ) ? '✅' : '🔒'; ?> Multisite Aggregation</li>
				</ul>
				<?php if ( 'valid' !== $status ) : ?>
					<p><a href="#">Upgrade to Pro</a> to unlock.</p>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}
}
