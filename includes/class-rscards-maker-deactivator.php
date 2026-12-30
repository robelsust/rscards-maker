<?php

/**
 * Fired during plugin deactivation
 *
 * @link       https://therssoftware.com
 * @since      1.0.0
 *
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/includes
 */
class Rscards_Maker_Deactivator {

	/**
	 * Short Description. (use period)
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function deactivate() {
		wp_clear_scheduled_hook( 'rscards_scheduled_delivery_cron' );
	}

}
