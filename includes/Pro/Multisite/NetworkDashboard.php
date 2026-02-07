<?php
namespace WPIntelligenceSuite\Includes\Pro\Multisite;

/**
 * Renders the Network Admin Dashboard.
 */
class NetworkDashboard {

	/**
	 * Render the dashboard.
	 */
	public static function render() {
		$score   = NetworkIntelligence::get_network_risk_score();
		$at_risk = NetworkIntelligence::get_at_risk_sites();

		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">WP Intelligence Suite (Network)</h1>
			<hr class="wp-header-end">

			<div style="display: flex; gap: 20px; flex-wrap: wrap;">
				<!-- Network Risk Score -->
				<div class="card" style="flex: 1; min-width: 300px; text-align: center; padding: 40px;">
					<h2 class="title">Network Maximum Risk</h2>
					<div style="font-size: 80px; font-weight: bold;">
						<?php echo esc_html( $score ); ?>
					</div>
					<p class="description">Highest risk score across the network.</p>
				</div>
			</div>

			<h2>At-Risk Sites</h2>
			<?php if ( empty( $at_risk ) ) : ?>
				<div class="card" style="padding: 20px;">
					<p>No sites currently at risk.</p>
				</div>
			<?php else : ?>
				<table class="widefat striped">
					<thead>
						<tr>
							<th>Site</th>
							<th>Risk Score</th>
							<th>Level</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $at_risk as $site ) : ?>
							<tr>
								<td>
									<strong><?php echo esc_html( $site['domain'] . $site['path'] ); ?></strong>
								</td>
								<td><?php echo esc_html( $site['score'] ); ?></td>
								<td><?php echo esc_html( $site['level'] ); ?></td>
								<td>
									<a href="<?php echo esc_url( get_admin_url( $site['blog_id'], 'admin.php?page=wpis-dashboard' ) ); ?>" target="_blank">View Dashboard</a>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
		<?php
	}
}
