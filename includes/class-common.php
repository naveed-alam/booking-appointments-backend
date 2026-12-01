<?php
defined( 'ABSPATH' ) || exit;
if ( !class_exists( 'WPMAJESTY_Common' ) ) {
    class WPMAJESTY_Common {
        public function __construct() {
//             add_action( 'rest_pre_serve_request', array( __CLASS__, 'wpmajesty_cross_browser_script' ) );
//             add_action( 'send_headers', array( __CLASS__, 'wpmajesty_cross_browser_script' ) );
            add_action( 'init', array( __CLASS__, 'wpmajesty_cross_browser_script' ) );//remove when deployed, just for react purposes
// 			calendar ajax
            add_action('wp_ajax_wpmajesty_get_all_services', array(__CLASS__, 'wpmajesty_get_all_services'));
            add_action('wp_ajax_nopriv_wpmajesty_get_all_services', array(__CLASS__, 'wpmajesty_get_all_services'));
            add_action('wp_ajax_wpmajesty_get_date_capacity', array(__CLASS__, 'get_date_capacity'));
            add_action('wp_ajax_nopriv_wpmajesty_get_date_capacity', array(__CLASS__, 'get_date_capacity'));
			add_action('wp_ajax_wpmajesty_get_all_slots', array(__CLASS__, 'get_all_slots'));
            add_action('wp_ajax_nopriv_wpmajesty_get_all_slots', array(__CLASS__, 'get_all_slots'));
            add_action('wp_ajax_wpmajesty_upload_files', array(__CLASS__, 'upload_files'));
            add_action('wp_ajax_nopriv_wpmajesty_upload_files', array(__CLASS__, 'upload_files'));
            add_action('wp_ajax_wpmajesty_get_form_fields', array(__CLASS__, 'wpmajesty_get_form_fields'));
            add_action('wp_ajax_nopriv_wpmajesty_get_form_fields', array(__CLASS__, 'wpmajesty_get_form_fields'));
			add_action( 'wp_ajax_wpmajesty_add_appointment', array( __CLASS__, 'wpmajesty_add_appointment' ) );
			add_action( 'wp_ajax_nopriv_wpmajesty_add_appointment', array( __CLASS__, 'wpmajesty_add_appointment' ) );
			
			add_action( 'wp_ajax_wpmajesty_delete_appointment', array( __CLASS__, 'wpmajesty_delete_appointment' ) );
			add_action( 'wp_ajax_nopriv_wpmajesty_delete_appointment', array( __CLASS__, 'wpmajesty_delete_appointment' ) );
// 			add_action( 'wp_ajax_wpmajesty_edit_appointment', array( __CLASS__, 'wpmajesty_edit_appointment' ) );
// 			add_action( 'wp_ajax_nopriv_wpmajesty_edit_appointment', array( __CLASS__, 'wpmajesty_edit_appointment' ) );
// 			backend ajax
			add_action( 'wp_ajax_wpmajesty_update_appointment', array( __CLASS__, 'wpmajesty_update_appointment' ) ); // at backend update complete data
			add_action( 'wp_ajax_wpmajesty_disconnect_google', array( __CLASS__, 'wpmajesty_disconnect_google' ) );
			add_action( 'wp_ajax_wpmajesty_disconnect_zoom', array( __CLASS__, 'wpmajesty_disconnect_zoom' ) );
// 			frontend ajax
			add_action( 'wp_ajax_wpmajesty_edit_profile', array( __CLASS__, 'wpmajesty_edit_profile' ) );
			
			add_action('wp_ajax_wpmajesty_collect_online_payment', array(__CLASS__, 'wpmajesty_collect_online_payment'));
			add_action('wp_ajax_nopriv_wpmajesty_collect_online_payment', array(__CLASS__, 'wpmajesty_collect_online_payment'));
// 			paypal payment
// 			add_action('wp_ajax_wpmajesty_create_paypal_order', array(__CLASS__, 'wpmajesty_create_paypal_order'));
// 			add_action('wp_ajax_nopriv_wpmajesty_create_paypal_order', array(__CLASS__, 'wpmajesty_create_paypal_order'));
			
			add_action('wp_ajax_wpmajesty_capture_paypal_order', array( __CLASS__, 'wpmajesty_capture_paypal_order' ) );
			add_action('wp_ajax_nopriv_wpmajesty_capture_paypal_order', array( __CLASS__, 'wpmajesty_capture_paypal_order' ) );
// 			stripe payment
// 			add_action('wp_ajax_wpmajesty_create_stripe_order', array( __CLASS__, 'wpmajesty_create_stripe_order' ) );
//         	add_action('wp_ajax_nopriv_wpmajesty_create_stripe_order', array( __CLASS__, 'wpmajesty_create_stripe_order' ) );
			
			add_action('wp_ajax_wpmajesty_capture_stripe_order', array( __CLASS__, 'wpmajesty_capture_stripe_order' ) );
        	add_action('wp_ajax_nopriv_wpmajesty_capture_stripe_order', array( __CLASS__, 'wpmajesty_capture_stripe_order' ) );
        }
		public static function wpmajesty_collect_online_payment() {
// 			check_ajax_referer( 'wpmajesty_booking_nonce', 'nonce' );
			$payment_method = isset( $_POST['paymentMethod'] ) ? sanitize_text_field( wp_unslash( $_POST['paymentMethod'] ) ) : '';
			if ( empty( $payment_method ) ) {
				wp_send_json_error( array( 'message' => __( 'Payment method missing', 'booking-and-appointment' ) ) );
			}
			// Only the redirect based gateways can be started from here (anything else used to end in a fatal error).
			if ( ! in_array( $payment_method, array( 'stripe', 'paypal' ), true ) ) {
				wp_send_json_error( array( 'message' => __( 'Invalid payment method', 'booking-and-appointment' ) ) );
			}
			$appointment_ids = wpmajesty_appointment_submission( $_POST );
			if ( empty( $appointment_ids['appointment_ids'] ) ) {
				wp_send_json_error( array( 'message' => ! empty( $appointment_ids['message'] ) ? $appointment_ids['message'] : __( 'The appointment could not be created.', 'booking-and-appointment' ) ) );
			}
			// The amount is calculated from the prices saved with the appointments. The value sent by the browser is only used
			// when nothing could be calculated, so it can no longer be used to pay less than the booking costs (and decimals are kept).
			$amount = wpmajesty_appointments_total( $appointment_ids );
			if ( $amount <= 0 ) {
				$amount = isset( $_POST['amount'] ) ? round( (float) wp_unslash( $_POST['amount'] ), 2 ) : 0;
			}
			if ( $amount <= 0 ) {
				wp_send_json_error( array( 'message' => __( 'Invalid amount', 'booking-and-appointment' ) ) );
			}
			$obj  = WPMAJESTY_Payment_Manager::payments( $payment_method );
			$data = $obj->create( $amount, $appointment_ids );
			if ( empty( $data['url'] ) ) {
				wp_send_json_error( array( 'message' => ! empty( $data['error'] ) ? $data['error'] : __( 'The payment could not be started.', 'booking-and-appointment' ) ) );
			}
			wp_send_json_success(
				array(
					'approve_link' => esc_url_raw( $data['url'] ),
					'id' => sanitize_text_field( $data['id'] ?? '' ),
					'appointment_ids' => $appointment_ids
				)
			);
		}
// 		public static function wpmajesty_create_stripe_order() {
// // 			check_ajax_referer( 'wpmajesty_booking_nonce', 'nonce' );
// 			$amount = isset($_POST['amount']) ? absint($_POST['amount']) : 0;
// 			$obj    = WPMAJESTY_Payment_Manager::payments('stripe');
// 			$data = $obj->create($amount);
// 			wp_send_json_success(['approve_link' => esc_url_raw($data['url']), 'id' => sanitize_text_field($data['id'] ?? '')]);
// 		}
// 		public static function wpmajesty_create_paypal_order() {
// // 			check_ajax_referer('wpmajesty_booking_nonce', 'nonce');
// 			$amount       = sanitize_text_field( $_POST['amount'] );
// 			$paypalOBJ    = WPMAJESTY_Payment_Manager::payments('paypal');
// 			$approve_link = $paypalOBJ->create($amount);
// 			wp_send_json( array( 'approve_link' => $approve_link ) );
// 		}
		public static function wpmajesty_capture_paypal_order() {
// 			check_ajax_referer('wpmajesty_booking_nonce', 'nonce');
			$paypalOBJ = WPMAJESTY_Payment_Manager::payments('paypal');
			$order_id  = isset( $_POST['order_id'] ) ? sanitize_text_field( wp_unslash( $_POST['order_id'] ) ) : '';
			$result    = $paypalOBJ->wpmajesty_paypal_capture_order( $order_id );
			if ( ! is_array( $result ) || ( $result['status'] ?? '' ) !== 'COMPLETED' ) {
				wp_send_json( array( 'success' => false, 'order_id' => $order_id ) );
			}
			// The appointments are the ones stored in the order (custom_id) when it was created, not what the browser says.
			$custom_id = $result['purchase_units'][0]['payments']['captures'][0]['custom_id'] ?? '';
// 			$result['purchase_units'][0]['custom_id'] ?? ''
			$appointmentids = wpmajesty_ids_from_string( $custom_id );
			if ( empty( $appointmentids ) ) {
				wp_send_json( array( 'success' => false, 'order_id' => $order_id ) );
			}
			$miscellaneous            = json_decode( wp_unslash( $_POST['miscellaneous'] ?? '' ), true );
			$previous_appointment_ids = wpmajesty_previous_appointment_ids( $miscellaneous );
			$last_stage               = wpmajesty_appointment_last_stage( $appointmentids, $previous_appointment_ids, 'paypal', $order_id );
			wp_send_json( array( 'success' => true, 'order_id' => $order_id, 'meeting_link' => $last_stage['meeting_link'] ?? '', 'appointment_ids' => $appointmentids ) );
		}
		public static function wpmajesty_capture_stripe_order() {
// 			check_ajax_referer('wpmajesty_booking_nonce', 'nonce');
			$obj        = WPMAJESTY_Payment_Manager::payments('stripe');
			$session_id = isset( $_POST['session_id'] ) ? sanitize_text_field( wp_unslash( $_POST['session_id'] ) ) : '';
			$result     = $obj->wpmajesty_stripe_capture_order( $session_id );
			if ( ! is_array( $result ) || ( $result['payment_status'] ?? '' ) !== 'paid' ) {
				wp_send_json( array( 'success' => false, 'session_id' => $session_id ) );
			}
			// Use the appointment ids saved in the paid session. The ids sent by the browser used to be trusted, so a paid
			// session could be reused to mark any other appointment as paid.
			$appointmentids = wpmajesty_ids_from_string( $result['metadata']['appointment_ids'] ?? '' );
			if ( empty( $appointmentids ) ) {
				wp_send_json( array( 'success' => false, 'session_id' => $session_id ) );
			}
			$miscellaneous            = json_decode( wp_unslash( $_POST['miscellaneous'] ?? '' ), true );
			$previous_appointment_ids = wpmajesty_previous_appointment_ids( $miscellaneous );
			$last_stage               = wpmajesty_appointment_last_stage( $appointmentids, $previous_appointment_ids, 'stripe', $session_id );
			wp_send_json( array( 'success' => true, 'session_id' => $session_id, 'meeting_link' => $last_stage['meeting_link'] ?? '', 'appointment_ids' => $appointmentids ) );
		}
		public static function wpmajesty_edit_profile() {
            check_ajax_referer('wpmajesty_booking_nonce', 'nonce');
            $user_id = get_current_user_id();
            if ( !empty($_POST['wpmajesty_account_first_name']) ) {
                update_user_meta($user_id, 'first_name', sanitize_text_field($_POST['wpmajesty_account_first_name']));
            } else {
               update_user_meta($user_id, 'first_name', '');
            }
            if ( !empty($_POST['wpmajesty_account_last_name']) ) {
                update_user_meta($user_id, 'last_name', sanitize_text_field($_POST['wpmajesty_account_last_name']));
            } else {
                update_user_meta($user_id, 'last_name', '');
            }
            if ( !empty($_POST['wpmajesty_account_nick_name']) ) {
                update_user_meta($user_id, 'nickname', sanitize_text_field($_POST['wpmajesty_account_nick_name']));
            } else {
                update_user_meta($user_id, 'nickname', '');
            }
            if ( !empty($_POST['be-description']) ) {
                update_user_meta($user_id, 'description', sanitize_text_field($_POST['be-description']));
            }
            if ( !empty($_POST['wpmajesty_account_url']) ) {
                $args = array(
                    'ID'         => $user_id,
                    'user_url' => sanitize_text_field( $_POST['wpmajesty_account_url'] )
                );
                wp_update_user($args);
            }
            $old_pass     = isset( $_POST['wpmajesty_password_current'] ) ? sanitize_text_field( $_POST['wpmajesty_password_current'] ) : '';
            $new_password = isset( $_POST['wpmajesty_new_password'] ) ? sanitize_text_field( $_POST['wpmajesty_new_password'] ) : '';
            $user         = get_userdata( $user_id );
            $check        = ( $user && '' !== $new_password ) ? wp_check_password( $old_pass, $user->user_pass, $user_id ) : false;
            if ( $check ) {
                $warning = self::wpmajesty_password_strength( $new_password );
                if ( !empty($warning) ) {
                    wp_send_json_error($warning);
                } else {
                    wp_set_password($new_password, $user_id);
                }
            }
            wp_send_json_success(esc_html__('Profile successfully updated', 'booking-and-appointment'));
        }
		public static function wpmajesty_disconnect_google() {
			check_ajax_referer( 'wpmajesty_booking_nonce', 'nonce' );
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( esc_html__( 'You are not allowed to do this.', 'booking-and-appointment' ), 403 );
			}
			update_option('wpmajesty_google_refresh_token', '');
			update_option('wpmajesty_google_user_email', '');
			wp_send_json_success();
		}
		public static function wpmajesty_disconnect_zoom() {
			check_ajax_referer( 'wpmajesty_booking_nonce', 'nonce' );
			if ( ! current_user_can( 'manage_options' ) ) {
				wp_send_json_error( esc_html__( 'You are not allowed to do this.', 'booking-and-appointment' ), 403 );
			}
			update_option('wpmajesty_zoom_access_token', '');
			update_option('wpmajesty_zoom_refresh_token', '');
			update_option('wpmajesty_zoom_token_time', '');
			update_option('wpmajesty_zoom_expires_in', '');
			wp_send_json_success();
		}
		public static function wpmajesty_update_appointment() {
			check_ajax_referer( 'wpmajesty_booking_nonce', 'nonce' );
// 			global $wpdb;
			$appointment_id = intval($_POST['appointment_id'] ?? 0);
			if ( ! $appointment_id ) wp_send_json_error('Invalid appointment ID');
			
			$meta = wpmajesty_appointment_meta_query( $appointment_id );
			$appointment_meta = ( isset( $meta['wpmajesty_appointment_data'] ) && is_array( $meta['wpmajesty_appointment_data'] ) ) ? $meta['wpmajesty_appointment_data'] : array();
			$appointment_data = array(
				'booking_date'                 => sanitize_text_field( $_POST['wpmajesty_appointment_booking_date'] ?? '' ),
				'slot_from_time'               => sanitize_text_field( $_POST['wpmajesty_appointment_booking_date_slot_from_time'] ?? '' ),
				'slot_to_time'                 => sanitize_text_field( $_POST['wpmajesty_appointment_booking_date_slot_to_time'] ?? '' ),
				'timezone_converted_from_time' => sanitize_text_field( $_POST['timezone_converted_from_time'] ?? '' ),
				'timezone_converted_to_time'   => sanitize_text_field( $_POST['timezone_converted_to_time'] ?? '' ),
				'provider_id'      => sanitize_text_field( $_POST['wpmajesty_appointment_provider_id'] ?? '' ),
				'service_id'       => sanitize_text_field( $_POST['wpmajesty_appointment_service_id'] ?? '' ),
				'price'            => sanitize_text_field( $_POST['wpmajesty_appointment_price'] ?? '' ),
				'timing_type'      => sanitize_text_field( $_POST['wpmajesty_appointment_timing_type'] ?? '' ),
			);
			// Merge into what is saved: the edit form does not contain the customer's form answers, timezone, meeting provider...
			// which emails and reminders need. They used to be wiped by every admin edit.
			$old_time = wpmajesty_appointment_timestamp( $appointment_meta );
			$appointment_data = array_merge( $appointment_meta, $appointment_data );
			if ( wpmajesty_appointment_timestamp( $appointment_data ) !== $old_time ) {
				wpmajesty_reset_reminders( $appointment_id ); // moved to another time: send the reminders again.
			}
			wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_data', json_encode( $appointment_data ) );
			wpmajesty_update_meta( $appointment_id, 'payment_status', sanitize_text_field( $_POST['payment_status'] ?? '' ) );
// 			$meta_keys = array(
// 				'wpmajesty_appointment_booking_date_slot_from_time',
// 				'wpmajesty_appointment_booking_date_slot_to_time',
// 				'wpmajesty_appointment_service_id',
// 				'wpmajesty_appointment_provider_id',
// 				'wpmajesty_appointment_timing_type',
// 				'wpmajesty_appointment_price',
// 				'wpmajesty_appointment_user',
// 				'wpmajesty_appointment_booking_date',
// // 				'wpmajesty_appointment_status'
// 			);
// 			foreach( $meta_keys as $key ) {
// 				$value = sanitize_text_field( $_POST[$key] ?? '' );
// 				wpmajesty_update_meta( $id, $key, $value );
// 			}

			// Update main table if needed
// 			$wpdb->update(
// 				"{$wpdb->prefix}wpmajesty_appointments",
// 				array(
// 					'name'   => sanitize_text_field( $_POST['wpmajesty_name'] ?? '' ),
// 					'email'  => sanitize_email( $_POST['wpmajesty_email'] ?? '' ),
// 					'appointment_status' => sanitize_text_field( $_POST['appointment_status'] ?? '' ),
// 				),
// 				array('ID' => $appointment_id)
// 			);
			wpmajesty_update_appointment_data( $_POST );
			wp_send_json_success( array( 'message' => esc_html__( 'Appointment updated successfully.', 'booking-and-appointment' ) ) );
		}
		public static function wpmajesty_add_appointment() {
			// 			check_ajax_referer( 'wpmajesty_booking_nonce', 'security' );
			$appointment_data = wpmajesty_appointment_submission( $_POST );
			$paymentMethod = isset( $_POST['paymentMethod'] ) ? sanitize_text_field( wp_unslash( $_POST['paymentMethod'] ) ) : '';
			
			$miscellaneous = json_decode(wp_unslash( $_POST['miscellaneous'] ?? '' ), true);
			$previous_appointment_ids = wpmajesty_previous_appointment_ids( $miscellaneous );
			if ( ! in_array( $paymentMethod, array( 'stripe', 'paypal' ) ) ) {
				if ( ! empty( $appointment_data['appointment_ids'] ) ) {
					$last_stage = wpmajesty_appointment_last_stage( $appointment_data['appointment_ids'], $previous_appointment_ids, $paymentMethod );
					wp_send_json_success( array( 'meeting_link' => $last_stage['meeting_link'], 'appointment_ids' => $appointment_data['appointment_ids'] ) );
				}
			}
			wp_send_json_success( $appointment_data );
			
			
// 			$form_id  = sanitize_text_field( wp_unslash( $_POST['form_id'] ?? '' ) );
// 			$formData = json_decode(wp_unslash( $_POST['formData'] ?? '' ), true);
// 			$formFieldsData = wpmajesty_parse_form_data( $formData, $form_id );

// 			$providerData = json_decode(wp_unslash( $_POST['providerData'] ?? '' ), true);
// 			$provider_id = $providerData['selectedProvider']['id'];

// 			$servicesData = json_decode(wp_unslash( $_POST['servicesData'] ?? '' ), true);
// 			$selected_service = $servicesData['selectedServices'];
// 			$service_id =$selected_service['id'];
// 			$time_zone = $servicesData['timezone'];

// 			$miscellaneous = json_decode(wp_unslash( $_POST['miscellaneous'] ?? '' ), true);
// 			$appointment_ids = $miscellaneous['appointmentids'];
// 			////
// 			$BookingObj = json_decode(wp_unslash( $_POST['BookingData'] ?? '' ), true);
// 			$BookingData = $BookingObj['bookingdata'];
// 			$selectedDate = $BookingObj['selectedDate'];
// 			$SelectedCalender = $BookingObj['selectedcalender'];
// 			$dateBookings = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1, 'date' => $selectedDate);
// 			if ( $selected_service['type'] === 'date' ) {
// 				$dateBookings = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1);
// 			}
//         	$dateBookings = array('year' => $SelectedCalender['year'], 'month' => $SelectedCalender['month'] + 1, 'date' => $selectedDate);
// 			$customer_id  = sanitize_text_field( wp_unslash( $_POST['current_user'] ?? '' ) );
			
// 			 if ( empty($service_id) || empty($provider_id) ) {
//                 wp_send_json_error(array('message' => __( 'No service or provider selected', 'booking-and-appointment' ) ) );
//             }
// 			$appointmentIds = wpmajesty_parse_id( $appointment_ids ); //$_POST['appointmentIds']
// 			$slots = get_post_meta($service_id, 'wpmajesty_service_weeks_timing', true);
// 			$week  = $SelectedCalender['week'];//sanitize_text_field( $_POST['selected_week'] ?? '' );
// 			$custom_time_slot_rows = $slots[$week] ?? array();// for custom slots, get specific week rows.
//     		$type         = get_post_meta($service_id, 'wpmajesty_services_appointment_time_types', true);
// 			$price        = get_post_meta($service_id, 'wpmajesty_service_price', true);
// 			$dateData     = $dateBookings;//$booking_slot['date'];
// 			$year         = $dateData['year'] ?? '';
// 			$day         = $dateData['date'] ?? '';
// 			$day        = ($day < 10) ? '0' . $day : $day;
// 			$month        = $dateData['month'] ?? '';
// 			$month        = ($month < 10) ? '0' . $month : $month;
// 			$slotsData    = $BookingData;//! empty( $booking_slot['slotsData'] ) ? $booking_slot['slotsData'] : array();
// 			$meeting_link = null;
// 			$appointment_ids = array();
// 			$meeting_provider = get_option( 'wpmajesty_settings_integration_provider' );
// 			$meeting_provider = $meeting_provider ?? 'google';
// 			if ( $type === 'date' ) {
//     			if ( !empty($slotsData) ) {
//     				foreach ( $slotsData as $index => $data ) {
// 						if ( ! empty( $appointmentIds[ $index ] ) ) {
// 							$appointment_id = $appointmentIds[ $index ];
// 						} else {
// 							$appointment_id = wpmajesty_add_appointment( $customer_id );// add new appointment
// 							wpmajesty_call_payment_gateway( $appointment_id, $payment_method, $payment_order_id );
// 						}
// 						$appointment_ids[] = $appointment_id;
// 						update_post_meta( $provider_id, 'wpmajesty_provider_appointment', $appointment_id );
// 						$date = $data['date'] ?? '';
//     					$date = ($date < 10) ? '0' . $date : $date;
//     					$date_string = $year . "-" . $month . "-" . $date;
// 						$data = array(
// 							'summary' => get_the_title( $service_id ), 'date' => $date_string, 'from' => '00:00', 'to' => '23:59', 'ctfrom' => '00:00', 'ctto' => '23:59',
// 							'timezone' => $time_zone, 'provider_id' => $provider_id, 'service_id' => $service_id);
// 						$meeting_link = wpmajesty_handle_date_meeting_link( $data );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_service_id', $service_id );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_meeting_provider', $meeting_provider );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_provider_id', $provider_id );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_booking_date', $date_string );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_form_data', $formFieldsData );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_meeting_link', $meeting_link );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_booking_timezone', $time_zone );
// 						wpmajesty_update_meta( $appointment_id, 'payment_order_id', $payment_order_id );
// 						wpmajesty_update_meta( $appointment_id, 'payment_status', $payment_status );
// 						wpmajesty_update_meta( $appointment_id, 'payment_method', $payment_method );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_price', $price );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_booking_week', $week );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_timing_type', $type );
// 						wpmajesty_appointment_notifications( 'confirmation', $appointment_id );
//     				}
//     			}
//     		} else {
// 				$date_string = $year . "-" . $month . "-" . $day;
// 				$service     = get_post_meta($service_id, 'wpmajesty_service_weeks_timing', true);
// 				$type        = get_post_meta($service_id, 'wpmajesty_services_appointment_time_types', true);
// 				$price       = get_post_meta($service_id, 'wpmajesty_service_price', true);
// 				$max_booking = get_post_meta($service_id, 'wpmajesty_interval_max_capacity', true);
// 				if ( ! empty( $slotsData ) ) {
// 					foreach ( $slotsData as $index => $slot ) {
// 						if ( $type === 'custom' ) {
// 							$price = $custom_time_slot_rows[ $index] ['price'] ?? 0;
// 							$max_booking = $custom_time_slot_rows[ $index] ['capacity'] ?? 0;
// 						}
// 						$from = $slot['from'] ?? '';
// 						$to   = $slot['to'] ?? '';
// 						$CTfrom = $slot['ctfrom'] ?? ''; // timezone conversion time.
// 						$CTto   = $slot['ctto'] ?? ''; // timezone conversion time.
// 						if ( ! empty( $appointmentIds[ $index ] ) ) {
// 							$appointment_id = $appointmentIds[ $index ];
// 							wpmajesty_appointment_notifications( 'reschedule', $appointment_id );
// 						} else {
// 							$appointment_id = wpmajesty_add_appointment( $customer_id ); // add new appointment
// 							wpmajesty_call_payment_gateway( $appointment_id, $payment_method, $payment_order_id );
// 						}
// 						$appointment_ids[] = $appointment_id;
// 						$meta_data = array(
// 							'wpmajesty_appointment_booking_date_slot_from_time' => sanitize_text_field( $from ),
// 							'wpmajesty_appointment_booking_date_slot_to_time'   => sanitize_text_field( $to ),
// 							'timezone_converted_from_time' => sanitize_text_field( $CTfrom ),
// 							'timezone_converted_to_time'   => sanitize_text_field( $CTto ),
// 						);
// 						$data = array(
// 							'summary'     => get_the_title( $service_id ),
// 							'date'        => $date_string,
// 							'from'        => $from,
// 							'to'          => $to,
// 							'ctfrom'      => $CTfrom,
// 							'ctto'        => $CTto,
// 							'timezone'    => $time_zone,
// 							'provider_id' => $provider_id,
// 							'max_booking' => $max_booking
// 						);
// 						$meeting_link = wpmajesty_handle_time_slots_meeting_link( $data );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_meeting_provider', $meeting_provider );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_service_id', $service_id );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_provider_id', $provider_id );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_booking_date', $date_string );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_form_data', $formFieldsData );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_meeting_link', $meeting_link );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_booking_timezone', $time_zone );
// 						wpmajesty_update_meta( $appointment_id, 'payment_order_id', $payment_order_id );
// 						wpmajesty_update_meta( $appointment_id, 'payment_status', $payment_status );
// 						wpmajesty_update_meta( $appointment_id, 'payment_method', $payment_method );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_price', $price );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_booking_week', $week );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_timing_type', $type );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_booking_date_slot_from_time', sanitize_text_field( $from ) );
// 						wpmajesty_update_meta( $appointment_id, 'wpmajesty_appointment_booking_date_slot_to_time', sanitize_text_field( $to ) );
// 						wpmajesty_update_meta( $appointment_id, 'timezone_converted_from_time', sanitize_text_field( $CTfrom ) );
// 						wpmajesty_update_meta( $appointment_id, 'timezone_converted_to_time', sanitize_text_field( $CTto ) );
// 						update_post_meta( $provider_id, 'wpmajesty_provider_appointment', $appointment_id );
// 						wpmajesty_appointment_notifications( 'confirmation', $appointment_id );
// 					}
// 				}
//     		}
//     		wp_send_json_success( array( 'meeting_link' => $meeting_link, 'appointment_ids' => $appointment_ids ) );
		}
		public static function wpmajesty_delete_appointment() {
// 			check_ajax_referer( 'wpmajesty_booking_nonce', 'security' );
			if ( empty( $_POST['appointmentIds'] ) ) {
				wp_send_json_error();
			}	
			$general_settings = get_option( 'wpmajesty_general_settings' );
			if ( ( $general_settings['wpmajesty_booking_cancellation'] ?? '' ) !== 'yes' ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Cancellation is not allowed.', 'booking-and-appointment' ) ) );
			}
			$flag = false;
			$ids  = wpmajesty_parse_id( $_POST['appointmentIds'] );
			if ( ! empty( $ids ) ) {
				foreach( $ids as $id ) {
					$mail = wpmajesty_prepare_notification( 'cancellation', $id ); // built first: the data is gone once the record is deleted.
					$flag = wpmajesty_delete_appointment_record( $id );
					if ( $flag ) {
						wpmajesty_send_notification( $mail );
					}
				}
			}
			if ( ! $flag ) {
				wp_send_json_error( array( 'message' => esc_html__( 'Failed to delete record.', 'booking-and-appointment' ) ) );
			}
			wp_send_json_success( array( 'message' => esc_html__( 'Record deleted successfully.', 'booking-and-appointment' ) ) );
		}
        public static function wpmajesty_cross_browser_script() {
			header( "Access-Control-Allow-Origin: *" );
			header( "Access-Control-Allow-Methods: POST, GET, OPTIONS" );
			header( "Access-Control-Allow-Headers: Content-Type, Authorization" );
		}
        public static function wpmajesty_allowed_file_uploads( $mimes ) {
            return array(
                'jpg' => 'image/jpeg',
                'png' => 'image/png',
                'pdf' => 'application/pdf',
            );
        }
        public static function wpmajesty_get_all_services() {
            // check_ajax_referer( 'wpmajesty_booking_nonce', 'security' );
            $services = get_option('wpmajesty_services_ruleset');
            wp_send_json_success( $services );
        }
		public static function addMinutes($date, $minutes) {
			$newDate = clone $date;
			 $newDate->modify("+$minutes minutes");
			return $newDate;
		}
		public static function get_all_slots() {
// 			check_ajax_referer( 'wpmajesty_booking_nonce', 'security' );
			if ( empty( $_POST['selected_date'] ) ) {
				wp_send_json_error( esc_html__( 'Date not selected', 'booking-and-appointment' ) );
			}
			global $wpdb;
			$service_id      = sanitize_text_field( $_POST['service_id'] ?? '' );
			$type            = get_post_meta($service_id, 'wpmajesty_services_appointment_time_types', true);
			$max_capacity    = get_post_meta($service_id, 'wpmajesty_interval_max_capacity', true);
			$provider_id     = sanitize_text_field( $_POST['provider_id'] ?? '' );
			$selected_date   = sanitize_text_field( $_POST['selected_date'] ?? '' ); // current selected date like 25.
			$selected_date   = ($selected_date < 10) ? "0{$selected_date}" : $selected_date;
			$slots_data      = json_decode( stripslashes( $_POST['slots_data'] ?? '[]' ), true );
			$year            = ! empty( $slots_data['date']['year'] ) ? intval( $slots_data['date']['year'] ) : '';
			$month           = ! empty( $slots_data['date']['month'] ) ? intval( $slots_data['date']['month'] ) : '';
			$week            = sanitize_text_field( $_POST['week'] ?? '' );
			
			$timezone_string = get_option( 'timezone_string' );
			$timezone_string = ! empty( $_POST['timezone'] ) ? sanitize_text_field( $_POST['timezone'] ) : $timezone_string;
			$allSlots        = array();
			if ($type === 'interval' ) {
				$scheduled_days  = get_post_meta( $provider_id, 'wpmajesty_scheduled_days', true );
				$breakTimings    = get_post_meta( $provider_id, 'wpmajesty_break_timing', true );
				$duration        = intval( get_post_meta( $service_id, 'wpmajesty_interval_duration', true ) );
				$cleanup         = intval( get_post_meta( $service_id, 'wpmajesty_interval_cleanup', true ) );
				$week_schedule   = $scheduled_days[ $week . '_schedule' ] ?? array();
				$startTimeStr    = $week_schedule['from'] ?? '00:00';
				$endTimeStr      = $week_schedule['to'] ?? '23:59';
				$startTime       = explode( ':', $startTimeStr );
				$endTime         = explode( ':', $endTimeStr );
				$startDate = new DateTime( "$year-$month-$selected_date $startTime[0]:$startTime[1]:00" );
				$endDate   = new DateTime( "$year-$month-$selected_date $endTime[0]:$endTime[1]:00" );
				$endTimeCompare  = $endDate->getTimestamp();
				$breakStartTimes = $breakTimings['from'] ?? array();
				$breakEndTimes   = $breakTimings['to'] ?? array();
				while ( $startDate < $endDate ) {
					$fromTime         = $startDate->format( 'H:i' );
					$startDate        = self::addMinutes( $startDate, $duration );
					$toTime           = $startDate->format( 'H:i' );
					$startDate        = self::addMinutes( $startDate, $cleanup );
					$startTimeCompare = $startDate->getTimestamp();
					if ( $startTimeCompare >= $endTimeCompare ) {
						break;
					}
					$flag = false;
					if ( ! empty( $breakStartTimes ) ) {
						foreach ( $breakStartTimes as $index => $breakStartStr ) {
							$breakStartParts = explode( ':', $breakStartStr );
							$breakEndParts   = explode( ':', $breakEndTimes[$index] ?? '00:00' );
							$breakStart      = new DateTime( "$year-$month-$selected_date {$breakStartParts[0]}:{$breakStartParts[1]}:00" );
							$breakEnd        = new DateTime( "$year-$month-$selected_date {$breakEndParts[0]}:{$breakEndParts[1]}:00" );
							if ( $startTimeCompare >= $breakStart->getTimestamp() && $startTimeCompare <= $breakEnd->getTimestamp() ) {
								$flag      = true;
								$startDate = clone $breakEnd;
								break;
							}
						}
					}
					if ( $flag ) {
						continue;
					}
					$capacity           = wpmajesty_get_time_slots_capacity($year, $month, $selected_date, $fromTime, $toTime);
					$remaining_capacity = $max_capacity - $capacity;
					if ( $remaining_capacity < 1 ) {
						continue;
					}
					$CTfromTime = wpmajesty_convert_and_validate_time($startDate, $endDate, $fromTime, $timezone_string);
					$CTtoTime = wpmajesty_convert_and_validate_time($startDate, $endDate, $toTime, $timezone_string);
					$allSlots[] = array(
						'from'     => $fromTime,
						'to'       => $toTime,
						'ctfrom' => $CTfromTime,
						'ctto' => $CTtoTime,
						'capacity' => $remaining_capacity
					);
				}
			} else if ( $type === 'custom' ){
				$startDate       = new DateTime( "$year-$month-$selected_date 00:00:00" );
				$endDate         = new DateTime( "$year-$month-$selected_date 23:59:00" );
				$weeklyTiming = get_post_meta($service_id, 'wpmajesty_service_weeks_timing', true);
				$allSlots     = $weeklyTiming[ $week ];
				$length       = ! empty($allSlots['from']) ? count($allSlots['from']) : 0;
				$newSlots = array();
				if ( ! empty( $allSlots ) ) {
					foreach( $allSlots as $key => $data ) {
						if ( empty( $data['from'] ) ) {
							continue;
						}
						$capacity           = wpmajesty_get_time_slots_capacity($year, $month, $selected_date, $data['from'], $data['to']);
						$max_capacity       = ! empty( $data['capacity'] ) ? $data['capacity'] : 0;
						$remaining_capacity = $max_capacity - $capacity;
						if ( $remaining_capacity < 1 ) {
							unset($allSlots[ $key ]);
							continue;
						}
						$from = ! empty( $data['from'] ) ? $data['from'] : 0;
						$to = ! empty( $data['to'] ) ? $data['to'] : 0;
						$CTfrom = wpmajesty_convert_and_validate_time($startDate, $endDate, $from, $timezone_string);
						$CTto = wpmajesty_convert_and_validate_time($startDate, $endDate, $to, $timezone_string);
						$newSlots[ $key ]['from'] = $from;
						$newSlots[ $key ]['to'] = $to;
						$newSlots[ $key ]['ctfrom'] = $CTfrom;
						$newSlots[ $key ]['ctto'] = $CTto;
						$newSlots[ $key ]['capacity'] = $remaining_capacity;
						$newSlots[ $key ]['price'] = $data['price'];
					}
// 					$newSlots = array_values($newSlots);
				}
			}
			if ( isset( $newSlots ) ) {
				$allSlots = $newSlots; // "custom" services; "interval" services already filled $allSlots above
			}
			wp_send_json_success( array('slots' => $allSlots ) );
		}
        public static function get_date_capacity() {
            // check_ajax_referer( 'wpmajesty_booking_nonce', 'security' );
            if ( empty( $_POST['calendar'] ) || empty( $_POST['service_id'] ) ) {
				wp_send_json_error();
			}
			$service_id   = sanitize_text_field( $_POST['service_id'] );
			$max_capacity = get_post_meta( $service_id, 'wpmajesty_interval_max_capacity', true );
			$calendar     = json_decode( stripslashes( $_POST['calendar'] ?? '[]' ), true );
			$year         = $calendar['year'];
			$month        = $calendar['month'] + 1;
			$days         = (int) gmdate( 't', mktime( 0, 0, 0, (int) $month, 1, (int) $year ) );
			$data         = array();
			for ( $day = 1; $day <= $days; $day++ ) {
				$date = sprintf( '%04d-%02d-%02d', $year, $month, $day );
				$capacity  = wpmajesty_get_dates_capacity( $date );
				$remaining = $max_capacity - $capacity;
				$data[ $day ]['capacity'] = $remaining;
			}
            wp_send_json_success($data);
        }
        public static function upload_files() {
            // check_ajax_referer( 'wpmajesty_booking_nonce', 'security' );
            if (!function_exists('wp_handle_upload')) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/image.php';
                require_once ABSPATH . 'wp-admin/includes/media.php';
            }
            add_filter( 'upload_mimes', array( __CLASS__, 'wpmajesty_allowed_file_uploads' ) );
            $obj = media_handle_upload('file', 1);
            remove_filter( 'upload_mimes', array( __CLASS__, 'wpmajesty_allowed_file_uploads' ) );
            if ( is_wp_error( $obj ) ) {
                wp_send_json_error( array( 'message' => $obj->get_error_message() ) );
            }
            wp_send_json_success( $obj );
        }
        public static function wpmajesty_get_form_fields() {
            // check_ajax_referer( 'wpmajesty_booking_nonce', 'security' );
            if ( empty( $_POST['form_id'] ) ) {
                wp_send_json_error();
            }
            $form_id = sanitize_text_field( $_POST['form_id'] );
			$fields = array();
			if ( get_post_status( $form_id ) === 'publish' ) {
				$fields  = get_post_meta( $form_id, 'wpmajesty_fields_configs', true );
			}
            wp_send_json_success( $fields );
        }
    }
    new WPMAJESTY_Common();
}