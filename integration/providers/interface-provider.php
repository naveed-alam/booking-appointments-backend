<?php
if (!defined('ABSPATH')) exit;

interface MeetingProvider {
    public function connect_url();
//     public function handle_callback($code);
    public function create_meeting($data);
    public function is_connected();
}