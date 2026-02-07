<?php
namespace WPIntelligenceSuite\Includes\Admin\Views;

use WPIntelligenceSuite\Includes\Intelligence\RiskCalculator;

/**
 * Renders the dashboard view.
 */
class Dashboard {

	/**
	 * Render page.
	 */
	public static function render() {
		$score = RiskCalculator::get_score();
		
		global $wpdb;
		$table_name = $wpdb->prefix . 'wpis_events';
		
		// Get recent 5 events
		$recent_events = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY created_at DESC LIMIT 5" );
		
		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">WP Intelligence Suite</h1>
			<hr class="wp-header-end">

			<div style="display: flex; gap: 20px; flex-wrap: wrap;">
				<!-- Risk Score Card -->
				<div class="card" style="flex: 1; min-width: 300px; text-align: center; padding: 40px;">
					<h2 class="title">Current Risk Score</h2>
					<div style="font-size: 80px; font-weight: bold;">
						<?php echo esc_html( $score ); ?>
					</div>
					<p class="description">Based on events in the last 24 hours.</p>
				</div>

				<!-- Snapshot Card -->
				<div class="card" style="flex: 2; min-width: 300px;">
					<h2 class="title">Recent Activity</h2>
					<?php if ( $recent_events ) : ?>
						<table class="widefat striped">
							<thead>
								<tr>
									<th>Time</th>
									<th>Event</th>
									<th>Severity</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $recent_events as $event ) : ?>
									<tr>
										<td><?php echo esc_html( $event->created_at ); ?></td>
										<td><?php echo esc_html( $event->event_type ); ?></td>
										<td><?php echo esc_html( $event->severity ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php else : ?>
						<p>No recent activity.</p>
					<?php endif; ?>
					<br>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=wpis-timeline' ) ); ?>" class="button">View All Changes</a>
				</div>
			</div>
		</div>
		<?php
	}
}
