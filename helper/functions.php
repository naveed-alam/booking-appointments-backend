<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists('wpmajesty_currency_format') ) {
	function wpmajesty_currency_format( $price = '' ) {
		$currency_symbol = get_option('wpmajesty_currency_symbol');
		$currency_symbol = !empty($currency_symbol) ? $currency_symbol : '$';
		if ( get_option('wpmajesty_currency_position') === 'right' ) {
			$price = sprintf('%s%s', $price, $currency_symbol);
		} else {
			$price = sprintf('%s%s', $currency_symbol, $price);
		}
		return $price;
	}
}
// function wpmajesty_call_payment_gateway( $appointment_id, $payment_method, $payment_order_id = '' ) {
// 	if ( ! in_array( $payment_method, array( 'paypal', 'stripe' ) ) ) {
// 		return 'pending';
// 	}
// 	$obj = WPMAJESTY_Payment_Manager::payments( $payment_method );
// 	$result = $obj->wpmajesty_stripe_capture_order($payment_order_id);
// 	if ( $result['payment_status'] === 'paid' ) {
// 		$status = 'paid';
// 	} else {
// 		$status = 'pending';
// 	}
// 	return $status;
// }
/**
 * Moment an appointment starts, as a timestamp. Uses the same wall-clock + default timezone logic as the slot generator
 * ( booking_date + slot_from_time ), so reminders fire at the time the customer was shown.
 * Returns 0 when the appointment has no usable date.
 */
function wpmajesty_appointment_timestamp( $data ) {
	if ( ! is_array( $data ) || empty( $data['booking_date'] ) ) {
		return 0;
	}
	$time = ( ( $data['timing_type'] ?? '' ) === 'date' || empty( $data['slot_from_time'] ) ) ? '00:00' : $data['slot_from_time'];
	try {
		$dt = new DateTime( $data['booking_date'] . ' ' . $time );
	} catch ( Exception $e ) {
		return 0;
	}
	return $dt->getTimestamp();
}
/**
 * Forget which reminders were sent, e.g. after the appointment was moved to another time.
 */
function wpmajesty_reset_reminders( $appointment_id ) {
	wpmajesty_update_meta( $appointment_id, 'wpmajesty_reminder_24_sent', '' );
	wpmajesty_update_meta( $appointment_id, 'wpmajesty_reminder_1_sent', '' );
}
/**
 * Keep the status column and the status meta (the one the admin screens show) in step.
 */
function wpmajesty_set_appointment_status( $appointment_id, $status ) {
	global $wpdb;
	$status = sanitize_text_field( $status );
	$wpdb->update( "{$wpdb->prefix}wpmajesty_appointments", array( 'appointment_status' => $status ), array( 'ID' => (int) $appointment_id ), array( '%s' ), array( '%d' ) );
	wpmajesty_update_meta( $appointment_id, 'appointment_status', $status );
}
/**
 * Build one notification email ( confirmation, reschedule, cancellation, reminder ) without sending it.
 * Returns array( to, subject, message, headers ) or null when the email is disabled / cannot be built.
 * Built separately so a cancellation email can be prepared BEFORE the appointment record is deleted.
 */
