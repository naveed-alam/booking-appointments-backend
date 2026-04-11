<?php
if (!defined('ABSPATH')) exit;

class MeetingManager {
	 public function __construct() {
		 add_action('template_redirect', array($this, 'be_oauth_google') );
    }
	public function be_oauth_google() {
		if ( isset( $_GET['code'] ) ) {
			$client_id = get_option( 'be_google_client_id' );
			$client_secret = get_option( 'be_google_secret_id' );
			$code  = sanitize_text_field($_GET['code']);
			$response = wp_remote_post('https://oauth2.googleapis.com/token', array(
				'body' => array(
					'code'          => $code,
					'client_id'     => $client_id,
					'client_secret' => $client_secret,
					'redirect_uri'  => site_url(),
					'grant_type'    => 'authorization_code'
				),
			) );
			if (is_wp_error($response)) {
				wp_die('Error getting Google tokens');
			}
			$body = json_decode(wp_remote_retrieve_body($response), true);
			if (empty($body['refresh_token'])) {
				wp_die('Refresh token not received');
			}
			$user = wp_remote_get('https://www.googleapis.com/oauth2/v3/userinfo', [
				'headers' => array( 'Authorization' => 'Bearer ' . $body['access_token'] )
			]);
			$user_data = json_decode(wp_remote_retrieve_body($user), true);
			if (!empty($body['refresh_token'])) {
				update_option( 'be_google_refresh_token', sanitize_text_field( $body['refresh_token'] ) );
			}
			if (!empty($user_data['email'])) {
				update_option( 'be_google_user_email', sanitize_text_field( $user_data['email'] ) );
			}
			$redirect_back = add_query_arg(array(
				'page'          => 'be-booking-calender',
				'tab'           => 'integrations'
			), admin_url( 'admin.php' ) );
			wp_redirect($redirect_back);
			exit();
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