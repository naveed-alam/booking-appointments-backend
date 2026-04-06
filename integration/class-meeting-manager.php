<?php
if (!defined('ABSPATH')) exit;

class MeetingManager {
	 public function __construct() {
		add_action('admin_init', array( $this, 'be_update_options') );
    }
	public function be_update_options() {
		if ( ! isset( $_GET['page'] ) || $_GET['page'] !== 'be-booking-calender'  ) {
			return;
		}
		
		
// 		$event = array(
// 			'summary'  => 'test',
// 			'date'     => '2026-04-30',
// 			'from'     => '12:00',
// 			'to'       => '12:22',
// 			'timezone' => 'utc',
// 			'user_id'  => 34,
// 			'site_url' => site_url()
// 		);
// 		$response = wp_remote_post('https://demo.wpmajesty.com/wp-json/google-oauth/v1/create-meeting', array(
// 			'body'    => wp_json_encode($event),
// 			'headers' => array('Content-Type' => 'application/json')
// 		));
// 		echo '<pre>';
// 		print_r($result = json_decode(wp_remote_retrieve_body($response), true));
// 		echo '</pre>';
		
		
		$user_id = get_current_user_id();
		if ( isset( $_GET['connected'] ) ) {
			update_option( "be_google_connected_{$user_id}", true );
		}
		if ( isset( $_GET['email'] ) ) {
			update_option( "be_google_connected_email_{$user_id}", sanitize_email( $_GET['email'] ) );
		}
	}
    public static function get_provider($type) {

        switch ($type) {
            case 'google':
                require_once WPB_DIR_PATH . 'integration/providers/class-google-provider.php';
                return new GoogleProvider();
            case 'zoom':
                require_once WPB_DIR_PATH . 'integration/providers/class-zoom-provider.php';
                return new ZoomProvider();
            case 'microsoft':
                require_once WPB_DIR_PATH . 'integration/providers/class-microsoft-provider.php';
                return new MicrosoftProvider();
            default:
                return false;
        }
    }

    public static function create_meeting($type, $data) {
        $provider = self::get_provider($type);
        if (!$provider) return false;

        return $provider->create_meeting($data);
    }
}
new MeetingManager();