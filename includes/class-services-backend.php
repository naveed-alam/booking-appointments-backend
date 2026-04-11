<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if( !class_exists( 'BE_Booking_Services_Backend' ) ) {
 	class BE_Booking_Services_Backend {
        public static function be_services_column( $columns ) {
            unset($columns['date']);
            $columns['be_service_timing_type']  = esc_html__('Timing Type', 'book-easy');
            $columns['be_service_duration']     = esc_html__('Duration', 'book-easy');
            $columns['be_service_attendees']    = esc_html__('Capacity', 'book-easy');
            $columns['be_service_mult_booking'] = esc_html__('Multiple Booking', 'book-easy');
            $columns['be_service_price']        = sprintf('%s (%s)', esc_html__('Price', 'book-easy'), be_currency_format());
            $columns['date']                    = esc_html__('Date', 'book-easy');
            return $columns;
        }
        public static function be_services_column_data( $column_name, $post_id ) {
            $type          = get_post_meta($post_id, 'be_services_appointment_time_types', true);
            $duration      = '-';
            $price         = get_post_meta($post_id, 'be_service_price', true);
            $max_attendees = get_post_meta($post_id, 'be_interval_max_capacity', true);
            if ( $type === 'interval' ) {
                $duration = get_post_meta($post_id, 'be_interval_duration', true);
            } else if ( $type === 'custom' ) {
                $price         = '';
                $max_attendees = '-';
            }
            $multi_booking = get_post_meta($post_id, 'be_multiple_booking', true);
            switch ($column_name) {
                case 'be_service_timing_type':
                    echo esc_html( $type );
                    break;
                case 'be_service_duration':
                    echo esc_html( $duration );
                break;
                case 'be_service_attendees':
                    echo esc_html( $max_attendees );
                break;
                case 'be_service_mult_booking':
                    echo ! empty( $multi_booking ) ? esc_html( $multi_booking) : esc_html__( 'No', 'book-easy' );
                break;
                case 'be_service_price':
                    echo ! empty( $price ) ? esc_html__(be_currency_format( $price ) ) : '';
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
				<?php $slots = get_post_meta($post_id, 'be_service_weeks_timing', true); ?>
                <tr class="be_services_weeks"><th><?php esc_html_e('Time Slots', 'book-easy'); ?></th></tr>
				<?php
				$initSlots = array(
					'mon' => array(''),
					'tue' => array(''),
					'wed' => array(''),
					'thu' => array(''),
					'fri' => array(''),
					'sat' => array(''),
					'sun' => array(''),
				);
				$slots = ! empty( $slots ) ? $slots : $initSlots;
				foreach( $slots as $week => $slot ) {
				?>
                <tr class="be_services_weeks">
                    <th><?php echo esc_html(ucwords($week)); ?></th>
                    <td>
                        <table class="be_single_slot wp-list-table widefat fixed striped table-view-list">
							<tr>
								<th><?php esc_html_e('Starting Time', 'book-easy'); ?></th>
								<th><?php esc_html_e('Ending Time', 'book-easy'); ?></th>
								<th><?php esc_html_e('Capacity', 'book-easy'); ?></th>
								<th><?php printf('%s (%s)', esc_html__('Price', 'book-easy'), be_currency_format()); ?></th>
								<th><?php esc_html_e('Action', 'book-easy'); ?></th>
							</tr>
							<?php
							foreach ( $slot as $key => $data ) {
							   $from     = !empty($data['from']) ? $data['from'] : '';
							   $to       = !empty($data['to']) ? $data['to'] : '';
							   $capacity = !empty($data['capacity']) ? $data['capacity'] : '';
							   $price    = !empty($data['price']) ? $data['price'] : '';
							?>
							<tr class="be_slot">
								<td><input type="time" name="be_<?php echo esc_attr($week); ?>_availability_from[]" value="<?php echo esc_attr($from); ?>" /></td>
								<td><input type="time" name="be_<?php echo esc_attr($week); ?>_availability_to[]" value="<?php echo esc_attr($to); ?>" /></td>
								<td><input type="number" name="be_<?php echo esc_attr($week); ?>_capacity[]" min="0" value="<?php echo esc_attr($capacity); ?>" /></td>
								<td><input type="number" name="be_<?php echo esc_attr($week); ?>_price[]" min="0" step="any" value="<?php echo esc_attr($price); ?>" /></td>
								<td>
									<span class="dashicons dashicons-trash be_remove_slot"></span>
									<span class="dashicons dashicons-plus-alt be_add_slot"></span>
								</td>
							</tr>
							<?php
							}
						?>
                        </table>
                    </td>
                </tr>
				<?php } ?>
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
                    <td>
						<select name="be_timing_format" class="regular-text">
                        	<option value="12" <?php selected('12', $value); ?>><?php esc_html_e('12 Hours', 'book-easy'); ?></option>
                       		<option value="24" <?php selected('24', $value); ?>><?php esc_html_e('24 Hours', 'book-easy'); ?></option>
                    	</select>
					</td>
                </tr>
				<tr class="be_service_form_id">
                <?php
					$value = get_post_meta($post_id, 'be_service_form_id', true);
					$forms = get_posts( array( 'post_type' => 'wpb-booking-form', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
					?>
                    <th><?php esc_html_e('Time Format', 'book-easy'); ?></th>
                    <td>
						<select name="be_service_form_id" class="regular-text">
							<?php
								printf( '<option value="">%s</option>', esc_html__( 'Choose Form', 'book-easy') );
							if ( ! empty( $forms ) ) {
								foreach( $forms as $form ) {
									printf( '<option value="%s" %s>%s</option>', $form->ID, selected( $form->ID, $value ), $form->post_title );
								}
							}
							?>
                    	</select>
					</td>
                </tr>
				<tr>
					<?php 
					$avatar  = get_post_meta($post_id, 'be_service_logo', true);
					$img_src = !empty( $avatar ) ? wp_get_attachment_url( $avatar ) : ''; 
					?>
					<th><label for="be_service_logo"><?php esc_html_e( 'Logo', 'book-easy' ); ?></label></th>
					<td>
						<div class="be_service_logo_wrapper">
						<?php
						if ( ! empty( $img_src ) ) {
							printf('<img src="%s" class="be_view_service_logo" width="100" />', esc_url( $img_src ) );
						}
						?>
						</div>
						<a href="#" class="button be_upload_service_logo"><?php echo esc_attr( 'Upload', 'book-easy' ); ?></a>
						<a href="#" class="button be_remove_service_logo"><?php echo esc_attr( 'Remove', 'book-easy' ); ?></a>
						<input type="hidden" name="be_service_logo" id="be_service_logo" value="<?php echo esc_attr( $avatar ); ?>" />
					</td>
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
			if ( ! isset( $_POST['be_booking_services_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['be_booking_services_nonce'] ) ), 'be_booking_services_nonce' ) ) {
				return;
			}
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
			if ( isset($_POST['be_service_logo']) ) {
				update_post_meta($post_id, 'be_service_logo', $_POST['be_service_logo']);
			} else {
				update_post_meta($post_id, 'be_service_logo', '');
			}
			if ( isset($_POST['be_service_form_id']) ) {
				update_post_meta($post_id, 'be_service_form_id', $_POST['be_service_form_id']);
			} else {
				update_post_meta($post_id, 'be_service_form_id', '');
			}
			$weeks_data = array();
			$days       = array('mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun' );
			foreach( $days as $day ) {
				if ( isset($_POST["be_{$day}_availability_from"]) && isset($_POST["be_{$day}_availability_to"]) ) {
					$data = array();
					foreach ( $_POST["be_{$day}_availability_from"] as $key => $time ) {
						$data[] = array(
							'from'     => $time,
							'to'       => sanitize_text_field($_POST["be_{$day}_availability_to"][$key]),
							'capacity' => sanitize_text_field($_POST["be_{$day}_capacity"][$key]),
							'price'    => sanitize_text_field($_POST["be_{$day}_price"][$key])
						);
					}
					if ( ! empty( $data ) ) {
						$weeks_data[ $day ] = $data;
					} else {
						$weeks_data[ $day ] = array();
					}
				}
			}
			update_post_meta( $post_id, 'be_service_weeks_timing', $weeks_data );
			be_services_refresh_rules();
		}
		public static function be_service_trashed( $post_id ) {
			if ( get_post_type( $post_id ) === 'be_services' ) {
				be_services_refresh_rules();
			}
		}
		public static function be_service_quick_action_link( $actions, $post ) {
			if ( $post->post_type === 'be_services' ) {
				unset($actions['inline hide-if-no-js']);
			}
			return $actions;
		}
 	}
 	new BE_Booking_Services_Backend();
}