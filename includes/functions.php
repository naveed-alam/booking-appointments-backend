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
if ( ! function_exists('be_currencies') ) {
	function be_currencies() {
		return array(
			'United Arab Emirates Dirham' => array('currency_name' =>'United Arab Emirates Dirham', 'currency_symbol' => 'د.إ'),
			'Australian Dollars' => array('currency_name' =>'Australian Dollars', 'currency_symbol' => '$'),
			'Brazilian Real' => array('currency_name' =>'Brazilian Real', 'currency_symbol' => 'R$'),
			'Bulgarian Lev' => array('currency_name' =>'Bulgarian Lev', 'currency_symbol' => 'лв.'),
			'Canadian Dollars' => array('currency_name' =>'Canadian Dollars', 'currency_symbol' => '$'),
			'Chilean Peso' => array('currency_name' =>'Chilean Peso', 'currency_symbol' => '$'),
			'Chinese Yuan' => array('currency_name' =>'Chinese Yuan', 'currency_symbol' => '¥'),
			'Czech Koruna' => array('currency_name' =>'Czech Koruna', 'currency_symbol' => 'Kč'),
			'Danish Krone' => array('currency_name' =>'Danish Krone', 'currency_symbol' => 'kr'),
			'Euros' => array('currency_name' =>'Euros', 'currency_symbol' => '€'),
			'Hong Kong Dollar' => array('currency_name' =>'Hong Kong Dollar', 'currency_symbol' => '$'),
			'Croatia kuna' => array('currency_name' =>'Croatia kuna', 'currency_symbol' => 'Kn'),
			'Hungarian Forint' => array('currency_name' =>'Hungarian Forint', 'currency_symbol' => 'Ft'),
			'Icelandic krona' => array('currency_name' =>'Icelandic krona', 'currency_symbol' => 'Kr.'),
			'Indonesia Rupiah' => array('currency_name' =>'Indonesia Rupiah', 'currency_symbol' => 'Rp'),
			'Indian Rupee' => array('currency_name' =>'Indian Rupee ', 'currency_symbol' => 'Rs.'),
			'Israeli Shekel' => array('currency_name' =>'Israeli Shekel', 'currency_symbol' => '₪'),
			'Japanese Yen' => array('currency_name' =>'Japanese Yen', 'currency_symbol' => '¥'),
			'South Korean Won' => array('currency_name' =>'South Korean Won', 'currency_symbol' => '₩'),
			'Malaysian Ringgits' => array('currency_name' =>'Malaysian Ringgits', 'currency_symbol' => 'RM'),
			'Mexican Peso' => array('currency_name' =>'Mexican Peso', 'currency_symbol' => '$'),
			'Nigerian Naira' => array('currency_name' =>'Nigerian Naira', 'currency_symbol' => '₦'),
			'Norwegian Krone' => array('currency_name' =>'Norwegian Krone', 'currency_symbol' => 'kr'),
			'New Zealand Dollar' => array('currency_name' =>'New Zealand Dollar', 'currency_symbol' => '$'),																	
			'Philippine Pesos' => array('currency_name' =>'Philippine Pesos', 'currency_symbol' => '₱'),
			'Pounds Sterling' => array('currency_name' =>'Pounds Sterling', 'currency_symbol' => '£'),
			'Romanian Leu' => array('currency_name' =>'Romanian Leu', 'currency_symbol' => 'lei'),
			'Russian Ruble' => array('currency_name' =>'Russian Ruble', 'currency_symbol' => 'руб.'),
			'Singapore Dollar' => array('currency_name' =>'Singapore Dollar', 'currency_symbol' => '$'),
			'South African rand' => array('currency_name' =>'South African rand ', 'currency_symbol' => 'R'),
			'Swedish Krona' => array('currency_name' =>'Swedish Krona', 'currency_symbol' => 'kr'),
			'Swiss Franc' => array('currency_name' =>'Swiss Franc', 'currency_symbol' => 'CHF'),
			'Taiwan New Dollars' => array('currency_name' =>'Bulgarian Lev', 'currency_symbol' => 'NT$'),
			'Thai Baht' => array('currency_name' =>'Thai Baht', 'currency_symbol' => '฿'),
			'Turkish Lira' => array('currency_name' =>'Turkish Lira', 'currency_symbol' => 'TL'),
			'US Dollars' => array('currency_name' =>'US Dollars', 'currency_symbol' => '$'),
			'Vietnamese Dong' => array('currency_name' =>'Vietnamese Dong', 'currency_symbol' => '₫')
		);
	}
}
if ( ! function_exists('be_appointment_meta_query') ) {
	function be_appointment_meta_query( $appointment_id ) {
		global $wpdb;
		$meta_rows = $wpdb->get_results(
			$wpdb->prepare("SELECT meta_key, meta_value FROM {$wpdb->prefix}appointments_meta WHERE ID = %d", $appointment_id), ARRAY_A
		);
		$meta = array();
		if ( ! empty( $meta_rows ) ) {
			foreach($meta_rows as $row) {
				$value   = $row['meta_value'];
				$decoded = json_decode($value, true);
				$meta[$row['meta_key']] = ($decoded !== null) ? $decoded : $value;
			}
		}
		return $meta;
	}
}
// if ( ! function_exists('be_send_email') ) {
// 	function be_send_email( $type, $appointment_id ) {
// 		$email_template_settings = get_option('be_email_display_all_settings');
// 		$client_email_settings   = get_option('be_all_email_settings');
// 		$provider_email_settings = get_option('be_all_providers_email_settings');
// 		$meta                    = be_appointment_meta_query( $appointment_id );
// 		$provider_id             = $meta['be_appointment_provider_id'];
// 		$date                    = $meta['be_appointment_booking_date'];
// 		$start_time              = $meta['be_appointment_booking_date_slot_from_time'];
// 		$end_time                = $meta['be_appointment_booking_date_slot_to_time'];
// 		$status                  = $meta['be_appointment_status'];
// 		$current_user_id         = $meta['be_appointment_user'];
// 		$time                    = sprintf('%s - %s', $start_time, $end_time);
// 		$current_user            = get_user_by('id', $current_user_id);
// 		$provider_user_id        = get_post_meta($provider_id, 'be_provider_user', true);
// 		$provider_user           = get_user_by('id', $provider_user_id);
// 		$client_status           = ! empty($client_email_settings["client_appointment_{$status}_email_enable"]) ? $client_email_settings["client_appointment_{$status}_email_enable"] : '';
// 		$client_subject          = ! empty($client_email_settings["client_appointment_{$status}_email_subject"]) ? $client_email_settings["client_appointment_{$status}_email_subject"] : '';
// 		$client_email_body       = ! empty($client_email_settings["client_appointment_{$status}_email_body"]) ? $client_email_settings["client_appointment_{$status}_email_body"] : '';
// 		$provider_status         = ! empty($provider_email_settings["provider_appointment_{$status}_email_enable"]) ? $provider_email_settings["provider_appointment_{$status}_email_enable"] : '';
// 		$provider_subject        = ! empty($provider_email_settings["provider_appointment_{$status}_email_subject"]) ? $provider_email_settings["provider_appointment_{$status}_email_subject"] : '';
// 		$provider_email_body     = ! empty($provider_email_settings["provider_appointment_{$status}_email_body"]) ? $provider_email_settings["provider_appointment_{$status}_email_body"] : '';
// 		$client_name             = ! empty($current_user->display_name) ? $current_user->display_name : '';
// 		$provider_user_name      = ! empty($provider_user->display_name) ? $provider_user->display_name : '';
// // 		headers
// 		$headers[]  = 'Content-Type: text/html; charset=UTF-8';
// 		$from_name  = ! empty($email_template_settings['be_set_email_from_name']) ? $email_template_settings['be_set_email_from_name'] : ''; 
// 		$from_email = ! empty($email_template_settings['be_set_from_email']) ? $email_template_settings['be_set_from_email'] : ''; 
// 		$headers[]  = sprintf('From:  %s  < %s >', $from_name, $from_email);
		
