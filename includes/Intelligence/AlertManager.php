<?php
namespace WPIntelligenceSuite\Includes\Intelligence;

use WPIntelligenceSuite\Includes\Logger;

/**
 * Manages risk alerts.
 */
class AlertManager {

	/**
	 * Run the alert manager.
	 */
	public function run() {
		// Run on shutdown to include frontend requests, limited to once per hour.
		add_action( 'shutdown', array( $this, 'check_risk_thresholds' ) );
	}

	/**
	 * Check if risk score exceeds thresholds.
	 */
	public function check_risk_thresholds() {
		// Rate limiter: Check once per hour
		if ( get_transient( 'wpis_alert_check_lock' ) ) {
			return;
		}
		set_transient( 'wpis_alert_check_lock', true, HOUR_IN_SECONDS );

		$score = RiskCalculator::get_score();
		$state = get_option( 'wpis_alert_state', array() );
		
		// Default State
		// $state = [ 'score' => 0, 'level' => 'normal', 'timestamp' => 0 ]

		$current_level = 'normal';
		if ( $score > 80 ) {
			$current_level = 'critical';
		} elseif ( $score > 50 ) {
			$current_level = 'warning';
		}

		// If normal, just reset state (conceptually, or just update score)
		if ( 'normal' === $current_level ) {
			update_option( 'wpis_alert_state', array(
				'score'     => $score,
				'level'     => 'normal',
				'timestamp' => time(),
			) );
			return;
		}

		// Determine if we need to alert
		$should_alert = false;
		$last_level   = isset( $state['level'] ) ? $state['level'] : 'normal';
		$last_time    = isset( $state['timestamp'] ) ? $state['timestamp'] : 0;

		// 1. Level Increased (e.g. Warning -> Critical, Normal -> Warning)
		if ( $this->get_level_severity( $current_level ) > $this->get_level_severity( $last_level ) ) {
			$should_alert = true;
		}
		// 2. Same Level but > 24 hours passed (Reminder)
		elseif ( $current_level === $last_level && ( time() - $last_time ) > DAY_IN_SECONDS ) {
			$should_alert = true;
		}

		if ( $should_alert ) {
			$this->send_alert_email( $score, $current_level );
			
			// Update state
			update_option( 'wpis_alert_state', array(
				'score'     => $score,
				'level'     => $current_level,
				'timestamp' => time(),
			) );
		}
	}

	/**
	 * Helper to rank levels.
	 *
	 * @param string $level Level name.
	 * @return int Severity rank.
	 */
	private function get_level_severity( $level ) {
		switch ( $level ) {
			case 'critical':
				return 3;
			case 'warning':
				return 2;
			default:
				return 1;
		}
	}

	/**
	 * Send alert email.
	 *
	 * @param int    $score Current score.
	 * @param string $level Current level.
	 */
	private function send_alert_email( $score, $level ) {
		if ( is_multisite() ) {
			$to = get_site_option( 'admin_email' );
			$site_url = get_site_url();
			$subject_prefix = "[WP Intel Network] [$site_url]";
		} else {
			$to = get_option( 'admin_email' );
			$subject_prefix = '[WP Intelligence]';
		}

		$subject = sprintf( '%s %s Risk Alert: Score %d', $subject_prefix, ucfirst( $level ), $score );
		$message = sprintf(
			"WP Intelligence Suite has detected a high risk level on a site.\n\n" .
			"Site: %s\n" .
			"Current Risk Score: %d\n" .
			"Risk Level: %s\n\n" .
			"Please check the dashboard for recent suspicious activity:\n%s\n\n" .
			"Context: Score is calculated based on risky changes and performance stress in the last 24 hours.",
			is_multisite() ? get_site_url() : 'This Site',
			$score,
			strtoupper( $level ),
			admin_url( 'admin.php?page=wpis-dashboard' )
		);

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

		wp_mail( $to, $subject, $message, $headers );

		// Log that we sent an alert (internal log)
		// Map level to log severity: Warning -> 4, Critical -> 5
		$log_severity = ( 'critical' === $level ) ? 5 : 4;
		
		Logger::log( 'alert_sent', "Email alert sent to $to. Score: $score ($level).", $log_severity );
	}
}
