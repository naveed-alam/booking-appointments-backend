<?php
class WPMAJESTY_Payment_Manager {
	public static function payments($method) {
		switch ($method) {
			case 'stripe':
				return new WPMAJESTY_Stripe_Gateway();
			case 'paypal':
				return new WPMAJESTY_Paypal_Gateway();
			case 'offline':
				return new WPMAJESTY_Offline_Gateway();
		}
		return false;
	}
}