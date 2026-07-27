<?php
namespace WPB_BOOKING;

defined('ABSPATH') || exit;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( !class_exists('WPB_Roles') ) {
    class WPB_Roles {
        public static function add_booking_provider_role() {
            add_role('booking-provider', __('Provider', 'book-easy'));
    
            // Get the role object
            $role = get_role('booking-provider');
    
            if (!$role) return;
            // ---- Providers capabilities ----
            $role->add_cap('read');
            $role->add_cap('read_be_providers');
            $role->add_cap('read_private_be_providers');
            $role->add_cap('edit_be_providers');
            $role->add_cap('edit_others_be_providers');
            $role->add_cap('edit_published_be_providers');
            $role->add_cap('publish_be_providers');
            $role->add_cap('delete_be_providers');
            $role->add_cap('delete_others_be_providers');
            $role->add_cap('delete_private_be_providers');
            $role->add_cap('delete_published_be_providers');
    
            // ---- Appointments capabilities ----
            $role->add_cap('read_be_appointments');
            $role->add_cap('read_private_be_appointments');
            $role->add_cap('edit_be_appointments');
            $role->add_cap('edit_others_be_appointments');
            $role->add_cap('edit_published_be_appointments');
            $role->add_cap('publish_be_appointments');
            $role->add_cap('delete_be_appointments');
            $role->add_cap('delete_others_be_appointments');
            $role->add_cap('delete_private_be_appointments');
            $role->add_cap('delete_published_be_appointments');
			
			$role->add_cap('read');
			$role->add_cap('edit_posts');
			$role->add_cap('publish_posts');
			$role->add_cap('read_private_posts');
			$role->add_cap('manage_options');
        }
    }
}