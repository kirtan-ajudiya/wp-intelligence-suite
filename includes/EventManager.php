<?php
namespace WPIntelligenceSuite\Includes;

/**
 * Manages event listeners and hooks.
 */
class EventManager {

	/**
	 * Run the event manager.
	 */
	public function run() {
		// Register hooks here.
		// Phase 1: Test Log
		// add_action( 'admin_init', array( $this, 'log_admin_init_test' ) );

		// Phase 2: Core Intelligence
		$change_logger = new \WPIntelligenceSuite\Includes\Intelligence\ChangeLogger();
		$change_logger->run();

		// Phase 4: Alerts
		$alert_manager = new \WPIntelligenceSuite\Includes\Intelligence\AlertManager();
		$alert_manager->run();

		// Phase 5A: Pro Licensing
		$pro_bootstrap = new \WPIntelligenceSuite\Includes\Pro\ProBootstrap();
		$pro_bootstrap->run();

		// Phase 3: Admin UI
		if ( is_admin() ) {
			$admin_menu = new \WPIntelligenceSuite\Includes\Admin\Menu();
			$admin_menu->run();
		}
	}

	/**
	 * Test method to verify logging on admin init.
	 * To be removed in production or moved to a proper listener.
	 */
	public function log_admin_init_test() {
		// Only log once per session or use a transient to avoid spamming the log during dev?
		// For Phase 1 Verification: Log every time but only if a specific query param is present to trigger it manually?
		// Or just log it. The spec says "Events logged correctly".

		// Let's log a simple "Heartbeat" event if it doesn't exist recently, to prevent massive table bloat during dev.
		// For now, let's just log it.
		// Logger::log( 'system_check', 'WP Intelligence Suite EventManager is running.', 1 );
	}
}
