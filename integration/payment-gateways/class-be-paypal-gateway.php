<?php
defined( 'ABSPATH' ) || exit;
/**
 * PayPal (Orders v2) gateway.
 *
 * Settings come from wpmajesty_payment_settings[paypal]:
 *   enable, title, instructions, recommended, mode (sandbox|live), client_id, secret_id,
 *   webhook_id (Webhook ID of the app in the PayPal dashboard), return_url, cancel_url.
 */
class WPMAJESTY_Paypal_Gateway {

	/**
	 * Settings of the PayPal gateway.
	 */
	private function settings() {
		return wpmajesty_get_gateway_settings( 'paypal' );
	}
	/**
	 * 'live' or 'sandbox'.
	 */
	public function mode() {
		$settings = $this->settings();
		return ( ( $settings['mode'] ?? 'sandbox' ) === 'live' ) ? 'live' : 'sandbox';
	}
	private function base_url() {
		return ( $this->mode() === 'live' ) ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
	}
	/**
	 * Page the customer comes back to. Falls back to the Stripe success URL (the booking page you already
	 * configured there) and finally to the home page.
	 */
	private function return_url( $key, $status ) {
		$settings = $this->settings();
		$url      = ! empty( $settings[ $key ] ) ? $settings[ $key ] : '';
		if ( empty( $url ) ) {
			$stripe = wpmajesty_get_gateway_settings( 'stripe' );
			$url    = ! empty( $stripe['success_url'] ) ? remove_query_arg( 'session_id', $stripe['success_url'] ) : home_url( '/' );
		}
		return add_query_arg( 'payment-status', $status, $url );
	}
	/**
	 * Create the order and return array( 'url' => approval url, 'id' => order id ) or array( 'error' => message ).
	 *
	 * @param float $amount
	 * @param array $appointment_ids array( 'appointment_ids' => array(...) ) (as returned by wpmajesty_appointment_submission) or a flat list.
	 */
	public function create( $amount, $appointment_ids = array() ) {
		$amount = (float) $amount;
		if ( $amount <= 0 ) {
			return array( 'error' => esc_html__( 'Invalid payment data.', 'booking-and-appointment' ) );
		}
		$all_settings = get_option( 'wpmajesty_general_settings' );
		$currency     = ! empty( $all_settings['wpmajesty_currency_symbol'] ) ? $all_settings['wpmajesty_currency_symbol'] : 'USD';
		$ids          = wpmajesty_normalize_appointment_ids( $appointment_ids );
		$order        = array(
			'intent'         => 'CAPTURE',
			'purchase_units' => array( array(
				// The appointment ids travel with the order, so the webhook / capture can find them without trusting the browser.
				'custom_id' => implode( ',', $ids ),
				'amount'    => array(
					'currency_code' => $currency,
					'value'         => number_format( $amount, 2, '.', '' ),
				),
			) ),
			'application_context' => array(
				'return_url' => $this->return_url( 'return_url', 'paid' ),
				'cancel_url' => $this->return_url( 'cancel_url', 'cancel' ),
			),
		);
		$result = $this->request( 'POST', '/v2/checkout/orders', $order );
		if ( is_wp_error( $result ) ) {
			return array( 'error' => $result->get_error_message() );
		}
		$body = $result['body'];
		if ( $result['code'] < 200 || $result['code'] >= 300 || empty( $body['id'] ) ) {
			return array( 'error' => ! empty( $body['message'] ) ? $body['message'] : esc_html__( 'PayPal could not create the order.', 'booking-and-appointment' ) );
		}
		$approval_url = '';
		foreach ( (array) ( $body['links'] ?? array() ) as $link ) {
			if ( isset( $link['rel'] ) && in_array( $link['rel'], array( 'approve', 'payer-action' ), true ) ) {
				$approval_url = $link['href'];
				break;
			}
		}
		if ( empty( $approval_url ) ) {
			return array( 'error' => esc_html__( 'PayPal did not return an approval link.', 'booking-and-appointment' ) );
		}
		return array( 'url' => $approval_url, 'id' => $body['id'] );
	}
	/**
	 * Capture an approved order. Returns the decoded PayPal response (check ['status'] === 'COMPLETED') or false.
	 * Safe to call twice (browser + webhook): an already captured order is read back instead of failing.
	 */
	public function wpmajesty_paypal_capture_order( $order_id ) {
		$order_id = sanitize_text_field( $order_id );
		if ( '' === $order_id ) {
			return false;
		}
		$result = $this->request( 'POST', '/v2/checkout/orders/' . rawurlencode( $order_id ) . '/capture', new stdClass() );
		if ( is_wp_error( $result ) ) {
			return false;
		}
		$issue = $result['body']['details'][0]['issue'] ?? '';
		if ( 422 === $result['code'] && 'ORDER_ALREADY_CAPTURED' === $issue ) {
			return $this->get_order( $order_id );
		}
		return $result['body'];
	}
	/**
	 * Read an order (status, purchase units, custom_id ...).
	 */
	public function get_order( $order_id ) {
		$result = $this->request( 'GET', '/v2/checkout/orders/' . rawurlencode( sanitize_text_field( $order_id ) ) );
		return is_wp_error( $result ) ? false : $result['body'];
	}
	/**
	 * Verify a webhook with PayPal's own verification endpoint.
	 *
	 * @param array  $headers   auth_algo, cert_url, transmission_id, transmission_sig, transmission_time
	 * @param string $raw_body  the untouched request body
	 */
	public function verify_webhook_signature( $headers, $raw_body ) {
		$settings   = $this->settings();
		$webhook_id = ! empty( $settings['webhook_id'] ) ? trim( $settings['webhook_id'] ) : '';
		if ( '' === $webhook_id ) {
			return false;
		}
		// PayPal verifies the signature against the original bytes, so the raw body is embedded as-is instead of being re-encoded.
		$payload = '{'
			. '"auth_algo":' . wp_json_encode( $headers['auth_algo'] ) . ','
			. '"cert_url":' . wp_json_encode( $headers['cert_url'] ) . ','
			. '"transmission_id":' . wp_json_encode( $headers['transmission_id'] ) . ','
			. '"transmission_sig":' . wp_json_encode( $headers['transmission_sig'] ) . ','
			. '"transmission_time":' . wp_json_encode( $headers['transmission_time'] ) . ','
			. '"webhook_id":' . wp_json_encode( $webhook_id ) . ','
			. '"webhook_event":' . $raw_body
			. '}';
		$result = $this->request( 'POST', '/v1/notifications/verify-webhook-signature', $payload );
		return ! is_wp_error( $result ) && 'SUCCESS' === ( $result['body']['verification_status'] ?? '' );
	}
	/**
	 * Single place that talks to PayPal. Adds the token, a timeout, and retries once when the cached token was rejected.
	 *
	 * @param string              $method GET|POST
	 * @param string              $path
	 * @param array|object|string $body   array/object are JSON encoded, a string is sent as it is
	 * @return array|WP_Error     array( 'code' => int, 'body' => array )
	 */
	private function request( $method, $path, $body = null ) {
		for ( $attempt = 0; $attempt < 2; $attempt++ ) {
			$token = $this->get_access_token( $attempt > 0 );
			if ( ! $token ) {
				return new WP_Error( 'wpmajesty_paypal_token', esc_html__( 'PayPal credentials are missing or invalid.', 'booking-and-appointment' ) );
			}
			$args = array(
				'method'  => $method,
				'timeout' => 30,
				'headers' => array(
					'Authorization' => 'Bearer ' . $token,
					'Content-Type'  => 'application/json',
				),
			);
			if ( null !== $body ) {
				$args['body'] = is_string( $body ) ? $body : wp_json_encode( $body );
			}
			$response = wp_remote_request( $this->base_url() . $path, $args );
			if ( is_wp_error( $response ) ) {
				return $response;
			}
			$code = (int) wp_remote_retrieve_response_code( $response );
			if ( 401 === $code && 0 === $attempt ) {
				continue; // token expired early: fetch a fresh one and retry once
			}
			$decoded = json_decode( wp_remote_retrieve_body( $response ), true );
			return array( 'code' => $code, 'body' => is_array( $decoded ) ? $decoded : array() );
		}
		return new WP_Error( 'wpmajesty_paypal_request', esc_html__( 'PayPal request failed.', 'booking-and-appointment' ) );
	}
	/**
	 * OAuth token, cached per mode + client id (the old cache key was shared, so switching sandbox/live or
	 * changing the keys kept using the previous token for up to 50 minutes).
	 */
	private function get_access_token( $force = false ) {
		$settings  = $this->settings();
		$client_id = trim( $settings['client_id'] ?? '' );
		$secret    = trim( $settings['secret_id'] ?? '' );
		if ( '' === $client_id || '' === $secret ) {
			return false;
		}
		$cache_key = 'wpmajesty_paypal_token_' . md5( $this->mode() . $client_id );
		if ( ! $force ) {
			$token = get_transient( $cache_key );
			if ( $token ) {
				return $token;
			}
		}
		$response = wp_remote_post( $this->base_url() . '/v1/oauth2/token', array(
			'timeout' => 30,
			'headers' => array(
				'Authorization' => 'Basic ' . base64_encode( $client_id . ':' . $secret ),
				'Content-Type'  => 'application/x-www-form-urlencoded',
			),
			'body'    => 'grant_type=client_credentials',
		) );
		if ( is_wp_error( $response ) ) {
			return false;
		}
		$body = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( empty( $body['access_token'] ) ) {
			return false;
		}
		$ttl = ! empty( $body['expires_in'] ) ? max( 60, (int) $body['expires_in'] - 120 ) : 50 * MINUTE_IN_SECONDS;
		set_transient( $cache_key, $body['access_token'], $ttl );
		return $body['access_token'];
	}
}
