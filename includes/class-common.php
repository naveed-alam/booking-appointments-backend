<?php
defined( 'ABSPATH' ) || exit;
if ( !class_exists( 'WPB_Common' ) ) {
    class WPB_Common {
        public function __construct() {
//             add_action( 'rest_pre_serve_request', array( __CLASS__, 'wpb_cross_browser_script' ) );
//             add_action( 'send_headers', array( __CLASS__, 'wpb_cross_browser_script' ) );
            add_action( 'init', array( __CLASS__, 'wpb_cross_browser_script' ) );//remove when deployed, just for react purposes
			add_filter( 'upload_mimes', array( __CLASS__, 'wpb_allowed_file_uploads' ) );
// 			calendar ajax
            add_action('wp_ajax_wpb_get_all_services', array(__CLASS__, 'wpb_get_all_services'));
            add_action('wp_ajax_nopriv_wpb_get_all_services', array(__CLASS__, 'wpb_get_all_services'));
            add_action('wp_ajax_get_date_capacity', array(__CLASS__, 'get_date_capacity'));
            add_action('wp_ajax_nopriv_get_date_capacity', array(__CLASS__, 'get_date_capacity'));
			add_action('wp_ajax_get_all_slots', array(__CLASS__, 'get_all_slots'));
            add_action('wp_ajax_nopriv_get_all_slots', array(__CLASS__, 'get_all_slots'));
            add_action('wp_ajax_upload_files', array(__CLASS__, 'upload_files'));
            add_action('wp_ajax_nopriv_upload_files', array(__CLASS__, 'upload_files'));
            add_action('wp_ajax_wpb_get_form_fields', array(__CLASS__, 'wpb_get_form_fields'));
            add_action('wp_ajax_nopriv_wpb_get_form_fields', array(__CLASS__, 'wpb_get_form_fields'));
			add_action( 'wp_ajax_be_add_appointment', array( __CLASS__, 'be_add_appointment' ) );
			add_action( 'wp_ajax_nopriv_be_add_appointment', array( __CLASS__, 'be_add_appointment' ) );
			
			add_action( 'wp_ajax_be_delete_appointment', array( __CLASS__, 'be_delete_appointment' ) );
			add_action( 'wp_ajax_nopriv_be_delete_appointment', array( __CLASS__, 'be_delete_appointment' ) );
// 			add_action( 'wp_ajax_be_edit_appointment', array( __CLASS__, 'be_edit_appointment' ) );
// 			add_action( 'wp_ajax_nopriv_be_edit_appointment', array( __CLASS__, 'be_edit_appointment' ) );
// 			backend ajax
			add_action( 'wp_ajax_be_update_appointment', array( __CLASS__, 'be_update_appointment' ) ); // at backend update complete data
			add_action( 'wp_ajax_be_disconnect_google', array( __CLASS__, 'be_disconnect_google' ) );
			add_action( 'wp_ajax_be_disconnect_zoom', array( __CLASS__, 'be_disconnect_zoom' ) );
// 			frontend ajax
			add_action( 'wp_ajax_be_edit_profile', array( __CLASS__, 'be_edit_profile' ) );
			
// 			paypal payment
			add_action('wp_ajax_be_create_paypal_order', array(__CLASS__, 'be_create_paypal_order'));
			add_action('wp_ajax_nopriv_be_create_paypal_order', array(__CLASS__, 'be_create_paypal_order'));
			
			add_action('wp_ajax_be_capture_paypal_order', array( __CLASS__, 'be_capture_paypal_order' ) );
			add_action('wp_ajax_nopriv_be_capture_paypal_order', array( __CLASS__, 'be_capture_paypal_order' ) );
// 			stripe payment
			add_action('wp_ajax_be_create_stripe_order', array( __CLASS__, 'be_create_stripe_order' ) );
        	add_action('wp_ajax_nopriv_be_create_stripe_order', array( __CLASS__, 'be_create_stripe_order' ) );
			
			add_action('wp_ajax_be_capture_stripe_order', array( __CLASS__, 'be_capture_stripe_order' ) );
        	add_action('wp_ajax_nopriv_be_capture_stripe_order', array( __CLASS__, 'be_capture_stripe_order' ) );
        }
		 public static function be_create_stripe_order() {
// 			check_ajax_referer( 'booking_nonce', 'nonce' );
			$amount = isset($_POST['amount']) ? absint($_POST['amount']) : 0; 
			$obj    = BE_Payment_Manager::payments('stripe');
			$data = $obj->create($amount);
			wp_send_json_success(['approve_link' => esc_url_raw($data['url']), 'id' => sanitize_text_field($data['id'] ?? '')]);
		}
		public static function be_capture_paypal_order() {
// 			check_ajax_referer('booking_nonce', 'nonce');
			$paypalOBJ = BE_Payment_Manager::payments('paypal');
			$order_id = sanitize_text_field($_POST['order_id']);
			$result = $paypalOBJ->be_paypal_capture_order($order_id);
			if ($result['status'] === 'COMPLETED') {
// 				update_post_meta($booking_id, 'payment_status', 'paid');
				wp_send_json(['success' => true, 'order_id' => $order_id]);

			} else {
				wp_send_json(['success' => false, 'order_id' => $order_id]);
			}
		}
		public static function be_capture_stripe_order() {
// 			check_ajax_referer('booking_nonce', 'nonce');
			$obj = BE_Payment_Manager::payments('stripe');
			$session_id = sanitize_text_field($_POST['session_id']);
			$result = $obj->be_stripe_capture_order($session_id);
// 			echo '<pre>';
// 			print_r($result);
// 			echo '</pre>';
			if ($result['payment_status'] === 'paid') {
// 				update_post_meta($booking_id, 'payment_status', 'paid');
				wp_send_json(['success' => true, 'session_id' => $session_id]);

			} else {
				wp_send_json(['success' => false, 'session_id' => $session_id]);
			}
		}
		public static function be_create_paypal_order() {
// 			check_ajax_referer('booking_nonce', 'nonce');
			$amount       = sanitize_text_field( $_POST['amount'] );
			$paypalOBJ    = BE_Payment_Manager::payments('paypal');
			$approve_link = $paypalOBJ->create($amount);
			wp_send_json( array( 'approve_link' => $approve_link ) );
		}
		public static function be_edit_profile() {
            check_ajax_referer('booking_nonce', 'nonce');
            $user_id = get_current_user_id();
            if ( !empty($_POST['be_account_first_name']) ) {
                update_user_meta($user_id, 'first_name', sanitize_text_field($_POST['be_account_first_name']));
            } else {
               update_user_meta($user_id, 'first_name', '');
            }
            if ( !empty($_POST['be_account_last_name']) ) {
                update_user_meta($user_id, 'last_name', sanitize_text_field($_POST['be_account_last_name']));
            } else {
                update_user_meta($user_id, 'last_name', '');
            }
            if ( !empty($_POST['be_account_nick_name']) ) {
                update_user_meta($user_id, 'nickname', sanitize_text_field($_POST['be_account_nick_name']));
            } else {
                update_user_meta($user_id, 'nickname', '');
            }
            if ( !empty($_POST['be-description']) ) {
                update_user_meta($user_id, 'description', sanitize_text_field($_POST['be-description']));
            }
            if ( !empty($_POST['be_account_url']) ) {
                $args = array(
                    'ID'         => $user_id,
                    'user_url' => sanitize_text_field( $_POST['be_account_url'] )
                );
                wp_update_user($args);
            }
            $old_pass = sanitize_text_field($_POST['be_password_current']);
            $check    = wp_check_password( $old_pass, $user->user_pass, $user_id);
            if ( $check ) {
                $new_password = sanitize_text_field($_POST['be_new_password']);
                $warning = self::wpb_password_strength( $new_password );
                if ( !empty($warning) ) {
                    wp_send_json_error($warning);
                } else {
                    wp_set_password($new_password, $user_id);
                }
            }
            wp_send_json_success(esc_html__('Profile successfully updated', 'book-easy'));
        }
		public static function be_disconnect_google() {
// 			check_ajax_referer( 'booking_nonce', 'nonce' );
			update_option('be_google_refresh_token', '');
			update_option('be_google_user_email', '');
			wp_send_json_success();
		}
		public static function be_disconnect_zoom() {
// 			check_ajax_referer( 'booking_nonce', 'nonce' );
			update_option('zoom_access_token', '');
			update_option('zoom_refresh_token', '');
			update_option('zoom_token_time', '');
			update_option('zoom_expires_in', '');
			wp_send_json_success();
		}
		public static function be_update_appointment() {
// 			check_ajax_referer( 'booking_nonce', 'nonce' );
			global $wpdb;
			$id = intval($_POST['appointment_id'] ?? 0);
			if ( ! $id ) wp_send_json_error('Invalid appointment ID');
			$meta_keys = array(
				'be_appointment_booking_date_slot_from_time',
				'be_appointment_booking_date_slot_to_time',
				'be_appointment_service_id',
				'be_appointment_provider_id',
				'be_appointment_timing_type',
				'be_appointment_price',
				'be_appointment_user',
				'be_appointment_booking_date',
				'be_appointment_status'
			);
			foreach( $meta_keys as $key ) {
				$value = sanitize_text_field( $_POST[$key] ?? '' );
				be_update_meta( $id, $key, $value );
			}

			// Update main table if needed
			$wpdb->update(
				"{$wpdb->prefix}appointments",
				array(
					'name'  => sanitize_text_field( $_POST['be_name'] ?? '' ),
					'email' => sanitize_email( $_POST['be_email'] ?? '' ),
					'status' => sanitize_email( $_POST['be_status'] ?? '' ),
				),
				array('ID' => $id)
			);
			wp_send_json_success( array( 'message' => esc_html__( 'Appointment updated successfully.', 'book-easy' ) ) );
		}
		public static function be_add_appointment() {
// 			check_ajax_referer( 'booking_nonce', 'security' );
			 if ( empty($_POST['service_id']) || empty($_POST['provider_id']) ) {
                wp_send_json_error(array('message' => 'No service or provider selected'));
            }
			$appointmentIds = be_parse_id( $_POST['appointmentIds'] );
			$payment_status      = sanitize_text_field( $_POST['payment_status'] ) ?? false;
			$payment_order_id      = sanitize_text_field( $_POST['order_id'] ) ?? '';
			$payment_method      = sanitize_text_field( $_POST['payment_method'] ) ?? '';
			
			$time_zone      = sanitize_text_field( $_POST['time_zone'] ) ?? 'utc';
            $service_id     = sanitize_text_field( $_POST['service_id'] ?? '' );
			$slots = get_post_meta($service_id, 'be_service_weeks_timing', true);
			$week  = sanitize_text_field( $_POST['selected_week'] ?? '' );
			$custom_time_slot_rows = $slots[$week] ?? array();// for custom slots, get specific week rows.
			
    		$provider_id  = sanitize_text_field( $_POST['provider_id'] ?? '' );
    		$type         = get_post_meta($service_id, 'be_services_appointment_time_types', true);
			$price        = get_post_meta($service_id, 'be_service_price', true);
			$booking_slot = sanitize_text_field(wp_unslash($_POST['slots_data'] ?? ''));
			$formFields   = wp_unslash( $_POST['form_fields'] ?? '' );
    		$booking_slot = json_decode($booking_slot, true);
			$dateData     = $booking_slot['date'];
			$year         = $dateData['year'] ?? '';
			$month        = $dateData['month'] ?? '';
			$month        = ($month < 10) ? '0' . $month : $month;
			$slotsData    = ! empty( $booking_slot['slotsData'] ) ? $booking_slot['slotsData'] : array();
			$customer_id  = sanitize_text_field( wp_unslash( $_POST['current_user'] ?? '' ) );
// 			$provider     = MeetingManager::get_provider( 'google' );
			$meeting_link = null;
			$appointment_ids = array();
			
			$meeting_provider = get_option( 'be_settings_integration_provider' );
			$meeting_provider = $meeting_provider ?? 'google';
			if ( $type === 'date' ) {
    			if ( !empty($slotsData) ) {
    				foreach ( $slotsData as $index => $data ) {
						if ( ! empty( $appointmentIds[ $index ] ) ) {
							$appointment_id = $appointmentIds[ $index ];
							be_appointment_notifications( 'reschedule', $appointment_id );
						} else {
							$appointment_id = be_add_appointment( $customer_id );// add new appointment
						}
						$appointment_ids[] = $appointment_id;
						update_post_meta( $provider_id, 'be_provider_appointment', $appointment_id );
						$date = $data['date'] ?? '';
    					$date = ($date < 10) ? '0' . $date : $date;
    					$date_string = $year . "-" . $month . "-" . $date;
						
						$data = array(
// 							'meeting_provider' => $provider,
									  'summary' => 'testing meeting',
							'date' => $date_string, 'from' => '00:00', 'to' => '23:59', 'timezone' => $time_zone, 'provider_id' => $provider_id, 'service_id' => $service_id);
						$meeting_link = be_handle_date_meeting_link( $data );
// 						be_add_appointment_meta( $appointment_id, $service_id, $provider_id, $date_string, $price, $formFields, $meeting_link, $week, $time_zone, $payment_order_id, $payment_status, $payment_method );//add appointment meta.
// 						
						be_update_meta( $appointment_id, 'be_appointment_service_id', $service_id );
						be_update_meta( $appointment_id, 'be_appointment_meeting_provider', $meeting_provider );
						be_update_meta( $appointment_id, 'be_appointment_provider_id', $provider_id );
						be_update_meta( $appointment_id, 'be_appointment_booking_date', $date_string );
						be_update_meta( $appointment_id, 'be_form_data', $formFields );
						be_update_meta( $appointment_id, 'be_meeting_link', $meeting_link );
						be_update_meta( $appointment_id, 'be_appointment_booking_timezone', $time_zone );
						be_update_meta( $appointment_id, 'payment_order_id', $payment_order_id );
						be_update_meta( $appointment_id, 'payment_status', $payment_status );
						be_update_meta( $appointment_id, 'payment_method', $payment_method );
						be_update_meta( $appointment_id, 'be_appointment_price', $price );
						be_update_meta( $appointment_id, 'be_appointment_booking_week', $week );
						be_update_meta( $appointment_id, 'be_appointment_timing_type', $type );
						
						
						be_appointment_notifications( 'confirmation', $appointment_id );
    				}
    			}
    		} else {
				$day         = $dateData['date'] ?? '';
				$slotsData   = $booking_slot['slotsData'] ?? array();
				
				$date_string = $year . "-" . $month . "-" . $day;
				$service     = get_post_meta($service_id, 'be_service_weeks_timing', true);
				$type        = get_post_meta($service_id, 'be_services_appointment_time_types', true);
				$price       = get_post_meta($service_id, 'be_service_price', true);
				$max_booking = get_post_meta($service_id, 'be_interval_max_capacity', true);
				if ( ! empty( $slotsData ) ) {
					foreach ( $slotsData as $index => $slot ) {
						if ( $type === 'custom' ) {
// 							$price = ! empty( $slot['price'] ) ? $slot['price'] : 0;
							$price = $custom_time_slot_rows[ $index] ['price'] ?? 0;
							$max_booking = $custom_time_slot_rows[ $index] ['capacity'] ?? 0;
						}
						$from = $slot['from'] ?? '';
						$to   = $slot['to'] ?? '';
						$CTfrom = $slot['ctfrom'] ?? ''; // timezone conversion time.
						$CTto   = $slot['ctto'] ?? ''; // timezone conversion time.
						if ( ! empty( $appointmentIds[ $index ] ) ) {
							$appointment_id = $appointmentIds[ $index ];
							be_appointment_notifications( 'reschedule', $appointment_id );
						} else {
							$appointment_id = be_add_appointment( $customer_id ); // add new appointment
						}
						$appointment_ids[] = $appointment_id;
						$meta_data = array(
							'be_appointment_booking_date_slot_from_time' => sanitize_text_field( $from ),
							'be_appointment_booking_date_slot_to_time'   => sanitize_text_field( $to ),
							'timezone_converted_from_time' => sanitize_text_field( $CTfrom ),
							'timezone_converted_to_time'   => sanitize_text_field( $CTto ),
						);
						$data = array(
// 							'meeting_provider' => $provider,
							'summary'          => 'testing meeting',
							'date'           => $date_string,
							'from' => $from,
							'to' => $to,
							'ctfrom' => $CTfrom,
							'ctto' => $CTto,
							'timezone' => $time_zone,
							'provider_id' => $provider_id,
							'max_booking' => $max_booking
						);
						$meeting_link = be_handle_time_slots_meeting_link( $data );
// 						$link = $provider->create_meeting( $data );
// 						be_add_appointment_meta( $appointment_id, $service_id, $provider_id, $date_string, $price, $formFields, $meeting_link, $week, $time_zone, $payment_order_id, $payment_status, $payment_method, $meta_data );
						
						be_update_meta( $appointment_id, 'be_appointment_service_id', $service_id );
						be_update_meta( $appointment_id, 'be_appointment_provider_id', $provider_id );
						be_update_meta( $appointment_id, 'be_appointment_booking_date', $date_string );
						be_update_meta( $appointment_id, 'be_form_data', $formFields );
						be_update_meta( $appointment_id, 'be_meeting_link', $meeting_link );
						be_update_meta( $appointment_id, 'be_appointment_booking_timezone', $time_zone );
						be_update_meta( $appointment_id, 'payment_order_id', $payment_order_id );
						be_update_meta( $appointment_id, 'payment_status', $payment_status );
						be_update_meta( $appointment_id, 'payment_method', $payment_method );
						be_update_meta( $appointment_id, 'be_appointment_price', $price );
						be_update_meta( $appointment_id, 'be_appointment_booking_week', $week );
						be_update_meta( $appointment_id, 'be_appointment_timing_type', $type );
						
						be_update_meta( $appointment_id, 'be_appointment_booking_date_slot_from_time', sanitize_text_field( $from ) );
						be_update_meta( $appointment_id, 'be_appointment_booking_date_slot_to_time', sanitize_text_field( $to ) );
						be_update_meta( $appointment_id, 'timezone_converted_from_time', sanitize_text_field( $CTfrom ) );
						be_update_meta( $appointment_id, 'timezone_converted_to_time', sanitize_text_field( $CTto ) );
						
						
// 						echo ' link '.$link = create_google_meet_event( 'testing meeting', $from, $to );
						update_post_meta( $provider_id, 'be_provider_appointment', $appointment_id );
						be_appointment_notifications( 'confirmation', $appointment_id );
					}
				}
    		}
    		wp_send_json_success( array( 'meeting_link' => $meeting_link, 'appointment_ids' => $appointment_ids ) );
		}
// 		public static function be_edit_appointment() {
// 			check_ajax_referer( 'booking_nonce', 'security' );
// 			if ( empty($_POST['id']) ) {
// 				wp_send_json_error();
// 			}
// 			global $wpdb;
// 			$table_name = $wpdb->prefix . 'appointments';
// 			$id = (int) sanitize_text_field( $_POST['id'] );
// 			$data = array(
// 				'display_name' => sprintf('%s %s', sanitize_text_field($_POST['fname']), sanitize_text_field($_POST['lname'])),
// 			);
// 			if ( isset($_POST['email']) && $_POST['email'] !== '' ) {
// 				$data['user_email'] = sanitize_email($_POST['email']);
// 			} else {
// 				$data['user_email'] = null;
// 			}
// 			$where = array('ID' => $id);
// 			$wpdb->update($table_name, $data, $where);
// 			$postdata = $_POST;
// 			unset($postdata['action']);
// 			unset($postdata['email']);
// 			if ( !empty($postdata) ) {
// 				foreach ($postdata as $key => $value) {
// 					if ( empty($value) ) {
// 						continue;
// 					}
// 					self::bms_upsert_meta("{$wpdb->prefix}appointments_meta", $patient_id, $key, $value);
// 				}
// 			}
// 			wp_send_json_success();
// 		}
		public static function be_delete_appointment() {
// 			check_ajax_referer( 'booking_nonce', 'security' );
			if ( empty( $_POST['appointmentIds'] ) ) {
				wp_send_json_error();
			}	
			$ids = be_parse_id( $_POST['appointmentIds'] );
			if ( ! empty( $ids ) ) {
				foreach( $ids as $id ) {
					$flag = be_delete_appointment_record( $id );
					be_appointment_notifications( 'cancellation', $id );
				}
			}
			$message = $flag ? array( 'message' => esc_html__( 'Record deleted successfully.', 'book-easy' ) ) : array( 'message' => esc_html__( 'Failed to delete record.', 'book-easy' ) );
			wp_send_json_success( $message );
		}
        public static function wpb_cross_browser_script() {
			header( "Access-Control-Allow-Origin: *" );
			header( "Access-Control-Allow-Methods: POST, GET, OPTIONS" );
			header( "Access-Control-Allow-Headers: Content-Type, Authorization" );
		}
        public static function wpb_allowed_file_uploads( $mimes ) {
            return array(
                'jpg' => 'image/jpeg',
                'png' => 'image/png',
                'pdf' => 'application/pdf',
            );
        }
        public static function wpb_get_all_services() {
            // check_ajax_referer( 'booking_nonce', 'security' );
            $services = get_option('wpb_services_ruleset');
            wp_send_json_success( $services );
        }
		public static function addMinutes($date, $minutes) {
			$newDate = clone $date;
			 $newDate->modify("+$minutes minutes");
			return $newDate;
		}
		public static function get_all_slots() {
// 			check_ajax_referer( 'booking_nonce', 'security' );
			if ( empty( $_POST['selected_date'] ) ) {
				wp_send_json_error( esc_html__( 'Date not selected', 'wpb-booking-appointment' ) );
			}
			global $wpdb;
			$service_id      = sanitize_text_field( $_POST['service_id'] ?? '' );
			$type            = get_post_meta($service_id, 'be_services_appointment_time_types', true);
			$max_capacity    = get_post_meta($service_id, 'be_interval_max_capacity', true);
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
				$scheduled_days  = get_post_meta( $provider_id, 'be_scheduled_days', true );
				$breakTimings    = get_post_meta( $provider_id, 'be_break_timing', true );
				$duration        = intval( get_post_meta( $service_id, 'be_interval_duration', true ) );
				$cleanup         = intval( get_post_meta( $service_id, 'be_interval_cleanup', true ) );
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
					$capacity           = get_time_slots_capacity($year, $month, $selected_date, $fromTime, $toTime);
					$remaining_capacity = $max_capacity - $capacity;
					if ( $remaining_capacity < 1 ) {
						continue;
					}
					$CTfromTime = convert_and_validate_time($startDate, $endDate, $fromTime, $timezone_string);
					$CTtoTime = convert_and_validate_time($startDate, $endDate, $toTime, $timezone_string);
					$allSlots[] = array(
						'from'     => $fromTime,
						'to'       => $toTime,
						'ctfrom' => $CTfromTime,
						'ctto' => $CTfromTime,
						'capacity' => $remaining_capacity
					);
				}
			} else if ( $type === 'custom'){
				$startDate       = new DateTime( "$year-$month-$selected_date 00:00:00" );
				$endDate         = new DateTime( "$year-$month-$selected_date 23:59:00" );
				$weeklyTiming = get_post_meta($service_id, 'be_service_weeks_timing', true);
				$allSlots     = $weeklyTiming[ $week ];
				$length       = ! empty($allSlots['from']) ? count($allSlots['from']) : 0;
				$newSlots = array();
				if ( ! empty( $allSlots ) ) {
					foreach( $allSlots as $key => $data ) {
						if ( empty( $data['from'] ) ) {
							continue;
						}
						$capacity           = get_time_slots_capacity($year, $month, $selected_date, $data['from'], $data['to']);
						$max_capacity       = ! empty( $data['capacity'] ) ? $data['capacity'] : 0;
						$remaining_capacity = $max_capacity - $capacity;
						if ( $remaining_capacity < 1 ) {
							unset($allSlots[ $key ]);
							continue;
						}
						$from = ! empty( $data['from'] ) ? $data['from'] : 0;
						$to = ! empty( $data['to'] ) ? $data['to'] : 0;
						$CTfrom = convert_and_validate_time($startDate, $endDate, $from, $timezone_string);
						$CTto = convert_and_validate_time($startDate, $endDate, $to, $timezone_string);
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
			$allSlots = $newSlots;
			wp_send_json_success( array('slots' => $allSlots ) );
		}
        public static function get_date_capacity() {
            // check_ajax_referer( 'booking_nonce', 'security' );
            if ( empty( $_POST['calendar'] || $_POST['service_id'] ) ) {
				wp_send_json_error();
			}
			$service_id   = sanitize_text_field( $_POST['service_id'] );
			$max_capacity = get_post_meta( $service_id, 'be_interval_max_capacity', true );
			$calendar     = json_decode( stripslashes( $_POST['calendar'] ?? '[]' ), true );
			$year         = $calendar['year'];
			$month        = $calendar['month'] + 1;
			$days         = cal_days_in_month( CAL_GREGORIAN, $month, $year );
			$data         = array();
			for ( $day = 1; $day <= $days; $day++ ) {
				$date = sprintf( '%04d-%02d-%02d', $year, $month, $day );
				$capacity  = get_dates_capacity( $date );
				$remaining = $max_capacity - $capacity;
				$data[ $day ]['capacity'] = $remaining;
			}
            wp_send_json_success($data);
        }
        public static function upload_files() {
            // check_ajax_referer( 'booking_nonce', 'security' );
            if (!function_exists('wp_handle_upload')) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/image.php';
                require_once ABSPATH . 'wp-admin/includes/media.php';
            }
            $obj = media_handle_upload('file', 1);
            wp_send_json_success( $obj );
        }
        public static function wpb_get_form_fields() {
            // check_ajax_referer( 'booking_nonce', 'security' );
            if ( empty( $_POST['form_id'] ) ) {
                wp_send_json_error();
            }
            $form_id = sanitize_text_field( $_POST['form_id'] );
			$fields = array();
			if ( get_post_status( $form_id ) === 'publish' ) {
				$fields  = get_post_meta( $form_id, 'wpb_fields_configs', true );
			}
            wp_send_json_success( $fields );
        }
    }
    new WPB_Common();
}