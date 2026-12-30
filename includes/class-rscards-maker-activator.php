<?php

/**
 * Fired during plugin activation
 *
 * @link       https://therssoftware.com
 * @since      1.0.0
 *
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/includes
 */
class Rscards_Maker_Activator {

	/**
	 * Short Description. (use period)
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function activate() {
		global $wpdb;

		$charset_collate = $wpdb->get_charset_collate();

		$table_name = $wpdb->prefix . 'rscards';
		$sql = "CREATE TABLE $table_name (
			id INT NOT NULL AUTO_INCREMENT,
			image_id INT NOT NULL,
			name VARCHAR(255) NOT NULL,
			text_color VARCHAR(7) NOT NULL,
			font_family VARCHAR(255) NOT NULL,
			font_size INT NOT NULL,
			border_size INT NOT NULL,
			border_color VARCHAR(7) NOT NULL,
			PRIMARY KEY (id)
		) $charset_collate;";

		// Submissions table with scheduled delivery, tokens, and view tracking
		$table_name_submissions = $wpdb->prefix . 'rscards_submissions';
		$sql_submissions = "CREATE TABLE $table_name_submissions (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			image_id mediumint(9) NOT NULL,
			name tinytext NOT NULL,
			sender_email varchar(100) NOT NULL,
			recipient_email text NOT NULL,
			message text NOT NULL,
			font_family varchar(100) DEFAULT 'Dancing Script' NOT NULL,
			text_color varchar(20) DEFAULT '#1e293b' NOT NULL,
			font_size int(11) DEFAULT 24 NOT NULL,
			view_token varchar(64) DEFAULT '' NOT NULL,
			status varchar(20) DEFAULT 'sent' NOT NULL,
			schedule_date datetime DEFAULT NULL,
			viewed_at datetime DEFAULT NULL,
			delivery_results longtext DEFAULT NULL,
			claimed_at datetime DEFAULT NULL,
			order_id bigint(20) unsigned DEFAULT NULL,
			time datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
			PRIMARY KEY  (id),
			KEY view_token (view_token(32)),
			KEY status (status),
			UNIQUE KEY order_id (order_id)
		) $charset_collate;";

		require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
		dbDelta( $sql );
		dbDelta( $sql_submissions );

		if ( in_array( 'delivery_results', (array) $wpdb->get_col( "DESC $table_name_submissions" ), true ) && in_array( 'claimed_at', (array) $wpdb->get_col( "DESC $table_name_submissions" ), true ) && in_array( 'order_id', (array) $wpdb->get_col( "DESC $table_name_submissions" ), true ) ) {
			update_option( 'rscards_maker_db_version', '1.2.1', false );
		}

		// Schedule hourly cron for queued holiday deliveries
		if ( ! wp_next_scheduled( 'rscards_scheduled_delivery_cron' ) ) {
			wp_schedule_event( time(), 'hourly', 'rscards_scheduled_delivery_cron' );
		}
	}


	public static function maybe_upgrade() {
		if ( '1.2.1' !== get_option( 'rscards_maker_db_version' ) ) { self::activate(); }
		if ( ! wp_next_scheduled( 'rscards_scheduled_delivery_cron' ) ) {
			wp_schedule_event( time(), 'hourly', 'rscards_scheduled_delivery_cron' );
		}
	}

}
