<?php
namespace WPIntelligenceSuite\Includes\Pro\Multisite;

/**
 * Aggregates intelligence across the network.
 */
class NetworkIntelligence {

	/**
	 * Get network-wide risk score (Maximum of any site).
	 *
	 * @return int Max score.
	 */
	public static function get_network_risk_score() {
		$max_score = 0;
		$sites = get_sites( array( 'number' => 100 ) ); // Limit for performance in MVP

		foreach ( $sites as $site ) {
			$score = self::get_site_risk_score( $site->blog_id );
			if ( $score > $max_score ) {
				$max_score = $score;
			}
		}

		return $max_score;
	}

	/**
	 * Get list of at-risk sites.
	 *
	 * @return array List of sites with score > 20.
	 */
	public static function get_at_risk_sites() {
		$at_risk = array();
		$sites = get_sites( array( 'number' => 100 ) );

		foreach ( $sites as $site ) {
			$score = self::get_site_risk_score( $site->blog_id );
			if ( $score > 20 ) {
				$at_risk[] = array(
					'blog_id' => $site->blog_id,
					'domain'  => $site->domain,
					'path'    => $site->path,
					'score'   => $score,
					'level'   => self::get_level_label( $score ),
				);
			}
		}

		// Sort by score desc
		usort( $at_risk, function( $a, $b ) {
			return $b['score'] - $a['score'];
		} );

		return $at_risk;
	}

	/**
	 * Get risk score for a specific blog.
	 *
	 * @param int $blog_id Blog ID.
	 * @return int Score.
	 */
	private static function get_site_risk_score( $blog_id ) {
		// We pull from 'wpis_alert_state' option of that blog.
		// If the plugin is active there, it should have this option populated.
		// Use get_blog_option to avoid switching context if possible, 
		// but 'wpis_alert_state' is a serialized array usually.
		$state = get_blog_option( $blog_id, 'wpis_alert_state', array() );
		return isset( $state['score'] ) ? (int) $state['score'] : 0;
	}

	/**
	 * Get level label.
	 */
	private static function get_level_label( $score ) {
		if ( $score > 80 ) return 'Critical';
		if ( $score > 50 ) return 'Warning';
		return 'Normal';
	}
}
