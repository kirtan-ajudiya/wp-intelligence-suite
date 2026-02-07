<?php
namespace WPIntelligenceSuite\Includes\Pro;

/**
 * Bootstraps Pro features.
 */
class ProBootstrap {

	/**
	 * Run Pro logic.
	 */
	public function run() {
		// Always hook the Upgrade/License screen so users can activate.
		// Note: The menu item is added via Admin/Menu.php, but we handle the logic here or there.
		// The requirement was "Add License submenu to Admin/Menu".
		// So ProBootstrap primarily manages 'active feature' logic.

		if ( LicenseManager::is_pro_active() ) {
			$this->load_pro_features();
		}

		if ( is_multisite() ) {
			$network_menu = new \WPIntelligenceSuite\Includes\Pro\Multisite\NetworkMenu();
			$network_menu->run();
		}
	}

	/**
	 * Load activated Pro modules.
	 */
	private function load_pro_features() {
		// Placeholder for Phase 5B+
		// e.g., if ( FeatureGate::allows('webhooks') ) { ... }
	}
}
