<?php
class BE_Stripe_Gateway {

	public static function create($amount) {
		$secret_key = get_option('be_stripe_secret_key');
		if ( empty( $secret_key ) ) {
			return false;
		}

		$all_settings = get_option('be_general_settings');
		$currency = $all_settings['be_currency_symbol'] ?? 'USD';
		$response = wp_remote_post(
			'https://api.stripe.com/v1/payment_intents',
			array(
				'headers' => array(
					'Authorization' => 'Bearer ' . $secret_key,
				),
				'body' => array(
					'amount'   => intval( $amount * 100 ),
// 					'currency' => $currency,
// 					'metadata[booking_id]' => $booking_id,
				),
			)
		);

		if ( is_wp_error( $response ) ) {
			return false;
		}
		$body = json_decode( wp_remote_retrieve_body( $response ) );
			if ( empty( $body->id ) ) {
			return false;
		}	
			return [
				'client_secret' => $body->client_secret,
				'payment_intent_id' => $body->id
			];

	}
}