function wpmajesty_prepare_notification( $type, $appointment_id ) {
	if ( ! in_array( $type, array( 'confirmation', 'reschedule', 'cancellation', 'reminder' ), true ) ) {
		return null;
	}
	$email_settings = get_option( 'wpmajesty_all_email_settings' );
	$email_settings = is_array( $email_settings ) ? $email_settings : array();
	if ( empty( $email_settings[ "client_appointment_{$type}_email_enable" ] ) ) {
		return null;
	}
	$subject  = (string) ( $email_settings[ "client_appointment_{$type}_email_subject" ] ?? '' );
	$template = (string) ( $email_settings[ "client_appointment_{$type}_email_body" ] ?? '' );
	if ( '' === trim( $template ) ) {
		return null;
	}
	$template_path = WPMAJESTY_DIR_PATH . 'templates/notifications/appointment.php';
	if ( ! file_exists( $template_path ) ) {
		return null;
	}
	$row  = wpmajesty_get_single_appointment( $appointment_id );
	$meta = wpmajesty_appointment_meta_query( $appointment_id );
	if ( empty( $row ) ) {
		return null;
	}
	$data = ( isset( $meta['wpmajesty_appointment_data'] ) && is_array( $meta['wpmajesty_appointment_data'] ) ) ? $meta['wpmajesty_appointment_data'] : array();
	// The customer's own answers from the booking form.
	$form = $data['form_data'] ?? array();
	if ( is_string( $form ) ) {
		$form = json_decode( $form, true );
	}
	$form  = is_array( $form ) ? $form : array();
	$email = '';
	$name  = '';
	foreach ( $form as $field ) {
		$value = is_array( $field ) && isset( $field['value'] ) && is_string( $field['value'] ) ? trim( $field['value'] ) : '';
		if ( '' === $value ) {
			continue;
		}
		if ( '' === $email && ( $field['type'] ?? '' ) === 'email' && is_email( $value ) ) {
			$email = $value;
		}
		if ( '' === $name && ( $field['type'] ?? '' ) === 'text' && false !== stripos( (string) ( $field['label'] ?? '' ), 'name' ) ) {
			$name = $value;
		}
	}
	if ( '' === $email && ! empty( $row['email'] ) && is_email( $row['email'] ) && 'guest@gmail.com' !== $row['email'] ) {
		$email = $row['email']; // logged-in customers: the account email. ( the placeholder guest address is never used )
	}
	if ( '' === $email ) {
		return null;
	}
	if ( '' === $name ) {
		$name = (string) ( $row['name'] ?? '' );
	}
	// Date and times as the customer sees them: in the timezone they booked in.
	$timezone = $data['booking_timezone'] ?? '';
	$tz       = in_array( $timezone, timezone_identifiers_list(), true ) ? new DateTimeZone( $timezone ) : wp_timezone();
	$start_ts = wpmajesty_appointment_timestamp( $data );
	$date_str = '';
	$start    = '';
	$end      = '';
	if ( $start_ts ) {
		$date_str = wp_date( get_option( 'date_format' ), $start_ts, $tz );
		if ( ( $data['timing_type'] ?? '' ) !== 'date' ) {
			$start  = wp_date( get_option( 'time_format' ), $start_ts, $tz );
			$to_ts  = strtotime( ( $data['booking_date'] ?? '' ) . ' ' . ( $data['slot_to_time'] ?? '' ) );
			$end    = $to_ts ? wp_date( get_option( 'time_format' ), $to_ts, $tz ) : '';
		}
	}
	$plain = array(
		'{customer_name}' => $name,
		'{booking_date}'  => $date_str,
		'{start_time}'    => $start,
		'{end_time}'      => $end,
		'{timezone}'      => $tz->getName(),
		'{meeting_link}'  => (string) ( $meta['wpmajesty_meeting_link'] ?? '' ),
		'{provider}'      => get_the_title( (int) ( $data['provider_id'] ?? 0 ) ),
		'{service}'       => get_the_title( (int) ( $data['service_id'] ?? 0 ) ),
	);
	// Customer supplied values go into HTML, so they are escaped. ( names such as <b>x</b> must not become markup )
	$html = array();
	foreach ( $plain as $key => $value ) {
		$html[ $key ] = '{meeting_link}' === $key ? esc_url( $value ) : esc_html( $value );
	}
	$appointment_data = str_replace( array_keys( $html ), array_values( $html ), html_entity_decode( $template ) );
	$subject          = sanitize_text_field( str_replace( array_keys( $plain ), array_values( $plain ), $subject ) ); // no line breaks: no header injection.
	ob_start();
	include $template_path; // uses $appointment_data and $subject
	$message = ob_get_clean();
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	$display = get_option( 'wpmajesty_email_display_all_settings' );
	$from    = is_array( $display ) ? sanitize_email( $display['wpmajesty_set_from_email'] ?? '' ) : '';
	if ( $from && is_email( $from ) ) {
		$from_name = is_array( $display ) ? trim( str_replace( array( '<', '>', '"', "\r", "\n" ), '', (string) ( $display['wpmajesty_set_email_from_name'] ?? '' ) ) ) : '';
		$headers[] = 'From: ' . ( $from_name ? $from_name . ' <' . $from . '>' : $from );
	}
	return array( 'to' => $email, 'subject' => $subject, 'message' => $message, 'headers' => $headers );
}
function wpmajesty_send_notification( $mail ) {
	if ( empty( $mail ) || ! is_array( $mail ) ) {
		return false;
	}
	return (bool) wp_mail( $mail['to'], $mail['subject'], $mail['message'], $mail['headers'] );
}
/**
 * Send one notification. $type: confirmation | reschedule | cancellation | reminder. Returns true when wp_mail accepted it.
 */
