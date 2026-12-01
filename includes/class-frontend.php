<?php
if ( ! defined('ABSPATH') ) {
    exit();
}
if ( !class_exists('WPMAJESTY_Booking_Calendar_Frontend') ) {
    class WPMAJESTY_Booking_Calendar_Frontend {
        public function __construct() {
			add_shortcode( 'wpmajesty_booking_calendar', array( __CLASS__, 'booking_shortcode' ) );
			add_shortcode( 'wpmajesty_booking_profile', array( __CLASS__, 'booking_profile_template' ) );
			add_filter( 'query_vars', array( __CLASS__, 'booking_query_vars' ), 0 );
			add_filter('template_include', array( __CLASS__, 'wpmajesty_load_templates' ) );
        }
		public static function wpmajesty_load_templates( $template ) {
			if ( is_singular( 'wpmajesty_services' ) ) {
				$custom = WPMAJESTY_DIR_PATH . 'templates/single-wpmajesty_services.php';
				if ( file_exists( $custom ) ) {
					return $custom;
				}
			}
			if (is_post_type_archive('wpmajesty_services')) {
				$custom = WPMAJESTY_DIR_PATH . 'templates/archive-wpmajesty_services.php';
				if ( file_exists( $custom ) ) {
					return $custom;
				}
			}
			return $template;
		}
		public static function booking_shortcode( $atts ) {
			$atts = shortcode_atts( array(
				'form_id' => '',
				'service_id' => ''
			), $atts, 'booking_shortcode' );
// 			wp_enqueue_style('wpmajesty-react-css');
// 			wp_enqueue_script('wpmajesty-react-js');
			ob_start();
			printf('<div id="be-booking-root" data-current_user="%s" data-form_id="%s" data-service_id="%s"></div>', esc_attr(get_current_user_id()), esc_attr($atts['form_id']), esc_attr($atts['service_id']) );
			return ob_get_clean();
		}
		/**
		 * Link to an account endpoint. Works with pretty permalinks ( /page/endpoint/ ) and plain permalinks ( ?page_id=1&endpoint=1 ).
		 */
		public static function endpoint_url( $page_url, $endpoint ) {
			if ( get_option( 'permalink_structure' ) ) {
				return trailingslashit( $page_url ) . $endpoint . '/';
			}
			return add_query_arg( $endpoint, '1', $page_url );
		}
		public static function booking_query_vars( $vars ) {
			$vars[] = 'wpmajesty-booking-dashboard';
			$vars[] = 'wpmajesty-account-details';
			$vars[] = 'wpmajesty-appointments';
			return $vars;
		}
		public static function booking_profile_template() {
            if ( !is_user_logged_in() ) {
				esc_html_e('Login first to access profile', 'booking-and-appointment');
                return;
            }
            ob_start();
			$position = get_option('wpmajesty_builder_tabs_position');
			$position = !empty($position) ? $position : 'be-position-left';
			echo '<div class="be-profile-page ' . esc_attr($position) . '">';
            global $wp;
            $current_url = get_permalink( get_the_ID() );
            $endpoints   = array(
                0 => array(
                    'label' => esc_html__('Dashboard', 'booking-and-appointment'),
                    'icon'  => 'dashicons-dashboard',
                    'slug'  => esc_url( self::endpoint_url( $current_url, 'wpmajesty-booking-dashboard' ) ),
                ),
                1 => array(
                    'label' => esc_html__('Account Detail', 'booking-and-appointment'),
                    'icon'  => 'dashicons-admin-users',
                    'slug'  => esc_url( self::endpoint_url( $current_url, 'wpmajesty-account-details' ) ),
                ),
				2 => array(
                    'label' => esc_html__('Appointments', 'booking-and-appointment'),
                    'icon'  => 'dashicons-calendar-alt',
                    'slug'  => esc_url( self::endpoint_url( $current_url, 'wpmajesty-appointments' ) ),
                ),
				3 => array(
                    'label' => esc_html__('Logout', 'booking-and-appointment'),
                    'icon'  => 'dashicons-exit',
                    'slug'  => esc_url(wp_logout_url($wp->request)),
                ),
            );
            global $current_user;
			$user_id = $current_user->ID;
            if ( isset($_FILES['wpmajesty_custom_avatar']) ) {
				if ( !function_exists('wp_handle_upload') ) {
					require_once(ABSPATH . 'wp-admin/includes/file.php');
					require_once(ABSPATH . 'wp-admin/includes/image.php');
					require_once(ABSPATH . 'wp-admin/includes/media.php');
            	}
                $attachment_id = media_handle_upload('wpmajesty_custom_avatar', $user_id );
                if ( !is_wp_error($attachment_id) ) {
                    update_user_meta($user_id, 'wpmajesty_custom_avatar', $attachment_id);
                }
            }
			echo '<div class="wpmajesty_custom_avatar">';
			echo '<form method="post" enctype="multipart/form-data">';
			$attachment_id = get_user_meta($user_id, 'wpmajesty_custom_avatar', true);
			echo wp_get_attachment_image($attachment_id);
			echo '<input type="file" name="wpmajesty_custom_avatar" id="wpmajesty_file" />
                    <label for="wpmajesty_file" class="be-button" />' . esc_html__('Upload', 'booking-and-appointment') . '</label>';
			echo '<button type="submit" class="wpmajesty_submit be-button" name="wpmajesty_upload_custom_avatar">' . esc_html__('Submit', 'booking-and-appointment') . '</button>';
			echo '</form>
                </div>';
?>
            <div class="wpmajesty_user_profile_page">
                <div class="wpmajesty_profile_endpoints">
                    <ul>
                    <?php
                    if ( ! empty( $endpoints ) ) {
                        foreach ( $endpoints as $endpoint ) {
                            $slug = $endpoint['slug'];
                            $icon = $endpoint['icon'] ? $endpoint['icon'] : 'dashicons-admin-generic';
                            ?>
                            <li>
                                <a href="<?php echo esc_url($slug); ?>"><?php echo esc_html( $endpoint['label'] ); ?>
                                <span class="dashicons <?php echo esc_attr( $icon ); ?>" aria-hidden="true"></span></a>
                            </li>
                        <?php 
                        }
                     } ?>
                    </ul>
                </div>
                <?php
			     if ( ! empty( $wp->query_vars ) ) {
                    foreach ( $wp->query_vars as $key => $value ) {
                        if ( $key === 'pagename' ) {
                            continue;
                        } else if ( $key === 'wpmajesty-account-details' ) {
                            require_once WPMAJESTY_DIR_PATH . 'templates/account-detail.php';
                            return;
                        } else if ( $key === 'wpmajesty-appointments' ) {
                            require_once WPMAJESTY_DIR_PATH . 'templates/appointments.php';
                            return;
                        }
                    }
                }
                require_once WPMAJESTY_DIR_PATH . 'templates/dashboard.php'; ?>
            </div>
            <?php
			echo '</div>';
            return ob_get_clean();
        }
    }
    new WPMAJESTY_Booking_Calendar_Frontend();
}