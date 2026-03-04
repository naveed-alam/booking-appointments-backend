<?php
namespace WPB_BOOKING;
// retired code
defined( 'ABSPATH' ) || exit;
class WPB_Rest {
    public static function init() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
        add_filter( 'rest_be_services_collection_params', array(__CLASS__, 'be_services_limit'));
		add_filter( 'rest_be_appointments_collection_params', array(__CLASS__, 'be_appointments_limit'));
    }
    public static function be_services_limit( $params ) {
		$stores = get_posts(array('post_type' => 'be_services', 'posts_per_page' => -1, 'post_status' => 'publish', 'fields' => 'ids'));
		$count_stores = count($stores);
		$count_stores = ($count_stores >= 10) ? $count_stores : 10;
		$params['per_page']['maximum'] = $count_stores;
		return $params;
	}
	public static function be_appointments_limit( $params ) {
		$stores = get_posts(array('post_type' => 'be_appointments', 'posts_per_page' => -1, 'post_status' => 'publish', 'fields' => 'ids'));
		$count_stores = count($stores);
		$count_stores = ($count_stores >= 10) ? $count_stores : 10;
		$params['per_page']['maximum'] = $count_stores;
		return $params;
	}
    public static function register_routes() {
         if ( is_admin() ) {
            return; // skip REST routes in admin
        }
        // Booking settings
        register_rest_route( 'booking-options', 'booking-settings', array(
            'methods'  => 'GET',
            'callback' => array( __CLASS__, 'get_booking_settings' ),
            'permission_callback' => array( WPB_Auth::class, 'can_access' ),
        ));
        // Providers for services
        register_rest_route( 'be-providers', 'providers-for-services', array(
            'methods'  => 'GET',
            'callback' => array( __CLASS__, 'get_providers' ),
            'permission_callback' => array( WPB_Auth::class, 'can_access' ),
        ));

        // Upload files
        register_rest_route( 'upload-files', 'files', array(
            'methods'  => 'POST',
            'callback' => array( __CLASS__, 'upload_files' ),
            'permission_callback' => array( WPB_Auth::class, 'can_access' ),
        ));

        // Appointments
        register_rest_route( 'be-appointment', 'be-appointment-option', array(
            'methods'  => 'POST',
            'callback' => array( __CLASS__, 'save_appointment' ),
            'permission_callback' => array( WPB_Auth::class, 'can_access' ),
        ));
        // Services
        register_rest_route( 'be-services', 'all', array(
            'methods'  => 'GET',
            'callback' => array( __CLASS__, 'get_services' ),
            'permission_callback' => array( WPB_Auth::class, 'can_access' ),
        ));
        register_rest_field( 'be_appointments', 'metadata', array(
            'get_callback'    => array( __CLASS__, 'get_appointment_metadata' ),
            'update_callback' => array( __CLASS__, 'update_appointment_metadata' ),
            'permission_callback' => array( WPB_Auth::class, 'can_access' ),
        ));

        // Capacity check
        register_rest_route( 'get-capacity', 'be-appointment-capacity', array(
            'methods'  => 'POST',
            'callback' => array( __CLASS__, 'check_capacity' ),
            'permission_callback' => array( WPB_Auth::class, 'can_access' ),
        ));
        register_rest_route( 'wpb-booking-form', 'be-appointment-capacity', array(
            'methods'  => 'GET',
            'callback' => array( __CLASS__, 'fields_configuration' ),
            'permission_callback' => array( WPB_Auth::class, 'can_access' ),
        ));
    }

    // Example: Booking settings
    public static function get_booking_settings() {
        return array(
            'general_settings'     => get_option('be_general_settings'),
            'booking_all_labels'   => get_option('be_booking_all_labels'),
            'all_display_settings' => get_option('be_all_display_settings'),
        );
    }

    // Example: Providers for services
    public static function get_providers(\WP_REST_Request $request) {
        $service_id = $request->get_param('id');
        if (!$service_id) return array();

        $args = array(
            'post_type' => 'be_providers',
            'fields' => 'ids',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'meta_key' => 'be_provider_services',
            'meta_value' => $service_id,
            'meta_compare' => 'LIKE'
        );
        $provider_ids = get_posts($args);

        $data = array();
        foreach ($provider_ids as $id) {
            $data[$id] = [
                'title' => get_the_title($id),
                'id' => $id,
                'metadata' => array(
                    'provider_user' => get_post_meta($id, 'be_provider_user', true),
                    'provider_holidays' => get_post_meta($id, 'be_provider_holidays', true),
                    'provider_services' => get_post_meta($id, 'be_provider_services', true),
                    'scheduled_days' => get_post_meta($id, 'be_scheduled_days', true),
                    'break_timing' => get_post_meta($id, 'be_break_timing', true),
                )
            ];
        }
        return $data;
    }

    // Upload files
    public static function upload_files(\WP_REST_Request $request) {
        if (!function_exists('wp_handle_upload')) {
            require_once ABSPATH . 'wp-admin/includes/file.php';
            require_once ABSPATH . 'wp-admin/includes/image.php';
            require_once ABSPATH . 'wp-admin/includes/media.php';
        }
        return media_handle_upload('file', 1);
    }

    public static function get_services( \WP_REST_Request $request ) {
//         return array(
// 			'services_appointment_time_types' => get_post_meta($post_arr['id'], 'be_services_appointment_time_types', true),
// 			'interval_duration' => get_post_meta($post_arr['id'], 'be_interval_duration', true),
// 			'interval_cleanup' => get_post_meta($post_arr['id'], 'be_interval_cleanup', true),
// 			'interval_max_capacity' => get_post_meta($post_arr['id'], 'be_interval_max_capacity', true),
// 			'show_time_range' => get_post_meta($post_arr['id'], 'be_show_time_range', true),
// 			'multiple_booking' => get_post_meta($post_arr['id'], 'be_multiple_booking', true),
// 			'service_price' => get_post_meta($post_arr['id'], 'be_service_price', true),
// 			'timing_format' => get_post_meta($post_arr['id'], 'be_timing_format', true),
// 			'service_weeks_timing' => get_post_meta($post_arr['id'], 'be_service_weeks_timing', true),
// 		);
$services = get_posts(array(
        'post_type' => 'be_services',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'fields' => 'ids',
    ));

    $data = array();

    foreach ($services as $id) {
        $data[$id] = array(
            'id' => $id,
            'title' => get_the_title($id),
            'metadata' => array(
                'services_appointment_time_types' => get_post_meta($id, 'be_services_appointment_time_types', true),
                'interval_duration' => get_post_meta($id, 'be_interval_duration', true),
                'interval_cleanup' => get_post_meta($id, 'be_interval_cleanup', true),
                'interval_max_capacity' => get_post_meta($id, 'be_interval_max_capacity', true),
                'show_time_range' => get_post_meta($id, 'be_show_time_range', true),
                'multiple_booking' => get_post_meta($id, 'be_multiple_booking', true),
                'service_price' => get_post_meta($id, 'be_service_price', true),
                'timing_format' => get_post_meta($id, 'be_timing_format', true),
                'service_weeks_timing' => get_post_meta($id, 'be_service_weeks_timing', true),
            ),
        );
    }

    return $data;
    }
    public static function get_appointment_metadata( $post_arr ) {
        return get_post_custom( $post_arr['id'] );
    }
    
    // Update metadata
    public static function update_appointment_metadata( $value, $object ) {
        if ( ! empty( $value ) ) {
            foreach ( $value as $key => $val ) {
                update_post_meta( $object->ID, $key, $val );
            }
        }
    }
    // Appointment saving — we will move your existing logic here
    public static function save_appointment(\WP_REST_Request $request) {
        $title = sprintf('%s - %s', esc_html__('Appointment', 'book-easy'), date('Y-m-d h:i a'));
		$service_id = !empty($request['metadata']['be_appointment_service_id']) ? $request['metadata']['be_appointment_service_id'] : '';
		$provider_id = !empty($request['metadata']['be_appointment_provider_id']) ? $request['metadata']['be_appointment_provider_id'] : '';
		$type = get_post_meta($service_id, 'be_services_appointment_time_types', true);
		$price = get_post_meta($service_id, 'be_service_price', true);
		$formFields = !empty($request['metadata']['form_fields']) ? $request['metadata']['form_fields'] : '';
		$all_settings = get_option('be_general_settings');
		$auto_complete_appointment = !empty($all_settings['be_autocomplete_appointments']) ? $all_settings['be_autocomplete_appointments'] : '';
		$current_user_id = !empty($request['metadata']['current_user']) ? $request['metadata']['current_user'] : '';
		if ( 'date' === $type ) {
			if ( !empty($request['metadata']['booking_slots']['dates']) ) {
				$month = !empty($request['metadata']['booking_slots']['month']) ? $request['metadata']['booking_slots']['month'] : '';
				$month = ($month < 10) ? '0' . $month : $month;
				$year = !empty($request['metadata']['booking_slots']['year']) ? $request['metadata']['booking_slots']['year'] : '';
				foreach ( $request['metadata']['booking_slots']['dates'] as $key => $date_data ) {
					$quantity = !empty($date_data['quantity']) ? $date_data['quantity'] : '';
					if ( empty($quantity) ) {
						continue;
					}
					$appointment_id = wp_insert_post(array('post_type' => 'be_appointments', 'post_status' => 'publish', 'post_title' => $title));
					update_post_meta($appointment_id, 'be_appointment_service_id', sanitize_text_field($service_id));
					update_post_meta($appointment_id, 'be_appointment_timing_type', sanitize_text_field($type));
					update_post_meta($appointment_id, 'be_appointment_provider_id', sanitize_text_field($provider_id));
					if ( 'no' == $auto_complete_appointment || empty($auto_complete_appointment) ) {
						update_post_meta($appointment_id, 'be_appointment_status', 'processing');
					} else if ( 'yes' == $auto_complete_appointment ) {
						update_post_meta($appointment_id, 'be_appointment_status', 'completed');
					}
					update_post_meta($appointment_id, 'be_appointment_price', sanitize_text_field($price));
					update_post_meta($appointment_id, 'be_appointment_user', $current_user_id);
					$date = !empty($date_data['date']) ? $date_data['date'] : '';
					$date = ($date < 10) ? '0' . $date : $date;
					$date_string = $year . "-" . $month . "-" . $date;
					update_post_meta($appointment_id, 'be_appointment_booking_date', sanitize_text_field($date_string));
					update_post_meta($appointment_id, 'be_appointment_booking_quantity', sanitize_text_field($quantity));
					update_post_meta($appointment_id, 'be_form_data', $formFields);
					update_post_meta($provider_id, 'be_provider_appointment', $appointment_id);
					$guest_email = !empty($formFields[1]['value']) ? $formFields[1]['value'] : '';
					be_send_email( $appointment_id, $guest_email);
				}
			}
		} else if ( 'custom' === $type ) {
			$service = get_post_meta($service_id, 'be_service_weeks_timing', true);
			if ( !empty($request['metadata']['be_custom_slots_data']) ) {
				$date_data = $request['metadata']['be_custom_slots_data'];
				$day = !empty($date_data['date']['dates']) ? reset($date_data['date']['dates']) : '';
				$day = ($day < 10) ? '0' . $day : $day;
				$month = !empty($date_data['date']['month']) ? $date_data['date']['month'] : '';
				$month = ($month < 10) ? '0' . $month : $month;
				$year = !empty($date_data['date']['year']) ? $date_data['date']['year'] : '';
				$date_string = $year . "-" . $month . "-" . $day;
				if ( !empty($date_data['slotsData']) ) {
					foreach ( $date_data['slotsData'] as $slot ) {
						$quantity = !empty($slot['quantity']) ? $slot['quantity'] : '';
						$index = !empty($slot['timingIndex']) ? $slot['timingIndex'] : 0;
						$weekday = strtolower(date('D', strtotime($date_string)));
						$price = !empty($service[$weekday]['price'][$index]) ? $service[$weekday]['price'][$index] : '';
						$from = !empty($service[$weekday]['from'][$index]) ? $service[$weekday]['from'][$index] : '';
						$to = !empty($service[$weekday]['to'][$index]) ? $service[$weekday]['to'][$index] : '';
						$appointment_id = wp_insert_post(array('post_type' => 'be_appointments', 'post_status' => 'publish', 'post_title' => $title));
						update_post_meta($appointment_id, 'be_appointment_booking_date', sanitize_text_field($date_string));
						update_post_meta($appointment_id, 'be_appointment_booking_date_slot_from_time', sanitize_text_field($from));
						update_post_meta($appointment_id, 'be_appointment_booking_date_slot_to_time', sanitize_text_field($to));
						update_post_meta($appointment_id, 'be_appointment_price', sanitize_text_field($price));
						update_post_meta($appointment_id, 'be_appointment_booking_quantity', sanitize_text_field($quantity));
						update_post_meta($appointment_id, 'be_appointment_user', $current_user_id);
						if ( 'no' == $auto_complete_appointment || empty($auto_complete_appointment) ) {
							update_post_meta($appointment_id, 'be_appointment_status', 'processing');
						} else if ( 'yes' == $auto_complete_appointment ) {
							update_post_meta($appointment_id, 'be_appointment_status', 'completed');
						}
						update_post_meta($appointment_id, 'be_appointment_timing_type', sanitize_text_field($type));
						update_post_meta($appointment_id, 'be_appointment_service_id', sanitize_text_field($service_id));
						update_post_meta($appointment_id, 'be_appointment_provider_id', sanitize_text_field($provider_id));
						update_post_meta($appointment_id, 'be_form_data', $formFields);
						update_post_meta($provider_id, 'be_provider_appointment', $appointment_id);
						$guest_email = !empty($formFields[1]['value']) ? $formFields[1]['value'] : '';
						be_send_email( $appointment_id, $guest_email);
					}
				}
			}
		} else if ( 'interval' == $type ) {
			$date_data = $request['metadata']['be_interval_slots_data'];
			$day = !empty($date_data['date']['dates']) ? reset($date_data['date']['dates']) : '';
			$day = ($day < 10) ? '0' . $day : $day;
			$month = !empty($date_data['date']['month']) ? $date_data['date']['month'] : '';
			$month = ($month < 10) ? '0' . $month : $month;
			$year = !empty($date_data['date']['year']) ? $date_data['date']['year'] : '';
			$date_string = $year . "-" . $month . "-" . $day;
			if ( !empty($date_data['slotsData']) ) {
				foreach ( $date_data['slotsData'] as $slot ) {
					$quantity = !empty($slot['quantity']) ? $slot['quantity'] : '';
					$weekday = strtolower(date('D', strtotime($date_string)));
					$from = !empty($slot['from']) ? $slot['from'] : '';
					$to = !empty($slot['to']) ? $slot['to'] : '';
					$appointment_id = wp_insert_post(array('post_type' => 'be_appointments', 'post_status' => 'publish', 'post_title' => $title));
					update_post_meta($appointment_id, 'be_appointment_booking_date', sanitize_text_field($date_string));
					update_post_meta($appointment_id, 'be_appointment_booking_date_slot_from_time', sanitize_text_field($from));
					update_post_meta($appointment_id, 'be_appointment_booking_date_slot_to_time', sanitize_text_field($to));
					update_post_meta($appointment_id, 'be_appointment_price', sanitize_text_field($price));
					update_post_meta($appointment_id, 'be_appointment_booking_quantity', sanitize_text_field($quantity));
					update_post_meta($appointment_id, 'be_appointment_user', $current_user_id);
					if ( 'no' == $auto_complete_appointment || empty($auto_complete_appointment) ) {
						update_post_meta($appointment_id, 'be_appointment_status', 'processing');
					} else if ( 'yes' == $auto_complete_appointment ) {
						update_post_meta($appointment_id, 'be_appointment_status', 'completed');
					}
					update_post_meta($appointment_id, 'be_appointment_timing_type', sanitize_text_field($type));
					update_post_meta($appointment_id, 'be_appointment_service_id', sanitize_text_field($service_id));
					update_post_meta($appointment_id, 'be_appointment_provider_id', sanitize_text_field($provider_id));
					update_post_meta($appointment_id, 'be_form_data', $formFields);
					update_post_meta($provider_id, 'be_provider_appointment', $appointment_id);
					$guest_email = !empty($formFields[1]['value']) ? $formFields[1]['value'] : '';
					be_send_email( $appointment_id, $guest_email);
				}
			}
		}
		return $appointment_id;
    }

    // Capacity check
    public static function check_capacity(\WP_REST_Request $request) {
        global $wpdb;
        $date = !empty($request['metadata']['date']) ? $request['metadata']['date'] : '';
		$start_time = !empty($request['metadata']['start_time']) ? $request['metadata']['start_time'] : '';
		$end_time = !empty($request['metadata']['end_time']) ? $request['metadata']['end_time'] : '';
		$type = $request['metadata']['type'];
		if ( 'date' == $type ) {
			return $wpdb->get_var(
			$wpdb->prepare("
				SELECT SUM(woim.meta_value)
				FROM {$wpdb->prefix}posts as p
				INNER JOIN {$wpdb->prefix}postmeta as woi ON p.ID = woi.post_id
				INNER JOIN {$wpdb->prefix}postmeta as woim ON woi.post_id = woim.post_id
				INNER JOIN {$wpdb->prefix}postmeta as booking ON woi.post_id = booking.post_id
				WHERE p.post_type='be_appointments'
				AND p.post_status='publish'
				AND woi.meta_key='be_appointment_booking_date'
				AND woi.meta_value='$date'
				AND woim.meta_key='be_appointment_booking_quantity'
				AND booking.meta_key='be_appointment_status'
				AND booking.meta_value!='cancelled'
			"));
		} else if ( 'custom' == $type || 'interval' == $type ) {
			return $wpdb->get_var($wpdb->prepare("
				SELECT SUM(booking3.meta_value)
				FROM {$wpdb->prefix}posts as p
				INNER JOIN {$wpdb->prefix}postmeta as booking ON p.ID = booking.post_id
				INNER JOIN {$wpdb->prefix}postmeta as booking1 ON booking.post_id = booking1.post_id
				INNER JOIN {$wpdb->prefix}postmeta as booking2 ON booking.post_id = booking2.post_id
				INNER JOIN {$wpdb->prefix}postmeta as booking3 ON booking.post_id = booking3.post_id
				INNER JOIN {$wpdb->prefix}postmeta as booking4 ON booking.post_id = booking4.post_id
				WHERE p.post_type='be_appointments'
				AND p.post_status='publish'
				AND booking.meta_key='be_appointment_booking_date'
				AND booking.meta_value='$date'
				AND booking1.meta_key='be_appointment_booking_date_slot_from_time'
				AND booking1.meta_value='$start_time'
				AND booking2.meta_key='be_appointment_booking_date_slot_to_time'
				AND booking2.meta_value='$end_time'
				AND booking3.meta_key='be_appointment_booking_quantity'
				AND booking4.meta_key='be_appointment_status'
				AND booking4.meta_value!='cancelled'
			"));
		}
		return;
    }
    public static function fields_configuration( $post_arr ) {
        	return get_post_meta( $post_arr['id'], 'wpb_fields_configs', true);
    }
}