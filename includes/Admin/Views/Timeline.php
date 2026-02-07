<?php
namespace WPIntelligenceSuite\Includes\Admin\Views;

/**
 * Renders the timeline view.
 */
class Timeline {

	/**
	 * Render page.
	 */
	public static function render() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'wpis_events';

		// Query change events (exclude performance stuff)
		$results = $wpdb->get_results( 
			"SELECT * FROM $table_name 
			 WHERE event_type NOT IN ('performance_stress') 
			 ORDER BY created_at DESC LIMIT 100" 
		);

		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">Change Timeline</h1>
			<p>Showing last 100 change events.</p>
			
			<table class="widefat striped">
				<thead>
					<tr>
						<th>Date</th>
						<th>Type</th>
						<th>Message</th>
						<th>User ID</th>
						<th>Severity</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( $results ) : ?>
						<?php foreach ( $results as $row ) : ?>
							<tr>
								<td><?php echo esc_html( $row->created_at ); ?></td>
								<td><strong><?php echo esc_html( $row->event_type ); ?></strong></td>
								<td><?php echo esc_html( $row->message ); ?></td>
								<td><?php echo esc_html( $row->user_id ); ?></td>
								<td>
									<span class="badge" style="background: #eee; padding: 3px 8px; border-radius: 3px;">
										<?php echo esc_html( $row->severity ); ?>
									</span>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr><td colspan="5">No events found.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
