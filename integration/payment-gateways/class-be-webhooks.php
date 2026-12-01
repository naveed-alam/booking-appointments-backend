<?php
defined( 'ABSPATH' ) || exit;
/**
 * Payment webhooks.
 *
 *   Stripe : POST /wp-json/wpmajesty/v1/stripe/webhook   event: checkout.session.completed
 *   PayPal : POST /wp-json/wpmajesty/v1/paypal/webhook   events: CHECKOUT.ORDER.APPROVED, PAYMENT.CAPTURE.COMPLETED
 *
 * Both only trust a request after its signature was verified. The appointments are found through the ids that
 * were stored with the payment (Stripe metadata / PayPal custom_id), never through data sent by the browser.
 */
class WPMAJESTY_Webhooks {

	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'wpmajesty_webhooks_init' ) );
	}
	public function wpmajesty_webhooks_init() {
		register_rest_route( 'wpmajesty/v1', '/stripe/webhook', array(
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'wpmajesty_stripe_webhook' ),
				'permission_callback' => '__return_true', // authenticated by the Stripe signature below
			),
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'wpmajesty_webhook_ping' ),
				'permission_callback' => '__return_true',
			),
		) );
		register_rest_route( 'wpmajesty/v1', '/paypal/webhook', array(
			array(
				'methods'             => 'POST',
				'callback'            => array( $this, 'wpmajesty_paypal_webhook' ),
				'permission_callback' => '__return_true', // authenticated by PayPal's signature verification below
			),
			array(
				'methods'             => 'GET',
				'callback'            => array( $this, 'wpmajesty_webhook_ping' ),
				'permission_callback' => '__return_true',
			),
		) );
	}
	/**
	 * Opening a webhook URL in a browser (GET) answers 200 instead of 404. It reveals nothing and does no work.
	 */
	public function wpmajesty_webhook_ping() {
		return self::response( array( 'status' => 'ok', 'message' => 'Webhook endpoint is active. Payment providers send POST requests here.' ) );
	}
	/**
	 * Same URLs the settings page shows.
	 */
	public static function stripe_webhook_url() {
		return rest_url( 'wpmajesty/v1/stripe/webhook' );
	}
	public static function paypal_webhook_url() {
		return rest_url( 'wpmajesty/v1/paypal/webhook' );
	}
	private static function response( $data, $status = 200 ) {
		return new WP_REST_Response( $data, $status );
	}
	/* ------------------------------------------------------------------ Stripe */
	public function wpmajesty_stripe_webhook( WP_REST_Request $request ) {
		$payload          = $request->get_body();
		$signature_header = $request->get_header( 'stripe_signature' );
		if ( empty( $signature_header ) ) {
			$signature_header = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
		}
		$endpoint_secret = WPMAJESTY_Stripe_Gateway::webhook_secret();
		if ( '' === $endpoint_secret ) {
			// Fail closed: an empty key would let anyone compute a valid HMAC.
			return self::response( array( 'error' => 'Stripe webhook signing secret is not configured.' ), 400 );
		}
		if ( empty( $signature_header ) ) {
			return self::response( array( 'error' => 'Missing Stripe signature.' ), 400 );
		}
		// Parse Stripe-Signature header. During a secret rotation Stripe sends several v1 signatures.
		$timestamp  = '';
		$signatures = array();
		foreach ( explode( ',', $signature_header ) as $part ) {
			list( $key, $value ) = array_pad( explode( '=', trim( $part ), 2 ), 2, '' );
			if ( 't' === $key ) {
				$timestamp = $value;
			}
			if ( 'v1' === $key ) {
				$signatures[] = $value;
			}
		}
		if ( empty( $timestamp ) || empty( $signatures ) ) {
			return self::response( array( 'error' => 'Invalid Stripe signature header.' ), 400 );
		}
		// Reject old requests (5 minutes).
		if ( abs( time() - (int) $timestamp ) > 300 ) {
			return self::response( array( 'error' => 'Webhook timestamp expired.' ), 400 );
		}
		$expected_signature = hash_hmac( 'sha256', $timestamp . '.' . $payload, $endpoint_secret );
		$verified           = false;
		foreach ( $signatures as $signature ) {
			if ( hash_equals( $expected_signature, $signature ) ) {
				$verified = true;
				break;
			}
		}
		if ( ! $verified ) {
			return self::response( array( 'error' => 'Signature verification failed.' ), 400 );
		}
		$event = json_decode( $payload, true );
		if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $event ) ) {
			return self::response( array( 'error' => 'Invalid JSON payload.' ), 400 );
		}
		$this->process_stripe_event( $event );
		return self::response( array( 'received' => true ) );
	}
	private function process_stripe_event( $event ) {
		$type = $event['type'] ?? '';
		switch ( $type ) {
			case 'checkout.session.completed':
				$session = $event['data']['object'] ?? array();
				if ( ( $session['payment_status'] ?? '' ) === 'paid' ) {
					$appointment_ids = wpmajesty_ids_from_string( $session['metadata']['appointment_ids'] ?? '' );
					self::mark_appointments_paid( $appointment_ids, 'stripe', $session['id'] ?? '' );
				}
				break;
		}
		do_action( 'wpmajesty_stripe_webhook_event', $type, $event );
	}
	/* ------------------------------------------------------------------ PayPal */
	public function wpmajesty_paypal_webhook( WP_REST_Request $request ) {
		$raw_body = $request->get_body();
		$event    = json_decode( $raw_body, true );
		if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $event ) ) {
			return self::response( array( 'error' => 'Invalid JSON payload.' ), 400 );
		}
		$headers = array(
			'auth_algo'         => (string) $request->get_header( 'paypal_auth_algo' ),
			'cert_url'          => (string) $request->get_header( 'paypal_cert_url' ),
			'transmission_id'   => (string) $request->get_header( 'paypal_transmission_id' ),
			'transmission_sig'  => (string) $request->get_header( 'paypal_transmission_sig' ),
			'transmission_time' => (string) $request->get_header( 'paypal_transmission_time' ),
		);
		if ( in_array( '', $headers, true ) ) {
			return self::response( array( 'error' => 'Missing PayPal signature headers.' ), 400 );
		}
		$gateway = new WPMAJESTY_Paypal_Gateway();
		if ( ! $gateway->verify_webhook_signature( $headers, $raw_body ) ) {
			// 400 makes PayPal retry later, which also covers a wrong/missing Webhook ID that was fixed in the meantime.
			return self::response( array( 'error' => 'Signature verification failed.' ), 400 );
		}
		$this->process_paypal_event( $event, $gateway );
		return self::response( array( 'received' => true ) );
	}
	private function process_paypal_event( $event, $gateway ) {
		$type     = $event['event_type'] ?? '';
		$resource = $event['resource'] ?? array();
		switch ( $type ) {
			case 'CHECKOUT.ORDER.APPROVED':
				// The customer approved the payment. If they close the tab before returning to the site the order would stay
				// uncaptured and no money would move, so capture it here (a second capture from the browser is harmless).
				$order_id = $resource['id'] ?? '';
				if ( '' === $order_id ) {
					break;
				}
				$result = $gateway->wpmajesty_paypal_capture_order( $order_id );
				if ( is_array( $result ) && ( $result['status'] ?? '' ) === 'COMPLETED' ) {
					$custom_id = $result['purchase_units'][0]['custom_id'] ?? ( $resource['purchase_units'][0]['custom_id'] ?? '' );
					self::mark_appointments_paid( wpmajesty_ids_from_string( $custom_id ), 'paypal', $order_id );
				}
				break;
			case 'PAYMENT.CAPTURE.COMPLETED':
				$order_id  = $resource['supplementary_data']['related_ids']['order_id'] ?? '';
				$custom_id = $resource['custom_id'] ?? '';
				if ( '' === $custom_id && '' !== $order_id ) {
					$order     = $gateway->get_order( $order_id );
					$custom_id = is_array( $order ) ? ( $order['purchase_units'][0]['custom_id'] ?? '' ) : '';
				}
				self::mark_appointments_paid( wpmajesty_ids_from_string( $custom_id ), 'paypal', '' !== $order_id ? $order_id : ( $resource['id'] ?? '' ) );
				break;
		}
		do_action( 'wpmajesty_paypal_webhook_event', $type, $event );
	}
	/* ------------------------------------------------------------------ shared */
	/**
	 * Mark appointments as paid. Already paid appointments are skipped, so a retried / duplicated webhook (or one that
	 * arrives after the customer's browser already finished the booking) does not overwrite a status an admin changed.
	 */
	private static function mark_appointments_paid( $appointment_ids, $method, $order_id ) {
		foreach ( (array) $appointment_ids as $appointment_id ) {
			if ( ! wpmajesty_get_single_appointment( $appointment_id ) ) {
				continue; // deleted / cancelled by the customer in the meantime
			}
			$meta = wpmajesty_appointment_meta_query( $appointment_id );
			if ( ( $meta['payment_status'] ?? '' ) === 'paid' ) {
				continue;
			}
			wpmajesty_payment_and_appointment_status( $appointment_id, $method, $order_id );
		}
	}
}
new WPMAJESTY_Webhooks();
