<?php
if (!defined('ABSPATH')) exit;

interface WPMAJESTY_Meeting_Provider {
    public function connect_url();
    public function create_meeting($data);
    public function is_connected();
}
interface WPMAJESTY_Payment_Gateway_Interface {
	public function create_payment($amount);
	public function capture_payment($order_id);
}