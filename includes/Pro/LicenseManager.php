<?php
namespace WPIntelligenceSuite\Includes\Pro;

/**
 * Manages license validation and status.
 */
class LicenseManager {

	/**
	 * Activate the license key.
	 *
	 * @param string $key The license key.
	 * @return bool True if valid, false otherwise.
	 */
	public static function activate_license( $key ) {
		$key = sanitize_text_field( $key );

		if ( empty( $key ) ) {
			if ( is_multisite() ) {
				delete_site_option( 'wpis_pro_license' );
			} else {
				delete_option( 'wpis_pro_license' );
			}
			return false;
		}

		$validation = self::validate_key_offline( $key );
		$data = array(
			'key'          => $key,
			'status'       => $validation['valid'] ? 'valid' : 'invalid',
			'domain'       => isset( $validation['payload']['domain'] ) ? $validation['payload']['domain'] : '',
			'activated_at' => $validation['valid'] ? time() : 0,
			'last_checked' => time(),
		);

		if ( is_multisite() ) {
			update_site_option( 'wpis_pro_license', $data );
		} else {
			update_option( 'wpis_pro_license', $data );
		}

		return $validation['valid'];
	}

	/**
	 * Validate logic (Offline).
	 *
	 * @param string $key The key string (Base64 encoded payload+signature).
	 * @return array Validation result [ 'valid' => bool, 'payload' => array ].
	 */
	private static function validate_key_offline( $key ) {
		// Format: base64(json(payload)).base64(hmac)
		// Or simple: base64( json( {payload:..., sig:...} ) )
		
		// For Phase 5A, we simulate the structure:
		// Key = base64_encode( json_encode( ['data' => ..., 'sig' => ...] ) )

		$decoded = base64_decode( $key );
		if ( ! $decoded ) {
			return array( 'valid' => false, 'payload' => array() );
		}

		$json = json_decode( $decoded, true );
		if ( ! $json || ! isset( $json['data'], $json['sig'] ) ) {
			return array( 'valid' => false, 'payload' => array() );
		}

		$data = $json['data']; // The payload (e.g., domain, expiry)
		$sig  = $json['sig'];  // The signature

		// Check Domain Locking (Soft)
		if ( isset( $data['domain'] ) ) {
			$site_url = get_site_url();
			// Simple check: does site_url contain the licensed domain?
			// Real world needs robust parsing.
			if ( strpos( $site_url, $data['domain'] ) === false ) {
				// return array( 'valid' => false, 'payload' => $data ); // Domain mismatch
			}
		}

		// Verify Signature (HMAC)
		// Secret would be hardcoded here or obfuscated.
		$secret = 'wpis_offline_secret_key_123'; 
		$calc_sig = hash_hmac( 'sha256', json_encode( $data ), $secret );

		if ( hash_equals( $calc_sig, $sig ) ) {
			return array( 'valid' => true, 'payload' => $data );
		}

		return array( 'valid' => false, 'payload' => array() );
	}

	/**
	 * Get license status.
	 *
	 * @return string valid|invalid|expired|inactive
	 */
	public static function get_status() {
		if ( is_multisite() ) {
			$license = get_site_option( 'wpis_pro_license', array() );
		} else {
			$license = get_option( 'wpis_pro_license', array() );
		}
		
		if ( empty( $license ) || empty( $license['key'] ) ) {
			return 'inactive';
		}
		return isset( $license['status'] ) ? $license['status'] : 'invalid';
	}

	/**
	 * Check if Pro is active.
	 * 
	 * @return bool
	 */
	public static function is_pro_active() {
		return 'valid' === self::get_status();
	}
}
