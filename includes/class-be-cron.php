<?php
defined( 'ABSPATH' ) || exit;
class BE_Cron {
	public function __construct() {
        add_action('plugins_loaded', array(__CLASS__, 'be_init_cron'));
    }
	public static function be_init_cron() {
		self::init();
	}
    public static function init() {
        add_filter( 'cron_schedules', array( __CLASS__, 'add_schedule' ) );
// 		if ( get_option( 'client_appointment_reminder_email_enable' ) === 'yes' ) {
			add_action( 'be_send_reminder_emails', array( __CLASS__, 'process_reminders' ) );
// 		}
    }
    // 🔥 Add 10 min interval
    public static function add_schedule($schedules) {
        $schedules['every_10_minutes'] = array(
            'interval' => 600,
            'display'  => 'Every 10 Minutes'
        );
        return $schedules;
    }
    // 🔥 On Plugin Activate
    public static function activate() {
		if (!wp_next_scheduled('be_send_reminder_emails')) {
			wp_schedule_event(time() + 60, 'every_10_minutes', 'be_send_reminder_emails');
		}
	}
    // 🔥 On Deactivate
    public static function deactivate() {
        wp_clear_scheduled_hook('be_send_reminder_emails');
    }
    // 🔥 Main Cron Logic
    public static function process_reminders() {
        global $wpdb;
        $appointments = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}appointments WHERE status = 'confirmed'");
        foreach ($appointments as $appt) {
			$meta = be_appointment_meta_query($appt->ID);

			$service_id       = $meta['be_appointment_service_id'] ?? '';
			$service_type = get_post_meta( $service_id, 'be_services_appointment_time_types', true );
			$appointment_date = $meta['be_appointment_booking_date'] ?? '';
			if ( $service_type === 'date' ) {
				$appt_dt = new DateTime( $appointment_date );
				$appointment_time = strtotime( $appointment_date );
        		$diff = $appointment_time - current_time('timestamp');
			} else {
				$from     = $meta['timezone_converted_from_time'] ?? '';
				$timezone = $meta['be_appointment_booking_timezone'] ?? '';
				if (empty($from) || empty($timezone)) {
					continue;
				}
				$appt_dt = new DateTime($appointment_date . ' ' . $from, new DateTimeZone($timezone));
				$appointment_time = $appt_dt->getTimestamp();
				$now_dt = new DateTime('now', new DateTimeZone($timezone));
				$current_time = $now_dt->getTimestamp();
				$diff = $appointment_time - $current_time;
			}
			
            // 🔥 24 hour reminder
            if ($diff <= 86400 && $diff > 82800) {
				if ( empty( $meta['be_reminder_24_sent'] ) ) {
					be_appointment_notifications('reminder', $appt->ID);
					be_update_meta( "{$wpdb->prefix}appointments_meta", $appt->ID, 'be_reminder_24_sent', 1 );
				}
            }
            // 🔥 1 hour reminder
            if ($diff <= 3600 && $diff > 3300) {
				if ( empty( $meta['be_reminder_1_sent'] ) ) {
                    be_appointment_notifications('reminder', $appt->ID);
					be_update_meta( "{$wpdb->prefix}appointments_meta", $appt->ID, 'be_reminder_1_sent', 1 );
                }
            }
        }
    }
}
new BE_Cron();