// 		if ( $client_status === 'yes' ) {
// 			$replacements = array(
// 				'{appointment_client}' => $client_name,
// 				'{appointment_status}' => $appointment_status,
// 				'{appointment_date}'   => $date,
// 				'{appointment_time}'   => $time,
// 			);
// 			$body_html = str_replace(array_keys($replacements), array_values($replacements), $client_email_body);
// 			$email = !empty($current_user->user_email) ? $current_user->user_email : '';
// 			$client_email_body = require WPB_DIR_PATH . 'templates/notifications/appointment.php';
// 			wp_mail($email, $client_subject, $client_email_body, $headers);
// 		}
// 		if ( $provider_status === 'yes' ) {
// 			$provider_replacements = array(
// 				'{appointment_provider}' => $provider_user_name,
// 				'{appointment_status}'   => $appointment_status,
// 				'{appointment_link}'     => get_edit_post_link($appointment_id),
// 				'{appointment_date}'     => $date,
// 				'{appointment_time}'     => $time,
// 			);
// 			$body_html = str_replace(array_keys($provider_replacements), array_values($provider_replacements), $provider_email_body);
// 			$provider_email_body = require WPB_DIR_PATH . 'templates/notifications/appointment.php';
// 			wp_mail($provider_user->user_email, $provider_subject, $provider_email_body, $headers);
// 		}
// 	}
// }
function be_appointment_notifications( $type, $appointment_id ) {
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
// mysql queries
if ( ! function_exists( 'create_appointments_table' ) ) {
	function create_appointments_table() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();
		$prefix = $wpdb->prefix;
		require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
		$sql = "CREATE TABLE {$prefix}appointments (
				ID BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				name VARCHAR(100),
				email VARCHAR(100),
				user_id BIGINT(20),
				status VARCHAR(50),
				appointment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (ID)
			) $charset_collate;";
		dbDelta( $sql );
		$sql = "CREATE TABLE {$prefix}appointments_meta (
				meta_id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				ID BIGINT(20) UNSIGNED NOT NULL,
				meta_key VARCHAR(255),
				meta_value LONGTEXT,
				PRIMARY KEY (meta_id),
				KEY ID (ID),
				KEY meta_key (meta_key)
			) $charset_collate;";
		dbDelta( $sql );
	}
}
if ( ! function_exists( 'get_dates_capacity' ) ) {
	function get_dates_capacity( $date ) {
		global $wpdb;
		$capacity = $wpdb->get_var(
			$wpdb->prepare("
				SELECT COUNT(*)
				FROM {$wpdb->prefix}appointments p
				INNER JOIN {$wpdb->prefix}appointments_meta d 
					ON p.ID = d.ID 
					AND d.meta_key = 'be_appointment_booking_date'
				INNER JOIN {$wpdb->prefix}appointments_meta tt
					ON p.ID = tt.ID
					AND tt.meta_key = 'be_appointment_timing_type'
				WHERE p.status != 'cancelled'
				  AND d.meta_value = %s
				  AND tt.meta_value = 'date'
			", $date)
		);
		return $capacity;
	}
}
if ( ! function_exists( 'get_date_rows' ) ) { // return date slot rows.
	function get_date_rows( $date ) {
		global $wpdb;
		$rows = $wpdb->get_results(
			$wpdb->prepare("
				SELECT *
				FROM {$wpdb->prefix}appointments p
				INNER JOIN {$wpdb->prefix}appointments_meta d 
					ON p.ID = d.ID 
					AND d.meta_key = 'be_appointment_booking_date'
				INNER JOIN {$wpdb->prefix}appointments_meta tt
					ON p.ID = tt.ID
					AND tt.meta_key = 'be_appointment_timing_type'
				WHERE p.status != 'cancelled'
				  AND d.meta_value = %s
				  AND tt.meta_value = 'date'
			", $date)
		);
		return $rows;
	}
}
if ( ! function_exists( 'get_time_slots_capacity' ) ) {
	function get_time_slots_capacity( $year, $month, $date, $start_time, $end_time ) {
		$dateString = sprintf('%04d-%02d-%02d', $year, $month, $date);
		global $wpdb;
		$capacity = $wpdb->get_var(
			$wpdb->prepare("
				SELECT COUNT(*)
				FROM {$wpdb->prefix}appointments p
				INNER JOIN {$wpdb->prefix}appointments_meta d 
					ON p.ID = d.ID 
					AND d.meta_key = 'be_appointment_booking_date'
				INNER JOIN {$wpdb->prefix}appointments_meta f 
					ON p.ID = f.ID 
					AND f.meta_key = 'be_appointment_booking_date_slot_from_time'
				INNER JOIN {$wpdb->prefix}appointments_meta t 
					ON p.ID = t.ID 
					AND t.meta_key = 'be_appointment_booking_date_slot_to_time'
				WHERE p.status != 'cancelled'
				  AND d.meta_value = %s
				  AND f.meta_value = %s
				  AND t.meta_value = %s
			", $dateString, $start_time, $end_time)
		);
		$capacity = !empty($capacity) ? $capacity : 0;
		return $capacity;
	}
}
if ( ! function_exists( 'get_time_slots_rows' ) ) {
	function get_time_slots_rows( $date, $start_time, $end_time ) { // return slot rows
// 		$dateString = sprintf('%04d-%02d-%02d', $year, $month, $date);
		global $wpdb;
		$rows = $wpdb->get_results(
			$wpdb->prepare("
				SELECT *
				FROM {$wpdb->prefix}appointments p
				INNER JOIN {$wpdb->prefix}appointments_meta d 
					ON p.ID = d.ID 
					AND d.meta_key = 'be_appointment_booking_date'
				INNER JOIN {$wpdb->prefix}appointments_meta f 
					ON p.ID = f.ID 
					AND f.meta_key = 'be_appointment_booking_date_slot_from_time'
				INNER JOIN {$wpdb->prefix}appointments_meta t 
					ON p.ID = t.ID 
					AND t.meta_key = 'be_appointment_booking_date_slot_to_time'
				WHERE p.status != 'cancelled'
				  AND d.meta_value = %s
				  AND f.meta_value = %s
				  AND t.meta_value = %s
			", $date, $start_time, $end_time)
		);
		return $rows;
	}
}
if ( ! function_exists( 'be_add_appointment' ) ) {
	function be_add_appointment( $customer_id ) {
		$name  = esc_html__( 'guest', 'book-easy' );
		$email = esc_html__( 'guest', 'book-easy' );
		if ( ! empty( $customer_id ) ) {
			$customer = get_user_by( 'id', $customer_id );
			$name     = $customer->display_name;
			$email    = $customer->user_email;
		}
		global $wpdb;
		$all_settings = get_option( 'be_general_settings' );
		$wpdb->insert(
			"{$wpdb->prefix}appointments",
			array(
				'name'    => $name,
				'email'   => $email,
				'user_id' => $customer_id,
				'status'  => $all_settings['be_autocomplete_appointments'] ?? 'pending'
			),
			array('%s', '%s')
		);
		return $wpdb->insert_id;
	}
}
if ( ! function_exists( 'be_add_appointment_meta' ) ) {
	function be_add_appointment_meta( $appointment_id, $service_id, $provider_id, $date_string, $price, $formFields, $meeting_link, $week, $timezone, $meta_data = array() ) {
		global $wpdb;
		$type      = get_post_meta( $service_id, 'be_services_appointment_time_types', true );
		$meta_data = array_merge( $meta_data, array(
			'be_appointment_service_id'   => $service_id,
			'be_appointment_provider_id'  => $provider_id,
			'be_appointment_timing_type'  => $type,
			'be_appointment_price'        => $price,
			'be_form_data'                => $formFields,
			'be_appointment_booking_date' => $date_string,
			'be_appointment_booking_week' => $week,
			'be_appointment_booking_timezone' => $timezone,
			'be_meeting_link'             => $meeting_link
		) );
		foreach( $meta_data as $key => $value ) {
			$wpdb->insert(
				"{$wpdb->prefix}appointments_meta",
				array(
					'ID'         => $appointment_id,
					'meta_key'   => $key,
					'meta_value' =>  $value,
				),
				array('%d', '%s', '%s')
			);
		}
	}
}
if ( ! function_exists( 'be_delete_appointment_record' ) ) {
	function be_delete_appointment_record( $id ) {
		global $wpdb;
		$deleted = $wpdb->delete("{$wpdb->prefix}appointments", ['ID' => $id]);
		if ($deleted !== false ) {
			$wpdb->delete( "{$wpdb->prefix}appointments_meta", array('ID' => $id ) );
			return true;;
		}
		return false;
	}
}
if ( ! function_exists( 'be_get_single_appointment' ) ) {
	function be_get_single_appointment( $id ) {
		global $wpdb;
		return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}appointments WHERE ID = %d", $id), ARRAY_A );
	}
}
if ( ! function_exists( 'be_count_appointments' ) ) {
	function be_count_appointments( $user_id, $status ) {
		global $wpdb;
		return $wpdb->get_var( $wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}appointments WHERE status = %s AND user_id = %d", $status, $user_id));
	}
}
function update_all_rows_with_link($appointment_ids, $meeting_link) {
    global $wpdb;
    if ( empty( $appointment_ids ) ) return;
    foreach ($appointment_ids as $id) {
        $exists = $wpdb->get_var($wpdb->prepare("
            SELECT meta_id FROM {$wpdb->prefix}appointments_meta
            WHERE ID = %d AND meta_key = 'be_meeting_link'
        ", $id));
        if ($exists) {
            $wpdb->update(
                $meta_table,
                array( 'meta_value' => $meeting_link ),
                array( 'meta_id' => $exists )
            );
        }
    }
}
// meeting link
if ( ! function_exists( 'be_handle_date_meeting_link' ) ) {
	function be_handle_date_meeting_link( $data ) {
		$service_id = $data['service_id'] ?? '';
		$max_booking = get_post_meta( $service_id, 'be_interval_max_capacity', true );
		$max_booking = ! empty( $max_booking ) ? $max_booking : 1;
		$provider = $data['meeting_provider'];
// 		for one-on-one meeting
		if ( $max_booking === 1 ) {
			return $provider->create_meeting( $data );
		}
// 		for group meeting
		$date_string = $data['date'] ?? '';
		$similar_date_rows = get_date_rows( $date_string );
		$meeting_link = null;
		$appointment_ids = array();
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
if ( ! function_exists( 'be_handle_time_slots_meeting_link' ) ) {
	function be_handle_time_slots_meeting_link( $data ) {
		$max_booking = $data['max_booking'];
		$max_booking = ! empty( $max_booking ) ? $max_booking : 1;
		$provider = $data['meeting_provider'];
// 		for one-on-one meeting
		if ( $max_booking === 1 ) {
			return $provider->create_meeting( $data );
		}
// 		for group meeting
		$date_string = $data['date'] ?? '';
		$from        = $data['from'] ?? '';
		$to          = $data['to'] ?? '';
		$CTfrom        = $data['ctfrom'] ?? ''; // timezone conversion time.
		$CTto          = $data['ctto'] ?? ''; // timezone conversion time.
		$similar_date_rows = get_time_slots_rows( $date_string, $from, $to ); // use either CTfrom or from
		$meeting_link = null;
		$appointment_ids = array();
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

function be_update_meta( $table, $id, $key, $value ) {
	global $wpdb;
	$exists = $wpdb->get_var( $wpdb->prepare("SELECT meta_id FROM {$table} WHERE ID = %d AND meta_key = %s", $id, $key));
	if ($exists) {
		$wpdb->update( $table, array( 'meta_value' => $value ),
			array( 'ID' => $id, 'meta_key' => $key ),
			array( '%s' ),
			array( '%d', '%s' )
		);
	} else {
		$wpdb->insert( $table, array( 'ID' => $id, 'meta_key' => $key, 'meta_value' => $value ), array( '%d', '%s', '%s' ) );
	}
}