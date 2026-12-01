<?php
namespace WPMAJESTY_BOOKING;

if (!defined('ABSPATH')) exit;

use WPMAJESTY_Meeting_Provider;

class ZoomProvider implements WPMAJESTY_Meeting_Provider {

    private $token_service;

    public function __construct() {
        $this->token_service = $this->get_zoom_access_token();
    }

    public function connect_url() {
        return ZoomOAuthHandler::get_connect_url();
    }

    public function create_meeting($data) {

        $start = $data['date'] . ' ' . $data['from'];
        $end   = $data['date'] . ' ' . $data['to'];

        $timezone = $data['timezone'] ?? 'Asia/Karachi';

        $start_dt = new \DateTime($start, new \DateTimeZone($timezone));
        $end_dt   = new \DateTime($end, new \DateTimeZone($timezone));

        $duration = max(1, ($end_dt->getTimestamp() - $start_dt->getTimestamp()) / 60);

        $payload = array(
            'topic'      => $data['summary'] ?? 'testing',
            'type'       => 2,
            'start_time' => $start_dt->format('Y-m-d\TH:i:s'),
            'duration'   => (int) $duration,
            'timezone'   => $timezone,
            'settings'   => array(
                'host_video'        => true,
                'participant_video' => true,
                'waiting_room'      => false,
            )
        );

        $access_token = $this->token_service;
        if (!$access_token) return false;

        $response = wp_remote_post(
            'https://api.zoom.us/v2/users/me/meetings',
            array(
                'headers' => array(
                    'Authorization' => 'Bearer ' . $access_token,
                    'Content-Type'  => 'application/json',
                ),
                'body' => wp_json_encode($payload),
            )
        );

        if (is_wp_error($response)) {
            return false;
        }

        $body = json_decode(wp_remote_retrieve_body($response), true);
        return $body['join_url'] ?? false;
    }

    public function is_connected() {
        return (bool) get_option('wpmajesty_zoom_access_token');
    }
	
	function get_zoom_access_token() {
		$access_token  = get_option('wpmajesty_zoom_access_token');
		$refresh_token = get_option('wpmajesty_zoom_refresh_token');
		$token_time    = (int) get_option('wpmajesty_zoom_token_time', 0);
		$expires_in    = (int) get_option('wpmajesty_zoom_expires_in', 0);

		// safety buffer (60 seconds)
		$is_expired = (time() > ($token_time + $expires_in - 60));

		// ✅ 1. If NOT expired → use existing token
		if (!$is_expired && !empty($access_token)) {
			return $access_token;
		}

		// ❌ 2. If expired → refresh token
		$client_id     = get_option('wpmajesty_zoom_client_id');
		$client_secret = get_option('wpmajesty_zoom_secret_id');

		$response = wp_remote_post('https://zoom.us/oauth/token', [
			'headers' => [
				'Authorization' => 'Basic ' . base64_encode($client_id . ':' . $client_secret),
			],
			'body' => [
				'grant_type'    => 'refresh_token',
				'refresh_token' => $refresh_token,
			]
		]);

		$body = json_decode(wp_remote_retrieve_body($response), true);

		if (empty($body['access_token'])) {
			return false; // or handle re-login required
		}

		// ✅ Save new tokens (IMPORTANT: Zoom rotates refresh token)
		update_option('wpmajesty_zoom_access_token', $body['access_token']);
		update_option('wpmajesty_zoom_refresh_token', $body['refresh_token']);
		update_option('wpmajesty_zoom_token_time', time());
		update_option('wpmajesty_zoom_expires_in', $body['expires_in']);

		return $body['access_token'];
	}
}

class ZoomOAuthHandler {

    public function __construct() {
        add_action('template_redirect', [$this, 'zoom_maybe_handle']);
    }

    public function zoom_maybe_handle() {
         if ( isset( $_GET['code'] ) && $_GET['state'] === 'zoom' ) {
			$client_id = get_option( 'wpmajesty_zoom_client_id' );
			$client_secret = get_option( 'wpmajesty_zoom_secret_id' );
			$code  = sanitize_text_field($_GET['code']);
			$response = wp_remote_post('https://zoom.us/oauth/token', [
				'headers' => [
					'Authorization' => 'Basic ' . base64_encode($client_id . ':' . $client_secret),
					'Content-Type'  => 'application/x-www-form-urlencoded',
				],
				'body' => [
					'grant_type'   => 'authorization_code',
					'code'         => $code,
					'redirect_uri' => site_url(),
				]
			]);
			if (is_wp_error($response)) {
				return $response->get_error_message();
			}
			$body = wp_remote_retrieve_body($response);
			$data = json_decode($body, true); 
			update_option('wpmajesty_zoom_access_token', $data['access_token']);
			update_option('wpmajesty_zoom_refresh_token', $data['refresh_token']);
			update_option('wpmajesty_zoom_token_time', time());
			update_option('wpmajesty_zoom_api_url', $data['api_url']);
			update_option('wpmajesty_zoom_expires_in', $data['expires_in']); 
			$redirect_back = add_query_arg(array(
				'page'          => 'wpmajesty-booking-calender',
				'tab'           => 'app-integrations',
				'section' => 'zoom'
			), admin_url( 'admin.php' ) );
			wp_redirect($redirect_back);
			exit();
		}
    }

    public static function get_connect_url() {

		return "https://zoom.us/oauth/authorize?" . http_build_query(array(
            'response_type' => 'code',
            'client_id'     => get_option( 'wpmajesty_zoom_client_id' ),
            'redirect_uri'  => site_url(),
			'state' => 'zoom'
        ));
    }
}