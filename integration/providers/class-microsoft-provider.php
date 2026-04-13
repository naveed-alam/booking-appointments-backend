<?php
class MicrosoftProvider implements MeetingProvider {
    public function connect_url() { return ''; }
    public function handle_callback($code) {}
    public function create_meeting($data) { return false; }
    public function is_connected() { return false; }
}