<?php
namespace WPIntelligenceSuite\Includes\Pro;

/**
 * Gates features based on active license.
 */
class FeatureGate {

	/**
	 * Check if a feature is allowed.
	 *
	 * @param string $feature Feature slug.
	 * @return bool
	 */
	public static function allows( $feature ) {
		if ( ! LicenseManager::is_pro_active() ) {
			return false;
		}

		$allowed_features = array(
			'custom_thresholds',
			'alert_frequency_control',
			'webhooks',
			'multisite_aggregation',
			'advanced_intelligence',
			'advanced_alerts',
		);

		return in_array( $feature, $allowed_features, true );
	}
}
