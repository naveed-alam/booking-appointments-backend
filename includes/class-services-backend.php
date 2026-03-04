<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if( !class_exists( 'BE_Booking_Services_Backend' ) ) {
 	class BE_Booking_Services_Backend {
 		public function __construct() {
            add_action( 'add_meta_boxes', array( __CLASS__, 'be_booking_meta_box') );
            add_filter( 'manage_be_services_posts_columns', array(__CLASS__, 'be_services_column'), 10, 1);
            add_filter( 'manage_be_services_posts_custom_column', array(__CLASS__, 'be_services_column_data'), 10, 2);
            add_action( 'save_post_be_services', array( __CLASS__, 'be_services_save_rules' ) );
         }
        public static function be_booking_meta_box() {
            add_meta_box( 'be-services-key', esc_html__('Services', 'book-easy'), array(__CLASS__, 'be_booking_service_fields'), 'be_services', 'normal', 'high' );
        }
        public static function be_services_column( $columns ) {
            unset($columns['date']);
            $columns['be_service_timing_type'] = esc_html__('Timing Type', 'book-easy');
            $columns['be_service_duration'] = esc_html__('Duration', 'book-easy');
            $columns['be_service_attendees'] = esc_html__('Capacity', 'book-easy');
            $columns['be_service_mult_booking'] = esc_html__('Multiple Booking', 'book-easy');
            $columns['be_service_price'] = sprintf('%s (%s)', esc_html__('Price', 'book-easy'), be_currency_format());
            $columns['date'] = esc_html__('Date', 'book-easy');
            return $columns;
        }
        public static function be_services_column_data( $column_name, $post_id ) {
            $type = get_post_meta($post_id, 'be_services_appointment_time_types', true);
            $duration = '-';
            $price = get_post_meta($post_id, 'be_service_price', true);
            $max_attendees = get_post_meta($post_id, 'be_interval_max_capacity', true);
            if ( 'interval' == $type ) {
                $duration = get_post_meta($post_id, 'be_interval_duration', true);
            } else if ( 'custom' == $type ) {
                $price = '';
                $max_attendees = '-';
            }
            $multi_booking = get_post_meta($post_id, 'be_multiple_booking', true);
            switch ($column_name) {
                case 'be_service_timing_type':
                    esc_html_e($type);
                    break;
                case 'be_service_duration':
                    esc_html_e($duration);
                break;
                case 'be_service_attendees':
                    esc_html_e($max_attendees);
                break;
                case 'be_service_mult_booking':
                    !empty($multi_booking) ? esc_html_e($multi_booking, 'book-easy') : esc_html_e('No', 'book-easy');
                break;
                case 'be_service_price':
                    !empty($price) ? esc_html_e(be_currency_format($price)) : '';
                break;
            }
        }
        public static function be_booking_service_fields( $post ) {
            wp_nonce_field('be_booking_services_nonce', 'be_booking_services_nonce');
            $post_id = $post->ID;
			?>
            <div id="be-services-key" class="panel">
                <table class="form-table">
                <tr>
                <?php $types = get_post_meta($post_id, 'be_services_appointment_time_types', true); ?>
                    <th><?php esc_html_e('Appointment Time Types', 'book-easy'); ?></th>
                    <td>
                        <label><input type="radio" name="be_services_appointment_time_types" id="be_services_appointment_time_types" value="interval" <?php checked('interval', $types); ?> /><?php esc_html_e('Interval', 'book-easy'); ?></label>
                        <label><input type="radio" name="be_services_appointment_time_types" id="be_services_appointment_time_types" value="custom" <?php checked('custom', $types); ?> /><?php esc_html_e('Custom', 'book-easy'); ?></label>
                        <label><input type="radio" name="be_services_appointment_time_types" id="be_services_appointment_time_types" value="date" <?php checked('date', $types); ?> /><?php esc_html_e('Date', 'book-easy'); ?></label>
                    </td>
                </tr>
                <tr class="be_services_weeks"><th><?php esc_html_e('Time Slots', 'book-easy'); ?></th></tr>
                <tr class="be_services_weeks">
                    <th><?php esc_html_e('Monday', 'book-easy'); ?></th>
                    <td>
                        <?php $mon_slot = get_post_meta($post_id, 'be_service_mon_slot', true);
                        $from_times = !empty($mon_slot['from']) ? $mon_slot['from'] : array('');
                        $to_times = !empty($mon_slot['to']) ? $mon_slot['to'] : array();
                        $capacities = !empty($mon_slot['capacity']) ? $mon_slot['capacity'] : array();
                        $prices = !empty($mon_slot['price']) ? $mon_slot['price'] : array(); ?>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                            <tr>
                                <th><?php esc_html_e('Starting Time', 'book-easy'); ?></th>
                                <th><?php esc_html_e('Ending Time', 'book-easy'); ?></th>
                                <th><?php esc_html_e('Capacity', 'book-easy'); ?></th>
                                <th><?php printf('%s (%s)', esc_html__('Price', 'book-easy'), be_currency_format()); ?></th>
                                <th><?php esc_html_e('Action', 'book-easy'); ?></th>
                            </tr>
                            <?php
                            foreach ( $from_times as $key => $from ) {
                                $to = !empty($to_times[$key]) ? $to_times[$key] : '';
                                $capacity = !empty($capacities[$key]) ? $capacities[$key] : '';
                                $price = !empty($prices[$key]) ? $prices[$key] : ''; ?>
                                <tr class="be_slot">
                                    <td><input type="time" name="be_mon_availability_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                    <td><input type="time" name="be_mon_availability_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                    <td><input type="number" name="be_mon_capacity[]" value="<?php echo esc_attr($capacity); ?>" /></td>
                                    <td><input type="number" name="be_mon_price[]" step="any" value="<?php echo esc_attr($price); ?>" /></td>
                                    <td>
                                        <span class="dashicons dashicons-trash be_remove_slot"></span>
                                        <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </td>
                </tr>
                <tr class="be_services_weeks">
                    <th><?php esc_html_e('Tuesday', 'book-easy'); ?></th>
                    <td>
                        <?php $tue_slot = get_post_meta($post_id, 'be_service_tue_slot', true);
                        $from_times = !empty($tue_slot['from']) ? $tue_slot['from'] : array('');
                        $to_times = !empty($tue_slot['to']) ? $tue_slot['to'] : array();
                        $capacities = !empty($tue_slot['capacity']) ? $tue_slot['capacity'] : array();
                        $prices = !empty($tue_slot['price']) ? $tue_slot['price'] : array(); ?>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                            <?php
                            foreach ( $from_times as $key => $from ) {
                                $to = !empty($to_times[$key]) ? $to_times[$key] : '';
                                $capacity = !empty($capacities[$key]) ? $capacities[$key] : '';
                                $price = !empty($prices[$key]) ? $prices[$key] : ''; ?>
                                <tr class="be_slot">
                                    <td><input type="time" name="be_tue_availability_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                    <td><input type="time" name="be_tue_availability_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                    <td><input type="number" name="be_tue_capacity[]" value="<?php echo esc_attr($capacity); ?>" /></td>
                                    <td><input type="number" name="be_tue_price[]" step="any" value="<?php echo esc_attr($price); ?>" /></td>
                                    <td>
                                        <span class="dashicons dashicons-trash be_remove_slot"></span>
                                        <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </td>
                </tr>
                <tr class="be_services_weeks">
                    <th><?php esc_html_e('Wednesday', 'book-easy'); ?></th>
                    <td>
                        <?php $wed_slot = get_post_meta($post_id, 'be_service_wed_slot', true);
                        $from_times = !empty($wed_slot['from']) ? $wed_slot['from'] : array('');
                        $to_times = !empty($wed_slot['to']) ? $wed_slot['to'] : array();
                        $capacities = !empty($wed_slot['capacity']) ? $wed_slot['capacity'] : array();
                        $prices = !empty($wed_slot['price']) ? $wed_slot['price'] : array(); ?>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                            <?php
                            foreach ( $from_times as $key => $from ) {
                                $to = !empty($to_times[$key]) ? $to_times[$key] : '';
                                $capacity = !empty($capacities[$key]) ? $capacities[$key] : '';
                                $price = !empty($prices[$key]) ? $prices[$key] : ''; ?>
                                <tr class="be_slot">
                                    <td><input type="time" name="be_wed_availability_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                    <td><input type="time" name="be_wed_availability_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                    <td><input type="number" name="be_wed_capacity[]" value="<?php echo esc_attr($capacity); ?>" /></td>
                                    <td><input type="number" name="be_wed_price[]" step="any" value="<?php echo esc_attr($price); ?>" /></td>
                                    <td>
                                        <span class="dashicons dashicons-trash be_remove_slot"></span>
                                        <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </td>
                </tr>
                <tr class="be_services_weeks">
                    <th><?php esc_html_e('Thursday', 'book-easy'); ?></th>
                    <td>
                        <?php $thu_slot = get_post_meta($post_id, 'be_service_thu_slot', true);
                        $from_times = !empty($thu_slot['from']) ? $thu_slot['from'] : array('');
                        $to_times = !empty($thu_slot['to']) ? $thu_slot['to'] : array();
                        $capacities = !empty($thu_slot['capacity']) ? $thu_slot['capacity'] : array();
                        $prices = !empty($thu_slot['price']) ? $thu_slot['price'] : array(); ?>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                            <?php
                            foreach ( $from_times as $key => $from ) {
                                $to = !empty($to_times[$key]) ? $to_times[$key] : '';
                                $capacity = !empty($capacities[$key]) ? $capacities[$key] : '';
                                $price = !empty($prices[$key]) ? $prices[$key] : ''; ?>
                                <tr class="be_slot">
                                    <td><input type="time" name="be_thu_availability_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                    <td><input type="time" name="be_thu_availability_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                    <td><input type="number" name="be_thu_capacity[]" value="<?php echo esc_attr($capacity); ?>" /></td>
                                    <td><input type="number" name="be_thu_price[]" step="any" value="<?php echo esc_attr($price); ?>" /></td>
                                    <td>
                                        <span class="dashicons dashicons-trash be_remove_slot"></span>
                                        <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </td>
                </tr>
                <tr class="be_services_weeks">
                    <th><?php esc_html_e('Friday', 'book-easy'); ?></th>
                    <td>
                        <?php $fri_slot = get_post_meta($post_id, 'be_service_fri_slot', true);
                        $from_times = !empty($fri_slot['from']) ? $fri_slot['from'] : array('');
                        $to_times = !empty($fri_slot['to']) ? $fri_slot['to'] : array();
                        $capacities = !empty($fri_slot['capacity']) ? $fri_slot['capacity'] : array();
                        $prices = !empty($fri_slot['price']) ? $fri_slot['price'] : array(); ?>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                            <?php
                            foreach ( $from_times as $key => $from ) {
                                $to = !empty($to_times[$key]) ? $to_times[$key] : '';
                                $capacity = !empty($capacities[$key]) ? $capacities[$key] : '';
                                $price = !empty($prices[$key]) ? $prices[$key] : ''; ?>
                                <tr class="be_slot">
                                    <td><input type="time" name="be_fri_availability_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                    <td><input type="time" name="be_fri_availability_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                    <td><input type="number" name="be_fri_capacity[]" value="<?php echo esc_attr($capacity); ?>" /></td>
                                    <td><input type="number" name="be_fri_price[]" step="any" value="<?php echo esc_attr($price); ?>" /></td>
                                    <td>
                                        <span class="dashicons dashicons-trash be_remove_slot"></span>
                                        <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </td>
                </tr>
                <tr class="be_services_weeks">
                    <th><?php esc_html_e('Saturday', 'book-easy'); ?></th>
                    <td>
                        <?php $sat_slot = get_post_meta($post_id, 'be_service_sat_slot', true);
                        $from_times = !empty($sat_slot['from']) ? $sat_slot['from'] : array('');
                        $to_times = !empty($sat_slot['to']) ? $sat_slot['to'] : array();
                        $capacities = !empty($sat_slot['capacity']) ? $sat_slot['capacity'] : array();
                        $prices = !empty($sat_slot['price']) ? $sat_slot['price'] : array(); ?>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                            <?php
                            foreach ( $from_times as $key => $from ) {
                                $to = !empty($to_times[$key]) ? $to_times[$key] : '';
                                $capacity = !empty($capacities[$key]) ? $capacities[$key] : '';
                                $price = !empty($prices[$key]) ? $prices[$key] : ''; ?>
                                <tr class="be_slot">
                                    <td><input type="time" name="be_sat_availability_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                    <td><input type="time" name="be_sat_availability_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                    <td><input type="number" name="be_sat_capacity[]" value="<?php echo esc_attr($capacity); ?>" /></td>
                                    <td><input type="number" name="be_sat_price[]" step="any" value="<?php echo esc_attr($price); ?>" /></td>
                                    <td>
                                        <span class="dashicons dashicons-trash be_remove_slot"></span>
                                        <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </td>
                </tr>
                <tr class="be_services_weeks">
                    <th><?php esc_html_e('Sunday', 'book-easy'); ?></th>
                    <td>
                        <?php $sun_slot = get_post_meta($post_id, 'be_service_sun_slot', true);
                        $from_times = !empty($sun_slot['from']) ? $sun_slot['from'] : array('');
                        $to_times = !empty($sun_slot['to']) ? $sun_slot['to'] : array();
                        $capacities = !empty($sun_slot['capacity']) ? $sun_slot['capacity'] : array();
                        $prices = !empty($sun_slot['price']) ? $sun_slot['price'] : array(); ?>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                            <?php
                            foreach ( $from_times as $key => $from ) {
                                $to = !empty($to_times[$key]) ? $to_times[$key] : '';
                                $capacity = !empty($capacities[$key]) ? $capacities[$key] : '';
                                $price = !empty($prices[$key]) ? $prices[$key] : ''; ?>
                                <tr class="be_slot">
                                    <td><input type="time" name="be_sun_availability_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                    <td><input type="time" name="be_sun_availability_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                    <td><input type="number" name="be_sun_capacity[]" value="<?php echo esc_attr($capacity); ?>" /></td>
                                    <td><input type="number" name="be_sun_price[]" step="any" value="<?php echo esc_attr($price); ?>" /></td>
                                    <td>
                                        <span class="dashicons dashicons-trash be_remove_slot"></span>
                                        <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                    </td>
                                </tr>
                            <?php } ?>
                        </table>
                    </td>
                </tr>
                <tr class="be_interval_tr">
                <?php $value = get_post_meta($post_id, 'be_interval_duration', true); ?>
                    <th><?php esc_html_e('Duration', 'book-easy'); ?></th>
                    <td><label><input type="number" name="be_interval_duration" class="regular-text" value="<?php echo esc_attr($value); ?>" />
                    <p><?php esc_html_e('Set number in minutes', 'book-easy'); ?></p></label></td>
                </tr>
                <tr class="be_interval_date_tr">
                <?php $value = get_post_meta($post_id, 'be_service_price', true); ?>
                    <th><?php printf('%s (%s)', esc_html__('Price', 'book-easy'), be_currency_format()); ?></th>
                    <td><input type="number" name="be_service_price" step="any" class="regular-text" value="<?php echo esc_attr($value); ?>" /></td>
                </tr>
                <tr class="be_interval_tr">
                <?php $value = get_post_meta($post_id, 'be_interval_cleanup', true); ?>
                    <th><?php esc_html_e('Cleanup', 'book-easy'); ?></th>
                    <td><label><input type="number" name="be_interval_cleanup" class="regular-text" value="<?php echo esc_attr($value); ?>" />
                    <p><?php esc_html_e('Set number in minutes', 'book-easy'); ?></p></label></td>
                </tr>
                <tr class="be_interval_date_tr">
                <?php $value = get_post_meta($post_id, 'be_interval_max_capacity', true); ?>
                    <th><?php esc_html_e('Max Capacity', 'book-easy'); ?></th>
                    <td><label><input type="number" name="be_interval_max_capacity" class="regular-text" value="<?php echo esc_attr($value); ?>" />
                    <p><?php esc_html_e('Set maximum number of customers to book that service.', 'book-easy'); ?></p></label></td>
                </tr>
                <tr class="be_interval_custom">
                <?php $value = get_post_meta($post_id, 'be_show_time_range', true); ?>
                    <th><?php esc_html_e('Show Time In Range', 'book-easy'); ?></th>
                    <td><label><input type="checkbox" name="be_show_time_range" class="regular-text" value="yes" <?php checked('yes', $value); ?> />
                    <span><?php esc_html_e('Show ending time of an appointment.', 'book-easy'); ?></span></label></td>
                </tr>
                <tr>
                <?php $value = get_post_meta($post_id, 'be_multiple_booking', true); ?>
                    <th><?php esc_html_e('Multiple Booking', 'book-easy'); ?></th>
                    <td><label><input type="checkbox" name="be_multiple_booking" value="yes" <?php checked('yes', $value); ?> />
                    <span><?php esc_html_e('Enable/disable multiple bookings.', 'book-easy'); ?></span></label></td>
                </tr>
                <tr class="be_interval_custom">
                <?php $value = get_post_meta($post_id, 'be_timing_format', true); ?>
                    <th><?php esc_html_e('Time Format', 'book-easy'); ?></th>
                    <td><select name="be_timing_format" class="regular-text">
                        <option value="12" <?php selected('12', $value); ?>><?php esc_html_e('12 Hours', 'book-easy'); ?></option>
                        <option value="24" <?php selected('24', $value); ?>><?php esc_html_e('24 Hours', 'book-easy'); ?></option>
                    </select></td>
                </tr>
            </table>
        </div>
            <?php
        }
        public static function be_services_save_rules( $post_id ) {
            if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
                return;
            }
            if ( !current_user_can('edit_post', $post_id) ) {
                return;
            }
            if ( isset( $_POST['be_booking_services_nonce'] ) ) {
                if ( wp_verify_nonce( $_POST['be_booking_services_nonce'], 'be_booking_services_nonce') ) {
                    if ( isset($_POST['be_services_appointment_time_types']) ) {
                        update_post_meta($post_id, 'be_services_appointment_time_types', sanitize_text_field($_POST['be_services_appointment_time_types']));
                    } else {
                        update_post_meta($post_id, 'be_services_appointment_time_types', '');
                    }
                    if ( isset($_POST['be_interval_duration']) ) {
                        update_post_meta($post_id, 'be_interval_duration', sanitize_text_field($_POST['be_interval_duration']));
                    } else {
                        update_post_meta($post_id, 'be_interval_duration', '');
                    }
                    if ( isset($_POST['be_interval_cleanup']) ) {
                        update_post_meta($post_id, 'be_interval_cleanup', sanitize_text_field($_POST['be_interval_cleanup']));
                    } else {
                        update_post_meta($post_id, 'be_interval_cleanup', '');
                    }
                    if ( isset($_POST['be_interval_max_capacity']) ) {
                        update_post_meta($post_id, 'be_interval_max_capacity', sanitize_text_field($_POST['be_interval_max_capacity']));
                    } else {
                        update_post_meta($post_id, 'be_interval_max_capacity', '');
                    }
                    if ( isset($_POST['be_show_time_range']) ) {
                        update_post_meta($post_id, 'be_show_time_range', sanitize_text_field($_POST['be_show_time_range']));
                    } else {
                        update_post_meta($post_id, 'be_show_time_range', '');
                    }
                    if ( isset($_POST['be_multiple_booking']) ) {
                        update_post_meta($post_id, 'be_multiple_booking', sanitize_text_field($_POST['be_multiple_booking']));
                    } else {
                        update_post_meta($post_id, 'be_multiple_booking', '');
                    }
                    if ( isset($_POST['be_service_price']) ) {
                        update_post_meta($post_id, 'be_service_price', sanitize_text_field($_POST['be_service_price']));
                    } else {
                        update_post_meta($post_id, 'be_service_price', '');
                    }
                    if ( isset($_POST['be_timing_format']) ) {
                        update_post_meta($post_id, 'be_timing_format', sanitize_text_field($_POST['be_timing_format']));
                    } else {
                        update_post_meta($post_id, 'be_timing_format', '');
                    }
                    $weeks_data = array();
                    // monday
                    $from = array();
                    $to = array();
                    $capacity = array();
                    $price = array();
                    $data = array();
                    if ( isset($_POST['be_mon_availability_from']) && isset($_POST['be_mon_availability_to']) ) {
                        foreach ( $_POST['be_mon_availability_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_mon_availability_to'][$key]);
                            $capacity[] = sanitize_text_field($_POST['be_mon_capacity'][$key]);
                            $price[] = sanitize_text_field($_POST['be_mon_price'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to, 'capacity' => $capacity, 'price' => $price);
                        update_post_meta($post_id, 'be_service_mon_slot', $data);
                        $weeks_data['mon'] = $data;
                    } else {
                        $weeks_data['mon'] = array();
                        update_post_meta($post_id, 'be_service_mon_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $capacity = array();
                    $price = array();
                    $data = array();
                    // tuesday
                    if ( isset($_POST['be_tue_availability_from']) && isset($_POST['be_tue_availability_to']) ) {
                        foreach ( $_POST['be_tue_availability_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_tue_availability_to'][$key]);
                            $capacity[] = sanitize_text_field($_POST['be_tue_capacity'][$key]);
                            $price[] = sanitize_text_field($_POST['be_tue_price'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to, 'capacity' => $capacity, 'price' => $price);
                        update_post_meta($post_id, 'be_service_tue_slot', $data);
                        $weeks_data['tue'] = $data;
                    } else {
                        $weeks_data['tue'] = array();
                        update_post_meta($post_id, 'be_service_tue_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $capacity = array();
                    $price = array();
                    $data = array();
                    // wednesday
                    if ( isset($_POST['be_wed_availability_from']) && isset($_POST['be_wed_availability_to']) ) {
                        foreach ( $_POST['be_wed_availability_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_wed_availability_to'][$key]);
                            $capacity[] = sanitize_text_field($_POST['be_wed_capacity'][$key]);
                            $price[] = sanitize_text_field($_POST['be_wed_price'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to, 'capacity' => $capacity, 'price' => $price);
                        update_post_meta($post_id, 'be_service_wed_slot', $data);
                        $weeks_data['wed'] = $data;
                    } else {
                        $weeks_data['wed'] = array();
                        update_post_meta($post_id, 'be_service_wed_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $capacity = array();
                    $price = array();
                    $data = array();
                    // thursday
                    if ( isset($_POST['be_thu_availability_from']) && isset($_POST['be_thu_availability_to']) ) {
                        foreach ( $_POST['be_thu_availability_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_thu_availability_to'][$key]);
                            $capacity[] = sanitize_text_field($_POST['be_thu_capacity'][$key]);
                            $price[] = sanitize_text_field($_POST['be_thu_price'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to, 'capacity' => $capacity, 'price' => $price);
                        update_post_meta($post_id, 'be_service_thu_slot', $data);
                        $weeks_data['thu'] = $data;
                    } else {
                        $weeks_data['thu'] = arrray();
                        update_post_meta($post_id, 'be_service_thu_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $capacity = array();
                    $price = array();
                    $data = array();
                    // friday
                    if ( isset($_POST['be_fri_availability_from']) && isset($_POST['be_fri_availability_to']) ) {
                        foreach ( $_POST['be_fri_availability_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_fri_availability_to'][$key]);
                            $capacity[] = sanitize_text_field($_POST['be_fri_capacity'][$key]);
                            $price[] = sanitize_text_field($_POST['be_fri_price'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to, 'capacity' => $capacity, 'price' => $price);
                        update_post_meta($post_id, 'be_service_fri_slot', $data);
                        $weeks_data['fri'] = $data;
                    } else {
                        $weeks_data['fri'] = array();
                        update_post_meta($post_id, 'be_service_fri_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $capacity = array();
                    $price = array();
                    $data = array();
                    // saturday
                    if ( isset($_POST['be_sat_availability_from']) && isset($_POST['be_sat_availability_to']) ) {
                        foreach ( $_POST['be_sat_availability_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_sat_availability_to'][$key]);
                            $capacity[] = sanitize_text_field($_POST['be_sat_capacity'][$key]);
                            $price[] = sanitize_text_field($_POST['be_sat_price'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to, 'capacity' => $capacity, 'price' => $price);
                        update_post_meta($post_id, 'be_service_sat_slot', $data);
                        $weeks_data['sat'] = $data;
                    } else {
                        $weeks_data['sat'] = array();
                        update_post_meta($post_id, 'be_service_sat_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $capacity = array();
                    $price = array();
                    $data = array();
                    // sunday
                    if ( isset($_POST['be_sun_availability_from']) && isset($_POST['be_sun_availability_to']) ) {
                        foreach ( $_POST['be_sun_availability_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_sun_availability_to'][$key]);
                            $capacity[] = sanitize_text_field($_POST['be_sun_capacity'][$key]);
                            $price[] = sanitize_text_field($_POST['be_sun_price'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to, 'capacity' => $capacity, 'price' => $price);
                        update_post_meta($post_id, 'be_service_sun_slot', $data);
                        $weeks_data['sun'] = $data;
                    } else {
                        $weeks_data['sun'] = array();
                        update_post_meta($post_id, 'be_service_sun_slot', array());
                    }
                    update_post_meta($post_id, 'be_service_weeks_timing', $weeks_data);
                }
            }
        }
 	}
 	new BE_Booking_Services_Backend();
}