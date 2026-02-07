<?php
namespace WPIntelligenceSuite\Includes\Intelligence;

/**
 * Calculates risk score based on events.
 */
class RiskCalculator {

	/**
	 * Get the current risk score (0-100).
	 *
	 * @return int Risk score.
	 */
	public static function get_score() {
		global $wpdb;

		$table_name = $wpdb->prefix . 'wpis_events';
		$time_limit = date( 'Y-m-d H:i:s', strtotime( '-24 hours' ) );

		// Get all event rows first
		$events = $wpdb->get_results( 
			$wpdb->prepare( 
				"SELECT event_type FROM $table_name WHERE created_at > %s", 
				$time_limit 
			) 
		);

		return self::calculate_score_from_events( $events );
	}

	/**
	 * Calculate score from a given set of events.
	 *
	 * @param array $events List of event objects (must have event_type).
	 * @return int Score (0-100).
	 */
	public static function calculate_score_from_events( $events ) {
		// Weights
		$weights = array(
			'plugin_activated'   => 2,
			'plugin_deactivated' => 2,
			'theme_switched'     => 3,
			'option_updated'     => 5,
			'performance_stress' => 1,
		);

		$score = 0;
		if ( $events ) {
			foreach ( $events as $event ) {
				$weight = isset( $weights[ $event->event_type ] ) ? $weights[ $event->event_type ] : 1;
				$score += $weight;
			}
		}

		return min( 100, $score );
	}
}
