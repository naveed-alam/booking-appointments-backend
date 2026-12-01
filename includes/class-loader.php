<?php
namespace WPMAJESTY_BOOKING;
defined( 'ABSPATH' ) || exit;
if ( !class_exists( 'WPMAJESTY_Loader' ) ) {
    class WPMAJESTY_Loader {
		public function __construct() {
// 			add_action('plugins_loaded', [__CLASS__, 'init_classes']);
			add_action('plugins_loaded', [$this, 'boot']);
		}
		public function boot() {
			$this->load_dependencies();
			$this->init_classes();
		}
		
//         public static function init() {
// 			self::load_dependencies();
//         	self::init_classes();
//             load_plugin_textdomain( 'booking-and-appointment', false, dirname( plugin_basename( WPMAJESTY_DIR_PATH ) ) . '/languages' );
//         }
		private function load_dependencies() {
			// helper functions
            require_once WPMAJESTY_DIR_PATH . 'helper/functions.php';
//             require_once WPMAJESTY_DIR_PATH . 'helper/queries.php';
            require_once WPMAJESTY_DIR_PATH . 'helper/data.php';
            require_once WPMAJESTY_DIR_PATH . 'integration/interfaces.php';
			require_once WPMAJESTY_DIR_PATH . 'integration/payment-gateways/class-be-webhooks.php';
//             payment gateways
            require_once WPMAJESTY_DIR_PATH . 'integration/payment-gateways/class-be-payment-manager.php';
            require_once WPMAJESTY_DIR_PATH . 'integration/payment-gateways/class-be-paypal-gateway.php';
			require_once WPMAJESTY_DIR_PATH . 'integration/payment-gateways/class-be-stripe-gateway.php';
// 			app integration
			require_once WPMAJESTY_DIR_PATH . 'integration/apps/class-meeting-manager.php';
			
			require_once WPMAJESTY_DIR_PATH . 'integration/apps/class-google-provider.php';
			require_once WPMAJESTY_DIR_PATH . 'integration/apps/class-zoom-provider.php';

			/////
            require_once WPMAJESTY_DIR_PATH . 'includes/class-enqueue-scripts.php';
    		require_once WPMAJESTY_DIR_PATH . 'includes/class-posttype.php';
            require_once WPMAJESTY_DIR_PATH . 'includes/class-frontend.php';
            require_once WPMAJESTY_DIR_PATH . 'includes/class-common.php';
// 			require_once WPMAJESTY_DIR_PATH . 'includes/class-be-cron.php';
            if ( is_admin() ) {
//                 require_once WPMAJESTY_DIR_PATH . 'includes/class-roles.php';
                require_once WPMAJESTY_DIR_PATH . 'includes/class-admin.php';
                require_once WPMAJESTY_DIR_PATH . 'includes/class-booking-form-backend.php';
                require_once WPMAJESTY_DIR_PATH . 'includes/class-services-backend.php';
                require_once WPMAJESTY_DIR_PATH . 'includes/class-providers-backend.php';
				require_once WPMAJESTY_DIR_PATH . 'includes/class-appointments.php';
            }
		}
		private function init_classes() {
// 			\WPMAJESTY_BOOKING\MeetingManager::register('google', GoogleProvider::class);
// 			\WPMAJESTY_BOOKING\MeetingManager::register('zoom', ZoomProvider::class);
			
			$providers = apply_filters('wpmajesty_booking_providers', [
				'google'    => GoogleProvider::class,
				'zoom'      => ZoomProvider::class,
			]);

			foreach ($providers as $key => $provider) {
				MeetingManager::register($key, $provider);
			}
			
			new GoogleOAuthHandler();
			new ZoomOAuthHandler();
		}
    }
	new WPMAJESTY_Loader();
}