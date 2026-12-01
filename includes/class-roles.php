<?php
namespace WPMAJESTY_BOOKING;

defined('ABSPATH') || exit;
if ( !defined( 'ABSPATH' ) ) {
    exit;
}
if ( !class_exists('WPMAJESTY_Roles') ) {
    class WPMAJESTY_Roles {
        public static function add_booking_provider_role() {
            add_role('wpmajesty_provider', __('Provider', 'booking-and-appointment'));
    
            // Get the role object
            $role = get_role('wpmajesty_provider');
    
            if (!$role) return;
            // ---- Providers capabilities ----
            $role->add_cap('read');
            $role->add_cap('read_wpmajesty_providers');
            $role->add_cap('read_private_wpmajesty_providers');
            $role->add_cap('edit_wpmajesty_providers');
            $role->add_cap('edit_others_wpmajesty_providers');
            $role->add_cap('edit_published_wpmajesty_providers');
            $role->add_cap('publish_wpmajesty_providers');
            $role->add_cap('delete_wpmajesty_providers');
            $role->add_cap('delete_others_wpmajesty_providers');
            $role->add_cap('delete_private_wpmajesty_providers');
            $role->add_cap('delete_published_wpmajesty_providers');
    
            // ---- Appointments capabilities ----
            $role->add_cap('read_wpmajesty_appointments');
            $role->add_cap('read_private_wpmajesty_appointments');
            $role->add_cap('edit_wpmajesty_appointments');
            $role->add_cap('edit_others_wpmajesty_appointments');
            $role->add_cap('edit_published_wpmajesty_appointments');
            $role->add_cap('publish_wpmajesty_appointments');
            $role->add_cap('delete_wpmajesty_appointments');
            $role->add_cap('delete_others_wpmajesty_appointments');
            $role->add_cap('delete_private_wpmajesty_appointments');
            $role->add_cap('delete_published_wpmajesty_appointments');
			
			$role->add_cap('read');
			$role->add_cap('edit_posts');
			$role->add_cap('publish_posts');
			$role->add_cap('read_private_posts');
			$role->add_cap('manage_options');
        }
    }
}