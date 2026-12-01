<?php
defined( 'ABSPATH' ) || exit;
if ( ! class_exists( 'WPMAJESTY_Booking_Create_Forms' ) ) {
 	class WPMAJESTY_Booking_Create_Forms {
 		public function __construct () {
 		    add_filter( 'postbox_classes_wpmajesty_form_wpmajesty_form_fields_key', array( __CLASS__, 'wpmajesty_form_meta_close' ) );
        }
        public static function wpmajesty_booking_column( $columns ) {
            unset($columns['date']);
            $columns['shortcode'] = esc_html__('Shortcode', 'booking-and-appointment');
            $columns['date']      = esc_html__('Date', 'booking-and-appointment');
            return $columns;
        }
        public static function wpmajesty_booking_column_data( $column_name, $post_id ) {
            switch( $column_name ) {
                case 'shortcode':
                    printf( '[wpmajesty_booking_calendar form_id="%s"]', esc_attr( $post_id ) );
                    break;
            }
        }
		public static function wpmajesty_form_meta_close( $classes ) {
			array_push( $classes, 'closed' );		  
			return $classes;
		}
        public static function wpmajesty_general_fields() {
			$all_fields = array(
				'text'     => esc_html__( 'Text', 'booking-and-appointment' ),
				'email'    => esc_html__( 'Email', 'booking-and-appointment' ),
				'textarea' => esc_html__( 'Textarea', 'booking-and-appointment' ),
				'select'   => esc_html__( 'Select', 'booking-and-appointment' ),
				'number'   => esc_html__( 'Number', 'booking-and-appointment' ),
				'checkbox' => esc_html__( 'Checkbox', 'booking-and-appointment' ),
				'radio'    => esc_html__( 'Radio Buttons', 'booking-and-appointment' ),
				'file'     => esc_html__( 'File', 'booking-and-appointment' ),
				'password' => esc_html__( 'Password', 'booking-and-appointment' ),
				'url'      => esc_html__( 'URL', 'booking-and-appointment' ),
				'tel'      => esc_html__( 'TEL', 'booking-and-appointment' ),
				'html'     => esc_html__( 'HTML', 'booking-and-appointment' ),
				'color'    => esc_html__( 'Color', 'booking-and-appointment' ),
				'range'    => esc_html__( 'Range', 'booking-and-appointment' )
			);
		?>
            <div id="wrapper">
			    <div class="col" id="col1">
			        <div id="drag-list" class="drag-list">
                        <ul>
							<?php
							$i = 1;
							foreach ( $all_fields as $type => $label ) {
								?>
							<li>
								<span id="drag3" class="wpmajesty_drag wpb-content-box">
									<input type="hidden" class="wpmajesty_configs" name="wpmajesty_config[]" value="<?php echo esc_attr($i); ?>">
									<input type="hidden" class="wpmajesty_type" name="wpmajesty_type" value="<?php echo esc_attr($type); ?>" data-name="wpmajesty_type">
									<div class="endpoint_header">
										<div class="wpmajesty_header_text"><?php echo esc_html($label); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'booking-and-appointment'); ?></label>
										<input type="text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_label" class="regular-text" data-name="wpmajesty_<?php echo esc_attr($type) ?>_label" />
										<label><?php esc_html_e('Field Width', 'booking-and-appointment'); ?></label>
										<select name="wpmajesty_<?php echo esc_attr( $type ); ?>_width" class="regular-text" data-name="wpmajesty_<?php echo esc_attr($type) ?>_width">
											<option value="full"><?php esc_html_e('Full', 'booking-and-appointment'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'booking-and-appointment'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'booking-and-appointment'); ?></label>
										<textarea name="wpmajesty_<?php echo esc_attr( $type ); ?>_desc" class="regular-text" data-name="wpmajesty_<?php echo esc_attr($type) ?>_desc"></textarea>
										<?php
										if ( 'html' !== $type ) {
											wpmajesty_min_max_fields( $type );
											?>
											<label><?php esc_html_e('Required?', 'booking-and-appointment'); ?></label>
											<input type="checkbox" class="regular-text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_required" value="yes" data-name="wpmajesty_<?php echo esc_attr($type) ?>_required" />
											<?php
											wpmajesty_multiselect_field( $type );
											wpmajesty_options_field( $type );
											wpmajesty_placeholder_field( $type );
										}
										?>
									</div>
			                    </span>
							</li>
							<?php } ?>
						</ul>
                    </div>
                </div>
            </div>
        <?php }
        public static function wpmajesty_show_box_data ( $post ) {
            wp_nonce_field('wpmajesty_form_fields_nonce', 'wpmajesty_form_fields_nonce'); ?>
			<div class="col" id="wpb-droppable">
				<?php
                $options = get_post_meta($post->ID, 'wpmajesty_fields_configs', true);
			if ( ! empty( $options ) ) {
				foreach ( $options as $key => $option ) {
					$key++;
					if ( isset( $option['type'] ) ) {
						$type = $option['type'];
						?>
						<span id="wpmajesty_drag_<?php echo esc_attr( $key ); ?>" class="drag wpb-content-box">
							<input type="hidden" class="wpmajesty_configs" name="wpmajesty_config[]" value="<?php echo esc_attr( $key ); ?>">
							<input type="hidden" class="wpmajesty_type" name="wpmajesty_type_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $type ); ?>" data-name="wpmajesty_type">
							<div class="endpoint_header">
								<div class="wpmajesty_header_text"><?php echo esc_html( ucwords( $type ) ); ?></div>
								<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
							</div>
							<div class="add_content_endpoint wpb-content">
								<label><?php esc_html_e( 'Field Label', 'booking-and-appointment' ); ?></label>
								<input type="text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_label_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $option['label'] ); ?>" class="regular-text" data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_label" />
								<label><?php esc_html_e('Field Width', 'booking-and-appointment'); ?></label>
								<select name="wpmajesty_<?php echo esc_attr( $type ); ?>_width_<?php echo esc_attr( $key ); ?>" class="regular-text" data-name="wpmajesty_<?php echo esc_attr($type) ?>_width">
									<option value="full" <?php selected( 'full', $option['width'] ); ?>><?php esc_html_e('Full', 'booking-and-appointment'); ?></option>
									<option value="half" <?php selected( 'half', $option['width'] ); ?>><?php esc_html_e('Half', 'booking-and-appointment'); ?></option>
								</select>
								<label><?php esc_html_e( 'Description ', 'booking-and-appointment' ); ?></label>
								<textarea name="wpmajesty_<?php echo esc_attr( $type ); ?>_desc_<?php echo esc_attr( $key ); ?>" class="regular-text" data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_desc"><?php echo esc_html( $option['description'] ); ?></textarea>
								<?php
								if ( $type !== 'html' ) {
									wpmajesty_min_max_fields( $type, $key, $option );
									?>
									<label><input type="checkbox" class="regular-text" name="wpmajesty_<?php echo esc_attr( $type ); ?>_required_<?php echo esc_attr( $key ); ?>" value="yes" <?php checked( 'yes', $option['required'] ); ?> data-name="wpmajesty_<?php echo esc_attr( $type ); ?>_required">
									<?php esc_html_e( 'Required?', 'booking-and-appointment' ); ?></label>
									<?php
									wpmajesty_multiselect_field( $type,  $key, $option );
									wpmajesty_options_field( $type, $key, $option );
									wpmajesty_placeholder_field( $type, $key, $option );
								}
								?>
							</div>
						</span>
						<?php
					} else {
						continue;
					}
				}
			}
			?>
				</div>
        <?php }
        public static function wpmajesty_fields_save_data ( $post_id ) {
            if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
				return;
			}
            if ( !current_user_can('edit_post', $post_id) ) {
				return;
            }
            if ( isset($_POST['wpmajesty_form_fields_nonce'] ) && wp_verify_nonce($_POST['wpmajesty_form_fields_nonce'], 'wpmajesty_form_fields_nonce') ) {
                if ( empty($_POST['wpmajesty_config']) ) {
                    update_post_meta($post_id, 'wpmajesty_fields_configs', array());
                    return;
                }
				if ( isset( $_POST['wpmajesty_config'] ) ) {
					foreach ( $_POST['wpmajesty_config'] as $tab ) {
						$option = array();
						if ( ! empty( $_POST['wpmajesty_type_' . esc_attr( $tab ) ] ) ) {
							$type                  = sanitize_text_field( $_POST['wpmajesty_type_' . esc_attr( $tab ) ] );
							$label_key             = sprintf( 'wpmajesty_%s_label_%s', $type, $tab );
							$description_key       = sprintf( 'wpmajesty_%s_desc_%s', $type, $tab );
							$width_key             = sprintf( 'wpmajesty_%s_width_%s', $type, $tab );
							$required_key          = sprintf( 'wpmajesty_%s_required_%s', $type, $tab );
							$multiselect_key       = sprintf( 'wpmajesty_%s_multiselect_%s', $type, $tab );
							$labels_key            = sprintf( 'wpmajesty_%s_labels_%s', $type, $tab );
							$values_key            = sprintf( 'wpmajesty_%s_values_%s', $type, $tab );
							$placeholder_key       = sprintf( 'wpmajesty_%s_placeholder_%s', $type, $tab );
							$price_key             = sprintf( 'wpmajesty_%s_price_%s', $type, $tab );
							$min_key               = sprintf( 'wpmajesty_%s_min_%s', $type, $tab );
							$max_key               = sprintf( 'wpmajesty_%s_max_%s', $type, $tab );
							$option['type']        = $type;
							$option['label']       = ! empty( $_POST[ $label_key ] ) ? sanitize_text_field( $_POST[ $label_key ] ) : '';
							$option['description'] = ! empty( $_POST[ $description_key ] ) ? sanitize_text_field( $_POST[ $description_key ] ) : '';
							$option['width']       = ! empty( $_POST[ $width_key ] ) ? sanitize_text_field( $_POST[ $width_key ] ) : '';
							$option['required']    = ! empty( $_POST[ $required_key ] ) ? sanitize_text_field( $_POST[ $required_key ] ) : '';
							$option['placeholder'] = ! empty( $_POST[ $placeholder_key ] ) ? sanitize_text_field( $_POST[ $placeholder_key ] ) : '';
							if ( $type === 'select' || $type === 'checkbox' || $type === 'radio' ) {
								$option['labels']      = ! empty( $_POST[ $labels_key ] ) ? $_POST[ $labels_key ] : array();
								$option['options']     = ! empty( $_POST[ $values_key ] ) ? $_POST[ $values_key ] : array();
								$option['multiselect'] = ! empty( $_POST[ $multiselect_key ] ) ? $_POST[ $multiselect_key ] : '';
								unset( $option['placeholder'] );
							}
							if ( $type === 'text' || $type === 'textarea' || $type === 'number' ) {
								$option['min'] = ! empty( $_POST[ $min_key ] ) ? sanitize_text_field( $_POST[ $min_key ] ) : '';
								$option['max'] = ! empty( $_POST[ $max_key] ) ? sanitize_text_field( $_POST[ $max_key ] ) : '';
							}
							$options[] = $option;
						} else {
							continue;
						}
					}
				}
				update_post_meta($post_id, 'wpmajesty_fields_configs', $options );
            }
        }
		public static function wpmajesty_shotrcode( $post ) {
		?>
			<div>
                <span>[wpmajesty_booking_calendar form_id="<?php echo esc_attr( $post->ID ); ?>"]</span>
            </div>
		<?php
		}
 	}
 	new WPMAJESTY_Booking_Create_Forms();
}