function wpmajesty_appointment_notifications( $type, $appointment_id ) {
	return wpmajesty_send_notification( wpmajesty_prepare_notification( $type, $appointment_id ) );
}
if ( !function_exists('wpmajesty_clean') ) {
    function wpmajesty_clean( $var ) {
        if ( is_array( $var ) ) {
            return array_map( 'wpmajesty_clean', $var );
        } else {
            return is_scalar( $var ) ? sanitize_text_field( $var ) : $var;
        }
    }
}
if ( ! function_exists( 'wpmajesty_min_max_fields' ) ) {
    function wpmajesty_min_max_fields( $type, $key = '', $option = array() ) {
        if ( ! in_array( $type, array( 'text', 'textarea', 'number' ), true ) ) {
            return;
        }
        $min = ! empty( $option['min'] ) ? $option['min'] : '';
        $max = ! empty( $option['max'] ) ? $option['max'] : '';
        ?>
        <label><?php esc_html_e( 'Min', 'booking-and-appointment' ); ?></label>
        <input type="number" class="regular-text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_min_<?php echo esc_attr( $key ); ?>" min="0" value="<?php echo esc_attr( $min ); ?>" data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_min" />
        <label><?php esc_html_e( 'Max', 'booking-and-appointment' ); ?></label>
        <input type="number" class="regular-text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_max_<?php echo esc_attr( $key ); ?>" min="0" value="<?php echo esc_attr( $max ); ?>" data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_max" />
        <?php
    }
}
if ( ! function_exists( 'wpmajesty_placeholder_field' ) ) {
    function wpmajesty_placeholder_field( $type, $key = '', $option = array() ) {
        if ( ! in_array( $type, array( 'text', 'textarea', 'number', 'email' ), true ) ) {
            return;
        }
        $placeholder = ! empty( $option['placeholder'] ) ? $option['placeholder'] : '';
        ?>
        <label><?php esc_html_e( 'Placeholder', 'booking-and-appointment' ); ?></label>
        <input type="text" class="regular-text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_placeholder_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $placeholder ); ?>" data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_placeholder" />
        <?php
    }
}
if ( ! function_exists( 'wpmajesty_multiselect_field' ) ) {
    function wpmajesty_multiselect_field( $type, $key = '', $option = array() ) {
        if ( $type !== 'select' ) {
            return;
        }
        $is_multiselect = ! empty( $option['multiselect'] ) ? $option['multiselect'] : '';
        ?>
        <label><input type="checkbox" class="regular-text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_multiselect_<?php echo esc_attr( $key ); ?>" value="yes" <?php checked( 'yes', $is_multiselect ); ?> data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_multiselect" />
        <?php esc_html_e( 'Enable Multiselect?', 'booking-and-appointment' ); ?></label>
        <?php
    }
}
if ( ! function_exists( 'wpmajesty_options_field' ) ) {
    function wpmajesty_options_field( $type, $key = '', $option = array() ) {
        if ( ! in_array( $type, array( 'select', 'checkbox', 'radio' ), true ) ) {
            return;
        }
        ?>
        <table class="wpmajesty_form_options">
            <tr>
                <th><?php esc_html_e( 'Label', 'booking-and-appointment' ); ?></th>
                <th><?php esc_html_e( 'Value', 'booking-and-appointment' ); ?></th>
            </tr>
            <?php
            $labels = ! empty( $option['labels'] ) ? $option['labels'] : array( '' );
            foreach ( $labels as $key1 => $label ) {
                $value = ! empty( $option['options'][ $key1 ] ) ? $option['options'][ $key1 ] : ''; 
                ?>
            <tr class="wpmajesty_field_options">
                <td><input type="text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_labels_<?php echo esc_attr( $key ); ?>[]" class="wpmajesty_multi_options" value="<?php echo esc_attr( $label ); ?>" data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_labels" /></td>
                <td><input type="text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_values_<?php echo esc_attr( $key ); ?>[]" class="wpmajesty_multi_options" value="<?php echo esc_attr( $value ); ?>" data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_values" /></td>
                <td>
                    <span class="dashicons dashicons-plus-alt wpmajesty_add_options"></span>
                    <span class="dashicons dashicons-dismiss wpmajesty_remove_options"></span>
                </td>
            </tr>
            <?php } ?>
        </table>
        <?php
    }
}
if ( ! function_exists( 'wpmajesty_services_refresh_rules' ) ) {
	function wpmajesty_services_refresh_rules() {
		$args = array(
			'posts_per_page' => -1,
			'post_type'      => 'wpmajesty_services',
			'post_status'    => 'publish',
			'orderby' 		 => 'menu_order', 
			'order'			 => 'ASC',
			'fields'         => 'ids'
		);
		$ruleset_ids = get_posts( $args );
		$ruleset     = array();
		if ( !empty($ruleset_ids) ) {
			foreach ( $ruleset_ids as $ruleset_id ) {
				$type          = get_post_meta( $ruleset_id, 'wpmajesty_services_appointment_time_types', true );
				$max_capacity  = get_post_meta( $ruleset_id, 'wpmajesty_interval_max_capacity', true );
				$range         = get_post_meta( $ruleset_id, 'wpmajesty_show_time_range', true );
				$multi_booking = get_post_meta( $ruleset_id, 'wpmajesty_multiple_booking', true );
				$price         = get_post_meta( $ruleset_id, 'wpmajesty_service_price', true );
				$format        = get_post_meta( $ruleset_id, 'wpmajesty_timing_format', true );
				$logo          = get_post_meta( $ruleset_id, 'wpmajesty_service_logo', true );
				$meta_data     = array(
					'type'                  => $type,
					'interval_max_capacity' => $max_capacity,
					'show_time_range'       => $range,
					'multiple_booking'      => $multi_booking,
					'service_price'         => $price,
					'timing_format'         => $format,
					'logo'                  => wp_get_attachment_url( $logo ),
					'banner'                => get_the_post_thumbnail_url( $ruleset_id, 'full' )
				);
				if ( $type === 'date' ) {
					unset( $meta_data['timing_format'] );
					unset( $meta_data['show_time_range'] );
				}
				$providers = wpmajesty_get_providers( $ruleset_id );
				$ruleset[ $ruleset_id ] = array(
					'id'        => $ruleset_id,
					'title'     => get_the_title( $ruleset_id ),
					'exerpt'     => get_the_excerpt( $ruleset_id ),
					'metadata'  => $meta_data,
					'providers' => json_encode( $providers )
				);
			}
			update_option( 'wpmajesty_services_ruleset', $ruleset );
		}
	}
}
if ( ! function_exists( 'wpmajesty_get_providers' ) ) {
	function wpmajesty_get_providers( $service_id ) {
		if ( empty( $service_id ) ) {
			return array();
		}
		$args       = array(
			'post_type'      => 'wpmajesty_providers',
			'fields'         => 'ids',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'meta_key'       => 'wpmajesty_provider_services',
			'meta_value'     => $service_id,
			'meta_compare'   => 'LIKE'
		);
		$provider_ids = get_posts( $args );
		$data         = array();
		if ( ! empty( $provider_ids ) ) {
			foreach( $provider_ids as $id ) {
				$user_id = get_post_meta( $id, 'wpmajesty_provider_user', true );
				if ( empty( $user_id ) ) {
					continue;
				}
				$user = get_user_by( 'id', $user_id );
				$data[ $id ] = array(
					'title'    => get_the_title( $id ),
					'id'       => $id,
					'metadata' => array(
						'provider_user'     => $user_id,
						'provider_holidays' => get_post_meta( $id, 'wpmajesty_provider_holidays', true ),
						'provider_services' => get_post_meta( $id, 'wpmajesty_provider_services', true ),
						'scheduled_days'    => get_post_meta( $id, 'wpmajesty_scheduled_days', true ),
						'break_timing'      => get_post_meta( $id, 'wpmajesty_break_timing', true ),
						'avatar'            => wp_get_attachment_url( get_post_meta( $id, 'wpmajesty_provider_avatar', true ) ),
						'provider_name'     => $user->display_name
					)
				);
			}
		}
		return $data;
	}
}
// meeting link
if ( ! function_exists( 'wpmajesty_handle_date_meeting_link' ) ) {
	function wpmajesty_handle_date_meeting_link( $data ) {
		if ( empty( $data['meeting_provider'] ) ) {
			return;
		}
		$meeting_provider = $data['meeting_provider'];
		$provider = \WPMAJESTY_BOOKING\MeetingManager::get_provider( $meeting_provider );
// 		$provider = $data['meeting_provider'];
// 		for one-on-one meeting
		$max_booking = ! empty( $data['max_booking'] ) ? $data['max_booking'] : 1;
		if ( $max_booking === 1 ) {
			return $provider->create_meeting( $data );
		}
// 		for group meeting
		$date_string       = $data['booking_date'] ?? '';
		$similar_date_rows = wpmajesty_get_date_rows( $date_string );
		$meeting_link      = null;
		$appointment_ids   = array();
		foreach ($similar_date_rows as $row) {
			$appointment_ids[] = $row->ID;
			$meta              = wpmajesty_appointment_meta_query( $row->ID );
			$meeting_link      = $meta['wpmajesty_meeting_link'] ?? '';
			if ( ! empty($meeting_link)) {
				$meeting_link = $meeting_link;
				break;
			}
		}
		if ( ! $meeting_link ) {
			$meeting_link = $provider->create_meeting( $data );
			// ⚠️ Important: update ALL rows of this slot
			wpmajesty_update_all_rows_with_link( $appointment_ids, $meeting_link );
		}
		return $meeting_link;
	}
}
if ( ! function_exists( 'wpmajesty_handle_time_slots_meeting_link' ) ) {
	function wpmajesty_handle_time_slots_meeting_link( $data ) {
		$max_booking = $data['max_booking'];
		$meeting_provider = $data['meeting_provider'];
		$provider = \WPMAJESTY_BOOKING\MeetingManager::get_provider($meeting_provider);
// 		for one-on-one meeting
		if ( $max_booking === 1 ) {
			return $provider->create_meeting( $data );
		}
// 		for group meeting
		$date_string       = $data['booking_date'] ?? '';
		$from              = $data['slot_from_time'] ?? '';
		$to                = $data['slot_to_time'] ?? '';
		$CTfrom            = $data['timezone_converted_from_time'] ?? ''; // timezone conversion time.
		$CTto              = $data['timezone_converted_to_time'] ?? ''; // timezone conversion time.
		$similar_date_rows = wpmajesty_get_time_slots_rows( $date_string, $from, $to ); // use either CTfrom or from
		$meeting_link      = null;
		$appointment_ids   = array();
		foreach ($similar_date_rows as $row) {
			$appointment_ids[] = $row->ID;
			$meta = wpmajesty_appointment_meta_query( $row->ID );
			$meeting_link     = $meta['wpmajesty_meeting_link'] ?? '';
			if ( ! empty($meeting_link)) {
				$meeting_link = $meeting_link;
				break;
			}
		}
		if ( ! $meeting_link ) {
			$meeting_link = $provider->create_meeting( $data );
			// ⚠️ Important: update ALL rows of this slot
			wpmajesty_update_all_rows_with_link( $appointment_ids, $meeting_link );
		}
		return $meeting_link;
	}
}
function wpmajesty_convert_and_validate_time($startDate, $endDate, $time, $toTZ) {
    // clone to avoid modifying original objects
    $dt = clone $startDate;
    // set custom time (HH:MM)
    list($h, $m) = explode(':', $time);
    $dt->setTime($h, $m);
    // convert timezone
    $dt->setTimezone(new DateTimeZone($toTZ));
    $end = clone $endDate;
    $end->setTimezone(new DateTimeZone($toTZ));
    // validation
    if ($dt > $end) {
        return false; // exceeds end time
    }
    return $dt->format('H:i'); // valid converted time
}
function wpmajesty_parse_id( $id ) {
	$id = wp_unslash( $id );
	if ( is_string( $id ) && 0 === strpos( $id, '[' ) ) {
		$ids = json_decode($id, true);
	} else {
		$ids = $id;
	}
	// Ensure array
	$ids = (array) $ids;
	// Sanitize properly (IDs = integers)
	$ids = array_map('intval', $ids);
	return $ids;
}
function wpmajesty_parse_form_data( $formData, $form_id ) {
	if ( empty($formData ) ) {
		return;
	}
	if ( get_post_status( $form_id ) === 'publish' ) {
		$fields  = get_post_meta( $form_id, 'wpmajesty_fields_configs', true );
	}
	if ( empty( $fields ) ) {
		return;
	}
// 	$formfields = $formAllFields['formfields'];
// 	$formData = $formAllFields['formData'];
	$form_submissions = array();
	foreach( $fields as $key => $formfield ) {
		$formfield['value'] = ! empty( $formData[ "form_field_$key" ] ) ? $formData[ "form_field_$key" ] : '';
		$form_submissions[ $key ] = $formfield;
	}
	return json_encode( $form_submissions );
}

