<?php
defined( 'ABSPATH' ) || exit;
class WPMAJESTY_Cron {
	public function __construct() {
        add_action('plugins_loaded', array(__CLASS__, 'wpmajesty_init_cron'));
    }
	public static function wpmajesty_init_cron() {
		self::init();
	}
    public static function init() {
        add_filter( 'cron_schedules', array( __CLASS__, 'add_schedule' ) );
// 		if ( get_option( 'client_appointment_reminder_email_enable' ) === 'yes' ) {
			add_action( 'wpmajesty_send_reminder_emails', array( __CLASS__, 'process_reminders' ) );
			add_action( 'init', array( __CLASS__, 'ensure_scheduled' ) );
// 		}
    }
    // 🔥 Add 10 min interval
    public static function add_schedule($schedules) {
        $schedules['wpmajesty_every_10_minutes'] = array(
            'interval' => 600,
            'display'  => 'Every 10 Minutes'
        );
        return $schedules;
    }
    // 🔥 On Plugin Activate
    public static function activate() {
		if (!wp_next_scheduled('wpmajesty_send_reminder_emails')) {
			wp_schedule_event(time() + 60, 'wpmajesty_every_10_minutes', 'wpmajesty_send_reminder_emails');
		}
	}
    // 🔥 On Deactivate
    public static function deactivate() {
        wp_clear_scheduled_hook('wpmajesty_send_reminder_emails');
    }
    /**
     * WP-Cron only fires when somebody visits the site, and a missed schedule is not re-created by itself.
     * This puts the schedule back if it ever disappears ( e.g. a cron plugin cleared it ).
     */
    public static function ensure_scheduled() {
        if ( ! wp_next_scheduled( 'wpmajesty_send_reminder_emails' ) ) {
            self::activate();
        }
    }
    /**
     * Reminder emails: one about 24 hours and one about 1 hour before the appointment starts.
     *  - only appointments whose status is Confirmed or Processing ( paid online ) get reminders;
     *  - 24 h reminder is sent when the start is between 20 and 24 hours away,
     *    1 h reminder when it is between 15 and 60 minutes away. The window is wider than the 10 minute schedule
     *    so a late WP-Cron run ( low traffic site ) still sends it;
     *  - each reminder is marked as sent BEFORE sending, so two overlapping cron runs cannot send it twice;
     *    if wp_mail fails the mark is removed and the next run tries again while the window is open;
     *  - rescheduling an appointment clears the marks.
     */
    public static function process_reminders() {
        global $wpdb;
        $settings = get_option( 'wpmajesty_all_email_settings' );
        if ( empty( $settings['client_appointment_reminder_email_enable'] ) ) {
            return; // reminders are off: do nothing, and do not mark anything as sent.
        }
        $appointments = "{$wpdb->prefix}wpmajesty_appointments";
        $meta_table   = "{$wpdb->prefix}wpmajesty_appointments_meta";
        $ids = $wpdb->get_col( "SELECT a.ID FROM {$appointments} a INNER JOIN {$meta_table} s ON s.ID = a.ID AND s.meta_key = 'appointment_status' WHERE s.meta_value IN ('confirmed','processing')" );
        $ids = array_map( 'intval', (array) $ids );
        if ( empty( $ids ) ) {
            return;
        }
        $placeholders = implode( ',', array_fill( 0, count( $ids ), '%d' ) );
        $rows = $wpdb->get_results( $wpdb->prepare(
            "SELECT ID, meta_key, meta_value FROM {$meta_table} WHERE meta_key IN ('wpmajesty_appointment_data','wpmajesty_reminder_24_sent','wpmajesty_reminder_1_sent') AND ID IN ({$placeholders})",
            ...$ids
        ) );
        $by_id = array();
        foreach ( (array) $rows as $row ) {
            $by_id[ (int) $row->ID ][ $row->meta_key ] = $row->meta_value;
        }
        $now = time();
        foreach ( $ids as $id ) {
            $meta = $by_id[ $id ] ?? array();
            $data = json_decode( $meta['wpmajesty_appointment_data'] ?? '', true );
            $start = wpmajesty_appointment_timestamp( $data );
            if ( ! $start ) {
                continue;
            }
            $diff = $start - $now;
            if ( $diff <= 86400 && $diff > 72000 && empty( $meta['wpmajesty_reminder_24_sent'] ) ) {
                self::send_reminder( $id, 'wpmajesty_reminder_24_sent' );
            } elseif ( $diff <= 3600 && $diff > 900 && empty( $meta['wpmajesty_reminder_1_sent'] ) ) {
                self::send_reminder( $id, 'wpmajesty_reminder_1_sent' );
            }
        }
    }
    private static function send_reminder( $appointment_id, $flag ) {
        wpmajesty_update_meta( $appointment_id, $flag, 1 ); // claim first.
        if ( ! wpmajesty_appointment_notifications( 'reminder', $appointment_id ) ) {
            wpmajesty_update_meta( $appointment_id, $flag, '' ); // not sent: let the next run retry.
        }
    }
}
new WPMAJESTY_Cron();
