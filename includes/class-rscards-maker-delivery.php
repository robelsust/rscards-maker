<?php
/** Shared validation, persistence and delivery for all card entry points. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

class Rscards_Maker_Delivery {
	/** Validate unslashed input. Public callers must also verify their nonce. */
	public static function validate( $input ) {
		foreach ( $input as $value ) {
			if ( ! is_scalar( $value ) && null !== $value ) {
				return new WP_Error( 'fields', __( 'Invalid form fields.', 'rscards-maker' ) );
			}
		}
		$input = wp_parse_args( $input, array( 'card_id' => 1, 'sender_name' => '', 'sender_email' => '', 'recipient_email' => '', 'message' => '', 'font_family' => 'Dancing Script', 'font_size' => 24, 'text_color' => '#1e293b', 'send_mode' => 'instant', 'schedule_date' => '', 'photo_data' => '', 'text_effect' => 'normal' ) );

		$is_pro = class_exists( 'Rscards_Maker_Pro' ) && Rscards_Maker_Pro::is_pro_active();

		// Handle Custom Photo Card upload (Pro feature)
		if ( ! empty( $input['photo_data'] ) ) {
			if ( $is_pro ) {
				if ( preg_match( '/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/i', (string) $input['photo_data'], $matches ) ) {
					$ext = strtolower( $matches[1] );
					if ( 'jpeg' === $ext ) { $ext = 'jpg'; }
					$image_bytes = base64_decode( $matches[2] );
					if ( $image_bytes && strlen( $image_bytes ) <= 8 * 1024 * 1024 ) {
						$filename = 'photocard-' . wp_generate_password( 12, false ) . '.' . $ext;
						$upload   = wp_upload_bits( $filename, null, $image_bytes );
						if ( empty( $upload['error'] ) && ! empty( $upload['url'] ) ) {
							$custom_id = Rscards_Maker_Cards::add_custom_card( array(
								'title'          => sanitize_text_field( $input['sender_name'] ) . "'s Photo Card",
								'category'       => 'custom',
								'category_label' => __( 'Photo Card', 'rscards-maker' ),
								'image_url'      => $upload['url'],
								'accent'         => '#8b5cf6',
								'default_text'   => sanitize_textarea_field( $input['message'] ),
							) );
							if ( $custom_id ) {
								$input['card_id'] = $custom_id;
							}
						}
					}
				}
			}
		}

		$card = Rscards_Maker_Cards::get( absint( $input['card_id'] ) );
		if ( ! $card ) { return new WP_Error( 'card', __( 'Please select an available card.', 'rscards-maker' ) ); }
		$name = sanitize_text_field( $input['sender_name'] );
		$message = sanitize_textarea_field( $input['message'] );
		$email = trim( $input['sender_email'] );
		if ( '' === $name || '' === trim( $message ) || ! is_email( $email ) || strlen( $email ) > 100 ) {
			return new WP_Error( 'fields', __( 'Enter your name, a valid sender email, and a message.', 'rscards-maker' ) );
		}
		if ( strlen( $name ) > 200 || strlen( $message ) > 5000 || strlen( $input['recipient_email'] ) > 2000 ) {
			return new WP_Error( 'length', __( 'Use a name under 200 bytes, a message under 5,000 bytes, and at most 10 recipients.', 'rscards-maker' ) );
		}
		$recipients = array();
		foreach ( preg_split( '/[\r\n,]+/', $input['recipient_email'] ) as $candidate ) {
			$candidate = strtolower( trim( $candidate ) );
			if ( '' === $candidate ) { continue; }
			if ( ! is_email( $candidate ) || strlen( $candidate ) > 100 ) {
				return new WP_Error( 'recipient', __( 'Every recipient must have a valid email address.', 'rscards-maker' ) );
			}
			$recipients[ $candidate ] = 'pending';
		}
		if ( ! count( $recipients ) ) {
			return new WP_Error( 'recipients', __( 'Enter at least one recipient email address.', 'rscards-maker' ) );
		}

		$max_recipients = $is_pro ? 99999 : ( class_exists( 'Rscards_Maker_Pro' ) ? Rscards_Maker_Pro::limit( 'max_recipients', 5 ) : 5 );
		if ( count( $recipients ) > $max_recipients ) {
			/* translators: %d: maximum number of recipients allowed */
			return new WP_Error( 'recipients', sprintf( __( 'You may enter up to %d recipients per card.', 'rscards-maker' ), $max_recipients ) );
		}
		if ( ! in_array( $input['send_mode'], array( 'instant', 'scheduled' ), true ) ) {
			return new WP_Error( 'schedule', __( 'Choose a valid delivery mode.', 'rscards-maker' ) );
		}
		$schedule = null;
		if ( 'scheduled' === $input['send_mode'] ) {
			$date = DateTimeImmutable::createFromFormat( '!Y-m-d\TH:i', $input['schedule_date'], wp_timezone() );
			if ( ! $date || $date->format( 'Y-m-d\TH:i' ) !== $input['schedule_date'] || $date->getTimestamp() <= time() ) {
				return new WP_Error( 'schedule', __( 'Choose a valid future date and time in the displayed site timezone.', 'rscards-maker' ) );
			}
			$schedule = gmdate( 'Y-m-d H:i:s', $date->getTimestamp() );
		}
		$fonts = Rscards_Maker_Cards::get_fonts();
		$chosen_font = isset( $fonts[ $input['font_family'] ] ) ? $input['font_family'] : 'Dancing Script';
		$chosen_effect = sanitize_key( $input['text_effect'] ?? 'normal' );
		if ( in_array( $chosen_effect, array( 'gold_foil', 'glow', 'shadow' ), true ) ) {
			$chosen_font .= '|' . $chosen_effect;
		}

		return array(
			'image_id' => absint( $input['card_id'] ), 'name' => $name, 'sender_email' => $email,
			'recipient_email' => implode( ', ', array_keys( $recipients ) ), 'message' => $message,
			'font_family' => $chosen_font,
			'font_size' => min( 36, max( 18, (int) $input['font_size'] ) ),
			'text_color' => sanitize_hex_color( $input['text_color'] ) ?: '#1e293b',
			'view_token' => wp_generate_password( 32, false ), 'status' => $schedule ? 'scheduled' : 'pending',
			'schedule_date' => $schedule, 'delivery_results' => wp_json_encode( $recipients ),
			'time' => current_time( 'mysql' ),
		);
	}

	/** Atomic fixed-window quotas, shared by AJAX and standard POST. */
	private static function take_quota( $identity, $limit, $seconds ) {
		global $wpdb;
		$key = 'rscards_quota_' . hash_hmac( 'sha256', $identity, wp_salt( 'nonce' ) );
		for ( $attempt = 0; $attempt < 5; $attempt++ ) {
			$old = $wpdb->get_var( $wpdb->prepare( "SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", $key ) );
			$bucket = $old ? json_decode( $old, true ) : null;
			if ( ! is_array( $bucket ) || $bucket['expires'] <= time() ) { $bucket = array( 'expires' => time() + $seconds, 'count' => 0 ); }
			if ( $bucket['count'] >= $limit ) { return false; }
			$bucket['count']++;
			$new = wp_json_encode( $bucket );
			if ( null === $old ) {
				if ( add_option( $key, $new, '', false ) ) { return true; }
			} elseif ( 1 === $wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->options} SET option_value = %s WHERE option_name = %s AND option_value = %s", $new, $key, $old ) ) ) {
				wp_cache_delete( $key, 'options' );
				return true;
			}
		}
		return false;
	}

	public static function public_guard( $data ) {
		if ( get_option( 'rscards_maker_require_login', 0 ) ) {
			$user = wp_get_current_user();
			if ( ! $user->exists() || 0 !== strcasecmp( $user->user_email, $data['sender_email'] ) ) {
				return new WP_Error( 'verification', __( 'Sign in and use your account email address to send a card.', 'rscards-maker' ) );
			}
		}
		// Integrations can require additional verification before consuming quotas.
		$verification = apply_filters( 'rscards_maker_verify_submission', true, $data );
		if ( is_wp_error( $verification ) ) { return $verification; }
		if ( true !== $verification ) { return new WP_Error( 'verification', __( 'Sender verification is required.', 'rscards-maker' ) ); }
		$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? $_SERVER['REMOTE_ADDR'] : 'unknown';
		if ( ! self::take_quota( 'ip:' . $ip, 5, HOUR_IN_SECONDS ) || ! self::take_quota( 'sender:' . strtolower( $data['sender_email'] ), 10, HOUR_IN_SECONDS ) || ! self::take_quota( 'site', 100, DAY_IN_SECONDS ) ) {
			return new WP_Error( 'quota', __( 'The sending limit has been reached. Please try again later.', 'rscards-maker' ) );
		}
		return true;
	}

	public static function create( $data ) {
		global $wpdb;
		if ( ! $wpdb->insert( $wpdb->prefix . 'rscards_submissions', $data ) ) {
			return new WP_Error( 'save', __( 'Could not save the card. No email was sent.', 'rscards-maker' ) );
		}
		return (int) $wpdb->insert_id;
	}

	/** Claim before dispatch. Ambiguous interrupted sends are never retried automatically. */
	public static function dispatch( $id, $handler ) {
		global $wpdb;
		$table = $wpdb->prefix . 'rscards_submissions';
		$now = gmdate( 'Y-m-d H:i:s' );
		$claimed = $wpdb->query( $wpdb->prepare( "UPDATE $table SET status = 'processing', claimed_at = %s WHERE id = %d AND (status = 'pending' OR (status = 'scheduled' AND schedule_date <= %s))", $now, $id, $now ) );
		if ( 1 !== $claimed ) { return new WP_Error( 'claim', __( 'This card is already being processed or is not due yet.', 'rscards-maker' ) ); }
		$row = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table WHERE id = %d", $id ), ARRAY_A );
		if ( ! $row ) { return new WP_Error( 'save', __( 'Could not read the saved card.', 'rscards-maker' ) ); }
		$results = json_decode( $row['delivery_results'] ?? '', true );
		if ( ! is_array( $results ) || ! $results ) {
			$results = array();
			foreach ( preg_split( '/[\r\n,]+/', $row['recipient_email'] ) as $email ) {
				$email = strtolower( trim( $email ) );
				if ( is_email( $email ) ) { $results[ $email ] = 'pending'; }
			}
		}
		foreach ( $results as $email => $state ) {
			if ( 'pending' !== $state ) { continue; }
			$results[ $email ] = 'sending';
			if ( false === $wpdb->update( $table, array( 'delivery_results' => wp_json_encode( $results ), 'claimed_at' => gmdate( 'Y-m-d H:i:s' ) ), array( 'id' => $id, 'status' => 'processing' ) ) ) {
				return new WP_Error( 'save', __( 'Delivery stopped because its progress could not be saved.', 'rscards-maker' ) );
			}
			try {
				$sent = $handler->send_html_card_email( $row['image_id'], $row['name'], $row['sender_email'], $email, $row['message'], $row['view_token'], $row['font_family'], $row['text_color'] );
				$results[ $email ] = $sent ? 'sent' : 'failed';
			} catch ( Throwable $error ) {
				$results[ $email ] = 'uncertain';
			}
			if ( false === $wpdb->update( $table, array( 'delivery_results' => wp_json_encode( $results ) ), array( 'id' => $id, 'status' => 'processing' ) ) ) {
				return new WP_Error( 'save', __( 'Delivery results could not be saved. Do not resubmit without checking the submission.', 'rscards-maker' ) );
			}
		}
		$sent = count( array_filter( $results, function ( $state ) { return 'sent' === $state; } ) );
		$status = in_array( 'uncertain', $results, true ) || in_array( 'sending', $results, true ) ? 'uncertain' : ( $sent === count( $results ) && $sent > 0 ? 'sent' : ( $sent > 0 ? 'partial' : 'failed' ) );
		if ( false === $wpdb->update( $table, array( 'status' => $status ), array( 'id' => $id, 'status' => 'processing' ) ) ) {
			return new WP_Error( 'save', __( 'Could not save the final delivery status. Check the submission before trying again.', 'rscards-maker' ) );
		}
		return array( 'status' => $status, 'sent_count' => $sent, 'failed_count' => count( $results ) - $sent, 'results' => $results );
	}
}
