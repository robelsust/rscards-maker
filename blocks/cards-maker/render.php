<?php
/**
 * Gutenberg Block Dynamic Render Callback
 *
 * @package Rscards_Maker
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

echo do_shortcode( '[rs-cards-maker]' );
