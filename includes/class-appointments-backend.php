<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if( !class_exists( 'BE_Booking_Appointments_Backend' ) ) {
 	class BE_Booking_Appointments_Backend {
 	    public static function be_appointments_column( $columns ) {
            unset($columns['date']);
            $columns['be_type'] = esc_html__('Type', 'book-easy');
            $columns['be_customer'] = esc_html__('Customer', 'book-easy');
            $columns['be_service'] = esc_html__('Service', 'book-easy');
            $columns['be_provider'] = esc_html__('Provider', 'book-easy');
			$columns['be_capacity'] = esc_html__('Used Capacity', 'book-easy');
			$columns['be_price'] = esc_html__('Price', 'book-easy');
            $columns['date'] = esc_html__('Date', 'book-easy');
            return $columns;
        }
        public static function be_appointments_column_data( $column_name, $post_id ) {
            $type = get_post_meta($post_id, 'be_appointment_timing_type', true);
            $type = !empty($type) ? $type : '-';
            $service_id = get_post_meta($post_id, 'be_appointment_service_id', true);
            $service = !empty($service_id) ? esc_html__(get_the_title($service_id)) : '';
            $provider_id = get_post_meta($post_id, 'be_appointment_provider_id', true);
            $provider = !empty($provider_id) ? esc_html__(get_the_title($provider_id)) : '';
            $user_id = get_post_meta($post_id,'be_appointment_user', true);
            $user_name = !empty($user_id) ? esc_html__(get_user_by('id', $user_id)->display_name, 'book-easy') : '--';
            switch ($column_name) {
                case 'be_type':
                    esc_html_e($type);
                    break;
                case 'be_customer':
                    esc_html_e($user_name);
                    break;
                case 'be_service':
                    esc_html_e($service);
                    break;
                case 'be_provider':
                    esc_html_e($provider);
                    break;
				case 'be_capacity':
					esc_html_e(get_post_meta($post_id, 'be_appointment_booking_quantity', true));
					break;
				case 'be_price':
					esc_html_e(be_currency_format(get_post_meta($post_id, 'be_appointment_price', true)));
					break;
            }
        }
        public static function be_booking_appointments_fields( $post ) {
            wp_nonce_field('be_booking_appointments_nonce', 'be_booking_appointments_nonce');
            $post_id = $post->ID;
			$total_price = 0;
			?>
            <div id="be-services-key" class="panel">
                <table class="form-table">
                    <tr>
						<?php $type = get_post_meta($post_id, 'be_appointment_timing_type', true); ?>
                        <th><?php esc_html_e('Date Type', 'book-easy'); ?></th>
                        <td><select name="be_appointment_timing_type" class="regular-text be_appointment_timing_type">
                            <option value="custom" <?php selected('custom', $type); ?>><?php esc_html_e('Custom Time Slot', 'book-easy'); ?></option>
                            <option value="interval" <?php selected('interval', $type); ?>><?php esc_html_e('Interval Time Slot', 'book-easy'); ?></option>
                            <option value="date" <?php selected('date', $type); ?>><?php esc_html_e('Date', 'book-easy'); ?></option>
                        </select></td>
                    </tr>
                    <tr>
                    <?php
					$service_id = get_post_meta($post_id, 'be_appointment_service_id', true);
                    $args = array( 'post_type' => 'be_services', 'post_status' => 'publish', 'posts_per_page' => -1, 'meta_key');
                    $services = get_posts($args); ?>
                        <th><?php esc_html_e('Service ID', 'book-easy'); ?></th>
                        <td><select name="be_appointment_service_id" class="regular-text">
                            <?php if ( !empty($services) ) {
                                foreach ( $services as $service ) { ?>
                                <option value="<?php echo esc_attr($service->ID) ?>" <?php selected($service->ID, $service_id); ?>><?php esc_html_e($service->post_title, 'book-easy'); ?></option>
                                <?php }
                            } ?>
                        </select></td>
                    </tr>
                    <tr>
                    <?php
					$provider_id = get_post_meta($post_id, 'be_appointment_provider_id', true);
                    $args = array( 'post_type' => 'be_providers', 'post_status' => 'publish', 'posts_per_page' => -1, 'meta_key');
                    $providers = get_posts($args); ?>
                        <th><?php esc_html_e('Provider ID', 'book-easy'); ?></th>
                        <td><select name="be_appointment_provider_id" class="regular-text">
                        <?php if ( !empty($providers) ) {
                                foreach ( $providers as $provider ) { ?>
                                <option value="<?php echo esc_attr($provider->ID) ?>" <?php selected($provider->ID, $provider_id); ?>><?php esc_html_e($provider->post_title, 'book-easy'); ?></option>
                                <?php }
                            } ?>
                        </select></td>
                    </tr>
					<?php
						$price = get_post_meta($post_id, 'be_appointment_price', true);
						$price = !empty($price) ? $price : 0;
						$date = get_post_meta($post_id, 'be_appointment_booking_date', true);
						$capacity = get_post_meta($post_id, 'be_appointment_booking_quantity', true);
						$capacity = !empty($capacity) ? $capacity : 0;
						$total_price = $price * $capacity;
					?>
					<tr>
						<th><?php esc_html_e('Date', 'book-easy'); ?></th>
						<td><input type="date" name="be_appointment_booking_date" class="regular-text" value="<?php echo esc_attr($date); ?>" /></td>
					</tr>
					<tr>
						<th><?php esc_html_e('Booking Capacity', 'book-easy'); ?></th>
						<td><input type="number" name="be_appointment_booking_quantity" class="regular-text" value="<?php echo esc_attr($capacity); ?>" /></td>
					</tr>
					 <tr>
                        <th><?php printf('%s (%s)', esc_html_e('Price', 'book-easy'), be_currency_format()); ?></th>
                        <td><input type="number" name="be_appointment_price" class="regular-text" step="any" value="<?php echo esc_attr($price); ?>" /></td>
                    </tr>
					<?php if ( 'custom' == $type || 'interval' == $type ) { ?>
					<tr>
						<th><?php esc_html_e('Start Time', 'book-easy'); ?></th>
						<?php $from = get_post_meta($post_id, 'be_appointment_booking_date_slot_from_time', true); ?>
						<td><input type="time" name="be_appointment_booking_date_slot_from_time" value="<?php echo esc_attr($from); ?>" /></td>
					</tr>
					<tr>
						<th><?php esc_html_e('End Time', 'book-easy'); ?></th>
						<?php $to = get_post_meta($post_id, 'be_appointment_booking_date_slot_to_time', true); ?>
						<td><input type="time" name="be_appointment_booking_date_slot_to_time" value="<?php echo esc_attr($to); ?>" /></td>
					</tr>
					<?php } ?>
					 <tr>
                        <th><?php printf('%s (%s)', esc_html_e('Total Price', 'book-easy'), be_currency_format()); ?></th>
                        <td><input type="number" name="be_appointment_total_price" class="regular-text" step="any" value="<?php echo esc_attr($total_price); ?>" /></td>
                    </tr>
					<?php
					$user_id = get_post_meta($post_id,'be_appointment_user', true);
					if ( !empty($user_id) ) {
					?>
                    <tr>
                        <th><?php esc_html_e('Appointment User', 'book-easy'); ?></th>
                        <td>
							<?php esc_html_e(get_user_by('id', $user_id)->display_name); ?>
                        </td>
                    </tr>
                    <?php
					}
			$all_settings = get_option('be_general_settings');
			$auto_complete_appointment = !empty($all_settings['be_autocomplete_appointments']) ? $all_settings['be_autocomplete_appointments'] : ''; 
			$cancellation_appointment = !empty($all_settings['be_booking_cancellation_by_provider']) ? $all_settings['be_booking_cancellation_by_provider'] : '';
			$user = wp_get_current_user();
    		$roles = ( array ) $user->roles;
					$status = get_post_meta($post_id,'be_appointment_status', true); ?>
					<tr>
                        <th><?php esc_html_e('Appointment Status', 'book-easy'); ?></th>
                        <td><select name="be_appointment_status" class="regular-text">
                            <option value="pending" <?php selected('pending', $status); ?>><?php esc_html_e('Pending', 'book-easy'); ?></option>
                            <option value="processing" <?php selected('processing', $status); ?>><?php esc_html_e('Processing', 'book-easy'); ?></option>
                            <option value="confirmation" <?php selected('confirmation', $status); ?>><?php esc_html_e('Confirmation', 'book-easy'); ?></option>
							<?php if ( in_array('administrator', $roles) || ('provider-complete' == $auto_complete_appointment && in_array('booking-provider', $roles)) ) { ?>
                            <option value="completed" <?php selected('completed', $status); ?>><?php esc_html_e('Completed', 'book-easy'); ?></option>
							<?php }
							if ( in_array('administrator', $roles) || ('anytime' == $cancellation_appointment && in_array('booking-provider', $roles)) ) { ?>
							?>
                            <option value="cancelled" <?php selected('cancelled', $status); ?>><?php esc_html_e('Cancelled', 'book-easy'); ?></option>
							<?php } ?>
							<option value="refunded" <?php selected('refunded', $status); ?>><?php esc_html_e('Refunded', 'book-easy'); ?></option>
							<option value="failed" <?php selected('failed', $status); ?>><?php esc_html_e('Failed', 'book-easy'); ?></option>
                        </select></td>
                    </tr>
					<tr><th colspan="2"><?php esc_html_e('Form Data', 'book-easy') ?></th></tr>
					<?php
					$formdata = get_post_meta($post_id, 'be_form_data', true);
					if ( !empty($formdata) ) {
						foreach ( $formdata as $data ) {
							$type = !empty($data['type']) ? $data['type'] : '';
							$generallabel = !empty($data['generallabel']) ? $data['generallabel'] : '';
							$value = !empty($data['value']) ? $data['value'] : '';
							$checkboxesData = !empty($data['checkboxesData']) ? $data['checkboxesData'] : array();
							if ( 'select' == $type || 'radio' == $type ) {
								if ( empty($value) ) {
									continue;
								}
							?>
							 <tr>
								<th><?php esc_html_e($generallabel, 'book-easy'); ?></th>
								<td><?php printf('%s', $value); ?></td>
							</tr>
							<?php } else if ( 'checkbox' == $type ) { ?>
								<tr><th><?php esc_html_e($generallabel, 'book-easy'); ?></th>
									<td>
							<?php if ( !empty($checkboxesData) ) {
								$checkboxesData = array_filter($checkboxesData);
								foreach ( $checkboxesData as $checkbox ) {
									$lab = !empty($checkbox['label']) ? $checkbox['label'] : '';
									$val = !empty($checkbox['value']) ? $checkbox['value'] : '';
									?>
									<p><?php printf('%s : %s', $lab, $val); ?></p>
							<?php }
							}
							echo '</td></tr>';
						} else {
							if ( empty($value) ) {
								continue;
							}
						?>
							<tr>
								<th><?php esc_html_e($generallabel, 'book-easy'); ?></th>
								<td><?php printf('%s', $value); ?></td>
							</tr>
					<?php }}} ?>
                </table>
            </div>
            <?php
        }
        public static function be_appointments_save_rules( $post_id ) {
            if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
                return;
            }
            if ( !current_user_can('edit_post', $post_id) ) {
                return;
            }
            if ( isset($_POST['be_appointment_timing_type']) ) {
				update_post_meta($post_id, 'be_appointment_timing_type', sanitize_text_field($_POST['be_appointment_timing_type']));
			} else {
				update_post_meta($post_id, 'be_appointment_timing_type', '');
			}
			if ( isset($_POST['be_appointment_service_id']) ) {
				update_post_meta($post_id, 'be_appointment_service_id', sanitize_text_field($_POST['be_appointment_service_id']));
			} else {
				update_post_meta($post_id, 'be_appointment_service_id', '');
			}
			if ( isset($_POST['be_appointment_provider_id']) ) {
				update_post_meta($post_id, 'be_appointment_provider_id', sanitize_text_field($_POST['be_appointment_provider_id']));
			} else {
				update_post_meta($post_id, 'be_appointment_provider_id', '');
			}
			if ( isset($_POST['be_appointment_price']) ) {
				update_post_meta($post_id, 'be_appointment_price', sanitize_text_field($_POST['be_appointment_price']));
			} else {
				update_post_meta($post_id, 'be_appointment_price', '');
			}
			if ( isset($_POST['be_appointment_booking_date']) ) {
				update_post_meta($post_id, 'be_appointment_booking_date', sanitize_text_field($_POST['be_appointment_booking_date']));
			} else {
				update_post_meta($post_id, 'be_appointment_booking_date', '');
			}
			if ( isset($_POST['be_appointment_booking_quantity']) ) {
				update_post_meta($post_id, 'be_appointment_booking_quantity', sanitize_text_field($_POST['be_appointment_booking_quantity']));
			} else {
				update_post_meta($post_id, 'be_appointment_booking_quantity', '');
			}
			if ( isset($_POST['be_appointment_total_price']) ) {
				update_post_meta($post_id, 'be_appointment_total_price', sanitize_text_field($_POST['be_appointment_total_price']));
			} else {
				update_post_meta($post_id, 'be_appointment_total_price', '');
			}
			if ( isset($_POST['be_appointment_booking_date_slot_from_time']) ) {
				update_post_meta($post_id, 'be_appointment_booking_date_slot_from_time', sanitize_text_field($_POST['be_appointment_booking_date_slot_from_time']));
			} else {
				update_post_meta($post_id, 'be_appointment_booking_date_slot_from_time', '');
			}
			if ( isset($_POST['be_appointment_booking_date_slot_to_time']) ) {
				update_post_meta($post_id, 'be_appointment_booking_date_slot_to_time', sanitize_text_field($_POST['be_appointment_booking_date_slot_to_time']));
			} else {
				update_post_meta($post_id, 'be_appointment_booking_date_slot_to_time', '');
			}
			if ( isset($_POST['be_appointment_status']) ) {
				update_post_meta($post_id, 'be_appointment_status', sanitize_text_field($_POST['be_appointment_status']));
				$form_data = get_post_meta($post_id, 'be_form_data', true);
				$email = !empty($form_data[1]['value']) ? $form_data[1]['value'] : '';
				be_send_email( $post_id, $email );
			} else {
				update_post_meta($post_id, 'be_appointment_status', '');
			}
        }
 	}
 	new BE_Booking_Appointments_Backend();
}