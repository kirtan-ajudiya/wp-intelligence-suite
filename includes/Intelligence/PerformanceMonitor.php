<?php
namespace WPIntelligenceSuite\Includes\Intelligence;

use WPIntelligenceSuite\Includes\Logger;

/**
 * Monitors performance of admin requests.
 */
class PerformanceMonitor {

	/**
	 * Run the monitor.
	 */
	public function run() {
		// Only run in admin or if configured (spec says Admin-only execution for performance rules? Actually spec says "Admin-only execution" under Performance Rules)
		// "PERFORMANCE RULES: Admin-only execution"
		if ( ! is_admin() ) {
			return;
		}

		add_action( 'shutdown', array( $this, 'log_performance_metrics' ) );
	}

	/**
	 * Log performance metrics on shutdown.
	 */
	public function log_performance_metrics() {
		$request_time = timer_stop( 0, 4 );
		$query_count  = get_num_queries();
		
		// Signal 1: High Query Volume
		if ( $query_count > 100 ) {
			Logger::log(
				'performance_stress',
				sprintf( 'High query volume: %d queries', $query_count ),
				2,
				array( 'metric' => 'query_count', 'value' => $query_count, 'url' => $_SERVER['REQUEST_URI'] )
			);
		}

		// Signal 2: Slow Execution (> 1.0s)
		if ( $request_time > 1.0 ) {
			Logger::log(
				'performance_stress',
				sprintf( 'Slow execution: %s seconds', $request_time ),
				2,
				array( 'metric' => 'request_time', 'value' => $request_time, 'url' => $_SERVER['REQUEST_URI'] )
			);
		}

		// Signal 3: Memory Usage (Logic can be refined, checking > 90% of limit is hard reliably across hosts without parsing ini)
		// Let's just log if peak > 128MB as a safe baseline for "heavy" on many shared hosts, or relative if possible.
		// For consistency with spec "High Memory Load", let's use a reasonable absolute threshold for now for Phase 2 signal.
		$memory_peak = memory_get_peak_usage( true );
		if ( $memory_peak > 128 * 1024 * 1024 ) {
			Logger::log(
				'performance_stress',
				sprintf( 'High memory usage: %s MB', round( $memory_peak / 1024 / 1024, 2 ) ),
				2,
				array( 'metric' => 'memory_peak', 'value' => $memory_peak, 'url' => $_SERVER['REQUEST_URI'] )
			);
		}
	}
}
