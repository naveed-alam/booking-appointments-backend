<?php
namespace WPMAJESTY_BOOKING;
defined( 'ABSPATH' ) || exit;
if( ! class_exists('WPMAJESTY_Booking_Settings') ) {
	class WPMAJESTY_Booking_Settings {
		public function __construct() {
			$current = isset( $_GET['tab']) ? sanitize_text_field($_GET['tab']) : 'general-settings';
	        $tabs = array(
				'general-settings'     => esc_html__('General Settings', 'booking-and-appointment'),
				'labels-settings'      => esc_html__('Labels', 'booking-and-appointment'),
				'display-settings'     => esc_html__('Display Settings', 'booking-and-appointment'),
				'app-integrations'      => esc_html__('App Integrations', 'booking-and-appointment'),
				'payment-integrations'  => esc_html__('Payment Integrations', 'booking-and-appointment'),
				'notification-settings' => esc_html__('Notification Settings', 'booking-and-appointment'),
				'quick-help'            => esc_html__('Quick Help', 'booking-and-appointment'),
	        );
	        self::wpmajesty_init_tabs( apply_filters('wpmajesty_general_settings', $tabs) );
			self::wpmajesty_render_sub_tabs( $current );
	        self::wpmajesty_current_tab( apply_filters('wpmajesty_current_setting_tab', $current) );
		}
		public static function wpmajesty_render_sub_tabs( $parent_tab ) {
			$sub_tabs = array(
				'notification-settings' => array(
					'notifications'   => esc_html__( 'Notification Settings', 'booking-and-appointment' ),
					'email-template' => esc_html__( 'Email Template', 'booking-and-appointment' )
				),
				'app-integrations' => array(
					'settings'  => esc_html__( 'Settings', 'booking-and-appointment' ),
					'google'    => esc_html__( 'Google', 'booking-and-appointment' ),
					'zoom'      => esc_html__( 'Zoom', 'booking-and-appointment' )
				),
				'payment-integrations' => array(
					'paypal' => esc_html__( 'Paypal', 'booking-and-appointment' ),
					'stripe' => esc_html__( 'Stripe', 'booking-and-appointment' ),
					'bank' => esc_html__( 'Bank Transfer', 'booking-and-appointment' ),
					'cash' => esc_html__( 'Cash on Arrival', 'booking-and-appointment' ),
					'jazzcash' => esc_html__( 'Jazz Cash', 'booking-and-appointment' ),
					'easypaisa' => esc_html__( 'Easy Paisa', 'booking-and-appointment' ),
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
				$url = admin_url("admin.php?page=wpmajesty-booking-calender&tab={$parent_tab}&section={$key}");
				echo '<li>';
				echo '<a href="'.esc_url($url).'" class="'.esc_attr($class).'">'.esc_html($label).'</a>';

				if ( ++$i < count($sub_tabs[$parent_tab]) ) {
					echo ' | ';
				}
				echo '</li>';
			}

			echo '</ul>';
		}
		public static function wpmajesty_init_tabs( $tabs = array() ) {
	        $current = isset($_GET['tab']) ? $_GET['tab'] : 'general-settings';
	        echo '<div class="wrap"><form method="post" action="options.php"><nav class="nav-tab-wrapper">';
			settings_errors();
	        foreach( $tabs as $tab => $name ) {
				$class = ($tab === $current) ? 'nav-tab-active' : '';
				printf('<a class="nav-tab %s" href="%s">%s</a>',
				esc_attr( $class ), esc_url( admin_url("admin.php?page=wpmajesty-booking-calender&tab={$tab}") ), esc_html( $name ) );
	        }
	        echo '</nav>';
	    }
	    public static function wpmajesty_current_tab( $current = 'general-settings' ) {
			$current_section = isset($_GET['section']) ? sanitize_text_field($_GET['section']) : '';
	        switch( $current ) {
				case 'general-settings':
					self::wpmajesty_general_settings();
					break;
				case 'labels-settings':
					self::wpmajesty_labels_settings();
					break;
				case 'display-settings':
					self::wpmajesty_display_settings();
					break;
				case 'notification-settings':
					switch ( $current_section ) {
						case 'notifications':
							self::wpmajesty_appointment_notification();
							break;
						case 'email-template':
							self::wpmajesty_email_template();
							break;
						default:
							self::wpmajesty_appointment_notification();
							break;
					}
					break;
				case 'app-integrations':
					switch ( $current_section ) {
						case 'google':
							self::wpmajesty_google_integration();
							break;
						case 'zoom':
							self::wpmajesty_zoom_integration();
							break;
						default:
							self::wpmajesty_settings_integration();
							break;
					}
					break;
				case 'payment-integrations':
					settings_fields('wpmajesty_payment_settings');
					do_settings_sections('wpmajesty_payment_settings');
					switch ( $current_section ) {
						case 'paypal':
							self::wpmajesty_paypal_integration();
							break;
						case 'stripe':
							self::wpmajesty_stripe_integration();
							break;
						case 'bank':
							self::wpmajesty_bank_integration();
							break;
						case 'cash':
							self::wpmajesty_cash_integration();
							break;
						case 'jazzcash':
							self::wpmajesty_jazzcash_integration();
							break;
						case 'easypaisa':
							self::wpmajesty_easypaisa_integration();
							break;
						default:
							self::wpmajesty_paypal_integration();
							break;
					}
					break;
				case 'quick-help':
					self::wpmajesty_quick_help();
					break;
				default:
					self::wpmajesty_general_settings();
					break;
            }
			submit_button();
			echo '</form></div>';
	    }
	    public static function wpmajesty_general_settings() {
			settings_fields('wpmajesty_book_settings');
			do_settings_sections('wpmajesty_book_settings');
			$all_settings = get_option('wpmajesty_general_settings');
			?>
			<h3><?php esc_html_e( 'Booking Calender Basic Settings', 'booking-and-appointment' ); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $all_settings['wpmajesty_week_start'] ?? ''; ?>
					<th><label for="wpmajesty_week_start"><?php esc_html_e('Set Month Starting Week', 'booking-and-appointment'); ?></label></th>
					<td><select name="wpmajesty_general_settings[wpmajesty_week_start]" class="regular-text" id="wpmajesty_week_start">
						<option value="0" <?php selected( 0, $value ); ?>><?php esc_html_e( 'Sunday', 'booking-and-appointment' ); ?></option>
						<option value="1" <?php selected( 1, $value ); ?>><?php esc_html_e( 'Monday', 'booking-and-appointment' ); ?></option>
						<option value="2" <?php selected( 2, $value ); ?>><?php esc_html_e( 'Tuesday', 'booking-and-appointment' ); ?></option>
						<option value="3" <?php selected( 3, $value ); ?>><?php esc_html_e( 'Wednesday', 'booking-and-appointment' ); ?></option>
						<option value="4" <?php selected( 4, $value ); ?>><?php esc_html_e( 'Thursday', 'booking-and-appointment' ); ?></option>
						<option value="5" <?php selected( 5, $value ); ?>><?php esc_html_e( 'Friday', 'booking-and-appointment' ); ?></option>
						<option value="6" <?php selected( 6, $value ); ?>><?php esc_html_e( 'Saturday', 'booking-and-appointment' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['wpmajesty_week_labels'] ?? ''; ?>
					<th><label for="wpmajesty_week_labels"><?php esc_html_e( 'Calender Header Weeks Labels', 'booking-and-appointment' ); ?></label></th>
					<td><select name="wpmajesty_general_settings[wpmajesty_week_labels]" class="regular-text" id="wpmajesty_week_labels">
						<option value="full-labels" <?php selected( 'full-labels', $value ); ?>><?php esc_html_e( 'Full Labels', 'booking-and-appointment' ); ?></option>
						<option value="short-labels" <?php selected( 'short-labels', $value ); ?>><?php esc_html_e( 'Short Labels', 'booking-and-appointment' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['wpmajesty_month_labels'] ?? ''; ?>
					<th><label for="wpmajesty_month_labels"><?php esc_html_e( 'Month Labels', 'booking-and-appointment' ); ?></label></th>
					<td>
						<select name="wpmajesty_general_settings[wpmajesty_month_labels]" class="regular-text" id="wpmajesty_month_labels">
							<option value="full-labels" <?php selected( 'full-labels', $value ); ?>><?php esc_html_e( 'Full Labels', 'booking-and-appointment' ); ?></option>
							<option value="short-labels" <?php selected( 'short-labels', $value ); ?>><?php esc_html_e( 'Short Labels', 'booking-and-appointment' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['wpmajesty_currency_symbol'] ?? ''; ?>
					<th><label for="wpmajesty_currency_symbol"><?php esc_html_e('Set Currency Symbol', 'booking-and-appointment'); ?></label></th>
					<td><select name="wpmajesty_general_settings[wpmajesty_currency_symbol]" class="regular-text" id="wpmajesty_currency_symbol">
						<?php foreach ( wpmajesty_currencies() as $key => $currency ) {
							printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( $key, $value, false ), esc_html( $currency['name'] ) );
						} ?>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['wpmajesty_currency_position'] ?? ''; ?>
					<th><label for="wpmajesty_currency_position"><?php esc_html_e('Set Currency Position', 'booking-and-appointment'); ?></label></th>
					<td><select name="wpmajesty_general_settings[wpmajesty_currency_position]" class="regular-text" id="wpmajesty_currency_position">
						<option value="left" <?php selected('left', $value); ?>><?php esc_html_e('Left', 'booking-and-appointment'); ?></option>
						<option value="right" <?php selected('right', $value); ?>><?php esc_html_e('Right', 'booking-and-appointment'); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $all_settings['wpmajesty_booking_cancellation'] ?? ''; ?>
					<th><label for="wpmajesty_booking_cancellation"><?php esc_html_e('Allow Cancellation', 'booking-and-appointment'); ?></label></th>
					<td><input type="checkbox" name="wpmajesty_general_settings[wpmajesty_booking_cancellation]" value="yes" id="wpmajesty_booking_cancellation" <?php checked( 'yes', $value ); ?> />
						<span><?php esc_html_e( 'Enable this option to allow customers to cancel their booking', 'booking-and-appointment' ); ?></span>
					</td>
				</tr>
			</table>
			<?php 
		}
		public static function wpmajesty_display_settings() {
			settings_fields('wpmajesty_display_settings');
			$all_display = get_option('wpmajesty_all_display_settings');
			do_settings_sections('wpmajesty_display_settings');
			?>
			<h3><?php esc_html_e('Display Settings', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr><th colspan="2"><?php esc_html_e(' Calendar Header', 'booking-and-appointment' ); ?></th></tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_header_bg_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_header_bg_color"><?php esc_html_e('Header Color', 'booking-and-appointment'); ?></label></th>
					<td><input name="wpmajesty_all_display_settings[wpmajesty_display_header_bg_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_header_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_header_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_header_text_color"><?php esc_html_e('Header Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_header_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_header_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_navigation_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_navigation_color"><?php esc_html_e('Navigation Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_navigation_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_navigation_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_navigation_hover_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_navigation_hover_color"><?php esc_html_e('Navigation Hover Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_navigation_hover_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_navigation_hover_color" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e(' Calendar Body', 'booking-and-appointment' ); ?></th></tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_available_date_bg_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_available_date_bg_color"><?php esc_html_e('Date Slots Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_available_date_bg_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_available_date_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_available_date_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_available_date_text_color"><?php esc_html_e('Date Slots Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_available_date_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_available_date_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_available_date_hover_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_available_date_hover_color"><?php esc_html_e('Date Slots Hover Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_available_date_hover_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_available_date_hover_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_available_date_hover_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_available_date_hover_text_color"><?php esc_html_e('Date Slots Hover Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_available_date_hover_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_available_date_hover_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_unavailable_bg_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_unavailable_bg_color"><?php esc_html_e('Unavailable Date Slots Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_unavailable_bg_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_unavailable_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_unavailable_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_unavailable_text_color"><?php esc_html_e('Unavailable Date Slots Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_unavailable_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_unavailable_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_current_date_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_current_date_color"><?php esc_html_e('Current Date Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_current_date_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_current_date_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_current_date_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_current_date_text_color"><?php esc_html_e('Current Date Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_current_date_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_current_date_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_selected_date_bg_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_bg_date_text_color"><?php esc_html_e('Selected Date Background Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_selected_date_bg_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_selected_date_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_selected_date_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_selected_date_text_color"><?php esc_html_e('Selecetd Date Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_selected_date_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_current_date_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_slot_init_bg_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_slot_init_bg_color"><?php esc_html_e('Timing Slots Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_slot_init_bg_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_slot_init_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_slot_init_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_slot_init_text_color"><?php esc_html_e('Timing Slots Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_slot_init_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_slot_init_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_slot_selection_bg_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_slot_selection_bg_color"><?php esc_html_e('Time Slot Selected Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_slot_selection_bg_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_slot_selection_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_slot_selection_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_slot_selection_text_color"><?php esc_html_e('Time Slot Selected Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_slot_selection_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_slot_selection_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_timing_slot_hover_bg_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_timing_slot_hover_bg_color"><?php esc_html_e('Timing Slot Hover Background Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_timing_slot_hover_bg_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_timing_slot_hover_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_timing_slot_hover_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_timing_slot_hover_text_color"><?php esc_html_e('Timing Slot Hover Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_timing_slot_hover_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_timing_slot_hover_text_color" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e(' Calendar Footer', 'booking-and-appointment' ); ?></th></tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_submit_button_bg_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_submit_button_bg_color"><?php esc_html_e('Submit Button Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_submit_button_bg_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_submit_button_bg_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_submit_button_text_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_submit_button_text_color"><?php esc_html_e('Submit Button Text Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_submit_button_text_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_submit_button_text_color" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_display['wpmajesty_display_loader_color'] ?? ''; ?>
					<th><label for="wpmajesty_display_loader_color"><?php esc_html_e('Loader Color', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_display_settings[wpmajesty_display_loader_color]" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" id="wpmajesty_display_loader_color" />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_labels_settings() {
			settings_fields('wpmajesty_label_settings');
			$all_labels = get_option('wpmajesty_booking_all_labels');
			do_settings_sections('wpmajesty_label_settings');
			?>
			<h3><?php esc_html_e('Label Settings', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $all_labels['wpmajesty_booking_cost_label'] ?? ''; ?>
					<th><label for="wpmajesty_booking_cost_label"><?php esc_html_e('Booking Cost Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_booking_cost_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_price_label'] ?? ''; ?>
					<th><label for="wpmajesty_price_label"><?php esc_html_e('Price Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_price_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_submit_booking_label'] ?? ''; ?>
					<th><label for="wpmajesty_submit_booking_label"><?php esc_html_e('Submit Booking Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_submit_booking_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_timing_am_label'] ?? ''; ?>
					<th><label for="wpmajesty_timing_am_label"><?php esc_html_e('Change AM Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_timing_am_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_timing_pm_label'] ?? ''; ?>
					<th><label for="wpmajesty_timing_pm_label"><?php esc_html_e('Change PM Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_timing_pm_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e('Week Short Labels', 'booking-and-appointment'); ?></th></tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_mon_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_mon_label"><?php esc_html_e('Monday Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_mon_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_tue_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_tue_label"><?php esc_html_e('Tuesday Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_tue_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_wed_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_wed_label"><?php esc_html_e('Wednesday Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_wed_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_thu_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_thu_label"><?php esc_html_e('Thursday Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_thu_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_fri_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_fri_label"><?php esc_html_e('Friday Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_fri_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_sat_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_sat_label"><?php esc_html_e('Saturday Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_sat_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_sun_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_sun_label"><?php esc_html_e('Sunday Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_sun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e('Week Full Labels', 'booking-and-appointment'); ?></th></tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_mon_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_mon_label"><?php esc_html_e('Monday Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_mon_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_tue_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_tue_label"><?php esc_html_e('Tuesday Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_tue_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_wed_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_wed_label"><?php esc_html_e('Wednesday Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_wed_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_thu_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_thu_label"><?php esc_html_e('Thursday Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_thu_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_fri_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_fri_label"><?php esc_html_e('Friday Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_fri_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_sat_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_sat_label"><?php esc_html_e('Saturday Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_sat_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_sun_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_sun_label"><?php esc_html_e('Sunday Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_sun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e('Month Short Labels', 'booking-and-appointment') ?></th></tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_jan_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_jan_label"><?php esc_html_e('January Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_jan_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_feb_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_feb_label"><?php esc_html_e('February Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_feb_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_mar_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_mar_label"><?php esc_html_e('March Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_mar_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_apr_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_apr_label"><?php esc_html_e('April Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_apr_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_may_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_may_label"><?php esc_html_e('May Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_may_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_jun_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_jun_label"><?php esc_html_e('June Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_jun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_jul_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_jul_label"><?php esc_html_e('July Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_jul_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_aug_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_aug_label"><?php esc_html_e('August Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_aug_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_sep_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_sep_label"><?php esc_html_e('September Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_sep_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_oct_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_oct_label"><?php esc_html_e('October Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_oct_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_nov_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_nov_label"><?php esc_html_e('November Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_nov_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_short_dec_label'] ?? ''; ?>
					<th><label for="wpmajesty_short_dec_label"><?php esc_html_e('December Short Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_short_dec_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr><th colspan="2"><?php esc_html_e('Month Full Labels', 'booking-and-appointment') ?></th></tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_jan_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_jan_label"><?php esc_html_e('January Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_jan_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_feb_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_feb_label"><?php esc_html_e('February Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_feb_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_mar_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_mar_label"><?php esc_html_e('March Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_mar_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_apr_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_apr_label"><?php esc_html_e('April Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_apr_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_may_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_may_label"><?php esc_html_e('May Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_may_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_jun_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_jun_label"><?php esc_html_e('June Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_jun_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_jul_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_jul_label"><?php esc_html_e('July Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_jul_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_aug_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_aug_label"><?php esc_html_e('August Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_aug_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_sep_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_sep_label"><?php esc_html_e('September Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_sep_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_oct_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_oct_label"><?php esc_html_e('October Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_oct_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_nov_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_nov_label"><?php esc_html_e('November Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_nov_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['wpmajesty_full_dec_label'] ?? ''; ?>
					<th><label for="wpmajesty_full_dec_label"><?php esc_html_e('December Full Label', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[wpmajesty_full_dec_label]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['booking_successful_message'] ?? ''; ?>
					<th><label for="booking_successful_message"><?php esc_html_e('Booking Successful Message', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[booking_successful_message]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $all_labels['booking_failure_message'] ?? ''; ?>
					<th><label for="booking_failure_message"><?php esc_html_e('Booking Failure Message', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_booking_all_labels[booking_failure_message]" class="regular-text" value="<?php echo esc_attr($value); ?>" />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_appointment_notification() {
			settings_fields('wpmajesty_client_email_settings');
			do_settings_sections('wpmajesty_client_email_settings');
			$email_settings = get_option('wpmajesty_all_email_settings');
			?>
			<h3><?php esc_html_e('Booking Emails', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr><th colspan="2"><?php esc_html_e('Appointment Confirmation Email For Client', 'booking-and-appointment'); ?></th></tr>
				<tr>
					<?php $value = $email_settings['client_appointment_confirmation_email_enable'] ?? ''; ?>
					<th><label for="client_appointment_confirmation_email_enable"><?php esc_html_e('Enable', 'booking-and-appointment'); ?></label></th>
					<td><label><input type="checkbox" name="wpmajesty_all_email_settings[client_appointment_confirmation_email_enable]" id="client_appointment_confirmation_email_enable" value="yes" <?php checked('yes', $value); ?> />
						<span><?php esc_html_e('Enable this option to send email when the appointment is confirmed.', 'booking-and-appointment'); ?></span>		
						</label></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_confirmation_email_subject'] ?? ''; ?>
					<th><label for="client_appointment_confirmation_email_subject"><?php esc_html_e('Email Subject', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_email_settings[client_appointment_confirmation_email_subject]" class="regular-text" id="client_appointment_confirmation_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_confirmation_email_body'] ?? ''; ?>
					<th><label for="client_appointment_confirmation_email_body"><?php esc_html_e('Email Body', 'booking-and-appointment'); ?></label></th>
					<td>
						<?php wp_editor( $value, 'client_appointment_confirmation_email_body', array( 'textarea_name' => 'wpmajesty_all_email_settings[client_appointment_confirmation_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
					</td>
				</tr>

				<tr><th colspan="2"><?php esc_html_e('Appointment Reminder Email', 'booking-and-appointment'); ?></th></tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reminder_email_enable'] ?? ''; ?>
					<th><label for="client_appointment_reminder_email_enable"><?php esc_html_e('Enable', 'booking-and-appointment'); ?></label></th>
					<td><label><input type="checkbox" name="wpmajesty_all_email_settings[client_appointment_reminder_email_enable]" id="client_appointment_reminder_email_enable" value="yes" <?php checked('yes', $value); ?> />
						<span><?php esc_html_e('Enable this option to send reminder email.', 'booking-and-appointment'); ?></span>		
						</label></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reminder_email_subject'] ?? ''; ?>
					<th><label for="client_appointment_reminder_email_subject"><?php esc_html_e('Email Subject', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_email_settings[client_appointment_reminder_email_subject]" class="regular-text" id="client_appointment_reminder_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reminder_email_body'] ?? ''; ?>
					<th><label for="client_appointment_reminder_email_body"><?php esc_html_e('Email Body', 'booking-and-appointment'); ?></label></th>
					<td>
						<?php wp_editor( $value, 'client_appointment_reminder_email_body', array( 'textarea_name' => 'wpmajesty_all_email_settings[client_appointment_reminder_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
					</td>
				</tr>

				<tr><th colspan="2"><?php esc_html_e('Appointment Cancellation Email', 'booking-and-appointment'); ?></th></tr>
				<tr>
					<?php $value = $email_settings['client_appointment_cancellation_email_enable'] ?? ''; ?>
					<th><label for="client_appointment_cancellation_email_enable"><?php esc_html_e('Enable', 'booking-and-appointment'); ?></label></th>
					<td><label><input type="checkbox" name="wpmajesty_all_email_settings[client_appointment_cancellation_email_enable]" id="client_appointment_cancellation_email_enable" value="yes" <?php checked('yes', $value); ?> />
						<span><?php esc_html_e('Enable this option to send email on cancellation.', 'booking-and-appointment'); ?></span>		
						</label></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_cancellation_email_subject'] ?? ''; ?>
					<th><label for="client_appointment_cancellation_email_subject"><?php esc_html_e('Email Subject', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_email_settings[client_appointment_cancellation_email_subject]" class="regular-text" id="client_appointment_cancellation_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_cancellation_email_body'] ?? ''; ?>
					<th><label for="client_appointment_cancellation_email_body"><?php esc_html_e('Email Body', 'booking-and-appointment'); ?></label></th>
					<td>
						<?php wp_editor( $value, 'client_appointment_cancellation_email_body', array( 'textarea_name' => 'wpmajesty_all_email_settings[client_appointment_cancellation_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
					</td>
				</tr>

				<tr><th colspan="2"><?php esc_html_e('Appointment Reschedule Email', 'booking-and-appointment'); ?></th></tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reschedule_email_enable'] ?? ''; ?>
					<th><label for="client_appointment_reschedule_email_enable"><?php esc_html_e('Enable', 'booking-and-appointment'); ?></label></th>
					<td><label><input type="checkbox" name="wpmajesty_all_email_settings[client_appointment_reschedule_email_enable]" id="client_appointment_reschedule_email_enable" value="yes" <?php checked('yes', $value); ?> />
						<span><?php esc_html_e('Enable this option to send email on appointment reschedule.', 'booking-and-appointment'); ?></span>		
						</label></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reschedule_email_subject'] ?? ''; ?>
					<th><label for="client_appointment_reschedule_email_subject"><?php esc_html_e('Email Subject', 'booking-and-appointment'); ?></label></th>
					<td><input type="text" name="wpmajesty_all_email_settings[client_appointment_reschedule_email_subject]" class="regular-text" id="client_appointment_reschedule_email_subject" value="<?php echo esc_attr($value); ?>" /></td>
				</tr>
				<tr>
					<?php $value = $email_settings['client_appointment_reschedule_email_body'] ?? ''; ?>
					<th><label for="client_appointment_reschedule_email_body"><?php esc_html_e('Email Body', 'booking-and-appointment'); ?></label></th>
					<td>
						<?php wp_editor( $value, 'client_appointment_reschedule_email_body', array( 'textarea_name' => 'wpmajesty_all_email_settings[client_appointment_reschedule_email_body]', 'editor_height' => 100, 'wpautop' => false )); ?>
					</td>
				</tr>
			</table>
			<?php
        }
		public static function wpmajesty_settings_integration() {
			settings_fields('wpmajesty_integration_settings');
			do_settings_sections('wpmajesty_integration_settings');
			?>
			<h3><?php esc_html_e('Settings', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = get_option( 'wpmajesty_settings_integration_provider' ); ?>
					<th><label for="wpmajesty_settings_integration_provider"><?php esc_html_e( 'Choose Provider', 'booking-and-appointment' ); ?></label></th>
					<td>
						<select name="wpmajesty_settings_integration_provider" id="wpmajesty_settings_integration_provider" class="regular-text">
							<option value="google" <?php selected( 'google', $value ); ?>><?php esc_html_e( 'Google', 'booking-and-appointment' ); ?></option>
							<option value="zoom" <?php selected( 'zoom', $value ); ?>><?php esc_html_e( 'Zoom', 'booking-and-appointment' ); ?></option>
						</select>
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_google_integration() {
			settings_fields('wpmajesty_google_settings');
			do_settings_sections('wpmajesty_google_settings');
			$connectedEmail = get_option("wpmajesty_google_user_email");
// 			$manager        = new MeetingManager();
			$provider       = MeetingManager::get_provider( 'google' );
			$auth_url       = $provider->connect_url();
			$google_connected = $provider->is_connected();
			?>
			<h3><?php esc_html_e('Google Settings', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = get_option( 'wpmajesty_google_client_id' ); ?>
					<th><label for="wpmajesty_google_client_id"><?php esc_html_e( 'Client ID', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_google_client_id" id="wpmajesty_google_client_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = get_option( 'wpmajesty_google_secret_id' ); ?>
					<th><label for="wpmajesty_google_secret_id"><?php esc_html_e( 'Client Secret', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="password" name="wpmajesty_google_secret_id" id="wpmajesty_google_secret_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e('Connect Google', 'booking-and-appointment'); ?></th>
					<td>
						<?php if ( empty( $google_connected ) ) { ?>
						<a class="button button-primary" href="<?php echo esc_url($auth_url); ?>" target="_blank"><?php esc_html_e( 'Connect Google', 'booking-and-appointment' ); ?></a>
						<?php
						} else {
							if ( ! empty( $connectedEmail ) ) { ?>
						<span class="button"><?php printf( '%s %s', esc_html__( 'Connected as', 'booking-and-appointment' ), esc_html($connectedEmail) ); ?></span>
						<?php } else {  ?>
						<span style="color:green;"><?php esc_html_e( 'Connected', 'booking-and-appointment' ); ?></span>
						<?php } ?>
						<span class="button be-disconnect-google"><span class="dashicons dashicons-no"></span></span>
						<?php } ?>
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_zoom_integration() {
			settings_fields('wpmajesty_zoom_settings');
			do_settings_sections('wpmajesty_zoom_settings');
			$connectedEmail = get_option("wpmajesty_zoom_user_email");
			$provider       = MeetingManager::get_provider( 'zoom' );
// 			$test = $provider->create_meeting(array('from' => '10:00', 'to' => '12:00', 'date' => '12-05-2026'));
			$auth_url       = $provider->connect_url();
			$connected = $provider->is_connected();
			?>
			<h3><?php esc_html_e('Zoom Settings', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = get_option( 'wpmajesty_zoom_client_id' ); ?>
					<th><label for="wpmajesty_zoom_client_id"><?php esc_html_e( 'Client ID', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_zoom_client_id" id="wpmajesty_zoom_client_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = get_option( 'wpmajesty_zoom_secret_id' ); ?>
					<th><label for="wpmajesty_zoom_secret_id"><?php esc_html_e( 'Client Secret', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="password" name="wpmajesty_zoom_secret_id" id="wpmajesty_zoom_secret_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<th><?php esc_html_e('Connect Zoom', 'booking-and-appointment'); ?></th>
					<td>
						<?php if ( empty( $connected ) ) { ?>
						<a class="button button-primary" href="<?php echo esc_url($auth_url); ?>" target="_blank"><?php esc_html_e( 'Connect Zoom', 'booking-and-appointment' ); ?></a>
						<?php } else { ?>
						<span style="color:green;" class="button"><?php esc_html_e( 'Connected', 'booking-and-appointment' ); ?></span>
						<span class="button be-disconnect-zoom"><span class="dashicons dashicons-no"></span></span>
						<?php } ?>
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_paypal_integration() {
			$settings        = get_option( 'wpmajesty_payment_settings' );
			$paypal_settings = $settings['paypal'] ?? array();
			?>
			<h3><?php esc_html_e('Paypal Settings', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $paypal_settings['enable'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_enable"><?php esc_html_e( 'Enable', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[paypal][enable]" id="wpmajesty_paypal_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['title'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_title"><?php esc_html_e( 'Title', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[paypal][title]" id="wpmajesty_paypal_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['client_id'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_client_id"><?php esc_html_e( 'Client ID', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[paypal][client_id]" id="wpmajesty_paypal_client_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['secret_id'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_client_secret_id"><?php esc_html_e( 'Client Secret', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="password" name="wpmajesty_payment_settings[paypal][secret_id]" id="wpmajesty_paypal_client_secret_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['instructions'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_instructions"><?php esc_html_e( 'Instructions', 'booking-and-appointment' ); ?></label></th>
					<td>
						<textarea name="wpmajesty_payment_settings[paypal][instructions]" id="wpmajesty_paypal_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['mode'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_mode"><?php esc_html_e( 'Mode', 'booking-and-appointment' ); ?></label></th>
					<td>
						<select name="wpmajesty_payment_settings[paypal][mode]" id="wpmajesty_paypal_mode" class="regular-text">
							<option value="sandbox" <?php selected( 'sandbox', $value ); ?>><?php esc_html_e( 'Sandbox', 'booking-and-appointment' ); ?></option>
							<option value="live" <?php selected( 'live', $value ); ?>><?php esc_html_e( 'Live', 'booking-and-appointment' ); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['webhook_id'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_webhook_id"><?php esc_html_e( 'Webhook ID', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[paypal][webhook_id]" id="wpmajesty_paypal_webhook_id" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
						<p class="description"><?php esc_html_e( 'Shown in the PayPal developer dashboard (My Apps & Credentials > your app > Webhooks) after you add the webhook URL below. Use the one of the mode selected here.', 'booking-and-appointment' ); ?></p>
					</td>
				</tr>
				<tr>
					<th><label for="wpmajesty_paypal_webhook_url"><?php esc_html_e( 'Webhook URL', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" id="wpmajesty_paypal_webhook_url" class="large-text code" readonly onclick="this.select();" value="<?php echo esc_url( \WPMAJESTY_Webhooks::paypal_webhook_url() ); ?>" />
						<p class="description"><?php esc_html_e( 'Add this URL in PayPal and subscribe it to these events: CHECKOUT.ORDER.APPROVED and PAYMENT.CAPTURE.COMPLETED.', 'booking-and-appointment' ); ?></p>
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['return_url'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_return_url"><?php esc_html_e( 'Return URL', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[paypal][return_url]" id="wpmajesty_paypal_return_url" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
						<p class="description"><?php esc_html_e( 'The page with the booking form, where the customer comes back after paying. Leave empty to use the Stripe success URL (or the home page).', 'booking-and-appointment' ); ?></p>
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['cancel_url'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_cancel_url"><?php esc_html_e( 'Cancel URL', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[paypal][cancel_url]" id="wpmajesty_paypal_cancel_url" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
						<p class="description"><?php esc_html_e( 'Where the customer lands when they cancel on PayPal. Leave empty to use the same page as the return URL.', 'booking-and-appointment' ); ?></p>
					</td>
				</tr>
				<tr>
					<?php $value = $paypal_settings['recommended'] ?? ''; ?>
					<th><label for="wpmajesty_paypal_recommended"><?php esc_html_e( 'is Recommended?', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[paypal][recommended]" id="wpmajesty_paypal_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_stripe_integration() {
			$settings        = get_option( 'wpmajesty_payment_settings' );
			$stripe_settings = $settings['stripe'] ?? array();
			?>
			<h3><?php esc_html_e('Stripe Settings', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $stripe_settings['enable'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_enable"><?php esc_html_e( 'Enable', 'booking-and-appointment' ); ?></label></th>
					<td>
						<label><input type="checkbox" name="wpmajesty_payment_settings[stripe][enable]" id="wpmajesty_stripe_enable" value="yes" <?php checked( 'yes', $value ); ?> />
							<span><?php esc_html_e( 'Enable stripe payment.', 'booking-and-appointment' ); ?></span></label>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['mode'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_mode"><?php esc_html_e( 'Mode', 'booking-and-appointment' ); ?></label></th>
					<td>
						<select name="wpmajesty_payment_settings[stripe][mode]" id="wpmajesty_stripe_mode" class="regular-text">
							<option value="test" <?php selected( 'test', $value ); ?>><?php esc_html_e( 'Test', 'booking-and-appointment'); ?></option>
							<option value="live" <?php selected( 'live', $value ); ?>><?php esc_html_e( 'Live', 'booking-and-appointment'); ?></option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['title'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_title"><?php esc_html_e( 'Title', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[stripe][title]" id="wpmajesty_stripe_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['test_secret_key'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_test_secret_key"><?php esc_html_e( 'Test Secret Key', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="password" name="wpmajesty_payment_settings[stripe][test_secret_key]" id="wpmajesty_stripe_test_secret_key" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['test_publishable_key'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_test_publishable_key"><?php esc_html_e( 'Test Publishable Key', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[stripe][test_publishable_key]" id="wpmajesty_stripe_test_publishable_key" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['secret_key'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_secret_key"><?php esc_html_e( 'Live Secret Key', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="password" name="wpmajesty_payment_settings[stripe][secret_key]" id="wpmajesty_stripe_secret_key" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['publishable_key'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_publishable_key"><?php esc_html_e( 'Live Publishable Key', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[stripe][publishable_key]" id="wpmajesty_stripe_publishable_key" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['test_webhook_secret'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_test_webhook_secret"><?php esc_html_e( 'Test Webhook Signing Secret', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="password" name="wpmajesty_payment_settings[stripe][test_webhook_secret]" id="wpmajesty_stripe_test_webhook_secret" class="regular-text" value="<?php echo esc_attr( $value ); ?>" autocomplete="off" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['webhook_secret'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_webhook_secret"><?php esc_html_e( 'Live Webhook Signing Secret', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="password" name="wpmajesty_payment_settings[stripe][webhook_secret]" id="wpmajesty_stripe_webhook_secret" class="regular-text" value="<?php echo esc_attr( $value ); ?>" autocomplete="off" />
						<p class="description"><?php esc_html_e( 'The signing secret (whsec_...) of the webhook endpoint in the Stripe dashboard, for the mode selected above.', 'booking-and-appointment' ); ?></p>
						<?php if ( empty( $stripe_settings['webhook_secret'] ) && empty( $stripe_settings['test_webhook_secret'] ) ) : ?>
								<p class="description"><strong><?php esc_html_e( 'No signing secret saved yet: Stripe webhook requests are rejected until you paste it here.', 'booking-and-appointment' ); ?></strong></p>
							<?php endif; ?>
					</td>
				</tr>
				<tr>
					<th><label for="wpmajesty_stripe_webhook_url"><?php esc_html_e( 'Webhook URL', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" id="wpmajesty_stripe_webhook_url" class="large-text code" readonly onclick="this.select();" value="<?php echo esc_url( \WPMAJESTY_Webhooks::stripe_webhook_url() ); ?>" />
						<p class="description"><?php esc_html_e( 'Subscribe this endpoint to the event: checkout.session.completed.', 'booking-and-appointment' ); ?></p>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['success_url'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_success_url"><?php esc_html_e( 'Success URL', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[stripe][success_url]" id="wpmajesty_stripe_success_url" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['cancel_url'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_cancel_url"><?php esc_html_e( 'Cancel URL', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[stripe][cancel_url]" id="wpmajesty_stripe_cancel_url" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
						<p class="description"><?php esc_html_e( 'Where the customer returns to when they leave the Stripe page without paying. Leave empty to show no back link.', 'booking-and-appointment' ); ?></p>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['product_name'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_product_name"><?php esc_html_e( 'Product Name', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[stripe][product_name]" id="wpmajesty_stripe_product_name" class="regular-text" value="<?php echo esc_attr( $value ); ?>" placeholder="Payment" />
						<p class="description"><?php esc_html_e( 'The line item name shown on the Stripe checkout page.', 'booking-and-appointment' ); ?></p>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['instructions'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_instructions"><?php esc_html_e( 'Instructions', 'booking-and-appointment' ); ?></label></th>
					<td>
						<textarea name="wpmajesty_payment_settings[stripe][instructions]" id="wpmajesty_stripe_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $stripe_settings['recommended'] ?? ''; ?>
					<th><label for="wpmajesty_stripe_recommended"><?php esc_html_e( 'is Recommended?', 'booking-and-appointment' ); ?></label></th>
					<td>
						<label><input type="checkbox" name="wpmajesty_payment_settings[stripe][recommended]" id="wpmajesty_stripe_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
							<span><?php esc_html_e( 'Is this payment gateway recommended?', 'booking-and-appointment' ); ?></span></label>
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_bank_integration() {
			$settings      = get_option( 'wpmajesty_payment_settings' );
			$bank_settings = $settings['bank'] ?? array();
			?>
			<h3><?php esc_html_e('Bank Transfer', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $bank_settings['enable'] ?? ''; ?>
					<th><label for="wpmajesty_bank_payment_enable"><?php esc_html_e( 'Enable', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[bank][enable]" id="wpmajesty_bank_payment_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['title'] ?? ''; ?>
					<th><label for="wpmajesty_bank_payment_title"><?php esc_html_e( 'Title', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[bank][title]" id="wpmajesty_bank_payment_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['instructions'] ?? ''; ?>
					<th><label for="wpmajesty_bank_payment_instructions"><?php esc_html_e( 'Instructions', 'booking-and-appointment' ); ?></label></th>
					<td>
						<textarea name="wpmajesty_payment_settings[bank][instructions]" id="wpmajesty_bank_payment_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['name'] ?? ''; ?>
					<th><label for="wpmajesty_bank_payment_name"><?php esc_html_e( 'Bank Name', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[bank][name]" id="wpmajesty_bank_payment_name" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['account_number'] ?? ''; ?>
					<th><label for="wpmajesty_bank_payment_account_number"><?php esc_html_e( 'Account Number', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="number" name="wpmajesty_payment_settings[bank][account_number]" id="wpmajesty_bank_payment_account_number" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['iban'] ?? ''; ?>
					<th><label for="wpmajesty_bank_payment_iban"><?php esc_html_e( 'IBAN', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[bank][iban]" id="wpmajesty_bank_payment_iban" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['swift'] ?? ''; ?>
					<th><label for="wpmajesty_bank_payment_swift"><?php esc_html_e( 'SWIFT', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[bank][swift]" id="wpmajesty_bank_payment_swift" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['country'] ?? ''; ?>
					<th><label for="wpmajesty_bank_payment_country"><?php esc_html_e( 'Country', 'booking-and-appointment' ); ?></label></th>
					<td>
						<select name="wpmajesty_payment_settings[bank][country]" id="wpmajesty_bank_payment_country" class="regular-text">
							<?php foreach( wpmajesty_get_countries() as $key => $country ) { ?>
								<option value="<?php echo esc_attr( $key ) ?>" <?php selected( $key, $value ) ?>><?php echo esc_html( $country ); ?></option>
							<?php } ?>
						</select>
					</td>
				</tr>
				<tr>
					<?php $value = $bank_settings['recommended'] ?? ''; ?>
					<th><label for="wpmajesty_bank_recommended"><?php esc_html_e( 'is Recommended?', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[bank][recommended]" id="wpmajesty_bank_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_cash_integration() {
			$settings      = get_option( 'wpmajesty_payment_settings' );
			$cash_settings = $settings['cash'] ?? array();
			?>
			<h3><?php esc_html_e('Cash Payment', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $cash_settings['enable'] ?? ''; ?>
					<th><label for="wpmajesty_cash_payment_enable"><?php esc_html_e( 'Enable', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[cash][enable]" id="wpmajesty_cash_payment_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $cash_settings['title'] ?? ''; ?>
					<th><label for="wpmajesty_cash_payment_title"><?php esc_html_e( 'Title', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[cash][title]" id="wpmajesty_cash_payment_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $cash_settings['instructions'] ?? ''; ?>
					<th><label for="wpmajesty_cash_payment_instructions"><?php esc_html_e( 'Instructions', 'booking-and-appointment' ); ?></label></th>
					<td>
						<textarea name="wpmajesty_payment_settings[cash][instructions]" id="wpmajesty_cash_payment_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $cash_settings['recommended'] ?? ''; ?>
					<th><label for="wpmajesty_cash_recommended"><?php esc_html_e( 'is Recommended?', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[cash][recommended]" id="wpmajesty_cash_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_jazzcash_integration() {
			$settings          = get_option( 'wpmajesty_payment_settings' );
			$jazzcash_settings = $settings['jazzcash'] ?? array();
			?>
			<h3><?php esc_html_e('Jazz Cash', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $jazzcash_settings['enable'] ?? ''; ?>
					<th><label for="wpmajesty_jazzcash_enable"><?php esc_html_e( 'Enable', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[jazzcash][enable]" id="wpmajesty_jazzcash_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $jazzcash_settings['title'] ?? ''; ?>
					<th><label for="wpmajesty_jazzcash_title"><?php esc_html_e( 'Title', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[jazzcash][title]" id="wpmajesty_jazzcash_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $jazzcash_settings['account_number'] ?? ''; ?>
					<th><label for="wpmajesty_jazzcash_account_number"><?php esc_html_e( 'Account Number', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="number" name="wpmajesty_payment_settings[jazzcash][account_number]" id="wpmajesty_jazzcash_account_number" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $jazzcash_settings['instructions'] ?? ''; ?>
					<th><label for="wpmajesty_jazzcash_instructions"><?php esc_html_e( 'Instructions', 'booking-and-appointment' ); ?></label></th>
					<td>
						<textarea name="wpmajesty_payment_settings[jazzcash][instructions]" id="wpmajesty_jazzcash_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $jazzcash_settings['recommended'] ?? ''; ?>
					<th><label for="wpmajesty_jazzcash_recommended"><?php esc_html_e( 'is Recommended?', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[jazzcash][recommended]" id="wpmajesty_jazzcash_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_easypaisa_integration() {
			$settings           = get_option( 'wpmajesty_payment_settings' );
			$easypaisa_settings = $settings['easypaisa'] ?? array();
			?>
			<h3><?php esc_html_e('Easy Paisa', 'booking-and-appointment'); ?></h3>
			<table class="form-table">
				<tr>
					<?php $value = $easypaisa_settings['enable'] ?? ''; ?>
					<th><label for="wpmajesty_easypaisa_enable"><?php esc_html_e( 'Enable', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[easypaisa][enable]" id="wpmajesty_easypaisa_enable" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
				<tr>
					<?php $value = $easypaisa_settings['title'] ?? ''; ?>
					<th><label for="wpmajesty_easypaisa_title"><?php esc_html_e( 'Title', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="text" name="wpmajesty_payment_settings[easypaisa][title]" id="wpmajesty_easypaisa_title" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $easypaisa_settings['account_number'] ?? ''; ?>
					<th><label for="wpmajesty_easypaisa_account_number"><?php esc_html_e( 'Account Number', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="number" name="wpmajesty_payment_settings[easypaisa][account_number]" id="wpmajesty_easypaisa_account_number" class="regular-text" value="<?php echo esc_attr( $value ); ?>" />
					</td>
				</tr>
				<tr>
					<?php $value = $easypaisa_settings['instructions'] ?? ''; ?>
					<th><label for="wpmajesty_easypaisa_instructions"><?php esc_html_e( 'Instructions', 'booking-and-appointment' ); ?></label></th>
					<td>
						<textarea name="wpmajesty_payment_settings[easypaisa][instructions]" id="wpmajesty_easypaisa_instructions" class="regular-text"><?php echo esc_html($value); ?></textarea>
					</td>
				</tr>
				<tr>
					<?php $value = $easypaisa_settings['recommended'] ?? ''; ?>
					<th><label for="wpmajesty_easypaisa_recommended"><?php esc_html_e( 'is Recommended?', 'booking-and-appointment' ); ?></label></th>
					<td>
						<input type="checkbox" name="wpmajesty_payment_settings[easypaisa][recommended]" id="wpmajesty_easypaisa_recommended" value="yes" <?php checked( 'yes', $value ); ?> />
					</td>
				</tr>
			</table>
			<?php
		}
		public static function wpmajesty_email_template() { 
			settings_fields('wpmajesty_email_display_settings');
			do_settings_sections('wpmajesty_email_display_settings');
			$settings = get_option('wpmajesty_email_display_all_settings');
			?>
				<h3><?php esc_html_e('Email Settings', 'booking-and-appointment'); ?></h3>
				<table class="form-table">
					<tr>
						<?php 
							$value   = !empty($settings['wpmajesty_email_logo']) ? $settings['wpmajesty_email_logo'] : '';
							$img_src = !empty($value) ? wp_get_attachment_url($value) : ''; 
						?>
						<th><label for="wpmajesty_email_logo"><?php esc_html_e('Template Logo', 'booking-and-appointment'); ?></label></th>
						<td>
							<div class="wpmajesty_email_logo_wrapper">
								<?php
							if ( !empty($img_src) ) {
								printf( '<img src="%s" class="wpmajesty_view_email_logo" width="70" />', esc_url( $img_src ) );
							}
								?>
							</div>
							<a href="#" class="button wpmajesty_upload_email_logo"><?php esc_attr_e( 'Upload', 'booking-and-appointment' ); ?></a>
							<a href="#" class="button wpmajesty_remove_email_logo"><?php esc_attr_e( 'Remove', 'booking-and-appointment' ); ?></a>
							<input type="hidden" name="wpmajesty_email_display_all_settings[wpmajesty_email_logo]" id="wpmajesty_email_logo" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_set_email_from_name'] ?? '' ?>
						<th><label for="wpmajesty_set_email_from_name"><?php esc_html_e('Email From Name', 'booking-and-appointment'); ?></label></th>
						<td><input type="text" name="wpmajesty_email_display_all_settings[wpmajesty_set_email_from_name]" class="regular-text" id="wpmajesty_set_email_from_name" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_set_from_email'] ?? '' ?>
						<th><label for="wpmajesty_set_from_email"><?php esc_html_e('From Email', 'booking-and-appointment'); ?></label></th>
						<td><input type="text" name="wpmajesty_email_display_all_settings[wpmajesty_set_from_email]" class="regular-text" id="wpmajesty_set_from_email" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_email_header_bg_color'] ?? '' ?>
						<th><label for="wpmajesty_email_header_bg_color"><?php esc_html_e('Email Header Background Color', 'booking-and-appointment'); ?></label></th>
						<td>
							<input type="text" name="wpmajesty_email_display_all_settings[wpmajesty_email_header_bg_color]" id="wpmajesty_email_header_bg_color" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_email_header_text_color'] ?? '' ?>
						<th><label for="wpmajesty_email_header_text_color"><?php esc_html_e('Email Header Text Color', 'booking-and-appointment'); ?></label></th>
						<td>
							<input type="text" name="wpmajesty_email_display_all_settings[wpmajesty_email_header_text_color]" id="wpmajesty_email_header_text_color" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_email_body_bg_color'] ?? '' ?>
						<th><label for="wpmajesty_email_body_bg_color"><?php esc_html_e('Email Body Color', 'booking-and-appointment'); ?></label></th>
						<td>
							<input type="text" name="wpmajesty_email_display_all_settings[wpmajesty_email_body_bg_color]" id="wpmajesty_email_body_bg_color" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_email_body_text_color'] ?? '' ?>
						<th><label for="wpmajesty_email_body_text_color"><?php esc_html_e('Email Body Text Color', 'booking-and-appointment'); ?></label></th>
						<td>
							<input type="text" name="wpmajesty_email_display_all_settings[wpmajesty_email_body_text_color]" id="wpmajesty_email_body_text_color" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_email_footer_bg_color'] ?? '' ?>
						<th><label for="wpmajesty_email_footer_bg_color"><?php esc_html_e('Email Footer Background Color', 'booking-and-appointment'); ?></label></th>
						<td>
							<input type="text" name="wpmajesty_email_display_all_settings[wpmajesty_email_footer_bg_color]" id="wpmajesty_email_footer_bg_color" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_email_footer_text_color'] ?? '' ?>
						<th><label for="wpmajesty_email_footer_text_color"><?php esc_html_e('Email Footer Text Color', 'booking-and-appointment'); ?></label></th>
						<td>
							<input type="text" name="wpmajesty_email_display_all_settings[wpmajesty_email_footer_text_color]" id="wpmajesty_email_footer_text_color" class="wpmajesty_color_picker" value="<?php echo esc_attr($value); ?>" />
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_email_header_text'] ?? '' ?>
						<th><label for="wpmajesty_email_header_text"><?php esc_html_e('Email Template Header Text', 'booking-and-appointment'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'wpmajesty_email_header_text', array( 'textarea_name' => 'wpmajesty_email_display_all_settings[wpmajesty_email_header_text]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
					<tr>
						<?php $value = $settings['wpmajesty_email_footer_text'] ?? '' ?>
						<th><label for="wpmajesty_email_footer_text"><?php esc_html_e('Email Template Footer Text', 'booking-and-appointment'); ?></label></th>
						<td>
							<?php wp_editor( $value, 'wpmajesty_email_footer_text', array( 'textarea_name' => 'wpmajesty_email_display_all_settings[wpmajesty_email_footer_text]', 'editor_height' => 100, 'wpautop' => false )); ?>
						</td>
					</tr>
				</table>
			<?php
		}
		public static function wpmajesty_quick_help() { ?>
			<div class="wpmajesty_quick_help">
				<h3><?php esc_html_e('Quick Help', 'booking-and-appointment'); ?></h3>
				<div><code>{wpmajesty_booking_calendar}</code> <?php esc_html_e('Add {wpmajesty_booking_calendar} to display calender for bookings and appointments.', 'booking-and-appointment'); ?></div>
				<div><code>{wpmajesty_booking_profile}</code> <?php esc_html_e('Add {wpmajesty_booking_profile} to display profile page of the customer.', 'booking-and-appointment'); ?></div>
				
				<div><code>{customer_name}</code> <?php esc_html_e('Customer name.', 'booking-and-appointment'); ?></div>
				
				<div><code>{booking_date}</code> <?php esc_html_e('Appointment date.', 'booking-and-appointment'); ?></div>
				
				<div><code>{start_time}</code> <?php esc_html_e('Starting time of appointment.', 'booking-and-appointment'); ?></div>
				
				<div><code>{end_time}</code> <?php esc_html_e('Ending time of appointment.', 'booking-and-appointment'); ?></div>
				
				<div><code>{meeting_link}</code> <?php esc_html_e('Connected service meeting link.', 'booking-and-appointment'); ?></div>
				
				<div><code>{provider}</code> <?php esc_html_e('Provider Name.', 'booking-and-appointment'); ?></div>
				
				<div><code>{service}</code> <?php esc_html_e('Service title.', 'booking-and-appointment'); ?></div>
				
			</div>
			<?php
		}
	}
	new WPMAJESTY_Booking_Settings();
}