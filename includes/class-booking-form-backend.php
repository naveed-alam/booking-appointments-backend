<?php
defined( 'ABSPATH' ) || exit;
if ( ! class_exists( 'Booking_Create_Forms' ) ) {
 	class Booking_Create_Forms {
 		public function __construct () {
 		    add_filter( 'postbox_classes_wpb-booking-form_wpb_form_fields_key', array( __CLASS__, 'wpb_form_meta_close' ) );
        }
        public static function wpb_booking_column( $columns ) {
            unset($columns['date']);
            $columns['shortcode'] = esc_html__('Shortcode', 'book-easy');
            $columns['date']      = esc_html__('Date', 'book-easy');
            return $columns;
        }
        public static function wpb_booking_column_data( $column_name, $post_id ) {
            switch( $column_name ) {
                case 'shortcode':
                    printf( '[booking_calendar form_id="%s"]', esc_attr( $post_id ) );
                    break;
            }
        }
		public static function wpb_form_meta_close( $classes ) {
			array_push( $classes, 'closed' );		  
			return $classes;
		}
        public static function wpb_general_fields() {
			$all_fields = array(
				'text'     => esc_html__( 'Text', 'book-easy' ),
				'email'    => esc_html__( 'Email', 'book-easy' ),
				'textarea' => esc_html__( 'Textarea', 'book-easy' ),
				'select'   => esc_html__( 'Select', 'book-easy' ),
				'number'   => esc_html__( 'Number', 'book-easy' ),
				'checkbox' => esc_html__( 'Checkbox', 'book-easy' ),
				'radio'    => esc_html__( 'Radio Buttons', 'book-easy' ),
				'file'     => esc_html__( 'File', 'book-easy' ),
				'password' => esc_html__( 'Password', 'book-easy' ),
				'url'      => esc_html__( 'URL', 'book-easy' ),
				'tel'      => esc_html__( 'TEL', 'book-easy' ),
				'html'     => esc_html__( 'HTML', 'book-easy' ),
				'color'    => esc_html__( 'Color', 'book-easy' ),
				'range'    => esc_html__( 'Range', 'book-easy' )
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
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($i); ?>">
									<input type="hidden" class="wpb_type" name="wpb_type" value="<?php echo esc_attr($type); ?>" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php echo esc_html($label); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_<?php echo esc_attr( $type ); ?>_label" class="regular-text" data-name="wpb_<?php echo esc_attr($type) ?>_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_<?php echo esc_attr( $type ); ?>_width" class="regular-text" data-name="wpb_<?php echo esc_attr($type) ?>_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_<?php echo esc_attr( $type ); ?>_desc" class="regular-text" data-name="wpb_<?php echo esc_attr($type) ?>_desc"></textarea>
										<?php
										if ( 'html' !== $type ) {
											wpb_min_max_fields( $type );
											?>
											<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
											<input type="checkbox" class="regular-text" name="wpb_<?php echo esc_attr( $type ); ?>_required" value="yes" data-name="wpb_<?php echo esc_attr($type) ?>_required" />
											<?php
											wpb_multiselect_field( $type );
											wpb_options_field( $type );
											wpb_placeholder_field( $type );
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
        public static function wpb_show_box_data ( $post ) {
            wp_nonce_field('wpb_form_fields_nonce', 'wpb_form_fields_nonce'); ?>
			<div class="col" id="wpb-droppable">
				<?php
                $options = get_post_meta($post->ID, 'wpb_fields_configs', true);
			if ( ! empty( $options ) ) {
				foreach ( $options as $key => $option ) {
					$key++;
					if ( isset( $option['type'] ) ) {
						$type = $option['type'];
						?>
						<span id="wpb_drag_<?php echo esc_attr( $key ); ?>" class="drag wpb-content-box">
							<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr( $key ); ?>">
							<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $type ); ?>" data-name="wpb_type">
							<div class="endpoint_header">
								<div class="wpb_header_text"><?php esc_html_e( ucwords( $type ), 'custom-checkout-fields' ); ?></div>
								<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
							</div>
							<div class="add_content_endpoint wpb-content">
								<label><?php esc_html_e( 'Field Label', 'custom-checkout-fields' ); ?></label>
								<input type="text" name="wpb_<?php echo esc_attr( $type ); ?>_label_<?php echo esc_attr( $key ); ?>" value="<?php echo esc_attr( $option['label'] ); ?>" class="regular-text" data-name="wpb_<?php echo esc_attr( $type ); ?>_label" />
								<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
								<select name="wpb_<?php echo esc_attr( $type ); ?>_width_<?php echo esc_attr( $key ); ?>" class="regular-text" data-name="wpb_<?php echo esc_attr($type) ?>_width">
									<option value="full" <?php selected( 'full', $option['width'] ); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
									<option value="half" <?php selected( 'half', $option['width'] ); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
								</select>
								<label><?php esc_html_e( 'Description ', 'custom-checkout-fields' ); ?></label>
								<textarea name="wpb_<?php echo esc_attr( $type ); ?>_desc_<?php echo esc_attr( $key ); ?>" class="regular-text" data-name="wpb_<?php echo esc_attr( $type ); ?>_desc"><?php esc_html_e( $option['description'] ); ?></textarea>
								<?php
								if ( $type !== 'html' ) {
									wpb_min_max_fields( $type, $key, $option );
									?>
									<label><input type="checkbox" class="regular-text" name="wpb_<?php echo esc_attr( $type ); ?>_required_<?php echo esc_attr( $key ); ?>" value="yes" <?php checked( 'yes', $option['required'] ); ?> data-name="wpb_<?php echo esc_attr( $type ); ?>_required">
									<?php esc_html_e( 'Required?', 'custom-checkout-fields' ); ?></label>
									<?php
									wpb_multiselect_field( $type,  $key, $option );
									wpb_options_field( $type, $key, $option );
									wpb_placeholder_field( $type, $key, $option );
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
        public static function wpb_fields_save_data ( $post_id ) {
            if ( defined('DOING_AUTOSAVE') && DOING_AUTOSAVE ) {
				return;
			}
            if ( !current_user_can('edit_post', $post_id) ) {
				return;
            }
            if ( isset($_POST['wpb_form_fields_nonce'] ) && wp_verify_nonce($_POST['wpb_form_fields_nonce'], 'wpb_form_fields_nonce') ) {
                if ( empty($_POST['wpb_config']) ) {
                    update_post_meta($post_id, 'wpb_fields_configs', array());
                    return;
                }
				if ( isset( $_POST['wpb_config'] ) ) {
					foreach ( $_POST['wpb_config'] as $tab ) {
						$option = array();
						if ( ! empty( $_POST['wpb_type_' . esc_attr( $tab ) ] ) ) {
							$type                  = sanitize_text_field( $_POST['wpb_type_' . esc_attr( $tab ) ] );
							$label_key             = sprintf( 'wpb_%s_label_%s', $type, $tab );
							$description_key       = sprintf( 'wpb_%s_desc_%s', $type, $tab );
							$width_key             = sprintf( 'wpb_%s_width_%s', $type, $tab );
							$required_key          = sprintf( 'wpb_%s_required_%s', $type, $tab );
							$multiselect_key       = sprintf( 'wpb_%s_multiselect_%s', $type, $tab );
							$labels_key            = sprintf( 'wpb_%s_labels_%s', $type, $tab );
							$values_key            = sprintf( 'wpb_%s_values_%s', $type, $tab );
							$placeholder_key       = sprintf( 'wpb_%s_placeholder_%s', $type, $tab );
							$price_key             = sprintf( 'wpb_%s_price_%s', $type, $tab );
							$min_key               = sprintf( 'wpb_%s_min_%s', $type, $tab );
							$max_key               = sprintf( 'wpb_%s_max_%s', $type, $tab );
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
				update_post_meta($post_id, 'wpb_fields_configs', $options );
            }
        }
		public static function wpb_shotrcode( $post ) {
		?>
			<div>
                <span>[booking_calendar form_id="<?php echo esc_attr( $post->ID ); ?>"]</span>
            </div>
		<?php
		}
 	}
 	new Booking_Create_Forms();
}