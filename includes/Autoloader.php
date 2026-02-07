<?php
namespace WPIntelligenceSuite\Includes;

/**
 * Autoloader for the plugin.
 */
class Autoloader {

	/**
	 * Register the autoloader.
	 */
	public static function register() {
		spl_autoload_register( array( __CLASS__, 'autoload' ) );
	}

	/**
	 * Autoloads the class file.
	 *
	 * @param string $class_name The full class name.
	 */
	public static function autoload( $class_name ) {
		// Check if the class is part of our plugin namespace.
		if ( strpos( $class_name, 'WPIntelligenceSuite\\' ) !== 0 ) {
			return;
		}

		// Remove the namespace prefix.
		$relative_class = str_replace( 'WPIntelligenceSuite\\', '', $class_name );

		// Replace backslashes with directory separators.
		$file = WP_INTELLIGENCE_SUITE_PATH . str_replace( '\\', '/', $relative_class ) . '.php';

		// Require the file if it exists.
		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
}
