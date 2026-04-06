<?php
defined( 'ABSPATH' ) || exit;
if( ! class_exists('BE_Booking_Settings') ) {
	class BE_Booking_Settings {
		public function __construct() {
			$current = isset( $_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'general-settings';
	        $tabs = array(
				'general-settings'        => esc_html__('General Settings', 'book-easy'),
				'labels-settings'         => esc_html__('Labels', 'book-easy'),
				'display-settings'        => esc_html__('Display Settings', 'book-easy'),
				'email-template'          => esc_html__('Email Template Settings', 'book-easy'),
				'client-email-settings'   => esc_html__('Client Email Settings', 'book-easy'),
				'provider-email-settings' => esc_html__('Provider Email Settings', 'book-easy'),
				'integrations'            => esc_html__('Integrations', 'book-easy'),
				'quick-help'              => esc_html__('Quick Help', 'book-easy'),
	        );
	        self::be_init_tabs( apply_filters('be_general_settings', $tabs) );
	        self::be_current_tab( apply_filters('be_current_setting_tab', $current) );
		}
		public static function be_init_tabs( $tabs = array() ) {
	        $current = isset($_GET['tab']) ? $_GET['tab'] : 'general-settings';
	        echo '<h5 class="nav-tab-wrapper">';
	        foreach( $tabs as $tab => $name ) {
				$class = ($tab === $current) ? 'nav-tab-active' : '';
				printf('<a class="nav-tab %s" href="%s">%s</a>',
				esc_attr( $class ), esc_url( admin_url("admin.php?page=be-booking-calender&tab={$tab}") ), esc_html( $name ) );
	        }
	        echo '</h5>';
	    }
	    public static function be_current_tab( $current = 'general-settings' ) {
	        switch( $current ) {
				case 'general-settings':
					self::be_general_settings();
					break;
				case 'labels-settings':
					self::be_labels_settings();
					break;
				case 'display-settings':
					self::be_display_settings();
					break;
				case 'client-email-settings':
					self::be_client_email_settings();
					break;
				case 'provider-email-settings':
					self::be_provider_email_settings();
					break;
				case 'email-template':
					self::be_email_template();
					break;
				case 'integrations':
					self::be_integrations();
					break;
				case 'quick-help':
					self::be_quick_help();
					break;
				default:
					self::be_general_settings();
					break;
            }
	    }
	    public static function be_general_settings() { ?>
	    	<form method="post" action="options.php">
				<?php settings_errors();
				settings_fields('be_book_settings');
				do_settings_sections('be_book_settings');
				$all_settings = get_option('be_general_settings');
				?>
				<h3><?php esc_html_e( 'Booking Calender Basic Settings', 'book-easy' ); ?></h3>
				<table class="form-table">
					<tr>
					<?php $value = ! empty( $all_settings['be_week_start'] ) ? $all_settings['be_week_start'] : ''; ?>
						<th><label for="be_week_start"><?php esc_html_e('Set Month Starting Week', 'book-easy'); ?></label></th>
						<td><select name="be_general_settings[be_week_start]" class="regular-text" id="be_week_start">
							<option value="0" <?php selected( 0, $value ); ?>><?php esc_html_e( 'Sunday', 'book-easy' ); ?></option>
                            <option value="1" <?php selected( 1, $value ); ?>><?php esc_html_e( 'Monday', 'book-easy' ); ?></option>
                            <option value="2" <?php selected( 2, $value ); ?>><?php esc_html_e( 'Tuesday', 'book-easy' ); ?></option>
                            <option value="3" <?php selected( 3, $value ); ?>><?php esc_html_e( 'Wednesday', 'book-easy' ); ?></option>
                            <option value="4" <?php selected( 4, $value ); ?>><?php esc_html_e( 'Thursday', 'book-easy' ); ?></option>
                            <option value="5" <?php selected( 5, $value ); ?>><?php esc_html_e( 'Friday', 'book-easy' ); ?></option>
                            <option value="6" <?php selected( 6, $value ); ?>><?php esc_html_e( 'Saturday', 'book-easy' ); ?></option>
                        </select>
						</td>
                    </tr>
                    <tr>
					<?php $value = ! empty( $all_settings['be_week_labels'] ) ? $all_settings['be_week_labels'] : ''; ?>
						<th><label for="be_week_labels"><?php esc_html_e( 'Calender Header Weeks Labels', 'book-easy' ); ?></label></th>
						<td><select name="be_general_settings[be_week_labels]" class="regular-text" id="be_week_labels">
                            <option value="full-labels" <?php selected( 'full-labels', $value ); ?>><?php esc_html_e( 'Full Labels', 'book-easy' ); ?></option>
                            <option value="short-labels" <?php selected( 'short-labels', $value ); ?>><?php esc_html_e( 'Short Labels', 'book-easy' ); ?></option>
                        </select>
						</td>
					</tr>
					<tr>
					<?php $value = ! empty( $all_settings['be_month_labels'] ) ? $all_settings['be_month_labels'] : ''; ?>
						<th><label for="be_month_labels"><?php esc_html_e( 'Month Labels', 'book-easy' ); ?></label></th>
						<td>
							<select name="be_general_settings[be_month_labels]" class="regular-text" id="be_month_labels">
								<option value="full-labels" <?php selected( 'full-labels', $value ); ?>><?php esc_html_e( 'Full Labels', 'book-easy' ); ?></option>
								<option value="short-labels" <?php selected( 'short-labels', $value ); ?>><?php esc_html_e( 'Short Labels', 'book-easy' ); ?></option>
							</select>
						</td>
					</tr>
					<tr>
					<?php $value = ! empty( $all_settings['be_currency_symbol'] ) ? $all_settings['be_currency_symbol'] : ''; ?>
						<th><label for="be_currency_symbol"><?php esc_html_e('Set Currency Symbol', 'book-easy'); ?></label></th>
						<td><select name="be_general_settings[be_currency_symbol]" class="regular-text" id="be_currency_symbol">
						<?php foreach ( be_currencies() as $key => $currency ) {
							printf( '<option value="%s" %s>%s</option>', esc_attr($currency['currency_symbol']), selected( $currency['currency_symbol'], $value ), esc_html( $currency['currency_name'] ) );
						} ?>
                        </select>
						</td>
					</tr>
					<tr>
					<?php $value = ! empty($all_settings['be_currency_position']) ? $all_settings['be_currency_position'] : ''; ?>
						<th><label for="be_currency_position"><?php esc_html_e('Set Currency Position', 'book-easy'); ?></label></th>
						<td><select name="be_general_settings[be_currency_position]" class="regular-text" id="be_currency_position">
							<option value="left" <?php selected('left', $value); ?>><?php esc_html_e('Left', 'book-easy'); ?></option>
							<option value="right" <?php selected('right', $value); ?>><?php esc_html_e('Right', 'book-easy'); ?></option>
                        </select>
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_settings['be_autocomplete_appointments']) ? $all_settings['be_autocomplete_appointments'] : ''; ?>
						<th><label for="be_autocomplete_appointments"><?php esc_html_e('Autocomplete Appointments', 'book-easy'); ?></label></th>
						<td><select name="be_general_settings[be_autocomplete_appointments]" class="regular-text" id="be_autocomplete_appointments">
                            <option value="no" <?php selected('no', $value); ?>><?php esc_html_e('No', 'book-easy'); ?></option>
                            <option value="yes" <?php selected('yes', $value); ?>><?php esc_html_e('Yes', 'book-easy'); ?></option>
							<option value="provider-complete" <?php selected('provider-complete', $value); ?>><?php esc_html_e('Provider Complete Its Own Appointments', 'book-easy'); ?></option>
							<option value="after-hours" <?php selected('after-hours', $value); ?>><?php esc_html_e('Complete After Hours', 'book-easy'); ?></option>
                        </select>
						</td>
					</tr>
					<tr>
				<?php $value = !empty($all_settings['be_autocomplete_hours']) ? $all_settings['be_autocomplete_hours'] : ''; ?>
						<th><label for="be_autocomplete_hours"><?php esc_html_e('Autocomplete Hours', 'book-easy'); ?></label></th>
						<td><input type="number" name="be_general_settings[be_autocomplete_hours]" class="regular-text" value="<?php echo esc_attr($value); ?>" id="be_cancel_unpaidappointments_after_mnts" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_settings['be_booking_cancellation']) ? $all_settings['be_booking_cancellation'] : ''; ?>
						<th><label for="be_booking_cancellation"><?php esc_html_e('Appointment Cancellation', 'book-easy'); ?></label></th>
						<td><select name="be_general_settings[be_booking_cancellation]" class="regular-text" id="be_month_labels">
                            <option value="anytime" <?php selected('anytime', $value); ?>><?php esc_html_e('Cancel Anytime', 'book-easy'); ?></option>
                            <option value="not-allowed" <?php selected('not-allowed', $value); ?>><?php esc_html_e('Cancellation Not Allowed', 'book-easy'); ?></option>
							<option value="before-hours" <?php selected('before-hours', $value); ?>><?php esc_html_e('Cancel Before Hours', 'book-easy'); ?></option>
                        </select>
						</td>
					</tr>
					<tr>
				<?php $value = !empty($all_settings['be_cancel_appointment_before_hours']) ? $all_settings['be_cancel_appointment_before_hours'] : ''; ?>
						<th><label for="be_cancel_appointment_before_hours"><?php esc_html_e('Cancel Before Hours', 'book-easy'); ?></label></th>
						<td><input type="number" name="be_general_settings[be_cancel_appointment_before_hours]" class="regular-text" value="<?php echo esc_attr($value); ?>" id="be_cancel_appointment_before_hours" />
						</td>
					</tr>
						<tr>
					<?php $value = !empty($all_settings['be_booking_cancellation_by_provider']) ? $all_settings['be_booking_cancellation_by_provider'] : ''; ?>
						<th><label for="be_booking_cancellation_by_provider"><?php esc_html_e('Appointment Cancellation By Provider', 'book-easy'); ?></label></th>
						<td><select name="be_general_settings[be_booking_cancellation_by_provider]" class="regular-text" id="be_month_labels">
                            <option value="anytime" <?php selected('anytime', $value); ?>><?php esc_html_e('Cancel Anytime', 'book-easy'); ?></option>
                            <option value="not-allowed" <?php selected('not-allowed', $value); ?>><?php esc_html_e('Cancellation Not Allowed', 'book-easy'); ?></option>
                        </select>
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
			<?php
		}
		public static function be_display_settings() { ?>
	    	<form method="post" action="options.php">
				<?php settings_errors();
				settings_fields('be_display_settings');
				$all_display = get_option('be_all_display_settings');
				do_settings_sections('be_display_settings'); ?>
				<h3><?php esc_html_e('Display Settings', 'book-easy'); ?></h3>
				<table class="form-table">
                    <tr>
					<?php $value = !empty($all_display['be_display_header_bg_color']) ? $all_display['be_display_header_bg_color'] : ''; ?>
						<th><label for="be_display_header_bg_color"><?php esc_html_e('Header Color', 'book-easy'); ?></label></th>
						<td><input name="be_all_display_settings[be_display_header_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_header_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_header_text_color']) ? $all_display['be_display_header_text_color'] : ''; ?>
						<th><label for="be_display_header_text_color"><?php esc_html_e('Header Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_header_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_header_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_border_color']) ? $all_display['be_display_border_color'] : ''; ?>
						<th><label for="be_display_border_color"><?php esc_html_e('Border Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_border_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_border_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_available_date_bg_color']) ? $all_display['be_display_available_date_bg_color'] : ''; ?>
						<th><label for="be_display_available_date_bg_color"><?php esc_html_e('Date Slots Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_available_date_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_available_date_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_available_date_text_color']) ? $all_display['be_display_available_date_text_color'] : ''; ?>
						<th><label for="be_display_available_date_text_color"><?php esc_html_e('Date Slots Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_available_date_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_available_date_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_available_date_hover_color']) ? $all_display['be_display_available_date_hover_color'] : ''; ?>
						<th><label for="be_display_available_date_hover_color"><?php esc_html_e('Date Slots Hover Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_available_date_hover_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_available_date_hover_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_available_date_hover_text_color']) ? $all_display['be_display_available_date_hover_text_color'] : ''; ?>
						<th><label for="be_display_available_date_hover_text_color"><?php esc_html_e('Date Slots Hover Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_available_date_hover_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_available_date_hover_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_unavailable_bg_color']) ? $all_display['be_display_unavailable_bg_color'] : ''; ?>
						<th><label for="be_display_unavailable_bg_color"><?php esc_html_e('Unavailable Date Slots Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_unavailable_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_unavailable_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_unavailable_text_color']) ? $all_display['be_display_unavailable_text_color'] : ''; ?>
						<th><label for="be_display_unavailable_text_color"><?php esc_html_e('Unavailable Date Slots Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_unavailable_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_unavailable_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_current_date_color']) ? $all_display['be_display_current_date_color'] : ''; ?>
						<th><label for="be_display_current_date_color"><?php esc_html_e('Current Date Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_current_date_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_current_date_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_current_date_text_color']) ? $all_display['be_display_current_date_text_color'] : ''; ?>
						<th><label for="be_display_current_date_text_color"><?php esc_html_e('Current Date Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_current_date_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_current_date_text_color" />
						</td>
					</tr>
					
					
					<tr>
					<?php $value = !empty($all_display['be_display_selected_date_bg_color']) ? $all_display['be_display_selected_date_bg_color'] : ''; ?>
						<th><label for="be_display_bg_date_text_color"><?php esc_html_e('Selected Date Background Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_selected_date_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_selected_date_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_selected_date_text_color']) ? $all_display['be_display_selected_date_text_color'] : ''; ?>
						<th><label for="be_display_selected_date_text_color"><?php esc_html_e('Selecetd Date Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_selected_date_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_current_date_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_slot_init_bg_color']) ? $all_display['be_display_slot_init_bg_color'] : ''; ?>
						<th><label for="be_display_slot_init_bg_color"><?php esc_html_e('Timing Slots Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_slot_init_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_slot_init_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_slot_init_text_color']) ? $all_display['be_display_slot_init_text_color'] : ''; ?>
						<th><label for="be_display_slot_init_text_color"><?php esc_html_e('Timing Slots Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_slot_init_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_slot_init_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_slot_selection_bg_color']) ? $all_display['be_display_slot_selection_bg_color'] : ''; ?>
						<th><label for="be_display_slot_selection_bg_color"><?php esc_html_e('Time Slot Selected Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_slot_selection_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_slot_selection_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_slot_selection_text_color']) ? $all_display['be_display_slot_selection_text_color'] : ''; ?>
						<th><label for="be_display_slot_selection_text_color"><?php esc_html_e('Time Slot Selected Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_slot_selection_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_slot_selection_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_timing_slot_hover_bg_color']) ? $all_display['be_display_timing_slot_hover_bg_color'] : ''; ?>
						<th><label for="be_display_timing_slot_hover_bg_color"><?php esc_html_e('Timing Slot Hover Background Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_timing_slot_hover_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_timing_slot_hover_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_timing_slot_hover_text_color']) ? $all_display['be_display_timing_slot_hover_text_color'] : ''; ?>
						<th><label for="be_display_timing_slot_hover_text_color"><?php esc_html_e('Timing Slot Hover Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_timing_slot_hover_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_timing_slot_hover_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_submit_button_bg_color']) ? $all_display['be_display_submit_button_bg_color'] : ''; ?>
						<th><label for="be_display_submit_button_bg_color"><?php esc_html_e('Submit Button Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_submit_button_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_submit_button_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_submit_button_text_color']) ? $all_display['be_display_submit_button_text_color'] : ''; ?>
						<th><label for="be_display_submit_button_text_color"><?php esc_html_e('Submit Button Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_submit_button_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_submit_button_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_loader_color']) ? $all_display['be_display_loader_color'] : ''; ?>
						<th><label for="be_display_loader_color"><?php esc_html_e('Loader Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_loader_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_loader_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_navigation_color']) ? $all_display['be_display_navigation_color'] : ''; ?>
						<th><label for="be_display_navigation_color"><?php esc_html_e('Navigation Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_navigation_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_navigation_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_navigation_hover_color']) ? $all_display['be_display_navigation_hover_color'] : ''; ?>
						<th><label for="be_display_navigation_hover_color"><?php esc_html_e('Navigation Hover Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_navigation_hover_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_navigation_hover_color" />
						</td>
					</tr>
					<tr><th><?php esc_html_e('Date popup colors', 'book-easy'); ?></th></tr>
					<tr>
					<?php $value = !empty($all_display['be_display_popup_header_bg_color']) ? $all_display['be_display_popup_header_bg_color'] : ''; ?>
						<th><label for="be_display_popup_header_bg_color"><?php esc_html_e('Popup Header Background Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_popup_header_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_popup_header_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_popup_header_text_color']) ? $all_display['be_display_popup_header_text_color'] : ''; ?>
						<th><label for="be_display_popup_header_text_color"><?php esc_html_e('Popup Header Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_popup_header_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_popup_header_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_popup_body_bg_color']) ? $all_display['be_display_popup_body_bg_color'] : ''; ?>
						<th><label for="be_display_popup_body_bg_color"><?php esc_html_e('Popup Body Background Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_popup_body_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_popup_body_bg_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_popup_body_text_color']) ? $all_display['be_display_popup_body_text_color'] : ''; ?>
						<th><label for="be_display_popup_body_text_color"><?php esc_html_e('Popup Body Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_popup_body_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_popup_body_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_popup_add_btn_color']) ? $all_display['be_display_popup_add_btn_color'] : ''; ?>
						<th><label for="be_display_popup_add_btn_color"><?php esc_html_e('Popup Add Button Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_popup_add_btn_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_popup_add_btn_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_popup_add_btn_text_color']) ? $all_display['be_display_popup_add_btn_text_color'] : ''; ?>
						<th><label for="be_display_popup_add_btn_text_color"><?php esc_html_e('Popup Add Button Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_popup_add_btn_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_popup_add_btn_text_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_popup_remove_btn_color']) ? $all_display['be_display_popup_remove_btn_color'] : ''; ?>
						<th><label for="be_display_popup_remove_btn_color"><?php esc_html_e('Popup Remove Button Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_popup_remove_btn_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_popup_remove_btn_color" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_display['be_display_popup_remove_btn_text_color']) ? $all_display['be_display_popup_remove_btn_text_color'] : ''; ?>
						<th><label for="be_display_popup_remove_btn_text_color"><?php esc_html_e('Popup Remove Button Text Color', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_display_settings[be_display_popup_remove_btn_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_popup_remove_btn_text_color" />
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
			<?php
		}
		public static function be_labels_settings() { ?>
	    	<form method="post" action="options.php">
				<?php settings_errors();
				settings_fields('be_label_settings');
				$all_labels = get_option('be_booking_all_labels');
				do_settings_sections('be_label_settings'); ?>
				<h3><?php esc_html_e('Label Settings', 'book-easy'); ?></h3>
				<table class="form-table">
					<tr>
					<?php $value = !empty($all_labels['be_booking_cost_label']) ? $all_labels['be_booking_cost_label'] : ''; ?>
						<th><label for="be_booking_cost_label"><?php esc_html_e('Booking Cost Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_booking_cost_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_price_label']) ? $all_labels['be_price_label'] : ''; ?>
						<th><label for="be_price_label"><?php esc_html_e('Price Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_price_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_submit_booking_label']) ? $all_labels['be_submit_booking_label'] : ''; ?>
						<th><label for="be_submit_booking_label"><?php esc_html_e('Submit Booking Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_submit_booking_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_timing_am_label']) ? $all_labels['be_timing_am_label'] : ''; ?>
						<th><label for="be_timing_am_label"><?php esc_html_e('Change AM Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_timing_am_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_timing_pm_label']) ? $all_labels['be_timing_pm_label'] : ''; ?>
						<th><label for="be_timing_pm_label"><?php esc_html_e('Change PM Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_timing_pm_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_used_capacity_label']) ? $all_labels['be_used_capacity_label'] : ''; ?>
						<th><label for="be_used_capacity_label"><?php esc_html_e('Used Capacity Label', 'book-easy'); ?></label></th>
						<td><label><input type="text" name="be_booking_all_labels[be_used_capacity_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						<p><?php esc_html_e('Add {capacity} to show number of used capacity', 'book-easy'); ?></p></label></td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_available_capacity_label']) ? $all_labels['be_available_capacity_label'] : ''; ?>
						<th><label for="be_available_capacity_label"><?php esc_html_e('Available Capacity Label', 'book-easy'); ?></label></th>
						<td><label><input type="text" name="be_booking_all_labels[be_available_capacity_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						<p><?php esc_html_e('Add {capacity} to show number of available capacity', 'book-easy'); ?></p></label></td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Week Short Labels') ?></th></tr>
                    <tr>
					<?php $value = !empty($all_labels['be_short_mon_label']) ? $all_labels['be_short_mon_label'] : ''; ?>
						<th><label for="be_short_mon_label"><?php esc_html_e('Monday Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_mon_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_tue_label']) ? $all_labels['be_short_tue_label'] : ''; ?>
						<th><label for="be_short_tue_label"><?php esc_html_e('Tuesday Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_tue_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_wed_label']) ? $all_labels['be_short_wed_label'] : ''; ?>
						<th><label for="be_short_wed_label"><?php esc_html_e('Wednesday Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_wed_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_thu_label']) ? $all_labels['be_short_thu_label'] : ''; ?>
						<th><label for="be_short_thu_label"><?php esc_html_e('Thursday Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_thu_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_fri_label']) ? $all_labels['be_short_fri_label'] : ''; ?>
						<th><label for="be_short_fri_label"><?php esc_html_e('Friday Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_fri_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_sat_label']) ? $all_labels['be_short_sat_label'] : ''; ?>
						<th><label for="be_short_sat_label"><?php esc_html_e('Saturday Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_sat_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_sun_label']) ? $all_labels['be_short_sun_label'] : ''; ?>
						<th><label for="be_short_sun_label"><?php esc_html_e('Sunday Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_sun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Week Full Labels') ?></th></tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_mon_label']) ? $all_labels['be_full_mon_label'] : ''; ?>
						<th><label for="be_full_mon_label"><?php esc_html_e('Monday Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_mon_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_tue_label']) ? $all_labels['be_full_tue_label'] : ''; ?>
						<th><label for="be_full_tue_label"><?php esc_html_e('Tuesday Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_tue_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_wed_label']) ? $all_labels['be_full_wed_label'] : ''; ?>
						<th><label for="be_full_wed_label"><?php esc_html_e('Wednesday Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_wed_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_thu_label']) ? $all_labels['be_full_thu_label'] : ''; ?>
						<th><label for="be_full_thu_label"><?php esc_html_e('Thursday Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_thu_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_fri_label']) ? $all_labels['be_full_fri_label'] : ''; ?>
						<th><label for="be_full_fri_label"><?php esc_html_e('Friday Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_fri_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_sat_label']) ? $all_labels['be_full_sat_label'] : ''; ?>
						<th><label for="be_full_sat_label"><?php esc_html_e('Saturday Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_sat_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_sun_label']) ? $all_labels['be_full_sun_label'] : ''; ?>
						<th><label for="be_full_sun_label"><?php esc_html_e('Sunday Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_sun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Month Short Labels') ?></th></tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_jan_label']) ? $all_labels['be_short_jan_label'] : ''; ?>
						<th><label for="be_short_jan_label"><?php esc_html_e('January Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_jan_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_feb_label']) ? $all_labels['be_short_feb_label'] : ''; ?>
						<th><label for="be_short_feb_label"><?php esc_html_e('February Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_feb_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_mar_label']) ? $all_labels['be_short_mar_label'] : ''; ?>
						<th><label for="be_short_mar_label"><?php esc_html_e('March Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_mar_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_apr_label']) ? $all_labels['be_short_apr_label'] : ''; ?>
						<th><label for="be_short_apr_label"><?php esc_html_e('April Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_apr_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_may_label']) ? $all_labels['be_short_may_label'] : ''; ?>
						<th><label for="be_short_may_label"><?php esc_html_e('May Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_may_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_jun_label']) ? $all_labels['be_short_jun_label'] : ''; ?>
						<th><label for="be_short_jun_label"><?php esc_html_e('June Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_jun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_jul_label']) ? $all_labels['be_short_jul_label'] : ''; ?>
						<th><label for="be_short_jul_label"><?php esc_html_e('July Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_jul_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_aug_label']) ? $all_labels['be_short_aug_label'] : ''; ?>
						<th><label for="be_short_aug_label"><?php esc_html_e('August Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_aug_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_sep_label']) ? $all_labels['be_short_sep_label'] : ''; ?>
						<th><label for="be_short_sep_label"><?php esc_html_e('September Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_sep_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_oct_label']) ? $all_labels['be_short_oct_label'] : ''; ?>
						<th><label for="be_short_oct_label"><?php esc_html_e('October Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_oct_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_nov_label']) ? $all_labels['be_short_nov_label'] : ''; ?>
						<th><label for="be_short_nov_label"><?php esc_html_e('November Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_nov_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_short_dec_label']) ? $all_labels['be_short_dec_label'] : ''; ?>
						<th><label for="be_short_dec_label"><?php esc_html_e('December Short Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_short_dec_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Month Full Labels') ?></th></tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_jan_label']) ? $all_labels['be_full_jan_label'] : ''; ?>
						<th><label for="be_full_jan_label"><?php esc_html_e('January Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_jan_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_feb_label']) ? $all_labels['be_full_feb_label'] : ''; ?>
						<th><label for="be_full_feb_label"><?php esc_html_e('February Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_feb_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_mar_label']) ? $all_labels['be_full_mar_label'] : ''; ?>
						<th><label for="be_full_mar_label"><?php esc_html_e('March Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_mar_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_apr_label']) ? $all_labels['be_full_apr_label'] : ''; ?>
						<th><label for="be_full_apr_label"><?php esc_html_e('April Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_apr_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_may_label']) ? $all_labels['be_full_may_label'] : ''; ?>
						<th><label for="be_full_may_label"><?php esc_html_e('May Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_may_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_jun_label']) ? $all_labels['be_full_jun_label'] : ''; ?>
						<th><label for="be_full_jun_label"><?php esc_html_e('June Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_jun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_jul_label']) ? $all_labels['be_full_jul_label'] : ''; ?>
						<th><label for="be_full_jul_label"><?php esc_html_e('July Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_jul_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_aug_label']) ? $all_labels['be_full_aug_label'] : ''; ?>
						<th><label for="be_full_aug_label"><?php esc_html_e('August Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_aug_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_sep_label']) ? $all_labels['be_full_sep_label'] : ''; ?>
						<th><label for="be_full_sep_label"><?php esc_html_e('September Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_sep_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_oct_label']) ? $all_labels['be_full_oct_label'] : ''; ?>
						<th><label for="be_full_oct_label"><?php esc_html_e('October Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_oct_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_nov_label']) ? $all_labels['be_full_nov_label'] : ''; ?>
						<th><label for="be_full_nov_label"><?php esc_html_e('November Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_nov_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['be_full_dec_label']) ? $all_labels['be_full_dec_label'] : ''; ?>
						<th><label for="be_full_dec_label"><?php esc_html_e('December Full Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[be_full_dec_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_successful_message']) ? $all_labels['booking_successful_message'] : ''; ?>
						<th><label for="booking_successful_message"><?php esc_html_e('Booking Successful Message', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_successful_message]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_failure_message']) ? $all_labels['booking_failure_message'] : ''; ?>
						<th><label for="booking_failure_message"><?php esc_html_e('Booking Failure Message', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_failure_message]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr><th><?php esc_html_e('Date popup labels', 'book-easy'); ?></th></tr>
					<tr>
					<?php $value = !empty($all_labels['booking_date_popup_heading']) ? $all_labels['booking_date_popup_heading'] : ''; ?>
						<th><label for="booking_date_popup_heading"><?php esc_html_e('Popup Heading', 'book-easy'); ?></label></th>
						<td><input type="text" id="booking_date_popup_heading" name="be_booking_all_labels[booking_date_popup_heading]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_date_popup_add_btn_text']) ? $all_labels['booking_date_popup_add_btn_text'] : ''; ?>
						<th><label for="booking_date_popup_add_btn_text"><?php esc_html_e('Popup Add Button Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_date_popup_add_btn_text]" id="booking_date_popup_add_btn_text" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_date_popup_remove_btn_text']) ? $all_labels['booking_date_popup_remove_btn_text'] : ''; ?>
						<th><label for="booking_date_popup_remove_btn_text"><?php esc_html_e('Popup Remove Button Text', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_date_popup_remove_btn_text]" id="booking_date_popup_remove_btn_text" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr><th><?php esc_html_e('Services/Providers dropdowns labels', 'book-easy'); ?></th></tr>
					<tr>
					<?php $value = !empty($all_labels['booking_service_label']) ? $all_labels['booking_service_label'] : ''; ?>
						<th><label for="booking_email_field_desc"><?php esc_html_e('Services Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_service_label]" id="booking_service_label" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_service_desc']) ? $all_labels['booking_service_desc'] : ''; ?>
						<th><label for="booking_service_desc"><?php esc_html_e('Services Description', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_service_desc]" id="booking_service_desc" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_provider_label']) ? $all_labels['booking_provider_label'] : ''; ?>
						<th><label for="booking_provider_label"><?php esc_html_e('Providers Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_provider_label]" id="booking_provider_label" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_provider_desc']) ? $all_labels['booking_provider_desc'] : ''; ?>
						<th><label for="booking_provider_desc"><?php esc_html_e('Providers Description', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_provider_desc]" id="booking_provider_desc" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					
					<tr><th><?php esc_html_e('Mandatory Form Fields Labels', 'book-easy'); ?></th></tr>
					<tr>
					<?php $value = !empty($all_labels['booking_name_field_label']) ? $all_labels['booking_name_field_label'] : ''; ?>
						<th><label for="booking_name_field_label"><?php esc_html_e('Name Field Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_name_field_label]" id="booking_name_field_label" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_name_field_desc']) ? $all_labels['booking_name_field_desc'] : ''; ?>
						<th><label for="booking_name_field_desc"><?php esc_html_e('Name Field Description', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_name_field_desc]" id="booking_name_field_desc" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_email_field_label']) ? $all_labels['booking_email_field_label'] : ''; ?>
						<th><label for="booking_email_field_label"><?php esc_html_e('Email Field Label', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_email_field_label]" id="booking_email_field_label" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
					<?php $value = !empty($all_labels['booking_email_field_desc']) ? $all_labels['booking_email_field_desc'] : ''; ?>
						<th><label for="booking_email_field_desc"><?php esc_html_e('Email Field Description', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_booking_all_labels[booking_email_field_desc]" id="booking_email_field_desc" class="regular-text" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
			<?php
		}
		public static function be_client_email_settings() { ?>
	    	<form method="post" action="options.php">
				<?php settings_errors();
				settings_fields('be_client_email_settings');
				do_settings_sections('be_client_email_settings');
				$email_settings = get_option('be_all_email_settings'); ?>
				<h3><?php esc_html_e('Booking Emails', 'book-easy'); ?></h3>
				<table class="form-table">
					<tr><th colspan="2"><?php esc_html_e('Appointment Pending Email For Client', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['client_appointment_pending_email_enable']) ? $email_settings['client_appointment_pending_email_enable'] : ''; ?>
						<th><label for="client_appointment_pending_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_pending_email_enable]" id="client_appointment_pending_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is in pending.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['client_appointment_pending_email_subject']) ? $email_settings['client_appointment_pending_email_subject'] : ''; ?>
						<th><label for="client_appointment_pending_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_email_settings[client_appointment_pending_email_subject]" class="regular-text" id="client_appointment_pending_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['client_appointment_pending_email_body']) ? $email_settings['client_appointment_pending_email_body'] : ''; ?>
						<th><label for="client_appointment_pending_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'client_appointment_pending_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_pending_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Procesing Email For Client', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['client_appointment_processing_email_enable']) ? $email_settings['client_appointment_processing_email_enable'] : ''; ?>
						<th><label for="client_appointment_processing_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_processing_email_enable]" id="client_appointment_processing_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is in processing.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['client_appointment_processing_email_subject']) ? $email_settings['client_appointment_processing_email_subject'] : ''; ?>
						<th><label for="client_appointment_processing_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_email_settings[client_appointment_processing_email_subject]" class="regular-text" id="client_appointment_processing_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['client_appointment_processing_email_body']) ? $email_settings['client_appointment_processing_email_body'] : ''; ?>
						<th><label for="client_appointment_processing_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'client_appointment_processing_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_processing_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Confirmation Email For Client', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['client_appointment_confirmation_email_enable']) ? $email_settings['client_appointment_confirmation_email_enable'] : ''; ?>
						<th><label for="client_appointment_confirmation_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_confirmation_email_enable]" id="client_appointment_confirmation_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is confirmed.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['client_appointment_confirmation_email_subject']) ? $email_settings['client_appointment_confirmation_email_subject'] : ''; ?>
						<th><label for="client_appointment_confirmation_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_email_settings[client_appointment_confirmation_email_subject]" class="regular-text" id="client_appointment_confirmation_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['client_appointment_confirmation_email_body']) ? $email_settings['client_appointment_confirmation_email_body'] : ''; ?>
						<th><label for="client_appointment_confirmation_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'client_appointment_confirmation_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_confirmation_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Completed Email For Client', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['client_appointment_completed_email_enable']) ? $email_settings['client_appointment_completed_email_enable'] : ''; ?>
						<th><label for="client_appointment_completed_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_completed_email_enable]" id="client_appointment_completed_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is completed.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['client_appointment_completed_email_subject']) ? $email_settings['client_appointment_completed_email_subject'] : ''; ?>
						<th><label for="client_appointment_completed_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_email_settings[client_appointment_completed_email_subject]" class="regular-text" id="client_appointment_completed_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['client_appointment_completed_email_body']) ? $email_settings['client_appointment_completed_email_body'] : ''; ?>
						<th><label for="client_appointment_completed_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'client_appointment_completed_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_completed_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Cancelled Email For Client', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['client_appointment_cancelled_email_enable']) ? $email_settings['client_appointment_cancelled_email_enable'] : ''; ?>
						<th><label for="client_appointment_cancelled_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_cancelled_email_enable]" id="client_appointment_cancelled_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is cancelled.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['client_appointment_cancelled_email_subject']) ? $email_settings['client_appointment_cancelled_email_subject'] : ''; ?>
						<th><label for="client_appointment_cancelled_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_email_settings[client_appointment_cancelled_email_subject]" class="regular-text" id="client_appointment_cancelled_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['client_appointment_cancelled_email_body']) ? $email_settings['client_appointment_cancelled_email_body'] : ''; ?>
						<th><label for="client_appointment_cancelled_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'client_appointment_cancelled_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_cancelled_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Refunded Email For Client', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['client_appointment_refunded_email_enable']) ? $email_settings['client_appointment_refunded_email_enable'] : ''; ?>
						<th><label for="client_appointment_refunded_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_refunded_email_enable]" id="client_appointment_refunded_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is refunded.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['client_appointment_refunded_email_subject']) ? $email_settings['client_appointment_refunded_email_subject'] : ''; ?>
						<th><label for="client_appointment_refunded_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_email_settings[client_appointment_refunded_email_subject]" class="regular-text" id="client_appointment_refunded_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['client_appointment_refunded_email_body']) ? $email_settings['client_appointment_refunded_email_body'] : ''; ?>
						<th><label for="client_appointment_refunded_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'client_appointment_refunded_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_refunded_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Failed Email For Client', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['client_appointment_failed_email_enable']) ? $email_settings['client_appointment_failed_email_enable'] : ''; ?>
						<th><label for="client_appointment_failed_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_failed_email_enable]" id="client_appointment_failed_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is failed.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['client_appointment_failed_email_subject']) ? $email_settings['client_appointment_failed_email_subject'] : ''; ?>
						<th><label for="client_appointment_failed_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_email_settings[client_appointment_failed_email_subject]" class="regular-text" id="client_appointment_failed_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['client_appointment_failed_email_body']) ? $email_settings['client_appointment_failed_email_body'] : ''; ?>
						<th><label for="client_appointment_failed_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'client_appointment_failed_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_failed_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					</table>
				<?php submit_button(); ?>
			</form>
			<?php
        }
		public static function be_provider_email_settings() { ?>
	    	<form method="post" action="options.php">
				<?php settings_errors();
				settings_fields('be_provider_email_settings');
				do_settings_sections('be_provider_email_settings');
				$email_settings = get_option('be_all_providers_email_settings'); ?>
				<h3><?php esc_html_e('Booking Emails', 'book-easy'); ?></h3>
				<table class="form-table">
					<tr><th colspan="2"><?php esc_html_e('Appointment Pending Email For Provider', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['provider_appointment_pending_email_enable']) ? $email_settings['provider_appointment_pending_email_enable'] : ''; ?>
						<th><label for="provider_appointment_pending_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_providers_email_settings[provider_appointment_pending_email_enable]" id="provider_appointment_pending_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is in pending.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['provider_appointment_pending_email_subject']) ? $email_settings['provider_appointment_pending_email_subject'] : ''; ?>
						<th><label for="provider_appointment_pending_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_providers_email_settings[provider_appointment_pending_email_subject]" class="regular-text" id="provider_appointment_pending_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['provider_appointment_pending_email_body']) ? $email_settings['provider_appointment_pending_email_body'] : ''; ?>
						<th><label for="provider_appointment_pending_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'provider_appointment_pending_email_body', array( 'textarea_name' => 'be_all_providers_email_settings[provider_appointment_pending_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Procesing Email For Provider', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['provider_appointment_processing_email_enable']) ? $email_settings['provider_appointment_processing_email_enable'] : ''; ?>
						<th><label for="provider_appointment_processing_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_providers_email_settings[provider_appointment_processing_email_enable]" id="provider_appointment_processing_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is in processing.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['provider_appointment_processing_email_subject']) ? $email_settings['provider_appointment_processing_email_subject'] : ''; ?>
						<th><label for="provider_appointment_processing_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_providers_email_settings[provider_appointment_processing_email_subject]" class="regular-text" id="provider_appointment_processing_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['provider_appointment_processing_email_body']) ? $email_settings['provider_appointment_processing_email_body'] : ''; ?>
						<th><label for="provider_appointment_processing_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'provider_appointment_processing_email_body', array( 'textarea_name' => 'be_all_providers_email_settings[provider_appointment_processing_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Confirmation Email For Provider', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['provider_appointment_confirmation_email_enable']) ? $email_settings['provider_appointment_confirmation_email_enable'] : ''; ?>
						<th><label for="provider_appointment_confirmation_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_providers_email_settings[provider_appointment_confirmation_email_enable]" id="provider_appointment_confirmation_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is confirmed.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['provider_appointment_confirmation_email_subject']) ? $email_settings['provider_appointment_confirmation_email_subject'] : ''; ?>
						<th><label for="provider_appointment_confirmation_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_providers_email_settings[provider_appointment_confirmation_email_subject]" class="regular-text" id="provider_appointment_confirmation_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['provider_appointment_confirmation_email_body']) ? $email_settings['provider_appointment_confirmation_email_body'] : ''; ?>
						<th><label for="provider_appointment_confirmation_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'provider_appointment_confirmation_email_body', array( 'textarea_name' => 'be_all_providers_email_settings[provider_appointment_confirmation_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Completed Email For Provider', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['provider_appointment_completed_email_enable']) ? $email_settings['provider_appointment_completed_email_enable'] : ''; ?>
						<th><label for="provider_appointment_completed_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_providers_email_settings[provider_appointment_completed_email_enable]" id="provider_appointment_completed_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is completed.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['provider_appointment_completed_email_subject']) ? $email_settings['provider_appointment_completed_email_subject'] : ''; ?>
						<th><label for="provider_appointment_completed_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_providers_email_settings[provider_appointment_completed_email_subject]" class="regular-text" id="provider_appointment_completed_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['provider_appointment_completed_email_body']) ? $email_settings['provider_appointment_completed_email_body'] : ''; ?>
						<th><label for="provider_appointment_completed_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'provider_appointment_completed_email_body', array( 'textarea_name' => 'be_all_providers_email_settings[provider_appointment_completed_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Cancelled Email For Provider', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['provider_appointment_cancelled_email_enable']) ? $email_settings['provider_appointment_cancelled_email_enable'] : ''; ?>
						<th><label for="provider_appointment_cancelled_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_providers_email_settings[provider_appointment_cancelled_email_enable]" id="provider_appointment_cancelled_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is cancelled.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['provider_appointment_cancelled_email_subject']) ? $email_settings['provider_appointment_cancelled_email_subject'] : ''; ?>
						<th><label for="provider_appointment_cancelled_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_providers_email_settings[provider_appointment_cancelled_email_subject]" class="regular-text" id="provider_appointment_cancelled_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['provider_appointment_cancelled_email_body']) ? $email_settings['provider_appointment_cancelled_email_body'] : ''; ?>
						<th><label for="provider_appointment_cancelled_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'provider_appointment_cancelled_email_body', array( 'textarea_name' => 'be_all_providers_email_settings[provider_appointment_cancelled_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Refunded Email For Provider', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['provider_appointment_refunded_email_enable']) ? $email_settings['provider_appointment_refunded_email_enable'] : ''; ?>
						<th><label for="provider_appointment_refunded_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_providers_email_settings[provider_appointment_refunded_email_enable]" id="provider_appointment_refunded_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is refunded.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['provider_appointment_refunded_email_subject']) ? $email_settings['provider_appointment_refunded_email_subject'] : ''; ?>
						<th><label for="provider_appointment_refunded_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_providers_email_settings[provider_appointment_refunded_email_subject]" class="regular-text" id="provider_appointment_refunded_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['provider_appointment_refunded_email_body']) ? $email_settings['provider_appointment_refunded_email_body'] : ''; ?>
						<th><label for="provider_appointment_refunded_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'provider_appointment_refunded_email_body', array( 'textarea_name' => 'be_all_providers_email_settings[provider_appointment_refunded_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr><th colspan="2"><?php esc_html_e('Appointment Failed Email For Provider', 'book-easy'); ?></th></tr>
					<tr>
						<?php $value = !empty($email_settings['provider_appointment_failed_email_enable']) ? $email_settings['provider_appointment_failed_email_enable'] : ''; ?>
						<th><label for="provider_appointment_failed_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
						<td><label><input type="checkbox" name="be_all_providers_email_settings[provider_appointment_failed_email_enable]" id="provider_appointment_failed_email_enable" value="yes" <?php checked('yes', $value); ?> />
					<span><?php esc_html_e('Enable this option to send email when the appointment is failed.', 'book-easy'); ?></span>		
					</label></td>
					</tr>
					 <tr>
						<?php $value = !empty($email_settings['provider_appointment_failed_email_subject']) ? $email_settings['provider_appointment_failed_email_subject'] : ''; ?>
						<th><label for="provider_appointment_failed_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_all_providers_email_settings[provider_appointment_failed_email_subject]" class="regular-text" id="provider_appointment_failed_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
					</tr>
                    <tr>
                       <?php $value = !empty($email_settings['provider_appointment_failed_email_body']) ? $email_settings['provider_appointment_failed_email_body'] : ''; ?>
						<th><label for="provider_appointment_failed_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'provider_appointment_failed_email_body', array( 'textarea_name' => 'be_all_providers_email_settings[provider_appointment_failed_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					</table>
				<?php submit_button(); ?>
			</form>
			<?php
        }
		public static function be_integrations() {
			$user_id = get_current_user_id();
			$connectedEmail = get_option("be_google_connected_email_{$user_id}");
// 			update_option('google_calendar_refresh_token', '' );
			$manager = new MeetingManager();
			$provider = $manager->get_provider( 'google' );
			$auth_url = $provider->connect_url();
			$google_connected = $provider->is_connected();
			?>
			<form method="post" action="options.php">
				<h3><?php esc_html_e('Integrations', 'book-easy'); ?></h3>
				<table class="form-table">
					<tr>
						<th><?php esc_html_e('Connect Google', 'book-easy'); ?></th>
						<td>
							<?php if ( empty( $google_connected ) ) { ?>
								<a class="button button-primary" href="<?php echo esc_url($auth_url); ?>" target="_blank"><?php esc_html_e( 'Connect Google', 'book-easy' ); ?></a>
							<?php
							} else {
								if ( ! empty( $connectedEmail ) ) { ?>
								<span class="button"><?php printf( '%s %s', esc_html__( 'Connected as', 'book-easy' ), $connectedEmail ); ?></span>
								<?php } else {  ?>
								<span style="color:green;"><?php esc_html_e( 'Connected', 'book-easy' ); ?></span>
								<?php } ?>
								<span class="button be-disconnect-google"><span class="dashicons dashicons-no"></span></span>
							<?php } ?>
						</td>
					</tr>
				</table>
			</form>
				<?php
		}
		public static function be_email_template() { 
			?>
			<form method="post" action="options.php">
				<?php
				settings_errors();
				settings_fields('be_email_display_settings');
				do_settings_sections('be_email_display_settings');
				$settings = get_option('be_email_display_all_settings');
				?>
				<h3><?php esc_html_e('Email Settings', 'book-easy'); ?></h3>
				<table class="form-table">
					<tr>
						<?php 
						$value = !empty($settings['be_email_logo']) ? $settings['be_email_logo'] : '';
						$img_src = !empty($value) ? wp_get_attachment_url($value) : ''; 
						?>
						<th><label for="be_email_logo"><?php esc_html_e('Template Logo', 'book-easy'); ?></label></th>
						<td>
							<div class="be_email_logo_wrapper">
							<?php
							if ( !empty($img_src) ) {
								echo '<img src="' . esc_url($img_src) . '" class="be_view_email_logo"/>';
							}
							?>
							</div>
							<a href="#" class="button be_upload_email_logo"><?php echo esc_attr('Upload', 'book-easy'); ?></a>
							<a href="#" class="button be_remove_email_logo"><?php echo esc_attr('Remove', 'book-easy'); ?></a>
							<input type="hidden" name="be_email_display_all_settings[be_email_logo]" id="be_email_logo" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_set_email_from_name']) ? $settings['be_set_email_from_name'] : '' ?>
						<th><label for="be_set_email_from_name"><?php esc_html_e('Email From Name', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_email_display_all_settings[be_set_email_from_name]" class="regular-text" id="be_set_email_from_name" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_set_from_email']) ? $settings['be_set_from_email'] : '' ?>
						<th><label for="be_set_from_email"><?php esc_html_e('From Email', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_email_display_all_settings[be_set_from_email]" class="regular-text" id="be_set_from_email" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_header_bg_color']) ? $settings['be_email_header_bg_color'] : '' ?>
						<th><label for="be_email_header_bg_color"><?php esc_html_e('Email Header Background Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_header_bg_color]" id="be_email_header_bg_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_header_text_color']) ? $settings['be_email_header_text_color'] : '' ?>
						<th><label for="be_email_header_text_color"><?php esc_html_e('Email Header Text Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_header_text_color]" id="be_email_header_text_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_body_bg_color']) ? $settings['be_email_body_bg_color'] : '' ?>
						<th><label for="be_email_body_bg_color"><?php esc_html_e('Email Body Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_body_bg_color]" id="be_email_body_bg_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_body_text_color']) ? $settings['be_email_body_text_color'] : '' ?>
						<th><label for="be_email_body_text_color"><?php esc_html_e('Email Body Text Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_body_text_color]" id="be_email_body_text_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_footer_bg_color']) ? $settings['be_email_footer_bg_color'] : '' ?>
						<th><label for="be_email_footer_bg_color"><?php esc_html_e('Email Footer Background Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_footer_bg_color]" id="be_email_footer_bg_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_footer_text_color']) ? $settings['be_email_footer_text_color'] : '' ?>
						<th><label for="be_email_footer_text_color"><?php esc_html_e('Email Footer Text Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_footer_text_color]" id="be_email_footer_text_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_border_color']) ? $settings['be_email_border_color'] : '' ?>
						<th><label for="be_email_border_color"><?php esc_html_e('Email Template Border Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_border_color]" id="be_email_border_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_header_text']) ? $settings['be_email_header_text'] : '' ?>
						<th><label for="be_email_header_text"><?php esc_html_e('Email Template Header Text', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'be_email_header_text', array( 'textarea_name' => 'be_email_display_all_settings[be_email_header_text]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr>
						<?php $value = !empty($settings['be_email_footer_text']) ? $settings['be_email_footer_text'] : '' ?>
						<th><label for="be_email_footer_text"><?php esc_html_e('Email Template Footer Text', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'be_email_footer_text', array( 'textarea_name' => 'be_email_display_all_settings[be_email_footer_text]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					</table>
				<?php submit_button(); ?>
			</form>
			<?php
		}
		public static function be_quick_help() { ?>
			<div class="be_quick_help">
				<h3><?php esc_html_e('Quick Help', 'book-easy'); ?></h3>
				<div><code>{booking_shortcode}</code> <?php esc_html_e('Add {booking_shortcode} to display calender for bookings and appointments.', 'book-easy'); ?></div>
				<div><code>{booking_shortcode}</code> <?php esc_html_e('Add {booking_profile} to display profile page of the customer.', 'book-easy'); ?></div>
				
				
				<div><code>{appointment_client}</code> <?php esc_html_e('Add {appointment_client} in "Client Email Bodies" to display the client name in the email they receive.', 'book-easy'); ?></div>
				
				<div><code>{appointment_status}</code> <?php esc_html_e('Add {appointment_status} in "Email Bodies" to display the status of an appointment.', 'book-easy'); ?></div>
				
				<div><code>{appointment_date}</code> <?php esc_html_e('Add {appointment_date} in "Email Bodies" to display appointment date in received email.', 'book-easy'); ?></div>
				
				<div><code>{appointment_time}</code> <?php esc_html_e('Add {appointment_time} in "Email Bodies" to display appointment time if the appointment services is of type "custom" or "interval".', 'book-easy'); ?></div>
				
				<div><code>{appointment_capacity}</code> <?php esc_html_e('Add {appointment_capacity} in "Email Bodies"  to display submitted appointment capacity/quaantity.', 'book-easy'); ?></div>
				
				<div><code>{appointment_provider}</code> <?php esc_html_e('Add {appointment_provider} in "Provider Email Bodies" to display appointment provider name when someone submitted an appointment.', 'book-easy'); ?></div>
				
				<div><code>{appointment_link}</code> <?php esc_html_e('Add {appointment_link} in "Provider Email Bodies" to display the submitted appointment link.', 'book-easy'); ?></div>
				
			</div>

			<?php
		}
	}
	new BE_Booking_Settings();
}