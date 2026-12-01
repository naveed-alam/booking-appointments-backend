<?php
class WPMAJESTY_Offline_Gateway {

	public static function create($booking_id, $amount, $user_id ) {
		return [
			'status' => 'pending'
		];
	}
}