function wpmajesty_appointment_submission( $submittedData ) {
	$form_id          = sanitize_text_field( wp_unslash( $submittedData['form_id'] ?? '' ) );
	$formData         = json_decode(wp_unslash( $submittedData['formData'] ?? '' ), true);
	$formFieldsData   = wpmajesty_parse_form_data( $formData, $form_id );
	$providerData     = json_decode(wp_unslash( $submittedData['providerData'] ?? '' ), true);
	$provider_id      = $providerData['selectedProvider'];
	$servicesData     = json_decode(wp_unslash( $submittedData['servicesData'] ?? '' ), true);
// 	$selected_service = $servicesData['selectedServices'];
	$service_id       = $servicesData['selectedServices'];//$selected_service['id'];
	$time_zone        = $servicesData['timezone'];
	$miscellaneous    = json_decode(wp_unslash( $submittedData['miscellaneous'] ?? '' ), true);
	$appointment_ids  = $miscellaneous['appointmentids'];
	$BookingObj       = json_decode(wp_unslash( $submittedData['BookingData'] ?? '' ), true);
	$BookingData      = $BookingObj['bookingdata'];
	$selectedDate     = $BookingObj['selectedDate'];
	$SelectedCalender = $BookingObj['selectedcalender'];
	$week             = $SelectedCalender['week'];//sanitize_text_field( $_POST['selected_week'] ?? '' );
	$type             = get_post_meta($service_id, 'wpmajesty_services_appointment_time_types', true);
	$dateBookings     = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1, 'date' => $selectedDate);
	if ( $type === 'date' ) {
		$dateBookings = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1);
	}
	$dateBookings = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1, 'date' => $selectedDate);
	$customer_id  = sanitize_text_field( wp_unslash( $submittedData['current_user'] ?? '' ) );

	if ( empty($service_id) || empty($provider_id) ) {
		return array('message' => __( 'No service or provider selected', 'booking-and-appointment' ) );
	}
	
	$slots                 = get_post_meta($service_id, 'wpmajesty_service_weeks_timing', true);
	$custom_time_slot_rows = $slots[$week] ?? array();// for custom slots, get specific week rows.
	$appointmentIds   = wpmajesty_parse_id( $appointment_ids ); //$_POST['appointmentIds']
	$price            = get_post_meta($service_id, 'wpmajesty_service_price', true);
	$dateData         = $dateBookings;//$booking_slot['date'];
	$year             = $dateData['year'] ?? '';
	$day              = $dateData['date'] ?? '';
	$day              = ($day < 10) ? '0' . $day : $day;
	$month            = $dateData['month'] ?? '';
	$month            = ($month < 10) ? '0' . $month : $month;
	$slotsData        = $BookingData;//! empty( $booking_slot['slotsData'] ) ? $booking_slot['slotsData'] : array();
	$meeting_link     = null;
	$appointment_ids  = array();
	$meeting_provider = get_option( 'wpmajesty_settings_integration_provider' );
	$meeting_provider = $meeting_provider ?? 'google';
	$max_booking      = get_post_meta( $service_id, 'wpmajesty_interval_max_capacity', true );
	$max_booking      = ! empty( $max_booking ) ? $max_booking : 1;
	if ( $type === 'date' ) {
		if ( !empty($slotsData) ) {
			foreach ( $slotsData as $index => $data ) {
				if ( ! empty( $appointmentIds[ $index ] ) ) {
					$appointment_id = $appointmentIds[ $index ];
				} else {
					$appointment_id = wpmajesty_add_appointment( $customer_id );// add new appointment
				}
				$appointment_ids[] = $appointment_id;
				$date              = $data['date'] ?? '';
				$date              = ($date < 10) ? '0' . $date : $date;
				$date_string       = $year . "-" . $month . "-" . $date;
				$appointment_data  = array(
					'summary'                      => get_the_title( $service_id ),
					'booking_date'                 => $date_string,
					'slot_from_time'               => '00:00',
					'slot_to_time'                 => '23:59',
					'timezone_converted_from_time' => '00:00',
					'timezone_converted_to_time'   => '23:59',
					'booking_timezone' => $time_zone,
					'provider_id'      => $provider_id,
					'max_booking'      => $max_booking,
// 					not require for meeting link generation
					'meeting_provider' => $meeting_provider,
					'form_data'        => $formFieldsData,
					'price'            => $price,
					'booking_week'     => $week,
					'timing_type'      => $type
				);
				wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_data', json_encode( $appointment_data ) );
				update_post_meta( $provider_id, 'wpmajesty_provider_appointment', $appointment_id );
				wpmajesty_update_meta( $appointment_id, 'payment_status', 'pending' );
			}
		}
	} else {
		$date_string = $year . "-" . $month . "-" . $day;
		$service     = get_post_meta($service_id, 'wpmajesty_service_weeks_timing', true);
		$type        = get_post_meta($service_id, 'wpmajesty_services_appointment_time_types', true);
		if ( ! empty( $slotsData ) ) {
			foreach ( $slotsData as $index => $slot ) {
				if ( $type === 'custom' ) {
					$price       = $custom_time_slot_rows[ $index] ['price'] ?? 0;
					$max_booking = $custom_time_slot_rows[ $index] ['capacity'] ?? 0;
				}
				$from   = $slot['from'] ?? '';
				$to     = $slot['to'] ?? '';
				$CTfrom = $slot['ctfrom'] ?? ''; // timezone conversion time.
				$CTto   = $slot['ctto'] ?? ''; // timezone conversion time.
				if ( ! empty( $appointmentIds[ $index ] ) ) {
					$appointment_id = $appointmentIds[ $index ]; // the reschedule email is sent later, once the new time is saved ( see wpmajesty_appointment_last_stage ).
				} else {
					$appointment_id = wpmajesty_add_appointment( $customer_id ); // add new appointment
				}
				$appointment_ids[] = $appointment_id;
				$appointment_data = array(
					'summary'                      => get_the_title( $service_id ),
					'booking_date'                 => $date_string,
					'slot_from_time'               => $from,
					'slot_to_time'                 => $to,
					'timezone_converted_from_time' => $CTfrom,
					'timezone_converted_to_time'   => $CTto,
					'booking_timezone' => $time_zone,
					'provider_id'      => $provider_id,
					'max_booking'      => $max_booking,
// 					not require for link generation
					'meeting_provider' => $meeting_provider,
					'service_id'       => $service_id,
					'form_data'        => $formFieldsData,
					'booking_timezone' => $time_zone,
					'price'            => $price,
					'booking_week'     => $week,
					'timing_type'      => $type
				);
				wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_data', json_encode( $appointment_data ) );
				update_post_meta( $provider_id, 'wpmajesty_provider_appointment', $appointment_id );
				wpmajesty_update_meta( $appointment_id, 'payment_status', 'pending' );
			}
		}
	}
	return array( 'appointment_ids' => $appointment_ids );
