<?php
namespace WPIntelligenceSuite\Includes;

/**
 * Fired during plugin activation.
 */
class Activator {

	/**
	 * Create custom database tables.
	 */
	public static function activate() {
		global $wpdb;

		$table_name      = $wpdb->prefix . 'wpis_events';
		$charset_collate = $wpdb->get_charset_collate();

		$sql = "CREATE TABLE $table_name (
			id bigint(20) NOT NULL AUTO_INCREMENT,
			event_type varchar(50) NOT NULL,
			message text NOT NULL,
			ip_address varchar(45) NOT NULL,
			user_id bigint(20) NOT NULL,
			severity tinyint(3) NOT NULL,
			context longtext,
			created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
			PRIMARY KEY  (id),
			KEY event_type (event_type),
			KEY severity (severity),
			KEY created_at (created_at)
		) $charset_collate;";

		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		dbDelta( $sql );

		Logger::log( 'plugin_activated', 'WP Intelligence Suite activated.', 1 );
	}
}
