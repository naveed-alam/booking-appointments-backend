<?php
namespace WPMAJESTY_BOOKING;
if (!defined('ABSPATH')) exit;
use WPMAJESTY_Meeting_Provider;
class GoogleProvider implements WPMAJESTY_Meeting_Provider {
    
    private $token_service;

    public function __construct() {
		$this->token_service = GoogleTokenService::get_access_token();
    }
    public function connect_url() {
        return GoogleOAuthHandler::get_connect_url();
    }
    public function create_meeting($data) {
		try {
			$tz = new \DateTimeZone( $data['booking_timezone'] );

			$start = new \DateTime(
				$data['booking_date'] . ' ' . $data['timezone_converted_from_time'],
				$tz
			);
			$end = new \DateTime(
				$data['booking_date'] . ' ' . $data['timezone_converted_to_time'],
				$tz
			);
		} catch ( \Throwable $e ) {
// 			echo '<pre>';
// 			print_r($e->getMessage());
// 			print_r($e->getTraceAsString());
// 			echo '</pre>';
		}
		$event = array(
			'summary' => $data['summary'],
			 'start' => array(
				'dateTime' => $start->format('c'),
				'timeZone' => $data['booking_timezone'],
			),
			'end' => array(
				'dateTime' => $end->format('c'),
				'timeZone' => $data['booking_timezone'],
			),
// 			'start'   => array( 'dateTime' => date('c', strtotime($start)), 'timeZone' => $data['timezone'] ),
// 			'end'     => array( 'dateTime' => date('c', strtotime($end)), 'timeZone' => $data['timezone'] ),
			'conferenceData' => array(
				'createRequest' => array('requestId' => uniqid(), 'conferenceSolutionKey' => array('type' => 'hangoutsMeet'))
			)
		);
		$access_token = $this->token_service;
		if (!$access_token) return false;
		$response = wp_remote_post(
			'https://www.googleapis.com/calendar/v3/calendars/primary/events?conferenceDataVersion=1',
			array(
				'headers' => array(
					'Authorization' => 'Bearer ' . $access_token,
					'Content-Type'  => 'application/json'
				),
				'body' => wp_json_encode($event)
			)
		);
		if (is_wp_error($response)) {
            return false;
        }
		$data = json_decode(wp_remote_retrieve_body($response), true);
		$link = $data['hangoutLink'] ?? false;
		if ( ! $link ) {
			return false;
		}
		return $link;
    }
    public function is_connected() {
// 		update_option("wpmajesty_google_connected_{$user_id}", '');
        return (bool) get_option("wpmajesty_google_refresh_token");
    }
}
// new GoogleProvider();
class GoogleTokenService {
    public static function get_access_token() {
        $stored = get_option('wpmajesty_google_access_token');
		if ( !empty($stored['token']) && $stored['expires'] > time() ) {
			return $stored['token'];
		}
		$refresh_token = get_option( 'wpmajesty_google_refresh_token' ); // token generated when try to connect to google account.
		if ( empty($refresh_token) ) {
			return false;
		}
		$response = wp_remote_post('https://oauth2.googleapis.com/token', array(
			'body' => array(
				'client_id'     => get_option('wpmajesty_google_client_id'),
				'client_secret' => get_option('wpmajesty_google_secret_id'),
				'refresh_token' => $refresh_token,
				'grant_type'    => 'refresh_token',
			)
		) );
		if ( is_wp_error($response) ) {
			return false;
		}
		$body = json_decode(wp_remote_retrieve_body($response), true);
		if ( empty($body['access_token']) ) {
			return false;
		}
		update_option('wpmajesty_google_access_token', array(
			'token'   => $body['access_token'],
			'expires' => time() + $body['expires_in'] - 60
		) );
		return $body['access_token'];
    }
}

class GoogleOAuthHandler {

    public function __construct() {
        add_action('template_redirect', [$this, 'maybe_handle']);
    }

    public function maybe_handle() {
        if ( isset( $_GET['code'] ) && $_GET['state'] === 'google' ) {
			$client_id = get_option( 'wpmajesty_google_client_id' );
			$client_secret = get_option( 'wpmajesty_google_secret_id' );
			$code  = sanitize_text_field($_GET['code']);
			$response = wp_remote_post('https://oauth2.googleapis.com/token', array(
				'body' => array(
					'code'          => $code,
					'client_id'     => get_option( 'wpmajesty_google_client_id' ),
					'client_secret' => get_option( 'wpmajesty_google_secret_id' ),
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
				update_option( 'wpmajesty_google_refresh_token', sanitize_text_field( $body['refresh_token'] ) );
			}
			if (!empty($user_data['email'])) {
				update_option( 'wpmajesty_google_user_email', sanitize_text_field( $user_data['email'] ) );
			}
			$redirect_back = add_query_arg(array(
				'page'    => 'wpmajesty-booking-calender',
				'tab'     => 'app-integrations',
				'section' => 'google'
			), admin_url( 'admin.php' ) );
			wp_redirect($redirect_back);
			exit();
		}
    }
    public static function get_connect_url() {
        return "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query(array(
            'response_type' => 'code',
            'client_id'     => get_option( 'wpmajesty_google_client_id' ),
            'redirect_uri'  => site_url(),
			'scope'         => implode(' ', array(
				'https://www.googleapis.com/auth/calendar',
				'https://www.googleapis.com/auth/userinfo.email'
			)),
            'access_type' => 'offline',
            'prompt'      => 'consent',
			'state' => 'google'
        ));
    }
}