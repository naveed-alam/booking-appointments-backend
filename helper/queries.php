<?php
defined( 'ABSPATH' ) || exit;
if ( ! function_exists('wpmajesty_appointment_meta_query') ) {
	function wpmajesty_appointment_meta_query( $appointment_id ) {
		global $wpdb;
		$meta_rows = $wpdb->get_results(
			$wpdb->prepare("SELECT meta_key, meta_value FROM {$wpdb->prefix}wpmajesty_appointments_meta WHERE ID = %d", $appointment_id), ARRAY_A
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

if ( ! function_exists( 'wpmajesty_create_appointments_table' ) ) {
	function wpmajesty_create_appointments_table() {
		global $wpdb;
		$charset_collate = $wpdb->get_charset_collate();
		$prefix = $wpdb->prefix;
		require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
		$sql = "CREATE TABLE {$prefix}wpmajesty_appointments (
				ID BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
				name VARCHAR(100),
				email VARCHAR(100),
				user_id BIGINT(20),
				appointment_status VARCHAR(50),
				appointment_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
				PRIMARY KEY (ID)
			) $charset_collate;";
		dbDelta( $sql );
		$sql = "CREATE TABLE {$prefix}wpmajesty_appointments_meta (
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
if ( ! function_exists( 'wpmajesty_get_dates_capacity' ) ) {
	function wpmajesty_get_dates_capacity( $date ) {
		global $wpdb;
		$capacity = $wpdb->get_var(
			$wpdb->prepare("
				SELECT COUNT(*)
				FROM {$wpdb->prefix}wpmajesty_appointments p
				INNER JOIN {$wpdb->prefix}wpmajesty_appointments_meta d 
					ON p.ID = d.ID 
					AND d.meta_key = 'wpmajesty_appointment_booking_date'
				INNER JOIN {$wpdb->prefix}wpmajesty_appointments_meta tt
					ON p.ID = tt.ID
					AND tt.meta_key = 'wpmajesty_appointment_timing_type'
				WHERE p.status != 'cancelled'
				  AND d.meta_value = %s
				  AND tt.meta_value = 'date'
			", $date)
		);
		return $capacity;
	}
}
if ( ! function_exists( 'wpmajesty_get_date_rows' ) ) { // return date slot rows.
	function wpmajesty_get_date_rows( $date ) {
		global $wpdb;
		$rows = $wpdb->get_results(
			$wpdb->prepare("
				SELECT *
				FROM {$wpdb->prefix}wpmajesty_appointments p
				INNER JOIN {$wpdb->prefix}wpmajesty_appointments_meta d 
					ON p.ID = d.ID 
					AND d.meta_key = 'wpmajesty_appointment_booking_date'
				INNER JOIN {$wpdb->prefix}wpmajesty_appointments_meta tt
					ON p.ID = tt.ID
					AND tt.meta_key = 'wpmajesty_appointment_timing_type'
				WHERE p.status != 'cancelled'
				  AND d.meta_value = %s
				  AND tt.meta_value = 'date'
			", $date)
		);
		return $rows;
	}
}
if ( ! function_exists( 'wpmajesty_get_time_slots_capacity' ) ) {
	function wpmajesty_get_time_slots_capacity( $year, $month, $date, $start_time, $end_time ) {
		$dateString = sprintf('%04d-%02d-%02d', $year, $month, $date);
		global $wpdb;
		$capacity = $wpdb->get_var(
			$wpdb->prepare("
				SELECT COUNT(*)
				FROM {$wpdb->prefix}wpmajesty_appointments p
				WHERE p.status != 'cancelled'

				AND EXISTS (
					SELECT 1
					FROM {$wpdb->prefix}wpmajesty_appointments_meta d
					WHERE d.ID = p.ID
					AND d.meta_key = 'wpmajesty_appointment_booking_date'
					AND d.meta_value = %s
				)

				AND EXISTS (
					SELECT 1
					FROM {$wpdb->prefix}wpmajesty_appointments_meta f
					WHERE f.ID = p.ID
					AND f.meta_key = 'wpmajesty_appointment_booking_date_slot_from_time'
					AND f.meta_value = %s
				)

				AND EXISTS (
					SELECT 1
					FROM {$wpdb->prefix}wpmajesty_appointments_meta t
					WHERE t.ID = p.ID
					AND t.meta_key = 'wpmajesty_appointment_booking_date_slot_to_time'
					AND t.meta_value = %s
				)
			",
			$dateString,
			$start_time,
			$end_time
		));
		$capacity = !empty($capacity) ? $capacity : 0;
		return $capacity;
	}
}
if ( ! function_exists( 'wpmajesty_get_time_slots_rows' ) ) {
	function wpmajesty_get_time_slots_rows( $date, $start_time, $end_time ) { // return slot rows
		global $wpdb;
		$rows = $wpdb->get_results(
			$wpdb->prepare("
				SELECT *
				FROM {$wpdb->prefix}wpmajesty_appointments p
				INNER JOIN {$wpdb->prefix}wpmajesty_appointments_meta d 
					ON p.ID = d.ID 
					AND d.meta_key = 'wpmajesty_appointment_booking_date'
				INNER JOIN {$wpdb->prefix}wpmajesty_appointments_meta f 
					ON p.ID = f.ID 
					AND f.meta_key = 'wpmajesty_appointment_booking_date_slot_from_time'
				INNER JOIN {$wpdb->prefix}wpmajesty_appointments_meta t 
					ON p.ID = t.ID 
					AND t.meta_key = 'wpmajesty_appointment_booking_date_slot_to_time'
				WHERE p.status != 'cancelled'
				  AND d.meta_value = %s
				  AND f.meta_value = %s
				  AND t.meta_value = %s
			", $date, $start_time, $end_time)
		);
		return $rows;
	}
}
if ( ! function_exists( 'wpmajesty_add_appointment' ) ) {
	function wpmajesty_add_appointment( $customer_id ) {
// 		if ( in_array( $payment_method, array( 'cash', 'easypaisa', 'jazzcash', 'bank' ) ) ) {
// 			$status = 'pending';
// 		} else {
// 			$obj = WPMAJESTY_Payment_Manager::payments('stripe');
// 			$result = $obj->wpmajesty_stripe_capture_order($payment_order_id);
// 			if ($result['payment_status'] === 'paid') {
// 				$status = 'processing';
// 			} else {
// 				$status = 'pending';
// 			}
// 		}
		$status = 'pending';
		$name  = esc_html__( 'guest', 'booking-and-appointment' );
		$email = esc_html__( 'guest@gmail.com', 'booking-and-appointment' );
		if ( ! empty( $customer_id ) ) {
			$customer = get_user_by( 'id', $customer_id );
			$name     = $customer->display_name;
			$email    = $customer->user_email;
		}
		global $wpdb;
		$wpdb->insert(
			"{$wpdb->prefix}wpmajesty_appointments",
			array(
				'name'    => $name,
				'email'   => $email,
				'user_id' => $customer_id,
				'appointment_status'  => $status
			),
			array('%s', '%s')
		);
		return $wpdb->insert_id;
	}
}
function wpmajesty_update_appointment_data( $data ) {
	global $wpdb;
	if ( ! empty( $data['wpmajesty_name'] ) ) {
		$args['name'] = sanitize_text_field( $data['wpmajesty_name'] );
	}
	if ( ! empty( $data['wpmajesty_email'] ) ) {
		$args['email'] = sanitize_text_field( $data['wpmajesty_email'] );
	}
	$args['appointment_status'] = sanitize_text_field( $data['appointment_status'] );
	$wpdb->update(
		"{$wpdb->prefix}wpmajesty_appointments",
		$args,
		array('ID' => $data['appointment_id'])
	);
	wpmajesty_update_meta( (int) $data['appointment_id'], 'appointment_status', $args['appointment_status'] ); // the admin screens read the status from meta.
}
function wpmajesty_update_meta( $id, $key, $value ) {
	global $wpdb;
	$table = "{$wpdb->prefix}wpmajesty_appointments_meta";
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
if ( ! function_exists( 'wpmajesty_delete_appointment_record' ) ) {
	function wpmajesty_delete_appointment_record( $id ) {
		global $wpdb;
		$deleted = $wpdb->delete("{$wpdb->prefix}wpmajesty_appointments", ['ID' => $id]);
		if ($deleted !== false ) {
			$wpdb->delete( "{$wpdb->prefix}wpmajesty_appointments_meta", array('ID' => $id ) );
			return true;;
		}
		return false;
	}
}
if ( ! function_exists( 'wpmajesty_get_single_appointment' ) ) {
	function wpmajesty_get_single_appointment( $id ) {
		global $wpdb;
		return $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}wpmajesty_appointments WHERE ID = %d", $id), ARRAY_A );
	}
}
if ( ! function_exists( 'wpmajesty_count_appointments' ) ) {
	function wpmajesty_count_appointments( $user_id, $status ) {
		global $wpdb;
		return $wpdb->get_var( $wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}wpmajesty_appointments WHERE  user_id = %d", $status, $user_id));
	}
}
function wpmajesty_update_all_rows_with_link($appointment_ids, $meeting_link) {
    global $wpdb;
    if ( empty( $appointment_ids ) ) return;
    $meta_table = "{$wpdb->prefix}wpmajesty_appointments_meta";
    foreach ($appointment_ids as $id) {
        $exists = $wpdb->get_var($wpdb->prepare("
            SELECT meta_id FROM {$wpdb->prefix}wpmajesty_appointments_meta
            WHERE ID = %d AND meta_key = 'wpmajesty_meeting_link'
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
function wpmajesty_get_all_appointments() {
	global $wpdb;
	$sql = "SELECT COUNT(*) FROM {$wpdb->prefix}wpmajesty_appointments";
	return $wpdb->get_var( $sql );
}