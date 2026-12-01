<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if( !class_exists( 'WPMAJESTY_Booking_Post_Types' ) ) {
 	class WPMAJESTY_Booking_Post_Types {
 		public function __construct() {
            add_action( 'init', array( __CLASS__, 'wpmajesty_register_post_types' ) );
            add_action( 'add_meta_boxes', array( __CLASS__, 'wpmajesty_booking_meta_box') );
            
            
            add_filter('manage_wpmajesty_form_posts_columns', array('WPMAJESTY_Booking_Create_Forms', 'wpmajesty_booking_column'), 10, 1);
            add_filter('manage_wpmajesty_form_posts_custom_column', array('WPMAJESTY_Booking_Create_Forms', 'wpmajesty_booking_column_data'), 10, 2);
            
            add_filter( 'manage_wpmajesty_providers_posts_columns', array('WPMAJESTY_Booking_Providers_Backend', 'wpmajesty_providers_column'), 10, 1);
            add_filter( 'manage_wpmajesty_providers_posts_custom_column', array('WPMAJESTY_Booking_Providers_Backend', 'wpmajesty_providers_column_data'), 10, 2);
            
            add_filter( 'manage_wpmajesty_services_posts_columns', array('WPMAJESTY_Booking_Services_Backend', 'wpmajesty_services_column'), 10, 1);
            add_filter( 'manage_wpmajesty_services_posts_custom_column', array('WPMAJESTY_Booking_Services_Backend', 'wpmajesty_services_column_data'), 10, 2);
            
            add_action( 'save_post_wpmajesty_form', array('WPMAJESTY_Booking_Create_Forms', 'wpmajesty_fields_save_data'));
            add_action( 'save_post_wpmajesty_providers', array( 'WPMAJESTY_Booking_Providers_Backend', 'wpmajesty_providers_save_rules' ) );
            add_action( 'save_post_wpmajesty_services', array( 'WPMAJESTY_Booking_Services_Backend', 'wpmajesty_services_save_rules' ) );
			
			add_action( 'trashed_post', array( 'WPMAJESTY_Booking_Services_Backend', 'wpmajesty_service_trashed' ), 10, 1 );
			add_filter( 'post_row_actions', array( 'WPMAJESTY_Booking_Services_Backend', 'wpmajesty_service_quick_action_link' ), 10, 2 );
			
			add_action( 'trashed_post', array( 'WPMAJESTY_Booking_Providers_Backend', 'wpmajesty_providers_trashed' ), 10, 1 );
			add_filter( 'post_row_actions', array( 'WPMAJESTY_Booking_Providers_Backend', 'wpmajesty_providers_quick_action_link' ), 10, 2 );
        }
 		public static function wpmajesty_register_post_types() {
            $labels = array(
                'name'               => esc_html_x( 'Services', 'Custom post type name', 'booking-and-appointment'),
                'singular_name'      => esc_html_x( 'Services', 'Custom post type name', 'booking-and-appointment'),
				'add_new_item'       => esc_html__( 'Add New Service', 'booking-and-appointment'),
				'new_item'           => esc_html__( 'New Service', 'booking-and-appointment'),
                'view_item'          => esc_html__( 'View Service', 'booking-and-appointment'),
				'view_items'         => esc_html__( 'View Services', 'booking-and-appointment'),
                'all_items'          => esc_html__( 'Services', 'booking-and-appointment'),
                'search_item'        => esc_html__( 'Search Service', 'booking-and-appointment'),
                'edit_item'          => esc_html__( 'Edit Service', 'booking-and-appointment'),
                'update_item'        => esc_html__( 'Update Service', 'booking-and-appointment'),
                'not_found'          => esc_html__( 'Service Not Found', 'booking-and-appointment'),
                'not_found_in_trash' => esc_html__( 'Service not Found in Trash', 'booking-and-appointment' )
            );
            $args = array(
                'labels'             => $labels,
                'description'        => esc_html__( 'Description.', 'booking-and-appointment' ),
                'public'             => true,
				'show_in_rest'       => true,
                'publicly_queryable' => true,
				'has_archive' => true,
				'rewrite' => ['slug' => 'services'],
                'show_ui'            => true,
                'show_in_menu'       => 'wpmajesty-booking-calender',
                'query_var'          => true,
                'map_meta_cap'       => true,
                'has_archive'        => true,
                'hierarchical'       => false,
                'menu_position'      => null,
                'supports'           => array( 'title', 'excerpt', 'thumbnail'),
            );
            register_post_type( 'wpmajesty_services', $args);
            $labels = array(
                'name'               => esc_html_x( 'Providers', 'Custom post type name', 'booking-and-appointment'),
                'singular_name'      => esc_html_x( 'Providers', 'Custom post type name', 'booking-and-appointment'),
				'menu_name'          => esc_html_x( 'Providers', 'Custom post type name', 'booking-and-appointment'),
				'add_new_item'       => esc_html__( 'Add New Provider', 'booking-and-appointment'),
				'new_item'           => esc_html__( 'New Provider', 'booking-and-appointment'),
                'view_item'          => esc_html__( 'View Provider', 'booking-and-appointment'),
                'all_items'          => esc_html__( 'Providers', 'booking-and-appointment'),
                'search_item'        => esc_html__( 'Search Provider', 'booking-and-appointment'),
                'edit_item'          => esc_html__( 'Edit Provider', 'booking-and-appointment'),
                'update_item'        => esc_html__( 'Update Provider', 'booking-and-appointment'),
                'not_found'          => esc_html__( 'Provider Not Found', 'booking-and-appointment'),
                'not_found_in_trash' => esc_html__( 'Provider not Found in Trash', 'booking-and-appointment' )
            );
            $args = array(
                'labels'             => $labels,
                'description'        => esc_html__( 'Description.', 'booking-and-appointment' ),
                'public'             => true,
                'publicly_queryable' => false,
// 				 'capability_type' => ['wpmajesty_provider', 'wpmajesty_providers'],//remove if useless for providers role users
                'show_ui'            => true,
                'show_in_menu'       => 'wpmajesty-booking-calender',
				'show_in_rest'		 => true,
                'query_var'          => true,
                'map_meta_cap'       => true,
                'has_archive'        => true,
                'hierarchical'       => false,
                'menu_position'      => null,
				'menu_icon'          => 'dashicons-calendar-alt',
                'supports'           => array('title'),
            );
			$user = wp_get_current_user();
			if ( in_array('wpmajesty_provider', $user->roles) ) {
				$args['capability_type'] = array('wpmajesty_providers', 'wpmajesty_providerss');
				$args['show_in_menu']    = true;
			}
            register_post_type( 'wpmajesty_providers', $args);
            $labels = array(
                'name'               => esc_html_x('Booking Form', 'Custom post type name', 'booking-and-appointment'),
                'singular_name'      => esc_html_x('Booking Form', 'Custom post type name', 'booking-and-appointment'),
                'add_new'            => esc_html__('Add Booking Form', 'booking-and-appointment'),
				'add_new_item'       => esc_html__('Add New Booking Form', 'booking-and-appointment'),
				'new_item'           => esc_html__('New Booking Form', 'booking-and-appointment'),
                'view_item'          => esc_html__('View Booking Form', 'booking-and-appointment'),
                'all_items'          => esc_html__('Booking Forms', 'booking-and-appointment'),
                'search_item'        => esc_html__('Search Booking Form', 'booking-and-appointment'),
                'edit_item'          => esc_html__('Edit Booking Form', 'booking-and-appointment'),
                'update_item'        => esc_html__('Update Booking Form', 'booking-and-appointment'),
                'not_found'          => esc_html__('Booking Form Not Found', 'booking-and-appointment'),
                'not_found_in_trash' => esc_html__('Booking Form not Found in Trash', 'booking-and-appointment')
            );
            $args = array(
                'labels'             => $labels,
                'description'        => esc_html__('Description.', 'booking-and-appointment'),
                'public'             => true,
                'publicly_queryable' => false,
                'show_ui'            => true,
                'show_in_menu'       => 'wpmajesty-booking-calender',
				'show_in_rest'       => true,
                'query_var'          => true,
                'capability_type'    => 'post',
                'map_meta_cap'       => true,
                'has_archive'        => true,
                'hierarchical'       => false,
                'menu_position'      => null,
                'supports'           => array('title'),
            );
            register_post_type('wpmajesty_form', $args);
        }
        public static function wpmajesty_booking_meta_box() {
            add_meta_box( 'wpmajesty_form_fields_key', esc_html__('General Fields', 'booking-and-appointment'), array('WPMAJESTY_Booking_Create_Forms', 'wpmajesty_general_fields'), 'wpmajesty_form', 'normal');
			add_meta_box( 'wpmajesty_dragged_fields_key', esc_html__('Drag here', 'booking-and-appointment'), array('WPMAJESTY_Booking_Create_Forms', 'wpmajesty_show_box_data'), 'wpmajesty_form', 'normal');
			add_meta_box( 'wpmajesty_shotrtcode', esc_html__('Shortcode', 'booking-and-appointment'), array('WPMAJESTY_Booking_Create_Forms', 'wpmajesty_shotrcode'), 'wpmajesty_form', 'side');
			add_meta_box( 'be-providers-key', esc_html__('Providers', 'booking-and-appointment'), array('WPMAJESTY_Booking_Providers_Backend', 'wpmajesty_booking_providers_fields'), 'wpmajesty_providers', 'normal', 'high' );
			add_meta_box( 'be-services-key', esc_html__('Services', 'booking-and-appointment'), array('WPMAJESTY_Booking_Services_Backend', 'wpmajesty_booking_service_fields'), 'wpmajesty_services', 'normal', 'high' );
        }
 	}
 	new WPMAJESTY_Booking_Post_Types();
}