<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @since      1.0.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/admin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rscards_Maker_Admin {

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
	 * @param string $plugin_name The name of this plugin.
	 * @param string $version     The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {
		$this->plugin_name = $plugin_name;
		$this->version     = $version;
	}

	/**
	 * Register the custom admin menus.
	 *
	 * @since 1.0.0
	 */
	public function register_menu() {
		add_menu_page(
			__( 'RS Cards Maker', 'rscards-maker' ),
			__( 'RS Cards Maker', 'rscards-maker' ),
			'manage_options',
			'rs-cards-maker',
			array( $this, 'display_admin_page' ),
			'dashicons-index-card',
			26
		);

		add_submenu_page(
			'rs-cards-maker',
			__( 'All Cards', 'rscards-maker' ),
			__( 'All Cards', 'rscards-maker' ),
			'manage_options',
			'rs-cards-maker',
			array( $this, 'display_admin_page' )
		);

		add_submenu_page(
			'rs-cards-maker',
			__( 'Submissions Log', 'rscards-maker' ),
			__( 'Submissions Log', 'rscards-maker' ),
			'manage_options',
			'rs-cards-maker-submissions',
			array( $this, 'display_submissions_page' )
		);

		add_submenu_page(
			'rs-cards-maker',
			__( 'Settings', 'rscards-maker' ),
			__( 'Settings', 'rscards-maker' ),
			'manage_options',
			'rs-cards-maker-settings',
			array( $this, 'display_settings_page' )
		);

		// Pro / License tab
		$pro_label = Rscards_Maker_Pro::is_pro_active()
			? __( 'Pro License', 'rscards-maker' )
			: '<span style="color:#8b5cf6;font-weight:600;">👑 ' . esc_html__( 'Go Pro', 'rscards-maker' ) . '</span>';
		add_submenu_page(
			'rs-cards-maker',
			__( 'Pro License', 'rscards-maker' ),
			$pro_label,
			'manage_options',
			'rs-cards-maker-pro',
			array( $this, 'display_pro_page' )
		);

		// Hidden edit page
		add_submenu_page(
			null,
			__( 'Edit Card', 'rscards-maker' ),
			__( 'Edit Card', 'rscards-maker' ),
			'manage_options',
			'rs-cards-maker-edit',
			array( $this, 'display_edit_page' )
		);
	}

	/**
	 * Handle admin post actions (Save card, save settings, delete submission).
	 *
	 * @since 1.1.0
	 */
	public function handle_admin_actions() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		global $wpdb;

		// 1. Save Card Customization
		if ( isset( $_POST['rscard_admin_save_card'] ) ) {
			check_admin_referer( 'rscard_save_card_action', 'rscard_card_nonce' );

			$image_id     = isset( $_POST['image_id'] ) ? intval( $_POST['image_id'] ) : 1;
			$name         = isset( $_POST['card_title'] ) ? sanitize_text_field( wp_unslash( $_POST['card_title'] ) ) : '';
			$text_color   = isset( $_POST['text_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['text_color'] ) ) : '#333333';
			$font_family  = isset( $_POST['font_family'] ) ? sanitize_text_field( wp_unslash( $_POST['font_family'] ) ) : 'Dancing Script';
			$font_size    = isset( $_POST['font_size'] ) ? intval( $_POST['font_size'] ) : 22;
			$border_size  = isset( $_POST['border_size'] ) ? intval( $_POST['border_size'] ) : 0;
			$border_color = isset( $_POST['border_color'] ) ? sanitize_hex_color( wp_unslash( $_POST['border_color'] ) ) : '#000000';
			$custom_text  = isset( $_POST['custom_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['custom_text'] ) ) : '';

			$table_name = $wpdb->prefix . 'rscards';
			$existing   = $wpdb->get_var( $wpdb->prepare( "SELECT id FROM $table_name WHERE image_id = %d", $image_id ) );

			$data = array(
				'image_id'     => $image_id,
				'name'         => $name,
				'text_color'   => $text_color ? $text_color : '#333333',
				'font_family'  => $font_family,
				'font_size'    => $font_size,
				'border_size'  => $border_size,
				'border_color' => $border_color ? $border_color : '#000000',
			);

			if ( $existing ) {
				$wpdb->update( $table_name, $data, array( 'id' => $existing ), array( '%d', '%s', '%s', '%s', '%d', '%d', '%s' ), array( '%d' ) );
			} else {
				$wpdb->insert( $table_name, $data, array( '%d', '%s', '%s', '%s', '%d', '%d', '%s' ) );
			}

			if ( '' !== $custom_text ) {
				update_option( 'rscards_maker_custom_text_' . $image_id, $custom_text );
			} else {
				delete_option( 'rscards_maker_custom_text_' . $image_id );
			}

			wp_safe_redirect( add_query_arg( array( 'page' => 'rs-cards-maker-edit', 'image_id' => $image_id, 'updated' => '1' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// 2. Save Global Settings
		if ( isset( $_POST['rscards_save_settings'] ) ) {
			check_admin_referer( 'rscards_settings_action', 'rscards_settings_nonce' );

			$email_subject  = isset( $_POST['email_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['email_subject'] ) ) : '';
			$sender_name    = isset( $_POST['sender_name'] ) ? sanitize_text_field( wp_unslash( $_POST['sender_name'] ) ) : '';
			$from_email_raw = isset( $_POST['from_email'] ) ? trim( wp_unslash( $_POST['from_email'] ) ) : '';
			$from_email     = ( '' !== $from_email_raw && is_email( $from_email_raw ) ) ? sanitize_email( $from_email_raw ) : '';
			$allow_download = isset( $_POST['allow_download'] ) ? 1 : 0;
			$enable_woo     = isset( $_POST['enable_woocommerce'] ) ? 1 : 0;
			$cards_per_page = isset( $_POST['cards_per_page'] ) ? intval( $_POST['cards_per_page'] ) : 12;

			update_option( 'rscards_maker_email_subject', $email_subject );
			update_option( 'rscards_maker_from_name', $sender_name );
			update_option( 'rscards_maker_from_email', $from_email );
			update_option( 'rscards_maker_allow_download', $allow_download );
			update_option( 'rscards_maker_require_login', isset( $_POST['require_login'] ) ? 1 : 0 );
			update_option( 'rscards_maker_enable_woocommerce', $enable_woo );
			update_option( 'rscards_maker_cards_per_page', $cards_per_page );
			update_option( 'rscards_maker_hide_default_templates', isset( $_POST['hide_default_templates'] ) ? 1 : 0 );

			// Save Pro Features if licensed
			if ( Rscards_Maker_Pro::is_pro_active() ) {
				$custom_logo       = isset( $_POST['rscards_pro_custom_logo'] ) ? esc_url_raw( wp_unslash( $_POST['rscards_pro_custom_logo'] ) ) : '';
				$custom_tagline    = isset( $_POST['rscards_pro_custom_tagline'] ) ? sanitize_text_field( wp_unslash( $_POST['rscards_pro_custom_tagline'] ) ) : '';
				$enable_qr         = isset( $_POST['rscards_pro_enable_qr'] ) ? 1 : 0;
				$enable_photo_card = isset( $_POST['rscards_pro_enable_photo_card'] ) ? 1 : 0;
				$hide_branding     = isset( $_POST['rscards_pro_hide_branding'] ) ? 1 : 0;

				update_option( 'rscards_pro_custom_logo', $custom_logo );
				update_option( 'rscards_pro_custom_tagline', $custom_tagline );
				update_option( 'rscards_pro_enable_qr', $enable_qr );
				update_option( 'rscards_pro_enable_photo_card', $enable_photo_card );
				update_option( 'rscards_pro_hide_branding', $hide_branding );
			}

			wp_safe_redirect( add_query_arg( array( 'page' => 'rs-cards-maker-settings', 'updated' => '1' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// 2b. Send Test Email from Settings
		if ( isset( $_POST['rscards_send_test_email'] ) ) {
			check_admin_referer( 'rscards_test_email_action', 'rscards_test_email_nonce' );

			$test_recipient = isset( $_POST['test_email_recipient'] ) ? sanitize_email( wp_unslash( $_POST['test_email_recipient'] ) ) : '';
			if ( empty( $test_recipient ) || ! is_email( $test_recipient ) ) {
				wp_safe_redirect( add_query_arg( array( 'page' => 'rs-cards-maker-settings', 'test_email' => 'invalid' ), admin_url( 'admin.php' ) ) );
				exit;
			}

			$site_name  = get_bloginfo( 'name' );
			$from_name  = get_option( 'rscards_maker_from_name', $site_name );
			if ( '' === trim( (string) $from_name ) ) {
				$from_name = $site_name;
			}
			$from_name  = preg_replace( '/[\r\n]+/', ' ', wp_strip_all_tags( (string) $from_name ) );
			$from_email = sanitize_email( (string) get_option( 'rscards_maker_from_email', '' ) );
			if ( empty( $from_email ) || ! is_email( $from_email ) ) {
				$from_email = sanitize_email( (string) get_option( 'admin_email' ) );
			}

			$mail_error      = '';
			$capture_failure = static function ( $wp_error ) use ( &$mail_error ) {
				if ( is_wp_error( $wp_error ) ) {
					$mail_error = $wp_error->get_error_message();
				}
			};
			add_action( 'wp_mail_failed', $capture_failure );

			$subject = sprintf(
				/* translators: %s: site name */
				__( '[%s] RsCards Maker Test Email', 'rscards-maker' ),
				$site_name
			);
			$body = sprintf(
				'<div style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, sans-serif; max-width: 560px; margin: 20px auto; padding: 24px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; color: #1e293b;">' .
				'<h2 style="margin: 0 0 12px 0; color: #0f172a;">%s</h2>' .
				'<p style="margin: 0 0 12px 0; line-height: 1.6;">%s</p>' .
				'<p style="margin: 0; font-size: 13px; color: #475569;"><strong>%s</strong> %s &lt;%s&gt;</p>' .
				'</div>',
				esc_html__( 'RsCards Maker Email Delivery Test', 'rscards-maker' ),
				esc_html__( 'If you are reading this message in your inbox, WordPress email delivery is working for RsCards Maker.', 'rscards-maker' ),
				esc_html__( 'Sent From:', 'rscards-maker' ),
				esc_html( $from_name ),
				esc_html( $from_email )
			);
			$headers = array(
				'Content-Type: text/html; charset=UTF-8',
				'From: ' . $from_name . ' <' . $from_email . '>',
			);

			$sent = wp_mail( $test_recipient, $subject, $body, $headers );
			remove_action( 'wp_mail_failed', $capture_failure );

			if ( $sent ) {
				delete_transient( 'rscards_test_email_error_' . get_current_user_id() );
				$status = 'sent';
			} else {
				if ( '' !== $mail_error ) {
					set_transient( 'rscards_test_email_error_' . get_current_user_id(), $mail_error, 120 );
				}
				$status = 'failed';
			}

			wp_safe_redirect(
				add_query_arg(
					array(
						'page'       => 'rs-cards-maker-settings',
						'test_email' => $status,
					),
					admin_url( 'admin.php' )
				)
			);
			exit;
		}

		// 3. Delete Submission Log Entry
		if ( isset( $_GET['action'] ) && 'delete_submission' === $_GET['action'] && isset( $_GET['sub_id'] ) ) {
			check_admin_referer( 'rscards_delete_submission_' . intval( $_GET['sub_id'] ) );

			$sub_id     = intval( $_GET['sub_id'] );
			$table_name = $wpdb->prefix . 'rscards_submissions';
			$wpdb->delete( $table_name, array( 'id' => $sub_id ), array( '%d' ) );

			wp_safe_redirect( add_query_arg( array( 'page' => 'rs-cards-maker-submissions', 'deleted' => '1' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// 4. Add Custom Card from Media Library
		if ( isset( $_POST['rscards_add_custom_card'] ) ) {
			check_admin_referer( 'rscards_custom_card_nonce_action', 'rscards_custom_card_nonce' );

			$title          = isset( $_POST['custom_card_title'] ) ? sanitize_text_field( wp_unslash( $_POST['custom_card_title'] ) ) : '';
			$image_url      = isset( $_POST['custom_card_image_url'] ) ? esc_url_raw( wp_unslash( $_POST['custom_card_image_url'] ) ) : '';
			$category       = isset( $_POST['custom_card_category'] ) ? sanitize_key( wp_unslash( $_POST['custom_card_category'] ) ) : 'custom';
			$category_label = isset( $_POST['custom_card_category_label'] ) ? sanitize_text_field( wp_unslash( $_POST['custom_card_category_label'] ) ) : 'Custom';
			$accent         = isset( $_POST['custom_card_accent'] ) ? sanitize_hex_color( wp_unslash( $_POST['custom_card_accent'] ) ) : '#3b82f6';
			$default_text   = isset( $_POST['custom_card_default_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['custom_card_default_text'] ) ) : '';

			if ( ! empty( $title ) && ! empty( $image_url ) ) {
				Rscards_Maker_Cards::add_custom_card(
					array(
						'title'          => $title,
						'image_url'      => $image_url,
						'category'       => $category,
						'category_label' => $category_label,
						'accent'         => $accent ? $accent : '#3b82f6',
						'default_text'   => $default_text,
					)
				);
			}

			wp_safe_redirect( add_query_arg( array( 'page' => 'rs-cards-maker', 'card_added' => '1' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// 5. Delete Custom Card
		if ( isset( $_GET['action'] ) && 'delete_custom_card' === $_GET['action'] && isset( $_GET['card_id'] ) ) {
			check_admin_referer( 'rscards_delete_custom_card_' . intval( $_GET['card_id'] ) );

			Rscards_Maker_Cards::delete_custom_card( intval( $_GET['card_id'] ) );
			wp_safe_redirect( add_query_arg( array( 'page' => 'rs-cards-maker', 'card_deleted' => '1' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// 6. Toggle Card Visibility Status
		if ( isset( $_GET['action'] ) && 'toggle_card_status' === $_GET['action'] && isset( $_GET['card_id'] ) ) {
			$card_id = intval( $_GET['card_id'] );
			check_admin_referer( 'rscards_toggle_card_' . $card_id );

			Rscards_Maker_Cards::toggle_card_status( $card_id );
			wp_safe_redirect( add_query_arg( array( 'page' => 'rs-cards-maker', 'card_toggled' => '1' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// 7. Bulk Toggle Default Templates Visibility
		if ( isset( $_GET['action'] ) && 'bulk_toggle_defaults' === $_GET['action'] && isset( $_GET['state'] ) ) {
			check_admin_referer( 'rscards_bulk_toggle_action' );

			$disable = ( 'hide' === $_GET['state'] );
			Rscards_Maker_Cards::bulk_set_defaults_disabled( $disable );
			wp_safe_redirect( add_query_arg( array( 'page' => 'rs-cards-maker', 'bulk_updated' => '1' ), admin_url( 'admin.php' ) ) );
			exit;
		}

		// 6. Export Submissions to CSV
		if ( isset( $_GET['action'] ) && 'export_submissions_csv' === $_GET['action'] ) {
			check_admin_referer( 'rscards_export_csv' );

			$table_name  = $wpdb->prefix . 'rscards_submissions';
			$submissions = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY id DESC", ARRAY_A );

			header( 'Content-Type: text/csv; charset=utf-8' );
			header( 'Content-Disposition: attachment; filename=rscards-submissions-' . gmdate( 'Y-m-d' ) . '.csv' );

			$output = fopen( 'php://output', 'w' );
			fputcsv( $output, array( 'ID', 'Card ID', 'Sender Name', 'Sender Email', 'Recipient(s)', 'Message', 'Status', 'Schedule Date', 'Viewed At', 'Date Sent' ) );

			foreach ( $submissions as $row ) {
				fputcsv(
					$output,
					array(
						$row['id'],
						$row['image_id'],
						$row['name'],
						$row['sender_email'],
						$row['recipient_email'],
						$row['message'],
						! empty( $row['status'] ) ? $row['status'] : 'sent',
						! empty( $row['schedule_date'] ) ? $row['schedule_date'] : 'N/A',
						! empty( $row['viewed_at'] ) ? $row['viewed_at'] : 'N/A',
						$row['time'],
					)
				);
			}

			fclose( $output );
			exit;
		}
	}

	/**
	 * Display the main cards gallery admin page.
	 */
	public function display_admin_page() {
		include RSCARDS_MAKER_DIR . 'admin/partials/rscards-maker-admin-display.php';
	}

	/**
	 * Display the edit single card page.
	 */
	public function display_edit_page() {
		include RSCARDS_MAKER_DIR . 'admin/partials/rscards-maker-admin-edit.php';
	}

	/**
	 * Display the submissions log page.
	 */
	public function display_submissions_page() {
		include RSCARDS_MAKER_DIR . 'admin/partials/rscards-maker-admin-submissions.php';
	}

	/**
	 * Display the settings page.
	 */
	public function display_settings_page() {
		include RSCARDS_MAKER_DIR . 'admin/partials/rscards-maker-admin-settings.php';
	}

	/**
	 * Display the Pro license & features page.
	 */
	public function display_pro_page() {
		echo '<div class="wrap">';
		echo '<h1>' . esc_html__( 'RsCards Maker Pro', 'rscards-maker' ) . '</h1>';
		Rscards_Maker_Pro::render_admin_card();
		echo '</div>';
	}

	/**
	 * Register the stylesheets for the admin area.
	 */
	public function enqueue_styles( $hook ) {
		if ( strpos( $hook, 'rs-cards-maker' ) === false ) {
			return;
		}

		wp_enqueue_style( 'google-fonts-festive', 'https://fonts.googleapis.com/css2?family=Caveat:wght@600&family=Dancing+Script:wght@700&family=Montserrat:wght@500;700&family=Pacifico&family=Playfair+Display:ital,wght@0,600;1,600&display=swap', array(), $this->version );
		wp_enqueue_style( $this->plugin_name . '-admin', RSCARDS_MAKER_URL . 'admin/css/rscards-maker-admin.css', array(), $this->version, 'all' );
	}

	/**
	 * Register the JavaScript for the admin area.
	 */
	public function enqueue_scripts( $hook ) {
		if ( strpos( $hook, 'rs-cards-maker' ) === false ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script( $this->plugin_name . '-admin', RSCARDS_MAKER_URL . 'admin/js/rscards-maker-admin.js', array( 'jquery' ), $this->version, true );
	}

	/**
	 * Add custom action links on the plugins page.
	 *
	 * @param array $links Array of action links.
	 * @return array
	 */
	public function add_action_links( $links ) {
		$settings_link = sprintf(
			'<a href="%s">%s</a>',
			esc_url( admin_url( 'admin.php?page=rs-cards-maker' ) ),
			esc_html__( 'Settings', 'rscards-maker' )
		);
		array_unshift( $links, $settings_link );

		if ( ! Rscards_Maker_Pro::is_pro_active() ) {
			$links[] = sprintf(
				'<a href="%s" target="_blank" style="color:#8b5cf6;font-weight:600;">%s</a>',
				esc_url( Rscards_Maker_Pro::get_upgrade_url( 'plugins_page' ) ),
				esc_html__( '👑 Upgrade to Pro', 'rscards-maker' )
			);
		}

		return $links;
	}

	/**
	 * Add custom row meta links on the plugins page.
	 *
	 * @param array  $links Array of row meta links.
	 * @param string $file  Plugin file name.
	 * @return array
	 */
	public function add_row_meta( $links, $file ) {
		if ( plugin_basename( RSCARDS_MAKER_DIR . 'rscards-maker.php' ) === $file ) {
			$links[] = sprintf(
				'<a href="%s" target="_blank" style="color: #ef4444; font-weight: 600;">%s</a>',
				'https://wordpress.org/support/plugin/rscards-maker/reviews/#new-post',
				esc_html__( '★ Rate 5 Stars', 'rscards-maker' )
			);
			$links[] = sprintf(
				'<a href="%s" target="_blank">%s</a>',
				'https://wordpress.org/support/plugin/rscards-maker/',
				esc_html__( 'Support', 'rscards-maker' )
			);
		}
		return $links;
	}
}
