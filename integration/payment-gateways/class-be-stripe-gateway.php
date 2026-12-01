<?php
defined( 'ABSPATH' ) || exit;
/**
 * Stripe Checkout gateway.
 *
 * Settings come from wpmajesty_payment_settings[stripe]:
 *   enable, title, instructions, recommended, mode (test|live),
 *   test_secret_key / secret_key, test_webhook_secret / webhook_secret (signing secret "whsec_..." of the webhook endpoint),
 *   success_url, cancel_url, product_name.
 */
class WPMAJESTY_Stripe_Gateway {

	private static function settings() {
		return wpmajesty_get_gateway_settings( 'stripe' );
	}
	private static function mode() {
		$settings = self::settings();
		return ( ( $settings['mode'] ?? '' ) === 'live' ) ? 'live' : 'test';
	}
	private static function wpmajesty_secret_key() {
		$settings = self::settings();
		$key      = ( self::mode() === 'live' ) ? ( $settings['secret_key'] ?? '' ) : ( $settings['test_secret_key'] ?? '' );
		return trim( $key );
	}
	/**
	 * Webhook signing secret of the active mode, as saved in Booking > Settings > Payment Integrations > Stripe.
	 * Returns an empty string when none is saved; the webhook then refuses every request.
	 */
	public static function webhook_secret() {
		$settings = self::settings();
		$secret   = ( self::mode() === 'live' ) ? ( $settings['webhook_secret'] ?? '' ) : ( $settings['test_webhook_secret'] ?? '' );
		$secret   = trim( $secret );
		return $secret;
	}
	/**
	 * Stripe wants the smallest currency unit (cents). Zero-decimal currencies (JPY, KRW ...) are sent as they are.
	 */
	private static function to_minor_units( $amount, $currency ) {
		$zero_decimal = array( 'BIF', 'CLP', 'DJF', 'GNF', 'JPY', 'KMF', 'KRW', 'MGA', 'PYG', 'RWF', 'UGX', 'VND', 'VUV', 'XAF', 'XOF', 'XPF' );
		$factor       = in_array( strtoupper( $currency ), $zero_decimal, true ) ? 1 : 100;
		return (int) round( $amount * $factor );
	}
	/**
	 * Create a Checkout Session. Returns the Stripe session array (has 'url' and 'id') or array( 'error' => message ).
	 */
	public static function create( $amount, $appointment_ids = array() ) {
		$secret_key = self::wpmajesty_secret_key();
		if ( '' === $secret_key ) {
			return array( 'error' => esc_html__( 'Stripe is not configured.', 'booking-and-appointment' ) );
		}
		$all_settings = get_option( 'wpmajesty_general_settings' );
		$currency     = ! empty( $all_settings['wpmajesty_currency_symbol'] ) ? $all_settings['wpmajesty_currency_symbol'] : 'USD';
		$amount       = (float) $amount;
		if ( $amount <= 0 || ! preg_match( '/^[a-z]{3}$/i', $currency ) ) {
			return array( 'error' => esc_html__( 'Invalid payment data.', 'booking-and-appointment' ) );
		}
		$settings     = self::settings();
		$name         = ! empty( $settings['product_name'] ) ? $settings['product_name'] : 'Payment';
		$success_url  = ! empty( $settings['success_url'] ) ? $settings['success_url'] : home_url( '/' );
		$success_url  = add_query_arg( 'session_id', '{CHECKOUT_SESSION_ID}', $success_url );
		$body         = array(
			'mode'                                          => 'payment',
			'success_url'                                   => $success_url,
			'line_items[0][quantity]'                       => 1,
			'line_items[0][price_data][currency]'           => $currency,
			'line_items[0][price_data][unit_amount]'        => self::to_minor_units( $amount, $currency ),
			'line_items[0][price_data][product_data][name]' => $name,
			'metadata[source]'                              => 'wordpress',
			'metadata[site_url]'                            => home_url( '/' ),
			'metadata[appointment_ids]'                     => wp_json_encode( wpmajesty_normalize_appointment_ids( $appointment_ids ) ),
		);
		if ( ! empty( $settings['cancel_url'] ) ) {
			$body['cancel_url'] = $settings['cancel_url'];
		}
		$response = wp_remote_post( 'https://api.stripe.com/v1/checkout/sessions', array(
			'timeout' => 30,
			'headers' => array(
				'Authorization' => 'Basic ' . base64_encode( $secret_key . ':' ),
				'Content-Type'  => 'application/x-www-form-urlencoded',
			),
			'body'    => $body,
		) );
		if ( is_wp_error( $response ) ) {
			return array( 'error' => $response->get_error_message() );
		}
		$status = wp_remote_retrieve_response_code( $response );
		$data   = json_decode( wp_remote_retrieve_body( $response ), true );
		if ( $status < 200 || $status >= 300 || empty( $data['url'] ) ) {
			return array( 'error' => $data['error']['message'] ?? esc_html__( 'Stripe could not create a Checkout Session.', 'booking-and-appointment' ) );
		}
		return $data;
	}
	/**
	 * Read a Checkout Session ( payment_status, metadata ... ). Returns array or null.
	 */
	public function wpmajesty_stripe_capture_order( $session_id ) {
		$response = wp_remote_get(
			'https://api.stripe.com/v1/checkout/sessions/' . rawurlencode( $session_id ),
			array(
				'timeout' => 30,
				'headers' => array( 'Authorization' => 'Bearer ' . self::wpmajesty_secret_key() ),
			)
		);
		if ( is_wp_error( $response ) ) {
			return null;
		}
		return json_decode( wp_remote_retrieve_body( $response ), true );
	}
}
