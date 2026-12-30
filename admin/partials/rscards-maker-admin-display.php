<?php
/**
 * Admin view: All Cards Gallery & Custom Card Uploader
 *
 * @since      1.2.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/admin/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cards      = Rscards_Maker_Cards::get_all();
$categories = Rscards_Maker_Cards::get_categories();
?>
<div class="wrap rscards-admin-wrap">
	<div class="rscards-header">
		<div class="rscards-header-title">
			<h1><?php esc_html_e( 'RsCards Maker', 'rscards-maker' ); ?> <span class="rscards-version-badge">v<?php echo esc_html( RSCARDS_MAKER_VERSION ); ?></span></h1>
			<p class="rscards-subtitle"><?php esc_html_e( 'All-in-One WordPress Digital eCard & Greeting Platform.', 'rscards-maker' ); ?></p>
		</div>
		<div class="rscards-header-links">
			<button type="button" id="rscards-toggle-upload-card-btn" class="button button-primary">
				<span class="dashicons dashicons-plus-alt"></span> <?php esc_html_e( '+ Upload Custom Card Artwork', 'rscards-maker' ); ?>
			</button>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=rs-cards-maker-submissions' ) ); ?>" class="button"><span class="dashicons dashicons-email-alt"></span> <?php esc_html_e( 'Submissions Log', 'rscards-maker' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=rs-cards-maker-settings' ) ); ?>" class="button"><span class="dashicons dashicons-admin-settings"></span> <?php esc_html_e( 'Settings', 'rscards-maker' ); ?></a>
		</div>
	</div>

	<?php if ( isset( $_GET['card_added'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><strong><?php esc_html_e( '🎉 Custom greeting card artwork added successfully!', 'rscards-maker' ); ?></strong></p>
		</div>
	<?php elseif ( isset( $_GET['card_deleted'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Custom card deleted successfully.', 'rscards-maker' ); ?></p>
		</div>
	<?php elseif ( isset( $_GET['card_toggled'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><strong><?php esc_html_e( 'Card visibility updated successfully.', 'rscards-maker' ); ?></strong></p>
		</div>
	<?php elseif ( isset( $_GET['bulk_updated'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><strong><?php esc_html_e( 'Template visibility updated for default cards.', 'rscards-maker' ); ?></strong></p>
		</div>
	<?php endif; ?>

	<!-- Collapsible Add New Custom Card Panel -->
	<div id="rscards-upload-card-panel" class="rscards-panel" style="display: none; border-left: 5px solid #2563eb; margin-bottom: 24px;">
		<h3><?php esc_html_e( 'Upload New Custom Card Artwork', 'rscards-maker' ); ?></h3>
		<p class="description"><?php esc_html_e( 'Upload your own festive designs or greeting card artwork (recommended dimensions: 800x530 JPG/PNG).', 'rscards-maker' ); ?></p>

		<form method="post" action="">
			<?php wp_nonce_field( 'rscards_custom_card_nonce_action', 'rscards_custom_card_nonce' ); ?>
			<table class="form-table">
				<tr>
					<th scope="row"><label for="custom_card_title"><?php esc_html_e( 'Card Name / Title', 'rscards-maker' ); ?> <span style="color: #ef4444;">*</span></label></th>
					<td>
						<input type="text" id="custom_card_title" name="custom_card_title" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. Golden Holiday Sparkle', 'rscards-maker' ); ?>" required />
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="custom_card_category"><?php esc_html_e( 'Occasion / Category', 'rscards-maker' ); ?></label></th>
					<td>
						<select id="custom_card_category" name="custom_card_category" class="regular-text">
							<option value="christmas"><?php esc_html_e( 'Christmas', 'rscards-maker' ); ?></option>
							<option value="winter"><?php esc_html_e( 'Winter & Holidays', 'rscards-maker' ); ?></option>
							<option value="newyear"><?php esc_html_e( 'New Year', 'rscards-maker' ); ?></option>
							<option value="holiday"><?php esc_html_e( "Season's Greetings", 'rscards-maker' ); ?></option>
							<option value="thankyou"><?php esc_html_e( 'Thank You', 'rscards-maker' ); ?></option>
							<option value="celebration"><?php esc_html_e( 'Celebration', 'rscards-maker' ); ?></option>
							<option value="custom" selected><?php esc_html_e( 'Custom Artwork', 'rscards-maker' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="custom_card_image_url"><?php esc_html_e( 'Card Artwork Image', 'rscards-maker' ); ?> <span style="color: #ef4444;">*</span></label></th>
					<td>
						<input type="url" id="custom_card_image_url" name="custom_card_image_url" class="regular-text" placeholder="https://..." required />
						<button type="button" id="rscards-upload-media-btn" class="button"><span class="dashicons dashicons-upload"></span> <?php esc_html_e( 'Select from Media Library', 'rscards-maker' ); ?></button>
						<div style="margin-top: 10px;">
							<img id="custom_card_image_preview" src="" alt="" style="display: none; max-width: 240px; height: auto; border-radius: 8px; border: 1px solid #cbd5e1;" />
						</div>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="custom_card_accent"><?php esc_html_e( 'Theme Accent Color', 'rscards-maker' ); ?></label></th>
					<td>
						<input type="color" id="custom_card_accent" name="custom_card_accent" value="#3b82f6" />
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="custom_card_default_text"><?php esc_html_e( 'Default Greeting Text', 'rscards-maker' ); ?></label></th>
					<td>
						<textarea id="custom_card_default_text" name="custom_card_default_text" rows="3" class="large-text" placeholder="<?php esc_attr_e( 'Warmest wishes from our team to you!', 'rscards-maker' ); ?>"></textarea>
					</td>
				</tr>
			</table>

			<p class="submit">
				<button type="submit" name="rscards_add_custom_card" class="button button-primary button-hero"><?php esc_html_e( 'Save & Add Card to Catalog', 'rscards-maker' ); ?></button>
			</p>
		</form>
	</div>

	<!-- Shortcode & Quick Info Notice -->
	<div class="rscards-notice-box">
		<div class="rscards-notice-content">
			<span class="dashicons dashicons-shortcode notice-icon"></span>
			<div>
				<strong><?php esc_html_e( 'How to Display Greeting Cards on Your Website:', 'rscards-maker' ); ?></strong>
				<p><?php esc_html_e( 'Insert the shortcode', 'rscards-maker' ); ?> <code>[rs-cards-maker]</code> <?php esc_html_e( 'into any post, page, or widget. You can also use the native', 'rscards-maker' ); ?> <strong><?php esc_html_e( 'RsCards Maker Gutenberg block', 'rscards-maker' ); ?></strong> <?php esc_html_e( 'in the block editor.', 'rscards-maker' ); ?></p>
			</div>
		</div>
		<a href="<?php echo esc_url( admin_url( 'admin.php?page=rs-cards-maker-submissions' ) ); ?>" class="button button-secondary"><?php esc_html_e( 'View Sent Cards Log →', 'rscards-maker' ); ?></a>
	</div>

	<!-- Template Visibility Quick Toolbar -->
	<?php
	$disabled_ids   = Rscards_Maker_Cards::get_disabled_card_ids();
	$disabled_count = count( $disabled_ids );
	$total_count    = count( $cards );
	$active_count   = max( 0, $total_count - $disabled_count );
	$hide_defaults  = (bool) get_option( 'rscards_maker_hide_default_templates', 0 );
	?>
	<div class="rscards-visibility-toolbar" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 12px 18px; margin-bottom: 20px; gap: 12px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);">
		<div style="display: flex; align-items: center; gap: 12px;">
			<span class="dashicons dashicons-visibility" style="color: #2563eb; font-size: 20px; width: 20px; height: 20px;"></span>
			<div>
				<strong style="color: #0f172a; font-size: 14px;"><?php esc_html_e( 'Frontend Card Visibility:', 'rscards-maker' ); ?></strong>
				<span style="color: #475569; font-size: 13px; margin-left: 6px;">
					<?php printf( esc_html__( '%1$d Active / %2$d Hidden (Total %3$d)', 'rscards-maker' ), $active_count, $disabled_count, $total_count ); ?>
				</span>
				<?php if ( $hide_defaults ) : ?>
					<span style="background: #fef3c7; color: #92400e; font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 12px; margin-left: 8px;">
						<?php esc_html_e( 'Global: Defaults Hidden', 'rscards-maker' ); ?>
					</span>
				<?php endif; ?>
			</div>
		</div>
		<div style="display: flex; gap: 8px; flex-wrap: wrap;">
			<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'page' => 'rs-cards-maker', 'action' => 'bulk_toggle_defaults', 'state' => 'hide' ), admin_url( 'admin.php' ) ), 'rscards_bulk_toggle_action' ) ); ?>" class="button button-secondary" onclick="return confirm('<?php esc_attr_e( 'Hide all 24 built-in default templates on the frontend?', 'rscards-maker' ); ?>');">
				<span class="dashicons dashicons-hidden" style="line-height: 26px; font-size: 14px;"></span> <?php esc_html_e( 'Hide All Default Templates', 'rscards-maker' ); ?>
			</a>
			<a href="<?php echo esc_url( wp_nonce_url( add_query_arg( array( 'page' => 'rs-cards-maker', 'action' => 'bulk_toggle_defaults', 'state' => 'show' ), admin_url( 'admin.php' ) ), 'rscards_bulk_toggle_action' ) ); ?>" class="button button-secondary">
				<span class="dashicons dashicons-visibility" style="line-height: 26px; font-size: 14px;"></span> <?php esc_html_e( 'Show All Templates', 'rscards-maker' ); ?>
			</a>
		</div>
	</div>

	<!-- Category Filter Bar -->
	<div class="rscards-filter-bar">
		<button type="button" class="rscards-filter-btn active" data-filter="all"><?php esc_html_e( 'All Cards', 'rscards-maker' ); ?> (<?php echo count( $cards ); ?>)</button>
		<?php foreach ( $categories as $slug => $name ) : ?>
			<?php if ( 'all' !== $slug ) : ?>
				<button type="button" class="rscards-filter-btn" data-filter="<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $name ); ?></button>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>

	<!-- Card Grid -->
	<div class="rscards-grid">
		<?php foreach ( $cards as $card_id => $card ) : ?>
			<?php
			$edit_url     = add_query_arg(
				array(
					'page'     => 'rs-cards-maker-edit',
					'image_id' => $card_id,
				),
				admin_url( 'admin.php' )
			);
			$img_url      = Rscards_Maker_Cards::get_image_url( $card_id );
			$is_custom    = ! empty( $card['is_custom'] );
			$is_disabled  = Rscards_Maker_Cards::is_card_disabled( $card_id );
			$toggle_url   = wp_nonce_url(
				add_query_arg(
					array(
						'page'    => 'rs-cards-maker',
						'action'  => 'toggle_card_status',
						'card_id' => $card_id,
					),
					admin_url( 'admin.php' )
				),
				'rscards_toggle_card_' . $card_id
			);
			?>
			<div class="rscards-card-item <?php echo $is_disabled ? 'is-disabled-card' : ''; ?>" data-category="<?php echo esc_attr( $card['category'] ); ?>">
				<div class="rscards-card-thumb">
					<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy" />
					<span class="rscards-cat-badge"><?php echo esc_html( isset( $card['category_label'] ) ? $card['category_label'] : $card['category'] ); ?></span>
					
					<!-- Visibility Status Pill -->
					<?php if ( $is_disabled ) : ?>
						<span class="rscards-status-pill is-disabled" title="<?php esc_attr_e( 'Hidden from website visitors', 'rscards-maker' ); ?>">
							<span class="dashicons dashicons-hidden" style="font-size: 11px; width: 11px; height: 11px; line-height: 14px;"></span> <?php esc_html_e( 'Hidden', 'rscards-maker' ); ?>
						</span>
					<?php else : ?>
						<span class="rscards-status-pill is-active" title="<?php esc_attr_e( 'Visible to website visitors', 'rscards-maker' ); ?>">
							<span class="dashicons dashicons-yes-alt" style="font-size: 11px; width: 11px; height: 11px; line-height: 14px;"></span> <?php esc_html_e( 'Active', 'rscards-maker' ); ?>
						</span>
					<?php endif; ?>

					<?php if ( $is_custom ) : ?>
						<span style="position: absolute; bottom: 8px; right: 8px; background: #2563eb; color: #ffffff; font-size: 10px; font-weight: 700; padding: 2px 6px; border-radius: 4px; text-transform: uppercase;">
							<?php esc_html_e( 'Custom', 'rscards-maker' ); ?>
						</span>
					<?php endif; ?>
				</div>
				<div class="rscards-card-body">
					<h3 class="rscards-card-title"><?php echo esc_html( $card['title'] ); ?></h3>
					<p class="rscards-card-desc"><?php echo esc_html( $card['default_text'] ); ?></p>
					<div class="rscards-card-actions">
						<a href="<?php echo esc_url( $edit_url ); ?>" class="button button-primary"><?php esc_html_e( 'Customize', 'rscards-maker' ); ?></a>
						
						<?php if ( $is_disabled ) : ?>
							<a href="<?php echo esc_url( $toggle_url ); ?>" class="button button-secondary rscards-toggle-btn" title="<?php esc_attr_e( 'Make this card visible to visitors', 'rscards-maker' ); ?>" style="color: #15803d;">
								<span class="dashicons dashicons-visibility" style="font-size: 14px; width: 14px; height: 14px; line-height: 26px;"></span> <?php esc_html_e( 'Show', 'rscards-maker' ); ?>
							</a>
						<?php else : ?>
							<a href="<?php echo esc_url( $toggle_url ); ?>" class="button button-secondary rscards-toggle-btn" title="<?php esc_attr_e( 'Hide this card from site visitors', 'rscards-maker' ); ?>" style="color: #64748b;">
								<span class="dashicons dashicons-hidden" style="font-size: 14px; width: 14px; height: 14px; line-height: 26px;"></span> <?php esc_html_e( 'Hide', 'rscards-maker' ); ?>
							</a>
						<?php endif; ?>

						<a href="<?php echo esc_url( $img_url ); ?>" target="_blank" class="button button-secondary" title="<?php esc_attr_e( 'Preview Original Image', 'rscards-maker' ); ?>"><?php esc_html_e( 'Preview', 'rscards-maker' ); ?></a>

						<?php if ( $is_custom ) : ?>
							<?php
							$del_url = wp_nonce_url(
								add_query_arg(
									array(
										'page'    => 'rs-cards-maker',
										'action'  => 'delete_custom_card',
										'card_id' => $card_id,
									),
									admin_url( 'admin.php' )
								),
								'rscards_delete_custom_card_' . $card_id
							);
							?>
							<a href="<?php echo esc_url( $del_url ); ?>" class="button" onclick="return confirm('<?php esc_attr_e( 'Delete this custom card?', 'rscards-maker' ); ?>');" style="color: #ef4444;" title="<?php esc_attr_e( 'Delete Card', 'rscards-maker' ); ?>">
								<span class="dashicons dashicons-trash" style="font-size: 14px; width: 14px; height: 14px; line-height: 26px;"></span>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
