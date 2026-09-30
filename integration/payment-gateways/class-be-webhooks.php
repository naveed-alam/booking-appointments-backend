<?php
class BE_Webhooks {

	public function __construct() {
		add_action( 'rest_api_init', array( $this, 'be_stripe_webhook_init' ) );
	}
	public function be_stripe_webhook_init() {
		register_rest_route(
			'be/v1',
			'/stripe/webhook',
			[
				'methods'             => 'POST',
				'callback'            => array( $this , 'be_stripe_webhook' ),
				'permission_callback' => '__return_true',
			]
		);
	}
	public function be_stripe_webhook( WP_REST_Request $request ) {
		$payload           = $request->get_body();
		$signature_header  = $_SERVER['HTTP_STRIPE_SIGNATURE'] ?? '';
		$endpoint_secret   = 'whsec_4iOvG8KdWy7LOB2cHX7AU9zWuC0438Jr';
		if ( empty( $signature_header ) ) {
			return new WP_REST_Response(array( 'error' => 'Missing Stripe signature.' ), 400);
		}
		$timestamp = '';
		$signature = '';
		// Parse Stripe-Signature header.
		foreach ( explode( ',', $signature_header ) as $part ) {
			list( $key, $value ) = array_pad( explode( '=', trim( $part ), 2 ), 2, '' );
			if ( 't' === $key ) {
				$timestamp = $value;
			}
			if ( 'v1' === $key ) {
				$signature = $value;
			}
		}
		if ( empty( $timestamp ) || empty( $signature ) ) {
			return new WP_REST_Response(array( 'error' => 'Invalid Stripe signature header.' ), 400);
		}
		// Reject old requests (5 minutes).
		if ( abs( time() - (int) $timestamp ) > 300 ) {
			return new WP_REST_Response(array( 'error' => 'Webhook timestamp expired.' ), 400);
		}
		// Compute expected signature.
		$signed_payload = $timestamp . '.' . $payload;
		$expected_signature = hash_hmac(
			'sha256',
			$signed_payload,
			$endpoint_secret
		);
		if ( ! hash_equals( $expected_signature, $signature ) ) {
			return new WP_REST_Response(array( 'error' => 'Signature verification failed.' ), 400);
		}
		// Webhook is verified.
		$event = json_decode( $payload, true );
		if ( JSON_ERROR_NONE !== json_last_error() ) {
			return new WP_REST_Response(array( 'error' => 'Invalid JSON payload.' ), 400);
		}
		$this->process_event( $event );
		return new WP_REST_Response(array( 'received' => true ), 200);
	}
	private function process_event( $event ) {
// 		at this point i have to  check if appointmet submitte or not. because if someone pay for appointmetn and never return to our app due to issue then they charged but no appointment so in that case this webhook will look for appointment if appointment added then its ok otherwise add it 
// 		error_log( json_encode($event) );
		switch ( $event['type'] ) {
			case 'checkout.session.completed':
// 				update_post_meta(38, 'app_id', $event);
				$session = $event['data']['object'];
				if ( $session['payment_status'] === 'paid' ) {
					$session_id = $session['id'];
					$appointment_ids = json_decode( $session['metadata']['appointment_ids'] ?? '[]', true );
					if ( ! empty( $appointment_ids ) ) {
						foreach( $appointment_ids as $appointment_id ) {
							be_payment_and_appointment_status( $appointment_id, 'stripe', $session_id );
						}
					}
				}
				break;
		}
	}
}
new BE_Webhooks();