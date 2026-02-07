<?php
namespace WPIntelligenceSuite\Includes\Admin;

use WPIntelligenceSuite\Includes\Admin\Views\Dashboard;
use WPIntelligenceSuite\Includes\Admin\Views\Timeline;
use WPIntelligenceSuite\Includes\Admin\Views\Performance;

/**
 * Manages admin menu and pages.
 */
class Menu {

	/**
	 * Register hooks.
	 */
	public function run() {
		add_action( 'admin_menu', array( $this, 'register_menus' ) );
	}

	/**
	 * Register menu pages.
	 */
	public function register_menus() {
		add_menu_page(
			'WP Intelligence',
			'WP Intel',
			'manage_options',
			'wpis-dashboard',
			array( Dashboard::class, 'render' ),
			'dashicons-shield',
			80
		);

		add_submenu_page(
			'wpis-dashboard',
			'Dashboard',
			'Dashboard',
			'manage_options',
			'wpis-dashboard',
			array( Dashboard::class, 'render' )
		);

		add_submenu_page(
			'wpis-dashboard',
			'Changes Timeline',
			'Changes Timeline',
			'manage_options',
			'wpis-timeline',
			array( Timeline::class, 'render' )
		);

		add_submenu_page(
			'wpis-dashboard',
			'Performance Signals',
			'Performance Signals',
			'manage_options',
			'wpis-performance',
			array( Performance::class, 'render' )
		);

		if ( \WPIntelligenceSuite\Includes\Pro\FeatureGate::allows( 'advanced_intelligence' ) ) {
			add_submenu_page(
				'wpis-dashboard',
				'Detailed Insights',
				'Insights',
				'manage_options',
				'wpis-insights',
				array( \WPIntelligenceSuite\Includes\Pro\Views\Insights::class, 'render' )
			);
		}

		add_submenu_page(
			'wpis-dashboard',
			'License',
			'License',
			'manage_options',
			'wpis-license',
			array( \WPIntelligenceSuite\Includes\Pro\UpgradeScreen::class, 'render' )
		);
	}
}
