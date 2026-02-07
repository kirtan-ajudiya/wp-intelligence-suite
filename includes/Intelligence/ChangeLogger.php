<?php
namespace WPIntelligenceSuite\Includes\Intelligence;

use WPIntelligenceSuite\Includes\Logger;

/**
 * Logs significant changes in the WordPress install.
 */
class ChangeLogger {

	/**
	 * Register hooks.
	 */
	public function run() {
		// Plugins
		add_action( 'activated_plugin', array( $this, 'log_plugin_activation' ), 10, 2 );
		add_action( 'deactivated_plugin', array( $this, 'log_plugin_deactivation' ), 10, 2 );

		// Themes
		add_action( 'switch_theme', array( $this, 'log_theme_switch' ), 10, 3 );

		// Options
		$critical_options = array( 
			'siteurl', 
			'home', 
			'active_plugins', 
			'template', 
			'stylesheet', 
			'permalink_structure' 
		);
		foreach ( $critical_options as $option ) {
			add_action( "update_option_{$option}", array( $this, 'log_option_update' ), 10, 3 );
		}
	}

	/**
	 * Log plugin activation.
	 *
	 * @param string $plugin       Path to the plugin file relative to the plugins directory.
	 * @param bool   $network_wide Whether to enable the plugin for all sites in the network.
	 */
	public function log_plugin_activation( $plugin, $network_wide ) {
		Logger::log(
			'plugin_activated',
			sprintf( 'Plugin activated: %s', $plugin ),
			5,
			array( 'network_wide' => $network_wide )
		);
	}

	/**
	 * Log plugin deactivation.
	 *
	 * @param string $plugin       Path to the plugin file relative to the plugins directory.
	 * @param bool   $network_wide Whether to disable the plugin for all sites in the network.
	 */
	public function log_plugin_deactivation( $plugin, $network_wide ) {
		Logger::log(
			'plugin_deactivated',
			sprintf( 'Plugin deactivated: %s', $plugin ),
			5,
			array( 'network_wide' => $network_wide )
		);
	}

	/**
	 * Log theme switch.
	 *
	 * @param string    $new_name  Name of the new theme.
	 * @param WP_Theme  $new_theme WP_Theme object of the new theme.
	 * @param WP_Theme  $old_theme WP_Theme object of the old theme.
	 */
	public function log_theme_switch( $new_name, $new_theme, $old_theme ) {
		Logger::log(
			'theme_switched',
			sprintf( 'Theme switched from %s to %s', $old_theme ? $old_theme->get( 'Name' ) : 'Unknown', $new_name ),
			5,
			array(
				'old_theme' => $old_theme ? $old_theme->get_stylesheet() : '',
				'new_theme' => $new_theme ? $new_theme->get_stylesheet() : '',
			)
		);
	}



	/**
	 * Log critical option updates.
	 *
	 * @param mixed  $old_value The old option value.
	 * @param mixed  $value     The new option value.
	 * @param string $option    The option name.
	 */
	public function log_option_update( $old_value, $value, $option ) {
		Logger::log(
			'option_updated',
			sprintf( 'Critical option updated: %s', $option ),
			8,
			array(
				'option'    => $option,
				'old_value' => $old_value,
				'new_value' => $value,
			)
		);
	}
}
