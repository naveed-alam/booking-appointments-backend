<?php
if (!defined('ABSPATH')) exit;

class GoogleProvider implements MeetingProvider {

    private $client_id;
//     private $client_secret;
    private $redirect_uri;

    public function __construct() {
        $this->client_id = '605810043831-l3ctc0uaa4cg0qja8qq0kvojsp1d2nrl.apps.googleusercontent.com';//get_option('gm_client_id');
        $this->redirect_uri = 'https://demo.wpmajesty.com';
    }
    public function connect_url() {
		
		$state = rtrim(strtr(base64_encode(json_encode(array(
			'site_url' => site_url(),
			'user_id'  => get_current_user_id()
		))), '+/', '-_'), '=');
        return "https://accounts.google.com/o/oauth2/v2/auth?" . http_build_query(array(
            'response_type' => 'code',
            'client_id'     => $this->client_id,
            'redirect_uri'  => $this->redirect_uri,
			'scope'         => implode(' ', array(
				'https://www.googleapis.com/auth/calendar',
				'https://www.googleapis.com/auth/userinfo.email'
			)),
            'access_type' => 'offline',
            'prompt'      => 'consent',
			'state'       => $state
        ));
    }
    public function create_meeting($data) {
		// In public plugin
		$user_id = get_post_meta( $data['provider_id'], 'be_provider_user', true );
		$event = array(
			'summary'  => $data['summary'],
			'date'     => $data['date'],
			'from'     => $data['from'],
			'to'       => $data['to'],
			'timezone' => $data['timezone'],
			'user_id'  => $user_id,
			'site_url' => site_url()
		);
		$response = wp_remote_post('https://demo.wpmajesty.com/wp-json/google-oauth/v1/create-meeting', array(
			'body'    => wp_json_encode($event),
			'headers' => array('Content-Type' => 'application/json')
		));
		$result = json_decode(wp_remote_retrieve_body($response), true);
		return $result['hangoutLink'] ?? false;
    }

    public function is_connected() {
		$user_id = get_current_user_id();
// 		update_option("be_google_connected_{$user_id}", '');
        return (bool) get_option("be_google_connected_{$user_id}");
    }
}