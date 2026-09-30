<?php
class BE_Paypal_Gateway {

	public function create( $amount, $appointment_ids = array() ) {
		$amount = number_format($amount, 2, '.', '');
		$settings = get_option('be_payment_settings');
		$paypal   = $settings['paypal'];
// 		$client_id = $paypal['client_id'];
// 		$secret    = $paypal['secret_id'];
		$mode      = $paypal['mode'] ?? 'sandbox';
		$all_settings = get_option('be_general_settings');
		$currency = $all_settings['be_currency_symbol'] ?? 'USD';
		if ( ! $currency ) return;
		$access_token = $this->get_access_token();
		$order = [
			'intent' => 'CAPTURE',
			'purchase_units' => [[
				'amount' => [
					'currency_code' => $currency,
					'value' => $amount
				]
			]],
			'application_context' => [
				'return_url' => home_url('test/?payment-status=paid'),
				'cancel_url' => home_url('test/?payment-status=cancel')
// 				'return_url' => 'http://localhost:5173/?payment-status=paid',
// 				'cancel_url' => 'http://localhost:5173/?payment-status=cancel'
			]
		];
		$url = ($mode === 'live') ? 'https://api-m.paypal.com/v2/checkout/orders' : 'https://api-m.sandbox.paypal.com/v2/checkout/orders';
		$response = wp_remote_post( $url, [
			'headers' => [
				'Authorization' => 'Bearer '.$access_token,
				'Content-Type' => 'application/json'
			],
			'body' => json_encode($order)
		]);
		$body = json_decode(wp_remote_retrieve_body($response), true);
		$approval_url = '';
		$order_id = $body['id'] ?? '';
// 		$order_id = $_GET['token']; // PayPal sends this
		$result = $this->be_paypal_capture_order($order_id);
// 		global $wpdb;
// 		if ($result['status'] === 'COMPLETED') {
// 			be_update_meta( "{$wpdb->prefix}appointments_meta", $appointment_id, 'payment_status', 'paid' );
// 			be_update_meta( "{$wpdb->prefix}appointments_meta", $appointment_id, 'payment_method', 'paypal' );
// 		}
		foreach ($body['links'] as $link) {
			if ($link['rel'] === 'approve') {
				$approval_url = $link['href'];
			}
		}
		return $approval_url;
// 		return [
// 			'approval_url' => $approval_url
// 		];
	}
	function be_paypal_capture_order($order_id) {
		$access_token = $this->get_access_token();
		if (!$access_token) return false;
		$settings = get_option('be_payment_settings');
		$mode     = $settings['paypal']['mode'] ?? 'sandbox';
		$url = ($mode === 'live')
			? "https://api-m.paypal.com/v2/checkout/orders/{$order_id}/capture"
			: "https://api-m.sandbox.paypal.com/v2/checkout/orders/{$order_id}/capture";
		$response = wp_remote_post($url, [
			'headers' => [
				'Authorization' => 'Bearer ' . $access_token,
				'Content-Type'  => 'application/json'
			]
		]);
		$data = json_decode(wp_remote_retrieve_body($response), true);
		return $data;
	}
	private function get_access_token() {
		$token = get_transient('be_paypal_token');
		if( $token ) {
			return $token;
		}
		$settings = get_option('be_payment_settings');
		$paypal   = $settings['paypal'];
		$client_id = $paypal['client_id'];
		$secret    = $paypal['secret_id'];
		$mode      = $paypal['mode'] ?? 'sandbox';
		if ( empty($client_id) || empty($secret) ) {
			return false;
		}
		$url = ($mode === 'live')
			? 'https://api-m.paypal.com/v1/oauth2/token'
			: 'https://api-m.sandbox.paypal.com/v1/oauth2/token';
		$response = wp_remote_post($url, [
			'headers' => [
				'Authorization' => 'Basic ' . base64_encode($client_id . ':' . $secret),
				'Content-Type'  => 'application/x-www-form-urlencoded'
			],
			'body' => 'grant_type=client_credentials'
		]);
		$body = json_decode(wp_remote_retrieve_body($response), true);
			if (!empty($body['access_token'])) {

			// ⏱ Save token (expires in ~1 hour)
			set_transient('be_paypal_token', $body['access_token'], 50 * MINUTE_IN_SECONDS);

			return $body['access_token'];
		}
		return false;
	}
}