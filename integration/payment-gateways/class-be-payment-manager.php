<?php
class BE_Payment_Manager {
	public static function payments($method) {
		switch ($method) {
			case 'stripe':
				return new BE_Stripe_Gateway();
			case 'paypal':
				return new BE_Paypal_Gateway();
			case 'offline':
				return new BE_Offline_Gateway();
		}
		return false;
	}
}