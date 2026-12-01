<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

$appointments = wpmajesty_get_all_appointments();
?>
<div class="wpmajesty_user_profile_endpoints">
	<?php if ( !empty($appointments) ) {
	echo '<table>
	<tr>
	<th>'.esc_html__('Title', 'booking-and-appointment').'</th>
	<th>'.esc_html__('Service', 'booking-and-appointment').'</th>
	<th>'.esc_html__('Provider', 'booking-and-appointment').'</th>
	<th>'.esc_html__('Type', 'booking-and-appointment').'</th>
	<th>'.esc_html__('Date', 'booking-and-appointment').'</th>
	<th>'.esc_html__('Time', 'booking-and-appointment').'</th>
	<th>'.esc_html__('Price', 'booking-and-appointment').'</th>
	<th>'.esc_html__('Status', 'booking-and-appointment').'</th>
	<th>'.esc_html__('Action', 'booking-and-appointment').'</th>
	</tr>';
	$current = date_create(date("Y-m-d H:i:s"));
	foreach ( $appointments as $appointment ) {
		$meta = wpmajesty_appointment_meta_query($appt->ID);
		$service_id       = $meta['wpmajesty_appointment_service_id'] ?? '';
		$provider_id      = $meta['wpmajesty_appointment_provider_id'] ?? '';
		$type             = $meta['wpmajesty_appointment_timing_type'] ?? '';
		$date             = $meta['wpmajesty_appointment_booking_date'] ?? '';
		$status           = $appointment['status'] ?? '';
// 		$status           = $meta['wpmajesty_appointment_status'] ?? '';
		$price            = $meta['wpmajesty_appointment_price'] ?? '';
		$from_time        = $meta['wpmajesty_appointment_booking_date_slot_from_time'] ?? '';
		$to_time          = $meta['wpmajesty_appointment_booking_date_slot_to_time'] ?? '';
		echo '<tr>
			<td>' . esc_html(get_the_title($service_id)) . '</td>
			<td>' . esc_html(get_the_title($provider_id)) . '</td>
			<td>' . esc_html($type) . '</td>
			<td>' . esc_html($date) . '</td>
			<td>' . sprintf( '%s - %s', esc_html($from_time), esc_html($to_time) ) . '</td>
			<td>' . esc_html(wpmajesty_currency_format( $price )) . '</td>
			<td>' . esc_html( $status ) . '</td>
			<td>' . esc_html($status) . '</td>
		</tr>';
	}
	echo '</table>';
} else {
	esc_html_e('No appointments', 'booking-and-appointment');
}
?>
</div>