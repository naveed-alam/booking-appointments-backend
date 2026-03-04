<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if( !class_exists( 'BE_Booking_Providers_Backend' ) ) {
 	class BE_Booking_Providers_Backend {
        public static function be_providers_column( $columns ) {
            unset($columns['date']);
            $columns['be-customer'] = esc_html__('Customer', 'book-easy');
            $columns['be-service'] = esc_html__('Services', 'book-easy');
            $columns['date'] = esc_html__('Date', 'book-easy');
            return $columns;
        }
        public static function be_providers_column_data( $column_name, $post_id ) {
            $services = get_post_meta($post_id, 'be_provider_services', true);
            $user_id = get_post_meta($post_id, 'be_provider_user', true);
            $user_name = '-';
            if ( !empty($user_id) ) {
                $user = get_user_by('id', $user_id);
                if ( is_object($user) ) {
                    $user_name = $user->display_name;
                }
            }
            switch ($column_name) {
                case 'be-customer':
                    esc_html_e($user_name);
                    break;
                case 'be-service':
                    if ( !empty($services) ) {
                        foreach ( $services as $service ) {
                            echo '<a href="' . esc_url(get_edit_post_link($service)) . '">' . esc_html__(get_the_title($service)) . '</a> ';
                        }
                    }
            }
        }
        public static function be_booking_providers_fields( $post ) {
            wp_nonce_field('be_booking_providers_nonce', 'be_booking_providers_nonce');
            $post_id = $post->ID;
			$date = get_post_meta( $post_id, 'be_service_date', true );
			?>
            <div id="be-services-key" class="panel">
                <table class="form-table">
                <tr>
                <?php $user_id = get_post_meta($post_id,'be_provider_user', true); ?>
                    <th><?php esc_html_e('Set Customer', 'book-easy'); ?></th>
                    <td>
                        <select name="be_provider_user" class="regular-text">
                            <option value=""><?php esc_html_e('Choose provider', 'book-easy'); ?></option>
                        <?php foreach ( get_users(array( 'role__in' => array( 'booking-provider') )) as $user ) {
                            echo '<option value="' . esc_attr($user->ID) . '" ' . selected($user->ID, $user_id, false) . '>' . esc_html($user->display_name) . '</option>';
                        } ?>
                        </select>
                    </td>
                </tr>
                <tr>
                <?php $services = get_post_meta($post_id,'be_provider_services', true);
                $services = !empty($services) ? $services : array();
                $args = array( 'post_type' => 'be_services', 'post_status' => 'publish', 'posts_per_page' => -1, 'meta_key' =>'be_services_appointment_time_types', 'meta_value' => 'date');
                $date_services = get_posts($args); ?>
                    <th><?php esc_html_e('Set Services', 'book-easy'); ?></th>
                    <td><label><?php esc_html_e('Dates ', 'book-easy'); ?><select name="be_provider_services1[]" class="be_date_services" multiple>
                        <?php if ( !empty($date_services) ) {
                            foreach ( $date_services as $service ) {
                                $selected = in_array($service->ID, $services) ? 'selected' : '';
                                echo '<option value="' . esc_attr($service->ID) . '" ' . esc_attr($selected) . '>' . esc_html($service->post_title) . '</option>';
                            }
                        } ?>
                    </select></label>
                    <label><?php esc_html_e('Time Slots ', 'book-easy'); ?><select name="be_provider_services2[]" class="be_timing_services" multiple>
                        <?php
                        $args = array( 'post_type' => 'be_services', 'post_status' => 'publish', 'posts_per_page' => -1, 'meta_key' =>'be_services_appointment_time_types', 'meta_value' => 'date', 'meta_compare' => '!=');
                        $time_services = get_posts($args);
                        if ( !empty($time_services) ) {
                            foreach ( $time_services as $service ) {
                                $selected = in_array($service->ID, $services) ? 'selected' : '';
                                echo '<option value="' . esc_attr($service->ID) . '" ' . esc_attr($selected) . '>' . esc_html($service->post_title) . '</option>';
                            }
                        } ?>
                    </select></label></td>
                </tr>
                <tr>
                    <th><?php esc_html_e('Time Schedule Slots (for Interval types Only)', 'book-easy'); ?></th>
                    <td>
                        <?php $mon_slot = get_post_meta($post_id, 'be_schedule_mon_slot', true);
                        $from = !empty($mon_slot['from']) ? $mon_slot['from'] : array('');
                        $to = !empty($mon_slot['to']) ? $mon_slot['to'] : array(); ?>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                            <tr>
                                <td>
                                    <p class="be_table_label"><?php esc_html_e('Monday', 'book-easy'); ?></p>
                                    <input type="time" name="be_mon_schedule_from" value="<?php echo esc_attr($from); ?>" />
                                    <span><?php esc_html_e('to', 'book-easy'); ?></span>
                                    <input type="time" name="be_mon_schedule_to" value="<?php echo esc_attr($to); ?>" />
                                </td>
                            </tr>
                        <?php $tue_slot = get_post_meta($post_id, 'be_schedule_tue_slot', true);
                        $from = !empty($tue_slot['from']) ? $tue_slot['from'] : '';
                        $to = !empty($tue_slot['to']) ? $tue_slot['to'] : ''; ?>
                            <tr>
                                <td>
                                    <p class="be_table_label"><?php esc_html_e('Tuesday', 'book-easy'); ?></p>
                                    <input type="time" name="be_tue_schedule_from" value="<?php echo esc_attr($from); ?>" />
                                    <span><?php esc_html_e('to', 'book-easy'); ?></span>
                                    <input type="time" name="be_tue_schedule_to" value="<?php echo esc_attr($to); ?>" />
                                </td>
                            </tr>
                        <?php $wed_slot = get_post_meta($post_id, 'be_schedule_wed_slot', true);
                        $from = !empty($wed_slot['from']) ? $wed_slot['from'] : '';
                        $to = !empty($wed_slot['to']) ? $wed_slot['to'] : ''; ?>
                            <tr>
                                <td>
                                    <p class="be_table_label"><?php esc_html_e('Wednesday', 'book-easy'); ?></p>
                                    <input type="time" name="be_wed_schedule_from" value="<?php echo esc_attr($from); ?>" />
                                    <span><?php esc_html_e('to', 'book-easy'); ?></span>
                                    <input type="time" name="be_wed_schedule_to" value="<?php echo esc_attr($to); ?>" />
                                </td>
                            </tr>
                        <?php $thu_slot = get_post_meta($post_id, 'be_schedule_thu_slot', true);
                        $from = !empty($thu_slot['from']) ? $thu_slot['from'] : '';
                        $to = !empty($thu_slot['to']) ? $thu_slot['to'] : ''; ?>
                            <tr>
                                <td>
                                    <p class="be_table_label"><?php esc_html_e('Thursday', 'book-easy'); ?></p>
                                    <input type="time" name="be_thu_schedule_from" value="<?php echo esc_attr($from); ?>" />
                                    <span><?php esc_html_e('to', 'book-easy'); ?></span>
                                    <input type="time" name="be_thu_schedule_to" value="<?php echo esc_attr($to); ?>" />
                                </td>
                            </tr>
                        <?php $fri_slot = get_post_meta($post_id, 'be_schedule_fri_slot', true);
                        $from = !empty($fri_slot['from']) ? $fri_slot['from'] : '';
                        $to = !empty($fri_slot['to']) ? $fri_slot['to'] : ''; ?>
                            <tr>
                                <td>
                                    <p class="be_table_label"><?php esc_html_e('Friday', 'book-easy'); ?></p>
                                    <input type="time" name="be_fri_schedule_from" value="<?php echo esc_attr($from); ?>" />
                                    <span><?php esc_html_e('to', 'book-easy'); ?></span>
                                    <input type="time" name="be_fri_schedule_to" value="<?php echo esc_attr($to); ?>" />
                                </td>
                            </tr>
                        <?php $sat_slot = get_post_meta($post_id, 'be_schedule_sat_slot', true);
                        $from = !empty($sat_slot['from']) ? $sat_slot['from'] : '';
                        $to = !empty($sat_slot['to']) ? $sat_slot['to'] : ''; ?>
                            <tr>
                                <td>
                                    <p class="be_table_label"><?php esc_html_e('Saturday', 'book-easy'); ?></p>
                                    <input type="time" name="be_sat_schedule_from" value="<?php echo esc_attr($from); ?>" />
                                    <span><?php esc_html_e('to', 'book-easy'); ?></span>
                                    <input type="time" name="be_sat_schedule_to" value="<?php echo esc_attr($to); ?>" />
                                </td>
                            </tr>
                        <?php $sun_slot = get_post_meta($post_id, 'be_schedule_sun_slot', true);
                        $from = !empty($sun_slot['from']) ? $sun_slot['from'] : '';
                        $to = !empty($sun_slot['to']) ? $sun_slot['to'] : ''; ?>
                            <tr>
                                <td>
                                    <p class="be_table_label"><?php esc_html_e('Sunday', 'book-easy'); ?></p>
                                    <input type="time" name="be_sun_schedule_from" value="<?php echo esc_attr($from); ?>" />
                                    <span><?php esc_html_e('to', 'book-easy'); ?></span>
                                    <input type="time" name="be_sun_schedule_to" value="<?php echo esc_attr($to); ?>" />
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <th><?php esc_html_e('Breaks Schedule (for Interval types Only)', 'book-easy'); ?></th>
                    <td>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                        <tr>
                            <th><?php esc_html_e('Monday', 'book-easy'); ?></th>
                            <td>
                                <?php $mon_slot = get_post_meta($post_id, 'be_break_mon_slot', true);
                                $from_times = !empty($mon_slot['from']) ? $mon_slot['from'] : array('');
                                $to_times = !empty($mon_slot['to']) ? $mon_slot['to'] : array(); ?>
                                <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <tr>
                                        <th><?php esc_html_e('Starting Time', 'book-easy'); ?></th>
                                        <th><?php esc_html_e('Ending Time', 'book-easy'); ?></th>
                                        <th><?php esc_html_e('Action', 'book-easy'); ?></th>
                                    </tr>
                                    <?php
                                    foreach ( $from_times as $key => $from ) {
                                        $to = !empty($to_times[$key]) ? $to_times[$key] : '';
                                        $capacity = !empty($capacities[$key]) ? $capacities[$key] : '';
                                        $price = !empty($prices[$key]) ? $prices[$key] : ''; ?>
                                        <tr class="be_slot">
                                            <td><input type="time" name="be_break_mon_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                            <td><input type="time" name="be_break_mon_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash be_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e('Tuesday', 'book-easy'); ?></th>
                            <td>
                                <?php $tue_slot = get_post_meta($post_id, 'be_break_tue_slot', true);
                                $from_times = !empty($tue_slot['from']) ? $tue_slot['from'] : array('');
                                $to_times = !empty($tue_slot['to']) ? $tue_slot['to'] : array(); ?>
                                <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <?php
                                    foreach ( $from_times as $key => $from ) {
                                        $to = !empty($to_times[$key]) ? $to_times[$key] : ''; ?>
                                        <tr class="be_slot">
                                            <td><input type="time" name="be_break_tue_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                            <td><input type="time" name="be_break_tue_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash be_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e('Wednesday', 'book-easy'); ?></th>
                            <td>
                                <?php $wed_slot = get_post_meta($post_id, 'be_break_wed_slot', true);
                                $from_times = !empty($wed_slot['from']) ? $wed_slot['from'] : array('');
                                $to_times = !empty($wed_slot['to']) ? $wed_slot['to'] : array(); ?>
                                <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <?php
                                    foreach ( $from_times as $key => $from ) {
                                        $to = !empty($to_times[$key]) ? $to_times[$key] : ''; ?>
                                        <tr class="be_slot">
                                            <td><input type="time" name="be_break_wed_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                            <td><input type="time" name="be_break_wed_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash be_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e('Thursday', 'book-easy'); ?></th>
                            <td>
                                <?php $thu_slot = get_post_meta($post_id, 'be_break_thu_slot', true);
                                $from_times = !empty($thu_slot['from']) ? $thu_slot['from'] : array('');
                                $to_times = !empty($thu_slot['to']) ? $thu_slot['to'] : array(); ?>
                                <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <?php
                                    foreach ( $from_times as $key => $from ) {
                                        $to = !empty($to_times[$key]) ? $to_times[$key] : ''; ?>
                                        <tr class="be_slot">
                                            <td><input type="time" name="be_break_thu_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                            <td><input type="time" name="be_break_thu_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash be_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e('Friday', 'book-easy'); ?></th>
                            <td>
                                <?php $fri_slot = get_post_meta($post_id, 'be_break_fri_slot', true);
                                $from_times = !empty($fri_slot['from']) ? $fri_slot['from'] : array('');
                                $to_times = !empty($fri_slot['to']) ? $fri_slot['to'] : array(); ?>
                                <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <?php
                                    foreach ( $from_times as $key => $from ) {
                                        $to = !empty($to_times[$key]) ? $to_times[$key] : ''; ?>
                                        <tr class="be_slot">
                                            <td><input type="time" name="be_break_fri_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                            <td><input type="time" name="be_break_fri_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash be_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e('Saturday', 'book-easy'); ?></th>
                            <td>
                                <?php $sat_slot = get_post_meta($post_id, 'be_break_sat_slot', true);
                                $from_times = !empty($sat_slot['from']) ? $sat_slot['from'] : array('');
                                $from_times = !empty($from_times) ? $from_times : array('');
                                $to_times = !empty($sat_slot['to']) ? $sat_slot['to'] : array(); ?>
                                <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <?php
                                    foreach ( $from_times as $key => $from ) {
                                        $to = !empty($to_times[$key]) ? $to_times[$key] : ''; ?>
                                        <tr class="be_slot">
                                            <td><input type="time" name="be_break_sat_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                            <td><input type="time" name="be_break_sat_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash be_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        <tr>
                            <th><?php esc_html_e('Sunday', 'book-easy'); ?></th>
                            <td>
                                <?php $sun_slot = get_post_meta($post_id, 'be_break_sun_slot', true);
                                $from_times = !empty($sun_slot['from']) ? $sun_slot['from'] : array('');
                                $from_times = !empty($from_times) ? $from_times : array('');
                                $to_times = !empty($sun_slot['to']) ? $sun_slot['to'] : array(); ?>
                                <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <?php
                                    foreach ( $from_times as $key => $from ) {
                                        $to = !empty($to_times[$key]) ? $to_times[$key] : ''; ?>
                                        <tr class="be_slot">
                                            <td><input type="time" name="be_break_sun_from[]" value="<?php echo esc_attr($from); ?>" /></td>
                                            <td><input type="time" name="be_break_sun_to[]" value="<?php echo esc_attr($to); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash be_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt be_add_slot"></span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
                        </table>
                    </td>    
                </tr>
                <tr>
                    <th><?php esc_html_e('Holidays', 'book-easy'); ?></th>
                    <td class="be_provider_holidays">
                        <?php $dates = get_post_meta($post_id, 'be_provider_holidays', true);
                        $dates = !empty($dates) ? $dates : array('');
                        foreach ( $dates as $date ) { ?>
                            <div class="be_providers_dates">
                                <input type="date" name="be_provider_holidays[]" value="<?php echo esc_attr($date); ?>" />
                                    <span class="dashicons dashicons-trash be_remove_date"></span>
                                    <span class="dashicons dashicons-plus-alt be_add_date"></span>
                            </div>
                        <?php } ?>
                    </td>
                </tr>
            </table>
        </div>
            <?php
        }
        public static function be_providers_save_rules( $post_id ) {
            if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
                return;
            }
            if ( !current_user_can('edit_post', $post_id) ) {
                return;
            }
            if ( isset( $_POST['be_booking_providers_nonce'] ) ) {
                if ( wp_verify_nonce( $_POST['be_booking_providers_nonce'], 'be_booking_providers_nonce') ) {
                    if ( isset($_POST['be_provider_user']) ) {
                        update_post_meta($post_id, 'be_provider_user', sanitize_text_field($_POST['be_provider_user']));
                    } else {
                        update_post_meta($post_id, 'be_provider_user', '');
                    }
                    if ( isset($_POST['be_provider_holidays']) ) {
                        update_post_meta($post_id, 'be_provider_holidays', $_POST['be_provider_holidays']);
                    } else {
                        update_post_meta($post_id, 'be_provider_holidays', '');
                    }
                    if ( isset($_POST['be_provider_services1']) || isset($_POST['be_provider_services2']) ) {
                        $services1 = !empty($_POST['be_provider_services1']) ? $_POST['be_provider_services1'] : array();
                        $services2 = !empty($_POST['be_provider_services2']) ? $_POST['be_provider_services2'] : array();
                        $services = array_merge($services1, $services2);
                        update_post_meta($post_id, 'be_provider_services', $services);
                    } else {
                        update_post_meta($post_id, 'be_provider_services', '');
                    }
                    $scheduled_days = [];
                    // monday
                    if ( isset($_POST['be_mon_schedule_from']) ) {
                        $from = sanitize_text_field($_POST['be_mon_schedule_from']);
                    } else {
                        $from = '';
                    }
                    if ( isset($_POST['be_mon_schedule_to']) ) {
                        $to = sanitize_text_field($_POST['be_mon_schedule_to']);
                    } else {
                        $to = '';
                    }
                    $data = array('from' => $from, 'to' => $to);
                    $scheduled_days['mon_schedule'] = $data;
                    update_post_meta($post_id, 'be_schedule_mon_slot', $data);
                    // tuesday
                    if ( isset($_POST['be_tue_schedule_from']) ) {
                        $from = sanitize_text_field($_POST['be_tue_schedule_from']);
                    } else {
                        $from = '';
                    }
                    if ( isset($_POST['be_tue_schedule_to']) ) {
                        $to = sanitize_text_field($_POST['be_tue_schedule_to']);
                    } else {
                        $to = '';
                    }
                    $data = array('from' => $from, 'to' => $to);
                    $scheduled_days['tue_schedule'] = $data;
                    update_post_meta($post_id, 'be_schedule_tue_slot', $data);
                    // wednesday
                    if ( isset($_POST['be_wed_schedule_from']) ) {
                        $from = sanitize_text_field($_POST['be_wed_schedule_from']);
                    } else {
                        $from = '';
                    }
                    if ( isset($_POST['be_wed_schedule_to']) ) {
                        $to = sanitize_text_field($_POST['be_wed_schedule_to']);
                    } else {
                        $to = '';
                    }
                    $data = array('from' => $from, 'to' => $to);
                    $scheduled_days['wed_schedule'] = $data;
                    update_post_meta($post_id, 'be_schedule_wed_slot', $data);
                    // thursday
                    if ( isset($_POST['be_thu_schedule_from']) && isset($_POST['be_thu_schedule_to']) ) {
                        $from = sanitize_text_field($_POST['be_thu_schedule_from']);
                    } else {
                        $from = '';
                    }
                    if ( isset($_POST['be_thu_schedule_to']) ) {
                        $to = sanitize_text_field($_POST['be_thu_schedule_to']);
                    } else {
                        $to = '';
                    }
                    $data = array('from' => $from, 'to' => $to);
                    $scheduled_days['thu_schedule'] = $data;
                    update_post_meta($post_id, 'be_schedule_thu_slot', $data);
                    // friday
                    if ( isset($_POST['be_fri_schedule_from']) ) {
                        $from = sanitize_text_field($_POST['be_fri_schedule_from']);
                    } else {
                        $from = '';
                    }
                    if ( isset($_POST['be_fri_schedule_to']) ) {
                        $to = sanitize_text_field($_POST['be_fri_schedule_to']);
                    } else {
                        $to = '';
                    }
                    $data = array('from' => $from, 'to' => $to);
                    $scheduled_days['fri_schedule'] = $data;
                    update_post_meta($post_id, 'be_schedule_fri_slot', $data);
                    // saturday
                    if ( isset($_POST['be_sat_schedule_from']) ) {
                        $from = sanitize_text_field($_POST['be_sat_schedule_from']);
                    } else {
                        $from = '';
                    }
                    if (isset($_POST['be_sat_schedule_to']) ) {
                        $to = sanitize_text_field($_POST['be_sat_schedule_to']);
                    } else {
                        $to = '';
                    }
                    $data = array('from' => $from, 'to' => $to);
                    $scheduled_days['sat_schedule'] = $data;
                    update_post_meta($post_id, 'be_schedule_sat_slot', $data);
                    // sunday
                    if ( isset($_POST['be_sun_schedule_from']) ) {
                        $from = sanitize_text_field($_POST['be_sun_schedule_from']);
                    } else {
                        $from = '';
                    }
                    if ( isset($_POST['be_sun_schedule_to']) ) {
                        $to = sanitize_text_field($_POST['be_sun_schedule_to']);
                    } else {
                        $to = '';
                    }
                    $data = array('from' => $from, 'to' => $to);
                    $scheduled_days['sun_schedule'] = $data;
                    update_post_meta($post_id, 'be_schedule_sun_slot', $data);
                    update_post_meta($post_id, 'be_scheduled_days', $scheduled_days);
                    // break
                    $from = array();
                    $to = array();
                    $brak_data = array();
                    $data = array();
                    if ( isset($_POST['be_break_mon_from']) && isset($_POST['be_break_mon_to']) ) {
                        foreach ( $_POST['be_break_mon_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_break_mon_to'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to);
                        update_post_meta($post_id, 'be_break_mon_slot', $data);
                        $break_data['mon_break'] = $data;
                    } else {
                        update_post_meta($post_id, 'be_break_mon_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $data = array();
                    // tuesday
                    if ( isset($_POST['be_break_tue_from']) && isset($_POST['be_break_tue_to']) ) {
                        foreach ( $_POST['be_break_tue_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_break_thu_to'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to);
                        update_post_meta($post_id, 'be_break_tue_slot', $data);
                        $break_data['tue_break'] = $data;
                    } else {
                        update_post_meta($post_id, 'be_break_tue_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $data = array();
                    // wednesday
                    if ( isset($_POST['be_break_wed_from']) && isset($_POST['be_break_wed_to']) ) {
                        foreach ( $_POST['be_break_wed_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_break_wed_to'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to);
                        update_post_meta($post_id, 'be_break_wed_slot', $data);
                        $break_data['wed_break'] = $data;
                    } else {
                        update_post_meta($post_id, 'be_break_wed_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $data = array();
                    // thursday
                    if ( isset($_POST['be_break_thu_from']) && isset($_POST['be_break_thu_to']) ) {
                        foreach ( $_POST['be_break_thu_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_break_thu_to'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to);
                        update_post_meta($post_id, 'be_break_thu_slot', $data);
                        $break_data['thu_break'] = $data;
                    } else {
                        update_post_meta($post_id, 'be_break_thu_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $data = array();
                    // friday
                    if ( isset($_POST['be_break_fri_from']) && isset($_POST['be_break_fri_to']) ) {
                        foreach ( $_POST['be_break_fri_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_break_fri_to'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to);
                        update_post_meta($post_id, 'be_break_fri_slot', $data);
                        $break_data['fri_break'] = $data;
                    } else {
                        update_post_meta($post_id, 'be_break_fri_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $data = array();
                    // saturday
                    if ( isset($_POST['be_break_sat_from']) && isset($_POST['be_break_sat_to']) ) {
                        foreach ( $_POST['be_break_sat_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_break_sat_to'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to);
                        update_post_meta($post_id, 'be_break_sat_slot', $data);
                        $break_data['sat_break'] = $data;
                    } else {
                        update_post_meta($post_id, 'be_break_sat_slot', array());
                    }
                    $from = array();
                    $to = array();
                    $data = array();
                    // sunday
                    if ( isset($_POST['be_break_sun_from']) && isset($_POST['be_break_sun_to']) ) {
                        foreach ( $_POST['be_break_sun_from'] as $key => $time ) {
                            $from[] = sanitize_text_field($time);
                            $to[] = sanitize_text_field($_POST['be_break_sun_to'][$key]);
                        }
                    }
                    if ( !empty($to) || !empty($from) ) {
                        $data = array('from' => $from, 'to' => $to);
                        update_post_meta($post_id, 'be_break_sun_slot', $data);
                        $break_data['sun_break'] = $data;
                    } else {
                        update_post_meta($post_id, 'be_break_sun_slot', array());
                    }
                    update_post_meta($post_id, 'be_break_timing', $break_data);
                }
            }
        }
 	}
 	new BE_Booking_Providers_Backend();
}