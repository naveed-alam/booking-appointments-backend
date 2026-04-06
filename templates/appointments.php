<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$appointments = get_posts(
	array(
		'post_type'      => 'be_appointments',
		'post_status'    => 'publish', 
		'posts_per_page' => -1, 
		'fields'         => 'ids',
 		'meta_query'     => array(
 			array(
 				'key'     => 'be_appointment_user',
	 			'value'   => get_current_user_id(),
				'compare' => '=',
 			),
 		)
	)
);
?>
<div class="be_user_profile_endpoints">
	<?php if ( !empty($appointments) ) {
	echo '<table>
	<tr>
	<th>'.esc_html__('Title', 'book-easy').'</th>
	<th>'.esc_html__('Service', 'book-easy').'</th>
	<th>'.esc_html__('Provider', 'book-easy').'</th>
	<th>'.esc_html__('Type', 'book-easy').'</th>
	<th>'.esc_html__('Date', 'book-easy').'</th>
	<th>'.esc_html__('Time', 'book-easy').'</th>
	<th>'.esc_html__('Price', 'book-easy').'</th>
	<th>'.esc_html__('Status', 'book-easy').'</th>
	<th>'.esc_html__('Action', 'book-easy').'</th>
	</tr>';
	$current = date_create(date("Y-m-d H:i:s"));
	foreach ( $appointments as $appointment ) {
		$service_id       = get_post_meta($appointment, 'be_appointment_service_id', true);
		$provider_id      = get_post_meta($appointment, 'be_appointment_provider_id', true);
		$type             = get_post_meta($appointment, 'be_appointment_timing_type', true);
		$date             = get_post_meta($appointment, 'be_appointment_booking_date', true);
		$is_date_passed   = date_diff($current, date_create(date('Y-m-d H:i:s', strtotime($date))));
		$status           = get_post_meta($appointment, 'be_appointment_status', true);
		$price            = get_post_meta($appointment, 'be_appointment_price', true);
		$from_time        = get_post_meta($appointment, 'be_appointment_booking_date_slot_from_time', true);
		$to_time          = get_post_meta($appointment, 'be_appointment_booking_date_slot_to_time', true);
		$appointment_date = date_create(get_the_date('Y-m-d H:i:s', $appointment));
		$diff_hours       = date_diff($current, $appointment_date);
		echo '<tr>
			<td>' . esc_html__(get_the_title($appointment)) . '</td>
			<td>' . esc_html__(get_the_title($service_id)) . '</td>
			<td>' . esc_html__(get_the_title($provider_id)) . '</td>
			<td>' . $type . '</td>
			<td>' . $date . '</td>
			<td>' . sprintf( '%s - %s', $from_time, $to_time ) . '</td>
			<td>' . be_currency_format( $price ) . '</td>
			<td>' . esc_html__( $status ) . '</td>';
		if ( $status === 'cancelled' ) {
			echo '<td>' . $status . '</td>';
		}  else if ( $status === 'completed' ) {
			echo '<td>' . $status . '</td>';
		} else {
			$all_settings = get_option('be_general_settings');
			$cancellation = !empty($all_settings['be_booking_cancellation']) ? $all_settings['be_booking_cancellation'] : '';
			$hours        = !empty($all_settings['be_cancel_appointment_before_hours']) ? $all_settings['be_cancel_appointment_before_hours'] : 0;
			 if ( ( $cancellation === 'before-hours' && $hours > $diff_hours->h) || $cancellation === 'anytime' ) {
				 if ( $is_date_passed->d <= 0 ) {
					echo '<td>'. esc_html__('Appointment expired', 'book-easy').'</td>';
				} else {
					echo '<td>'.sprintf('<span class="be_cancel_appointment" data-id="%s">%s</span><span class="dashicons dashicons-update be_loading"></span>', $appointment, esc_html__('Cancel Appointment', 'easy-book')).'</td>';
				 }
			} else {
				echo '<td>'.sprintf('<span class="">%s</span>', esc_html__('N/A', 'easy-book')).'</td>';
			}
		}
		echo '</tr>';
	}
	echo '</table>';
} else {
	esc_html_e('No appointments', 'book-easy');
}
?>
</div>