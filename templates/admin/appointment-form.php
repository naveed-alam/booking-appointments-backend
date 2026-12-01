<?php
defined( 'ABSPATH' ) || exit;
if ( empty( $id ) ) {
	return;
}
$appointment = wpmajesty_get_single_appointment( $id );
if ( ! $appointment ) return;
$meta = wpmajesty_appointment_meta_query( $id );
$appointment_id   = $appointment['ID'];
$name             = $appointment['name'];
$user_id          = $appointment['user_id'];
$email            = $appointment['email'];
$appointment_status   = $appointment['appointment_status'];
$appointment_date = $appointment['appointment_date'];

$appointment_data = $meta['wpmajesty_appointment_data'];

$from             = $appointment_data['slot_from_time'] ?? '';
$to               = $appointment_data['slot_to_time'] ?? '';
$CTfrom           = $appointment_data['timezone_converted_from_time'] ?? ''; // timezone conversion time.
$CTto             = $appointment_data['timezone_converted_to_time'] ?? ''; // timezone conversion time.
$service_id       = $appointment_data['service_id'] ?? '';
$provider_id      = $appointment_data['provider_id'] ?? '';
$type             = $appointment_data['timing_type'] ?? '';
$price            = $appointment_data['price'] ?? '';
$meeting_link     = $meta['wpmajesty_meeting_link'] ?? '';
$formdata         = json_decode( $appointment_data['form_data'] ?? '', true );
$reminder1        = $meta['wpmajesty_reminder_24_sent'] ?? '';
$reminder2        = $meta['wpmajesty_reminder_1_sent'] ?? '';
$timezone         = $appointment_data['booking_timezone'] ?? '';
$date             = $appointment_data['booking_date'] ?? '';
$payment_order_id = $meta['payment_order_id'] ?? '';
$payment_status   = $meta['payment_status'] ?? '';
$payment_method   = $meta['payment_method'] ?? '';
$appointment_status = $meta['appointment_status'] ?? '';
$services         = get_posts( array( 'post_type' => 'wpmajesty_services', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
$providers        = get_posts( array( 'post_type' => 'wpmajesty_providers', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
$all_settings     = get_option('wpmajesty_general_settings');
$auto_complete_appointment = !empty($all_settings['wpmajesty_autocomplete_appointments']) ? $all_settings['wpmajesty_autocomplete_appointments'] : ''; 
$cancellation_appointment  = !empty($all_settings['wpmajesty_booking_cancellation_by_provider']) ? $all_settings['wpmajesty_booking_cancellation_by_provider'] : '';
$user                      = wp_get_current_user();
$roles                     = ( array ) $user->roles;
?>
<div id="be-services-key" class="panel">
	<form method="post" class="be-update-appointment">
		<h3><?php esc_html_e( 'Edit Appointment', 'booking-and-appointment' ); ?></h3>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e('ID', 'booking-and-appointment'); ?></th>
				<td><?php echo esc_html( $appointment_id ); ?></td>
			</tr>
			<tr>
				<th><?php esc_html_e('Reminder 1', 'booking-and-appointment'); ?></th>
				<td>
					<?php echo !empty($reminder1) ? esc_html__('Reminder sent.', 'booking-and-appointment') : esc_html__('No Reminder sent.', 'booking-and-appointment'); ?>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e('Reminder 2', 'booking-and-appointment'); ?></th>
				<td>
					<?php echo !empty($reminder2) ? esc_html__('Reminder sent.', 'booking-and-appointment') : esc_html__('No Reminder sent.', 'booking-and-appointment'); ?>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e('Payment Method', 'booking-and-appointment'); ?></th>
				<td><?php echo esc_html( $payment_method ); ?></td>
			</tr>
			<tr>
				<th><?php esc_html_e('Payment Status', 'booking-and-appointment'); ?></th>
				<td>
					<select class="regular-text" name="payment_status">
						<option value="pending" <?php selected( 'pending', $payment_status ); ?>><?php esc_html_e( 'Pending', 'booking-and-appointment'); ?></option>
						<option value="paid" <?php selected( 'paid', $payment_status ); ?>><?php esc_html_e( 'Paid', 'booking-and-appointment'); ?></option>
					</select>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e('Payment Order ID', 'booking-and-appointment'); ?></th>
				<td><?php echo esc_html( $payment_order_id ); ?></td>
			</tr>
			<tr>
				<th><?php esc_html_e('Name', 'booking-and-appointment'); ?></th>
				<td><input type="text" name="wpmajesty_name" class="regular-text" step="any" value="<?php echo esc_attr( $name ); ?>" /></td>
			</tr>
			<tr>
				<th><?php esc_html_e('Email', 'booking-and-appointment'); ?></th>
				<td><input type="text" name="wpmajesty_email" class="regular-text" step="any" value="<?php echo esc_attr( $email ); ?>" /></td>
			</tr>
			<tr>
				<th><?php esc_html_e('Booking Date', 'booking-and-appointment'); ?></th>
				<td><?php echo esc_html( $appointment_date ); ?></td>
			</tr>
			<tr>
				<th><?php esc_html_e('Meeting Link', 'booking-and-appointment'); ?></th>
				<td><a href="<?php echo esc_url($meeting_link); ?>"><?php echo esc_html( $meeting_link ); ?></a></td>
			</tr>
			<tr>
				<th><?php esc_html_e('Date Type', 'booking-and-appointment'); ?></th>
				<td>
					<select name="wpmajesty_appointment_timing_type" class="regular-text wpmajesty_appointment_timing_type">
						<option value="custom" <?php selected('custom', $type); ?>><?php esc_html_e('Custom Time Slot', 'booking-and-appointment'); ?></option>
						<option value="interval" <?php selected('interval', $type); ?>><?php esc_html_e('Interval Time Slot', 'booking-and-appointment'); ?></option>
						<option value="date" <?php selected('date', $type); ?>><?php esc_html_e('Date', 'booking-and-appointment'); ?></option>
					</select>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e('Service ID', 'booking-and-appointment'); ?></th>
				<td>
					<select name="wpmajesty_appointment_service_id" class="regular-text">
						<?php if ( !empty($services) ) {
							foreach ( $services as $service ) { ?>
						<option value="<?php echo esc_attr($service->ID) ?>" <?php selected($service->ID, $service_id); ?>><?php echo esc_html($service->post_title); ?></option>
						<?php }
						} ?>
					</select>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e('Provider ID', 'booking-and-appointment'); ?></th>
				<td>
					<select name="wpmajesty_appointment_provider_id" class="regular-text">
						<?php
						if ( !empty($providers) ) {
							foreach ( $providers as $provider ) { ?>
								<option value="<?php echo esc_attr($provider->ID) ?>" <?php selected($provider->ID, $provider_id); ?>><?php echo esc_html($provider->post_title); ?></option>
							<?php
							}
						} ?>
					</select>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e('Date', 'booking-and-appointment'); ?></th>
				<td><input type="date" name="wpmajesty_appointment_booking_date" class="regular-text" value="<?php echo esc_attr($date); ?>" /></td>
			</tr>
			<tr>
				<th><?php printf('%s (%s)', esc_html_e('Price', 'booking-and-appointment'), esc_html(wpmajesty_currency_format())); ?></th>
				<td><input type="number" name="wpmajesty_appointment_price" class="regular-text" step="any" value="<?php echo esc_attr($price); ?>" /></td>
			</tr>
			<?php $server_timezone = get_option( 'timezone_string' ); ?>
			<tr class="be-timing-fields">
				<th><?php printf( '%s (%s)', esc_html_e('Start Time', 'booking-and-appointment'), esc_html( $server_timezone ) ); ?></th>
				<td><input type="time" name="wpmajesty_appointment_booking_date_slot_from_time" value="<?php echo esc_attr($from); ?>" /></td>
			</tr>
			<tr class="be-timing-fields">
				<th><?php printf( '%s (%s)', esc_html_e('Start Time', 'booking-and-appointment'), esc_html( $server_timezone ) ); ?></th>
				<td><input type="time" name="wpmajesty_appointment_booking_date_slot_to_time" value="<?php echo esc_attr($to); ?>" /></td>
			</tr>
			
			<tr class="be-timing-fields">
				<th><?php printf( '%s (%s)', esc_html_e('Start Time', 'booking-and-appointment'), esc_html( $timezone ) ); ?></th>
				<td><input type="time" name="timezone_converted_from_time" value="<?php echo esc_attr($CTfrom); ?>" /></td>
			</tr>
			<tr class="be-timing-fields">
				<th><?php printf( '%s (%s)', esc_html_e('End Time', 'booking-and-appointment'), esc_html( $timezone ) ); ?></th>
				<td><input type="time" name="timezone_converted_to_time" value="<?php echo esc_attr($CTto); ?>" /></td>
			</tr>
			
			<tr class="be-timing-fields">
				<th><?php esc_html_e('Timezone', 'booking-and-appointment'); ?></th>
				<td><?php echo esc_html($timezone); ?></td>
			</tr>
			<?php if ( !empty($user_id) ) { ?>
				<tr>
					<th><?php esc_html_e('Appointment User', 'booking-and-appointment'); ?></th>
					<td>
						<?php echo esc_html( get_user_by( 'id', $user_id )->display_name ); ?>
					</td>
				</tr>
			<?php } ?>
			<tr>
				<th><?php esc_html_e('Appointment Status', 'booking-and-appointment'); ?></th>
				<td>
					<select name="appointment_status" class="regular-text">
						<option value="pending" <?php selected('pending', $appointment_status); ?>><?php esc_html_e('Pending', 'booking-and-appointment'); ?></option>
						<option value="processing" <?php selected('processing', $appointment_status); ?>><?php esc_html_e('Processing', 'booking-and-appointment'); ?></option>
						<option value="confirmed" <?php selected('confirmed', $appointment_status); ?>><?php esc_html_e('Confirmed', 'booking-and-appointment'); ?></option>
						<?php if ( in_array('administrator', $roles) || ('provider-complete' == $auto_complete_appointment && in_array('wpmajesty_provider', $roles)) ) { ?>
							<option value="completed" <?php selected('completed', $appointment_status); ?>><?php esc_html_e('Completed', 'booking-and-appointment'); ?></option>
						<?php } ?>
					</select>
				</td>
			</tr>
			<tr><th colspan="2"><?php esc_html_e('Form Data', 'booking-and-appointment') ?></th></tr>
			<?php
			if ( !empty($formdata) ) {
				foreach ( $formdata as $data ) {
					$type           = ! empty( $data['type'] ) ? $data['type'] : '';
					$label          = ! empty( $data['label'] ) ? $data['label'] : '';
					$value          = ! empty( $data['value'] ) ? $data['value'] : '';
					$checkboxesData = ! empty( $data['checkboxesData'] ) ? $data['checkboxesData'] : array();
					if ( $type === 'select' || $type === 'radio' ) {
						if ( empty($value) ) {
							continue;
						}
					?>
					<tr>
						<th><?php echo esc_html( $label ); ?></th>
						<td><?php printf( '%s', is_array( $value ) ? implode( ',', esc_html($value)) : esc_html($value) ); ?></td>
					</tr>
					<?php } else if ( $type === 'checkbox' ) { ?>
					<tr>
						<th><?php echo esc_html( $label ); ?></th>
						<td>
							<?php
							if ( ! empty( $value ) ) {
								$checkboxesData = array_filter( $value );
								foreach ( $checkboxesData as $checkbox ) {
								?>
									<p><?php echo esc_html( $checkbox ); ?></p>
								<?php
								}
							}
						?>
						</td>
					</tr>
					<?php
					} else if ( $type === 'file' ) {
						if ( empty( $value ) ) {
							continue;
						}
						$atachment = wp_get_attachment_url( $value );
						?>
						<tr>
							<th><?php echo esc_html( $label ); ?></th>
							<td><a href="<?php echo esc_url( $atachment ); ?>" target="_blank"><?php esc_html_e( 'View', 'booking-and-appointment' ); ?></a></td>
						</tr>
						<?php
					} else {
						if ( empty($value) ) {
							continue;
						}
						?>
						<tr>
							<th><?php echo esc_html( $label ); ?></th>
							<td><?php printf( '%s', esc_html($value) ); ?></td>
						</tr>
						<?php
					}
				}
			}
		?>
		</table>
			<button type="submit" name="wpmajesty_update_appointment" class="button button-primary"><?php esc_html_e( 'Save', 'booking-and-appointment' ); ?></button>
			<input type="hidden" name="appointment_id" value="<?php echo esc_attr( $appointment_id ); ?>" />
	</form>
</div>