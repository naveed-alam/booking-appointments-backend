<?php
defined( 'ABSPATH' ) || exit;
if ( !class_exists( 'WPB_Common' ) ) {
    class WPB_Common {
        public function __construct() {
            add_action( 'init', array( __CLASS__, 'wpb_cross_browser_script' ) );

            add_action('wp_ajax_wpb_get_all_services', array(__CLASS__, 'wpb_get_all_services'));
            add_action('wp_ajax_nopriv_wpb_get_all_services', array(__CLASS__, 'wpb_get_all_services'));
            
            add_action('wp_ajax_get_providers', array(__CLASS__, 'get_providers'));
            add_action('wp_ajax_nopriv_get_providers', array(__CLASS__, 'get_providers'));
            
            add_action('wp_ajax_get_capacity', array(__CLASS__, 'get_capacity'));
            add_action('wp_ajax_nopriv_get_capacity', array(__CLASS__, 'get_capacity'));
            
            add_action('wp_ajax_upload_files', array(__CLASS__, 'upload_files'));
            add_action('wp_ajax_nopriv_upload_files', array(__CLASS__, 'upload_files'));
            
            add_action('wp_ajax_submit_appointment', array(__CLASS__, 'submit_appointment'));
            add_action('wp_ajax_nopriv_submit_appointment', array(__CLASS__, 'submit_appointment'));
            
            add_action('wp_ajax_wpb_get_form_fields', array(__CLASS__, 'wpb_get_form_fields'));
            add_action('wp_ajax_nopriv_wpb_get_form_fields', array(__CLASS__, 'wpb_get_form_fields'));
            
            add_filter( 'upload_mimes', array( __CLASS__, 'wpb_allowed_file_uploads'));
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
            // check_ajax_referer( 'booking-nonce', 'nonce' );
            $query = new WP_Query(array(
                'post_type'              => 'be_services',
                'post_status'            => 'publish',
                'posts_per_page'         => -1,
                'no_found_rows'          => true,
                'update_post_meta_cache' => false,
                'update_post_term_cache' => false,
            ));
            $data = array();
            if ( $query->have_posts() ) {
                while ( $query->have_posts() ) {
		            $query->the_post();
                    $id     = get_the_ID();
                    $meta   = get_post_meta( $id );
                    $data[] = array(
                        'id'        => $id,
                        'title'     => get_the_title(),
                        'metadata'  => array(
                            'services_appointment_time_types' => $meta['be_services_appointment_time_types'][0] ?? '',
                			'interval_duration'               => $meta['be_interval_duration'][0] ?? '',
                			'interval_cleanup'                => $meta['be_interval_cleanup'][0] ?? '',
                			'interval_max_capacity'           => $meta['be_interval_max_capacity'][0] ?? '',
                			'show_time_range'                 => $meta['be_show_time_range'][0] ?? '',
                			'multiple_booking'                => $meta['be_multiple_booking'][0] ?? '',
                			'service_price'                   => $meta['be_service_price'][0] ?? '',
                			'timing_format'                   => $meta['be_timing_format'][0] ?? '',
                			'service_weeks_timing'            => $meta['be_service_weeks_timing'][0] ?? '',
                        )
                    );
                }
                wp_reset_postdata();
            }
            wp_send_json_success($data);
        }
        public static function get_providers() {
            // check_ajax_referer( 'booking-nonce', 'nonce' );
            if ( empty($_POST['service_id']) ) {
                wp_send_json_error(array('message' => esc_html__('no service found', 'wpb-booking-appointment')));
            }
            $service_id = sanitize_text_field($_POST['service_id']);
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
            wp_send_json_success($data);
        }
        public static function get_capacity() {
            // check_ajax_referer( 'booking-nonce', 'nonce' );
            global $wpdb;
            $date       = sanitize_text_field( $_POST['date'] ?? '');
    		$start_time = sanitize_text_field( $_POST['start_time'] ?? '' );
    		$end_time   = sanitize_text_field( $_POST['end_time'] ?? '' );
    		$type       = sanitize_text_field( $_POST['type'] ?? '' );
    		$capacity   = 0;
    		if ( 'date' === $type ) {
    		    $capacity = $wpdb->get_var(
                    $wpdb->prepare("
                        SELECT SUM(CAST(qty.meta_value AS UNSIGNED))
                        FROM {$wpdb->posts} p
                        INNER JOIN {$wpdb->postmeta} d 
                            ON p.ID = d.post_id 
                           AND d.meta_key = 'be_appointment_booking_date'
                        INNER JOIN {$wpdb->postmeta} qty 
                            ON p.ID = qty.post_id 
                           AND qty.meta_key = 'be_appointment_booking_quantity'
                        INNER JOIN {$wpdb->postmeta} st 
                            ON p.ID = st.post_id 
                           AND st.meta_key = 'be_appointment_status'
                        WHERE p.post_type = 'be_appointments'
                          AND p.post_status = 'publish'
                          AND d.meta_value = %s
                          AND st.meta_value != 'cancelled'",
                        $date
                    )
                );
    		} else if ( 'custom' == $type || 'interval' == $type ) {
    		    $capacity = $wpdb->get_var(
                    $wpdb->prepare("
                        SELECT SUM(CAST(qty.meta_value AS UNSIGNED))
                        FROM {$wpdb->posts} p
                        INNER JOIN {$wpdb->postmeta} d 
                            ON p.ID = d.post_id 
                           AND d.meta_key = 'be_appointment_booking_date'
                        INNER JOIN {$wpdb->postmeta} f 
                            ON p.ID = f.post_id 
                           AND f.meta_key = 'be_appointment_booking_date_slot_from_time'
                        INNER JOIN {$wpdb->postmeta} t 
                            ON p.ID = t.post_id 
                           AND t.meta_key = 'be_appointment_booking_date_slot_to_time'
                        INNER JOIN {$wpdb->postmeta} qty 
                            ON p.ID = qty.post_id 
                           AND qty.meta_key = 'be_appointment_booking_quantity'
                        INNER JOIN {$wpdb->postmeta} st 
                            ON p.ID = st.post_id 
                           AND st.meta_key = 'be_appointment_status'
                        WHERE p.post_type = 'be_appointments'
                          AND p.post_status = 'publish'
                          AND d.meta_value = %s
                          AND f.meta_value = %s
                          AND t.meta_value = %s
                          AND st.meta_value != 'cancelled'",
                        $date,
                        $start_time,
                        $end_time
                    )
                );
    		}
            $capacity = !empty($capacity) ? $capacity : 0;
    		wp_send_json_success($capacity);
        }
        public static function upload_files() {
            // check_ajax_referer( 'booking-nonce', 'nonce' );
            if (!function_exists('wp_handle_upload')) {
                require_once ABSPATH . 'wp-admin/includes/file.php';
                require_once ABSPATH . 'wp-admin/includes/image.php';
                require_once ABSPATH . 'wp-admin/includes/media.php';
            }
            $obj = media_handle_upload('file', 1);
            wp_send_json_success( $obj );
        }
        public static function submit_appointment() {
            // check_ajax_referer( 'booking-nonce', 'nonce' );
            if ( empty($_POST['service_id']) || empty($_POST['provider_id']) ) {
                wp_send_json_error(array('message' => 'No service or provider selected'));
            }
            $title        = sprintf('%s - %s', esc_html__('Appointment', 'book-easy'), date('Y-m-d h:i a'));
    		$service_id   = sanitize_text_field( $_POST['service_id'] ?? '' );
    		$provider_id  = sanitize_text_field( $_POST['provider_id'] ?? '' );
    		$type         = get_post_meta($service_id, 'be_services_appointment_time_types', true);
    		$formFields   = wp_unslash($_POST['form_fields'] ?? '');
    		
    		$formFields   = json_decode($formFields, true);
    		$all_settings = get_option('be_general_settings');
    		$price        = get_post_meta($service_id, 'be_service_price', true);
    		$auto_complete_appointment = !empty($all_settings['be_autocomplete_appointments']) ? $all_settings['be_autocomplete_appointments'] : '';
    		$current_user_id = sanitize_text_field( $_POST['current_user'] ?? '' );
    		if ( 'date' === $type ) {
    		    $booking_slot = wp_unslash($_POST['booking_slots'] ?? '');
    		    $booking_slot = json_decode($booking_slot, true);
    			if ( !empty($booking_slot['dates']) ) {
    				$month = !empty($booking_slot['month']) ? $booking_slot['month'] : '';
    				$month = ($month < 10) ? '0' . $month : $month;
    				$year = !empty($booking_slot['year']) ? $booking_slot['year'] : '';
    				foreach ( $booking_slot['dates'] as $key => $date_data ) {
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
    				// 	be_send_email( $appointment_id, $guest_email);
    				}
    				$guest_email = !empty($formFields[1]['value']) ? $formFields[1]['value'] : '';
    				if ( $appointment_id && $guest_email ) {
                        be_send_email( $appointment_id, $guest_email );
                    }
    			}
    		} else{
				self::wpb_process_appointment_submission( $date_data, $service_id, $provider_id, $current_user_id, $formFields, $title, $auto_complete_appointment );
    		}
    		wp_send_json_success();
        }
        public static function wpb_process_appointment_submission( $date_data, $service_id, $provider_id, $current_user_id, $formFields, $title, $auto_complete_appointment ) {
            $date_data = wp_unslash($_POST['slots_data'] ?? '');
    		$date_data = json_decode($date_data, true);
            $day = !empty($date_data['date']['dates']) ? reset($date_data['date']['dates']) : '';
			$month = !empty($date_data['date']['month']) ? $date_data['date']['month'] : '';
			$month = ($month < 10) ? '0' . $month : $month;
			$year = !empty($date_data['date']['year']) ? $date_data['date']['year'] : '';
			$date_string = $year . "-" . $month . "-" . $day;
            $service = get_post_meta($service_id, 'be_service_weeks_timing', true);
            $type = get_post_meta($service_id, 'be_services_appointment_time_types', true);
            $price = get_post_meta($service_id, 'be_service_price', true);
    		if ( !empty($date_data['slotsData']) ) {
        		foreach ( $date_data['slotsData'] as $slot ) {
        		    $quantity = !empty($slot['quantity']) ? $slot['quantity'] : '';
    		        $weekday = strtolower(date('D', strtotime($date_string)));
        		    if ( 'custom' === $type ) {
    		            $index = !empty($slot['timingIndex']) ? $slot['timingIndex'] : 0;
						$price = !empty($service[$weekday]['price'][$index]) ? $service[$weekday]['price'][$index] : '';
						$from = !empty($service[$weekday]['from'][$index]) ? $service[$weekday]['from'][$index] : '';
						$to = !empty($service[$weekday]['to'][$index]) ? $service[$weekday]['to'][$index] : '';
    		        } else if ( 'interval' === $type ) {
        		        $from = !empty($slot['from']) ? $slot['from'] : '';
        				$to = !empty($slot['to']) ? $slot['to'] : '';
        		    }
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
        			be_send_email( $appointment_id, $guest_email);
        		}
        		$guest_email = !empty($formFields[1]['value']) ? $formFields[1]['value'] : '';
				if ( $appointment_id && $guest_email ) {
                    be_send_email( $appointment_id, $guest_email );
                }
    		}
        }
        public static function wpb_get_form_fields() {
            // check_ajax_referer( 'booking-nonce', 'nonce' );
            if ( empty( $_POST['form_id'] ) ) {
                wp_send_json_error();
            }
            $form_id = sanitize_text_field( $_POST['form_id'] );
            $fields = get_post_meta( $form_id, 'wpb_fields_configs', true);
            wp_send_json_success($fields);
        }
    }
    new WPB_Common();
}