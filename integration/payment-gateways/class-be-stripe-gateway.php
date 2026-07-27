<?php
class BE_Stripe_Gateway {

	private static function be_secret_key() {
		$settings        = get_option( 'be_payment_settings' );
		$stripe_settings = $settings['stripe'] ?? array();
		$mode = $stripe_settings['mode'] ?? '';
		$test_secret = $stripe_settings['test_secret_key'] ?? '';
		$live_secret = $stripe_settings['secret_key'] ?? '';
		return $mode === 'live' ? $live_secret : $test_secret;
	}
	public static function create($amount) {

		$secret_key = self::be_secret_key();
		if ($secret_key === '') {
			return false;
		}
		$all_settings = get_option('be_general_settings');
		$currency = $all_settings['be_currency_symbol'] ?? 'USD';
		$name = 'Payment';//isset($_POST['name']) ? sanitize_text_field(wp_unslash($_POST['name'])) : get_bloginfo('name') . ' Payment';
// 		$description = isset($_POST['description']) ? sanitize_text_field(wp_unslash($_POST['description'])) : '';
		$quantity = 1;//isset($_POST['quantity']) ? max(1, absint($_POST['quantity'])) : 1;
		if ($amount <= 0 || !preg_match('/^[a-z]{3}$/i', $currency)) {
			return esc_html__('Invalid payment data.', 'wpb-booking-appointment');
		}
		$amount *= 100;
		$stripe_settings = get_option( 'be_payment_settings' );
		$stripe_settings = $stripe_settings['stripe'] ?? array();
		$success_url = $stripe_settings['success_url'] ?? '';
		$success_url = add_query_arg('session_id', '{CHECKOUT_SESSION_ID}', $success_url);
		$cancel_url = $stripe_settings['cancel_url'] ?? '';
		$body = array(
			'mode' => 'payment',
			'success_url' => $success_url,
			'cancel_url' => $cancel_url,
			'line_items[0][quantity]' => $quantity,
			'line_items[0][price_data][currency]' => $currency,
			'line_items[0][price_data][unit_amount]' => $amount,
			'line_items[0][price_data][product_data][name]' => $name,
			'metadata[source]' => 'wordpress',
			'metadata[site_url]' => home_url('/'),
		);
		// 			if ($description !== '') {
		// 				$body['line_items[0][price_data][product_data][description]'] = $description;
		// 			}
		// 			if ($settings['collect_billing_address'] === '1') {
		// 				$body['billing_address_collection'] = 'required';
		// 			}
		// 			if ($settings['allow_promotion_codes'] === '1') {
		// 				$body['allow_promotion_codes'] = 'true';
		// 			}
		$response = wp_remote_post('https://api.stripe.com/v1/checkout/sessions', [
			'timeout' => 30,
			'headers' => [
				'Authorization' => 'Basic ' . base64_encode($secret_key . ':'),
				'Content-Type' => 'application/x-www-form-urlencoded',
			],
			'body' => $body,
		]);
		if (is_wp_error($response)) {
			return $response->get_error_message();
		}
		$status = wp_remote_retrieve_response_code($response);
		$data = json_decode(wp_remote_retrieve_body($response), true);
		if ($status < 200 || $status >= 300 || empty($data['url'])) {
			$message = $data['error']['message'] ?? __('Stripe could not create a Checkout Session.', 'wpb-booking-appointment');
			return $message;
		}
		return $data;
	}
	function be_stripe_capture_order($session_id) {
		$secret_key = self::be_secret_key();
		$response = wp_remote_get(
			'https://api.stripe.com/v1/checkout/sessions/' . $session_id,
			[
				'headers' => [
					'Authorization' => 'Bearer ' . $secret_key,
				],
			]
		);
		return json_decode(wp_remote_retrieve_body($response), true);
	}
}