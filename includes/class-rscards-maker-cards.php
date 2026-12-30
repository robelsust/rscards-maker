<?php

/**
 * The Card templates helper class.
 *
 * Centralizes all greeting card templates, categories, and paths.
 *
 * @since      1.1.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/includes
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Rscards_Maker_Cards {

	/**
	 * Get all registered greeting card templates.
	 *
	 * @since 1.1.0
	 * @return array List of card templates with metadata.
	 */
	public static function get_all() {
		$cards = array(
			 1 => array(
				'id'             => 1,
				'title'          => __( 'Merry Christmas Classic', 'rscards-maker' ),
				'category'       => 'christmas',
				'category_label' => __( 'Christmas', 'rscards-maker' ),
				'filename'       => '1.jpg',
				'accent'         => '#FFD700',
				'default_text'   => __( 'Wishing you a joyful Merry Christmas and a wonderful New Year!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			 2 => array(
				'id'             => 2,
				'title'          => __( 'Jolly Santa & Reindeer', 'rscards-maker' ),
				'category'       => 'christmas',
				'category_label' => __( 'Christmas', 'rscards-maker' ),
				'filename'       => '2.jpg',
				'accent'         => '#DC2626',
				'default_text'   => __( 'Ho Ho Ho! Spreading festive joy and holiday magic your way!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			 3 => array(
				'id'             => 3,
				'title'          => __( 'Winter Wonderland', 'rscards-maker' ),
				'category'       => 'winter',
				'category_label' => __( 'Winter & Holidays', 'rscards-maker' ),
				'filename'       => '3.jpg',
				'accent'         => '#60A5FA',
				'default_text'   => __( 'May peace, joy, and falling snowflakes brighten your holiday season.', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			 4 => array(
				'id'             => 4,
				'title'          => __( 'Season\'s Greetings', 'rscards-maker' ),
				'category'       => 'holiday',
				'category_label' => __( 'Season\'s Greetings', 'rscards-maker' ),
				'filename'       => '4.jpg',
				'accent'         => '#10B981',
				'default_text'   => __( 'Warmest thoughts and best wishes for a wonderful holiday season!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			 5 => array(
				'id'             => 5,
				'title'          => __( 'Happy New Year 2027', 'rscards-maker' ),
				'category'       => 'newyear',
				'category_label' => __( 'New Year', 'rscards-maker' ),
				'filename'       => '5.jpg',
				'accent'         => '#F59E0B',
				'default_text'   => __( 'Cheers to a fabulous New Year filled with health, happiness, and success!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			 6 => array(
				'id'             => 6,
				'title'          => __( 'Cozy Holiday Wishes', 'rscards-maker' ),
				'category'       => 'holiday',
				'category_label' => __( 'Season\'s Greetings', 'rscards-maker' ),
				'filename'       => '6.jpg',
				'accent'         => '#D97706',
				'default_text'   => __( 'May your home be filled with warmth, laughter, and holiday cheer.', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			 7 => array(
				'id'             => 7,
				'title'          => __( 'Star of Bethlehem', 'rscards-maker' ),
				'category'       => 'christmas',
				'category_label' => __( 'Christmas', 'rscards-maker' ),
				'filename'       => '7.jpg',
				'accent'         => '#FDE047',
				'default_text'   => __( 'Peace on Earth and goodwill to all. Wishing you blessed holidays.', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			 8 => array(
				'id'             => 8,
				'title'          => __( 'Joy to the World', 'rscards-maker' ),
				'category'       => 'christmas',
				'category_label' => __( 'Christmas', 'rscards-maker' ),
				'filename'       => '8.jpg',
				'accent'         => '#EF4444',
				'default_text'   => __( 'Celebrate the joyful sounds and holiday spirit with love and cheer!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			 9 => array(
				'id'             => 9,
				'title'          => __( 'Festive Holiday Pine', 'rscards-maker' ),
				'category'       => 'winter',
				'category_label' => __( 'Winter & Holidays', 'rscards-maker' ),
				'filename'       => '9.jpg',
				'accent'         => '#22C55E',
				'default_text'   => __( 'Fresh pine scents, cozy memories, and holiday happiness to you!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			10 => array(
				'id'             => 10,
				'title'          => __( 'Nordic Winter Minimal', 'rscards-maker' ),
				'category'       => 'winter',
				'category_label' => __( 'Winter & Holidays', 'rscards-maker' ),
				'filename'       => '10.jpg',
				'accent'         => '#94A3B8',
				'default_text'   => __( 'Sending you warm Nordic holiday greetings and peace this winter.', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			11 => array(
				'id'             => 11,
				'title'          => __( 'Heartfelt Thank You', 'rscards-maker' ),
				'category'       => 'thankyou',
				'category_label' => __( 'Thank You', 'rscards-maker' ),
				'filename'       => '11.jpg',
				'accent'         => '#A855F7',
				'default_text'   => __( 'With heartfelt gratitude and deepest thanks for your kindness!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			12 => array(
				'id'             => 12,
				'title'          => __( 'Celebration & Confetti', 'rscards-maker' ),
				'category'       => 'celebration',
				'category_label' => __( 'Celebration', 'rscards-maker' ),
				'filename'       => '12.jpg',
				'accent'         => '#EC4899',
				'default_text'   => __( 'Let the celebration begin! Wishing you endless fun and happiness!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 22,
				'text_box'       => array(
					'top'    => '28.5%',
					'left'   => '10%',
					'width'  => '80%',
					'height' => '52%',
				),
			),
			13 => array(
				'id'             => 13,
				'title'          => __( 'Happy Birthday Celebration', 'rscards-maker' ),
				'category'       => 'celebration',
				'category_label' => __( 'Celebration', 'rscards-maker' ),
				'filename'       => '13.jpg',
				'accent'         => '#F43F5E',
				'default_text'   => __( 'Wishing you a fabulous birthday filled with love, laughter, and your biggest dreams come true!', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '20%',
					'left'   => '22%',
					'width'  => '56%',
					'height' => '58%',
				),
			),
			14 => array(
				'id'             => 14,
				'title'          => __( 'Valentine Sweet Romance', 'rscards-maker' ),
				'category'       => 'holiday',
				'category_label' => __( 'Season\'s Greetings', 'rscards-maker' ),
				'filename'       => '14.jpg',
				'accent'         => '#E11D48',
				'default_text'   => __( 'You make every day brighter and warmer. Happy Valentine\'s Day with all my love!', 'rscards-maker' ),
				'default_color'  => '#581c24',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '25%',
					'left'   => '26%',
					'width'  => '48%',
					'height' => '50%',
				),
			),
			15 => array(
				'id'             => 15,
				'title'          => __( 'Thanksgiving Harvest Gratitude', 'rscards-maker' ),
				'category'       => 'thankyou',
				'category_label' => __( 'Thank You', 'rscards-maker' ),
				'filename'       => '15.jpg',
				'accent'         => '#D97706',
				'default_text'   => __( 'Giving thanks for wonderful moments, cherished memories, and amazing friends like you.', 'rscards-maker' ),
				'default_color'  => '#451a03',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '21%',
					'left'   => '24%',
					'width'  => '52%',
					'height' => '56%',
				),
			),
			16 => array(
				'id'             => 16,
				'title'          => __( 'Golden Milestone Anniversary', 'rscards-maker' ),
				'category'       => 'celebration',
				'category_label' => __( 'Celebration', 'rscards-maker' ),
				'filename'       => '16.jpg',
				'accent'         => '#EAB308',
				'default_text'   => __( 'Celebrating your inspiring milestone and wishing you endless joy in the years ahead.', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '24%',
					'left'   => '40%',
					'width'  => '44%',
					'height' => '50%',
				),
			),
			17 => array(
				'id'             => 17,
				'title'          => __( 'Autumn Warmth & Cheer', 'rscards-maker' ),
				'category'       => 'holiday',
				'category_label' => __( 'Season\'s Greetings', 'rscards-maker' ),
				'filename'       => '17.jpg',
				'accent'         => '#EA580C',
				'default_text'   => __( 'May your season be rich with cozy moments, warm drinks, and golden memories.', 'rscards-maker' ),
				'default_color'  => '#3c220f',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '24%',
					'left'   => '25%',
					'width'  => '50%',
					'height' => '52%',
				),
			),
			18 => array(
				'id'             => 18,
				'title'          => __( 'Midnight Galaxy New Year', 'rscards-maker' ),
				'category'       => 'newyear',
				'category_label' => __( 'New Year', 'rscards-maker' ),
				'filename'       => '18.jpg',
				'accent'         => '#8B5CF6',
				'default_text'   => __( 'Wishing you a stellar New Year! May all your stars align for extraordinary success.', 'rscards-maker' ),
				'default_color'  => '#1e1b4b',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '28%',
					'left'   => '22%',
					'width'  => '56%',
					'height' => '46%',
				),
			),
			19 => array(
				'id'             => 19,
				'title'          => __( 'Spring Bloom & Easter Blessings', 'rscards-maker' ),
				'category'       => 'celebration',
				'category_label' => __( 'Celebration', 'rscards-maker' ),
				'filename'       => '19.jpg',
				'accent'         => '#10B981',
				'default_text'   => __( 'Wishing you renewed hope, fresh beginnings, and blooming happiness this season.', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '21%',
					'left'   => '18%',
					'width'  => '64%',
					'height' => '56%',
				),
			),
			20 => array(
				'id'             => 20,
				'title'          => __( 'Corporate Appreciation', 'rscards-maker' ),
				'category'       => 'thankyou',
				'category_label' => __( 'Thank You', 'rscards-maker' ),
				'filename'       => '20.jpg',
				'accent'         => '#2563EB',
				'default_text'   => __( 'Thank you for your trusted partnership, dedication, and support. Looking forward to our continued success.', 'rscards-maker' ),
				'default_color'  => '#18181b',
				'default_size'   => 19,
				'text_box'       => array(
					'top'    => '28%',
					'left'   => '23%',
					'width'  => '54%',
					'height' => '44%',
				),
			),
			21 => array(
				'id'             => 21,
				'title'          => __( 'Holiday Gingerbread & Magic', 'rscards-maker' ),
				'category'       => 'christmas',
				'category_label' => __( 'Christmas', 'rscards-maker' ),
				'filename'       => '21.jpg',
				'accent'         => '#DC2626',
				'default_text'   => __( 'Wishing you a sweet holiday season filled with treats, laughter, and holiday magic!', 'rscards-maker' ),
				'default_color'  => '#3c1b0c',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '22%',
					'left'   => '23%',
					'width'  => '54%',
					'height' => '54%',
				),
			),
			22 => array(
				'id'             => 22,
				'title'          => __( 'Aurora Borealis Polar Lights', 'rscards-maker' ),
				'category'       => 'winter',
				'category_label' => __( 'Winter & Holidays', 'rscards-maker' ),
				'filename'       => '22.jpg',
				'accent'         => '#06B6D4',
				'default_text'   => __( 'May the wonder of the glowing northern lights fill your heart with peace and inspiration.', 'rscards-maker' ),
				'default_color'  => '#1e293b',
				'default_size'   => 19,
				'text_box'       => array(
					'top'    => '27%',
					'left'   => '30%',
					'width'  => '40%',
					'height' => '44%',
				),
			),
			23 => array(
				'id'             => 23,
				'title'          => __( 'Welcome Little Miracle', 'rscards-maker' ),
				'category'       => 'celebration',
				'category_label' => __( 'Celebration', 'rscards-maker' ),
				'filename'       => '23.jpg',
				'accent'         => '#EC4899',
				'default_text'   => __( 'Welcoming a precious little miracle! Wishing your growing family endless joy and blessings.', 'rscards-maker' ),
				'default_color'  => '#334155',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '18%',
					'left'   => '17%',
					'width'  => '66%',
					'height' => '62%',
				),
			),
			24 => array(
				'id'             => 24,
				'title'          => __( 'Festive Fireworks Spectacular', 'rscards-maker' ),
				'category'       => 'newyear',
				'category_label' => __( 'New Year', 'rscards-maker' ),
				'filename'       => '24.jpg',
				'accent'         => '#F59E0B',
				'default_text'   => __( 'Shine bright like fireworks! Wishing you a dazzling holiday season and a brilliant year ahead.', 'rscards-maker' ),
				'default_color'  => '#261d15',
				'default_size'   => 20,
				'text_box'       => array(
					'top'    => '26%',
					'left'   => '25%',
					'width'  => '50%',
					'height' => '48%',
				),
			),
		);

		$custom_cards = get_option( 'rscards_maker_custom_cards', array() );
		if ( is_array( $custom_cards ) && ! empty( $custom_cards ) ) {
			foreach ( $custom_cards as $c_id => $c_card ) {
				$cards[ $c_id ] = $c_card;
			}
		}

		global $wpdb;
		static $overrides = null;
		if ( null === $overrides ) { $overrides = $wpdb->get_results( "SELECT * FROM {$wpdb->prefix}rscards ORDER BY id ASC", ARRAY_A ); }
		foreach ( (array) $overrides as $row ) {
			$id = (int) $row['image_id'];
			if ( ! isset( $cards[ $id ] ) ) { continue; }
			if ( '' !== $row['name'] ) { $cards[ $id ]['title'] = $row['name']; }
			$cards[ $id ]['default_color'] = sanitize_hex_color( $row['text_color'] ) ?: '#1e293b';
			$cards[ $id ]['default_size'] = min( 36, max( 18, (int) $row['font_size'] ) );
			$cards[ $id ]['default_font'] = isset( self::get_fonts()[ $row['font_family'] ] ) ? $row['font_family'] : 'Dancing Script';
			$cards[ $id ]['border_size'] = min( 20, max( 0, (int) $row['border_size'] ) );
			$cards[ $id ]['border_color'] = sanitize_hex_color( $row['border_color'] ) ?: '#000000';
		}
		foreach ( $cards as $id => &$card ) {
			$text = get_option( 'rscards_maker_custom_text_' . $id, false );
			if ( false !== $text ) { $card['default_text'] = $text; }
		}
		unset( $card );
		return $cards;
	}

	/**
	 * Add or update a custom uploaded card.
	 *
	 * @since 1.2.0
	 * @param array $data Card properties.
	 * @return int Card ID.
	 */
	public static function add_custom_card( $data ) {
		$custom_cards = get_option( 'rscards_maker_custom_cards', array() );
		if ( ! is_array( $custom_cards ) ) {
			$custom_cards = array();
		}

		$id = isset( $data['id'] ) && intval( $data['id'] ) >= 100 ? intval( $data['id'] ) : ( empty( $custom_cards ) ? 100 : max( array_keys( $custom_cards ) ) + 1 );

		$custom_cards[ $id ] = array(
			'id'             => $id,
			'title'          => sanitize_text_field( $data['title'] ),
			'category'       => sanitize_key( $data['category'] ),
			'category_label' => sanitize_text_field( $data['category_label'] ),
			'image_url'      => esc_url_raw( $data['image_url'] ),
			'accent'         => sanitize_hex_color( $data['accent'] ),
			'default_text'   => sanitize_textarea_field( $data['default_text'] ),
			'is_custom'      => true,
		);

		update_option( 'rscards_maker_custom_cards', $custom_cards );
		return $id;
	}

	/**
	 * Delete a custom card by ID.
	 *
	 * @since 1.2.0
	 * @param int $id Card ID.
	 * @return bool True if deleted.
	 */
	public static function delete_custom_card( $id ) {
		$custom_cards = get_option( 'rscards_maker_custom_cards', array() );
		if ( isset( $custom_cards[ $id ] ) ) {
			unset( $custom_cards[ $id ] );
			update_option( 'rscards_maker_custom_cards', $custom_cards );
			return true;
		}
		return false;
	}

	/**
	 * Get all categories.
	 *
	 * @since 1.2.0
	 * @return array
	 */
	public static function get_categories() {
		return array(
			'all'         => __( 'All Cards', 'rscards-maker' ),
			'christmas'   => __( '🎄 Christmas', 'rscards-maker' ),
			'winter'      => __( '❄️ Winter & Holidays', 'rscards-maker' ),
			'newyear'     => __( '✨ New Year', 'rscards-maker' ),
			'holiday'     => __( "🎁 Season's Greetings", 'rscards-maker' ),
			'thankyou'    => __( '💐 Thank You', 'rscards-maker' ),
			'celebration' => __( '🎊 Celebration', 'rscards-maker' ),
			'custom'      => __( '🎨 Custom', 'rscards-maker' ),
		);
	}

	/**
	 * Get a single card by ID.
	 *
	 * @since 1.1.0
	 * @param int $id Card ID.
	 * @return array|null Card array or null.
	 */
	
	/**
	 * Get text box coordinates for a card template.
	 *
	 * @since 1.2.1
	 * @param int $id Card ID.
	 * @return array Bounding box coordinates.
	 */
	public static function get_text_box( $id ) {
		$card = self::get( $id );
		if ( $card && ! empty( $card['text_box'] ) ) {
			return $card['text_box'];
		}
		return array(
			'top'    => '28.5%',
			'left'   => '10%',
			'width'  => '80%',
			'height' => '52%',
		);
	}

public static function get( $id ) {
		$all = self::get_all();
		return isset( $all[ $id ] ) ? $all[ $id ] : null;
	}

	/**
	 * Get the URL of a card template image.
	 *
	 * @since 1.1.0
	 * @param int $id Card ID.
	 * @return string Image URL.
	 */
	public static function get_image_url( $id ) {
		$card = self::get( $id );
		if ( ! $card ) {
			return '';
		}
		if ( ! empty( $card['image_url'] ) ) {
			return esc_url( $card['image_url'] );
		}
		return RSCARDS_MAKER_URL . 'public/images/cards/' . $card['filename'];
	}

	/**
	 * Get the absolute file path of a card template image.
	 *
	 * @since 1.1.0
	 * @param int $id Card ID.
	 * @return string File path.
	 */
	public static function get_image_path( $id ) {
		$card = self::get( $id );
		if ( ! $card ) {
			return '';
		}
		if ( ! empty( $card['image_url'] ) ) {
			$attachment_id = attachment_url_to_postid( $card['image_url'] );
			if ( $attachment_id ) {
				$path = get_attached_file( $attachment_id );
				if ( $path && file_exists( $path ) ) {
					return $path;
				}
			}
		}
		return RSCARDS_MAKER_DIR . 'public/images/cards/' . ( isset( $card['filename'] ) ? $card['filename'] : '1.jpg' );
	}

	/**
	 * Get available Google Fonts for card text.
	 *
	 * @since 1.1.0
	 * @return array Font families list.
	 */
	public static function get_fonts() {
		return array(
			'Dancing Script'  => 'Dancing Script',
			'Pacifico'        => 'Pacifico',
			'Caveat'          => 'Caveat',
			'Great Vibes'     => 'Great Vibes',
			'Sacramento'      => 'Sacramento',
			'Montserrat'      => 'Montserrat',
			'Poppins'         => 'Poppins',
			'Playfair Display'=> 'Playfair Display',
			'Cinzel'          => 'Cinzel',
			'Lora'            => 'Lora',
			'Roboto'          => 'Roboto',
			'Open Sans'       => 'Open Sans',
		);
	}

	/**
	 * Get array of disabled card IDs.
	 *
	 * @since 1.2.1
	 * @return array
	 */
	public static function get_disabled_card_ids() {
		$disabled = get_option( 'rscards_maker_disabled_cards', array() );
		return is_array( $disabled ) ? array_map( 'intval', $disabled ) : array();
	}

	/**
	 * Check if a card is currently disabled.
	 *
	 * @since 1.2.1
	 * @param int $id Card ID.
	 * @return bool
	 */
	public static function is_card_disabled( $id ) {
		return in_array( (int) $id, self::get_disabled_card_ids(), true );
	}

	/**
	 * Toggle active/disabled status for a single card ID.
	 *
	 * @since 1.2.1
	 * @param int $id Card ID.
	 * @return bool True if now disabled, false if now active.
	 */
	public static function toggle_card_status( $id ) {
		$id       = (int) $id;
		$disabled = self::get_disabled_card_ids();
		$key      = array_search( $id, $disabled, true );

		if ( false !== $key ) {
			unset( $disabled[ $key ] );
			$is_disabled = false;
		} else {
			$disabled[]  = $id;
			$is_disabled = true;
		}

		update_option( 'rscards_maker_disabled_cards', array_values( array_unique( $disabled ) ) );
		return $is_disabled;
	}

	/**
	 * Bulk toggle disabled state for all default (1..24) built-in cards.
	 *
	 * @since 1.2.1
	 * @param bool $disable_all True to disable all default cards, false to re-enable them.
	 */
	public static function bulk_set_defaults_disabled( $disable_all = true ) {
		$all_cards = self::get_all();
		$disabled  = self::get_disabled_card_ids();

		foreach ( $all_cards as $id => $card ) {
			if ( empty( $card['is_custom'] ) ) {
				$key = array_search( (int) $id, $disabled, true );
				if ( $disable_all ) {
					if ( false === $key ) {
						$disabled[] = (int) $id;
					}
				} else {
					if ( false !== $key ) {
						unset( $disabled[ $key ] );
					}
				}
			}
		}

		update_option( 'rscards_maker_disabled_cards', array_values( array_unique( $disabled ) ) );
	}

	/**
	 * Get active cards filtered by visibility options and optional query arguments.
	 *
	 * @since 1.2.1
	 * @param array $args Filter arguments (include, exclude, cards, ids, category, categories, hide_defaults).
	 * @return array Filtered list of card templates.
	 */
	public static function get_active_cards( $args = array() ) {
		$cards = self::get_all();

		// 1. Hide default templates if globally enabled or passed via arguments
		$hide_defaults = false;
		if ( isset( $args['hide_defaults'] ) && '' !== $args['hide_defaults'] ) {
			$hide_defaults = in_array( strtolower( (string) $args['hide_defaults'] ), array( '1', 'yes', 'true' ), true );
		} else {
			$hide_defaults = (bool) get_option( 'rscards_maker_hide_default_templates', 0 );
		}

		if ( $hide_defaults ) {
			$cards = array_filter( $cards, function( $card ) {
				return ! empty( $card['is_custom'] );
			} );
		}

		// 2. Filter out individually disabled cards
		$disabled_ids = self::get_disabled_card_ids();
		if ( ! empty( $disabled_ids ) ) {
			$cards = array_filter( $cards, function( $card, $id ) use ( $disabled_ids ) {
				return ! in_array( (int) $id, $disabled_ids, true );
			}, ARRAY_FILTER_USE_BOTH );
		}

		// 3. Filter by include / cards / ids
		$include_raw = '';
		if ( ! empty( $args['include'] ) ) {
			$include_raw = $args['include'];
		} elseif ( ! empty( $args['cards'] ) ) {
			$include_raw = $args['cards'];
		} elseif ( ! empty( $args['ids'] ) ) {
			$include_raw = $args['ids'];
		}

		if ( ! empty( $include_raw ) ) {
			$include_ids = array_map( 'intval', array_filter( array_map( 'trim', explode( ',', (string) $include_raw ) ) ) );
			if ( ! empty( $include_ids ) ) {
				$cards = array_filter( $cards, function( $card, $id ) use ( $include_ids ) {
					return in_array( (int) $id, $include_ids, true );
				}, ARRAY_FILTER_USE_BOTH );
			}
		}

		// 4. Filter by exclude IDs
		if ( ! empty( $args['exclude'] ) ) {
			$exclude_ids = array_map( 'intval', array_filter( array_map( 'trim', explode( ',', (string) $args['exclude'] ) ) ) );
			if ( ! empty( $exclude_ids ) ) {
				$cards = array_filter( $cards, function( $card, $id ) use ( $exclude_ids ) {
					return ! in_array( (int) $id, $exclude_ids, true );
				}, ARRAY_FILTER_USE_BOTH );
			}
		}

		// 5. Filter by category / categories
		$cat_raw = ! empty( $args['categories'] ) ? $args['categories'] : ( ! empty( $args['category'] ) ? $args['category'] : 'all' );
		if ( 'all' !== $cat_raw && '' !== $cat_raw ) {
			$allowed_cats = array_map( 'sanitize_key', array_filter( array_map( 'trim', explode( ',', (string) $cat_raw ) ) ) );
			if ( ! empty( $allowed_cats ) && ! in_array( 'all', $allowed_cats, true ) ) {
				$cards = array_filter( $cards, function( $card ) use ( $allowed_cats ) {
					return in_array( $card['category'], $allowed_cats, true );
				} );
			}
		}

		return $cards;
	}

	/**
	 * Get categories that actually exist in the given set of active cards.
	 *
	 * @since 1.2.1
	 * @param array|null $active_cards Array of active cards.
	 * @return array Associative array of slug => label.
	 */
	public static function get_filtered_categories( $active_cards = null ) {
		if ( null === $active_cards ) {
			$active_cards = self::get_active_cards();
		}

		$all_cats    = self::get_categories();
		$found_slugs = array_unique( array_column( $active_cards, 'category' ) );
		$result      = array();

		if ( count( $found_slugs ) > 1 ) {
			$result['all'] = __( 'All Cards', 'rscards-maker' );
		}

		foreach ( $found_slugs as $slug ) {
			if ( isset( $all_cats[ $slug ] ) ) {
				$result[ $slug ] = $all_cats[ $slug ];
			} else {
				$result[ $slug ] = ucfirst( $slug );
			}
		}

		return $result;
	}
}
