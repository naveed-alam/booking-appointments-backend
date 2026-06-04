<?php
if (!defined('ABSPATH')) exit;

interface MeetingProvider {
    public function connect_url();
    public function create_meeting($data);
    public function is_connected();
}
interface BE_Payment_Gateway_Interface {
	public function create_payment($amount);
	public function capture_payment($order_id);
}