<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div class="wpmajesty_user_profile_endpoints">
<p><?php
global $wp;
global $wpdb;
$current_user = wp_get_current_user();
	printf(
		wp_kses(
			/* translators: 1: User display name, 2: Logout URL. */
			__( 'Hello %1$s (not %1$s? <a href="%2$s">Log out</a>)', 'booking-and-appointment' ),
			array(
				'a' => array(
					'href' => array(),
				),
			)
		),
		'<strong>' . esc_html( $current_user->display_name ) . '</strong>',
		esc_url( wp_logout_url( $wp->request ) )
	);
	$user_id                  = get_current_user_id();
	$processing_appointment   = wpmajesty_count_appointments( $user_id, 'processing');
	$pending_appointment      = wpmajesty_count_appointments( $user_id, 'pending');
	$confirmation_appointment = wpmajesty_count_appointments( $user_id, 'confirmation');
	$completed_appointment    = wpmajesty_count_appointments( $user_id, 'completed');
	$cancelled_appointment    = wpmajesty_count_appointments( $user_id, 'cancelled');
	$refunded_appointment     = wpmajesty_count_appointments( $user_id, 'refunded');
	$failed_appointment       = wpmajesty_count_appointments( $user_id, 'failed');
?></p>
	<div class="wpmajesty_my_bookings_status booking_row">
		<div class="booking_processing booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Processing', 'booking-and-appointment'), esc_html($processing_appointment)); ?></span>
		</div>
		<div class="booking_confirmation booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Confirm', 'booking-and-appointment'), esc_html($confirmation_appointment)); ?></span>
		</div>
		<div class="booking_completed booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Completed', 'booking-and-appointment'), esc_html($completed_appointment)); ?></span>
		</div>
		<div class="booking_cancelled booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Cancelled', 'booking-and-appointment'), esc_html($cancelled_appointment)); ?></span>
		</div>
		<div class="booking_failed booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Failed', 'booking-and-appointment'), esc_html($failed_appointment)); ?></span>
		</div>
		<div class="booking_refunded booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Refunded', 'booking-and-appointment'), esc_html($refunded_appointment)); ?></span>
		</div>
		<div class="booking_pending booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Pending', 'booking-and-appointment'), esc_html($pending_appointment)); ?></span>
		</div>
	</div>
</div>