// 	return array( 'meeting_link' => '$meeting_link', 'appointment_ids' => $appointment_ids );
}
function wpmajesty_appointment_last_stage( $appointmentids, $previous_appointment_ids, $paymentMethod, $session_id = '' ) {
	$meeting_link = '';
	foreach( (array) $appointmentids as $appointment_id ) {
		$meta = wpmajesty_appointment_meta_query( $appointment_id );
		$meeting_link = ! empty( $meta['wpmajesty_appointment_data'] ) ? wpmajesty_handle_date_meeting_link( $meta['wpmajesty_appointment_data'] ) : ''; // if meeting rescheduled, then remove the previous one.
		wpmajesty_payment_and_appointment_status( $appointment_id, $paymentMethod, $session_id );
		wpmajesty_update_meta( $appointment_id, 'payment_method', $paymentMethod );
		wpmajesty_update_meta( $appointment_id, 'wpmajesty_meeting_link', $meeting_link );
		if ( in_array( $appointment_id, (array) $previous_appointment_ids ) ) {
			wpmajesty_reset_reminders( $appointment_id ); // new time: reminders start again.
			wpmajesty_appointment_notifications( 'reschedule', $appointment_id );
		} else {
			wpmajesty_appointment_notifications( 'confirmation', $appointment_id );
		}
// 		$data['appointment_status'] = $appointment_status;
// 		$data['appointment_id'] = $appointment_id;
// 		wpmajesty_update_appointment_data( $data );
	}
	return array( 'meeting_link' => $meeting_link );
}
function wpmajesty_payment_and_appointment_status( $appointment_id, $paymentMethod, $session_id ) {
	if ( in_array( $paymentMethod, array( 'stripe', 'paypal' ) ) ) {
		wpmajesty_update_meta( $appointment_id, 'payment_status', 'paid' );
		wpmajesty_update_meta( $appointment_id, 'payment_order_id', $session_id );
		wpmajesty_set_appointment_status( $appointment_id, 'processing' );
	} else {
		wpmajesty_set_appointment_status( $appointment_id, 'pending' );
		wpmajesty_update_meta( $appointment_id, 'payment_status', 'pending' );
	}
// 	return $appointment_status;
}

