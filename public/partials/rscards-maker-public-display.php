<?php
/**
 * Public View: Interactive All-in-One Greeting Card Maker
 *
 * @since      1.2.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/public/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cards = Rscards_Maker_Cards::get_active_cards( isset( $atts ) ? $atts : array() );
if ( empty( $cards ) ) {
	echo '<div class="rscards-app-container"><p style="padding: 32px 16px; text-align: center; color: #64748b; font-size: 15px;">' . esc_html__( 'No greeting card templates are currently available. Please check back soon!', 'rscards-maker' ) . '</p></div>';
	return;
}
$categories     = Rscards_Maker_Cards::get_filtered_categories( $cards );
$fonts          = Rscards_Maker_Cards::get_fonts();
$first_card     = reset( $cards );
$allow_download = get_option( 'rscards_maker_allow_download', 1 );
$current_status = isset( $_GET['rscard_status'] ) ? sanitize_text_field( wp_unslash( $_GET['rscard_status'] ) ) : '';
$min_schedule   = wp_date( 'Y-m-d\TH:i', time() + 60 );
$is_pro         = class_exists( 'Rscards_Maker_Pro' ) && Rscards_Maker_Pro::is_pro_active();
$photo_card_enabled = $is_pro ? (bool) get_option( 'rscards_pro_enable_photo_card', 1 ) : false;
$qr_enabled     = $is_pro ? (bool) get_option( 'rscards_pro_enable_qr', 1 ) : false;
?>

<div class="rscards-app-container">
	<?php if ( ! empty( $atts['title'] ) ) : ?><h2><?php echo esc_html( $atts['title'] ); ?></h2><?php endif; ?>
	<!-- Status Notification -->
	<?php if ( in_array( $current_status, array( 'success', 'sent', 'scheduled' ), true ) ) : ?>
		<div class="rscards-alert rscards-alert-success">
			🎉 <?php esc_html_e( 'Your card was saved and accepted for sending or scheduled delivery.', 'rscards-maker' ); ?>
		</div>
	<?php elseif ( ! empty( $current_status ) ) : ?>
		<div class="rscards-alert rscards-alert-error">
			⚠️ <?php esc_html_e( 'There was an issue sending your card. Please check your information and try again.', 'rscards-maker' ); ?>
		</div>
	<?php endif; ?>
	
	<div id="rscards-ajax-alert" class="rscards-alert" style="display: none;"></div>

	<!-- Step 1: Select Card Design -->
	<div class="rscards-step-header">
		<span class="rscards-step-num">1</span>
		<div>
			<h3><?php esc_html_e( 'Choose a Greeting Card Design', 'rscards-maker' ); ?></h3>
			<p class="rscards-step-desc"><?php esc_html_e( 'Browse our curated collection or select from festive holiday themes.', 'rscards-maker' ); ?></p>
		</div>
	</div>

	<!-- Category Filter Bar (Only displayed if multiple categories exist) -->
	<?php if ( count( $categories ) > 1 ) : ?>
		<div class="rscards-frontend-filters">
			<?php foreach ( $categories as $cat_slug => $cat_name ) : ?>
				<button type="button" class="rscards-pill-btn <?php echo 'all' === $cat_slug ? 'active' : ''; ?>" data-filter="<?php echo esc_attr( $cat_slug ); ?>">
					<?php echo esc_html( $cat_name ); ?>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<!-- Card Selection Grid -->
	<div class="rscards-selection-grid">
		<?php if ( $photo_card_enabled ) : ?>
			<div class="rscards-thumb-card rscards-photo-upload-card" id="rscards-photo-card-trigger" role="button" tabindex="0"
			     data-card-id="custom_photo"
			     data-category="custom"
			     data-accent="#8b5cf6"
			     data-default-msg="<?php esc_attr_e( 'Sending you holiday cheer and warm memories with this personal photo card!', 'rscards-maker' ); ?>"
			     data-text-top="25%"
			     data-text-left="15%"
			     data-text-width="70%"
			     data-text-height="50%"
			     data-default-color="#ffffff"
			     data-default-size="22">
				<div class="rscards-thumb-img-wrap" style="background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 50%, #ec4899 100%); display:flex; flex-direction:column; align-items:center; justify-content:center; color:#fff; cursor:pointer; min-height: 110px;">
					<span style="font-size: 28px; line-height: 1;">📷</span>
					<span style="font-size: 11px; font-weight: 800; letter-spacing: 0.5px; text-transform: uppercase; margin-top: 4px;"><?php esc_html_e( 'Upload Photo', 'rscards-maker' ); ?></span>
					<span style="font-size: 9px; font-weight: 700; background: rgba(255,255,255,0.25); padding: 1px 6px; border-radius: 8px; margin-top: 2px;">PRO</span>
				</div>
				<span class="rscards-thumb-title">⭐ <?php esc_html_e( 'Custom Photo Card', 'rscards-maker' ); ?></span>
				<input type="file" id="rscards-photo-file-input" accept="image/png,image/jpeg,image/webp" style="display:none;" />
			</div>
		<?php endif; ?>
		<?php $is_first = true; ?>
		<?php foreach ( $cards as $card_id => $card ) : ?>
			<?php
			$card_img  = Rscards_Maker_Cards::get_image_url( $card_id );
			$is_active = $is_first ? 'active' : '';
			$tbox      = isset( $card['text_box'] ) ? $card['text_box'] : array( 'top' => '28.5%', 'left' => '10%', 'width' => '80%', 'height' => '52%' );
			$def_color = ! empty( $card['default_color'] ) ? $card['default_color'] : '#1e293b';
			$def_size  = ! empty( $card['default_size'] ) ? $card['default_size'] : 22;
			?>
			<div class="rscards-thumb-card <?php echo esc_attr( $is_active ); ?>" role="button" tabindex="0" aria-pressed="<?php echo $is_first ? 'true' : 'false'; ?>" 
			     data-card-id="<?php echo esc_attr( $card_id ); ?>"
			     data-category="<?php echo esc_attr( $card['category'] ); ?>"
			     data-img="<?php echo esc_url( $card_img ); ?>"
			     data-default-msg="<?php echo esc_attr( $card['default_text'] ); ?>"
			     data-accent="<?php echo esc_attr( $card['accent'] ); ?>"
			     data-text-top="<?php echo esc_attr( $tbox['top'] ); ?>"
			     data-text-left="<?php echo esc_attr( $tbox['left'] ); ?>"
			     data-text-width="<?php echo esc_attr( $tbox['width'] ); ?>"
			     data-text-height="<?php echo esc_attr( $tbox['height'] ); ?>"
			     data-default-color="<?php echo esc_attr( $def_color ); ?>"
			     data-default-size="<?php echo esc_attr( $def_size ); ?>">
				<div class="rscards-thumb-img-wrap">
					<img src="<?php echo esc_url( $card_img ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy" />
					<div class="rscards-check-badge">✓</div>
				</div>
				<span class="rscards-thumb-title"><?php echo esc_html( $card['title'] ); ?></span>
			</div>
			<?php $is_first = false; ?>
		<?php endforeach; ?>
	</div>

	<!-- Step 2: Personalize & Live Preview -->
	<div class="rscards-step-header" style="margin-top: 40px;">
		<span class="rscards-step-num">2</span>
		<div>
			<h3><?php esc_html_e( 'Personalize & Preview Your Card', 'rscards-maker' ); ?></h3>
			<p class="rscards-step-desc"><?php esc_html_e( 'Type your heartfelt message, choose typography, and watch the card update in real-time.', 'rscards-maker' ); ?></p>
		</div>
	</div>

	<div class="rscards-customizer-workspace">
		<!-- Live Preview Card Canvas/Box -->
		<div class="rscards-preview-box">
			<?php
			$first_tbox  = isset( $first_card['text_box'] ) ? $first_card['text_box'] : array( 'top' => '28.5%', 'left' => '10%', 'width' => '80%', 'height' => '52%' );
			$first_color = ! empty( $first_card['default_color'] ) ? $first_card['default_color'] : '#1e293b';
			$first_size  = ! empty( $first_card['default_size'] ) ? $first_card['default_size'] : 22;
			?>
			<div id="rscards-preview-frame" class="rscards-preview-frame" style="background-image: url('<?php echo esc_url( Rscards_Maker_Cards::get_image_url( $first_card['id'] ) ); ?>');">
				<div id="rscards-preview-message" class="rscards-preview-message" style="top: <?php echo esc_attr( $first_tbox['top'] ); ?>; left: <?php echo esc_attr( $first_tbox['left'] ); ?>; width: <?php echo esc_attr( $first_tbox['width'] ); ?>; height: <?php echo esc_attr( $first_tbox['height'] ); ?>; color: <?php echo esc_attr( $first_color ); ?>; font-family: 'Dancing Script', cursive; font-size: <?php echo esc_attr( $first_size ); ?>px;">
					<?php echo nl2br( esc_html( $first_card['default_text'] ) ); ?>
				</div>
				<div id="rscards-preview-sender" class="rscards-preview-sender"></div>
			</div>
			<div class="rscards-preview-tools">
				<button type="button" id="rscards-open-anim-preview-btn" class="rscards-btn rscards-btn-anim-preview">
					<span class="btn-icon">🎬</span>
					<span class="btn-text"><?php esc_html_e( 'Preview as Recipient (Animated)', 'rscards-maker' ); ?></span>
					<span class="rscards-pulse-dot"></span>
				</button>
				<p class="rscards-preview-caption">
					<span class="dashicons dashicons-visibility"></span>
					<?php esc_html_e( 'See how your recipient will experience the animated opening', 'rscards-maker' ); ?>
				</p>
			</div>
		</div>

		<!-- Personalization Form -->
		<div class="rscards-form-box">
			<form id="rscards-delivery-form" method="post" action="">
				<?php wp_nonce_field( 'rscards_public_nonce_action', 'rscards_nonce' ); ?>
				<input type="hidden" name="rscard_standard_send" value="1" />
				<input type="hidden" id="rscards-selected-card-id" name="card_id" value="<?php echo esc_attr( $first_card['id'] ); ?>" />
				<input type="hidden" id="rscards-send-mode" name="send_mode" value="instant" />
				<input type="hidden" id="rscards-photo-data" name="photo_data" value="" />

				<div class="rscards-form-group">
					<label for="rscards-sender-name"><?php esc_html_e( 'Your Name / Sender', 'rscards-maker' ); ?> <span class="req">*</span></label>
					<input type="text" id="rscards-sender-name" name="sender_name" placeholder="<?php esc_attr_e( 'e.g. Sarah Connor', 'rscards-maker' ); ?>" required />
				</div>

				<div class="rscards-form-group">
					<label for="rscards-sender-email"><?php esc_html_e( 'Your Email Address', 'rscards-maker' ); ?> <span class="req">*</span></label>
					<input type="email" id="rscards-sender-email" name="sender_email" placeholder="<?php esc_attr_e( 'you@example.com', 'rscards-maker' ); ?>" required />
				</div>

				<div class="rscards-form-group">
					<label for="rscards-recipient-email">
						<?php esc_html_e( "Recipient's Email Address(es)", 'rscards-maker' ); ?> <span class="req">*</span>
						<span class="rscards-field-hint"><?php echo $is_pro ? esc_html__( '(Unlimited recipients with Pro! Separated by commas)', 'rscards-maker' ) : esc_html__( '(Up to 5 recipients, separated by commas)', 'rscards-maker' ); ?></span>
					</label>
					<input type="text" id="rscards-recipient-email" name="recipient_email" placeholder="<?php esc_attr_e( 'friend@example.com, colleague@example.com', 'rscards-maker' ); ?>" required />
				</div>

				<div class="rscards-form-group">
					<label for="rscards-message-input"><?php esc_html_e( 'Personalized Greeting Message', 'rscards-maker' ); ?> <span class="req">*</span></label>
					<textarea id="rscards-message-input" name="message" maxlength="5000" rows="4" placeholder="<?php esc_attr_e( 'Write your personal wishes here...', 'rscards-maker' ); ?>" required><?php echo esc_textarea( $first_card['default_text'] ); ?></textarea>
				</div>

				<!-- Font & Style Controls -->
				<div class="rscards-styling-row">
					<div class="rscards-form-group" style="flex: 2;">
						<label for="rscards-font-select"><?php esc_html_e( 'Font Style', 'rscards-maker' ); ?></label>
						<select id="rscards-font-select" name="font_family">
							<?php foreach ( $fonts as $fname => $flabel ) : ?>
								<option value="<?php echo esc_attr( $fname ); ?>" <?php selected( $first_card['default_font'] ?? 'Dancing Script', $fname ); ?>><?php echo esc_html( $flabel ); ?></option>
							<?php endforeach; ?>
						</select>
					</div>

					<div class="rscards-form-group" style="flex: 1.5;">
						<label for="rscards-text-effect"><?php esc_html_e( 'Text Styling', 'rscards-maker' ); ?><?php if ( $is_pro ) : ?><span style="font-size: 10px; font-weight: 800; color: #8b5cf6; margin-left: 4px; background: rgba(139,92,246,0.1); padding: 1px 5px; border-radius: 4px;">PRO</span><?php endif; ?></label>
						<select id="rscards-text-effect" name="text_effect">
							<option value="normal"><?php esc_html_e( 'Standard Solid', 'rscards-maker' ); ?></option>
							<option value="gold_foil"><?php esc_html_e( '✨ Gold Foil (Metallic)', 'rscards-maker' ); ?></option>
							<option value="glow"><?php esc_html_e( '🌟 Festive Neon Glow', 'rscards-maker' ); ?></option>
							<option value="shadow"><?php esc_html_e( '🎬 Cinematic Shadow', 'rscards-maker' ); ?></option>
						</select>
					</div>

					<div class="rscards-form-group" style="flex: 1;">
						<label for="rscards-font-size"><?php esc_html_e( 'Size', 'rscards-maker' ); ?></label>
						<select id="rscards-font-size" name="font_size">
							<?php for ( $size = 18; $size <= 36; $size++ ) : ?>
								<option value="<?php echo esc_attr( $size ); ?>" <?php selected( $first_size, $size ); ?>><?php echo esc_html( $size ); ?>px</option>
							<?php endfor; ?>
						</select>
					</div>

					<div class="rscards-form-group" style="flex: 1;">
						<label for="rscards-color-picker"><?php esc_html_e( 'Color', 'rscards-maker' ); ?></label>
						<input type="color" id="rscards-color-picker" name="text_color" value="<?php echo esc_attr( $first_color ); ?>" />
					</div>
				</div>

				<!-- Delivery Timing Options -->
				<div class="rscards-delivery-timing-wrap">
					<label class="rscards-timing-heading"><?php esc_html_e( 'When Should This Card Be Delivered?', 'rscards-maker' ); ?></label>
					<div class="rscards-timing-toggle">
						<button type="button" class="rscards-timing-btn active" data-mode="instant">
							⚡ <?php esc_html_e( 'Send Immediately', 'rscards-maker' ); ?>
						</button>
						<button type="button" class="rscards-timing-btn" data-mode="scheduled">
							📅 <?php esc_html_e( 'Schedule for Later', 'rscards-maker' ); ?>
						</button>
					</div>

					<div id="rscards-schedule-field-row" style="display: none; margin-top: 12px;">
						<label for="rscards-schedule-date" style="font-size: 13px; font-weight: 600; color: #475569;">
							<?php echo esc_html( sprintf( __( 'Delivery date and time (%s):', 'rscards-maker' ), wp_timezone_string() ) ); ?>
						</label>
						<input type="datetime-local" id="rscards-schedule-date" name="schedule_date" min="<?php echo esc_attr( $min_schedule ); ?>" />
						<p class="rscards-field-hint"><?php esc_html_e( 'Delivery runs hourly and can occur after the selected time.', 'rscards-maker' ); ?></p>
					</div>
				</div>

				<!-- Action Buttons -->
				<div class="rscards-actions-row">
					<button type="submit" id="rscards-submit-btn" class="rscards-btn rscards-btn-primary">
						<span class="btn-icon">💌</span> <span id="rscards-submit-label"><?php esc_html_e( 'Send Card via Email', 'rscards-maker' ); ?></span>
					</button>

					<?php if ( $allow_download ) : ?>
						<button type="button" id="rscards-download-btn" class="rscards-btn rscards-btn-secondary">
							<span class="btn-icon">📥</span> <span class="btn-text"><?php esc_html_e( 'Download Card Image', 'rscards-maker' ); ?></span>
						</button>
					<?php endif; ?>

					<button type="button" id="rscards-open-anim-preview-btn-2" class="rscards-btn rscards-btn-preview-alt">
						<span class="btn-icon">🎬</span> <span class="btn-text"><?php esc_html_e( 'Preview Opening', 'rscards-maker' ); ?></span>
					</button>
				</div>

				<!-- Instant Share Result Box -->
				<div id="rscards-share-success-box" class="rscards-share-box" style="display: none;">
					<div class="rscards-share-header">
						<span>🎉</span>
						<h4 id="rscards-share-headline"><?php esc_html_e( 'Your Card Is Ready!', 'rscards-maker' ); ?></h4>
					</div>
					<p id="rscards-share-subtext"><?php esc_html_e( 'You can also copy the direct interactive 3D envelope link or share it via WhatsApp:', 'rscards-maker' ); ?></p>
					
					<div class="rscards-link-copy-row">
						<input type="text" id="rscards-share-link-input" readonly />
						<button type="button" id="rscards-copy-link-btn" class="rscards-btn rscards-btn-copy"><?php esc_html_e( 'Copy Link', 'rscards-maker' ); ?></button>
					</div>

					<div class="rscards-social-row">
						<a href="#" id="rscards-whatsapp-share-btn" target="_blank" rel="noopener noreferrer" class="rscards-btn rscards-btn-whatsapp">
							<span>💬</span> <?php esc_html_e( 'Share via WhatsApp', 'rscards-maker' ); ?>
						</a>
						<a href="#" id="rscards-preview-link-btn" target="_blank" class="rscards-btn rscards-btn-outline">
							<span>👁️</span> <?php esc_html_e( 'View 3D Card', 'rscards-maker' ); ?>
						</a>
						<?php if ( $qr_enabled ) : ?>
							<button type="button" id="rscards-share-qr-btn" class="rscards-btn" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); color: #fff; border: none; box-shadow: 0 4px 12px rgba(139,92,246,0.3);">
								<span>📱</span> <?php esc_html_e( 'Print QR Flyer', 'rscards-maker' ); ?>
							</button>
						<?php endif; ?>
					</div>
				</div>

				<?php if ( $qr_enabled ) : ?>
				<div id="rscards-public-qr-modal" style="display:none;position:fixed;inset:0;background:rgba(8,12,24,0.82);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);z-index:999999;align-items:center;justify-content:center;padding:16px;">
					<div style="background:#ffffff;color:#0f172a;border-radius:24px;padding:36px 30px;max-width:440px;width:100%;text-align:center;position:relative;box-shadow:0 25px 60px rgba(0,0,0,0.5);border:2px solid rgba(139,92,246,0.3);">
						<button type="button" id="rscards-public-qr-close" style="position:absolute;top:14px;right:14px;background:#f1f5f9;border:none;border-radius:50%;width:32px;height:32px;font-size:18px;cursor:pointer;line-height:1;">&times;</button>
						<div style="font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#8b5cf6;margin-bottom:6px;">📱 <?php esc_html_e( 'Printable QR Gift Card', 'rscards-maker' ); ?></div>
						<h3 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#0f172a;"><?php esc_html_e( 'Holiday Greeting Card', 'rscards-maker' ); ?></h3>
						<p style="font-size:13.5px;color:#64748b;margin:0 0 16px;line-height:1.45;"><?php esc_html_e( 'Scan this QR code with any smartphone to open your interactive 3D holiday greeting card:', 'rscards-maker' ); ?></p>
						
						<div style="display:inline-block;padding:14px;background:#f8fafc;border:2px dashed #cbd5e1;border-radius:16px;margin-bottom:16px;">
							<canvas id="rscards-public-qr-canvas" style="display:block;margin:0 auto;"></canvas>
						</div>

						<div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:20px;">
							<?php esc_html_e( 'Ready to print and put in a holiday gift box!', 'rscards-maker' ); ?>
						</div>

						<div style="display:flex;gap:12px;justify-content:center;">
							<button type="button" id="rscards-public-qr-print-btn" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;border:none;border-radius:10px;padding:10px 24px;font-weight:700;font-size:13.5px;cursor:pointer;box-shadow:0 4px 12px rgba(37,99,235,0.35);">
								🖨️ <?php esc_html_e( 'Print Gift Flyer', 'rscards-maker' ); ?>
							</button>
						</div>
					</div>
				</div>
				<?php endif; ?>

				<noscript><p><?php esc_html_e( 'Without JavaScript, the first card is sent with your selected text and style. Enable JavaScript to switch artwork or schedule delivery.', 'rscards-maker' ); ?></p></noscript>
			</form>
		</div>
	</div>

	<!-- Hidden Canvas for Direct Client-side Image Download -->
	<canvas id="rscards-export-canvas" width="800" height="530" style="display: none;"></canvas>

	<!-- ================================================================= -->
	<!-- Interactive Recipient Animated Preview Modal (Like Competitor)     -->
	<!-- ================================================================= -->
	<div id="rscard-preview-modal" class="rscard-modal-backdrop" style="display: none;" role="dialog" aria-modal="true" aria-labelledby="rscard-modal-card-title">
		<div class="rscard-modal-dialog">
			
			<!-- Modal Top Bar -->
			<div class="rscard-modal-header">
				<div class="rscard-modal-title">
					<span class="rscard-modal-badge">🎬 <?php esc_html_e( 'Recipient Experience Preview', 'rscards-maker' ); ?></span>
					<span id="rscard-modal-card-title" class="rscard-modal-card-name"><?php echo esc_html( $first_card['title'] ); ?></span>
				</div>
				<button type="button" class="rscard-modal-close" id="rscard-modal-close-btn" aria-label="<?php esc_attr_e( 'Close Preview', 'rscards-maker' ); ?>">✕</button>
			</div>

			<!-- Modal Stage with Animated Atmosphere -->
			<div class="rscard-modal-stage">
				
				<!-- Atmospheric Moving Sky & Clouds -->
				<div class="rscard-stage-sky">
					<div class="rscard-cloud rscard-cloud-1"></div>
					<div class="rscard-cloud rscard-cloud-2"></div>
					<div class="rscard-cloud rscard-cloud-3"></div>
				</div>

				<!-- Floating Replay Button -->
				<button type="button" class="rscard-replay-btn" id="rscard-replay-btn" title="<?php esc_attr_e( 'Replay opening animation', 'rscards-maker' ); ?>" aria-label="<?php esc_attr_e( 'Replay animation', 'rscards-maker' ); ?>" style="display: none;">
					<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
						<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
						<path d="M3 3v5h5"/>
					</svg>
				</button>

				<!-- 3D Animation Perspective Wrap -->
				<div class="rscard-anim-container" id="rscard-anim-container">
					
					<!-- 3D Flipping Envelope Box -->
					<div class="rscard-envelope-3d" id="rscard-envelope-3d">
						
						<!-- FRONT FACE: Sealed Envelope with Stamp & Play Button -->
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
										<!-- Cancellation waves -->
										<path d="M 48 16 Q 62 10 76 16 T 106 16 M 48 25 Q 62 19 76 25 T 106 25 M 48 34 Q 62 28 76 34 T 106 34" stroke="#475569" stroke-width="1.3" fill="none"/>
									</svg>
								</div>
							</div>

							<div class="rscard-env-address">
								<div class="rscard-env-for-label" id="rscard-env-for-label"><?php esc_html_e( 'For you', 'rscards-maker' ); ?></div>
								<div class="rscard-env-recipient-name" id="rscard-env-recipient-name"></div>
							</div>

							<!-- Play / Open Button at bottom of envelope -->
							<button type="button" class="rscard-env-play-btn" id="rscard-env-play-btn" aria-label="<?php esc_attr_e( 'Click to open ecard', 'rscards-maker' ); ?>">
								<span class="rscard-play-icon">▶</span>
								<span class="rscard-play-text"><?php esc_html_e( 'Click to Open', 'rscards-maker' ); ?></span>
							</button>
						</div>

						<!-- BACK FACE: Envelope Cavity, Unfolding Flap, and Sliding Card -->
						<div class="rscard-env-face rscard-env-back">
							<!-- Patterned Inner Lining of Envelope -->
							<div class="rscard-env-lining"></div>

							<!-- The Greeting Card inside Envelope -->
							<div class="rscard-sliding-card" id="rscard-modal-card">
								<div class="rscard-modal-card-inner" id="rscard-modal-card-inner" style="background-image: url('<?php echo esc_url( Rscards_Maker_Cards::get_image_url( $first_card['id'] ) ); ?>');">
									<div class="rscard-modal-card-msgbox" id="rscard-modal-card-msgbox" style="top: <?php echo esc_attr( $first_tbox['top'] ); ?>; left: <?php echo esc_attr( $first_tbox['left'] ); ?>; width: <?php echo esc_attr( $first_tbox['width'] ); ?>; height: <?php echo esc_attr( $first_tbox['height'] ); ?>;">
										<div class="rscard-modal-card-text" id="rscard-modal-card-text" style="color: <?php echo esc_attr( $first_color ); ?>; font-family: 'Dancing Script', cursive; font-size: <?php echo esc_attr( $first_size ); ?>px;">
											<?php echo nl2br( esc_html( $first_card['default_text'] ) ); ?>
										</div>
										<div class="rscard-modal-card-sig" id="rscard-modal-card-sig" style="color: <?php echo esc_attr( $first_color ); ?>; font-family: 'Dancing Script', cursive;"></div>
									</div>
								</div>
							</div>

							<!-- Flaps of the Envelope Cavity -->
							<div class="rscard-env-pocket-wrap" id="rscard-env-pocket-wrap">
								<div class="rscard-env-flap-left"></div>
								<div class="rscard-env-flap-right"></div>
								<div class="rscard-env-flap-bottom"></div>
							</div>

							<!-- Top Triangular Flap (Folds Open in 3D) -->
							<div class="rscard-env-flap-top" id="rscard-env-flap-top"></div>
						</div>

					</div>
				</div>

				<!-- Confetti Canvas -->
				<canvas id="rscard-modal-confetti" class="rscard-modal-confetti"></canvas>
			</div>

			<!-- Modal Bottom Details & Actions -->
			<div class="rscard-modal-footer">
				<div class="rscard-modal-footer-caption" id="rscard-modal-footer-caption">
					<span class="rscard-caption-highlight"><?php esc_html_e( 'A special greeting card has been prepared in your honour:', 'rscards-maker' ); ?></span>
					<strong id="rscard-modal-caption-title"><?php echo esc_html( $first_card['title'] ); ?></strong>
				</div>
				<div class="rscard-modal-footer-actions">
					<button type="button" class="rscard-btn rscard-btn-secondary" id="rscard-modal-close-action">
						<?php esc_html_e( 'Back to Edit', 'rscards-maker' ); ?>
					</button>
					<button type="button" class="rscard-btn rscard-btn-primary" id="rscard-modal-send-action">
						💌 <?php esc_html_e( 'Looks Great — Send Card', 'rscards-maker' ); ?>
					</button>
				</div>
			</div>

		</div>
	</div>
</div>
