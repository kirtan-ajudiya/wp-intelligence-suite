<?php
/**
 * Plugin Name:       WP Intelligence Suite
 * Plugin URI:        https://example.com/wp-intelligence-suite
 * Description:       Prevention & intelligence plugin to observe risky changes, measure performance impact, calculate risk scores, and alert admins.
 * Version:           1.0.0
 * Author:            WP Intelligence Suite Team
 * Author URI:        https://example.com
 * Text Domain:       wp-intelligence-suite
 * Domain Path:       /languages
 * Requires at least: 6.0
 * Requires PHP:      7.4
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Define Constants
define( 'WP_INTELLIGENCE_SUITE_VERSION', '1.0.0' );
define( 'WP_INTELLIGENCE_SUITE_PATH', plugin_dir_path( __FILE__ ) );
define( 'WP_INTELLIGENCE_SUITE_URL', plugin_dir_url( __FILE__ ) );

// Require Autoloader
require_once WP_INTELLIGENCE_SUITE_PATH . 'includes/Autoloader.php';

// Initialize Autoloader
\WPIntelligenceSuite\Includes\Autoloader::register();

/**
 * The code that runs during plugin activation.
 */
function activate_wp_intelligence_suite() {
	\WPIntelligenceSuite\Includes\Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_wp_intelligence_suite() {
	// Deactivation logic here if needed
}

register_activation_hook( __FILE__, 'activate_wp_intelligence_suite' );
register_deactivation_hook( __FILE__, 'deactivate_wp_intelligence_suite' );

/**
 * Begins execution of the plugin.
 */
function run_wp_intelligence_suite() {
	$plugin = new \WPIntelligenceSuite\Includes\EventManager();
	$plugin->run();
}

run_wp_intelligence_suite();
