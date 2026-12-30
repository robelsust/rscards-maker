<?php
/**
 * Public Recipient View: 3D Animated Envelope & Greeting Card Reveal
 *
 * @since      1.2.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/public/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$token = isset( $_GET['rscard_view'] ) ? sanitize_text_field( wp_unslash( $_GET['rscard_view'] ) ) : '';

if ( empty( $token ) ) {
	wp_die( esc_html__( 'Invalid card link.', 'rscards-maker' ) );
}

global $wpdb;
$table_name = $wpdb->prefix . 'rscards_submissions';
$submission = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table_name WHERE view_token = %s", $token ), ARRAY_A );

if ( ! $submission ) {
	wp_die( esc_html__( 'Greeting card not found or this link has expired.', 'rscards-maker' ) );
}

// Viewing is independent of pending or completed delivery.
if ( empty( $submission['viewed_at'] ) ) {
	$wpdb->update(
		$table_name,
		array(
			'viewed_at' => current_time( 'mysql' ),
		),
		array( 'id' => $submission['id'] ),
		array( '%s' ),
		array( '%d' )
	);
}

$card_id     = intval( $submission['image_id'] );
$card        = Rscards_Maker_Cards::get( $card_id );
$card_title  = $card && ! empty( $card['title'] ) ? $card['title'] : __( 'Holiday Greeting Card', 'rscards-maker' );
$image_url   = Rscards_Maker_Cards::get_image_url( $card_id );
$sender_name = ! empty( $submission['name'] ) ? $submission['name'] : __( 'A Friend', 'rscards-maker' );
$message     = $submission['message'];
$raw_font    = ! empty( $submission['font_family'] ) ? $submission['font_family'] : 'Dancing Script';
$font_parts  = explode( '|', $raw_font );
$font_family = $font_parts[0];
$text_effect = isset( $font_parts[1] ) ? $font_parts[1] : 'normal';
$text_color  = ! empty( $submission['text_color'] ) ? $submission['text_color'] : '#1e293b';
$font_family = isset( Rscards_Maker_Cards::get_fonts()[ $font_family ] ) ? $font_family : 'Dancing Script';
$text_color  = sanitize_hex_color( $text_color ) ?: '#1e293b';
$font_size   = ! empty( $submission['font_size'] ) ? intval( $submission['font_size'] ) : 24;
$accent      = $card && ! empty( $card['accent'] ) ? $card['accent'] : '#2563eb';
$site_name       = get_bloginfo( 'name' );
$home_url        = home_url();
$is_pro          = class_exists( 'Rscards_Maker_Pro' ) && Rscards_Maker_Pro::is_pro_active();
$custom_logo     = $is_pro ? get_option( 'rscards_pro_custom_logo', '' ) : '';
$custom_tagline  = $is_pro ? get_option( 'rscards_pro_custom_tagline', '' ) : '';
$hide_branding   = $is_pro ? (int) get_option( 'rscards_pro_hide_branding', 0 ) : 0;
$enable_qr       = $is_pro ? (int) get_option( 'rscards_pro_enable_qr', 1 ) : 0;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?php printf( esc_html__( 'A Greeting Card for You from %s', 'rscards-maker' ), esc_html( $sender_name ) ); ?> — <?php echo esc_html( $site_name ); ?></title>
	
	<!-- Google Fonts -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Cinzel:wght@600&family=Dancing+Script:wght@600;700&family=Great+Vibes&family=Lora:ital,wght@0,500;1,500&family=Montserrat:wght@500;700&family=Pacifico&family=Playfair+Display:ital,wght@0,600;1,600&family=Poppins:wght@500;600&family=Sacramento&display=swap" rel="stylesheet">

	<style>
		*, *::before, *::after { box-sizing: border-box; }
		body {
			margin: 0;
			padding: 0;
			background: radial-gradient(circle at center, #1e293b 0%, #0f172a 100%);
			color: #ffffff;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
			min-height: 100vh;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			overflow-x: hidden;
			position: relative;
		}

		/* Decorative Floating Particles */
		.rscard-snow-particle {
			position: absolute;
			top: -10px;
			color: rgba(255, 255, 255, 0.4);
			user-select: none;
			pointer-events: none;
			animation: rscardFall linear infinite;
		}
		@keyframes rscardFall {
			to { transform: translateY(105vh) rotate(360deg); }
		}

		/* Top Brand Bar */
		.rscard-reveal-topbar {
			position: absolute;
			top: 20px;
			left: 0;
			right: 0;
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 0 24px;
			z-index: 10;
		}
		.rscard-reveal-logo a {
			color: #94a3b8;
			text-decoration: none;
			font-size: 14px;
			font-weight: 600;
			display: flex;
			align-items: center;
			gap: 8px;
			transition: color 0.2s ease;
		}
		.rscard-reveal-logo a:hover { color: #ffffff; }

		.rscard-sound-toggle {
			background: rgba(255, 255, 255, 0.1);
			border: 1px solid rgba(255, 255, 255, 0.2);
			color: #ffffff;
			border-radius: 20px;
			padding: 6px 14px;
			font-size: 13px;
			cursor: pointer;
			display: flex;
			align-items: center;
			gap: 6px;
			transition: all 0.2s ease;
		}
		.rscard-sound-toggle:hover {
			background: rgba(255, 255, 255, 0.2);
		}

		/* Stage Container */
		.rscard-stage-wrap {
			width: 100%;
			max-width: 780px;
			padding: 70px 20px 40px;
			display: flex;
			flex-direction: column;
			align-items: center;
			position: relative;
			z-index: 5;
		}

		/* 3D Envelope Container */
		.rscard-anim-container {
			perspective: 1400px;
			width: 100%;
			max-width: 480px;
			height: 310px;
			position: relative;
			z-index: 5;
			margin-bottom: 20px;
		}

		.rscard-envelope-3d {
			width: 100%;
			height: 100%;
			position: relative;
			transform-style: preserve-3d;
			transition: transform 0.85s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.6s ease;
		}

		.rscard-envelope-3d.is-flipped {
			transform: rotateY(180deg);
		}

		.rscard-envelope-3d.is-dismissed .rscard-env-back {
			background: transparent !important;
			border-color: transparent !important;
			box-shadow: none !important;
		}

		.rscard-env-pocket-wrap,
		.rscard-env-lining,
		.rscard-env-flap-top {
			transition: transform 0.65s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.5s ease;
		}

		.rscard-envelope-3d.is-dismissed .rscard-env-pocket-wrap,
		.rscard-envelope-3d.is-dismissed .rscard-env-flap-top,
		.rscard-envelope-3d.is-dismissed .rscard-env-lining {
			transform: translateY(260px) !important;
			opacity: 0 !important;
			pointer-events: none !important;
		}

		.rscard-env-face {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			border-radius: 12px;
			box-shadow: 0 20px 45px rgba(0, 0, 0, 0.4), 0 2px 10px rgba(0, 0, 0, 0.2);
			backface-visibility: hidden;
			-webkit-backface-visibility: hidden;
		}

		/* FRONT FACE */
		.rscard-env-front {
			background: #fdfbf7;
			border: 1px solid #e7e3d9;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			align-items: center;
			padding: 24px 30px 28px;
			box-sizing: border-box;
			transform: rotateY(0deg);
			cursor: pointer;
		}

		.rscard-env-stamp-wrap {
			position: absolute;
			top: 18px;
			right: 22px;
			display: flex;
			align-items: center;
			gap: 6px;
		}
		.rscard-postal-stamp {
			width: 52px;
			height: 64px;
			background: #0284c7;
			border-radius: 2px;
			box-shadow: 0 2px 6px rgba(0,0,0,0.18);
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 3px;
			border: 2px dashed #ffffff;
		}
		.rscard-stamp-inner {
			background: #e0f2fe;
			width: 100%;
			height: 100%;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			border-radius: 2px;
		}
		.rscard-stamp-art { font-size: 20px; line-height: 1; }
		.rscard-stamp-lbl {
			font-size: 7.5px;
			font-weight: 800;
			color: #0369a1;
			letter-spacing: 0.5px;
			margin-top: 2px;
		}
		.rscard-postmark-seal {
			width: 90px;
			height: 42px;
			opacity: 0.85;
			pointer-events: none;
		}
		.rscard-postmark-svg { width: 100%; height: 100%; }

		.rscard-env-address {
			margin-top: 60px;
			text-align: center;
		}
		.rscard-env-for-label {
			font-family: 'Playfair Display', Georgia, serif;
			font-style: italic;
			font-size: 32px;
			color: #1e293b;
			margin-bottom: 4px;
		}
		.rscard-env-recipient-name {
			font-family: 'Dancing Script', cursive;
			font-size: 22px;
			color: #2563eb;
			min-height: 28px;
		}

		.rscard-env-play-btn {
			background: linear-gradient(135deg, #2563eb, #1d4ed8);
			color: #ffffff;
			border: 3px solid #ffffff;
			border-radius: 30px;
			padding: 10px 24px;
			font-size: 14px;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 6px 18px rgba(37, 99, 235, 0.4);
			display: flex;
			align-items: center;
			gap: 8px;
			transition: all 0.25s ease;
			animation: rscardPulsePlay 2s infinite ease-in-out;
		}
		.rscard-env-play-btn:hover {
			transform: scale(1.06);
			background: linear-gradient(135deg, #1d4ed8, #1e40af);
			box-shadow: 0 8px 22px rgba(37, 99, 235, 0.55);
		}
		@keyframes rscardPulsePlay {
			0%, 100% { box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4); transform: scale(1); }
			50% { box-shadow: 0 8px 24px rgba(37, 99, 235, 0.65); transform: scale(1.04); }
		}

		/* BACK FACE */
		.rscard-env-back {
			background: #f1ede4;
			border: 1px solid #dfdad0;
			transform: rotateY(180deg);
			overflow: visible;
		}
		.rscard-env-lining {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
			border-radius: 12px;
			opacity: 0.95;
			clip-path: polygon(0 0, 100% 0, 100% 55%, 50% 90%, 0 55%);
		}
		.rscard-env-flap-left {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			clip-path: polygon(0 0, 52% 52%, 0 100%);
			background: #f8f6f0;
			box-shadow: 2px 0 6px rgba(0,0,0,0.06);
			z-index: 3;
		}
		.rscard-env-flap-right {
			position: absolute;
			top: 0;
			right: 0;
			width: 100%;
			height: 100%;
			clip-path: polygon(100% 0, 48% 52%, 100% 100%);
			background: #fdfbf7;
			box-shadow: -2px 0 6px rgba(0,0,0,0.06);
			z-index: 3;
		}
		.rscard-env-flap-bottom {
			position: absolute;
			bottom: 0;
			left: 0;
			width: 100%;
			height: 100%;
			clip-path: polygon(0 100%, 50% 48%, 100% 100%);
			background: #f5f2eb;
			box-shadow: 0 -2px 6px rgba(0,0,0,0.06);
			z-index: 4;
		}
		.rscard-env-flap-top {
			position: absolute;
			top: 0;
			left: 0;
			width: 100%;
			height: 100%;
			clip-path: polygon(0 0, 50% 55%, 100% 0);
			background: #eae5da;
			transform-origin: top center;
			transform-style: preserve-3d;
			transition: transform 0.65s cubic-bezier(0.4, 0, 0.2, 1), z-index 0.1s ease 0.3s;
			z-index: 6;
			box-shadow: 0 4px 10px rgba(0,0,0,0.12);
		}
		.rscard-env-flap-top.is-open {
			transform: rotateX(180deg);
			z-index: 1;
		}

		.rscard-sliding-card {
			position: absolute;
			bottom: 12px;
			left: 5%;
			width: 90%;
			height: 90%;
			z-index: 2;
			transition: transform 0.95s cubic-bezier(0.2, 0.8, 0.25, 1), z-index 0.1s ease 0.5s, box-shadow 0.6s ease;
			border-radius: 10px;
			overflow: hidden;
			box-shadow: 0 6px 16px rgba(0,0,0,0.25);
		}
		.rscard-sliding-card.is-extracted {
			transform: translateY(-88%) scale(1.08);
			z-index: 20;
			box-shadow: 0 25px 50px rgba(0,0,0,0.4);
		}
		.rscard-sliding-card.is-centered {
			transform: translateY(-15%) scale(1.15);
			z-index: 30;
			box-shadow: 0 30px 60px rgba(0,0,0,0.4);
		}

		/* Floating Replay Button */
		.rscard-replay-btn {
			position: absolute;
			right: 20px;
			top: 24px;
			background: #ffffff;
			border: 1px solid #e2e8f0;
			color: #1e293b;
			width: 44px;
			height: 44px;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			cursor: pointer;
			box-shadow: 0 6px 16px rgba(0,0,0,0.25);
			z-index: 40;
			transition: all 0.2s ease;
		}
		.rscard-replay-btn:hover {
			background: #2563eb;
			color: #ffffff;
			transform: scale(1.12) rotate(-25deg);
		}

		/* Revealed Card Container */
		.rscard-revealed-wrap {
			display: none;
			width: 100%;
			flex-direction: column;
			align-items: center;
			animation: rscardCardAppear 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
		}
		@keyframes rscardCardAppear {
			0% { opacity: 0; transform: translateY(40px) scale(0.95); }
			100% { opacity: 1; transform: translateY(0) scale(1); }
		}

		/* Card Canvas Stage */
		.rscard-card-canvas {
			width: 100%;
			max-width: 600px;
			aspect-ratio: 800 / 530;
			background-size: cover;
			background-position: center;
			border-radius: 16px;
			box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6), 0 0 0 1px rgba(255, 255, 255, 0.1);
			position: relative;
			overflow: hidden;
		}

		.rscard-card-message-box {
			position: absolute;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
			text-align: center;
			box-sizing: border-box;
			padding: 8px 12px;
			overflow: hidden;
		}

		.rscard-card-message {
			font-family: '<?php echo esc_attr( $font_family ); ?>', cursive;
			color: <?php echo esc_attr( $text_color ); ?>;
			font-size: <?php echo esc_attr( $font_size ); ?>px;
			line-height: 1.45;
			text-shadow: 0 1px 2px rgba(255, 255, 255, 0.8);
			max-width: 90%;
			word-wrap: break-word;
			white-space: pre-wrap;
		}

		.rscard-card-signature {
			margin-top: 14px;
			font-size: 16px;
			font-weight: 700;
			color: <?php echo esc_attr( $text_color ); ?>;
			font-family: '<?php echo esc_attr( $font_family ); ?>', cursive;
			opacity: 0.95;
		}

		/* Action Buttons Bar */
		.rscard-actions {
			display: flex;
			gap: 12px;
			margin-top: 28px;
			flex-wrap: wrap;
			justify-content: center;
		}
		.rscard-btn {
			padding: 12px 22px;
			border-radius: 10px;
			font-size: 14px;
			font-weight: 600;
			text-decoration: none;
			cursor: pointer;
			display: inline-flex;
			align-items: center;
			gap: 8px;
			transition: all 0.2s ease;
			border: none;
		}
		.rscard-btn-primary {
			background: linear-gradient(135deg, #2563eb, #1d4ed8);
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
		}
		.rscard-btn-primary:hover {
			background: linear-gradient(135deg, #1d4ed8, #1e40af);
			transform: translateY(-2px);
			box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
		}
		.rscard-btn-secondary {
			background: rgba(255, 255, 255, 0.12);
			color: #ffffff;
			border: 1px solid rgba(255, 255, 255, 0.2);
		}
		.rscard-btn-secondary:hover {
			background: rgba(255, 255, 255, 0.2);
			transform: translateY(-2px);
		}
		.rscard-btn-whatsapp {
			background: #25D366;
			color: #ffffff;
			box-shadow: 0 4px 12px rgba(37, 211, 102, 0.3);
		}
		.rscard-btn-whatsapp:hover {
			background: #20BA56;
			transform: translateY(-2px);
		}

		/* Confetti Canvas */
		#rscard-confetti-canvas {
			position: fixed;
			top: 0;
			left: 0;
			width: 100vw;
			height: 100vh;
			pointer-events: none;
			z-index: 100;
		}

		/* Responsive */
		@media (max-width: 640px) {
			.rscard-stage-wrap { padding-top: 60px; }
			.rscard-envelope-box { height: 260px; }
			.rscard-envelope-recipient { font-size: 26px; }
			.rscard-card-message { font-size: <?php echo max( 16, intval( $font_size * 0.75 ) ); ?>px; }
			.rscard-actions { flex-direction: column; width: 100%; max-width: 320px; }
			.rscard-btn { justify-content: center; width: 100%; }
		}
		@media (prefers-reduced-motion: reduce) {
			*, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; }
			.rscard-snow-particle { display: none; }
		}
	</style>
</head>
<body>

	<!-- Floating Snow/Sparkle Particles -->
	<?php for ( $i = 0; $i < 20; $i++ ) : ?>
		<div class="rscard-snow-particle" style="left: <?php echo wp_rand( 2, 98 ); ?>%; font-size: <?php echo wp_rand( 10, 20 ); ?>px; animation-duration: <?php echo wp_rand( 6, 14 ); ?>s; animation-delay: <?php echo wp_rand( 0, 10 ); ?>s;">
			<?php echo $i % 2 === 0 ? '❄' : '✨'; ?>
		</div>
	<?php endfor; ?>

	<!-- Top Navigation -->
	<header class="rscard-reveal-topbar">
		<div class="rscard-reveal-logo">
			<a href="<?php echo esc_url( $home_url ); ?>" style="display:inline-flex;align-items:center;gap:8px;text-decoration:none;color:#fff;">
				<?php if ( ! empty( $custom_logo ) ) : ?>
					<img src="<?php echo esc_url( $custom_logo ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" style="max-height: 38px; width: auto; object-fit: contain; vertical-align: middle;" />
				<?php else : ?>
					<span>←</span> <?php echo esc_html( $site_name ); ?>
				<?php endif; ?>
			</a>
		</div>
		<button type="button" id="rscard-mute-btn" class="rscard-sound-toggle" aria-label="Toggle Sound">
			<span id="rscard-sound-icon">🔊</span> <span id="rscard-sound-text"><?php esc_html_e( 'Sound On', 'rscards-maker' ); ?></span>
		</button>
	</header>

	<!-- Main Interaction Stage -->
	<main class="rscard-stage-wrap">
		
		<!-- Floating Replay Button -->
		<button type="button" class="rscard-replay-btn" id="rscard-replay-btn" title="<?php esc_attr_e( 'Replay animation', 'rscards-maker' ); ?>" aria-label="<?php esc_attr_e( 'Replay animation', 'rscards-maker' ); ?>" style="display: none;">
			<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
				<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
				<path d="M3 3v5h5"/>
			</svg>
		</button>

		<!-- 3D Flipping Envelope Animation Container -->
		<div class="rscard-anim-container" id="rscard-anim-container">
			<div class="rscard-envelope-3d" id="rscard-envelope-3d">
				
				<!-- FRONT FACE: Sealed Envelope with Stamp & Play Button -->
				<div class="rscard-env-face rscard-env-front" id="rscard-env-front" role="button" tabindex="0" aria-label="<?php esc_attr_e( 'Click to open your greeting card', 'rscards-maker' ); ?>">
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
						<div class="rscard-env-recipient-name"><?php printf( esc_html__( 'From %s', 'rscards-maker' ), esc_html( $sender_name ) ); ?></div>
					</div>

					<button type="button" class="rscard-env-play-btn" id="rscard-env-play-btn" aria-label="<?php esc_attr_e( 'Click to open card', 'rscards-maker' ); ?>">
						<span class="rscard-play-icon">▶</span>
						<span class="rscard-play-text"><?php esc_html_e( 'Click to Open', 'rscards-maker' ); ?></span>
					</button>
				</div>

				<!-- BACK FACE: Cavity, Unfolding Flap, Sliding Card -->
				<div class="rscard-env-face rscard-env-back">
					<div class="rscard-env-lining"></div>

					<!-- Card Inside Pocket -->
					<?php $card_tbox = Rscards_Maker_Cards::get_text_box( $card_id ); ?>
					<div class="rscard-sliding-card" id="rscard-sliding-card">
						<div class="rscard-card-canvas" style="background-image: url('<?php echo esc_url( $image_url ); ?>'); width: 100%; height: 100%; border-radius: 10px;">
							<div class="rscard-card-message-box" style="top: <?php echo esc_attr( $card_tbox['top'] ); ?>; left: <?php echo esc_attr( $card_tbox['left'] ); ?>; width: <?php echo esc_attr( $card_tbox['width'] ); ?>; height: <?php echo esc_attr( $card_tbox['height'] ); ?>;">
								<div class="rscard-card-message">
									<?php echo nl2br( esc_html( $message ) ); ?>
								</div>
								<?php if ( ! empty( $sender_name ) ) : ?>
									<div class="rscard-card-signature">
										— <?php echo esc_html( $sender_name ); ?>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>

					<!-- Pocket Flaps -->
					<div class="rscard-env-pocket-wrap" id="rscard-env-pocket-wrap">
						<div class="rscard-env-flap-left"></div>
						<div class="rscard-env-flap-right"></div>
						<div class="rscard-env-flap-bottom"></div>
					</div>

					<!-- Top Triangular Flap -->
					<div class="rscard-env-flap-top" id="rscard-env-flap-top"></div>
				</div>

			</div>
		</div>

		<!-- Action Toolbar -->
		<div class="rscard-actions" id="rscard-recipient-actions" style="display: none;">
			<a href="<?php echo esc_url( $home_url ); ?>" class="rscard-btn rscard-btn-primary">
				<span>💌</span> <?php esc_html_e( 'Send a Card Back', 'rscards-maker' ); ?>
			</a>

			<button type="button" id="rscard-download-btn" class="rscard-btn rscard-btn-secondary">
				<span>📥</span> <?php esc_html_e( 'Download Card', 'rscards-maker' ); ?>
			</button>

			<?php if ( $enable_qr ) : ?>
				<button type="button" id="rscard-qr-btn" class="rscard-btn rscard-btn-qr" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9); color: #fff; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.35);">
					<span>📱</span> <?php esc_html_e( 'Printable QR Card', 'rscards-maker' ); ?>
				</button>
			<?php endif; ?>

			<?php
			$share_url = esc_url( add_query_arg( 'rscard_view', $token, $home_url ) );
			$wa_text   = rawurlencode( sprintf( __( 'Check out this holiday greeting card from %s: %s', 'rscards-maker' ), $sender_name, $share_url ) );
			?>
			<a href="https://api.whatsapp.com/send?text=<?php echo esc_attr( $wa_text ); ?>" target="_blank" rel="noopener noreferrer" class="rscard-btn rscard-btn-whatsapp">
				<span>💬</span> <?php esc_html_e( 'Share via WhatsApp', 'rscards-maker' ); ?>
			</a>
		</div>

		<?php if ( ! empty( $custom_tagline ) ) : ?>
			<div class="rscard-custom-tagline" style="margin-top: 18px; font-size: 13.5px; color: #94a3b8; font-style: italic; text-align: center;">
				<?php echo esc_html( $custom_tagline ); ?>
			</div>
		<?php endif; ?>

		<?php if ( ! $hide_branding ) : ?>
			<footer class="rscard-branding-footer" style="margin-top: 24px; text-align: center; font-size: 12px; color: #64748b;">
				<a href="https://wp.therssoftware.com/plugins/rscards-maker/" target="_blank" rel="noopener noreferrer" style="color: #64748b; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; opacity: 0.85; transition: opacity 0.2s;">
					<span>✨ <?php esc_html_e( 'Delivered with', 'rscards-maker' ); ?></span>
					<strong style="color: #a855f7;"><?php esc_html_e( 'RsCards Maker', 'rscards-maker' ); ?></strong>
				</a>
			</footer>
		<?php endif; ?>

	</main>

	<!-- Printable QR Code Modal (Pro) -->
	<?php if ( $enable_qr ) : ?>
	<div id="rscard-qr-modal" style="display:none;position:fixed;inset:0;background:rgba(8,12,24,0.82);backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);z-index:999999;align-items:center;justify-content:center;padding:16px;">
		<div id="rscard-printable-flyer" style="background:#ffffff;color:#0f172a;border-radius:24px;padding:36px 30px;max-width:440px;width:100%;text-align:center;position:relative;box-shadow:0 25px 60px rgba(0,0,0,0.5);border:2px solid rgba(139,92,246,0.3);">
			<button type="button" id="rscard-qr-close" style="position:absolute;top:14px;right:14px;background:#f1f5f9;border:none;border-radius:50%;width:32px;height:32px;font-size:18px;cursor:pointer;line-height:1;">&times;</button>
			<div style="font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase;color:#8b5cf6;margin-bottom:6px;">📱 <?php esc_html_e( 'Printable QR Gift Card', 'rscards-maker' ); ?></div>
			<h3 style="margin:0 0 6px;font-size:22px;font-weight:800;color:#0f172a;"><?php echo esc_html( $card_title ); ?></h3>
			<p style="font-size:13.5px;color:#64748b;margin:0 0 16px;line-height:1.45;"><?php esc_html_e( 'Scan this QR code with any smartphone to open your interactive 3D holiday greeting card:', 'rscards-maker' ); ?></p>
			
			<div style="display:inline-block;padding:14px;background:#f8fafc;border:2px dashed #cbd5e1;border-radius:16px;margin-bottom:16px;">
				<canvas id="rscard-qr-canvas" style="display:block;margin:0 auto;"></canvas>
			</div>

			<div style="font-size:14px;font-weight:700;color:#1e293b;margin-bottom:20px;">
				<?php printf( esc_html__( 'Specially for You, from %s', 'rscards-maker' ), '<span style="color:#2563eb;">' . esc_html( $sender_name ) . '</span>' ); ?>
			</div>

			<div style="display:flex;gap:12px;justify-content:center;">
				<button type="button" id="rscard-print-btn" style="background:linear-gradient(135deg,#2563eb,#1d4ed8);color:#fff;border:none;border-radius:10px;padding:10px 24px;font-weight:700;font-size:13.5px;cursor:pointer;box-shadow:0 4px 12px rgba(37,99,235,0.35);">
					🖨️ <?php esc_html_e( 'Print Gift Flyer', 'rscards-maker' ); ?>
				</button>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<!-- Confetti Canvas -->
	<canvas id="rscard-confetti-canvas"></canvas>

	<!-- Hidden Canvas for High-Res Client Download -->
	<canvas id="rscard-download-canvas" width="800" height="530" style="display: none;"></canvas>

	<script src="<?php echo esc_url( RSCARDS_MAKER_URL . 'public/js/rscards-qrcode.js?ver=' . RSCARDS_MAKER_VERSION ); ?>"></script>
	<script src="<?php echo esc_url( RSCARDS_MAKER_URL . 'public/js/card-renderer.js?ver=' . RSCARDS_MAKER_VERSION ); ?>"></script>
	<script>
	(function() {
		var cardData = <?php echo wp_json_encode( array( 'src' => $image_url, 'message' => $message, 'sender' => $sender_name, 'font' => $font_family, 'size' => $font_size, 'color' => $text_color, 'box' => Rscards_Maker_Cards::get_text_box( $card_id ), 'borderSize' => $card['border_size'] ?? 0, 'borderColor' => $card['border_color'] ?? '#000000', 'effect' => $text_effect ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ); ?>;
		var messageBox = document.querySelector('.rscard-card-message-box');
		if (messageBox) {
			var rendered = rsCardRenderer.mount(messageBox.parentNode);
			rsCardRenderer.draw(rendered, cardData).then(function() { messageBox.style.visibility = 'hidden'; }).catch(function() { rendered.remove(); });
		}
		var soundEnabled = true;
		var audioCtx = null;

		// Play pleasant holiday chime using Web Audio API
		function playHolidayChime() {
			if (!soundEnabled) return;
			try {
				if (!audioCtx) {
					audioCtx = new (window.AudioContext || window.webkitAudioContext)();
				}
				if (audioCtx.state === 'suspended') {
					audioCtx.resume();
				}
				var notes = [523.25, 659.25, 783.99, 1046.50]; // C5, E5, G5, C6
				notes.forEach(function(freq, i) {
					var osc = audioCtx.createOscillator();
					var gain = audioCtx.createGain();
					osc.type = 'sine';
					osc.frequency.setValueAtTime(freq, audioCtx.currentTime + (i * 0.13));
					gain.gain.setValueAtTime(0.18, audioCtx.currentTime + (i * 0.13));
					gain.gain.exponentialRampToValueAtTime(0.0001, audioCtx.currentTime + (i * 0.13) + 1.6);
					osc.connect(gain);
					gain.connect(audioCtx.destination);
					osc.start(audioCtx.currentTime + (i * 0.13));
					osc.stop(audioCtx.currentTime + (i * 0.13) + 1.6);
				});
			} catch(e) {}
		}

		// Sound Mute Toggle
		var muteBtn = document.getElementById('rscard-mute-btn');
		var soundIcon = document.getElementById('rscard-sound-icon');
		var soundText = document.getElementById('rscard-sound-text');
		if (muteBtn) {
			muteBtn.addEventListener('click', function() {
				soundEnabled = !soundEnabled;
				soundIcon.textContent = soundEnabled ? '🔊' : '🔇';
				soundText.textContent = soundEnabled ? 'Sound On' : 'Sound Off';
			});
		}

		// Confetti System
		function launchConfetti() {
			if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
			var canvas = document.getElementById('rscard-confetti-canvas');
			if (!canvas) return;
			var ctx = canvas.getContext('2d');
			canvas.width = window.innerWidth;
			canvas.height = window.innerHeight;

			var particles = [];
			var colors = ['#f59e0b', '#ef4444', '#10b981', '#3b82f6', '#ec4899', '#ffffff', '#ffd700'];

			for (var i = 0; i < 90; i++) {
				particles.push({
					x: canvas.width / 2,
					y: canvas.height / 2,
					r: Math.random() * 6 + 3,
					color: colors[Math.floor(Math.random() * colors.length)],
					vx: (Math.random() - 0.5) * 14,
					vy: (Math.random() - 0.8) * 14,
					gravity: 0.25,
					alpha: 1,
					decay: Math.random() * 0.015 + 0.008
				});
			}

			function animate() {
				ctx.clearRect(0, 0, canvas.width, canvas.height);
				var active = false;
				particles.forEach(function(p) {
					p.x += p.vx;
					p.y += p.vy;
					p.vy += p.gravity;
					p.alpha -= p.decay;
					if (p.alpha > 0) {
						active = true;
						ctx.save();
						ctx.globalAlpha = p.alpha;
						ctx.fillStyle = p.color;
						ctx.beginPath();
						ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
						ctx.fill();
						ctx.restore();
					}
				});
				if (active) {
					requestAnimationFrame(animate);
				} else {
					ctx.clearRect(0, 0, canvas.width, canvas.height);
				}
			}
			animate();
		}

		// 3D Envelope Animation Handler
		var animEnvelope = document.getElementById('rscard-envelope-3d');
		var animFlapTop = document.getElementById('rscard-env-flap-top');
		var animCard = document.getElementById('rscard-sliding-card');
		var playBtn = document.getElementById('rscard-env-play-btn');
		var replayBtn = document.getElementById('rscard-replay-btn');
		var actionsToolbar = document.getElementById('rscard-recipient-actions');
		var envFront = document.getElementById('rscard-env-front');

		var animTimers = [];

		function clearTimers() {
			animTimers.forEach(function(t) { clearTimeout(t); });
			animTimers = [];
		}

		function resetOpening() {
			clearTimers();
			if (animEnvelope) animEnvelope.classList.remove('is-flipped', 'is-dismissed');
			if (animFlapTop) animFlapTop.classList.remove('is-open');
			if (animCard) animCard.classList.remove('is-extracted', 'is-centered');
			if (playBtn) playBtn.style.display = 'flex';
			if (replayBtn) replayBtn.style.display = 'none';
			if (actionsToolbar) actionsToolbar.style.display = 'none';
		}

		function startOpening() {
			if (!animEnvelope || !animCard) return;
			clearTimers();

			if (playBtn) playBtn.style.display = 'none';
			if (replayBtn) replayBtn.style.display = 'none';
			playHolidayChime();

			if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
				animEnvelope.classList.add('is-flipped', 'is-dismissed');
				if (animFlapTop) animFlapTop.classList.add('is-open');
				animCard.classList.add('is-extracted', 'is-centered');
				if (replayBtn) replayBtn.style.display = 'flex';
				if (actionsToolbar) actionsToolbar.style.display = 'flex';
				if (replayBtn) replayBtn.focus();
				return;
			}
			// 1. Flip 180deg
			animEnvelope.classList.add('is-flipped');

			// 2. Unfold Top Flap
			animTimers.push(setTimeout(function() {
				if (animFlapTop) animFlapTop.classList.add('is-open');
			}, 750));

			// 3. Slide Card Out
			animTimers.push(setTimeout(function() {
				if (animCard) animCard.classList.add('is-extracted');
			}, 1300));

			// 4. Envelope Drops & Card Centers
			animTimers.push(setTimeout(function() {
				if (animEnvelope) animEnvelope.classList.add('is-dismissed');
				if (animCard) animCard.classList.add('is-centered');
				if (replayBtn) replayBtn.style.display = 'flex';
				if (actionsToolbar) actionsToolbar.style.display = 'flex';
				launchConfetti();
			}, 2150));
		}

		if (playBtn) {
			playBtn.addEventListener('click', function(e) {
				e.stopPropagation();
				startOpening();
			});
		}

		if (envFront) {
			envFront.addEventListener('click', startOpening);
			envFront.addEventListener('keydown', function(e) {
				if (e.key === 'Enter' || e.key === ' ') {
					e.preventDefault();
					startOpening();
				}
			});
		}

		if (replayBtn) {
			replayBtn.addEventListener('click', function(e) {
				e.stopPropagation();
				resetOpening();
				setTimeout(function() {
					startOpening();
				}, 300);
			});
		}

		// Same renderer as the maker preview and export.
		var downloadBtn = document.getElementById('rscard-download-btn');
		if (downloadBtn) {
			downloadBtn.addEventListener('click', async function() {
				downloadBtn.disabled = true;
				try {
					var canvas = document.getElementById('rscard-download-canvas');
					await rsCardRenderer.draw(canvas, cardData);
					var link = document.createElement('a');
					link.download = 'greeting-card.png'; link.href = canvas.toDataURL('image/png'); link.click();
				} catch (error) { alert(error.message); }
				finally { downloadBtn.disabled = false; }
			});
		}

		// QR Code Modal (Pro)
		var qrBtn = document.getElementById('rscard-qr-btn');
		var qrModal = document.getElementById('rscard-qr-modal');
		var qrClose = document.getElementById('rscard-qr-close');
		var qrCanvas = document.getElementById('rscard-qr-canvas');
		var qrPrintBtn = document.getElementById('rscard-print-btn');

		if (qrBtn && qrModal && qrCanvas) {
			qrBtn.addEventListener('click', function(e) {
				e.preventDefault();
				qrModal.style.display = 'flex';
				if (typeof window.rsDrawQRCode === 'function') {
					window.rsDrawQRCode(qrCanvas, window.location.href, 200, '#0f172a', '#ffffff');
				}
			});
		}

		if (qrClose && qrModal) {
			qrClose.addEventListener('click', function() {
				qrModal.style.display = 'none';
			});
			qrModal.addEventListener('click', function(e) {
				if (e.target === qrModal) {
					qrModal.style.display = 'none';
				}
			});
		}

		if (qrPrintBtn) {
			qrPrintBtn.addEventListener('click', function() {
				window.print();
			});
		}
	})();
	</script>
</body>
</html>
<?php
exit;
