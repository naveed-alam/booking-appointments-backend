<?php
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( !class_exists('WPMAJESTY_Enqueue_Scripts') ) {
	class WPMAJESTY_Enqueue_Scripts {
		public function __construct() {
            add_action('admin_enqueue_scripts', array(__CLASS__,'wpmajesty_admin_enqueue') );
            add_action('wp_enqueue_scripts', array(__CLASS__, 'booking_frontend_enqueue') );
			add_action( 'wp_head', array( __CLASS__, 'wpmajesty_frontend_colors' ) );
		}
        public static function wpmajesty_admin_enqueue() {
			global $post_type;
			wp_enqueue_style('wp-color-picker');
			wp_enqueue_script('wp-color-picker');
			if ( $post_type === 'wpmajesty_services' || $post_type === 'wpmajesty_providers' ) {
				wp_enqueue_media();
			}
			wp_enqueue_script('wpmajesty-select2', WPMAJESTY_DIR_URL . 'assets/select2.min.js', array('jquery', 'jquery-ui-draggable', 'jquery-ui-droppable'), '1.0.0');
			wp_enqueue_style('wpmajesty-select2', WPMAJESTY_DIR_URL . 'assets/css/select2.min.css', '', '1.0.0');
			
			wp_enqueue_script('wpmajesty-admin-script', WPMAJESTY_DIR_URL . 'assets/backend.js', array('jquery'), '1.0.0');
			wp_enqueue_style('wpmajesty-admin-style', WPMAJESTY_DIR_URL . 'assets/css/backend.css', '', '1.0.0');
			wp_localize_script('wpmajesty-admin-script', 'wpmajesty_booking_script', array(
				'ajaxurl' => admin_url('admin-ajax.php'),
				'ajax_nonce' => wp_create_nonce('wpmajesty_booking_nonce'),
				)
			);
		}
		public static function booking_frontend_enqueue() {
			wp_enqueue_style( 'wpmajesty-react-css', WPMAJESTY_DIR_URL . 'assets/dist/assets/index-BHgQAZK-.css', '', '1.0.0' );
			wp_enqueue_script( 'wpmajesty-react-js', WPMAJESTY_DIR_URL . 'assets/dist/assets/index-Cqpfvfg3.js', array('jquery', 'react', 'react-dom', 'react-jsx-runtime'), '1.0.0', true );
			wp_enqueue_script( 'wpmajesty-frontend-script', WPMAJESTY_DIR_URL . 'assets/frontend.js', array('jquery'), '1.0.0' );
			wp_enqueue_style( 'dashicons' ); // WordPress' own icon font, used for the account page menu icons.
			wp_enqueue_style('wpmajesty-frontend', WPMAJESTY_DIR_URL . 'assets/css/frontend.css', '', '1.0.0');
			$general_settings   = get_option('wpmajesty_general_settings');
			$booking_all_labels = get_option('wpmajesty_booking_all_labels');
			$weekStart          = ! empty($general_settings['wpmajesty_week_start']) ? $general_settings['wpmajesty_week_start'] : 0;
            if ( ( $general_settings['wpmajesty_week_labels'] ?? '' ) === 'short-labels' ) {
                $sun = ! empty($booking_all_labels['wpmajesty_short_sun_label']) ? $booking_all_labels['wpmajesty_short_sun_label'] : 'Sun';
                $mon = ! empty($booking_all_labels['wpmajesty_short_mon_label']) ? $booking_all_labels['wpmajesty_short_mon_label'] : 'Mon';
                $tue = ! empty($booking_all_labels['wpmajesty_short_tue_label']) ? $booking_all_labels['wpmajesty_short_tue_label'] : 'Tue';
                $wed = ! empty($booking_all_labels['wpmajesty_short_wed_label']) ? $booking_all_labels['wpmajesty_short_wed_label'] : 'Wed';
                $thu = ! empty($booking_all_labels['wpmajesty_short_thu_label']) ? $booking_all_labels['wpmajesty_short_thu_label'] : 'Thu';
                $fri = ! empty($booking_all_labels['wpmajesty_short_fri_label']) ? $booking_all_labels['wpmajesty_short_fri_label'] : 'Fri';
                $sat = ! empty($booking_all_labels['wpmajesty_short_sat_label']) ? $booking_all_labels['wpmajesty_short_sat_label'] : 'Sat';
            } else {
                $sun = ! empty($booking_all_labels['wpmajesty_full_sun_label']) ? $booking_all_labels['wpmajesty_full_sun_label'] : 'Sunday';
                $mon = ! empty($booking_all_labels['wpmajesty_full_mon_label']) ? $booking_all_labels['wpmajesty_full_mon_label'] : 'Monday';
                $tue = ! empty($booking_all_labels['wpmajesty_full_tue_label']) ? $booking_all_labels['wpmajesty_full_tue_label'] : 'Tuesday';
                $wed = ! empty($booking_all_labels['wpmajesty_full_wed_label']) ? $booking_all_labels['wpmajesty_full_wed_label'] : 'Wednesday';
                $thu = ! empty($booking_all_labels['wpmajesty_full_thu_label']) ? $booking_all_labels['wpmajesty_full_thu_label'] : 'Thursday';
                $fri = ! empty($booking_all_labels['wpmajesty_full_fri_label']) ? $booking_all_labels['wpmajesty_full_fri_label'] : 'Friday';
                $sat = ! empty($booking_all_labels['wpmajesty_full_sat_label']) ? $booking_all_labels['wpmajesty_full_sat_label'] : 'Saturday';
            }
            $weekLabels = array( $sun, $mon, $tue, $wed, $thu, $fri, $sat );
            for ($i = 0; $i < $weekStart; $i++) {
                $first        = array_shift( $weekLabels );
                $weekLabels[] = $first;
            }
            $labels['cost']                  = ! empty($booking_all_labels['wpmajesty_booking_cost_label']) ? $booking_all_labels['wpmajesty_booking_cost_label'] : 'Cost';
            $labels['submit_bkng']           = ! empty($booking_all_labels['wpmajesty_submit_booking_label']) ? $booking_all_labels['wpmajesty_submit_booking_label'] : 'Submit';
            $labels['am']                    = ! empty($booking_all_labels['wpmajesty_timing_am_label']) ? $booking_all_labels['wpmajesty_timing_am_label'] : 'am';
            $labels['pm']                    = ! empty($booking_all_labels['wpmajesty_timing_pm_label']) ? $booking_all_labels['wpmajesty_timing_pm_label'] : 'pm';
            $labels['capacity']              = ! empty($booking_all_labels['wpmajesty_used_capacity_label']) ? $booking_all_labels['wpmajesty_used_capacity_label'] : '';
            $labels['remaining_capacity']    = ! empty($booking_all_labels['wpmajesty_available_capacity_label']) ? $booking_all_labels['wpmajesty_available_capacity_label'] : '';
            $labels['price']                 = ! empty($booking_all_labels['wpmajesty_price_label']) ? $booking_all_labels['wpmajesty_price_label'] : 'Price';
            $labels['successful_booking']    = ! empty($booking_all_labels['booking_successful_message']) ? $booking_all_labels['booking_successful_message'] : 'Booking Successful';
            $labels['booking_fail']          = ! empty($booking_all_labels['booking_failure_message']) ? $booking_all_labels['booking_failure_message'] : 'Booking Fail';
            $labels['popup_heading']         = ! empty($booking_all_labels['booking_date_popup_heading']) ? $booking_all_labels['booking_date_popup_heading'] : 'Choose Date';
            $labels['popup_add_btn_text']    = ! empty($booking_all_labels['booking_date_popup_add_btn_text']) ? $booking_all_labels['booking_date_popup_add_btn_text'] : 'Add';
            $labels['popup_remove_btn_text'] = ! empty($booking_all_labels['booking_date_popup_remove_btn_text']) ? $booking_all_labels['booking_date_popup_remove_btn_text'] : 'Remove';
            $labels['name_field_label']      = ! empty($booking_all_labels['booking_name_field_label']) ? $booking_all_labels['booking_name_field_label'] : 'Name';
            $labels['name_field_desc']       = ! empty($booking_all_labels['booking_name_field_desc']) ? $booking_all_labels['booking_name_field_desc'] : '';
            $labels['email_field_label']     = ! empty($booking_all_labels['booking_email_field_label']) ? $booking_all_labels['booking_email_field_label'] : 'Email';
            $labels['email_field_desc']      = ! empty($booking_all_labels['booking_email_field_desc']) ? $booking_all_labels['booking_email_field_desc'] : '';
            $labels['service_label']         = ! empty($booking_all_labels['booking_service_label']) ? $booking_all_labels['booking_service_label'] : 'Services';
            $labels['service_desc']          = ! empty($booking_all_labels['booking_service_desc']) ? $booking_all_labels['booking_service_desc'] : '';
            $labels['provider_label']        = ! empty($booking_all_labels['booking_provider_label']) ? $booking_all_labels['booking_provider_label'] : 'Providers';
            $labels['provider_desc']         = ! empty($booking_all_labels['booking_provider_desc']) ? $booking_all_labels['booking_provider_desc'] : '';
            if ( 'full-labels' === ( $general_settings['wpmajesty_month_labels'] ?? '' ) ) {
                $jan = ! empty($booking_all_labels['wpmajesty_full_jan_label']) ? $booking_all_labels['wpmajesty_full_jan_label'] : 'January';
                $feb = ! empty($booking_all_labels['wpmajesty_full_feb_label']) ? $booking_all_labels['wpmajesty_full_feb_label'] : 'Frbruary';
                $mar = ! empty($booking_all_labels['wpmajesty_full_mar_label']) ? $booking_all_labels['wpmajesty_full_mar_label'] : 'March';
                $apr = ! empty($booking_all_labels['wpmajesty_full_apr_label']) ? $booking_all_labels['wpmajesty_full_apr_label'] : 'April';
                $may = ! empty($booking_all_labels['wpmajesty_full_may_label']) ? $booking_all_labels['wpmajesty_full_may_label'] : 'May';
                $jun = ! empty($booking_all_labels['wpmajesty_full_jun_label']) ? $booking_all_labels['wpmajesty_full_jun_label'] : 'June';
                $jul = ! empty($booking_all_labels['wpmajesty_full_jul_label']) ? $booking_all_labels['wpmajesty_full_jul_label'] : 'July';
                $aug = ! empty($booking_all_labels['wpmajesty_full_aug_label']) ? $booking_all_labels['wpmajesty_full_aug_label'] : 'August';
                $sep = ! empty($booking_all_labels['wpmajesty_full_sep_label']) ? $booking_all_labels['wpmajesty_full_sep_label'] : 'September';
                $oct = !empty($booking_all_labels['wpmajesty_full_oct_label']) ? $booking_all_labels['wpmajesty_full_oct_label'] : 'October';
                $nov = ! empty($booking_all_labels['wpmajesty_full_nov_label']) ? $booking_all_labels['wpmajesty_full_nov_label'] : 'November';
                $dec = ! empty($booking_all_labels['wpmajesty_full_dec_label']) ? $booking_all_labels['wpmajesty_full_dec_label'] : 'December';
            } else {
                $jan = ! empty($booking_all_labels['wpmajesty_short_jan_label']) ? $booking_all_labels['wpmajesty_short_jan_label'] : 'Jan';
                $feb = ! empty($booking_all_labels['wpmajesty_short_feb_label']) ? $booking_all_labels['wpmajesty_short_feb_label'] : 'Feb';
                $mar = ! empty($booking_all_labels['wpmajesty_short_mar_label']) ? $booking_all_labels['wpmajesty_short_mar_label'] : 'Mar';
                $apr = ! empty($booking_all_labels['wpmajesty_short_apr_label']) ? $booking_all_labels['wpmajesty_short_apr_label'] : 'Apr';
                $may = ! empty($booking_all_labels['wpmajesty_short_may_label']) ? $booking_all_labels['wpmajesty_short_may_label'] : 'May';
                $jun = ! empty($booking_all_labels['wpmajesty_short_jun_label']) ? $booking_all_labels['wpmajesty_short_jun_label'] : 'Jun';
                $jul = ! empty($booking_all_labels['wpmajesty_short_jul_label']) ? $booking_all_labels['wpmajesty_short_jul_label'] : 'Jul';
                $aug = ! empty($booking_all_labels['wpmajesty_short_aug_label']) ? $booking_all_labels['wpmajesty_short_aug_label'] : 'Aug';
                $sep = ! empty($booking_all_labels['wpmajesty_short_sep_label']) ? $booking_all_labels['wpmajesty_short_sep_label'] : 'Sep';
                $oct = ! empty($booking_all_labels['wpmajesty_short_oct_label'])? $booking_all_labels['wpmajesty_short_oct_label'] : 'Oct';
                $nov = ! empty($booking_all_labels['wpmajesty_short_nov_label']) ? $booking_all_labels['wpmajesty_short_nov_label'] : 'Nov';
                $dec = ! empty($booking_all_labels['wpmajesty_short_dec_label']) ? $booking_all_labels['wpmajesty_short_dec_label'] : 'Dec';
            }
            $monthlabels = array( $jan, $feb, $mar, $apr, $may, $jun, $jul, $aug, $sep, $oct, $nov, $dec );
            $settings = array(
				'weeklabels'       => $weekLabels,
				'monthlabels'      => $monthlabels,
				'otherlabels'      => $labels,
				'general_settings' => $general_settings,
				'payment_settings' => wpmajesty_public_payment_settings() // never print secret keys / webhook secrets into the page
			);
    		wp_localize_script('wpmajesty-frontend-script', 'wpmajesty_booking_frontend',
				array(
					'ajaxurl'  => admin_url('admin-ajax.php'),
					'nonce'    => wp_create_nonce('wpmajesty_booking_nonce'),
					'settings' => $settings
    			)
		    );
		}
		public static function wpmajesty_frontend_colors() {
			$all_display_settings  = get_option('wpmajesty_all_display_settings');
            $header_bg             = ! empty($all_display_settings['wpmajesty_display_header_bg_color']) ? $all_display_settings['wpmajesty_display_header_bg_color'] : '';
            $header_text           = ! empty($all_display_settings['wpmajesty_display_header_text_color']) ? $all_display_settings['wpmajesty_display_header_text_color'] : '';
			$navigation            = ! empty($all_display_settings['wpmajesty_display_navigation_color']) ? $all_display_settings['wpmajesty_display_navigation_color'] : '';
            $navigation_hover      = ! empty($all_display_settings['wpmajesty_display_navigation_hover_color']) ? $all_display_settings['wpmajesty_display_navigation_hover_color'] : '';
            $avail_date_bg         = ! empty($all_display_settings['wpmajesty_display_available_date_bg_color']) ? $all_display_settings['wpmajesty_display_available_date_bg_color'] : '';
            $avail_date_text       = ! empty($all_display_settings['wpmajesty_display_available_date_text_color']) ? $all_display_settings['wpmajesty_display_available_date_text_color'] : '';
            $avail_date_hover_bg   = ! empty($all_display_settings['wpmajesty_display_available_date_hover_color']) ? $all_display_settings['wpmajesty_display_available_date_hover_color'] : '';
			$avail_date_hover_text = ! empty($all_display_settings['wpmajesty_display_available_date_hover_text_color']) ? $all_display_settings['wpmajesty_display_available_date_hover_text_color'] : '';
            $unavail_bg            = ! empty($all_display_settings['wpmajesty_display_unavailable_bg_color']) ? $all_display_settings['wpmajesty_display_unavailable_bg_color'] : '';
            $unavail_text          = ! empty($all_display_settings['wpmajesty_display_unavailable_text_color']) ? $all_display_settings['wpmajesty_display_unavailable_text_color'] : '';
            $current_date_bg       = ! empty($all_display_settings['wpmajesty_display_current_date_color']) ? $all_display_settings['wpmajesty_display_current_date_color'] : '';
            $current_date_text     = ! empty($all_display_settings['wpmajesty_display_current_date_text_color']) ? $all_display_settings['wpmajesty_display_current_date_text_color'] : '';
            $selected_date_bg      = ! empty($all_display_settings['wpmajesty_display_selected_date_bg_color']) ? $all_display_settings['wpmajesty_display_selected_date_bg_color'] : '';
            $selected_date_text    = ! empty($all_display_settings['wpmajesty_display_selected_date_text_color']) ? $all_display_settings['wpmajesty_display_selected_date_text_color'] : '';
            $slot_selection_bg     = ! empty($all_display_settings['wpmajesty_display_slot_selection_bg_color']) ? $all_display_settings['wpmajesty_display_slot_selection_bg_color'] : '';
            $slot_selection_text   = ! empty($all_display_settings['wpmajesty_display_slot_selection_text_color']) ? $all_display_settings['wpmajesty_display_slot_selection_text_color'] : '';
			$slot_init_bg          = ! empty($all_display_settings['wpmajesty_display_slot_init_bg_color']) ? $all_display_settings['wpmajesty_display_slot_init_bg_color'] : '';
            $slot_init_text        = ! empty($all_display_settings['wpmajesty_display_slot_init_text_color']) ? $all_display_settings['wpmajesty_display_slot_init_text_color'] : '';
			$slot_hover_bg         = ! empty($all_display_settings['wpmajesty_display_timing_slot_hover_bg_color']) ? $all_display_settings['wpmajesty_display_timing_slot_hover_bg_color'] : '';
            $slot_hover_text       = ! empty($all_display_settings['wpmajesty_display_timing_slot_hover_text_color']) ? $all_display_settings['wpmajesty_display_timing_slot_hover_text_color'] : '';
			$submit_btn_bg         = ! empty($all_display_settings['wpmajesty_display_submit_button_bg_color']) ? $all_display_settings['wpmajesty_display_submit_button_bg_color'] : '';
            $submit_btn_text       = ! empty($all_display_settings['wpmajesty_display_submit_button_text_color']) ? $all_display_settings['wpmajesty_display_submit_button_text_color'] : '';
            $loader                = ! empty($all_display_settings['wpmajesty_display_loader_color']) ? $all_display_settings['wpmajesty_display_loader_color'] : '';
		?>
			<style>
				/* Calendar Header */
				thead.be-calendar-header th{
					background: <?php echo esc_attr( $header_bg ); ?>;
					color: <?php echo esc_attr( $header_text ); ?>;
				}
				.be-navigation-btns {
					color: <?php echo esc_attr( $navigation ); ?>;
				}
				.be-navigation-btns:hover {
					color: <?php echo esc_attr( $navigation_hover ); ?>;
				}
				/* Calendar body CSS */
				.be-calendar-container table tr.slots_row .wpmajesty_choose_date {
					background: <?php echo esc_attr( $avail_date_bg ); ?>;
					color: <?php echo esc_attr( $avail_date_text ); ?>;
				}
				.be-calendar-container table tr.slots_row .wpmajesty_choose_date:hover {
					background: <?php echo esc_attr( $avail_date_hover_bg ); ?>;
					color: <?php echo esc_attr( $avail_date_hover_text ); ?>;
				}

				.wpmajesty_previous_date, .disabled {
					background: <?php echo esc_attr( $unavail_bg ); ?>;
					color: <?php echo esc_attr( $unavail_text ); ?>;
				}

				.wpmajesty_booking_table .wpmajesty_current_date .wpmajesty_date_content{
					background: <?php echo esc_attr( $current_date_bg ); ?>;
					color: <?php echo esc_attr( $current_date_text ); ?>;
				}

				.wpmajesty_choose_date.dateSelected .wpmajesty_date_content{
					background: <?php echo esc_attr( $selected_date_bg ); ?>;
					color: <?php echo esc_attr( $slot_selection_text ); ?>;
				}
				/* Calendar Footer */
				.be-button{
					color: <?php echo esc_attr( $submit_btn_text ); ?>;
					background: <?php echo esc_attr( $submit_btn_bg ); ?>;
					border: 1px solid <?php echo esc_attr( $submit_btn_text ); ?>;
				}
				.loaer::after{
    				border-color: <?php echo esc_attr( $loader ); ?>!important;
				}
				/* Time Slots */
				.single_slot_data {
					background: <?php echo esc_attr( $slot_init_bg ); ?>;
					color: <?php echo esc_attr( $slot_init_text ); ?>;
					padding: 3px;
				}

				.single_slot_data:hover {
					background: <?php echo esc_attr( $slot_hover_bg ); ?>;
					color: <?php echo esc_attr( $slot_hover_text ); ?>;
				}

				.be-selected-slot {
					background: <?php echo esc_attr( $slot_selection_bg ); ?>;
					color: <?php echo esc_attr( $slot_selection_text ); ?>;
				}
			</style>
		<?php
		}
	}
	new WPMAJESTY_Enqueue_Scripts();
}