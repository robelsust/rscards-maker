<?php
/**
 * Free edition fallback stub for RsCards Maker Pro.
 *
 * Included only in the free WordPress.org distribution when the full
 * Pro edition is not installed. Provides graceful defaults and upsell UI.
 *
 * @since      1.3.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'Rscards_Maker_Pro' ) ) {
	class Rscards_Maker_Pro {

		public static function is_pro_active() {
			return false;
		}

		public static function has_feature( $feature ) {
			return false;
		}

		public static function limit( $feature, $default = 5 ) {
			return $default;
		}

		public static function get_upgrade_url( $campaign = 'admin_settings' ) {
			return add_query_arg( array(
				'utm_source'   => 'free_plugin',
				'utm_medium'   => 'inside_plugin',
				'utm_campaign' => sanitize_key( $campaign ),
			), 'https://wp.therssoftware.com/plugins/rscards-maker/' );
		}

		public static function render_admin_card() {
			$upgrade = self::get_upgrade_url( 'license_tab' );
			?>
			<div class="rscards-pro-card" style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:24px;margin:16px 0;max-width:600px;">
				<h3 style="margin-top:0;color:#6d28d9;">👑 <?php esc_html_e( 'Upgrade to RsCards Maker Pro', 'rscards-maker' ); ?></h3>
				<p class="description"><?php esc_html_e( 'Unlock premium templates, photo card builder, white-label branding, QR codes, and unlimited recipients.', 'rscards-maker' ); ?></p>
				<p>
					<a href="<?php echo esc_url( $upgrade ); ?>" target="_blank" class="button button-primary" style="background:#8b5cf6;border-color:#7c3aed;padding:6px 16px;font-size:14px;font-weight:600;">⭐ <?php esc_html_e( 'Get Pro License & Download Pro Edition', 'rscards-maker' ); ?> &rarr;</a>
				</p>
			</div>
			<?php
		}

		public static function render_pro_badge( $text = 'PRO' ) {
			$upgrade = self::get_upgrade_url( 'locked_badge' );
			return '<a href="' . esc_url( $upgrade ) . '" target="_blank" style="display:inline-block;padding:2px 8px;font-size:10px;font-weight:700;letter-spacing:0.5px;color:#fff;background:linear-gradient(135deg,#8b5cf6,#6d28d9);border-radius:12px;vertical-align:middle;margin-left:6px;text-transform:uppercase;text-decoration:none;">👑 ' . esc_html( $text ) . '</a>';
		}
	}
}
