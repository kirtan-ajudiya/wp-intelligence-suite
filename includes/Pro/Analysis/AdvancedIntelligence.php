<?php
namespace WPIntelligenceSuite\Includes\Pro\Analysis;

use WPIntelligenceSuite\Includes\Intelligence\RiskCalculator;

/**
 * Advanced analysis engine for Pro users.
 */
class AdvancedIntelligence {

	/**
	 * Get daily risk trend.
	 *
	 * @param int $days Number of days to look back.
	 * @return array Daily data [date, score, spike].
	 */
	public static function get_daily_trends( $days = 7 ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'wpis_events';
		$trends = array();

		for ( $i = 0; $i < $days; $i++ ) {
			$date_str = date( 'Y-m-d', strtotime( "-$i days" ) ); // e.g. "2023-10-27"
			
			// For each day, we want the risk score "as of end of that day"
			// Which is based on events from (Date - 24h) to (Date end).
			// Basically, simulating the "24h rolling window" ending at 23:59:59 of that day.
			
			$end_time   = $date_str . ' 23:59:59';
			$start_time = date( 'Y-m-d H:i:s', strtotime( "$end_time -24 hours" ) );

			// Query events
			$events = $wpdb->get_results( $wpdb->prepare(
				"SELECT * FROM $table_name WHERE created_at BETWEEN %s AND %s",
				$start_time,
				$end_time
			) );

			$score = RiskCalculator::calculate_score_from_events( $events );
			
			$trends[ $date_str ] = array(
				'date'  => $date_str,
				'score' => $score,
				'spike' => false,
			);
		}

		// Reverse to chronological order for analysis
		$trends = array_reverse( $trends );

		// Detect Spikes
		$prev_score = 0;
		foreach ( $trends as $date => &$data ) {
			// Threshold: Increase of 20 points
			if ( $data['score'] >= ( $prev_score + 20 ) && $data['score'] > 0 ) {
				$data['spike'] = true;
			}
			$prev_score = $data['score'];
		}

		return $trends;
	}

	/**
	 * Get events contributing to a spike.
	 *
	 * @param string $date_str Date string (Y-m-d).
	 * @return array List of significant events.
	 */
	public static function get_correlations( $date_str ) {
		global $wpdb;
		$table_name = $wpdb->prefix . 'wpis_events';

		$end_time   = $date_str . ' 23:59:59';
		$start_time = date( 'Y-m-d H:i:s', strtotime( "$end_time -24 hours" ) );

		// Get all events for that window
		$events = $wpdb->get_results( $wpdb->prepare(
			"SELECT * FROM $table_name WHERE created_at BETWEEN %s AND %s ORDER BY created_at DESC",
			$start_time,
			$end_time
		) );

		return $events;
	}
}
