<?php
/** Scheduled deliveries use the same claims and recipient results as immediate sends. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
class Rscards_Maker_Cron {
	public static function init() {
		add_action( 'rscards_scheduled_delivery_cron', array( __CLASS__, 'process_scheduled_cards' ) );
	}
	public static function process_scheduled_cards() {
		global $wpdb;
		$table = $wpdb->prefix . 'rscards_submissions';
		// Interrupted mail acceptance cannot safely be retried without checking the transport.
		$wpdb->query( $wpdb->prepare( "UPDATE $table SET status = 'uncertain' WHERE status = 'processing' AND claimed_at < %s", gmdate( 'Y-m-d H:i:s', time() - HOUR_IN_SECONDS ) ) );
		$ids = $wpdb->get_col( $wpdb->prepare( "SELECT id FROM $table WHERE status = 'scheduled' AND schedule_date <= %s ORDER BY schedule_date ASC, id ASC LIMIT 25", gmdate( 'Y-m-d H:i:s' ) ) );
		$handler = new Rscards_Maker_Public( 'rscards-maker', RSCARDS_MAKER_VERSION );
		foreach ( $ids as $id ) { Rscards_Maker_Delivery::dispatch( (int) $id, $handler ); }
		// Remove expired quota records, retaining no raw addresses or IPs.
		$quotas = $wpdb->get_results( $wpdb->prepare( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE %s LIMIT 1000", $wpdb->esc_like( 'rscards_quota_' ) . '%' ) );
		foreach ( $quotas as $quota ) {
			$bucket = json_decode( $quota->option_value, true );
			if ( is_array( $bucket ) && $bucket['expires'] < time() ) {
				$wpdb->query( $wpdb->prepare( "DELETE FROM {$wpdb->options} WHERE option_name = %s AND option_value = %s", $quota->option_name, $quota->option_value ) );
				wp_cache_delete( $quota->option_name, 'options' );
			}
		}
	}
}
