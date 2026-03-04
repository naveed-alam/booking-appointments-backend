<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>
<div class="be_user_profile_endpoints">
<p><?php
global $wp;
$current_user = wp_get_current_user();
	printf(
		__( 'Hello %1$s (not %1$s? <a href="%2$s">Log out</a>)', 'book-easy' ),
		'<strong>' . esc_html( $current_user->display_name ) . '</strong>',
		esc_url( wp_logout_url($wp->request) )
	);
	$processing = count(get_posts(array('post_type' => 'be_appointments', 'posts_per_page' => '-1', 'post_status' => 'publish','meta_query' => array(array(
'key' => 'be_appointment_status',
'value' => 'processing',
),
array(
'key' => 'be_appointment_user',
'value' => get_current_user_id(),
)
))));
	$pending = count(get_posts(array('post_type' => 'be_appointments', 'posts_per_page' => '-1', 'post_status' => 'publish','meta_query' => array(array(
'key' => 'be_appointment_status',
'value' => 'pending',
),
array(
'key' => 'be_appointment_user',
'value' => get_current_user_id(),
)
))));
	$confirmation = count(get_posts(array('post_type' => 'be_appointments', 'posts_per_page' => '-1', 'post_status' => 'publish','meta_query' => array(array(
'key' => 'be_appointment_status',
'value' => 'confirmation',
),
array(
'key' => 'be_appointment_user',
'value' => get_current_user_id(),
)
))));
	$completed = count(get_posts(array('post_type' => 'be_appointments', 'posts_per_page' => '-1', 'post_status' => 'publish','meta_query' => array(array(
'key' => 'be_appointment_status',
'value' => 'completed',
),
array(
'key' => 'be_appointment_user',
'value' => get_current_user_id(),
)
))));
	$cancelled = count(get_posts(array('post_type' => 'be_appointments', 'posts_per_page' => '-1', 'post_status' => 'publish','meta_query' => array(array(
'key' => 'be_appointment_status',
'value' => 'cancelled',
),
array(
'key' => 'be_appointment_user',
'value' => get_current_user_id(),
)
))));
	$refunded = count(get_posts(array('post_type' => 'be_appointments', 'posts_per_page' => '-1', 'post_status' => 'publish','meta_query' => array(array(
'key' => 'be_appointment_status',
'value' => 'refunded',
),
array(
'key' => 'be_appointment_user',
'value' => get_current_user_id(),
)
))));
	$failed = count(get_posts(array('post_type' => 'be_appointments', 'posts_per_page' => '-1', 'post_status' => 'publish','meta_query' => array(array(
'key' => 'be_appointment_status',
'value' => 'failed',
),
array(
'key' => 'be_appointment_user',
'value' => get_current_user_id(),
)
))));
?></p>
	<div class="be_my_bookings_status booking_row">
		<div class="booking_processing booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Processing', 'easy-book'), $processing); ?></span>
		</div>
		<div class="booking_confirmation booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Confirm', 'easy-book'), $confirmation); ?></span>
		</div>
		<div class="booking_completed booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Completed', 'easy-book'), $completed); ?></span>
		</div>
		<div class="booking_cancelled booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Cancelled', 'easy-book'), $cancelled); ?></span>
		</div>
		<div class="booking_failed booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Failed', 'easy-book'), $failed); ?></span>
		</div>
		<div class="booking_refunded booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Refunded', 'easy-book'), $refunded); ?></span>
		</div>
		<div class="booking_pending booking_column_3">
			<span><?php printf('%s (%s)', esc_html__('Pending', 'easy-book'), $pending); ?></span>
		</div>
	</div>
</div>