<?php
namespace WPIntelligenceSuite\Includes\Pro\Multisite;

use WPIntelligenceSuite\Includes\Pro\UpgradeScreen;

/**
 * Registers Network Admin menu.
 */
class NetworkMenu {

	/**
	 * Run hook.
	 */
	public function run() {
		add_action( 'network_admin_menu', array( $this, 'register_menu' ) );
	}

	/**
	 * Register menu items.
	 */
	public function register_menu() {
		add_menu_page(
			'WP Intel',
			'WP Intel',
			'manage_network_options',
			'wpis-network-dashboard',
			array( NetworkDashboard::class, 'render' ),
			'dashicons-shield',
			30
		);

		add_submenu_page(
			'wpis-network-dashboard',
			'Dashboard',
			'Dashboard',
			'manage_network_options',
			'wpis-network-dashboard',
			array( NetworkDashboard::class, 'render' )
		);

		add_submenu_page(
			'wpis-network-dashboard',
			'License',
			'License',
			'manage_network_options',
			'wpis-network-license',
			array( UpgradeScreen::class, 'render' )
		);
	}
}
