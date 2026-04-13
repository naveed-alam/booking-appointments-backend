<?php
defined( 'ABSPATH' ) || exit;
if ( !class_exists('BE_Booking_Admin') ) {
	class BE_Booking_Admin {
		public function __construct() {
			add_action( 'admin_menu', array( __CLASS__, 'be_book_menu' ) );
            add_action( 'admin_init', array( __CLASS__, 'be_book_menu_settings' ) );
		}
		public static function be_book_menu() {
			add_menu_page( esc_html__('Booking', 'book-easy'), esc_html__('Booking', 'book-easy'), 'manage_options', 'be-booking-calender', array( __CLASS__, 'be_book_settings_page' ), 'dashicons-calendar-alt', 57 );
			add_submenu_page( 'be-booking-calender', esc_html__('Settings', 'book-easy'), esc_html__('Settings', 'book-easy'), 'manage_options', 'be-booking-calender', array( __CLASS__, 'be_book_settings_page') );
			add_submenu_page( 'be-booking-calender', esc_html__('Appointments', 'book-easy'), esc_html__('Appointments', 'book-easy'), 'manage_options', 'be-appointments', array( __CLASS__, 'be_appointments_page') );
		}
		public static function be_book_settings_page() {
			require_once WPB_DIR_PATH . 'includes/class-settings.php';
		}
		public static function be_appointments_page() {
			$action = $_GET['action'] ?? '';
    		$id     = $_GET['appointment'] ?? '';
			if ( $action === 'add' || ($action === 'edit' && $id) ) {
				require_once WPB_DIR_PATH . 'templates/admin/appointment-form.php';
			} else {
				require_once WPB_DIR_PATH . 'includes/class-appointments.php';
				$list_table = new BE_Appointments();
				?>
				<div class="wrap">
					<div id="post-body" class="metabox-holder columns-2">
						<div id="post-body-content">
							<div class="meta-box-sortables ui-sortable">
								<form method="post">
									<?php
									$list_table->prepare_items();
									$list_table->display(); 
									?>
								</form>
							</div>
						</div>
					</div>
					<br class="clear">
				</div>
			<?php
			}
		}
		public static function be_book_menu_settings() {
			register_setting( 'be_book_settings', 'be_general_settings' );
			register_setting( 'be_label_settings', 'be_booking_all_labels' );
			register_setting( 'be_display_settings', 'be_all_display_settings' );
			register_setting( 'be_email_display_settings', 'be_email_display_all_settings' );
			register_setting( 'be_client_email_settings', 'be_all_email_settings' );
			register_setting( 'be_google_settings', 'be_google_client_id' );
			register_setting( 'be_google_settings', 'be_google_secret_id' );
			register_setting( 'be_payment_settings', 'be_payment_settings', array( 'sanitize_callback' => array(__CLASS__, 'be_merge_payment_settings') ) );
        }
		public static function be_merge_payment_settings($new) {
			$old = get_option('be_payment_settings', array());
			// merge recursively
			$merged = array_replace_recursive($old, $new);
			return $merged;
		}
	}
	new BE_Booking_Admin();
}