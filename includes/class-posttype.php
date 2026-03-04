<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if( !class_exists( 'BE_Booking_Post_Types' ) ) {
 	class BE_Booking_Post_Types {
 		public function __construct() {
            add_action( 'init', array( __CLASS__, 'wpb_register_post_types' ) );
            add_action( 'add_meta_boxes', array( __CLASS__, 'be_booking_meta_box') );
            
            add_filter( 'manage_be_appointments_posts_columns', array('BE_Booking_Appointments_Backend', 'be_appointments_column'), 10, 1);
            add_filter( 'manage_be_appointments_posts_custom_column', array('BE_Booking_Appointments_Backend', 'be_appointments_column_data'), 10, 2);
            
            add_filter('manage_wpb-booking-form_posts_columns', array('Booking_Create_Forms', 'wpb_booking_column'), 10, 1);
            add_filter('manage_wpb-booking-form_posts_custom_column', array('Booking_Create_Forms', 'wpb_booking_column_data'), 10, 2);
            
            add_filter( 'manage_be_providers_posts_columns', array('BE_Booking_Providers_Backend', 'be_providers_column'), 10, 1);
            add_filter( 'manage_be_providers_posts_custom_column', array('BE_Booking_Providers_Backend', 'be_providers_column_data'), 10, 2);
            
            add_filter( 'manage_be_services_posts_columns', array('BE_Booking_Services_Backend', 'be_services_column'), 10, 1);
            add_filter( 'manage_be_services_posts_custom_column', array('BE_Booking_Services_Backend', 'be_services_column_data'), 10, 2);
            
            add_action( 'save_post_be_appointments', array( 'BE_Booking_Appointments_Backend', 'be_appointments_save_rules' ) );
            add_action('save_post_wpb-booking-form', array('Booking_Create_Forms', 'wpb_fields_save_data'));
            add_action( 'save_post_be_providers', array( 'BE_Booking_Providers_Backend', 'be_providers_save_rules' ) );
            add_action( 'save_post_be_services', array( 'BE_Booking_Services_Backend', 'be_services_save_rules' ) );
        }
 		public static function wpb_register_post_types() {
            $labels = array(
                'name'               => esc_html_x( 'Services', 'Custom post type name', 'book-easy'),
                'singular_name'      => esc_html_x( 'Services', 'Custom post type name', 'book-easy'),
				'add_new_item'       => esc_html__( 'Add New Service', 'book-easy'),
				'new_item'           => esc_html__( 'New Service', 'book-easy'),
                'view_item'          => esc_html__( 'View Service', 'book-easy'),
                'all_items'          => esc_html__( 'Services', 'book-easy'),
                'search_item'        => esc_html__( 'Search Service', 'book-easy'),
                'edit_item'          => esc_html__( 'Edit Service', 'book-easy'),
                'update_item'        => esc_html__( 'Update Service', 'book-easy'),
                'not_found'          => esc_html__( 'Service Not Found', 'book-easy'),
                'not_found_in_trash' => esc_html__( 'Service not Found in Trash', 'book-easy' )
            );
            $args = array(
                'labels'             => $labels,
                'description'        => esc_html__( 'Description.', 'book-easy' ),
                'public'             => true,
				'show_in_rest' => true,
                'publicly_queryable' => false,
                'show_ui'            => true,
                'show_in_menu'       => 'be-booking-calender',
                'query_var'          => true,
                'map_meta_cap'       => true,
                'has_archive'        => true,
                'hierarchical'       => false,
                'menu_position'      => null,
                'supports'           => array('title'),
            );
            register_post_type( 'be_services', $args);
            $labels = array(
                'name'               => esc_html_x( 'Providers', 'Custom post type name', 'book-easy'),
                'singular_name'      => esc_html_x( 'Providers', 'Custom post type name', 'book-easy'),
				'menu_name'      => esc_html_x( 'Providers', 'Custom post type name', 'book-easy'),
				'add_new_item'       => esc_html__( 'Add New Provider', 'book-easy'),
				'new_item'           => esc_html__( 'New Provider', 'book-easy'),
                'view_item'          => esc_html__( 'View Provider', 'book-easy'),
                'all_items'          => esc_html__( 'Providers', 'book-easy'),
                'search_item'        => esc_html__( 'Search Provider', 'book-easy'),
                'edit_item'          => esc_html__( 'Edit Provider', 'book-easy'),
                'update_item'        => esc_html__( 'Update Provider', 'book-easy'),
                'not_found'          => esc_html__( 'Provider Not Found', 'book-easy'),
                'not_found_in_trash' => esc_html__( 'Provider not Found in Trash', 'book-easy' )
            );
            $args = array(
                'labels'             => $labels,
                'description'        => esc_html__( 'Description.', 'book-easy' ),
                'public'             => true,
                'publicly_queryable' => false,
                'show_ui'            => true,
                'show_in_menu'       => 'be-booking-calender',
				'show_in_rest'		 => true,
                'query_var'          => true,
                'map_meta_cap'       => true,
                'has_archive'        => true,
                'hierarchical'       => false,
                'menu_position'      => null,
				'menu_icon' => 'dashicons-calendar-alt',
                'supports'           => array('title'),
            );
            register_post_type( 'be_providers', $args);
            $labels = array(
                'name'               => esc_html_x( 'Appointments', 'Custom post type name', 'book-easy'),
                'singular_name'      => esc_html_x( 'Appointments', 'Custom post type name', 'book-easy'),
				'add_new_item'       => esc_html__( 'Add New Appointment', 'book-easy'),
				'new_item'           => esc_html__( 'New Appointment', 'book-easy'),
                'view_item'          => esc_html__( 'View Appointment', 'book-easy'),
                'all_items'          => esc_html__( 'Appointments', 'book-easy'),
                'search_item'        => esc_html__( 'Search Appointment', 'book-easy'),
                'edit_item'          => esc_html__( 'Edit Appointment', 'book-easy'),
                'update_item'        => esc_html__( 'Update Appointment', 'book-easy'),
                'not_found'          => esc_html__( 'Appointment Not Found', 'book-easy'),
                'not_found_in_trash' => esc_html__( 'Appointment not Found in Trash', 'book-easy' )
            );
            $args = array(
                'labels'             => $labels,
                'description'        => esc_html__( 'Description.', 'book-easy' ),
                'public'             => true,
                'publicly_queryable' => false,
                'show_ui'            => true,
                'show_in_menu'       => 'be-booking-calender',
				'show_in_rest'		 => true,
                'query_var'          => true,
                'map_meta_cap'       => true,
                'has_archive'        => true,
                'hierarchical'       => false,
                'menu_position'      => null,
// 				'capabilities' 		=> array('create_posts' =>  false),
                'supports' => array('title'),
            );
			 $user = wp_get_current_user();
			if ( in_array('booking-provider', $user->roles) ) {
				$args2['capability_type'] = array('be_providers', 'be_providerss');
				$args3['capability_type'] = array('be_appointments', 'be_appointmentss');
				$args2['show_in_menu'] = true;
				$args3['show_in_menu'] = true;
			}
            register_post_type( 'be_appointments', $args);
            $labels = array(
                'name'               => esc_html_x('Booking Form', 'Custom post type name', 'book-easy'),
                'singular_name'      => esc_html_x('Booking Form', 'Custom post type name', 'book-easy'),
                'add_new'            => esc_html__('Add Booking Form', 'book-easy'),
				'add_new_item'       => esc_html__('Add New Booking Form', 'book-easy'),
				'new_item'           => esc_html__('New Booking Form', 'book-easy'),
                'view_item'          => esc_html__('View Booking Form', 'book-easy'),
                'all_items'          => esc_html__('Booking Forms', 'book-easy'),
                'search_item'        => esc_html__('Search Booking Form', 'book-easy'),
                'edit_item'          => esc_html__('Edit Booking Form', 'book-easy'),
                'update_item'        => esc_html__('Update Booking Form', 'book-easy'),
                'not_found'          => esc_html__('Booking Form Not Found', 'book-easy'),
                'not_found_in_trash' => esc_html__('Booking Form not Found in Trash', 'book-easy')
            );
            $args = array(
                'labels'             => $labels,
                'description'        => esc_html__('Description.', 'book-easy'),
                'public'             => true,
                'publicly_queryable' => false,
                'show_ui'            => true,
                'show_in_menu'       => 'be-booking-calender',
				'show_in_rest' => true,
                'query_var'          => true,
                'capability_type'    => 'post',
                'map_meta_cap'       => true,
                'has_archive'        => true,
                'hierarchical'       => false,
                'menu_position'      => null,
                'supports'           => array('title'),
            );
            register_post_type('wpb-booking-form', $args);
        }
        public static function be_booking_meta_box() {
            add_meta_box( 'be-providers-key', esc_html__('Providers', 'book-easy'), array('BE_Booking_Appointments_Backend', 'be_booking_appointments_fields'), 'be_appointments', 'normal', 'high' );
            add_meta_box('wpb_form_fields_key', esc_html__('General Fields', 'book-easy'), array('Booking_Create_Forms', 'wpb_general_fields'), 'wpb-booking-form', 'normal');
			add_meta_box('wpb_dragged_fields_key', esc_html__('Drag here', 'book-easy'), array('Booking_Create_Forms', 'wpb_show_box_data'), 'wpb-booking-form', 'normal');
			add_meta_box( 'be-providers-key', esc_html__('Providers', 'book-easy'), array('BE_Booking_Providers_Backend', 'be_booking_providers_fields'), 'be_providers', 'normal', 'high' );
			add_meta_box( 'be-services-key', esc_html__('Services', 'book-easy'), array('BE_Booking_Services_Backend', 'be_booking_service_fields'), 'be_services', 'normal', 'high' );
        }
 	}
 	new BE_Booking_Post_Types();
}