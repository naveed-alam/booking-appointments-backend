<?php
namespace WPB_BOOKING;
defined( 'ABSPATH' ) || exit;
if( ! class_exists('BE_Booking_Settings') ) {
	class BE_Booking_Settings {
		public function __construct() {
			$current = isset( $_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'general-settings';
	        $tabs = array(
				'general-settings'     => esc_html__('General Settings', 'book-easy'),
				'labels-settings'      => esc_html__('Labels', 'book-easy'),
				'display-settings'     => esc_html__('Display Settings', 'book-easy'),
				'app-integrations'      => esc_html__('App Integrations', 'book-easy'),
				'payment-integrations'  => esc_html__('Payment Integrations', 'book-easy'),
				'notification-settings' => esc_html__('Notification Settings', 'book-easy'),
				'quick-help'            => esc_html__('Quick Help', 'book-easy'),
	        );
	        self::be_init_tabs( apply_filters('be_general_settings', $tabs) );
			self::be_render_sub_tabs( $current );
	        self::be_current_tab( apply_filters('be_current_setting_tab', $current) );
		}
		public static function be_render_sub_tabs( $parent_tab ) {
			$sub_tabs = array(
				'notification-settings' => array(
					'notifications'   => esc_html__( 'Notification Settings', 'book-easy' ),
					'email-template' => esc_html__( 'Email Template', 'book-easy' )
				),
				'app-integrations' => array(
					'settings'  => esc_html__( 'Settings', 'book-easy' ),
					'google'    => esc_html__( 'Google', 'book-easy' ),
					'zoom'      => esc_html__( 'Zoom', 'book-easy' ),
					'microsoft' => esc_html__( 'Microsoft', 'book-easy' )
				),
				'payment-integrations' => array(
					'paypal' => esc_html__( 'Paypal', 'book-easy' ),
					'stripe' => esc_html__( 'Stripe', 'book-easy' ),
					'bank' => esc_html__( 'Bank Transfer', 'book-easy' ),
					'cash' => esc_html__( 'Cash on Arrival', 'book-easy' ),
					'jazzcash' => esc_html__( 'Jazz Cash', 'book-easy' ),
					'easypaisa' => esc_html__( 'Easy Paisa', 'book-easy' ),
				),
			);
			if ( empty( $sub_tabs[$parent_tab] ) ) {
				return;
			}
			$current_sub = isset($_GET['section']) ? sanitize_text_field($_GET['section']) : key($sub_tabs[$parent_tab]);
			echo '<ul class="subsubsub">';
			$i = 0;
			foreach ( $sub_tabs[$parent_tab] as $key => $label ) {
				$class = ($key === $current_sub) ? 'current' : '';
				$url = admin_url("admin.php?page=be-booking-calender&tab={$parent_tab}&section={$key}");
				echo '<li>';
				echo '<a href="'.esc_url($url).'" class="'.$class.'">'.$label.'</a>';

				if ( ++$i < count($sub_tabs[$parent_tab]) ) {
					echo ' | ';
				}
				echo '</li>';
			}

			echo '</ul>';
		}
		public static function be_init_tabs( $tabs = array() ) {
	        $current = isset($_GET['tab']) ? $_GET['tab'] : 'general-settings';
	        echo '<div class="wrap"><form method="post" action="options.php"><nav class="nav-tab-wrapper">';
			settings_errors();
	        foreach( $tabs as $tab => $name ) {
				$class = ($tab === $current) ? 'nav-tab-active' : '';
				printf('<a class="nav-tab %s" href="%s">%s</a>',
				esc_attr( $class ), esc_url( admin_url("admin.php?page=be-booking-calender&tab={$tab}") ), esc_html( $name ) );
	        }
	        echo '</nav>';
	    }
	    public static function be_current_tab( $current = 'general-settings' ) {
			$current_section = isset($_GET['section']) ? sanitize_text_field($_GET['section']) : '';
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
				case 'notification-settings':
					switch ( $current_section ) {
						case 'notifications':
							self::be_appointment_notification();
							break;
						case 'email-template':
							self::be_email_template();
							break;
						default:
							self::be_appointment_notification();
							break;
					}
					break;
				case 'app-integrations':
					switch ( $current_section ) {
						case 'google':
							self::be_google_integration();
							break;
						case 'zoom':
							self::be_zoom_integration();
							break;
						case 'microsoft':
							self::be_microsoft_integration();
							break;
						default:
							self::be_settings_integration();
							break;
					}
					break;
				case 'payment-integrations':
					settings_fields('be_payment_settings');
					do_settings_sections('be_payment_settings');
					switch ( $current_section ) {
						case 'paypal':
							self::be_paypal_integration();
							break;
						case 'stripe':
							self::be_stripe_integration();
							break;
						case 'bank':
							self::be_bank_integration();
							break;
						case 'cash':
							self::be_cash_integration();
							break;
						case 'jazzcash':
							self::be_jazzcash_integration();
							break;
						case 'easypaisa':
							self::be_easypaisa_integration();
							break;
						default:
							self::be_paypal_integration();
							break;
					}
					break;
				case 'quick-help':
					self::be_quick_help();
					break;
				default:
					self::be_general_settings();
					break;
            }
			submit_button();
			echo '</form></div>';
	    }
	    public static function be_general_settings() {
			settings_fields('be_book_settings');
			do_settings_sections('be_book_settings');
			$all_settings = get_option('be_general_settings');
			?>
			<h3><?php esc_html_e( 'Booking Calender Basic Settings', 'book-easy' ); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $all_settings['be_week_start'] ?? ''; ?>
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
					<?php $value = $all_settings['be_week_labels'] ?? ''; ?>
					<th><label for="be_week_labels"><?php esc_html_e( 'Calender Header Weeks Labels', 'book-easy' ); ?></label></th>
					<td><select name="be_general_settings[be_week_labels]" class="regular-text" id="be_week_labels">
						<option value="full-labels" <?php selected( 'full-labels', $value ); ?>><?php esc_html_e( 'Full Labels', 'book-easy' ); ?></option>
						<option value="short-labels" <?php selected( 'short-labels', $value ); ?>><?php esc_html_e( 'Short Labels', 'book-easy' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['be_month_labels'] ?? ''; ?>
					<th><label for="be_month_labels"><?php esc_html_e( 'Month Labels', 'book-easy' ); ?></label></th>
					<td>
						<select name="be_general_settings[be_month_labels]" class="regular-text" id="be_month_labels">
							<option value="full-labels" <?php selected( 'full-labels', $value ); ?>><?php esc_html_e( 'Full Labels', 'book-easy' ); ?></option>
							<option value="short-labels" <?php selected( 'short-labels', $value ); ?>><?php esc_html_e( 'Short Labels', 'book-easy' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['be_currency_symbol'] ?? ''; ?>
					<th><label for="be_currency_symbol"><?php esc_html_e('Set Currency Symbol', 'book-easy'); ?></label></th>
					<td><select name="be_general_settings[be_currency_symbol]" class="regular-text" id="be_currency_symbol">
						<?php foreach ( be_currencies() as $key => $currency ) {
							printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( $key, $value, false ), esc_html( $currency['name'] ) );
						} ?>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['be_currency_position'] ?? ''; ?>
					<th><label for="be_currency_position"><?php esc_html_e('Set Currency Position', 'book-easy'); ?></label></th>
					<td><select name="be_general_settings[be_currency_position]" class="regular-text" id="be_currency_position">
						<option value="left" <?php selected('left', $value); ?>><?php esc_html_e('Left', 'book-easy'); ?></option>
						<option value="right" <?php selected('right', $value); ?>><?php esc_html_e('Right', 'book-easy'); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['be_autocomplete_appointments'] ?? ''; ?>
					<th><label for="be_autocomplete_appointments"><?php esc_html_e('Autocomplete Appointments', 'book-easy'); ?></label></th>
					<td><select name="be_general_settings[be_autocomplete_appointments]" class="regular-text" id="be_autocomplete_appointments">
						<option value="pending" <?php selected('pending', $value); ?>><?php esc_html_e('Pending', 'book-easy'); ?></option>
						<option value="processing" <?php selected('processing', $value); ?>><?php esc_html_e('Processing', 'book-easy'); ?></option>
						<option value="confirmed" <?php selected( 'confirmed', $value ); ?>><?php esc_html_e('Confirmed', 'book-easy'); ?></option>
						<option value="completed" <?php selected('completed', $value); ?>><?php esc_html_e('Completed', 'book-easy'); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['be_booking_cancellation'] ?? ''; ?>
					<th><label for="be_booking_cancellation"><?php esc_html_e('Allow Cancellation', 'book-easy'); ?></label></th>
					<td><input type="checkbox" name="be_general_settings[be_booking_cancellation]" value="yes" id="be_booking_cancellation" <?php checked( 'yes', $value ); ?> />
						<span><?php esc_html_e( 'Enable this option to allow customers to cancel their booking', 'book-easy' ); ?></span>
					</td>
				</tr>
			</table>
			<?php 
		}
		public static function be_display_settings() {
			settings_fields('be_display_settings');
			$all_display = get_option('be_all_display_settings');
			do_settings_sections('be_display_settings');
			?>
			<h3><?php esc_html_e('Display Settings', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr><th colspan="2"><?php esc_html_e(' Calendar Header', 'book-easy' ); ?></th></tr>
				<tr>
					<?php $value = $all_display['be_display_header_bg_color'] ?? ''; ?>
					<th><label for="be_display_header_bg_color"><?php esc_html_e('Header Color', 'book-easy'); ?></label></th>
					<td><input name="be_all_display_settings[be_display_header_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_header_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_header_text_color'] ?? ''; ?>
					<th><label for="be_display_header_text_color"><?php esc_html_e('Header Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_header_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_header_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_navigation_color'] ?? ''; ?>
					<th><label for="be_display_navigation_color"><?php esc_html_e('Navigation Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_navigation_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_navigation_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_navigation_hover_color'] ?? ''; ?>
					<th><label for="be_display_navigation_hover_color"><?php esc_html_e('Navigation Hover Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_navigation_hover_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_navigation_hover_color" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e(' Calendar Body', 'book-easy' ); ?></th></tr>
				<tr>
					<?php $value = $all_display['be_display_available_date_bg_color'] ?? ''; ?>
					<th><label for="be_display_available_date_bg_color"><?php esc_html_e('Date Slots Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_available_date_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_available_date_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_available_date_text_color'] ?? ''; ?>
					<th><label for="be_display_available_date_text_color"><?php esc_html_e('Date Slots Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_available_date_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_available_date_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_available_date_hover_color'] ?? ''; ?>
					<th><label for="be_display_available_date_hover_color"><?php esc_html_e('Date Slots Hover Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_available_date_hover_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_available_date_hover_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_available_date_hover_text_color'] ?? ''; ?>
					<th><label for="be_display_available_date_hover_text_color"><?php esc_html_e('Date Slots Hover Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_available_date_hover_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_available_date_hover_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_unavailable_bg_color'] ?? ''; ?>
					<th><label for="be_display_unavailable_bg_color"><?php esc_html_e('Unavailable Date Slots Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_unavailable_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_unavailable_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_unavailable_text_color'] ?? ''; ?>
					<th><label for="be_display_unavailable_text_color"><?php esc_html_e('Unavailable Date Slots Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_unavailable_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_unavailable_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_current_date_color'] ?? ''; ?>
					<th><label for="be_display_current_date_color"><?php esc_html_e('Current Date Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_current_date_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_current_date_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_current_date_text_color'] ?? ''; ?>
					<th><label for="be_display_current_date_text_color"><?php esc_html_e('Current Date Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_current_date_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_current_date_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_selected_date_bg_color'] ?? ''; ?>
					<th><label for="be_display_bg_date_text_color"><?php esc_html_e('Selected Date Background Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_selected_date_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_selected_date_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_selected_date_text_color'] ?? ''; ?>
					<th><label for="be_display_selected_date_text_color"><?php esc_html_e('Selecetd Date Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_selected_date_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_current_date_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_slot_init_bg_color'] ?? ''; ?>
					<th><label for="be_display_slot_init_bg_color"><?php esc_html_e('Timing Slots Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_slot_init_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_slot_init_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_slot_init_text_color'] ?? ''; ?>
					<th><label for="be_display_slot_init_text_color"><?php esc_html_e('Timing Slots Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_slot_init_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_slot_init_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_slot_selection_bg_color'] ?? ''; ?>
					<th><label for="be_display_slot_selection_bg_color"><?php esc_html_e('Time Slot Selected Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_slot_selection_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_slot_selection_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_slot_selection_text_color'] ?? ''; ?>
					<th><label for="be_display_slot_selection_text_color"><?php esc_html_e('Time Slot Selected Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_slot_selection_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_slot_selection_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_timing_slot_hover_bg_color'] ?? ''; ?>
					<th><label for="be_display_timing_slot_hover_bg_color"><?php esc_html_e('Timing Slot Hover Background Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_timing_slot_hover_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_timing_slot_hover_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_timing_slot_hover_text_color'] ?? ''; ?>
					<th><label for="be_display_timing_slot_hover_text_color"><?php esc_html_e('Timing Slot Hover Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_timing_slot_hover_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_timing_slot_hover_text_color" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e(' Calendar Footer', 'book-easy' ); ?></th></tr>
				<tr>
					<?php $value = $all_display['be_display_submit_button_bg_color'] ?? ''; ?>
					<th><label for="be_display_submit_button_bg_color"><?php esc_html_e('Submit Button Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_submit_button_bg_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_submit_button_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_submit_button_text_color'] ?? ''; ?>
					<th><label for="be_display_submit_button_text_color"><?php esc_html_e('Submit Button Text Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_submit_button_text_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_submit_button_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['be_display_loader_color'] ?? ''; ?>
					<th><label for="be_display_loader_color"><?php esc_html_e('Loader Color', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_display_settings[be_display_loader_color]" class="be_color_picker" value="<?php echo esc_attr($value); ?>" id="be_display_loader_color" />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_labels_settings() {
			settings_fields('be_label_settings');
			$all_labels = get_option('be_booking_all_labels');
			do_settings_sections('be_label_settings');
			?>
			<h3><?php esc_html_e('Label Settings', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $all_labels['be_booking_cost_label'] ?? ''; ?>
					<th><label for="be_booking_cost_label"><?php esc_html_e('Booking Cost Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_booking_cost_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_price_label'] ?? ''; ?>
					<th><label for="be_price_label"><?php esc_html_e('Price Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_price_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_submit_booking_label'] ?? ''; ?>
					<th><label for="be_submit_booking_label"><?php esc_html_e('Submit Booking Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_submit_booking_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_timing_am_label'] ?? ''; ?>
					<th><label for="be_timing_am_label"><?php esc_html_e('Change AM Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_timing_am_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_timing_pm_label'] ?? ''; ?>
					<th><label for="be_timing_pm_label"><?php esc_html_e('Change PM Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_timing_pm_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e('Week Short Labels') ?></th></tr>
				<tr>
					<?php $value = $all_labels['be_short_mon_label'] ?? ''; ?>
					<th><label for="be_short_mon_label"><?php esc_html_e('Monday Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_mon_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_tue_label'] ?? ''; ?>
					<th><label for="be_short_tue_label"><?php esc_html_e('Tuesday Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_tue_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_wed_label'] ?? ''; ?>
					<th><label for="be_short_wed_label"><?php esc_html_e('Wednesday Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_wed_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_thu_label'] ?? ''; ?>
					<th><label for="be_short_thu_label"><?php esc_html_e('Thursday Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_thu_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_fri_label'] ?? ''; ?>
					<th><label for="be_short_fri_label"><?php esc_html_e('Friday Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_fri_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_sat_label'] ?? ''; ?>
					<th><label for="be_short_sat_label"><?php esc_html_e('Saturday Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_sat_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_sun_label'] ?? ''; ?>
					<th><label for="be_short_sun_label"><?php esc_html_e('Sunday Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_sun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e('Week Full Labels') ?></th></tr>
				<tr>
					<?php $value = $all_labels['be_full_mon_label'] ?? ''; ?>
					<th><label for="be_full_mon_label"><?php esc_html_e('Monday Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_mon_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_tue_label'] ?? ''; ?>
					<th><label for="be_full_tue_label"><?php esc_html_e('Tuesday Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_tue_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_wed_label'] ?? ''; ?>
					<th><label for="be_full_wed_label"><?php esc_html_e('Wednesday Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_wed_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_thu_label'] ?? ''; ?>
					<th><label for="be_full_thu_label"><?php esc_html_e('Thursday Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_thu_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_fri_label'] ?? ''; ?>
					<th><label for="be_full_fri_label"><?php esc_html_e('Friday Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_fri_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_sat_label'] ?? ''; ?>
					<th><label for="be_full_sat_label"><?php esc_html_e('Saturday Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_sat_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_sun_label'] ?? ''; ?>
					<th><label for="be_full_sun_label"><?php esc_html_e('Sunday Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_sun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e('Month Short Labels') ?></th></tr>
				<tr>
					<?php $value = $all_labels['be_short_jan_label'] ?? ''; ?>
					<th><label for="be_short_jan_label"><?php esc_html_e('January Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_jan_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_feb_label'] ?? ''; ?>
					<th><label for="be_short_feb_label"><?php esc_html_e('February Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_feb_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_mar_label'] ?? ''; ?>
					<th><label for="be_short_mar_label"><?php esc_html_e('March Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_mar_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_apr_label'] ?? ''; ?>
					<th><label for="be_short_apr_label"><?php esc_html_e('April Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_apr_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_may_label'] ?? ''; ?>
					<th><label for="be_short_may_label"><?php esc_html_e('May Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_may_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_jun_label'] ?? ''; ?>
					<th><label for="be_short_jun_label"><?php esc_html_e('June Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_jun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_jul_label'] ?? ''; ?>
					<th><label for="be_short_jul_label"><?php esc_html_e('July Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_jul_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_aug_label'] ?? ''; ?>
					<th><label for="be_short_aug_label"><?php esc_html_e('August Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_aug_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_sep_label'] ?? ''; ?>
					<th><label for="be_short_sep_label"><?php esc_html_e('September Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_sep_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_oct_label'] ?? ''; ?>
					<th><label for="be_short_oct_label"><?php esc_html_e('October Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_oct_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_nov_label'] ?? ''; ?>
					<th><label for="be_short_nov_label"><?php esc_html_e('November Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_nov_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_short_dec_label'] ?? ''; ?>
					<th><label for="be_short_dec_label"><?php esc_html_e('December Short Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_short_dec_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e('Month Full Labels') ?></th></tr>
				<tr>
					<?php $value = $all_labels['be_full_jan_label'] ?? ''; ?>
					<th><label for="be_full_jan_label"><?php esc_html_e('January Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_jan_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_feb_label'] ?? ''; ?>
					<th><label for="be_full_feb_label"><?php esc_html_e('February Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_feb_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_mar_label'] ?? ''; ?>
					<th><label for="be_full_mar_label"><?php esc_html_e('March Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_mar_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_apr_label'] ?? ''; ?>
					<th><label for="be_full_apr_label"><?php esc_html_e('April Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_apr_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_may_label'] ?? ''; ?>
					<th><label for="be_full_may_label"><?php esc_html_e('May Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_may_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_jun_label'] ?? ''; ?>
					<th><label for="be_full_jun_label"><?php esc_html_e('June Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_jun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_jul_label'] ?? ''; ?>
					<th><label for="be_full_jul_label"><?php esc_html_e('July Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_jul_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_aug_label'] ?? ''; ?>
					<th><label for="be_full_aug_label"><?php esc_html_e('August Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_aug_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_sep_label'] ?? ''; ?>
					<th><label for="be_full_sep_label"><?php esc_html_e('September Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_sep_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_oct_label'] ?? ''; ?>
					<th><label for="be_full_oct_label"><?php esc_html_e('October Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_oct_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_nov_label'] ?? ''; ?>
					<th><label for="be_full_nov_label"><?php esc_html_e('November Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_nov_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['be_full_dec_label'] ?? ''; ?>
					<th><label for="be_full_dec_label"><?php esc_html_e('December Full Label', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[be_full_dec_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['booking_successful_message'] ?? ''; ?>
					<th><label for="booking_successful_message"><?php esc_html_e('Booking Successful Message', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[booking_successful_message]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['booking_failure_message'] ?? ''; ?>
					<th><label for="booking_failure_message"><?php esc_html_e('Booking Failure Message', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_booking_all_labels[booking_failure_message]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_appointment_notification() {
			settings_fields('be_client_email_settings');
			do_settings_sections('be_client_email_settings');
			$email_settings = get_option('be_all_email_settings');
			?>
			<h3><?php esc_html_e('Booking Emails', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr><th colspan="2"><?php esc_html_e('Appointment Confirmation Email For Client', 'book-easy'); ?></th></tr>
				<tr>
					<?php $value = $email_settings['client_appointment_confirmation_email_enable'] ?? ''; ?>
					<th><label for="client_appointment_confirmation_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
					<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_confirmation_email_enable]" id="client_appointment_confirmation_email_enable" value="yes" <?php checked('yes', $value); ?> />
						<span><?php esc_html_e('Enable this option to send email when the appointment is confirmed.', 'book-easy'); ?></span>		
						</label></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_confirmation_email_subject'] ?? ''; ?>
					<th><label for="client_appointment_confirmation_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_email_settings[client_appointment_confirmation_email_subject]" class="regular-text" id="client_appointment_confirmation_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_confirmation_email_body'] ?? ''; ?>
					<th><label for="client_appointment_confirmation_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
					<td>
						<?php wp_editor( $value, 'client_appointment_confirmation_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_confirmation_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
					</td>
				</tr>

				<tr><th colspan="2"><?php esc_html_e('Appointment Reminder Email', 'book-easy'); ?></th></tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reminder_email_enable'] ?? ''; ?>
					<th><label for="client_appointment_reminder_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
					<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_reminder_email_enable]" id="client_appointment_reminder_email_enable" value="yes" <?php checked('yes', $value); ?> />
						<span><?php esc_html_e('Enable this option to send reminder email.', 'book-easy'); ?></span>		
						</label></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reminder_email_subject'] ?? ''; ?>
					<th><label for="client_appointment_reminder_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_email_settings[client_appointment_reminder_email_subject]" class="regular-text" id="client_appointment_reminder_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reminder_email_body'] ?? ''; ?>
					<th><label for="client_appointment_reminder_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
					<td>
						<?php wp_editor( $value, 'client_appointment_reminder_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_reminder_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
					</td>
				</tr>

				<tr><th colspan="2"><?php esc_html_e('Appointment Cancellation Email', 'book-easy'); ?></th></tr>
				<tr>
					<?php $value = $email_settings['client_appointment_cancellation_email_enable'] ?? ''; ?>
					<th><label for="client_appointment_cancellation_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
					<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_cancellation_email_enable]" id="client_appointment_cancellation_email_enable" value="yes" <?php checked('yes', $value); ?> />
						<span><?php esc_html_e('Enable this option to send email on cancellation.', 'book-easy'); ?></span>		
						</label></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_cancellation_email_subject'] ?? ''; ?>
					<th><label for="client_appointment_cancellation_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_email_settings[client_appointment_cancellation_email_subject]" class="regular-text" id="client_appointment_cancellation_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_cancellation_email_body'] ?? ''; ?>
					<th><label for="client_appointment_cancellation_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
					<td>
						<?php wp_editor( $value, 'client_appointment_cancellation_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_cancellation_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
					</td>
				</tr>

				<tr><th colspan="2"><?php esc_html_e('Appointment Reschedule Email', 'book-easy'); ?></th></tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reschedule_email_enable'] ?? ''; ?>
					<th><label for="client_appointment_reschedule_email_enable"><?php esc_html_e('Enable', 'book-easy'); ?></label></th>
					<td><label><input type="checkbox" name="be_all_email_settings[client_appointment_reschedule_email_enable]" id="client_appointment_reschedule_email_enable" value="yes" <?php checked('yes', $value); ?> />
						<span><?php esc_html_e('Enable this option to send email on appointment reschedule.', 'book-easy'); ?></span>		
						</label></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reschedule_email_subject'] ?? ''; ?>
					<th><label for="client_appointment_reschedule_email_subject"><?php esc_html_e('Email Subject', 'book-easy'); ?></label></th>
					<td><input type="text" name="be_all_email_settings[client_appointment_reschedule_email_subject]" class="regular-text" id="client_appointment_reschedule_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reschedule_email_body'] ?? ''; ?>
					<th><label for="client_appointment_reschedule_email_body"><?php esc_html_e('Email Body', 'book-easy'); ?></label></th>
					<td>
						<?php wp_editor( $value, 'client_appointment_reschedule_email_body', array( 'textarea_name' => 'be_all_email_settings[client_appointment_reschedule_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
					</td>
				</tr>
			</table>
			<?php
        }
		public static function be_settings_integration() {
			settings_fields('be_integration_settings');
			do_settings_sections('be_integration_settings');
			?>
			<h3><?php esc_html_e('Settings', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = get_option( 'be_settings_integration_provider' ); ?>
					<th><label for="be_settings_integration_provider"><?php esc_html_e( 'Choose Provider', 'book-easy' ); ?></label></th>
					<td>
						<select name="be_settings_integration_provider" id="be_settings_integration_provider" class="regular-text">
							<option value="google" <?php selected( 'google', $value ); ?>><?php esc_html_e( 'Google', 'book-easy' ); ?></option>
							<option value="zoom" <?php selected( 'zoom', $value ); ?>><?php esc_html_e( 'Zoom', 'book-easy' ); ?></option>
						</select>
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_google_integration() {
			settings_fields('be_google_settings');
			do_settings_sections('be_google_settings');
			$connectedEmail = get_option("be_google_user_email");
// 			$manager        = new MeetingManager();
			$provider       = MeetingManager::get_provider( 'google' );
			$auth_url       = $provider->connect_url();
			$google_connected = $provider->is_connected();
			?>
			<h3><?php esc_html_e('Google Settings', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = get_option( 'be_google_client_id' ); ?>
					<th><label for="be_google_client_id"><?php esc_html_e( 'Client ID', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_google_client_id" id="be_google_client_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = get_option( 'be_google_secret_id' ); ?>
					<th><label for="be_google_secret_id"><?php esc_html_e( 'Client Secret', 'book-easy' ); ?></label></th>
					<td>
						<input type="password" name="be_google_secret_id" id="be_google_secret_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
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
			<?php
		}
		public static function be_zoom_integration() {
			settings_fields('be_zoom_settings');
			do_settings_sections('be_zoom_settings');
			$connectedEmail = get_option("be_zoom_user_email");
			$provider       = MeetingManager::get_provider( 'zoom' );
// 			$test = $provider->create_meeting(array('from' => '10:00', 'to' => '12:00', 'date' => '12-05-2026'));
			$auth_url       = $provider->connect_url();
			$connected = $provider->is_connected();
			?>
			<h3><?php esc_html_e('Zoom Settings', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = get_option( 'be_zoom_client_id' ); ?>
					<th><label for="be_zoom_client_id"><?php esc_html_e( 'Client ID', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_zoom_client_id" id="be_zoom_client_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = get_option( 'be_zoom_secret_id' ); ?>
					<th><label for="be_zoom_secret_id"><?php esc_html_e( 'Client Secret', 'book-easy' ); ?></label></th>
					<td>
						<input type="password" name="be_zoom_secret_id" id="be_zoom_secret_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e('Connect Zoom', 'book-easy'); ?></th>
					<td>
						<?php if ( empty( $connected ) ) { ?>
						<a class="button button-primary" href="<?php echo esc_url($auth_url); ?>" target="_blank"><?php esc_html_e( 'Connect Zoom', 'book-easy' ); ?></a>
						<?php } else { ?>
						<span style="color:green;" class="button"><?php esc_html_e( 'Connected', 'book-easy' ); ?></span>
						<span class="button be-disconnect-zoom"><span class="dashicons dashicons-no"></span></span>
						<?php } ?>
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_microsoft_integration() {
			$user_id        = get_current_user_id();
			?>
			<h3><?php esc_html_e('Microsoft Settings', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<th><?php esc_html_e('Connect Google', 'book-easy'); ?></th>
					<td>
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_paypal_integration() {
			$settings        = get_option( 'be_payment_settings' );
			$paypal_settings = $settings['paypal'] ?? array();
			?>
			<h3><?php esc_html_e('Paypal Settings', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $paypal_settings['enable'] ?? ''; ?>
					<th><label for="be_paypal_enable"><?php esc_html_e( 'Enable', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[paypal][enable]" id="be_paypal_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['title'] ?? ''; ?>
					<th><label for="be_paypal_title"><?php esc_html_e( 'Title', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[paypal][title]" id="be_paypal_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['client_id'] ?? ''; ?>
					<th><label for="be_paypal_client_id"><?php esc_html_e( 'Client ID', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[paypal][client_id]" id="be_paypal_client_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['secret_id'] ?? ''; ?>
					<th><label for="be_paypal_client_secret_id"><?php esc_html_e( 'Client Secret', 'book-easy' ); ?></label></th>
					<td>
						<input type="password" name="be_payment_settings[paypal][secret_id]" id="be_paypal_client_secret_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['instructions'] ?? ''; ?>
					<th><label for="be_cpaypal_instructions"><?php esc_html_e( 'Instructions', 'book-easy' ); ?></label></th>
					<td>
						<textarea name="be_payment_settings[paypal][instructions]" id="be_paypal_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['mode'] ?? ''; ?>
					<th><label for="be_paypal_mode"><?php esc_html_e( 'Mode', 'book-easy' ); ?></label></th>
					<td>
						<select name="be_payment_settings[paypal][mode]" id="be_paypal_mode" class="regular-text">
							<option value="sandbox" <?php selected( 'sandbox', $value ); ?>><?php esc_html_e( 'Sandbox', 'book-easy' ); ?></option>
							<option value="live" <?php selected( 'live', $value ); ?>><?php esc_html_e( 'Live', 'book-easy' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['recommended'] ?? ''; ?>
					<th><label for="be_paypal_recommended"><?php esc_html_e( 'is Recommended?', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[paypal][recommended]" id="be_paypal_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_stripe_integration() {
			$settings        = get_option( 'be_payment_settings' );
			$stripe_settings = $settings['stripe'] ?? array();
			?>
			<h3><?php esc_html_e('Stripe Settings', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $stripe_settings['enable'] ?? ''; ?>
					<th><label for="be_stripe_enable"><?php esc_html_e( 'Enable', 'book-easy' ); ?></label></th>
					<td>
						<label><input type="checkbox" name="be_payment_settings[stripe][enable]" id="be_stripe_enable" value="yes" <?php checked( 'yes', $value ); ?> />
							<span><?php esc_html_e( 'Enable stripe payment.', 'book-easy' ); ?></span></label>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['mode'] ?? ''; ?>
					<th><label for="be_stripe_enable"><?php esc_html_e( 'Mode', 'book-easy' ); ?></label></th>
					<td>
						<select name="be_payment_settings[stripe][mode]" id="be_stripe_mode" class="regular-text">
							<option value="test" <?php selected( 'test', $value ); ?>><?php esc_html_e( 'Test', 'book-easy'); ?></option>
							<option value="live" <?php selected( 'live', $value ); ?>><?php esc_html_e( 'Live', 'book-easy'); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['title'] ?? ''; ?>
					<th><label for="be_stripe_title"><?php esc_html_e( 'Title', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[stripe][title]" id="be_stripe_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['test_secret_key'] ?? ''; ?>
					<th><label for="be_stripe_secret_key"><?php esc_html_e( 'Test Secret Key', 'book-easy' ); ?></label></th>
					<td>
						<input type="password" name="be_payment_settings[stripe][test_secret_key]" id="be_stripe_test_secret_key" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['test_publishable_key'] ?? ''; ?>
					<th><label for="be_stripe_publishable_key"><?php esc_html_e( 'Test Publishable Key', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[stripe][test_publishable_key]" id="be_stripe_test_publishable_key" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['secret_key'] ?? ''; ?>
					<th><label for="be_stripe_secret_key"><?php esc_html_e( 'Live Secret Key', 'book-easy' ); ?></label></th>
					<td>
						<input type="password" name="be_payment_settings[stripe][secret_key]" id="be_stripe_secret_key" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['publishable_key'] ?? ''; ?>
					<th><label for="be_stripe_publishable_key"><?php esc_html_e( 'Live Publishable Key', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[stripe][publishable_key]" id="be_stripe_publishable_key" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['success_url'] ?? ''; ?>
					<th><label for="be_stripe_success_url"><?php esc_html_e( 'Success URL', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[stripe][success_url]" id="be_stripe_success_url" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['cancel_url'] ?? ''; ?>
					<th><label for="be_stripe_cancel_url"><?php esc_html_e( 'Cancel URL', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[stripe][cancel_url]" id="be_stripe_cancel_url" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['instructions'] ?? ''; ?>
					<th><label for="be_stripe_instructions"><?php esc_html_e( 'Instructions', 'book-easy' ); ?></label></th>
					<td>
						<textarea name="be_payment_settings[stripe][instructions]" id="be_stripe_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['recommended'] ?? ''; ?>
					<th><label for="be_stripe_recommended"><?php esc_html_e( 'is Recommended?', 'book-easy' ); ?></label></th>
					<td>
						<label><input type="checkbox" name="be_payment_settings[stripe][recommended]" id="be_stripe_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
							<span><?php esc_html_e( 'Is this payment gateway recommended?', 'book-easy' ); ?></span></label>
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_bank_integration() {
			$settings      = get_option( 'be_payment_settings' );
			$bank_settings = $settings['bank'] ?? array();
			?>
			<h3><?php esc_html_e('Bank Transfer', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $bank_settings['enable'] ?? ''; ?>
					<th><label for="be_bank_payment_enable"><?php esc_html_e( 'Enable', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[bank][enable]" id="be_bank_payment_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['title'] ?? ''; ?>
					<th><label for="be_bank_payment_title"><?php esc_html_e( 'Title', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[bank][title]" id="be_bank_payment_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['instructions'] ?? ''; ?>
					<th><label for="be_bank_payment_instructions"><?php esc_html_e( 'Instructions', 'book-easy' ); ?></label></th>
					<td>
						<textarea name="be_payment_settings[bank][instructions]" id="be_bank_payment_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['name'] ?? ''; ?>
					<th><label for="be_bank_payment_name"><?php esc_html_e( 'Bank Name', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[bank][name]" id="be_bank_payment_name" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['account_number'] ?? ''; ?>
					<th><label for="be_bank_payment_account_number"><?php esc_html_e( 'Account Number', 'book-easy' ); ?></label></th>
					<td>
						<input type="number" name="be_payment_settings[bank][account_number]" id="be_bank_payment_account_number" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['iban'] ?? ''; ?>
					<th><label for="be_bank_payment_iban"><?php esc_html_e( 'IBAN', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[bank][iban]" id="be_bank_payment_iban" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['swift'] ?? ''; ?>
					<th><label for="be_bank_payment_swift"><?php esc_html_e( 'SWIFT', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[bank][swift]" id="be_bank_payment_swift" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['country'] ?? ''; ?>
					<th><label for="be_bank_payment_country"><?php esc_html_e( 'Country', 'book-easy' ); ?></label></th>
					<td>
						<select name="be_payment_settings[bank][country]" id="be_bank_payment_country" class="regular-text">
							<?php foreach( be_get_countries() as $key => $country ) { ?>
								<option value="<?php echo esc_attr( $key ) ?>" <?php selected( $key, $value ) ?>><?php echo esc_html( $country ); ?></option>
							<?php } ?>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['recommended'] ?? ''; ?>
					<th><label for="be_bank_recommended"><?php esc_html_e( 'is Recommended?', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[bank][recommended]" id="be_bank_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_cash_integration() {
			$settings      = get_option( 'be_payment_settings' );
			$cash_settings = $settings['cash'] ?? array();
			?>
			<h3><?php esc_html_e('Cash Payment', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $cash_settings['enable'] ?? ''; ?>
					<th><label for="be_cash_payment_enable"><?php esc_html_e( 'Enable', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[cash][enable]" id="be_cash_payment_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $cash_settings['title'] ?? ''; ?>
					<th><label for="be_cash_payment_title"><?php esc_html_e( 'Title', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[cash][title]" id="be_cash_payment_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $cash_settings['instructions'] ?? ''; ?>
					<th><label for="be_cash_payment_instructions"><?php esc_html_e( 'Instructions', 'book-easy' ); ?></label></th>
					<td>
						<textarea name="be_payment_settings[cash][instructions]" id="be_cash_payment_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $cash_settings['recommended'] ?? ''; ?>
					<th><label for="be_cash_recommended"><?php esc_html_e( 'is Recommended?', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[cash][recommended]" id="be_cash_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_jazzcash_integration() {
			$settings          = get_option( 'be_payment_settings' );
			$jazzcash_settings = $settings['jazzcash'] ?? array();
			?>
			<h3><?php esc_html_e('Jazz Cash', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $jazzcash_settings['enable'] ?? ''; ?>
					<th><label for="be_jazzcash_enable"><?php esc_html_e( 'Enable', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[jazzcash][enable]" id="be_jazzcash_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $jazzcash_settings['title'] ?? ''; ?>
					<th><label for="be_jazzcash_title"><?php esc_html_e( 'Title', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[jazzcash][title]" id="be_jazzcash_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $jazzcash_settings['account_number'] ?? ''; ?>
					<th><label for="be_jazzcash_account_number"><?php esc_html_e( 'Account Number', 'book-easy' ); ?></label></th>
					<td>
						<input type="number" name="be_payment_settings[jazzcash][account_number]" id="be_jazzcash_account_number" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $jazzcash_settings['instructions'] ?? ''; ?>
					<th><label for="be_jazzcash_instructions"><?php esc_html_e( 'Instructions', 'book-easy' ); ?></label></th>
					<td>
						<textarea name="be_payment_settings[jazzcash][instructions]" id="be_jazzcash_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $jazzcash_settings['recommended'] ?? ''; ?>
					<th><label for="be_jazzcash_recommended"><?php esc_html_e( 'is Recommended?', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[jazzcash][recommended]" id="be_jazzcash_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_easypaisa_integration() {
			$settings           = get_option( 'be_payment_settings' );
			$easypaisa_settings = $settings['easypaisa'] ?? array();
			?>
			<h3><?php esc_html_e('Easy Paisa', 'book-easy'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $easypaisa_settings['enable'] ?? ''; ?>
					<th><label for="be_easypaisa_enable"><?php esc_html_e( 'Enable', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[easypaisa][enable]" id="be_easypaisa_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $easypaisa_settings['title'] ?? ''; ?>
					<th><label for="be_easypaisa_title"><?php esc_html_e( 'Title', 'book-easy' ); ?></label></th>
					<td>
						<input type="text" name="be_payment_settings[easypaisa][title]" id="be_easypaisa_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $easypaisa_settings['account_number'] ?? ''; ?>
					<th><label for="be_easypaisa_account_number"><?php esc_html_e( 'Account Number', 'book-easy' ); ?></label></th>
					<td>
						<input type="number" name="be_payment_settings[easypaisa][account_number]" id="be_easypaisa_account_number" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $easypaisa_settings['instructions'] ?? ''; ?>
					<th><label for="be_easypaisa_instructions"><?php esc_html_e( 'Instructions', 'book-easy' ); ?></label></th>
					<td>
						<textarea name="be_payment_settings[easypaisa][instructions]" id="be_easypaisa_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $easypaisa_settings['recommended'] ?? ''; ?>
					<th><label for="be_easypaisa_recommended"><?php esc_html_e( 'is Recommended?', 'book-easy' ); ?></label></th>
					<td>
						<input type="checkbox" name="be_payment_settings[easypaisa][recommended]" id="be_easypaisa_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function be_email_template() { 
			settings_fields('be_email_display_settings');
			do_settings_sections('be_email_display_settings');
			$settings = get_option('be_email_display_all_settings');
			?>
				<h3><?php esc_html_e('Email Settings', 'book-easy'); ?></h3>
				<table class="form-table">
					<tr>
						<?php 
							$value   = !empty($settings['be_email_logo']) ? $settings['be_email_logo'] : '';
							$img_src = !empty($value) ? wp_get_attachment_url($value) : ''; 
						?>
						<th><label for="be_email_logo"><?php esc_html_e('Template Logo', 'book-easy'); ?></label></th>
						<td>
							<div class="be_email_logo_wrapper">
								<?php
							if ( !empty($img_src) ) {
								printf( '<img src="%s" class="be_view_email_logo" width="70" />', esc_url( $img_src ) );
							}
								?>
							</div>
							<a href="#" class="button be_upload_email_logo"><?php echo esc_attr( 'Upload', 'book-easy' ); ?></a>
							<a href="#" class="button be_remove_email_logo"><?php echo esc_attr( 'Remove', 'book-easy' ); ?></a>
							<input type="hidden" name="be_email_display_all_settings[be_email_logo]" id="be_email_logo" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_set_email_from_name'] ?? '' ?>
						<th><label for="be_set_email_from_name"><?php esc_html_e('Email From Name', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_email_display_all_settings[be_set_email_from_name]" class="regular-text" id="be_set_email_from_name" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_set_from_email'] ?? '' ?>
						<th><label for="be_set_from_email"><?php esc_html_e('From Email', 'book-easy'); ?></label></th>
						<td><input type="text" name="be_email_display_all_settings[be_set_from_email]" class="regular-text" id="be_set_from_email" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_email_header_bg_color'] ?? '' ?>
						<th><label for="be_email_header_bg_color"><?php esc_html_e('Email Header Background Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_header_bg_color]" id="be_email_header_bg_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_email_header_text_color'] ?? '' ?>
						<th><label for="be_email_header_text_color"><?php esc_html_e('Email Header Text Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_header_text_color]" id="be_email_header_text_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_email_body_bg_color'] ?? '' ?>
						<th><label for="be_email_body_bg_color"><?php esc_html_e('Email Body Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_body_bg_color]" id="be_email_body_bg_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_email_body_text_color'] ?? '' ?>
						<th><label for="be_email_body_text_color"><?php esc_html_e('Email Body Text Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_body_text_color]" id="be_email_body_text_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_email_footer_bg_color'] ?? '' ?>
						<th><label for="be_email_footer_bg_color"><?php esc_html_e('Email Footer Background Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_footer_bg_color]" id="be_email_footer_bg_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_email_footer_text_color'] ?? '' ?>
						<th><label for="be_email_footer_text_color"><?php esc_html_e('Email Footer Text Color', 'book-easy'); ?></label></th>
						<td>
							<input type="text" name="be_email_display_all_settings[be_email_footer_text_color]" id="be_email_footer_text_color" class="be_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_email_header_text'] ?? '' ?>
						<th><label for="be_email_header_text"><?php esc_html_e('Email Template Header Text', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'be_email_header_text', array( 'textarea_name' => 'be_email_display_all_settings[be_email_header_text]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr>
						<?php $value = $settings['be_email_footer_text'] ?? '' ?>
						<th><label for="be_email_footer_text"><?php esc_html_e('Email Template Footer Text', 'book-easy'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'be_email_footer_text', array( 'textarea_name' => 'be_email_display_all_settings[be_email_footer_text]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
				</table>
			<?php
		}
		public static function be_quick_help() { ?>
			<div class="be_quick_help">
				<h3><?php esc_html_e('Quick Help', 'book-easy'); ?></h3>
				<div><code>{booking_calendar}</code> <?php esc_html_e('Add {booking_calendar} to display calender for bookings and appointments.', 'book-easy'); ?></div>
				<div><code>{booking_profile}</code> <?php esc_html_e('Add {booking_profile} to display profile page of the customer.', 'book-easy'); ?></div>
				
				<div><code>{customer_name}</code> <?php esc_html_e('Customer name.', 'book-easy'); ?></div>
				
				<div><code>{booking_date}</code> <?php esc_html_e('Appointment date.', 'book-easy'); ?></div>
				
				<div><code>{start_time}</code> <?php esc_html_e('Starting time of appointment.', 'book-easy'); ?></div>
				
				<div><code>{end_time}</code> <?php esc_html_e('Ending time of appointment.', 'book-easy'); ?></div>
				
				<div><code>{meeting_link}</code> <?php esc_html_e('Connected service meeting link.', 'book-easy'); ?></div>
				
				<div><code>{provider}</code> <?php esc_html_e('Provider Name.', 'book-easy'); ?></div>
				
				<div><code>{service}</code> <?php esc_html_e('Service title.', 'book-easy'); ?></div>
				
			</div>
			<?php
		}
	}
	new BE_Booking_Settings();
}