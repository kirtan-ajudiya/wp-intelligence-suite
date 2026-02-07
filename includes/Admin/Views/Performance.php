<?php
namespace WPIntelligenceSuite\Includes\Admin\Views;

/**
 * Renders the performance signals view.
 */
class Performance {

	/**
	 * Render page.
	 */
	public static function render() {
		global $wpdb;
		$table_name = $wpdb->prefix . 'wpis_events';

		// Query performance events
		$results = $wpdb->get_results( 
			"SELECT * FROM $table_name 
			 WHERE event_type = 'performance_stress' 
			 ORDER BY created_at DESC LIMIT 100" 
		);

		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">Performance Signals</h1>
			<p>Showing last 100 performance alerts.</p>

			<table class="widefat striped">
				<thead>
					<tr>
						<th>Date</th>
						<th>Signal</th>
						<th>Message</th>
						<th>Context</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( $results ) : ?>
						<?php foreach ( $results as $row ) : ?>
							<?php 
							$context = json_decode( $row->context, true );
							$url = isset( $context['url'] ) ? $context['url'] : 'N/A';
							?>
							<tr>
								<td><?php echo esc_html( $row->created_at ); ?></td>
								<td><strong style="color: #d63638;"><?php echo esc_html( $row->event_type ); ?></strong></td>
								<td><?php echo esc_html( $row->message ); ?></td>
								<td>
									<code><?php echo esc_html( substr( $url, 0, 50 ) ); ?>...</code>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr><td colspan="4">No performance issues detected.</td></tr>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
		<?php
	}
}
