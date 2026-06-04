<?php
namespace WPB_BOOKING;
if (!defined('ABSPATH')) exit;

// class MeetingManager {
//     public static function get_provider($type) {
//         switch ($type) {
//             case 'google':
//                 return new GoogleProvider();
//             case 'zoom':
//                 return new ZoomProvider();
//             case 'microsoft':
//                 return new MicrosoftProvider();
//             default:
//                 return false;
//         }
//     }
//     public static function create_meeting($type, $data) {
//         $provider = self::get_provider($type);
//         if (!$provider) return false;

//         return $provider->create_meeting($data);
//     }
// }
// new MeetingManager();
class MeetingManager {

    private static $providers = [];
    // Register providers dynamically
    public static function register($type, $class) {
        if (class_exists($class)) {
            self::$providers[$type] = $class;
        }
    }
    // Get provider instance
    public static function get_provider($type) {
        if (!isset(self::$providers[$type])) {
            return false;
        }
        $class = self::$providers[$type];
        return new $class();
    }
    // Create meeting
    public static function create_meeting($type, $data) {
        $provider = self::get_provider($type);
        if (!$provider) {
            return false;
        }
        return $provider->create_meeting($data);
    }
}