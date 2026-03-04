<?php
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( !class_exists('BE_Booking_Admin') ) {
	class BE_Booking_Admin {
		public function __construct() {
			add_action('admin_menu', array(__CLASS__, 'be_book_menu') );
            add_action('admin_init', array(__CLASS__, 'be_book_menu_settings') );
		}
		public static function be_book_menu() {
			add_menu_page( esc_html__('Booking', 'book-easy'), esc_html__('Booking', 'book-easy'), 'manage_options', 'be-booking-calender', array( __CLASS__, 'be_book_settings_page' ), 'dashicons-calendar-alt', 57 );
			add_submenu_page( 'be-booking-calender', esc_html__('Settings', 'book-easy'), esc_html__('Settings', 'book-easy'), 'manage_options', 'be-booking-calender', array( __CLASS__, 'be_book_settings_page') );
		}
		public static function be_book_settings_page() {
			require_once WPB_DIR_PATH . 'includes/class-settings.php';
		}
		public static function be_book_menu_settings() {
			register_setting('be_book_settings', 'be_general_settings');
			register_setting('be_label_settings', 'be_booking_all_labels');
			register_setting('be_display_settings', 'be_all_display_settings');
			register_setting('be_email_display_settings', 'be_email_display_all_settings');
			register_setting('be_client_email_settings', 'be_all_email_settings');
			register_setting('be_provider_email_settings', 'be_all_providers_email_settings');
        }
	}
	new BE_Booking_Admin();
}