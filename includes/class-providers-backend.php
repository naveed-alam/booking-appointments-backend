<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if( !class_exists( 'WPMAJESTY_Booking_Providers_Backend' ) ) {
 	class WPMAJESTY_Booking_Providers_Backend {
        public static function wpmajesty_providers_column( $columns ) {
            unset($columns['date']);
            $columns['be-customer'] = esc_html__('Customer', 'booking-and-appointment');
            $columns['be-service']  = esc_html__('Services', 'booking-and-appointment');
            $columns['date']        = esc_html__('Date', 'booking-and-appointment');
            return $columns;
        }
        public static function wpmajesty_providers_column_data( $column_name, $post_id ) {
            $services  = get_post_meta($post_id, 'wpmajesty_provider_services', true);
            $user_id   = get_post_meta($post_id, 'wpmajesty_provider_user', true);
            $user_name = '-';
            if ( !empty($user_id) ) {
                $user = get_user_by('id', $user_id);
                if ( is_object($user) ) {
                    $user_name = $user->display_name;
                }
            }
            switch ($column_name) {
                case 'be-customer':
                    echo esc_html( $user_name );
                    break;
                case 'be-service':
                    if ( !empty($services) ) {
                        foreach ( $services as $service ) {
                            printf( '<a href="%s">%s</a> ', esc_url( get_edit_post_link( $service ) ), esc_html( get_the_title( $service ) ) );
                        }
                    }
            }
        }
        public static function wpmajesty_booking_providers_fields( $post ) {
            wp_nonce_field('wpmajesty_booking_providers_nonce', 'wpmajesty_booking_providers_nonce');
            $post_id = $post->ID;
			?>
            <div id="be-services-key" class="panel">
                <table class="form-table">
                <tr>
                <?php $user_id = get_post_meta($post_id,'wpmajesty_provider_user', true); ?>
                    <th><?php esc_html_e('Set Customer', 'booking-and-appointment'); ?></th>
                    <td>
                        <select name="wpmajesty_provider_user" class="regular-text">
                            <option value=""><?php esc_html_e('Choose provider', 'booking-and-appointment'); ?></option>
                        <?php
						foreach ( get_users(array( 'role__in' => array( 'wpmajesty_provider') )) as $user ) {
                            printf('<option value="%s" %s>%s</option>', esc_attr( $user->ID ), selected( $user->ID, $user_id, false ), esc_html( $user->display_name ) );
                        }
						?>
                        </select>
                    </td>
                </tr>
                <tr>
                <?php
				$services     = get_post_meta( $post_id,'wpmajesty_provider_services', true );
                $services     = ! empty( $services ) ? $services : array();
                $args         = array( 'post_type' => 'wpmajesty_services', 'post_status' => 'publish', 'posts_per_page' => -1 );
                $all_services = get_posts( $args );
				?>
                    <th><?php esc_html_e('Set Services', 'booking-and-appointment'); ?></th>
                    <td><label><select name="wpmajesty_provider_services[]" class="wpmajesty_choose_services" multiple>
                        <?php if ( !empty($all_services) ) {
                            foreach ( $all_services as $service ) {
                                $selected = in_array( $service->ID, $services ) ? 'selected' : '';
                                printf('<option value="%s" %s>%s</option>', esc_attr( $service->ID ), esc_attr( $selected ), esc_html( $service->post_title ) );
                            }
                        } ?>
                    </select></label>
                   </td>
                </tr>
                <tr>
					<?php 
					$init_schedule = array(
						'mon_schedule' => array( 'from' => '', 'to' => ''),
						'tue_schedule' => array( 'from' => '', 'to' => ''),
						'wed_schedule' => array( 'from' => '', 'to' => ''),
						'thu_schedule' => array( 'from' => '', 'to' => ''),
						'fri_schedule' => array( 'from' => '', 'to' => ''),
						'sat_schedule' => array( 'from' => '', 'to' => ''),
						'sun_schedule' => array( 'from' => '', 'to' => ''),
					);
					$schedule = get_post_meta($post_id, 'wpmajesty_scheduled_days', true);
					$schedule = ! empty( $schedule ) ? $schedule : $init_schedule;
					?>
                    <th><?php esc_html_e('Time Schedule Slots (for Interval types Only)', 'booking-and-appointment'); ?></th>
                    <td>
                        <table class="wpmajesty_single_slot wp-list-table widefat fixed striped table-view-list">
							<?php
							foreach( $schedule as $week => $data ) {
								$label = ucwords(str_replace('_', ' ', $week ));
							?>
                            <tr>
                                <td>
                                    <p class="wpmajesty_table_label"><?php echo esc_html($label); ?></p>
                                    <input type="time" name="wpmajesty_<?php echo esc_attr($week); ?>_schedule_from" value="<?php echo esc_attr($data['from']); ?>" />
                                    <span><?php esc_html_e('to', 'booking-and-appointment'); ?></span>
                                    <input type="time" name="wpmajesty_<?php echo esc_attr($week); ?>_schedule_to" value="<?php echo esc_attr($data['to']); ?>" />
                                </td>
                            </tr>
							<?php } ?>
                        </table>
                    </td>
                </tr>
                <tr>
					<?php
					$init_break_slots = array(
						'mon_break' => array(array('from' => '', 'to' => '')),
						'tue_break' => array(array('from' => '', 'to' => '')),
						'wed_break' => array(array('from' => '', 'to' => '')),
						'thu_break' => array(array('from' => '', 'to' => '')),
						'fri_break' => array(array('from' => '', 'to' => '')),
						'sat_break' => array(array('from' => '', 'to' => '')),
						'sun_break' => array(array('from' => '', 'to' => '')),
					);
					$break_slots = get_post_meta($post_id, 'wpmajesty_break_timing', true);
					$break_slots = ! empty( $break_slots ) ? $break_slots : $init_break_slots;
					?>
                    <th><?php esc_html_e('Breaks Schedule (for Interval types Only)', 'booking-and-appointment'); ?></th>
                    <td>
                        <table class="wpmajesty_single_slot wp-list-table widefat fixed striped table-view-list">
						<?php
						foreach( $break_slots as $day => $break_slot ) {
							$label = ucwords( str_replace( '_', ' ', $day ) );
						?>
                        <tr>
                            <th><?php echo esc_html( $label ); ?></th>
                            <td>
                                <table class="wpmajesty_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <tr>
                                        <th><?php esc_html_e('Starting Time', 'booking-and-appointment'); ?></th>
                                        <th><?php esc_html_e('Ending Time', 'booking-and-appointment'); ?></th>
                                        <th><?php esc_html_e('Action', 'booking-and-appointment'); ?></th>
                                    </tr>
                                    <?php
                                    foreach ( $break_slot as $key => $data ) {
                                        ?>
                                        <tr class="wpmajesty_slot">
                                            <td><input type="time" name="wpmajesty_<?php echo esc_attr( $day ) ?>_from[]" value="<?php echo esc_attr($data['from']); ?>" /></td>
                                            <td><input type="time" name="wpmajesty_<?php echo esc_attr( $day ) ?>_to[]" value="<?php echo esc_attr($data['to']); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash wpmajesty_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt wpmajesty_add_slot"></span>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </td>
                        </tr>
						<?php } ?>
                        </table>
                    </td>    
                </tr>
                <tr>
                    <th><?php esc_html_e('Holidays', 'booking-and-appointment'); ?></th>
                    <td class="wpmajesty_provider_holidays">
                        <?php $dates = get_post_meta($post_id, 'wpmajesty_provider_holidays', true);
                        $dates = !empty($dates) ? $dates : array('');
                        foreach ( $dates as $date ) { ?>
                            <div class="wpmajesty_providers_dates">
                                <input type="date" name="wpmajesty_provider_holidays[]" value="<?php echo esc_attr($date); ?>" />
                                    <span class="dashicons dashicons-trash wpmajesty_remove_date"></span>
                                    <span class="dashicons dashicons-plus-alt wpmajesty_add_date"></span>
                            </div>
                        <?php } ?>
                    </td>
                </tr>
				<tr>
					<?php 
					$avatar    = get_post_meta($post_id, 'wpmajesty_provider_avatar', true);
					$img_src = !empty( $avatar ) ? wp_get_attachment_url( $avatar ) : ''; 
					?>
					<th><label for="wpmajesty_provider_avatar"><?php esc_html_e( 'Avatar', 'booking-and-appointment' ); ?></label></th>
					<td>
						<div class="wpmajesty_provider_avatar_wrapper">
						<?php
						if ( ! empty( $img_src ) ) {
							printf('<img src="%s" class="wpmajesty_view_provider_avatar" width="100" />', esc_url( $img_src ) );
						}
						?>
						</div>
						<a href="#" class="button wpmajesty_upload_provider_avatar"><?php esc_attr_e( 'Upload', 'booking-and-appointment' ); ?></a>
						<a href="#" class="button wpmajesty_remove_provider_avatar"><?php esc_attr_e( 'Remove', 'booking-and-appointment' ); ?></a>
						<input type="hidden" name="wpmajesty_provider_avatar" id="wpmajesty_provider_avatar" value="<?php echo esc_attr( $avatar ); ?>" />
					</td>
				</tr>
            </table>
        </div>
            <?php
        }
        public static function wpmajesty_providers_save_rules( $post_id ) {
            if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
                return;
            }
            if ( !current_user_can('edit_post', $post_id) ) {
                return;
            }
			if ( ! isset( $_POST['wpmajesty_booking_providers_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['wpmajesty_booking_providers_nonce'] ) ), 'wpmajesty_booking_providers_nonce' ) ) {
				return;
			}
			if ( isset($_POST['wpmajesty_provider_user']) ) {
				update_post_meta($post_id, 'wpmajesty_provider_user', sanitize_text_field($_POST['wpmajesty_provider_user']));
			} else {
				update_post_meta($post_id, 'wpmajesty_provider_user', '');
			}
			if ( isset($_POST['wpmajesty_provider_services']) ) {
				$services = !empty($_POST['wpmajesty_provider_services']) ? $_POST['wpmajesty_provider_services'] : array();
				update_post_meta($post_id, 'wpmajesty_provider_services', $services);
			} else {
				update_post_meta($post_id, 'wpmajesty_provider_services', '');
			}
			$scheduled_days = array();
			$days = array('mon_schedule', 'tue_schedule', 'wed_schedule', 'thu_schedule', 'fri_schedule', 'sat_schedule', 'sun_schedule');
			foreach( $days as $day ) {
				if ( isset($_POST["wpmajesty_{$day}_schedule_from"]) ) {
					$from = sanitize_text_field($_POST["wpmajesty_{$day}_schedule_from"]);
				} else {
					$from = '';
				}
				if ( isset($_POST["wpmajesty_{$day}_schedule_to"]) ) {
					$to = sanitize_text_field($_POST["wpmajesty_{$day}_schedule_to"]);
				} else {
					$to = '';
				}
				$data = array('from' => $from, 'to' => $to);
				$scheduled_days[$day] = $data;
			}
			update_post_meta($post_id, 'wpmajesty_scheduled_days', $scheduled_days);
			$break_slots = array( 'mon_break', 'tue_break', 'wed_break', 'thu_break', 'fri_break', 'sat_break', 'sun_break' );
			$break_data  = array();
			foreach ( $break_slots as $day ) {
				$data     = array();
				$from_key = sprintf('wpmajesty_%s_from', $day);
				$to_key   = sprintf('wpmajesty_%s_to', $day);
				if ( isset( $_POST[ $from_key ] ) && isset( $_POST[ $to_key ] ) ) {
					foreach( $_POST[$from_key] as $key => $time ) {
						$data[] = array( 'from' => $time, 'to' => sanitize_text_field( $_POST[ $to_key ][ $key ] ) );
					}
					$break_data[ $day ] = $data;
				}
			}
			update_post_meta( $post_id, 'wpmajesty_break_timing', $break_data );
			if ( isset($_POST['wpmajesty_provider_holidays']) ) {
				update_post_meta($post_id, 'wpmajesty_provider_holidays', $_POST['wpmajesty_provider_holidays']);
			} else {
				update_post_meta($post_id, 'wpmajesty_provider_holidays', array());
			}
			if ( isset($_POST['wpmajesty_provider_avatar']) ) {
				update_post_meta($post_id, 'wpmajesty_provider_avatar', $_POST['wpmajesty_provider_avatar']);
			} else {
				update_post_meta($post_id, 'wpmajesty_provider_avatar', '');
			}
			wpmajesty_services_refresh_rules();
        }
		public static function wpmajesty_providers_trashed( $post_id ) {
			if ( get_post_type( $post_id ) === 'wpmajesty_providers' ) {
				wpmajesty_services_refresh_rules();
			}
		}
		public static function wpmajesty_providers_quick_action_link( $actions, $post ) {
			if ( $post->post_type === 'wpmajesty_providers' ) {
				unset($actions['inline hide-if-no-js']);
			}
			return $actions;
		}
 	}
 	new WPMAJESTY_Booking_Providers_Backend();
}