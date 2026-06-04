<?php
namespace WPB_BOOKING;
if (!defined('ABSPATH')) exit;

interface MeetingProvider {
    public function connect_url();
    public function create_meeting($data);
    public function is_connected();
}