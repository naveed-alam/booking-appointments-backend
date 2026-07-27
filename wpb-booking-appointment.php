<?php
/**
 * Plugin Name:       Booking And Appointment
 * Plugin URI:        #
 * Description:       A WordPress plugin for booking and appointments.
 * Version:           1.0.0
 * Requires at least: 5.2
 * Requires PHP:      7.2
 * Author:            Naveed
 * Author URI:        #
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       wpb-booking-appointment
 * Domain Path:       /languages
 */
defined( 'ABSPATH' ) || exit;
if ( ! defined('WPB_DIR_PATH') ) {
    define('WPB_DIR_PATH', plugin_dir_path(__FILE__));
}
if ( ! defined('WPB_DIR_URL') ) {
    define('WPB_DIR_URL', plugin_dir_url(__FILE__));
}
require_once WPB_DIR_PATH . 'helper/queries.php';
require_once WPB_DIR_PATH . 'includes/class-loader.php';

require_once WPB_DIR_PATH . 'includes/class-roles.php';
require_once WPB_DIR_PATH . 'includes/class-be-cron.php';

// \WPB_BOOKING\WPB_Loader::init();
// register_activation_hook(__FILE__, array( 'WPB_BOOKING\WPB_Roles', 'add_booking_provider_role' ) );
// register_activation_hook(__FILE__, 'wpb_refresh_rules');
function wpb_refresh_rules() {
	add_rewrite_endpoint( 'booking-dashboard', EP_PAGES );
	add_rewrite_endpoint( 'account-details', EP_PAGES );
	add_rewrite_endpoint( 'appointments', EP_PAGES );
	flush_rewrite_rules();
	create_appointments_table();//create dedicated tables for appointments.
}

// register_activation_hook(__FILE__, array('BE_Cron', 'activate'));

register_deactivation_hook(__FILE__, array('BE_Cron', 'deactivate'));



register_activation_hook(__FILE__, 'wpb_plugin_activate');
function wpb_plugin_activate() {
    \WPB_BOOKING\WPB_Roles::add_booking_provider_role();
    wpb_refresh_rules();
    \BE_Cron::activate();
}