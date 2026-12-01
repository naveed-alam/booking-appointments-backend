<?php
defined( 'ABSPATH' ) || exit;
if ( !class_exists('WPMAJESTY_Booking_Admin') ) {
	class WPMAJESTY_Booking_Admin {
		public function __construct() {
			add_action( 'admin_menu', array( __CLASS__, 'wpmajesty_book_menu' ) );
            add_action( 'admin_init', array( __CLASS__, 'wpmajesty_book_menu_settings' ) );
		}
		public static function wpmajesty_book_menu() {
			add_menu_page( esc_html__('Booking', 'booking-and-appointment'), esc_html__('Booking', 'booking-and-appointment'), 'manage_options', 'wpmajesty-booking-calender', array( __CLASS__, 'wpmajesty_book_settings_page' ), 'dashicons-calendar-alt', 57 );
			add_submenu_page( 'wpmajesty-booking-calender', esc_html__('Settings', 'booking-and-appointment'), esc_html__('Settings', 'booking-and-appointment'), 'manage_options', 'wpmajesty-booking-calender', array( __CLASS__, 'wpmajesty_book_settings_page') );
			add_submenu_page( 'wpmajesty-booking-calender', esc_html__('Appointments', 'booking-and-appointment'), esc_html__('Appointments', 'booking-and-appointment'), 'manage_options', 'wpmajesty-appointments', array( __CLASS__, 'wpmajesty_appointments_page') );
		}
		public static function wpmajesty_book_settings_page() {
			require_once WPMAJESTY_DIR_PATH . 'includes/class-settings.php';
		}
		public static function wpmajesty_appointments_page() {
			$action = $_GET['action'] ?? '';
    		$id     = $_GET['appointment'] ?? '';
			if ( $action === 'add' || ($action === 'edit' && $id) ) {
				require_once WPMAJESTY_DIR_PATH . 'templates/admin/appointment-form.php';
			} else {
				require_once WPMAJESTY_DIR_PATH . 'includes/class-appointments.php';
				$list_table = new WPMAJESTY_Appointments();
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
		public static function wpmajesty_book_menu_settings() {
			
			register_setting(
				'wpmajesty_book_settings',
				'wpmajesty_general_settings',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			register_setting(
				'wpmajesty_label_settings',
				'wpmajesty_booking_all_labels',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			
			register_setting(
				'wpmajesty_display_settings',
				'wpmajesty_all_display_settings',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			
			register_setting(
				'wpmajesty_email_display_settings',
				'wpmajesty_email_display_all_settings',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			register_setting(
				'wpmajesty_client_email_settings',
				'wpmajesty_all_email_settings',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			register_setting(
				'wpmajesty_google_settings',
				'wpmajesty_google_client_id',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			register_setting(
				'wpmajesty_google_settings',
				'wpmajesty_google_secret_id',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			register_setting(
				'wpmajesty_zoom_settings',
				'wpmajesty_zoom_client_id',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			register_setting(
				'wpmajesty_zoom_settings',
				'wpmajesty_zoom_secret_id',
				array(
					'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				)
			);
			register_setting( 'wpmajesty_payment_settings', 'wpmajesty_payment_settings', array( 'sanitize_callback' => array(__CLASS__, 'wpmajesty_merge_payment_settings') ) );
        }
		
		public static function sanitize_settings( $value ) {
			if ( is_array( $value ) ) {
				$sanitized = array();
				foreach ( $value as $key => $item ) {
					$sanitized[ sanitize_key( $key ) ] = $this->sanitize_settings( $item );
				}
				return $sanitized;
			}
			if ( is_bool( $value ) || is_numeric( $value ) ) {
				return $value;
			}
			if ( is_string( $value ) ) {
				return sanitize_text_field( $value );
			}
			return '';
		}
		/**
		 * Every payment section is its own form, so only the posted gateways are merged into the saved option.
		 */
		public static function wpmajesty_merge_payment_settings( $new ) {
			$old = get_option( 'wpmajesty_payment_settings' );
			$old = is_array( $old ) ? $old : array();
			$new = is_array( $new ) ? $new : array();
			foreach ( $new as $gateway => $fields ) {
				if ( ! is_array( $fields ) ) {
					continue;
				}
				// Unchecked checkboxes are not submitted, so they have to be cleared here. Only for gateways that were on the
				// posted form (the old merge kept the previous "yes", which made it impossible to disable a gateway).
				foreach ( array( 'enable', 'recommended' ) as $flag ) {
					$new[ $gateway ][ $flag ] = ( isset( $fields[ $flag ] ) && 'yes' === $fields[ $flag ] ) ? 'yes' : '';
				}
				foreach ( $fields as $key => $value ) {
					if ( ! is_string( $value ) ) {
						continue;
					}
					$value = trim( $value ); // a copied key with a trailing space is the most common reason for "invalid credentials"
					if ( in_array( $key, array( 'success_url', 'cancel_url', 'return_url' ), true ) ) {
						$value = esc_url_raw( $value );
					}
					$new[ $gateway ][ $key ] = $value;
				}
			}
			// merge recursively
			return array_replace_recursive( $old, $new );
		}
	}
	new WPMAJESTY_Booking_Admin();
}