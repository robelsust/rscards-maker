<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @since      1.0.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/public
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rscards_Maker_Public {

	/**
	 * The ID of this plugin.
	 *
	 * @var string
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @var string
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @param string $plugin_name The name of the plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;

		add_shortcode( 'rs-cards-maker', array( $this, 'rscards_maker_shortcode' ) );
		add_shortcode( 'rscards_maker', array( $this, 'rscards_maker_shortcode' ) );

		// Intercept recipient viewing URL (?rscard_view=TOKEN)
		add_action( 'template_redirect', array( $this, 'maybe_render_recipient_view' ), 1 );

		// AJAX card delivery & scheduling
		add_action( 'wp_ajax_rscards_send_card', array( $this, 'ajax_send_card' ) );
		add_action( 'wp_ajax_nopriv_rscards_send_card', array( $this, 'ajax_send_card' ) );

		// Standard POST fallback handler
		add_action( 'init', array( $this, 'handle_post_submission' ) );
	}

	/**
	 * Render recipient envelope reveal view when ?rscard_view=TOKEN is present.
	 *
	 * @since 1.2.0
	 */
	public function maybe_render_recipient_view() {
		if ( isset( $_GET['rscard_view'] ) && ! empty( $_GET['rscard_view'] ) ) {
			include RSCARDS_MAKER_DIR . 'public/partials/rscards-maker-recipient-view.php';
			exit;
		}
	}

	/**
	 * Shortcode function to display the greeting card creator.
	 *
	 * @param array $atts Shortcode attributes.
	 * @return string HTML content.
	 */
	public function rscards_maker_shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'category'      => 'all',
				'categories'    => '',
				'title'         => '',
				'include'       => '',
				'exclude'       => '',
				'cards'         => '',
				'ids'           => '',
				'hide_defaults' => '',
			),
			$atts,
			'rs-cards-maker'
		);

		$this->enqueue_styles( true );
		$this->enqueue_scripts( true );
		ob_start();
		include RSCARDS_MAKER_DIR . 'public/partials/rscards-maker-public-display.php';
		return ob_get_clean();
	}

	/**
	 * Handle AJAX form submission for sending or scheduling a greeting card.
	 *
	 * @since 1.1.0
	 */
	public function ajax_send_card() {
		check_ajax_referer( 'rscards_public_nonce_action', 'nonce' );
		$result = $this->submit_card( wp_unslash( $_POST ) );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ) );
		}
		if ( in_array( $result['status'], array( 'failed', 'uncertain' ), true ) ) { wp_send_json_error( $result ); }
		wp_send_json_success( $result );
	}

	/** Both frontend transports share validation, quotas and delivery. */
	public function submit_card( $input ) {
		$data = Rscards_Maker_Delivery::validate( $input );
		if ( is_wp_error( $data ) ) { return $data; }
		$guard = Rscards_Maker_Delivery::public_guard( $data );
		if ( is_wp_error( $guard ) ) { return $guard; }
		$id = Rscards_Maker_Delivery::create( $data );
		if ( is_wp_error( $id ) ) { return $id; }
		$is_scheduled = 'scheduled' === $data['status'];
		$result = array( 'status' => 'scheduled', 'sent_count' => 0, 'failed_count' => 0 );
		if ( ! $is_scheduled ) {
			$result = Rscards_Maker_Delivery::dispatch( $id, $this );
			if ( is_wp_error( $result ) ) { return $result; }
		}
		if ( $is_scheduled ) {
			$msg = sprintf( __( 'Card queued for %s. Delivery runs hourly and may occur later.', 'rscards-maker' ), wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) . ' T', strtotime( $data['schedule_date'] . ' UTC' ) ) );
		} elseif ( 'uncertain' === $result['status'] ) {
			$msg = __( 'Delivery could not be confirmed. Contact the site administrator before trying again.', 'rscards-maker' );
		} else {
			$msg = sprintf( __( 'Accepted for sending: %1$d recipient(s). Failed: %2$d. Acceptance does not guarantee inbox delivery.', 'rscards-maker' ), $result['sent_count'], $result['failed_count'] );
		}
		$view_url = add_query_arg( 'rscard_view', $data['view_token'], home_url( '/' ) );
		return array_merge( $result, array(
			'message' => $msg, 'view_url' => $view_url, 'is_scheduled' => $is_scheduled,
			'whatsapp_url' => 'https://api.whatsapp.com/send?text=' . rawurlencode( sprintf( __( 'A greeting card from %s: %s', 'rscards-maker' ), $data['name'], $view_url ) ),
		) );
	}

	public function handle_post_submission() {
		if ( ! isset( $_POST['rscard_standard_send'] ) || wp_doing_ajax() ) { return; }
		if ( ! isset( $_POST['rscards_nonce'] ) || ! is_string( $_POST['rscards_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['rscards_nonce'] ) ), 'rscards_public_nonce_action' ) ) {
			wp_die( esc_html__( 'The form expired. Reload the page and try again.', 'rscards-maker' ), '', array( 'response' => 403 ) );
		}
		$input = wp_unslash( $_POST );
		foreach ( array( 'rscardselectimage' => 'card_id', 'rscardname' => 'sender_name', 'rscardsender_email' => 'sender_email', 'rscardrecipient_email' => 'recipient_email', 'rscardmessage' => 'message' ) as $old => $new ) {
			if ( ! isset( $input[ $new ] ) && isset( $input[ $old ] ) ) { $input[ $new ] = $input[ $old ]; }
		}
		$result = $this->submit_card( $input );
		if ( is_wp_error( $result ) ) { wp_die( esc_html( $result->get_error_message() ), '', array( 'response' => 400, 'back_link' => true ) ); }
		$url = remove_query_arg( 'rscard_status', wp_get_referer() ?: home_url( '/' ) );
		wp_safe_redirect( add_query_arg( 'rscard_status', $result['status'], $url ) );
		exit;
	}

	/**
	 * Deliver the greeting card via HTML email with direct recipient 3D link.
	 *
	 * @since 1.2.0
	 * @param int    $card_id         Card template ID.
	 * @param string $sender_name     Sender's name.
	 * @param string $sender_email    Sender's email.
	 * @param string $recipient_email Recipient's email.
	 * @param string $message         Personal message.
	 * @param string $view_token      View token.
	 * @param string $font_family     Font family.
	 * @param string $text_color      Text color.
	 * @return bool True on success, false on failure.
	 */
	public function send_html_card_email( $card_id, $sender_name, $sender_email, $recipient_email, $message, $view_token = '', $font_family = 'Dancing Script', $text_color = '#1e293b' ) {
		$card      = Rscards_Maker_Cards::get( $card_id );
		$card_name = $card ? $card['title'] : __( 'Holiday Greeting Card', 'rscards-maker' );
		$image_url = Rscards_Maker_Cards::get_image_url( $card_id );
		$accent    = $card && ! empty( $card['accent'] ) ? $card['accent'] : '#2563eb';
		$site_name = get_bloginfo( 'name' );
		$site_url  = home_url();

		// Subject
		$custom_subject = get_option( 'rscards_maker_email_subject', '' );
		if ( ! empty( $custom_subject ) ) {
			$subject = sprintf( '%s — from %s', $custom_subject, $sender_name );
		} else {
			$subject = sprintf( __( '🎅 %s sent you an interactive greeting card!', 'rscards-maker' ), $sender_name );
		}

		$view_link = ! empty( $view_token ) ? add_query_arg( 'rscard_view', $view_token, home_url( '/' ) ) : home_url();

		// Responsive HTML Email
		$body  = '<!DOCTYPE html>';
		$body .= '<html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
		$body .= '<title>' . esc_html( $subject ) . '</title></head>';
		$body .= '<body style="margin: 0; padding: 30px 10px; background-color: #0f172a; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif;">';
		$body .= '<table role="presentation" width="100%" border="0" cellspacing="0" cellpadding="0">';
		$body .= '<tr><td align="center">';
		$body .= '<div style="max-width: 620px; margin: 0 auto; background: #1e293b; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border: 1px solid #334155;">';

		// Card Preview Image
		if ( ! empty( $image_url ) ) {
			$body .= '<div style="width: 100%; text-align: center; background: #0b0f19;">';
			$body .= '<a href="' . esc_url( $view_link ) . '" target="_blank" style="display: block;">';
			$body .= '<img src="' . esc_url( $image_url ) . '" alt="' . esc_attr( $card_name ) . '" style="width: 100%; max-width: 620px; height: auto; display: block; border-top-left-radius: 16px; border-top-right-radius: 16px;" />';
			$body .= '</a>';
			$body .= '</div>';
		}

		// Message Container
		$body .= '<div style="padding: 32px 30px; color: #f8fafc; text-align: center;">';
		$body .= '<h2 style="margin: 0 0 10px 0; color: #f59e0b; font-size: 24px; font-weight: 700;">✨ ' . esc_html__( 'You Received a Greeting Card!', 'rscards-maker' ) . '</h2>';
		$body .= '<p style="font-size: 15px; color: #cbd5e1; margin: 0 0 24px 0;"><strong>' . esc_html( $sender_name ) . '</strong> ' . esc_html__( 'has sent you a personalized holiday greeting.', 'rscards-maker' ) . '</p>';

		// Personal Message Quote Box
		$body .= '<div style="background: #0f172a; border-left: 4px solid ' . esc_attr( $accent ) . '; border-radius: 8px; padding: 20px; margin: 0 0 28px 0; text-align: left;">';
		$body .= '<p style="margin: 0; font-size: 16px; line-height: 1.6; color: #ffffff; font-style: italic;">"' . nl2br( esc_html( $message ) ) . '"</p>';
		$body .= '<div style="margin-top: 10px; font-size: 14px; font-weight: 600; color: #94a3b8; text-align: right;">— ' . esc_html( $sender_name ) . '</div>';
		$body .= '</div>';

		// Interactive Unseal Button
		$body .= '<div style="margin: 0 0 28px 0;">';
		$body .= '<a href="' . esc_url( $view_link ) . '" target="_blank" style="display: inline-block; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #ffffff; text-decoration: none; padding: 14px 32px; font-size: 16px; font-weight: 700; border-radius: 30px; box-shadow: 0 4px 14px rgba(37,99,235,0.4);">';
		$body .= '💌 ' . esc_html__( 'Open Your Interactive Card', 'rscards-maker' );
		$body .= '</a>';
		$body .= '</div>';

		// Footer Note
		$body .= '<p style="font-size: 12.5px; color: #64748b; margin: 0;">' . esc_html__( 'Delivered with holiday cheer via', 'rscards-maker' ) . ' <a href="' . esc_url( $site_url ) . '" style="color: #60a5fa; text-decoration: none;">' . esc_html( $site_name ) . '</a></p>';
		$body .= '</div></div></td></tr></table></body></html>';

		$from_name = get_option( 'rscards_maker_from_name', $site_name );
		if ( '' === trim( (string) $from_name ) ) {
			$from_name = $site_name;
		}
		$from_name_header   = preg_replace( '/[\r\n]+/', ' ', wp_strip_all_tags( (string) $from_name ) );
		$sender_name_header = preg_replace( '/[\r\n]+/', ' ', wp_strip_all_tags( (string) $sender_name ) );
		$from_email         = sanitize_email( (string) get_option( 'rscards_maker_from_email', '' ) );
		if ( empty( $from_email ) || ! is_email( $from_email ) ) {
			$from_email = sanitize_email( (string) get_option( 'admin_email' ) );
		}

		$headers = array(
			'Content-Type: text/html; charset=UTF-8',
			'From: ' . $from_name_header . ' <' . $from_email . '>',
			'Reply-To: ' . $sender_name_header . ' <' . sanitize_email( $sender_email ) . '>',
		);

		return wp_mail( $recipient_email, $subject, $body, $headers );
	}

	/**
	 * Register stylesheets for frontend.
	 */
	private function has_maker() {
		$post = get_post();
		return $post && ( has_shortcode( $post->post_content, 'rs-cards-maker' ) || has_shortcode( $post->post_content, 'rscards_maker' ) );
	}

	public function enqueue_styles( $force = false ) {
		if ( ! $force && ! $this->has_maker() ) { return; }
		wp_enqueue_style( 'google-fonts-festive', 'https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Cinzel:wght@600&family=Dancing+Script:wght@600;700&family=Great+Vibes&family=Lora:ital,wght@0,500;1,500&family=Montserrat:wght@500;700&family=Pacifico&family=Playfair+Display:ital,wght@0,600;1,600&family=Poppins:wght@500;600&family=Sacramento&display=swap', array(), $this->version );
		wp_enqueue_style( $this->plugin_name . '-public', RSCARDS_MAKER_URL . 'public/css/rscards-maker-public.css', array(), $this->version, 'all' );
	}

	/**
	 * Register JavaScript for frontend.
	 */
	public function enqueue_scripts( $force = false ) {
		if ( ! $force && ! $this->has_maker() ) { return; }
		wp_enqueue_script( 'rscards-qrcode', RSCARDS_MAKER_URL . 'public/js/rscards-qrcode.js', array(), $this->version, true );
		wp_enqueue_script( 'rscards-card-renderer', RSCARDS_MAKER_URL . 'public/js/card-renderer.js', array(), $this->version, true );
		wp_enqueue_script( $this->plugin_name . '-public', RSCARDS_MAKER_URL . 'public/js/rscards-maker-public.js', array( 'rscards-qrcode', 'rscards-card-renderer' ), $this->version, true );

		$is_pro = class_exists( 'Rscards_Maker_Pro' ) && Rscards_Maker_Pro::is_pro_active();

		wp_localize_script(
			$this->plugin_name . '-public',
			'rsCardsData',
			array(
				'ajax_url'        => admin_url( 'admin-ajax.php' ),
				'nonce'           => wp_create_nonce( 'rscards_public_nonce_action' ),
				'cards'           => Rscards_Maker_Cards::get_all(),
				'isPro'           => $is_pro,
				'enablePhotoCard' => $is_pro ? (bool) get_option( 'rscards_pro_enable_photo_card', 1 ) : false,
				'enableQr'        => $is_pro ? (bool) get_option( 'rscards_pro_enable_qr', 1 ) : false,
				'i18n'            => array(
					'sending'     => __( 'Delivering your greeting card...', 'rscards-maker' ),
					'scheduling'  => __( 'Scheduling your greeting card...', 'rscards-maker' ),
					'success'     => __( '🎉 Your greeting card was sent successfully!', 'rscards-maker' ),
					'error'       => __( 'Failed to send greeting card. Please check your inputs.', 'rscards-maker' ),
					'copied'      => __( 'Copied to clipboard!', 'rscards-maker' ),
					'download'    => __( 'Downloading Card...', 'rscards-maker' ),
				),
			)
		);
	}
}
