<?php
/**
 * Admin view: Submissions Log (Cards Sent History)
 *
 * @since      1.2.0
 * @package    Rscards_Maker
 * @subpackage Rscards_Maker/admin/partials
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $wpdb;
$table_name = $wpdb->prefix . 'rscards_submissions';

// Search filter
$search_query = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';
$where_sql    = '1=1';
$params       = array();

if ( ! empty( $search_query ) ) {
	$like         = '%' . $wpdb->esc_like( $search_query ) . '%';
	$where_sql   .= ' AND (name LIKE %s OR sender_email LIKE %s OR recipient_email LIKE %s OR message LIKE %s)';
	$params[]     = $like;
	$params[]     = $like;
	$params[]     = $like;
	$params[]     = $like;
}

if ( ! empty( $params ) ) {
	$submissions = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table_name WHERE $where_sql ORDER BY id DESC LIMIT 100", $params ), ARRAY_A );
	$total_count = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $table_name WHERE $where_sql", $params ) );
} else {
	$submissions = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY id DESC LIMIT 100", ARRAY_A );
	$total_count = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" );
}

$export_url = wp_nonce_url(
	add_query_arg(
		array(
			'page'   => 'rs-cards-maker-submissions',
			'action' => 'export_submissions_csv',
		),
		admin_url( 'admin.php' )
	),
	'rscards_export_csv'
);
?>

<div class="wrap rscards-admin-wrap">
	<div class="rscards-header">
		<div class="rscards-header-title">
			<h1><?php esc_html_e( 'Submissions Log — Sent Greeting Cards', 'rscards-maker' ); ?></h1>
			<p class="rscards-subtitle"><?php printf( esc_html__( 'Total Logged Cards: %d', 'rscards-maker' ), intval( $total_count ) ); ?></p>
		</div>
		<div class="rscards-header-links">
			<a href="<?php echo esc_url( $export_url ); ?>" class="button button-primary"><span class="dashicons dashicons-download"></span> <?php esc_html_e( 'Export to CSV', 'rscards-maker' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=rs-cards-maker' ) ); ?>" class="button">← <?php esc_html_e( 'Back to Cards', 'rscards-maker' ); ?></a>
		</div>
	</div>

	<?php if ( isset( $_GET['deleted'] ) ) : ?>
		<div class="notice notice-success is-dismissible">
			<p><?php esc_html_e( 'Submission entry deleted successfully.', 'rscards-maker' ); ?></p>
		</div>
	<?php endif; ?>

	<!-- Search Bar -->
	<div class="rscards-search-bar" style="margin-bottom: 20px; display: flex; justify-content: flex-end;">
		<form method="get" action="">
			<input type="hidden" name="page" value="rs-cards-maker-submissions" />
			<input type="search" name="s" value="<?php echo esc_attr( $search_query ); ?>" placeholder="<?php esc_attr_e( 'Search by sender, recipient...', 'rscards-maker' ); ?>" style="width: 260px;" />
			<button type="submit" class="button button-secondary"><?php esc_html_e( 'Search Log', 'rscards-maker' ); ?></button>
			<?php if ( ! empty( $search_query ) ) : ?>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=rs-cards-maker-submissions' ) ); ?>" class="button"><?php esc_html_e( 'Reset', 'rscards-maker' ); ?></a>
			<?php endif; ?>
		</form>
	</div>

	<div class="rscards-panel">
		<?php if ( empty( $submissions ) ) : ?>
			<div class="rscards-empty-state">
				<span class="dashicons dashicons-email-alt" style="font-size: 48px; width: 48px; height: 48px; color: #94a3b8;"></span>
				<h3><?php esc_html_e( 'No cards found', 'rscards-maker' ); ?></h3>
				<p><?php esc_html_e( 'When visitors send greeting cards via [rs-cards-maker] or the Gutenberg block, their delivery history will appear here.', 'rscards-maker' ); ?></p>
			</div>
		<?php else : ?>
			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th style="width: 50px;"><?php esc_html_e( 'ID', 'rscards-maker' ); ?></th>
						<th style="width: 80px;"><?php esc_html_e( 'Card', 'rscards-maker' ); ?></th>
						<th><?php esc_html_e( 'Sender', 'rscards-maker' ); ?></th>
						<th><?php esc_html_e( 'Recipient(s)', 'rscards-maker' ); ?></th>
						<th><?php esc_html_e( 'Personal Message', 'rscards-maker' ); ?></th>
						<th style="width: 110px;"><?php esc_html_e( 'Status', 'rscards-maker' ); ?></th>
						<th style="width: 150px;"><?php esc_html_e( 'Date Sent / Scheduled', 'rscards-maker' ); ?></th>
						<th style="width: 120px;"><?php esc_html_e( 'Action', 'rscards-maker' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $submissions as $sub ) : ?>
						<?php
						$card = Rscards_Maker_Cards::get( intval( $sub['image_id'] ) );
						$card_name = $card ? $card['title'] : sprintf( __( 'Card #%d', 'rscards-maker' ), intval( $sub['image_id'] ) );
						$img_url = Rscards_Maker_Cards::get_image_url( intval( $sub['image_id'] ) );
						$delete_url = wp_nonce_url(
							add_query_arg(
								array(
									'page'   => 'rs-cards-maker-submissions',
									'action' => 'delete_submission',
									'sub_id' => $sub['id'],
								),
								admin_url( 'admin.php' )
							),
							'rscards_delete_submission_' . $sub['id']
						);

						$view_url = ! empty( $sub['view_token'] ) ? add_query_arg( 'rscard_view', $sub['view_token'], home_url( '/' ) ) : '';
						$status = ! empty( $sub['status'] ) ? $sub['status'] : 'sent';
						?>
						<tr>
							<td>#<?php echo esc_html( $sub['id'] ); ?></td>
							<td>
								<a href="<?php echo esc_url( $img_url ); ?>" target="_blank" title="<?php echo esc_attr( $card_name ); ?>">
									<img src="<?php echo esc_url( $img_url ); ?>" alt="" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;" />
								</a>
							</td>
							<td>
								<strong><?php echo esc_html( $sub['name'] ); ?></strong><br>
								<a href="mailto:<?php echo esc_attr( $sub['sender_email'] ); ?>" style="font-size: 12px; color: #64748b;"><?php echo esc_html( $sub['sender_email'] ); ?></a>
							</td>
							<td>
								<span style="word-break: break-word; font-size: 12.5px;"><?php echo esc_html( $sub['recipient_email'] ); ?></span>
							</td>
							<td>
								<em style="font-size: 13px; color: #334155;">"<?php echo esc_html( wp_trim_words( $sub['message'], 12, '...' ) ); ?>"</em>
							</td>
							<td>
								<?php
								$labels = array( 'pending' => __( 'Pending', 'rscards-maker' ), 'scheduled' => __( 'Scheduled', 'rscards-maker' ), 'processing' => __( 'Processing', 'rscards-maker' ), 'sent' => __( 'Accepted for sending', 'rscards-maker' ), 'failed' => __( 'Failed', 'rscards-maker' ), 'partial' => __( 'Partially sent', 'rscards-maker' ), 'uncertain' => __( 'Unconfirmed — check before retrying', 'rscards-maker' ), 'viewed' => __( 'Legacy viewed record', 'rscards-maker' ) );
								echo esc_html( $labels[ $status ] ?? __( 'Unknown', 'rscards-maker' ) );
								if ( ! empty( $sub['viewed_at'] ) ) { echo '<br>' . esc_html( sprintf( __( 'Link opened: %s', 'rscards-maker' ), $sub['viewed_at'] ) ); }
								$results = json_decode( $sub['delivery_results'] ?? '', true );
								if ( is_array( $results ) ) {
									echo '<details><summary>' . esc_html__( 'Recipient results', 'rscards-maker' ) . '</summary>';
									foreach ( $results as $email => $state ) { echo '<div>' . esc_html( $email . ': ' . $state ) . '</div>'; }
									echo '</details>';
								}
								?>
							</td>
							<td>
								<?php if ( 'scheduled' === $status && ! empty( $sub['schedule_date'] ) ) : ?>
									<span style="color: #d97706; font-weight: 600; font-size: 12px;">
										<?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ) . ' T', strtotime( $sub['schedule_date'] . ' UTC' ) ) ); ?>
									</span>
								<?php else : ?>
									<span style="font-size: 12px; color: #64748b;">
										<?php echo esc_html( date_i18n( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $sub['time'] ) ) ); ?>
									</span>
								<?php endif; ?>
							</td>
							<td>
								<div style="display: flex; gap: 6px; align-items: center;">
									<?php if ( ! empty( $view_url ) ) : ?>
										<a href="<?php echo esc_url( $view_url ); ?>" target="_blank" class="button button-small" title="<?php esc_attr_e( 'View 3D Card', 'rscards-maker' ); ?>">
											👁️
										</a>
									<?php endif; ?>
									<a href="<?php echo esc_url( $delete_url ); ?>" class="button button-small" onclick="return confirm('<?php esc_attr_e( 'Delete this entry?', 'rscards-maker' ); ?>');" style="color: #ef4444;" title="<?php esc_attr_e( 'Delete', 'rscards-maker' ); ?>">
										<span class="dashicons dashicons-trash" style="font-size: 14px; width: 14px; height: 14px; line-height: 26px;"></span>
									</a>
								</div>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		<?php endif; ?>
	</div>
</div>
