<?php
/**
 * Plugin Name:       Booking And Appointment
 * Plugin URI:        https://wpmajesty.com/
 * Description:       Appointment booking and scheduling with a booking calendar, Google Meet and Zoom links, PayPal, Stripe and offline payments, and email reminders.
 * Version:           1.0.0
 * Requires at least: 5.3
 * Requires PHP:      7.2
 * Author:            WPMajesty
 * License:           GPLv3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       booking-and-appointment
 */
defined( 'ABSPATH' ) || exit;
if ( ! defined('WPMAJESTY_DIR_PATH') ) {
    define('WPMAJESTY_DIR_PATH', plugin_dir_path(__FILE__));
}
if ( ! defined('WPMAJESTY_DIR_URL') ) {
    define('WPMAJESTY_DIR_URL', plugin_dir_url(__FILE__));
}
require_once WPMAJESTY_DIR_PATH . 'helper/queries.php';
require_once WPMAJESTY_DIR_PATH . 'includes/class-loader.php';

require_once WPMAJESTY_DIR_PATH . 'includes/class-roles.php';
require_once WPMAJESTY_DIR_PATH . 'includes/class-be-cron.php';

if ( ! defined( 'WPMAJESTY_VERSION' ) ) {
	define( 'WPMAJESTY_VERSION', '1.0.0' ); // keep equal to the "Version:" header above.
}
if ( ! defined( 'WPMAJESTY_REWRITE_VERSION' ) ) {
	// Bump this number whenever an endpoint, post type slug or rewrite rule changes: rules are rebuilt once on the next request.
	define( 'WPMAJESTY_REWRITE_VERSION', '2' );
}

/**
 * Front-end account endpoints ( /your-page/wpmajesty-appointments/ ).
 * They must be registered on EVERY request, not only on activation, otherwise WordPress cannot match the URL and answers 404.
 * Runs after the post types (init priority 10) so one flush covers everything.
 */
function wpmajesty_register_endpoints() {
	add_rewrite_endpoint( 'wpmajesty-booking-dashboard', EP_PAGES );
	add_rewrite_endpoint( 'wpmajesty-account-details', EP_PAGES );
	add_rewrite_endpoint( 'wpmajesty-appointments', EP_PAGES );
}
add_action( 'init', 'wpmajesty_register_endpoints', 20 );

/**
 * Everything the plugin needs once per install / update: tables, role, cron and rewrite rules.
 * Safe to run more than once.
 */
function wpmajesty_refresh_rules() {
	wpmajesty_create_appointments_table(); // create dedicated tables for appointments.
	\WPMAJESTY_BOOKING\WPMAJESTY_Roles::add_booking_provider_role();
	\WPMAJESTY_Cron::activate();
	flush_rewrite_rules( false ); // post types and endpoints are already registered at this point (init priority 99).
}

/**
 * Runs on every request but does real work only the first time after install, activation or update.
 * This is why a new installation never needs a manual "Settings > Permalinks > Save".
 */
function wpmajesty_maybe_upgrade() {
	$current = WPMAJESTY_VERSION . '|' . WPMAJESTY_REWRITE_VERSION;
	if ( get_option( 'wpmajesty_installed_version' ) === $current ) {
		return;
	}
	wpmajesty_refresh_rules();
	update_option( 'wpmajesty_installed_version', $current );
}
add_action( 'init', 'wpmajesty_maybe_upgrade', 99 );

register_deactivation_hook( __FILE__, 'wpmajesty_plugin_deactivate' );
function wpmajesty_plugin_deactivate() {
	\WPMAJESTY_Cron::deactivate();
	delete_option( 'wpmajesty_installed_version' ); // so re-activating rebuilds the rules.
	flush_rewrite_rules( false );
}

register_activation_hook( __FILE__, 'wpmajesty_plugin_activate' );
function wpmajesty_plugin_activate() {
	// The post types are not registered yet during activation, so do not flush here:
	// clearing the stored version makes the next request (init priority 99) set everything up and flush correctly.
	delete_option( 'wpmajesty_installed_version' );
}
