<?php
namespace WPB_BOOKING;
defined( 'ABSPATH' ) || exit;
if ( !class_exists( 'WPB_Loader' ) ) {
    class WPB_Loader {
        public static function init() {
            load_plugin_textdomain( 'wpb-booking-appointment', false, dirname( plugin_basename( WPB_DIR_PATH ) ) . '/languages' );
            // helper functions
            require_once WPB_DIR_PATH . 'helper/functions.php';
            require_once WPB_DIR_PATH . 'helper/queries.php';
            require_once WPB_DIR_PATH . 'helper/data.php';
//             payment gateways
            require_once WPB_DIR_PATH . 'integration/payment-gateways/class-be-payment-manager.php';
            require_once WPB_DIR_PATH . 'integration/payment-gateways/class-be-paypal-gateway.php';
			
			/////
			require_once WPB_DIR_PATH . 'integration/providers/interface-provider.php';
			require_once WPB_DIR_PATH . 'integration/class-meeting-manager.php';
            require_once WPB_DIR_PATH . 'includes/class-enqueue-scripts.php';
    		require_once WPB_DIR_PATH . 'includes/class-posttype.php';
            require_once WPB_DIR_PATH . 'includes/class-frontend.php';
            require_once WPB_DIR_PATH . 'includes/class-common.php';
			require_once WPB_DIR_PATH . 'includes/class-be-cron.php';
            if ( is_admin() ) {
                require_once WPB_DIR_PATH . 'includes/class-roles.php';
                require_once WPB_DIR_PATH . 'includes/class-admin.php';
                require_once WPB_DIR_PATH . 'includes/class-booking-form-backend.php';
                require_once WPB_DIR_PATH . 'includes/class-services-backend.php';
                require_once WPB_DIR_PATH . 'includes/class-providers-backend.php';
				require_once WPB_DIR_PATH . 'includes/class-appointments.php';
            }
        }
    }
}