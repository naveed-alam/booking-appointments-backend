<?php
if ( ! defined('ABSPATH') ) {
    exit();
}
if ( !class_exists('BE_Booking_Calendar_Frontend') ) {
    class BE_Booking_Calendar_Frontend {
        public function __construct() {
			add_shortcode('booking_shortcode', array(__CLASS__, 'booking_shortcode'));
			add_shortcode('booking_profile', array(__CLASS__, 'booking_profile_template'));
			add_action('init', array(__CLASS__, 'booking_flush_rewrite_rules'));
			add_filter('query_vars', array(__CLASS__, 'booking_query_vars'), 0 );
			add_action('wp_ajax_be_edit_profile', array(__CLASS__, 'be_edit_profile'));
			add_action('wp_ajax_cancel_appointment', array(__CLASS__, 'be_cancel_appointment'));
        }
		public static function booking_shortcode( $atts ) {
			$atts = shortcode_atts( array(
				'form_id' => ''
			), $atts, 'booking_shortcode' );
			wp_enqueue_style('be-react-css');
			wp_enqueue_script('be-react-js');
			ob_start();
			printf('<div id="be_booking_section" data-current_user="%s" data-form_id="%s"></div>', get_current_user_id(), $atts['form_id']);
			return ob_get_clean();
		}
		public static function be_cancel_appointment() {
			check_ajax_referer('booking-nonce', 'nonce');
			if ( empty($_POST['appointment_id']) ) {
				wp_send_json_error();
			}
			$appointment_id = sanitize_text_field($_POST['appointment_id']);
			update_post_meta($appointment_id, 'be_appointment_status', 'cancelled');
			be_send_email( $appointment_id );
			wp_send_json_success();
		}
		public static function be_edit_profile() {
            check_ajax_referer('booking-nonce', 'nonce');
            $user_id = get_current_user_id();
            if ( !empty($_POST['be_account_first_name']) ) {
                update_user_meta($user_id, 'first_name', sanitize_text_field($_POST['be_account_first_name']));
            } else {
               update_user_meta($user_id, 'first_name', '');
            }
            if ( !empty($_POST['be_account_last_name']) ) {
                update_user_meta($user_id, 'last_name', sanitize_text_field($_POST['be_account_last_name']));
            } else {
                update_user_meta($user_id, 'last_name', '');
            }
            if ( !empty($_POST['be_account_nick_name']) ) {
                update_user_meta($user_id, 'nickname', sanitize_text_field($_POST['be_account_nick_name']));
            } else {
                update_user_meta($user_id, 'nickname', '');
            }
            if ( !empty($_POST['be-description']) ) {
                update_user_meta($user_id, 'description', sanitize_text_field($_POST['be-description']));
            }
            if ( !empty($_POST['be_account_url']) ) {
                $args = array(
                    'ID'         => $user_id,
                    'user_url' => sanitize_text_field( $_POST['be_account_url'] )
                );
                wp_update_user($args);
            }
            $old_pass = sanitize_text_field($_POST['be_password_current']);
            $check = wp_check_password( $old_pass, $user->user_pass, $user_id);
            if ( $check ) {
                $new_password = sanitize_text_field($_POST['be_new_password']);
                $warning = self::wpb_password_strength( $new_password );
                if ( !empty($warning) ) {
                    wp_send_json_error($warning);
                } else {
                    wp_set_password($new_password, $user_id);
                }
            }
            wp_send_json_success(esc_html__('Profile successfully updated', 'book-easy'));
        }
		public static function booking_query_vars( $vars ) {
			$vars[] = 'booking-dashboard';
			$vars[] = 'account-details';
			$vars[] = 'appointments';
			return $vars;
		}
		public static function booking_flush_rewrite_rules() {
            add_rewrite_endpoint('booking-dashboard', EP_ROOT | EP_PAGES);
			add_rewrite_endpoint('account-details', EP_ROOT | EP_PAGES);
			add_rewrite_endpoint('appointments', EP_ROOT | EP_PAGES);
			flush_rewrite_rules( true );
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
            $endpoints = array(
                0 => array(
                    'label'    => esc_html__('Dashboard', 'book-easy'),
                    'icon'     => 'fa-tachometer',
                    'slug'     => esc_url($current_url . 'booking-dashboard'),
                ),
                1 => array(
                    'label'    => esc_html__('Account Detail', 'book-easy'),
                    'icon'     => 'fa-solid fa-user',
                    'slug'     => esc_url($current_url . 'account-details'),
                ),
				2 => array(
                    'label'    => esc_html__('Appointments', 'book-easy'),
                    'icon'     => 'fa-solid fa-calendar-check',
                    'slug'     => esc_url($current_url . 'appointments'),
                ),
				3 => array(
                    'label'    => esc_html__('Logout', 'book-easy'),
                    'icon'     => 'fa-sign-out',
                    'slug'     => esc_url(wp_logout_url($wp->request)),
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
//             if ( 'yes' == get_option('wpb_show_custom_avatar') ) {
                echo '<div class="be_custom_avatar">';
                echo '<form method="post" enctype="multipart/form-data">';
                $attachment_id = get_user_meta($user_id, 'be_custom_avatar', true);
//                 if ( 'publish' == get_post_status($attachment_id) ) {
					echo wp_get_attachment_image($attachment_id);
// 				}
                    echo '<input type="file" name="be_custom_avatar" id="be_file" />
                    <label for="be_file" class="be-button" />' . esc_html__('Upload', 'book-easy') . '</label>';
                    echo '<button type="submit" class="be_submit be-button" name="be_upload_custom_avatar">' . esc_html__('Submit', 'book-easy') . '</button>';
                echo '</form>
                </div>';
//             }
?>
            <div class="be_user_profile_page">
                <div class="be_profile_endpoints">
                    <ul>
                    <?php
                    if ( !empty($endpoints) ) {
                        foreach ( $endpoints as $endpoint ) {
                            $slug = $endpoint['slug'];
                            $icon = $endpoint['icon'] ? $endpoint['icon'] : 'welcome-write-blog';
                            ?>
                            <li>
                                <a href="<?php echo esc_url($slug); ?>"><?php esc_html_e($endpoint['label']); ?>
                                <i class="fa <?php echo esc_attr($icon); ?>"></i></a>
                            </li>
                        <?php 
                        }
                     } ?>
                    </ul>
                </div>
                <?php
			     if ( ! empty( $wp->query_vars ) ) {
                    foreach ( $wp->query_vars as $key => $value ) {
                        if ( 'pagename' === $key ) {
                            continue;
                        } else if ( 'account-details' == $key ) {
                            require_once WPB_DIR_PATH . 'includes/templates/account-detail.php';
                            return;
                        } else if ( 'appointments' == $key ) {
                            require_once WPB_DIR_PATH . 'includes/templates/appointments.php';
                            return;
                        }
                    }
                }
                require_once WPB_DIR_PATH . 'includes/templates/dashboard.php'; ?>
            </div>
            <?php
			echo '</div>';
            return ob_get_clean();
        }
    }
    new BE_Booking_Calendar_Frontend();
}