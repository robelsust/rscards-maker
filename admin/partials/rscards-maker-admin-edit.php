<?php
/**
 * Admin view: Customize Single Greeting Card
 *
 * @since      1.0.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/admin/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;

$image_id = isset( $_GET['image_id'] ) ? intval( $_GET['image_id'] ) : 1;
$card     = Rscards_Maker_Cards::get( $image_id );

if ( ! $card ) {
	$image_id = 1;
	$card     = Rscards_Maker_Cards::get( 1 );
}

// Fetch saved custom data from db
$table_name = $wpdb->prefix . 'rscards';
$saved_data = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table_name WHERE image_id = %d", $image_id ), ARRAY_A );

$text_box     = Rscards_Maker_Cards::get_text_box( $image_id );
$card_title   = ! empty( $saved_data['name'] ) ? $saved_data['name'] : $card['title'];
$text_color   = ! empty( $saved_data['text_color'] ) ? $saved_data['text_color'] : ( ! empty( $card['default_color'] ) ? $card['default_color'] : '#1e293b' );
$font_family  = ! empty( $saved_data['font_family'] ) ? $saved_data['font_family'] : 'Dancing Script';
$font_size    = ! empty( $saved_data['font_size'] ) ? intval( $saved_data['font_size'] ) : ( ! empty( $card['default_size'] ) ? $card['default_size'] : 22 );
$border_size  = isset( $saved_data['border_size'] ) ? intval( $saved_data['border_size'] ) : 0;
$border_color = ! empty( $saved_data['border_color'] ) ? $saved_data['border_color'] : '#000000';
$custom_text  = get_option( 'rscards_maker_custom_text_' . $image_id, $card['default_text'] );

$fonts     = Rscards_Maker_Cards::get_fonts();
$image_url = Rscards_Maker_Cards::get_image_url( $image_id );
?>

<div class="wrap rscards-admin-wrap">
	<div class="rscards-customize-hero" style="border-left-color: <?php echo esc_attr( $card['accent'] ); ?>;">
		<div class="rscards-customize-hero-left">
			<nav class="rscards-breadcrumbs">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=rs-cards-maker' ) ); ?>">
					<span class="dashicons dashicons-arrow-left-alt2"></span>
					<?php esc_html_e( 'All Templates', 'rscards-maker' ); ?>
				</a>
				<span class="rscards-breadcrumb-sep">/</span>
				<span class="rscards-breadcrumb-current"><?php echo esc_html( $card['title'] ); ?></span>
			</nav>
			<div class="rscards-hero-title-row">
				<h1><?php printf( esc_html__( 'Customize: %s', 'rscards-maker' ), esc_html( $card['title'] ) ); ?></h1>
				<span class="rscards-category-pill" style="background: <?php echo esc_attr( $card['accent'] ); ?>15; color: <?php echo esc_attr( $card['accent'] ); ?>; border: 1px solid <?php echo esc_attr( $card['accent'] ); ?>40;">
					<?php echo esc_html( $card['category_label'] ); ?>
				</span>
			</div>
			<p class="rscards-hero-subtitle"><?php esc_html_e( 'Configure default typography, colors, and greeting text for this card template.', 'rscards-maker' ); ?></p>
		</div>
		<div class="rscards-customize-hero-right">
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=rs-cards-maker' ) ); ?>" class="button button-secondary rscards-btn-cancel">
				<span class="dashicons dashicons-arrow-left-alt"></span> <?php esc_html_e( 'Back to All Cards', 'rscards-maker' ); ?>
			</a>
		</div>
	</div>

	<?php if ( isset( $_GET['updated'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><strong><?php esc_html_e( 'Card customizations saved successfully!', 'rscards-maker' ); ?></strong></p>
		</div>
	<?php endif; ?>

	<div class="rscards-edit-container">
		<!-- Left: Customization Form -->
		<div class="rscards-form-col">
			<form method="post" action="">
				<?php wp_nonce_field( 'rscard_save_card_action', 'rscard_card_nonce' ); ?>
				<input type="hidden" name="image_id" value="<?php echo esc_attr( $image_id ); ?>" />

				<div class="rscards-panel">
					<h3><?php esc_html_e( 'Card Details & Typography', 'rscards-maker' ); ?></h3>

					<table class="form-table">
						<tr>
							<th scope="row"><label for="card_title"><?php esc_html_e( 'Card Display Name', 'rscards-maker' ); ?></label></th>
							<td>
								<input type="text" id="card_title" name="card_title" value="<?php echo esc_attr( $card_title ); ?>" class="regular-text" required />
								<p class="description"><?php esc_html_e( 'Internal name shown in card selector.', 'rscards-maker' ); ?></p>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="font_family"><?php esc_html_e( 'Message Font Family', 'rscards-maker' ); ?></label></th>
							<td>
								<select id="font_family" name="font_family" class="regular-text">
									<?php foreach ( $fonts as $name => $label ) : ?>
										<option value="<?php echo esc_attr( $name ); ?>" <?php selected( $font_family, $name ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="text_color"><?php esc_html_e( 'Message Text Color', 'rscards-maker' ); ?></label></th>
							<td>
								<input type="color" id="text_color" name="text_color" value="<?php echo esc_attr( $text_color ); ?>" />
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="font_size"><?php esc_html_e( 'Font Size (px)', 'rscards-maker' ); ?></label></th>
							<td>
								<input type="number" id="font_size" name="font_size" min="14" max="48" value="<?php echo esc_attr( $font_size ); ?>" class="small-text" /> px
							</td>
						</tr>
						<tr>
							<th scope="row"><label for="custom_text"><?php esc_html_e( 'Default Greeting Text', 'rscards-maker' ); ?></label></th>
							<td>
								<textarea id="custom_text" name="custom_text" rows="4" class="large-text"><?php echo esc_textarea( $custom_text ); ?></textarea>
								<p class="description"><?php esc_html_e( 'Pre-filled message when visitors select this card.', 'rscards-maker' ); ?></p>
							</td>
						</tr>
					</table>

					<p class="submit">
						<button type="submit" name="rscard_admin_save_card" class="button button-primary button-hero"><?php esc_html_e( 'Save Changes', 'rscards-maker' ); ?></button>
					</p>
				</div>
			</form>
		</div>

		<!-- Right: Interactive Live Card Preview -->
		<div class="rscards-preview-col">
			<div class="rscards-preview-sticky">
				<div class="rscards-preview-card-header">
					<h3><?php esc_html_e( 'Interactive Live Preview', 'rscards-maker' ); ?></h3>
					<span class="rscards-preview-live-indicator">● <?php esc_html_e( 'Live', 'rscards-maker' ); ?></span>
				</div>
				<div class="rscards-preview-stage">
					<div id="rscards-live-card" class="rscards-live-card" style="background-image: url('<?php echo esc_url( $image_url ); ?>');">
						<div id="rscards-live-text" class="rscards-live-text" style="top: <?php echo esc_attr( $text_box['top'] ); ?>; left: <?php echo esc_attr( $text_box['left'] ); ?>; width: <?php echo esc_attr( $text_box['width'] ); ?>; height: <?php echo esc_attr( $text_box['height'] ); ?>; color: <?php echo esc_attr( $text_color ); ?>; font-family: '<?php echo esc_attr( $font_family ); ?>', cursive;">
							<?php echo nl2br( esc_html( $custom_text ) ); ?>
						</div>
					</div>
				</div>
				<p class="description rscards-preview-hint">
					<span class="dashicons dashicons-visibility"></span>
					<?php esc_html_e( 'Updates in real-time as you tweak colors, fonts, and text.', 'rscards-maker' ); ?>
				</p>
				<button type="button" id="rscards-admin-anim-preview-btn" class="button button-secondary rscards-admin-preview-btn">
					<span class="dashicons dashicons-video-alt3"></span>
					<?php esc_html_e( 'Preview Opening Animation (Recipient View)', 'rscards-maker' ); ?>
				</button>
			</div>
		</div>
	</div>

	<!-- Recipient Animated Preview Modal for Admin -->
	<div id="rscard-preview-modal" class="rscard-modal-backdrop" style="display: none;" role="dialog" aria-modal="true">
		<div class="rscard-modal-dialog">
			<div class="rscard-modal-header">
				<div class="rscard-modal-title">
					<span class="rscard-modal-badge">🎬 <?php esc_html_e( 'Recipient Experience Simulation', 'rscards-maker' ); ?></span>
					<span id="rscard-modal-card-title" class="rscard-modal-card-name"><?php echo esc_html( $card['title'] ); ?></span>
				</div>
				<button type="button" class="rscard-modal-close" id="rscard-modal-close-btn" aria-label="<?php esc_attr_e( 'Close Preview', 'rscards-maker' ); ?>">✕</button>
			</div>

			<div class="rscard-modal-stage">
				<div class="rscard-stage-sky">
					<div class="rscard-cloud rscard-cloud-1"></div>
					<div class="rscard-cloud rscard-cloud-2"></div>
					<div class="rscard-cloud rscard-cloud-3"></div>
				</div>

				<button type="button" class="rscard-replay-btn" id="rscard-replay-btn" title="<?php esc_attr_e( 'Replay animation', 'rscards-maker' ); ?>" style="display: none;">
					<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
						<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
						<path d="M3 3v5h5"/>
					</svg>
				</button>

				<div class="rscard-anim-container" id="rscard-anim-container">
					<div class="rscard-envelope-3d" id="rscard-envelope-3d">
						
						<!-- FRONT FACE -->
						<div class="rscard-env-face rscard-env-front">
							<div class="rscard-env-stamp-wrap">
								<div class="rscard-postal-stamp">
									<div class="rscard-stamp-inner">
										<span class="rscard-stamp-art">💌</span>
										<span class="rscard-stamp-lbl">AIRMAIL</span>
									</div>
								</div>
								<div class="rscard-postmark-seal">
									<svg class="rscard-postmark-svg" viewBox="0 0 115 50" aria-hidden="true">
										<circle cx="24" cy="25" r="21" stroke="#475569" stroke-width="1.2" fill="none" stroke-dasharray="3,2"/>
										<text x="24" y="22" font-size="5.5" font-weight="700" fill="#475569" text-anchor="middle" font-family="sans-serif">FIRST CLASS</text>
										<text x="24" y="32" font-size="5" fill="#475569" text-anchor="middle" font-family="sans-serif"><?php echo date( 'M j, Y' ); ?></text>
										<path d="M 48 16 Q 62 10 76 16 T 106 16 M 48 25 Q 62 19 76 25 T 106 25 M 48 34 Q 62 28 76 34 T 106 34" stroke="#475569" stroke-width="1.3" fill="none"/>
									</svg>
								</div>
							</div>

							<div class="rscard-env-address">
								<div class="rscard-env-for-label"><?php esc_html_e( 'For you', 'rscards-maker' ); ?></div>
								<div class="rscard-env-recipient-name"><?php esc_html_e( 'Special Friend', 'rscards-maker' ); ?></div>
							</div>

							<button type="button" class="rscard-env-play-btn" id="rscard-env-play-btn" aria-label="<?php esc_attr_e( 'Click to open ecard', 'rscards-maker' ); ?>">
								<span class="rscard-play-icon">▶</span>
								<span class="rscard-play-text"><?php esc_html_e( 'Click to Open', 'rscards-maker' ); ?></span>
							</button>
						</div>

						<!-- BACK FACE -->
						<div class="rscard-env-face rscard-env-back">
							<div class="rscard-env-lining"></div>

							<div class="rscard-sliding-card" id="rscard-modal-card">
								<div class="rscard-modal-card-inner" id="rscard-modal-card-inner" style="background-image: url('<?php echo esc_url( $image_url ); ?>');">
									<div class="rscard-modal-card-msgbox" id="rscard-modal-card-msgbox" style="top: <?php echo esc_attr( $text_box['top'] ); ?>; left: <?php echo esc_attr( $text_box['left'] ); ?>; width: <?php echo esc_attr( $text_box['width'] ); ?>; height: <?php echo esc_attr( $text_box['height'] ); ?>;">
										<div class="rscard-modal-card-text" id="rscard-modal-card-text" style="color: <?php echo esc_attr( $text_color ); ?>; font-family: '<?php echo esc_attr( $font_family ); ?>', cursive; font-size: <?php echo esc_attr( $font_size ); ?>px;">
											<?php echo nl2br( esc_html( $custom_text ) ); ?>
										</div>
										<div class="rscard-modal-card-sig" id="rscard-modal-card-sig" style="color: <?php echo esc_attr( $text_color ); ?>; font-family: '<?php echo esc_attr( $font_family ); ?>', cursive;">— Sender Name</div>
									</div>
								</div>
							</div>

							<div class="rscard-env-pocket-wrap" id="rscard-env-pocket-wrap">
								<div class="rscard-env-flap-left"></div>
								<div class="rscard-env-flap-right"></div>
								<div class="rscard-env-flap-bottom"></div>
							</div>
							<div class="rscard-env-flap-top" id="rscard-env-flap-top"></div>
						</div>

					</div>
				</div>

				<canvas id="rscard-modal-confetti" class="rscard-modal-confetti"></canvas>
			</div>

			<div class="rscard-modal-footer">
				<div class="rscard-modal-footer-caption">
					<span class="rscard-caption-highlight"><?php esc_html_e( 'Live simulation of the recipient animation for:', 'rscards-maker' ); ?></span>
					<strong><?php echo esc_html( $card['title'] ); ?></strong>
				</div>
				<div class="rscard-modal-footer-actions">
					<button type="button" class="button button-secondary" id="rscard-modal-close-action">
						<?php esc_html_e( 'Close Preview', 'rscards-maker' ); ?>
					</button>
				</div>
			</div>
		</div>
	</div>
</div>
