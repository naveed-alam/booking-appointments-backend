<?php
namespace WPB_BOOKING;
defined( 'ABSPATH' ) || exit;
if ( !class_exists( 'WPB_Loader' ) ) {
    class WPB_Loader {
		public function __construct() {
// 			add_action('plugins_loaded', [__CLASS__, 'init_classes']);
			add_action('plugins_loaded', [$this, 'boot']);
		}
		public function boot() {
			$this->load_dependencies();
			$this->init_classes();
			$this->load_textdomain();
		}
		
		private function load_textdomain() {
			load_plugin_textdomain(
				'wpb-booking-appointment',
				false,
				dirname(plugin_basename(__FILE__)) . '/languages'
			);
		}
//         public static function init() {
// 			self::load_dependencies();
//         	self::init_classes();
//             load_plugin_textdomain( 'wpb-booking-appointment', false, dirname( plugin_basename( WPB_DIR_PATH ) ) . '/languages' );
//         }
		private function load_dependencies() {
			// helper functions
            require_once WPB_DIR_PATH . 'helper/functions.php';
//             require_once WPB_DIR_PATH . 'helper/queries.php';
            require_once WPB_DIR_PATH . 'helper/data.php';
            require_once WPB_DIR_PATH . 'integration/interfaces.php';
			require_once WPB_DIR_PATH . 'integration/payment-gateways/class-be-webhooks.php';
//             payment gateways
            require_once WPB_DIR_PATH . 'integration/payment-gateways/class-be-payment-manager.php';
            require_once WPB_DIR_PATH . 'integration/payment-gateways/class-be-paypal-gateway.php';
			require_once WPB_DIR_PATH . 'integration/payment-gateways/class-be-stripe-gateway.php';
// 			app integration
			require_once WPB_DIR_PATH . 'integration/apps/class-meeting-manager.php';
			
			require_once WPB_DIR_PATH . 'integration/apps/class-google-provider.php';
			require_once WPB_DIR_PATH . 'integration/apps/class-zoom-provider.php';

			/////
            require_once WPB_DIR_PATH . 'includes/class-enqueue-scripts.php';
    		require_once WPB_DIR_PATH . 'includes/class-posttype.php';
            require_once WPB_DIR_PATH . 'includes/class-frontend.php';
            require_once WPB_DIR_PATH . 'includes/class-common.php';
// 			require_once WPB_DIR_PATH . 'includes/class-be-cron.php';
            if ( is_admin() ) {
//                 require_once WPB_DIR_PATH . 'includes/class-roles.php';
                require_once WPB_DIR_PATH . 'includes/class-admin.php';
                require_once WPB_DIR_PATH . 'includes/class-booking-form-backend.php';
                require_once WPB_DIR_PATH . 'includes/class-services-backend.php';
                require_once WPB_DIR_PATH . 'includes/class-providers-backend.php';
				require_once WPB_DIR_PATH . 'includes/class-appointments.php';
            }
		}
		private function init_classes() {
// 			\WPB_BOOKING\MeetingManager::register('google', GoogleProvider::class);
// 			\WPB_BOOKING\MeetingManager::register('zoom', ZoomProvider::class);
// 			\WPB_BOOKING\MeetingManager::register('microsoft', MicrosoftProvider::class);
			
			$providers = apply_filters('wpb_booking_providers', [
				'google'    => GoogleProvider::class,
				'zoom'      => ZoomProvider::class,
				'microsoft' => MicrosoftProvider::class,
			]);

			foreach ($providers as $key => $provider) {
				MeetingManager::register($key, $provider);
			}
			
			new GoogleOAuthHandler();
			new ZoomOAuthHandler();
		}
    }
	new WPB_Loader();
}