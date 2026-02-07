<?php
namespace WPIntelligenceSuite\Includes\Pro\Views;

use WPIntelligenceSuite\Includes\Pro\Analysis\AdvancedIntelligence;

/**
 * Renders the Insights page.
 */
class Insights {

	/**
	 * Render the page.
	 */
	public static function render() {
		$trends = AdvancedIntelligence::get_daily_trends( 7 ); // 7 days default
		$spikes = array_filter( $trends, function( $d ) { return $d['spike']; } );
		
		// If there are spikes, pick the latest one for correlation
		$latest_spike = end( $spikes );
		$correlations = $latest_spike ? AdvancedIntelligence::get_correlations( $latest_spike['date'] ) : array();

		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">Advanced Insights (Pro)</h1>
			<hr class="wp-header-end">

			<div style="display: flex; gap: 20px; flex-wrap: wrap;">
				
				<!-- Trend Analysis -->
				<div class="card" style="flex: 1; min-width: 400px; padding: 20px;">
					<h2>7-Day Risk Trend</h2>
					<table class="widefat striped">
						<thead>
							<tr>
								<th>Date</th>
								<th>Risk Score</th>
								<th>Status</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ( array_reverse( $trends ) as $day ) : ?>
								<tr class="<?php echo $day['spike'] ? 'active' : ''; ?>">
									<td><?php echo esc_html( $day['date'] ); ?></td>
									<td>
										<strong><?php echo esc_html( $day['score'] ); ?></strong>
									</td>
									<td>
										<?php if ( $day['spike'] ) : ?>
											<span class="dashicons dashicons-warning" style="color: #d63638;"></span> Spike Detected
										<?php else : ?>
											<span style="color: #999;">-</span>
										<?php endif; ?>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<!-- Causal Correlation -->
				<div class="card" style="flex: 1; min-width: 400px; padding: 20px;">
					<h2>Causal Correlation</h2>
					<?php if ( $latest_spike ) : ?>
						<p><strong>Spike Detected on <?php echo esc_html( $latest_spike['date'] ); ?></strong></p>
						<p>The following events contributed to this risk spike:</p>
						
						<ul style="list-style: disc; padding-left: 20px;">
							<?php foreach ( $correlations as $event ) : ?>
								<li>
									<strong><?php echo esc_html( $event->event_type ); ?></strong>
									<br>
									<span class="description"><?php echo esc_html( $event->message ); ?></span>
									<br>
									<small style="color: #666;"><?php echo esc_html( $event->created_at ); ?></small>
								</li>
							<?php endforeach; ?>
						</ul>

					<?php else : ?>
						<p>No significant spikes detected in the last 7 days.</p>
					<?php endif; ?>
				</div>

			</div>
		</div>
		<?php
	}
}
