<?php
namespace WPB_BOOKING;
// retired code
defined( 'ABSPATH' ) || exit;
class WPB_Auth {
    public static function init() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_nonce' ) );
    }
    public static function register_nonce() {
        register_rest_route( 'wpb/v1', '/nonce', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_nonce' ),
            'permission_callback' => '__return_true',
        ) );
    }
    public static function get_nonce() {
        return array('nonce' => wp_create_nonce( 'wp_rest' ));
    }
    public static function can_access( $request ) {
        // Get nonce from headers
        $nonce = $request->get_header('X-WP-Nonce');
        if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
            return false;
        }
        return '__return_true';
    }
}