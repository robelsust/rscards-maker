<?php
/**
 * Optional WooCommerce eCard Integration Module
 *
 * @since      1.2.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rscards_Maker_WooCommerce {

	/**
	 * Initialize WooCommerce hooks if WooCommerce is active and feature enabled.
	 */
	public static function init() {
		if ( ! class_exists( 'WooCommerce' ) ) {
			return;
		}

		if ( ! get_option( 'rscards_maker_enable_woocommerce', 1 ) ) {
			return;
		}

		// Checkout field
		add_action( 'woocommerce_after_order_notes', array( __CLASS__, 'render_checkout_ecard_fields' ) );
		add_action( 'woocommerce_checkout_create_order', array( __CLASS__, 'save_checkout_ecard_meta' ) );
		add_action( 'woocommerce_checkout_process', array( __CLASS__, 'validate_checkout' ) );
		add_action( 'woocommerce_order_status_completed', array( __CLASS__, 'send_order_ecard' ) );
	}

	/**
	 * Display eCard options on WooCommerce checkout.
	 */
	public static function render_checkout_ecard_fields( $checkout ) {
		$cards = Rscards_Maker_Cards::get_active_cards();
		if ( empty( $cards ) ) {
			return;
		}
		?>
		<div class="rscards-woo-checkout-section" style="background: #f8fafc; border: 1px solid #e2e8f0; padding: 20px; border-radius: 12px; margin-top: 24px;">
			<h3 style="margin-top: 0; font-size: 18px; display: flex; align-items: center; gap: 8px;">
				<span>💌</span> <?php esc_html_e( 'Attach a Digital Holiday eCard to this Gift', 'rscards-maker' ); ?>
			</h3>
			<p style="font-size: 13.5px; color: #64748b; margin-bottom: 16px;">
				<?php esc_html_e( 'Include a personalized holiday greeting card sent directly to your gift recipient.', 'rscards-maker' ); ?>
			</p>

			<p class="form-row form-row-wide">
				<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox" style="font-weight: 600;">
					<input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="rscards_attach_ecard" id="rscards_attach_ecard" value="1" />
					<span><?php esc_html_e( 'Yes, send a digital greeting card with this order', 'rscards-maker' ); ?></span>
				</label>
			</p>

			<div id="rscards-woo-fields" style="display: none; margin-top: 15px; border-top: 1px solid #e2e8f0; padding-top: 15px;">
				<p class="form-row form-row-first">
					<label for="rscards_woo_recipient_email"><?php esc_html_e( 'Recipient Email', 'rscards-maker' ); ?> <span class="required">*</span></label>
					<input type="email" class="input-text" name="rscards_woo_recipient_email" id="rscards_woo_recipient_email" placeholder="friend@example.com" />
				</p>
				<p class="form-row form-row-last">
					<label for="rscards_woo_card_id"><?php esc_html_e( 'Card Design', 'rscards-maker' ); ?></label>
					<select name="rscards_woo_card_id" id="rscards_woo_card_id" class="select" style="width: 100%;">
						<?php foreach ( $cards as $cid => $card ) : ?>
							<option value="<?php echo esc_attr( $cid ); ?>"><?php echo esc_html( $card['title'] ); ?></option>
						<?php endforeach; ?>
					</select>
				</p>
				<div class="clear"></div>
				<p class="form-row form-row-wide">
					<label for="rscards_woo_message"><?php esc_html_e( 'Greeting Message', 'rscards-maker' ); ?></label>
					<textarea name="rscards_woo_message" id="rscards_woo_message" class="input-text" rows="3" placeholder="<?php esc_attr_e( 'Wishing you a joyful holiday season!', 'rscards-maker' ); ?>"></textarea>
				</p>
			</div>

			<script>
			document.addEventListener('DOMContentLoaded', function() {
				var chk = document.getElementById('rscards_attach_ecard');
				var fields = document.getElementById('rscards-woo-fields');
				if (chk && fields) {
					chk.addEventListener('change', function() {
						fields.style.display = this.checked ? 'block' : 'none';
					});
				}
			});
			</script>
		</div>
		<?php
	}

	/**
	 * Save eCard checkout meta on order creation.
	 */
	public static function validate_checkout() {
		if ( empty( $_POST['rscards_attach_ecard'] ) ) { return; }
		$email = isset( $_POST['rscards_woo_recipient_email'] ) && is_string( $_POST['rscards_woo_recipient_email'] ) ? wp_unslash( $_POST['rscards_woo_recipient_email'] ) : '';
		if ( ! is_email( $email ) ) { wc_add_notice( __( 'Enter a valid eCard recipient email.', 'rscards-maker' ), 'error' ); }
	}

	public static function save_checkout_ecard_meta( $order ) {
		if ( empty( $_POST['rscards_attach_ecard'] ) ) { return; }
		$order->update_meta_data( '_rscards_attach_ecard', 1 );
		$order->update_meta_data( '_rscards_card_id', isset( $_POST['rscards_woo_card_id'] ) ? absint( $_POST['rscards_woo_card_id'] ) : 1 );
		$order->update_meta_data( '_rscards_recipient_email', sanitize_email( wp_unslash( $_POST['rscards_woo_recipient_email'] ?? '' ) ) );
		$order->update_meta_data( '_rscards_message', sanitize_textarea_field( wp_unslash( $_POST['rscards_woo_message'] ?? '' ) ) );
	}

	public static function send_order_ecard( $order_id ) {
		global $wpdb;
		$order = wc_get_order( $order_id );
		if ( ! $order || ! $order->get_meta( '_rscards_attach_ecard' ) || $order->get_meta( '_rscards_sent' ) ) { return; }
		$table = $wpdb->prefix . 'rscards_submissions';
		$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE order_id = %d", $order_id ) );
		if ( ! $id ) {
			$card_id = (int) $order->get_meta( '_rscards_card_id' );
			$card = Rscards_Maker_Cards::get( $card_id );
			$data = Rscards_Maker_Delivery::validate( array(
				'card_id' => $card_id, 'sender_name' => $order->get_formatted_billing_full_name(),
				'sender_email' => $order->get_billing_email(), 'recipient_email' => $order->get_meta( '_rscards_recipient_email' ),
				'message' => $order->get_meta( '_rscards_message' ) ?: ( $card['default_text'] ?? '' ),
				'font_family' => $card['default_font'] ?? 'Dancing Script', 'font_size' => $card['default_size'] ?? 22,
				'text_color' => $card['default_color'] ?? '#1e293b',
			) );
			if ( is_wp_error( $data ) ) { $order->add_order_note( $data->get_error_message() ); return; }
			$data['order_id'] = $order_id;
			$id = Rscards_Maker_Delivery::create( $data );
			if ( is_wp_error( $id ) ) {
				// A concurrent completion may already have inserted this order's unique card.
				$id = (int) $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table WHERE order_id = %d", $order_id ) );
				if ( ! $id ) { $order->add_order_note( __( 'The eCard could not be saved. No card email was sent.', 'rscards-maker' ) ); return; }
			}
		}
		$order->update_meta_data( '_rscards_submission_id', $id );
		$order->save();
		$result = Rscards_Maker_Delivery::dispatch( $id, new Rscards_Maker_Public( 'rscards-maker', RSCARDS_MAKER_VERSION ) );
		if ( ! is_wp_error( $result ) ) {
			if ( 'sent' === $result['status'] ) { $order->update_meta_data( '_rscards_sent', 1 ); $order->save(); }
			$order->add_order_note( sprintf( __( 'eCard delivery status: %s. See the card submissions screen for recipient results.', 'rscards-maker' ), $result['status'] ) );
		}
	}
}
