<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

global $wpdb;
$sql = "SELECT COUNT(*) FROM {$wpdb->prefix}appointments";
$appointments = $wpdb->get_var( $sql );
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
		$meta = be_appointment_meta_query($appt->ID);
		$service_id       = $meta['be_appointment_service_id'] ?? '';
		$provider_id      = $meta['be_appointment_provider_id'] ?? '';
		$type             = $meta['be_appointment_timing_type'] ?? '';
		$date             = $meta['be_appointment_booking_date'] ?? '';
		$status           = $meta['be_appointment_status'] ?? '';
		$price            = $meta['be_appointment_price'] ?? '';
		$from_time        = $meta['be_appointment_booking_date_slot_from_time'] ?? '';
		$to_time          = $meta['be_appointment_booking_date_slot_to_time'] ?? '';
		echo '<tr>
			<td>' . esc_html__(get_the_title($service_id)) . '</td>
			<td>' . esc_html__(get_the_title($provider_id)) . '</td>
			<td>' . $type . '</td>
			<td>' . $date . '</td>
			<td>' . sprintf( '%s - %s', $from_time, $to_time ) . '</td>
			<td>' . be_currency_format( $price ) . '</td>
			<td>' . esc_html__( $status ) . '</td>
			<td>' . $status . '</td>
		</tr>';
	}
	echo '</table>';
} else {
	esc_html_e('No appointments', 'book-easy');
}
?>
</div>