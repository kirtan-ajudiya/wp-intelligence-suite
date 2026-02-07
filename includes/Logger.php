<?php
namespace WPIntelligenceSuite\Includes;

/**
 * Handles logging events to the database.
 */
class Logger {

	/**
	 * Log an event to the database.
	 *
	 * @param string $event_type The type of event (e.g., 'plugin_activated', 'option_updated').
	 * @param string $message    The human-readable message.
	 * @param int    $severity   Severity level (1-10).
	 * @param array  $context    Additional context data.
	 * @return int|false The ID of the inserted row or false on error.
	 */
	public static function log( $event_type, $message, $severity = 1, $context = array() ) {
		global $wpdb;

		// Short-circuit if logging is disabled (placeholder for future setting).
		// if ( ! self::is_logging_enabled() ) { return false; }

		$table_name = $wpdb->prefix . 'wpis_events';

		$data = array(
			'event_type' => sanitize_text_field( $event_type ),
			'message'    => sanitize_textarea_field( $message ),
			'ip_address' => isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( $_SERVER['REMOTE_ADDR'] ) : '0.0.0.0',
			'user_id'    => get_current_user_id(),
			'severity'   => absint( $severity ),
			'context'    => wp_json_encode( $context ),
			'created_at' => current_time( 'mysql' ),
		);

		$format = array(
			'%s', // event_type
			'%s', // message
			'%s', // ip_address
			'%d', // user_id
			'%d', // severity
			'%s', // context
			'%s', // created_at
		);

		$result = $wpdb->insert( $table_name, $data, $format );

		if ( $result ) {
			return $wpdb->insert_id;
		}

		return false;
	}
}
