<?php

/**
 * The plugin bootstrap file
 *
 * @link              https://therssoftware.com
 * @since             1.0.0
 * @package           Rscards_Maker
 *
 * @wordpress-plugin
 * Plugin Name:       RsCards Maker – Greeting Cards, E-Cards, Christmas Cards & Holiday Wishes
 * Plugin URI:        https://therssoftware.com
 * Description:       Create, customize, and share festive greeting cards, Christmas e-cards, and holiday wishes with 3D animated envelope reveal and scheduled delivery.
 * Version:           1.2.3
 * Author:            therssoftware
 * Author URI:        https://therssoftware.com/
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       rscards-maker
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

/**
 * Plugin Constants.
 *
 * @since 1.1.0
 */
define( 'RSCARDS_MAKER_VERSION', '1.2.3' );
define( 'RSCARDS_MAKER_DIR', plugin_dir_path( __FILE__ ) );
define( 'RSCARDS_MAKER_URL', plugin_dir_url( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 */
function rscards_maker_activate() {
	require_once RSCARDS_MAKER_DIR . 'includes/class-rscards-maker-activator.php';
	Rscards_Maker_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function rscards_maker_deactivate() {
	require_once RSCARDS_MAKER_DIR . 'includes/class-rscards-maker-deactivator.php';
	Rscards_Maker_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'rscards_maker_activate' );
register_deactivation_hook( __FILE__, 'rscards_maker_deactivate' );

/**
 * Core dependencies.
 */
require_once RSCARDS_MAKER_DIR . 'includes/class-rscards-maker-cards.php';
require_once RSCARDS_MAKER_DIR . 'includes/class-rscards-maker.php';

/**
 * Begins execution of the plugin.
 *
 * @since 1.0.0
 */
function run_rscards_maker() {
	$plugin = new Rscards_Maker();
	$plugin->run();
}

run_rscards_maker();

/**
 * Register Gutenberg blocks.
 *
 * @since 1.1.0
 */
function rscards_maker_register_blocks() {
	if ( function_exists( 'register_block_type' ) ) {
		register_block_type( RSCARDS_MAKER_DIR . 'blocks/cards-maker' );
	}
}
add_action( 'init', 'rscards_maker_register_blocks' );