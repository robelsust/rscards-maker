<?php
/**
 * Admin view: Plugin Settings
 *
 * @since      1.2.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/admin/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$email_subject      = get_option( 'rscards_maker_email_subject', __( 'You have received a festive greeting card!', 'rscards-maker' ) );
$sender_name        = get_option( 'rscards_maker_from_name', get_bloginfo( 'name' ) );
$from_email         = get_option( 'rscards_maker_from_email', '' );
$admin_email        = get_option( 'admin_email' );
$effective_from     = ( ! empty( $from_email ) && is_email( $from_email ) ) ? $from_email : $admin_email;
$site_host          = strtolower( preg_replace( '/^www\./i', '', (string) wp_parse_url( home_url(), PHP_URL_HOST ) ) );
$from_parts         = explode( '@', strtolower( (string) $effective_from ) );
$from_domain        = isset( $from_parts[1] ) ? $from_parts[1] : '';
$domain_mismatch    = ( '' !== $site_host && 'localhost' !== $site_host && '' !== $from_domain && $from_domain !== $site_host && ! preg_match( '/\.' . preg_quote( $site_host, '/' ) . '$/', $from_domain ) );
$current_user       = wp_get_current_user();
$default_test_email = ( $current_user && ! empty( $current_user->user_email ) ) ? $current_user->user_email : $admin_email;
$allow_download     = get_option( 'rscards_maker_allow_download', 1 );
$enable_woocommerce = get_option( 'rscards_maker_enable_woocommerce', 1 );
$woo_installed      = class_exists( 'WooCommerce' );
$test_email_status  = isset( $_GET['test_email'] ) ? sanitize_key( wp_unslash( $_GET['test_email'] ) ) : '';
$test_email_error   = ( 'failed' === $test_email_status ) ? (string) get_transient( 'rscards_test_email_error_' . get_current_user_id() ) : '';
if ( '' !== $test_email_error ) {
	delete_transient( 'rscards_test_email_error_' . get_current_user_id() );
}
?>

<div class="wrap rscards-admin-wrap">
	<div class="rscards-header">
		<div class="rscards-header-title">
			<h1><?php esc_html_e( 'RsCards Maker Settings', 'rscards-maker' ); ?></h1>
			<p class="rscards-subtitle"><?php esc_html_e( 'Configure card delivery options, WooCommerce checkout gifts, and visitor download preferences.', 'rscards-maker' ); ?></p>
		</div>
		<div>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=rs-cards-maker' ) ); ?>" class="button">← <?php esc_html_e( 'Back to Cards', 'rscards-maker' ); ?></a>
		</div>
	</div>

	<?php if ( isset( $_GET['updated'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><strong><?php esc_html_e( 'Settings saved successfully!', 'rscards-maker' ); ?></strong></p>
		</div>
	<?php endif; ?>

	<?php if ( 'sent' === $test_email_status ) : ?>
		<div class="notice notice-success is-dismissible">
			<p>
				<strong><?php esc_html_e( 'Test email accepted by WordPress.', 'rscards-maker' ); ?></strong>
				<?php esc_html_e( 'Check your inbox (and Spam/Junk folder). If it does not arrive within a couple of minutes, configure an authenticated SMTP plugin such as FluentSMTP or WP Mail SMTP.', 'rscards-maker' ); ?>
			</p>
		</div>
	<?php elseif ( 'failed' === $test_email_status ) : ?>
		<div class="notice notice-error is-dismissible">
			<p>
				<strong><?php esc_html_e( 'Test email failed to send.', 'rscards-maker' ); ?></strong>
				<?php if ( '' !== $test_email_error ) : ?>
					<br /><code><?php echo esc_html( $test_email_error ); ?></code>
				<?php else : ?>
					<?php esc_html_e( 'WordPress could not send mail with the current server configuration. Install and configure an SMTP plugin (such as FluentSMTP or WP Mail SMTP).', 'rscards-maker' ); ?>
				<?php endif; ?>
			</p>
		</div>
	<?php elseif ( 'invalid' === $test_email_status ) : ?>
		<div class="notice notice-warning is-dismissible">
			<p><strong><?php esc_html_e( 'Please enter a valid recipient email address for the test email.', 'rscards-maker' ); ?></strong></p>
		</div>
	<?php endif; ?>

	<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px; align-items: start;">
		<!-- Left: Settings Form -->
		<div class="rscards-panel">
			<form method="post" action="">
				<?php wp_nonce_field( 'rscards_settings_action', 'rscards_settings_nonce' ); ?>

				<h3><?php esc_html_e( 'Email Notification & Delivery Settings', 'rscards-maker' ); ?></h3>
				<table class="form-table">
					<tr>
						<th scope="row"><label for="email_subject"><?php esc_html_e( 'Email Subject Line', 'rscards-maker' ); ?></label></th>
						<td>
							<input type="text" id="email_subject" name="email_subject" value="<?php echo esc_attr( $email_subject ); ?>" class="large-text" required />
							<p class="description"><?php esc_html_e( 'The subject line recipients see in their inbox.', 'rscards-maker' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="sender_name"><?php esc_html_e( 'Default Sender Brand Name', 'rscards-maker' ); ?></label></th>
						<td>
							<input type="text" id="sender_name" name="sender_name" value="<?php echo esc_attr( $sender_name ); ?>" class="regular-text" />
							<p class="description"><?php esc_html_e( 'Defaults to your site title if left blank.', 'rscards-maker' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="from_email"><?php esc_html_e( 'Sender "From" Email Address', 'rscards-maker' ); ?></label></th>
						<td>
							<input type="email" id="from_email" name="from_email" value="<?php echo esc_attr( $from_email ); ?>" class="regular-text" placeholder="<?php echo esc_attr( '' !== $site_host ? 'cards@' . $site_host : $admin_email ); ?>" />
							<p class="description">
								<?php
								printf(
									/* translators: %s: current WordPress administration email */
									esc_html__( 'Use an email address on your own domain for best inbox deliverability. Leave blank to fall back to your WordPress Administration Email (%s).', 'rscards-maker' ),
									'<code>' . esc_html( $admin_email ) . '</code>'
								);
								?>
							</p>
							<?php if ( $domain_mismatch ) : ?>
								<div style="margin-top: 10px; padding: 10px 12px; background: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 4px; color: #92400e; font-size: 13px; line-height: 1.5;">
									<strong><?php esc_html_e( 'Deliverability Tip:', 'rscards-maker' ); ?></strong>
									<?php
									printf(
										/* translators: 1: current From email address, 2: site domain */
										esc_html__( 'Cards currently send from %1$s, which does not match your site domain (%2$s). Gmail, Outlook, and Yahoo often drop or spam-folder emails when the From address does not match your domain or authenticated SMTP server. Set a @%2$s address above and use an SMTP plugin (like FluentSMTP or WP Mail SMTP).', 'rscards-maker' ),
										'<code>' . esc_html( $effective_from ) . '</code>',
										'<code>' . esc_html( $site_host ) . '</code>'
									);
									?>
								</div>
							<?php endif; ?>
						</td>
					</tr>

					<tr>
						<th scope="row"><?php esc_html_e( 'Visitor Download Feature', 'rscards-maker' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="allow_download" value="1" <?php checked( $allow_download, 1 ); ?> />
								<?php esc_html_e( 'Allow visitors to download their customized card directly as an image', 'rscards-maker' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Enables an instant "Download Card Image" button beside "Send via Email".', 'rscards-maker' ); ?></p>
						</td>
					</tr>
					<tr><th scope="row"><?php esc_html_e( 'Sender Access', 'rscards-maker' ); ?></th><td>
						<label><input type="checkbox" name="require_login" value="1" <?php checked( get_option( 'rscards_maker_require_login', 0 ), 1 ); ?> /> <?php esc_html_e( 'Require sign-in and the sender’s account email address', 'rscards-maker' ); ?></label>
						<p class="description"><?php esc_html_e( 'Public submissions allow 10 recipients per card, 5 cards per IP per hour, 10 per sender per hour, and 100 per site per day. Failed attempts after validation also consume quota.', 'rscards-maker' ); ?></p>
					</td></tr>
				</table>

				<h3 style="margin-top: 28px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
					<?php esc_html_e( '🎨 Template Visibility & Display Options', 'rscards-maker' ); ?>
				</h3>
				<table class="form-table">
					<tr>
						<th scope="row"><?php esc_html_e( 'Hide Built-in Templates', 'rscards-maker' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="hide_default_templates" value="1" <?php checked( get_option( 'rscards_maker_hide_default_templates', 0 ), 1 ); ?> />
								<?php esc_html_e( 'Hide all default built-in templates on the frontend (show only custom uploaded designs)', 'rscards-maker' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'When enabled, only your custom uploaded card artwork will appear for site visitors. You can also hide/show individual cards in "All Cards".', 'rscards-maker' ); ?></p>
						</td>
					</tr>
				</table>

				<h3 style="margin-top: 28px; border-top: 1px solid #e2e8f0; padding-top: 20px;">
					<?php esc_html_e( '🛒 WooCommerce Integration', 'rscards-maker' ); ?>
				</h3>
				<table class="form-table">
					<tr>
						<th scope="row"><?php esc_html_e( 'Gift eCard on Checkout', 'rscards-maker' ); ?></th>
						<td>
							<?php if ( $woo_installed ) : ?>
								<label>
									<input type="checkbox" name="enable_woocommerce" value="1" <?php checked( $enable_woocommerce, 1 ); ?> />
									<?php esc_html_e( 'Enable "Attach a Digital Holiday eCard to this Gift" on WooCommerce checkout', 'rscards-maker' ); ?>
								</label>
								<p class="description"><?php esc_html_e( 'Supports the classic shortcode checkout. The Checkout block does not display these fields. Cards are sent upon order completion.', 'rscards-maker' ); ?></p>
							<?php else : ?>
								<p class="description" style="color: #64748b;">
									<span class="dashicons dashicons-info"></span>
									<?php esc_html_e( 'WooCommerce is not detected on this site. Install and activate WooCommerce to unlock eCommerce gift eCards.', 'rscards-maker' ); ?>
								</p>
							<?php endif; ?>
						</td>
					</tr>
				</table>

				<?php
				$is_pro             = Rscards_Maker_Pro::is_pro_active();
				$custom_logo        = get_option( 'rscards_pro_custom_logo', '' );
				$custom_tagline     = get_option( 'rscards_pro_custom_tagline', '' );
				$enable_qr          = get_option( 'rscards_pro_enable_qr', 1 );
				$enable_photo_card  = get_option( 'rscards_pro_enable_photo_card', 1 );
				$hide_branding      = get_option( 'rscards_pro_hide_branding', 0 );
				?>

				<?php if ( $is_pro ) : ?>
				<!-- Pro Features Section -->
				<h3 style="margin-top: 28px; border-top: 1px solid #e2e8f0; padding-top: 20px; display: flex; align-items: center; gap: 8px;">
					<span>👑 <?php esc_html_e( 'Pro White-Label, QR Codes & Photo Studio', 'rscards-maker' ); ?></span>
				</h3>

				<table class="form-table">
					<tr>
						<th scope="row"><label for="rscards_pro_custom_logo"><?php esc_html_e( 'Recipient Page Brand Logo', 'rscards-maker' ); ?></label></th>
						<td>
							<div style="display: flex; gap: 8px; max-width: 500px;">
								<input type="url" id="rscards_pro_custom_logo" name="rscards_pro_custom_logo" value="<?php echo esc_attr( $custom_logo ); ?>" class="regular-text" placeholder="https://..." />
								<button type="button" id="rscards_pro_logo_btn" class="button"><?php esc_html_e( 'Upload / Select', 'rscards-maker' ); ?></button>
							</div>
							<p class="description"><?php esc_html_e( 'Custom logo displayed at the top of the 3D envelope reveal page. Replaces standard site title.', 'rscards-maker' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><label for="rscards_pro_custom_tagline"><?php esc_html_e( 'Custom Brand Tagline', 'rscards-maker' ); ?></label></th>
						<td>
							<input type="text" id="rscards_pro_custom_tagline" name="rscards_pro_custom_tagline" value="<?php echo esc_attr( $custom_tagline ); ?>" class="large-text" placeholder="<?php esc_attr_e( 'e.g. Crafted with holiday joy by Acme Corp', 'rscards-maker' ); ?>" />
							<p class="description"><?php esc_html_e( 'Optional personalized footer message displayed below the 3D envelope.', 'rscards-maker' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><?php esc_html_e( 'White-Label Branding', 'rscards-maker' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="rscards_pro_hide_branding" value="1" <?php checked( $hide_branding, 1 ); ?> />
								<?php esc_html_e( 'Remove "Powered by RsCards Maker" watermark and footer links completely', 'rscards-maker' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Gives your business a 100% white-label corporate greeting card experience.', 'rscards-maker' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><?php esc_html_e( 'Personal Photo Card Studio', 'rscards-maker' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="rscards_pro_enable_photo_card" value="1" <?php checked( $enable_photo_card, 1 ); ?> />
								<?php esc_html_e( 'Enable "Upload Your Own Photo" card builder for site visitors', 'rscards-maker' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Allows visitors to upload personal family or team photos as greeting card backgrounds.', 'rscards-maker' ); ?></p>
						</td>
					</tr>

					<tr>
						<th scope="row"><?php esc_html_e( 'Printable QR Code Cards', 'rscards-maker' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="rscards_pro_enable_qr" value="1" <?php checked( $enable_qr, 1 ); ?> />
								<?php esc_html_e( 'Enable high-resolution printable QR codes linking to the 3D interactive reveal', 'rscards-maker' ); ?>
							</label>
							<p class="description"><?php esc_html_e( 'Generates a ready-to-print gift card flyer with a QR code that recipients can scan with their phone.', 'rscards-maker' ); ?></p>
						</td>
					</tr>
				</table>
				<?php endif; ?>

				<p class="submit">
					<button type="submit" name="rscards_save_settings" class="button button-primary button-hero"><?php esc_html_e( 'Save Settings', 'rscards-maker' ); ?></button>
				</p>
			</form>
		</div>

		<!-- Right: Quick Info & Contact The RS Software -->
		<div class="rscards-panel">
			<h3 style="margin-top: 0; display: flex; align-items: center; gap: 8px;">
				<span class="dashicons dashicons-info" style="color: #2563eb;"></span>
				<?php esc_html_e( 'Shortcode & Blocks', 'rscards-maker' ); ?>
			</h3>
			<p style="font-size: 13.5px; color: #475569;">
				<?php esc_html_e( 'Display the all-in-one eCard maker anywhere using:', 'rscards-maker' ); ?>
			</p>
			<code style="display: block; padding: 8px 12px; background: #f1f5f9; border-radius: 6px; font-weight: 700; margin-bottom: 20px;">[rs-cards-maker]</code>

			<!-- Send Test Email Tool -->
			<div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 16px; margin-bottom: 20px;">
				<h3 style="margin: 0 0 8px 0; display: flex; align-items: center; gap: 6px; font-size: 14.5px;">
					<span class="dashicons dashicons-email-alt" style="color: #2563eb;"></span>
					<?php esc_html_e( 'Test Email Delivery', 'rscards-maker' ); ?>
				</h3>
				<p style="font-size: 12.5px; color: #475569; margin: 0 0 12px 0; line-height: 1.5;">
					<?php esc_html_e( 'Verify that your server or SMTP plugin delivers RsCards Maker emails to your inbox.', 'rscards-maker' ); ?>
				</p>
				<form method="post" action="">
					<?php wp_nonce_field( 'rscards_test_email_action', 'rscards_test_email_nonce' ); ?>
					<label for="test_email_recipient" class="screen-reader-text"><?php esc_html_e( 'Recipient Email Address', 'rscards-maker' ); ?></label>
					<input type="email" id="test_email_recipient" name="test_email_recipient" value="<?php echo esc_attr( $default_test_email ); ?>" class="regular-text" style="width: 100%; margin-bottom: 10px;" required />
					<button type="submit" name="rscards_send_test_email" class="button button-secondary" style="width: 100%; justify-content: center; display: inline-flex; align-items: center; gap: 6px;">
						<span class="dashicons dashicons-controls-play" style="font-size: 15px; width: 15px; height: 15px; line-height: 26px;"></span>
						<?php esc_html_e( 'Send Test Email', 'rscards-maker' ); ?>
					</button>
				</form>
			</div>

			<!-- Need Custom Work Section -->
			<div style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); color: #ffffff; padding: 20px; border-radius: 10px; margin-top: 20px;">
				<div style="display: flex; align-items: center; gap: 8px; font-weight: 700; font-size: 15px; margin-bottom: 8px;">
					<span class="dashicons dashicons-hammer" style="color: #60a5fa;"></span>
					<span><?php esc_html_e( 'Need Custom Work?', 'rscards-maker' ); ?></span>
				</div>
				<p style="font-size: 13px; color: #94a3b8; line-height: 1.5; margin: 0 0 16px 0;">
					<?php esc_html_e( 'Looking for bespoke e-commerce features, custom greeting templates, or tailored WordPress development?', 'rscards-maker' ); ?>
				</p>
				<a href="https://therssoftware.com" target="_blank" rel="noopener noreferrer" class="button button-primary" style="background: #2563eb; border-color: #2563eb; width: 100%; text-align: center; justify-content: center; display: inline-flex; align-items: center; gap: 6px; font-weight: 600;">
					<span class="dashicons dashicons-external" style="font-size: 14px; width: 14px; height: 14px; line-height: 26px;"></span>
					<?php esc_html_e( 'Contact The RS Software', 'rscards-maker' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>
