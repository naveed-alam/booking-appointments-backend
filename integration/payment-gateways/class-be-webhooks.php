<?php
class BE_Webhooks {

	public static function stripe() {

		$payload = @file_get_contents("php://input");
		$event = json_decode($payload, true);

		if ($event['type'] === 'payment_intent.succeeded') {

			$booking_id = $event['data']['object']['metadata']['booking_id'];

			BE_Payment_Manager::update_payment_status($booking_id, 'paid', $event['data']['object']['id']);
		}
	}

	public static function paypal() {

		// capture logic after return URL hit
	}
}