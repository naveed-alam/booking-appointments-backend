<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit();
}
if ( !class_exists('WP_List_Table') ) {
    require_once( ABSPATH . 'wp-admin/includes/class-wp-list-table.php' );
}
class WPMAJESTY_Appointments extends WP_List_Table {
    public function __construct() {
        parent::__construct( array(
            'singular' => esc_html__( 'Appointment', 'booking-and-appointment' ),
            'plural'   => esc_html__( 'Appointments', 'booking-and-appointment' ),
            'ajax'     => false
        ) );
    }
    public function extra_tablenav( $which ) {
        if ( $which === 'top' ) {
			printf( '<div class="be-appointments-top"><h1 class="wp-heading-inline">%s</h1><a href="#" class="page-title-action">%s</a></div>', esc_html__( 'Appointments', 'booking-and-appointment' ), esc_html__( 'Add New', 'booking-and-appointment' ) );
			?>
			<div class="" style="float:left">
				<select class="be-bulk-actions" name="wpmajesty_bulk_actions">
					<option value=""><?php esc_html_e( 'Bulk Actions', 'booking-and-appointment' ); ?></option>
					<option value="bulk-delete"><?php esc_html_e( 'Delete', 'booking-and-appointment' ); ?></option>
				</select>
				<button type="submit" class="button"><?php esc_html_e( 'Apply', 'booking-and-appointment' ); ?></button>
			</div>
			<?php
            printf( '<div style="float:right;"><input type="text" name="be-search" /><button type="submit" class="button">%s</button></div>', esc_html__( 'Search', 'booking-and-appointment' ) );
        }
    }
    public function no_items() {
        esc_html_e( 'No appointment avaliable.', 'booking-and-appointment' );
    }
    /**
     * Meta of a row, read once per request. The status, type and provider columns each ran the same query for every row.
     */
    private $row_meta_cache = array();
    private function row_meta( $appointment_id ) {
        if ( ! isset( $this->row_meta_cache[ $appointment_id ] ) ) {
            $this->row_meta_cache[ $appointment_id ] = wpmajesty_appointment_meta_query( $appointment_id );
        }
        return $this->row_meta_cache[ $appointment_id ];
    }
    public function column_default( $item, $column_name ) {
        return $item[$column_name];
    }
    public function column_name( $item ) {
		$id = $item['ID'] ?? '';
        return sprintf('%s<br /><span class="trash be-delete-row" style="color:#b32d2e; cursor:pointer;" data-appointment_id="%s">%s</span> | 
		<span class="be-edit-row" style="color:#2271b1; cursor:pointer;" data-appointment_id="%s"><a href="%s">%s</a></span>
        ', esc_html( $item['name'] ?? '' ), $id, esc_html__( 'Delete', 'booking-and-appointment' ), $id, admin_url("/admin.php?page=wpmajesty-appointments&appointment={$id}&action=edit"), esc_html__( 'Edit', 'booking-and-appointment' ) );
    }
    public function column_email( $item ) {
        return esc_html( $item['email'] ?? '' );
    }
	public function column_status( $item ) {
		$meta             = $this->row_meta( $item['ID'] );
		$appointment_status = $meta['appointment_status'] ?? '';
        return sprintf( '<span class="be-status">%s</span>', esc_html( $appointment_status ?? '' ) );
    }
    public function column_date( $item ) {
        return $item['appointment_date'] ?? '';
    }
	public function column_type( $item ) {
		$meta             = $this->row_meta( $item['ID'] );
		$appointment_data = $meta['wpmajesty_appointment_data'] ?? array();
		$appointment_week = $appointment_data['booking_week'] ?? '';
		$service_id       = $appointment_data['service_id'] ?? '';
		$type             = get_post_meta($service_id, 'wpmajesty_services_appointment_time_types', true);
		$max_booking      = '';
		if ( $type === 'custom' ) {
			$slots = get_post_meta($service_id, 'wpmajesty_service_weeks_timing', true);
			$custom_time_slot_rows = ! empty( $slots[ $appointment_week ] ) ? $slots[ $appointment_week ] : array();// for custom slots, get specific week rows.
			$from_time = $appointment_data['slot_from_time'] ?? '';
			if ( ! empty( $custom_time_slot_rows ) ) {
				foreach( $custom_time_slot_rows as $row ) {
					if ( $row['from'] === $from_time ) {
						$max_booking = $row['capacity'];
						break;
					}
				}
			}
		} else {
			$max_booking = get_post_meta( $service_id, 'wpmajesty_interval_max_capacity', true );
		}
		return ( $max_booking > 1 ) ? sprintf( '<span>%s</span>', esc_html__( 'Group Meeting', 'booking-and-appointment' ) ) : sprintf( '<span>%s</span>', esc_html__( 'One-on-One Meeting', 'booking-and-appointment' ) );
    }
    public function column_select( $item ) {
		$id = $item['ID'] ?? '';
        return sprintf('<input type="checkbox" name="wpmajesty_choose_appointment[%s]" class="be-choose-appointment" value="%s" />', $id, $id );
    }
	public function column_provider( $item ) {
		$meta     = $this->row_meta( $item['ID'] );
		$appointment_data = $meta['wpmajesty_appointment_data'] ?? array();
		$provider = get_the_title( $appointment_data['provider_id'] ) ?? '';
        return $provider;
    }
    public function get_columns() {
        $columns = array(
            'select' => '<input type="checkbox" class="be-bulk-select-appointments">',
            'name'   => esc_html__( 'Name', 'booking-and-appointment' ),
            'email'  => esc_html__( 'Email', 'booking-and-appointment' ),
			'status' => esc_html__( 'Status', 'booking-and-appointment' ),
			'type'   => esc_html__( 'Type', 'booking-and-appointment' ),
			'provider'   => esc_html__( 'Provider', 'booking-and-appointment' ),
            'date'   => esc_html__( 'Date', 'booking-and-appointment' ),
        );
        return $columns;
    }
    public function get_sortable_columns() {
        $sortable_columns = array();
        return $sortable_columns;
    }
    public function prepare_items() {
        $columns = $this->get_columns();
        $sortable = $this->get_sortable_columns();
        $this->_column_headers = array($columns, array(), $sortable);
        self::process_bulk_action();
        $per_page     = $this->get_items_per_page( 'featured_per_page', 30 );
        $current_page = $this->get_pagenum();
        $total_items  = self::record_count_events();
        $this->set_pagination_args( array(
            'total_items' => $total_items,
            'per_page'    => $per_page
        ) );
		$search = '';
		if ( isset($_POST['be-search']) && ! empty($_POST['be-search']) ) {
			$search = sanitize_text_field($_POST['be-search']);
		}
        $this->items = self::get_records_events( $per_page, $current_page, $search );
    }
    public static function get_records_events( $per_page, $current_page, $search ) {
        global $wpdb;
        $sql = "SELECT * FROM {$wpdb->prefix}wpmajesty_appointments";
		if ( ! empty( $search ) ) {
			 $search = esc_sql( $wpdb->esc_like( $search ) );
			 $sql .= " WHERE name LIKE '%{$search}%' OR email LIKE '%{$search}%'";
		 }
		$sql .= " ORDER BY ID DESC";
        $sql .= " LIMIT $per_page";
        $sql .= ' OFFSET ' . ( $current_page - 1 ) * $per_page;
        $result = $wpdb->get_results( $sql, 'ARRAY_A' );
        return $result;
    }
    public static function record_count_events() {
        global $wpdb;
        $sql = "SELECT COUNT(*) FROM {$wpdb->prefix}wpmajesty_appointments";
        return $wpdb->get_var( $sql );
    }
    public function process_bulk_action() {
		if ( isset( $_POST['wpmajesty_bulk_actions'] ) && sanitize_text_field( $_POST['wpmajesty_bulk_actions'] ) === 'bulk-delete' ) {
            if ( ! empty( $_POST['wpmajesty_choose_appointment'] ) ) {
                $i = 0;
                foreach ( $_POST['wpmajesty_choose_appointment'] as $id ) {
                    $flag = wpmajesty_delete_appointment_record( $id );
					if ( $flag ) {
						$i++;
					}
                }
                if ( $i === 0 ) {
                    $message = '<div class="notice notice-error div-error" id="error"><p>' .
                    esc_html__( 'Error: Delete denied.', 'booking-and-appointment' ) . '</p></div>';
                } else {
                    $message = '<div class="updated below-h2 div-error" id="message"><p>' .
                    esc_html__( 'appointments deleted successfully: ', 'booking-and-appointment' ) . esc_html( $i ) . '</p></div>';
                }
                echo esc_html($message);
            }
        }
    }
}
