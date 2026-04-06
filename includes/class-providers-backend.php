<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if( !class_exists( 'BE_Booking_Providers_Backend' ) ) {
 	class BE_Booking_Providers_Backend {
        public static function be_providers_column( $columns ) {
            unset($columns['date']);
            $columns['be-customer'] = esc_html__('Customer', 'book-easy');
            $columns['be-service']  = esc_html__('Services', 'book-easy');
            $columns['date']        = esc_html__('Date', 'book-easy');
            return $columns;
        }
        public static function be_providers_column_data( $column_name, $post_id ) {
            $services  = get_post_meta($post_id, 'be_provider_services', true);
            $user_id   = get_post_meta($post_id, 'be_provider_user', true);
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
        public static function be_booking_providers_fields( $post ) {
            wp_nonce_field('be_booking_providers_nonce', 'be_booking_providers_nonce');
            $post_id = $post->ID;
			?>
            <div id="be-services-key" class="panel">
                <table class="form-table">
                <tr>
                <?php $user_id = get_post_meta($post_id,'be_provider_user', true); ?>
                    <th><?php esc_html_e('Set Customer', 'book-easy'); ?></th>
                    <td>
                        <select name="be_provider_user" class="regular-text">
                            <option value=""><?php esc_html_e('Choose provider', 'book-easy'); ?></option>
                        <?php
						foreach ( get_users(array( 'role__in' => array( 'booking-provider') )) as $user ) {
                            printf('<option value="%s" %s>%s</option>', esc_attr( $user->ID ), selected( $user->ID, $user_id, false ), esc_html( $user->display_name ) );
                        }
						?>
                        </select>
                    </td>
                </tr>
                <tr>
                <?php
				$services     = get_post_meta( $post_id,'be_provider_services', true );
                $services     = ! empty( $services ) ? $services : array();
                $args         = array( 'post_type' => 'be_services', 'post_status' => 'publish', 'posts_per_page' => -1 );
                $all_services = get_posts( $args );
				?>
                    <th><?php esc_html_e('Set Services', 'book-easy'); ?></th>
                    <td><label><select name="be_provider_services[]" class="be_choose_services" multiple>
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
					$schedule = get_post_meta($post_id, 'be_scheduled_days', true);
					$schedule = ! empty( $schedule ) ? $schedule : $init_schedule;
					?>
                    <th><?php esc_html_e('Time Schedule Slots (for Interval types Only)', 'book-easy'); ?></th>
                    <td>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
							<?php
							foreach( $schedule as $week => $data ) {
								$label = ucwords(str_replace('_', ' ', $week ));
							?>
                            <tr>
                                <td>
                                    <p class="be_table_label"><?php echo esc_html($label); ?></p>
                                    <input type="time" name="be_<?php echo esc_attr($week); ?>_schedule_from" value="<?php echo esc_attr($data['from']); ?>" />
                                    <span><?php esc_html_e('to', 'book-easy'); ?></span>
                                    <input type="time" name="be_<?php echo esc_attr($week); ?>_schedule_to" value="<?php echo esc_attr($data['to']); ?>" />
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
					$break_slots = get_post_meta($post_id, 'be_break_timing', true);
					$break_slots = ! empty( $break_slots ) ? $break_slots : $init_break_slots;
					?>
                    <th><?php esc_html_e('Breaks Schedule (for Interval types Only)', 'book-easy'); ?></th>
                    <td>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
						<?php
						foreach( $break_slots as $day => $break_slot ) {
							$label = ucwords( str_replace( '_', ' ', $day ) );
						?>
                        <tr>
                            <th><?php echo esc_html( $label ); ?></th>
                            <td>
                                <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
                                    <tr>
                                        <th><?php esc_html_e('Starting Time', 'book-easy'); ?></th>
                                        <th><?php esc_html_e('Ending Time', 'book-easy'); ?></th>
                                        <th><?php esc_html_e('Action', 'book-easy'); ?></th>
                                    </tr>
                                    <?php
                                    foreach ( $break_slot as $key => $data ) {
                                        ?>
                                        <tr class="be_slot">
                                            <td><input type="time" name="be_<?php echo esc_attr( $day ) ?>_from[]" value="<?php echo esc_attr($data['from']); ?>" /></td>
                                            <td><input type="time" name="be_<?php echo esc_attr( $day ) ?>_to[]" value="<?php echo esc_attr($data['to']); ?>" /></td>
                                            <td>
                                                <span class="dashicons dashicons-trash be_remove_slot"></span>
                                                <span class="dashicons dashicons-plus-alt be_add_slot"></span>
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
				<tr>
					<?php 
					$avatar    = get_post_meta($post_id, 'be_provider_avatar', true);
					$img_src = !empty( $avatar ) ? wp_get_attachment_url( $avatar ) : ''; 
					?>
					<th><label for="be_provider_avatar"><?php esc_html_e( 'Avatar', 'book-easy' ); ?></label></th>
					<td>
						<div class="be_provider_avatar_wrapper">
						<?php
						if ( ! empty( $img_src ) ) {
							printf('<img src="%s" class="be_view_provider_avatar" width="100" />', esc_url( $img_src ) );
						}
						?>
						</div>
						<a href="#" class="button be_upload_provider_avatar"><?php echo esc_attr( 'Upload', 'book-easy' ); ?></a>
						<a href="#" class="button be_remove_provider_avatar"><?php echo esc_attr( 'Remove', 'book-easy' ); ?></a>
						<input type="hidden" name="be_provider_avatar" id="be_provider_avatar" value="<?php echo esc_attr( $avatar ); ?>" />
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
			if ( ! isset( $_POST['be_booking_providers_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['be_booking_providers_nonce'] ) ), 'be_booking_providers_nonce' ) ) {
				return;
			}
			if ( isset($_POST['be_provider_user']) ) {
				update_post_meta($post_id, 'be_provider_user', sanitize_text_field($_POST['be_provider_user']));
			} else {
				update_post_meta($post_id, 'be_provider_user', '');
			}
			if ( isset($_POST['be_provider_services']) ) {
				$services = !empty($_POST['be_provider_services']) ? $_POST['be_provider_services'] : array();
				update_post_meta($post_id, 'be_provider_services', $services);
			} else {
				update_post_meta($post_id, 'be_provider_services', '');
			}
			$scheduled_days = array();
			$days = array('mon_schedule', 'tue_schedule', 'wed_schedule', 'thu_schedule', 'fri_schedule', 'sat_schedule', 'sun_schedule');
			foreach( $days as $day ) {
				if ( isset($_POST["be_{$day}_schedule_from"]) ) {
					$from = sanitize_text_field($_POST["be_{$day}_schedule_from"]);
				} else {
					$from = '';
				}
				if ( isset($_POST["be_{$day}_schedule_to"]) ) {
					$to = sanitize_text_field($_POST["be_{$day}_schedule_to"]);
				} else {
					$to = '';
				}
				$data = array('from' => $from, 'to' => $to);
				$scheduled_days[$day] = $data;
			}
			update_post_meta($post_id, 'be_scheduled_days', $scheduled_days);
			$break_slots = array( 'mon_break', 'tue_break', 'wed_break', 'thu_break', 'fri_break', 'sat_break', 'sun_break' );
			$break_data  = array();
			foreach ( $break_slots as $day ) {
				$data     = array();
				$from_key = sprintf('be_%s_from', $day);
				$to_key   = sprintf('be_%s_to', $day);
				if ( isset( $_POST[ $from_key ] ) && isset( $_POST[ $to_key ] ) ) {
					foreach( $_POST[$from_key] as $key => $time ) {
						$data[] = array( 'from' => $time, 'to' => sanitize_text_field( $_POST[ $to_key ][ $key ] ) );
					}
					$break_data[ $day ] = $data;
				}
			}
			update_post_meta( $post_id, 'be_break_timing', $break_data );
			if ( isset($_POST['be_provider_holidays']) ) {
				update_post_meta($post_id, 'be_provider_holidays', $_POST['be_provider_holidays']);
			} else {
				update_post_meta($post_id, 'be_provider_holidays', array());
			}
			if ( isset($_POST['be_provider_avatar']) ) {
				update_post_meta($post_id, 'be_provider_avatar', $_POST['be_provider_avatar']);
			} else {
				update_post_meta($post_id, 'be_provider_avatar', '');
			}
			be_services_refresh_rules();
        }
		public static function be_providers_trashed( $post_id ) {
			if ( get_post_type( $post_id ) === 'be_providers' ) {
				be_services_refresh_rules();
			}
		}
		public static function be_providers_quick_action_link( $actions, $post ) {
			if ( $post->post_type === 'be_providers' ) {
				unset($actions['inline hide-if-no-js']);
			}
			return $actions;
		}
 	}
 	new BE_Booking_Providers_Backend();
}