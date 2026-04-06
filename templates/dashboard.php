<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div class="be_user_profile_endpoints">
<p><?php
global $wp;
global $wpdb;
$current_user = wp_get_current_user();
	printf(
		__( 'Hello %1$s (not %1$s? <a href="%2$s">Log out</a>)', 'book-easy' ),
		'<strong>' . esc_html( $current_user->display_name ) . '</strong>',
		esc_url( wp_logout_url($wp->request) )
	);
	$user_id                  = get_current_user_id();
	$processing_appointment   = be_count_appointments( $user_id, 'processing');
	$pending_appointment      = be_count_appointments( $user_id, 'pending');
	$confirmation_appointment = be_count_appointments( $user_id, 'confirmation');
	$completed_appointment    = be_count_appointments( $user_id, 'completed');
	$cancelled_appointment    = be_count_appointments( $user_id, 'cancelled');
	$refunded_appointment     = be_count_appointments( $user_id, 'refunded');
	$failed_appointment       = be_count_appointments( $user_id, 'failed');
?></p>
	<div class="be_my_bookings_status booking_row">
		<div class="booking_processing booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Processing', 'easy-book'), $processing_appointment); ?></span>
		</div>
		<div class="booking_confirmation booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Confirm', 'easy-book'), $confirmation_appointment); ?></span>
		</div>
		<div class="booking_completed booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Completed', 'easy-book'), $completed_appointment); ?></span>
		</div>
		<div class="booking_cancelled booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Cancelled', 'easy-book'), $cancelled_appointment); ?></span>
		</div>
		<div class="booking_failed booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Failed', 'easy-book'), $failed_appointment); ?></span>
		</div>
		<div class="booking_refunded booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Refunded', 'easy-book'), $refunded_appointment); ?></span>
		</div>
		<div class="booking_pending booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Pending', 'easy-book'), $pending_appointment); ?></span>
		</div>
	</div>
</div>