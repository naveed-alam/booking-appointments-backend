<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists('be_currency_format') ) {
	function be_currency_format( $price = '' ) {
		$currency_symbol = get_option('be_currency_symbol');
		$currency_symbol = !empty($currency_symbol) ? $currency_symbol : '$';
		if ( get_option('be_currency_position') === 'right' ) {
			$price = sprintf('%s%s', $price, $currency_symbol);
		} else {
			$price = sprintf('%s%s', $currency_symbol, $price);
		}
		return $price;
	}
}
// function be_call_payment_gateway( $appointment_id, $payment_method, $payment_order_id = '' ) {
// 	if ( ! in_array( $payment_method, array( 'paypal', 'stripe' ) ) ) {
// 		return 'pending';
// 	}
// 	$obj = BE_Payment_Manager::payments( $payment_method );
// 	$result = $obj->be_stripe_capture_order($payment_order_id);
// 	if ( $result['payment_status'] === 'paid' ) {
// 		$status = 'paid';
// 	} else {
// 		$status = 'pending';
// 	}
// 	return $status;
// }
function be_appointment_notifications( $type, $appointment_id ) {
	return;
	$email_settings = get_option('be_all_email_settings');
	$status = $email_settings["client_appointment_{$type}_email_enable"] ?? '';
	if ( empty( $status ) ) {
		return;
	}
	$subject = $email_settings["client_appointment_{$type}_email_subject"] ?? '';
	$template = $email_settings["client_appointment_{$type}_email_body"] ?? '';
	$appointment_meta = be_appointment_meta_query( $appointment_id );
	$email = '';
	if ( ! empty( $appointment_meta['be_form_data'] ) ) {
		foreach( $appointment_meta['be_form_data'] as $data ) {
			if ( $data['type'] === 'email' ) {
				$email = $data['value'];
				break;
			}
		}
	}
	if ( empty( $email ) ) {
		return;
	}
	$template_path = WPB_DIR_PATH . 'templates/notifications/appointment.php';
	if ( ! file_exists( $template_path ) ) {
		return;
	}
	$name             = $appointment_meta['name'] ?? '';
	$appointment_date = $appointment_meta['be_appointment_booking_date'] ?? '';
	$start_time       = $appointment_meta['be_appointment_booking_date_slot_from_time'] ?? '';
	$end_time         = $appointment_meta['be_appointment_booking_date_slot_to_time'] ?? '';
	$meeting_link     = $appointment_meta['be_meeting_link'] ?? '';
	$service_id       = $appointment_meta['be_appointment_service_id'] ?? '';
	$provider_id      = $appointment_meta['be_appointment_provider_id'] ?? '';
	$template         = html_entity_decode( $template );
	$replacements     = array(
		'{customer_name}' => $name,
		'{booking_date}'  => $appointment_date,
		'{start_time}'    => $start_time,
		'{end_time}'      => $end_time,
		'{meeting_link}'  => $meeting_link,
		'{provider}'      => get_the_title( $provider_id ),
		'{service}'       => get_the_title( $service_id ),
	);
	$appointment_data = str_replace(
		array_keys( $replacements ),
		array_values( $replacements ),
		$template
	);
	ob_start();
	include $template_path;
	$message = ob_get_clean();
	$headers = array( 'Content-Type: text/html; charset=UTF-8' );
	wp_mail( $email, $subject, $message, $headers );
}
if ( !function_exists('wpb_clean') ) {
    function wpb_clean( $var ) {
        if ( is_array( $var ) ) {
            return array_map( 'wpb_clean', $var );
        } else {
            return is_scalar( $var ) ? sanitize_text_field( $var ) : $var;
        }
    }
}
if ( ! function_exists( 'wpb_min_max_fields' ) ) {
    function wpb_min_max_fields( $type, $key = '', $option = array() ) {
        if ( ! in_array( $type, array( 'text', 'textarea', 'number' ), true ) ) {
            return;
        }
        $min = ! empty( $option['min'] ) ? $option['min'] : '';
        $max = ! empty( $option['max'] ) ? $option['max'] : '';
        ?>
        <label><?php esc_html_e( 'Min', 'custom-checkout-fields' ); ?></label>
        <input type="number" class="regular-text" name="wpb_<?php echo esc_attr( $type ); ?>_<?php echo esc_attr( $key ); ?>" min="0" value="<?php echo esc_attr( $min ); ?>" data-name="wpb_<?php echo esc_attr( $type ); ?>_min" />
        <label><?php esc_html_e( 'Max', 'custom-checkout-fields' ); ?></label>
        <input type="number" class="regular-text" name="wpb_<?php echo esc_attr( $type ); ?>_max_<?php echo esc_attr( $key ); ?>" min="0" value="<?php echo esc_attr( $max ); ?>" data-name="wpb_<?php echo esc_attr( $type ); ?>_max" />
        <?php
    }
}
if ( ! function_exists( 'wpb_placeholder_field' ) ) {
    function wpb_placeholder_field( $type, $key = '', $option = array() ) {
        if ( ! in_array( $type, array( 'text', 'textarea', 'number', 'email' ), true ) ) {
            return;
        }
        $placeholder = ! empty( $option['placeholder'] ) ? $option['placeholder'] : '';
        ?>
        <label><?php esc_html_e( 'Placeholder', 'custom-checkout-fields' ); ?></label>
        <input type="text" class="regular-text" name="wpb_<?php echo esc_attr( $type ); ?>_placeholder_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $placeholder ); ?>" data-name="wpb_<?php echo esc_attr( $type ); ?>_placeholder" />
        <?php
    }
}
if ( ! function_exists( 'wpb_multiselect_field' ) ) {
    function wpb_multiselect_field( $type, $key = '', $option = array() ) {
        if ( $type !== 'select' ) {
            return;
        }
        $is_multiselect = ! empty( $option['multiselect'] ) ? $option['multiselect'] : '';
        ?>
        <label><input type="checkbox" class="regular-text" name="wpb_<?php echo esc_attr( $type ); ?>_multiselect_<?php echo esc_attr( $key ); ?>" value="yes" <?php checked( 'yes', $is_multiselect ); ?> data-name="wpb_<?php echo esc_attr( $type ); ?>_multiselect" />
        <?php esc_html_e( 'Enable Multiselect?', 'custom-checkout-fields' ); ?></label>
        <?php
    }
}
if ( ! function_exists( 'wpb_options_field' ) ) {
    function wpb_options_field( $type, $key = '', $option = array() ) {
        if ( ! in_array( $type, array( 'select', 'checkbox', 'radio' ), true ) ) {
            return;
        }
        ?>
        <table class="wpb_form_options">
            <tr>
                <th><?php esc_html_e( 'Label', 'custom-checkout-fields' ); ?></th>
                <th><?php esc_html_e( 'Value', 'custom-checkout-fields' ); ?></th>
            </tr>
            <?php
            $labels = ! empty( $option['labels'] ) ? $option['labels'] : array( '' );
            foreach ( $labels as $key1 => $label ) {
                $value = ! empty( $option['options'][ $key1 ] ) ? $option['options'][ $key1 ] : ''; 
                ?>
            <tr class="wpb_field_options">
                <td><input type="text" name="wpb_<?php echo esc_attr( $type ); ?>_labels_<?php echo esc_attr( $key ); ?>[]" class="wpb_multi_options" value="<?php echo esc_attr( $label ); ?>" data-name="wpb_<?php echo esc_attr( $type ); ?>_labels" /></td>
                <td><input type="text" name="wpb_<?php echo esc_attr( $type ); ?>_values_<?php echo esc_attr( $key ); ?>[]" class="wpb_multi_options" value="<?php echo esc_attr( $value ); ?>" data-name="wpb_<?php echo esc_attr( $type ); ?>_values" /></td>
                <td>
                    <span class="dashicons dashicons-plus-alt wpb_add_options"></span>
                    <span class="dashicons dashicons-dismiss wpb_remove_options"></span>
                </td>
            </tr>
            <?php } ?>
        </table>
        <?php
    }
}
if ( ! function_exists( 'be_services_refresh_rules' ) ) {
	function be_services_refresh_rules() {
		$args = array(
			'posts_per_page' => -1,
			'post_type'      => 'be_services',
			'post_status'    => 'publish',
			'orderby' 		 => 'menu_order', 
			'order'			 => 'ASC',
			'fields'         => 'ids'
		);
		$ruleset_ids = get_posts( $args );
		$ruleset     = array();
		if ( !empty($ruleset_ids) ) {
			foreach ( $ruleset_ids as $ruleset_id ) {
				$type          = get_post_meta( $ruleset_id, 'be_services_appointment_time_types', true );
				$max_capacity  = get_post_meta( $ruleset_id, 'be_interval_max_capacity', true );
				$range         = get_post_meta( $ruleset_id, 'be_show_time_range', true );
				$multi_booking = get_post_meta( $ruleset_id, 'be_multiple_booking', true );
				$price         = get_post_meta( $ruleset_id, 'be_service_price', true );
				$format        = get_post_meta( $ruleset_id, 'be_timing_format', true );
				$logo          = get_post_meta( $ruleset_id, 'be_service_logo', true );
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
				$providers = get_providers( $ruleset_id );
				$ruleset[ $ruleset_id ] = array(
					'id'        => $ruleset_id,
					'title'     => get_the_title( $ruleset_id ),
					'exerpt'     => get_the_excerpt( $ruleset_id ),
					'metadata'  => $meta_data,
					'providers' => json_encode( $providers )
				);
			}
			update_option( 'wpb_services_ruleset', $ruleset );
		}
	}
}
if ( ! function_exists( 'get_providers' ) ) {
	function get_providers( $service_id ) {
		if ( empty( $service_id ) ) {
			return array();
		}
		$args       = array(
			'post_type'      => 'be_providers',
			'fields'         => 'ids',
			'posts_per_page' => -1,
			'post_status'    => 'publish',
			'meta_key'       => 'be_provider_services',
			'meta_value'     => $service_id,
			'meta_compare'   => 'LIKE'
		);
		$provider_ids = get_posts( $args );
		$data         = array();
		if ( ! empty( $provider_ids ) ) {
			foreach( $provider_ids as $id ) {
				$user_id = get_post_meta( $id, 'be_provider_user', true );
				if ( empty( $user_id ) ) {
					continue;
				}
				$user = get_user_by( 'id', $user_id );
				$data[ $id ] = array(
					'title'    => get_the_title( $id ),
					'id'       => $id,
					'metadata' => array(
						'provider_user'     => $user_id,
						'provider_holidays' => get_post_meta( $id, 'be_provider_holidays', true ),
						'provider_services' => get_post_meta( $id, 'be_provider_services', true ),
						'scheduled_days'    => get_post_meta( $id, 'be_scheduled_days', true ),
						'break_timing'      => get_post_meta( $id, 'be_break_timing', true ),
						'avatar'            => wp_get_attachment_url( get_post_meta( $id, 'be_provider_avatar', true ) ),
						'provider_name'     => $user->display_name
					)
				);
			}
		}
		return $data;
	}
}
// meeting link
if ( ! function_exists( 'be_handle_date_meeting_link' ) ) {
	function be_handle_date_meeting_link( $data ) {
		if ( empty( $data['meeting_provider'] ) ) {
			return;
		}
		$meeting_provider = $data['meeting_provider'];
		$provider = \WPB_BOOKING\MeetingManager::get_provider( $meeting_provider );
// 		$provider = $data['meeting_provider'];
// 		for one-on-one meeting
		$max_booking = ! empty( $data['max_booking'] ) ? $data['max_booking'] : 1;
		if ( $max_booking === 1 ) {
			return $provider->create_meeting( $data );
		}
// 		for group meeting
		$date_string       = $data['booking_date'] ?? '';
		$similar_date_rows = get_date_rows( $date_string );
		$meeting_link      = null;
		$appointment_ids   = array();
		foreach ($similar_date_rows as $row) {
			$appointment_ids[] = $row->ID;
			$meta              = be_appointment_meta_query( $row->ID );
			$meeting_link      = $meta['be_meeting_link'] ?? '';
			if ( ! empty($meeting_link)) {
				$meeting_link = $meeting_link;
				break;
			}
		}
		if ( ! $meeting_link ) {
			$meeting_link = $provider->create_meeting( $data );
			// ⚠️ Important: update ALL rows of this slot
			update_all_rows_with_link( $appointment_ids, $meeting_link );
		}
		return $meeting_link;
	}
}
if ( ! function_exists( 'be_handle_time_slots_meeting_link' ) ) {
	function be_handle_time_slots_meeting_link( $data ) {
		$max_booking = $data['max_booking'];
		$meeting_provider = $data['meeting_provider'];
		$provider = \WPB_BOOKING\MeetingManager::get_provider($meeting_provider);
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
		$similar_date_rows = get_time_slots_rows( $date_string, $from, $to ); // use either CTfrom or from
		$meeting_link      = null;
		$appointment_ids   = array();
		foreach ($similar_date_rows as $row) {
			$appointment_ids[] = $row->ID;
			$meta = be_appointment_meta_query( $row->ID );
			$meeting_link     = $meta['be_meeting_link'] ?? '';
			if ( ! empty($meeting_link)) {
				$meeting_link = $meeting_link;
				break;
			}
		}
		if ( ! $meeting_link ) {
			$meeting_link = $provider->create_meeting( $data );
			// ⚠️ Important: update ALL rows of this slot
			update_all_rows_with_link( $appointment_ids, $meeting_link );
		}
		return $meeting_link;
	}
}
function convert_and_validate_time($startDate, $endDate, $time, $toTZ) {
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
function be_parse_id( $id ) {
	$id = wp_unslash( $id );
	if ( is_string( $id ) && str_starts_with($id, '[')) {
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
function be_parse_form_data( $formData, $form_id ) {
	if ( empty($formData ) ) {
		return;
	}
	if ( get_post_status( $form_id ) === 'publish' ) {
		$fields  = get_post_meta( $form_id, 'wpb_fields_configs', true );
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

function be_appointment_submission( $submittedData ) {
	$form_id          = sanitize_text_field( wp_unslash( $submittedData['form_id'] ?? '' ) );
	$formData         = json_decode(wp_unslash( $submittedData['formData'] ?? '' ), true);
	$formFieldsData   = be_parse_form_data( $formData, $form_id );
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
	$type             = get_post_meta($service_id, 'be_services_appointment_time_types', true);
	$dateBookings     = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1, 'date' => $selectedDate);
	if ( $type === 'date' ) {
		$dateBookings = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1);
	}
	$dateBookings = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1, 'date' => $selectedDate);
	$customer_id  = sanitize_text_field( wp_unslash( $submittedData['current_user'] ?? '' ) );

	if ( empty($service_id) || empty($provider_id) ) {
		return array('message' => __( 'No service or provider selected', 'book-easy' ) );
	}
	
	$slots                 = get_post_meta($service_id, 'be_service_weeks_timing', true);
	$custom_time_slot_rows = $slots[$week] ?? array();// for custom slots, get specific week rows.
	$appointmentIds   = be_parse_id( $appointment_ids ); //$_POST['appointmentIds']
	$price            = get_post_meta($service_id, 'be_service_price', true);
	$dateData         = $dateBookings;//$booking_slot['date'];
	$year             = $dateData['year'] ?? '';
	$day              = $dateData['date'] ?? '';
	$day              = ($day < 10) ? '0' . $day : $day;
	$month            = $dateData['month'] ?? '';
	$month            = ($month < 10) ? '0' . $month : $month;
	$slotsData        = $BookingData;//! empty( $booking_slot['slotsData'] ) ? $booking_slot['slotsData'] : array();
	$meeting_link     = null;
	$appointment_ids  = array();
	$meeting_provider = get_option( 'be_settings_integration_provider' );
	$meeting_provider = $meeting_provider ?? 'google';
	$max_booking      = get_post_meta( $service_id, 'be_interval_max_capacity', true );
	$max_booking      = ! empty( $max_booking ) ? $max_booking : 1;
	if ( $type === 'date' ) {
		if ( !empty($slotsData) ) {
			foreach ( $slotsData as $index => $data ) {
				if ( ! empty( $appointmentIds[ $index ] ) ) {
					$appointment_id = $appointmentIds[ $index ];
				} else {
					$appointment_id = be_add_appointment( $customer_id );// add new appointment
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
				be_update_meta( $appointment_id, 'be_appointment_data', json_encode( $appointment_data ) );
				update_post_meta( $provider_id, 'be_provider_appointment', $appointment_id );
				be_update_meta( $appointment_id, 'payment_status', 'pending' );
			}
		}
	} else {
		$date_string = $year . "-" . $month . "-" . $day;
		$service     = get_post_meta($service_id, 'be_service_weeks_timing', true);
		$type        = get_post_meta($service_id, 'be_services_appointment_time_types', true);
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
					$appointment_id = $appointmentIds[ $index ];
					be_appointment_notifications( 'reschedule', $appointment_id );
				} else {
					$appointment_id = be_add_appointment( $customer_id ); // add new appointment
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
				be_update_meta( $appointment_id, 'be_appointment_data', json_encode( $appointment_data ) );
				update_post_meta( $provider_id, 'be_provider_appointment', $appointment_id );
				be_update_meta( $appointment_id, 'payment_status', 'pending' );
			}
		}
	}
	return array( 'appointment_ids' => $appointment_ids );
// 	return array( 'meeting_link' => '$meeting_link', 'appointment_ids' => $appointment_ids );
}
function be_appointment_last_stage( $appointmentids, $previous_appointment_ids, $paymentMethod, $session_id = '' ) {
	foreach( $appointmentids as $appointment_id ) {
		$meta = be_appointment_meta_query( $appointment_id );
		$meeting_link = ! empty( $meta['be_appointment_data'] ) ? be_handle_date_meeting_link( $meta['be_appointment_data'] ) : ''; // if meeting rescheduled, then remove the previous one.
		be_payment_and_appointment_status( $appointment_id, $paymentMethod, $session_id );
		be_update_meta( $appointment_id, 'payment_method', $paymentMethod );
		be_update_meta( $appointment_id, 'be_meeting_link', $meeting_link );
		if ( in_array( $appointment_id, $previous_appointment_ids ) ) {
			be_appointment_notifications( 'reschedule', $appointment_id );
		} else {
			be_appointment_notifications( 'confirmation', $appointment_id );
		}
// 		$data['appointment_status'] = $appointment_status;
// 		$data['appointment_id'] = $appointment_id;
// 		be_update_appointment_data( $data );
	}
	return array( 'meeting_link' => $meeting_link );
}
function be_payment_and_appointment_status( $appointment_id, $paymentMethod, $session_id ) {
	if ( in_array( $paymentMethod, array( 'stripe', 'paypal' ) ) ) {
		be_update_meta( $appointment_id, 'payment_status', 'paid' );
		be_update_meta( $appointment_id, 'payment_order_id', $session_id );
		be_update_meta( $appointment_id, 'appointment_status', 'processing');
	} else {
		be_update_meta( $appointment_id, 'appointment_status', 'pending');
		be_update_meta( $appointment_id, 'payment_status', 'pending' );
	}
// 	return $appointment_status;
}