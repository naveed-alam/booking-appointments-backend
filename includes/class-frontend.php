<?php
if ( ! defined('ABSPATH') ) {
    exit();
}
if ( !class_exists('BE_Booking_Calendar_Frontend') ) {
    class BE_Booking_Calendar_Frontend {
        public function __construct() {
			add_shortcode( 'booking_calendar', array( __CLASS__, 'booking_shortcode' ) );
			add_shortcode( 'booking_profile', array( __CLASS__, 'booking_profile_template' ) );
			add_filter( 'query_vars', array( __CLASS__, 'booking_query_vars' ), 0 );
			add_filter('template_include', array( __CLASS__, 'be_load_templates' ) );
        }
		public static function be_load_templates( $template ) {
			if ( is_singular( 'be_services' ) ) {
				$custom = WPB_DIR_PATH . 'templates/single-be_services.php';
				if ( file_exists( $custom ) ) {
					return $custom;
				}
			}
			if (is_post_type_archive('be_services')) {
				$custom = WPB_DIR_PATH . 'templates/archive-be_services.php';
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
// 			wp_enqueue_style('be-react-css');
// 			wp_enqueue_script('be-react-js');
			ob_start();
			printf('<div id="be-booking-root" data-current_user="%s" data-form_id="%s" data-service_id="%s"></div>', get_current_user_id(), $atts['form_id'], $atts['service_id'] );
			return ob_get_clean();
		}
		public static function booking_query_vars( $vars ) {
			$vars[] = 'booking-dashboard';
			$vars[] = 'account-details';
			$vars[] = 'appointments';
			return $vars;
		}
		public static function booking_profile_template() {
            if ( !is_user_logged_in() ) {
				esc_html_e('Login first to access profile', 'book-easy');
                return;
            }
            ob_start();
			$position = get_option('wpb_builder_tabs_position');
			$position = !empty($position) ? $position : 'be-position-left';
			echo '<div class="be-profile-page ' . esc_attr($position) . '">';
            global $wp;
            $current_url = get_the_permalink(get_the_ID());
            $endpoints   = array(
                0 => array(
                    'label' => esc_html__('Dashboard', 'book-easy'),
                    'icon'  => 'fa-tachometer',
                    'slug'  => esc_url($current_url . 'booking-dashboard'),
                ),
                1 => array(
                    'label' => esc_html__('Account Detail', 'book-easy'),
                    'icon'  => 'fa-solid fa-user',
                    'slug'  => esc_url($current_url . 'account-details'),
                ),
				2 => array(
                    'label' => esc_html__('Appointments', 'book-easy'),
                    'icon'  => 'fa-solid fa-calendar-check',
                    'slug'  => esc_url($current_url . 'appointments'),
                ),
				3 => array(
                    'label' => esc_html__('Logout', 'book-easy'),
                    'icon'  => 'fa-sign-out',
                    'slug'  => esc_url(wp_logout_url($wp->request)),
                ),
            );
            global $current_user;
			$user_id = $current_user->ID;
            if ( isset($_FILES['be_custom_avatar']) ) {
				if ( !function_exists('wp_handle_upload') ) {
					require_once(ABSPATH . 'wp-admin/includes/file.php');
					require_once(ABSPATH . 'wp-admin/includes/image.php');
					require_once(ABSPATH . 'wp-admin/includes/media.php');
            	}
                $attachment_id = media_handle_upload('be_custom_avatar', $user_id );
                if ( !is_wp_error($attachment_id) ) {
                    update_user_meta($user_id, 'be_custom_avatar', $attachment_id);
                }
            }
			echo '<div class="be_custom_avatar">';
			echo '<form method="post" enctype="multipart/form-data">';
			$attachment_id = get_user_meta($user_id, 'be_custom_avatar', true);
			echo wp_get_attachment_image($attachment_id);
			echo '<input type="file" name="be_custom_avatar" id="be_file" />
                    <label for="be_file" class="be-button" />' . esc_html__('Upload', 'book-easy') . '</label>';
			echo '<button type="submit" class="be_submit be-button" name="be_upload_custom_avatar">' . esc_html__('Submit', 'book-easy') . '</button>';
			echo '</form>
                </div>';
?>
            <div class="be_user_profile_page">
                <div class="be_profile_endpoints">
                    <ul>
                    <?php
                    if ( ! empty( $endpoints ) ) {
                        foreach ( $endpoints as $endpoint ) {
                            $slug = $endpoint['slug'];
                            $icon = $endpoint['icon'] ? $endpoint['icon'] : 'welcome-write-blog';
                            ?>
                            <li>
                                <a href="<?php echo esc_url($slug); ?>"><?php echo esc_html( $endpoint['label'] ); ?>
                                <i class="fa <?php echo esc_attr( $icon ); ?>"></i></a>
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
                        } else if ( $key === 'account-details' ) {
                            require_once WPB_DIR_PATH . 'templates/account-detail.php';
                            return;
                        } else if ( $key === 'appointments' ) {
                            require_once WPB_DIR_PATH . 'templates/appointments.php';
                            return;
                        }
                    }
                }
                require_once WPB_DIR_PATH . 'templates/dashboard.php'; ?>
            </div>
            <?php
			echo '</div>';
            return ob_get_clean();
        }
    }
    new BE_Booking_Calendar_Frontend();
}