/* ------------------------------------------------------------------------------------------------
 * Payment helpers
 * ---------------------------------------------------------------------------------------------- */
if ( ! function_exists( 'wpmajesty_get_gateway_settings' ) ) {
	/**
	 * Settings of one gateway: wpmajesty_payment_settings[ $gateway ].
	 */
	function wpmajesty_get_gateway_settings( $gateway ) {
		$settings = get_option( 'wpmajesty_payment_settings' );
		return ( is_array( $settings ) && isset( $settings[ $gateway ] ) && is_array( $settings[ $gateway ] ) ) ? $settings[ $gateway ] : array();
	}
}
if ( ! function_exists( 'wpmajesty_public_payment_settings' ) ) {
	/**
	 * Payment settings that are safe to print into the page (wp_localize_script).
	 * Anything that looks like a credential is removed: secret keys, client id/secret, webhook secrets / ids, tokens.
	 */
	function wpmajesty_public_payment_settings() {
		$settings = get_option( 'wpmajesty_payment_settings' );
		if ( ! is_array( $settings ) ) {
			return array();
		}
		$public = array();
		foreach ( $settings as $gateway => $fields ) {
			if ( ! is_array( $fields ) ) {
				continue;
			}
			foreach ( $fields as $key => $value ) {
				if ( preg_match( '/secret|key|token|webhook|password|client_id/i', (string) $key ) ) {
					continue;
				}
				$public[ $gateway ][ $key ] = $value;
			}
		}
		return $public;
	}
}
if ( ! function_exists( 'wpmajesty_ids_from_string' ) ) {
	/**
	 * "12,13" or "[12,13]" -> array( 12, 13 ).
	 */
	function wpmajesty_ids_from_string( $value ) {
		if ( is_array( $value ) ) {
			$parts = $value;
		} else {
			$parts = preg_split( '/[\s,\[\]]+/', (string) $value, -1, PREG_SPLIT_NO_EMPTY );
		}
		return array_values( array_filter( array_map( 'intval', (array) $parts ) ) );
	}
}
if ( ! function_exists( 'wpmajesty_normalize_appointment_ids' ) ) {
	/**
	 * Accepts array( 'appointment_ids' => array(...) ) (wpmajesty_appointment_submission result) or a flat list.
	 */
	function wpmajesty_normalize_appointment_ids( $value ) {
		if ( is_array( $value ) && isset( $value['appointment_ids'] ) ) {
			$value = $value['appointment_ids'];
		}
		return wpmajesty_ids_from_string( $value );
	}
}
if ( ! function_exists( 'wpmajesty_appointments_total' ) ) {
	/**
	 * Amount to charge, calculated from the prices stored with the appointments (never from the browser).
	 */
	function wpmajesty_appointments_total( $appointment_ids ) {
		$total = 0.0;
		foreach ( wpmajesty_normalize_appointment_ids( $appointment_ids ) as $appointment_id ) {
			$meta = wpmajesty_appointment_meta_query( $appointment_id );
			$data = ( isset( $meta['wpmajesty_appointment_data'] ) && is_array( $meta['wpmajesty_appointment_data'] ) ) ? $meta['wpmajesty_appointment_data'] : array();
			$total += isset( $data['price'] ) ? (float) $data['price'] : 0;
		}
		return round( $total, 2 );
	}
}
if ( ! function_exists( 'wpmajesty_previous_appointment_ids' ) ) {
	/**
	 * Ids of the appointment that is being rescheduled, from the `miscellaneous` JSON sent by the app.
	 * (The old code read the misspelled key "lasttappointmentids", which the app never sends.)
	 */
	function wpmajesty_previous_appointment_ids( $miscellaneous ) {
		if ( ! is_array( $miscellaneous ) ) {
			return array();
		}
		$ids = $miscellaneous['lastappointmentids'] ?? ( $miscellaneous['lasttappointmentids'] ?? array() );
		return ! empty( $ids ) ? wpmajesty_parse_id( $ids ) : array();
	}
}
