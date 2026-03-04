<?php
if ( !defined('ABSPATH') ) {
    die();
}
if ( !class_exists('Booking_Create_Forms') ) {
 	class Booking_Create_Forms {
 		public function __construct () {
 		    add_filter('postbox_classes_wpb-booking-form_wpb_form_fields_key', array(__CLASS__, 'wpb_form_meta_close') );
        }
        public static function wpb_booking_column( $columns ) {
            unset($columns['date']);
            $columns['shortcode'] = esc_html__('Shortcode', 'book-easy');
            $columns['date'] = esc_html__('Date', 'book-easy');
            return $columns;
        }
        public static function wpb_booking_column_data( $column_name, $post_id ) {
            switch ($column_name) {
                case 'shortcode':
                    echo '[booking_form form_id="' . esc_attr($post_id) . '"]';
                    break;
            }
        }
		public static function wpb_form_meta_close( $classes ) {
			array_push( $classes, 'closed' );		  
			return $classes;
		}
        public static function wpb_general_fields() { ?>
            <div id="wrapper">
			    <div class="col" id="col1">
			        <div id="drag-list" class="drag-list">
                        <ul>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="1">
									<input type="hidden" class="wpb_type" name="wpb_type" value="text" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Text Field', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_text_label" class="regular-text" data-name="wpb_text_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_text_width" class="regular-text" data-name="wpb_text_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_text_desc" class="regular-text" data-name="wpb_text_desc"></textarea>
										<label><?php esc_html_e('Min', 'book-easy'); ?></label>
										<input type="number" class="regular-text" name="wpb_text_min" data-name="wpb_text_min" />
										<label><?php esc_html_e('Max', 'book-easy'); ?></label>
										<input type="number" class="regular-text" name="wpb_text_max" data-name="wpb_text_max" />
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_text_required" value="yes" data-name="wpb_text_required" />
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_text_placeholder" data-name="wpb_text_placeholder" />
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="2">
									<input type="hidden" class="wpb_type" name="wpb_type" value="textarea" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Textarea', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_textarea_label" class="regular-text" data-name="wpb_textarea_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_textarea_width" class="regular-text" data-name="wpb_textarea_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_textarea_desc" class="regular-text" data-name="wpb_textarea_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_textarea_required" value="yes" data-name="wpb_textarea_required">
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_textarea_placeholder" data-name="wpb_textarea_placeholder">
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="3">
									<input type="hidden" class="wpb_type" name="wpb_type" value="select" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Dropdown', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_dropdown_label" class="regular-text" data-name="wpb_dropdown_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_dropdown_width" class="regular-text" data-name="wpb_dropdown_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_dropdown_desc" class="regular-text" data-name="wpb_dropdown_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_dropdown_required" value="yes" data-name="wpb_dropdown_required">
										<label><?php esc_html_e('Enable Multiselect?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_dropdown_multiselect" value="yes" data-name="wpb_dropdown_multiselect">
										<table>
											<tr>
												<th><?php esc_html_e('Label', 'book-easy'); ?></th>
												<th><?php esc_html_e('Value', 'book-easy'); ?></th>
											</tr>
											<tr class="wpb_field_options">
												<td><input type="text" name="wpb_dropdown_labels[]" class="wpb_multi_options" value="" data-name="wpb_dropdown_labels" /></td>
												<td><input type="text" name="wpb_dropdown_values[]" class="wpb_multi_options" value="" data-name="wpb_dropdown_values" /></td>
												<td>
													<span class="dashicons dashicons-plus-alt wpb_add_options"></span>
													<span class="dashicons dashicons-dismiss wpb_remove_options"></span>
												</td>
											</tr>
										</table>
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="4">
									<input type="hidden" class="wpb_type" name="wpb_type" value="number" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Number', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_number_label" class="regular-text" data-name="wpb_number_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_number_width" class="regular-text" data-name="wpb_number_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_number_desc" class="regular-text" data-name="wpb_number_desc"></textarea>
										<label><?php esc_html_e('Min', 'book-easy'); ?></label>
										<input type="number" class="regular-text" name="wpb_number_min" data-name="wpb_number_min">
										<label><?php esc_html_e('Max', 'book-easy'); ?></label>
										<input type="number" class="regular-text" name="wpb_number_max" data-name="wpb_number_max">
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_number_required" value="yes" data-name="wpb_number_required">
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_number_placeholder" data-name="wpb_number_placeholder">
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="5">
									<input type="hidden" class="wpb_type" name="wpb_type" value="checkbox" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Checkboxes', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_checkbox_label" class="regular-text" data-name="wpb_checkbox_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_checkboxes_width" class="regular-text" data-name="wpb_checkboxes_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_checkbox_desc" class="regular-text" data-name="wpb_checkbox_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_checkbox_required" value="yes" data-name="wpb_checkbox_required">
										<table>
											<tr>
												<th><?php esc_html_e('Label', 'book-easy'); ?></th>
												<th><?php esc_html_e('Value', 'book-easy'); ?></th>
											</tr>
											<tr class="wpb_field_options">
												<td><input type="text" name="wpb_checkbox_labels[]" class="wpb_multi_options" value="" data-name="wpb_checkbox_labels" /></td>
												<td><input type="text" name="wpb_checkbox_options[]" class="wpb_multi_options" value="" data-name="wpb_checkbox_options" /></td>
												<td>
													<span class="dashicons dashicons-plus-alt wpb_add_options"></span>
													<span class="dashicons dashicons-dismiss wpb_remove_options"></span>
												</td>
											</tr>
										</table>
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="6">
									<input type="hidden" class="wpb_type" name="wpb_type" value="radio" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Radio Buttons', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_radio_label" class="regular-text" data-name="wpb_radio_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_checkbox_width" class="regular-text" data-name="wpb_checkbox_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_radio_desc" class="regular-text" data-name="wpb_radio_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_radio_required" value="yes" data-name="wpb_radio_required">
										<table>
											<tr>
												<th><?php esc_html_e('Label', 'book-easy'); ?></th>
												<th><?php esc_html_e('Value', 'book-easy'); ?></th>
											</tr>
											<tr class="wpb_field_options">
												<td><input type="text" name="wpb_radio_labels[]" class="wpb_multi_options" value="" data-name="wpb_radio_labels" /></td>
												<td><input type="text" name="wpb_radio_options[]" class="wpb_multi_options" value="" data-name="wpb_radio_options" /></td>
												<td>
													<span class="dashicons dashicons-plus-alt wpb_add_options"></span>
													<span class="dashicons dashicons-dismiss wpb_remove_options"></span>
												</td>
											</tr>
										</table>
									</div>
			                    </span>
							</li>
                            <li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="7">
									<input type="hidden" class="wpb_type" name="wpb_type" value="file" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('File Upload', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_file_label" class="regular-text" data-name="wpb_file_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_file_width" class="regular-text" data-name="wpb_file_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description', 'book-easy'); ?></label>
										<textarea name="wpb_file_description" class="regular-text" data-name="wpb_file_description"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" name="wpb_file_required" data-name="wpb_file_required" />
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="8">
									<input type="hidden" class="wpb_type" name="wpb_type" value="email" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Email', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_email_label" class="regular-text" data-name="wpb_email_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_file_width" class="regular-text" data-name="wpb_file_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_email_desc" class="regular-text" data-name="wpb_email_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_email_required" value="yes" data-name="wpb_email_required" />
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_email_placeholder" data-name="wpb_email_placeholder" />
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="9">
									<input type="hidden" class="wpb_type" name="wpb_type" value="password" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Password', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_password_label" class="regular-text" data-name="wpb_password_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_password_width" class="regular-text" data-name="wpb_password_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_password_desc" class="regular-text" data-name="wpb_password_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_password_required" value="yes" data-name="wpb_password_required" />
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_password_placeholder" data-name="wpb_password_placeholder" />
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="11">
									<input type="hidden" class="wpb_type" name="wpb_type" value="date" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Date', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_date_label" class="regular-text" data-name="wpb_date_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_date_width" class="regular-text" data-name="wpb_date_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_date_desc" class="regular-text" data-name="wpb_date_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_date_required" value="yes" data-name="wpb_date_required" />
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_date_placeholder" data-name="wpb_date_placeholder" />
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="12">
									<input type="hidden" class="wpb_type" name="wpb_type" value="time" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Time', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_time_label" class="regular-text" data-name="wpb_time_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_time_width" class="regular-text" data-name="wpb_time_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_time_desc" class="regular-text" data-name="wpb_time_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_time_required" value="yes" data-name="wpb_time_required" />
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_time_placeholder" data-name="wpb_time_placeholder" />
									</div>
			                    </span>
							</li>
							
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="13">
									<input type="hidden" class="wpb_type" name="wpb_type" value="url" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('URL', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_url_label" class="regular-text" data-name="wpb_url_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_url_width" class="regular-text" data-name="wpb_url_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_url_desc" class="regular-text" data-name="wpb_url_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_url_required" value="yes" data-name="wpb_url_required" />
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_url_placeholder" data-name="wpb_url_placeholder" />
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="14">
									<input type="hidden" class="wpb_type" name="wpb_type" value="tel" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Tel', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_tel_label" class="regular-text" data-name="wpb_tel_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_tel_width" class="regular-text" data-name="wpb_tel_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_tel_desc" class="regular-text" data-name="wpb_tel_desc"></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_tel_required" value="yes" data-name="wpb_tel_required" />
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_tel_placeholder" data-name="wpb_tel_placeholder" />
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="15">
									<input type="hidden" class="wpb_type" name="wpb_type" value="button" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Button', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_button_label" class="regular-text" data-name="wpb_button_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_button_width" class="regular-text" data-name="wpb_button_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_button_desc" class="regular-text" data-name="wpb_button_desc"></textarea>
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="16">
									<input type="hidden" class="wpb_type" name="wpb_type" value="color" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Color', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_color_label" class="regular-text" data-name="wpb_color_label" />
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_color_required" value="yes" data-name="wpb_color_required" />
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="17">
									<input type="hidden" class="wpb_type" name="wpb_type" value="range" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Range', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_range_label" class="regular-text" data-name="wpb_range_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_range_width" class="regular-text" data-name="wpb_range_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
										<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
										<textarea name="wpb_range_desc" class="regular-text" data-name="wpb_range_desc"></textarea>
										<label><?php esc_html_e('Min', 'book-easy'); ?></label>
										<input type="number" class="regular-text" name="wpb_range_min" data-name="wpb_range_min">
										<label><?php esc_html_e('Max', 'book-easy'); ?></label>
										<input type="number" class="regular-text" name="wpb_range_max" data-name="wpb_range_max">
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" class="regular-text" name="wpb_range_required" value="yes" data-name="wpb_range_required">
										<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
										<input type="text" class="regular-text" name="wpb_number_placeholder" data-name="wpb_number_placeholder">
									</div>
			                    </span>
							</li>
							<li>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="18">
									<input type="hidden" class="wpb_type" name="wpb_type" value="reset" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('Reset', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_reset_label" class="regular-text" data-name="wpb_reset_label" />
										<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
										<select name="wpb_reset_width" class="regular-text" data-name="wpb_reset_width">
											<option value="full"><?php esc_html_e('Full', 'book-easy'); ?></option>
											<option value="half"><?php esc_html_e('Half', 'book-easy'); ?></option>
										</select>
									</div>
			                    </span>
							</li>
						</ul>
                    </div>
                </div>
            </div>
        <?php }
        public static function wpb_show_box_data ( $post ) {
            wp_nonce_field('wpb_form_fields_nonce', 'wpb_form_fields_nonce'); ?>
 			<div>
            	<label><?php esc_html_e('Shortcode', 'book-easy') ?></label>
                <span>[booking_shortcode form_id="<?php echo esc_attr($post->ID); ?>"]</span>
            </div>
				<div class="col" id="wpb-droppable">
				<?php
                $options = get_post_meta($post->ID, 'wpb_fields_configs', true);
				if ( !empty($options) ) {
					foreach ( $options as $key => $option ) {
						if ( !empty($option['type']) && 'text' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="text" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Text Field', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_text_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_text_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_text_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_text_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_text_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_text_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Min', 'book-easy'); ?></label>
									<input type="number" class="regular-text" name="wpb_text_min_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['text_min']); ?>" data-name="wpb_text_min">
									<label><?php esc_html_e('Max', 'book-easy'); ?></label>
									<input type="number" class="regular-text" name="wpb_text_max_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['text_max']); ?>" data-name="wpb_text_max">
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_text_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_text_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_text_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_number_placeholder">
								</div>
							</span>
						<?php } else if ( !empty($option['type']) && 'textarea' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="textarea" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Textarea', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_textarea_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_textarea_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_textarea_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_textarea_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_textarea_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_textarea_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_textarea_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_textarea_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_textarea_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_textarea_placeholder">
								</div>
							</span>
						<?php } else if ( !empty($option['type']) && 'select' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="select" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Dropdown', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_dropdown_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_dropdown_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_dropdown_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_dropdown_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_dropdown_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_dropdown_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_dropdown_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_dropdown_required">
									<label><?php esc_html_e('Enable Multiselect?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_dropdown_multiselect_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['multiselect']); ?> data-name="wpb_dropdown_multiselect">
									<table class="wpb_form_options">
										<tr>
											<th><?php esc_html_e('Label', 'book-easy'); ?></th>
											<th><?php esc_html_e('Value', 'book-easy'); ?></th>
										</tr>
										<?php
										$labels = !empty($option['labels']) ? $option['labels'] : array('');
										foreach ( $labels as $key1 => $label ) {
											$value = !empty($option['options'][$key1]) ? $option['options'][$key1] : ''; ?>
										<tr class="wpb_field_options">
											<td><input type="text" name="wpb_dropdown_labels_<?php echo esc_attr($key); ?>[]" class="wpb_multi_options" value="<?php echo esc_attr($label); ?>" data-name="wpb_dropdown_labels" /></td>
											<td><input type="text" name="wpb_dropdown_values_<?php echo esc_attr($key); ?>[]" class="wpb_multi_options" value="<?php echo esc_attr($value); ?>" data-name="wpb_dropdown_values" /></td>
											<td>
												<span class="dashicons dashicons-plus-alt wpb_add_options"></span>
												<span class="dashicons dashicons-dismiss wpb_remove_options"></span>
											</td>
										</tr>
										<?php } ?>
									</table>
								</div>
							</span>
						<?php } else if ( !empty($option['type']) && 'number' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="number" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Number Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_number_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_number_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_number_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_number_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_number_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_number_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Min', 'book-easy'); ?></label>
									<input type="number" class="regular-text" name="wpb_number_min_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['number_min']); ?>" data-name="wpb_number_min">
									<label><?php esc_html_e('Max', 'book-easy'); ?></label>
									<input type="number" class="regular-text" name="wpb_number_max_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['number_max']); ?>" data-name="wpb_number_max">
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_number_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_number_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_number_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_number_placeholder">
								</div>
							</span>
						<?php }
						
						
						
						
						
						
						else if ( !empty($option['type']) && 'email' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="email" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Email Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_email_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_email_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_email_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_email_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_email_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_email_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_email_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_email_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_email_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_email_placeholder">
								</div>
							</span>
						<?php }
						
						
						
						else if ( !empty($option['type']) && 'password' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="password" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Password Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_password_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_password_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_passowrd_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_password_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_password_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_password_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_password_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_password_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_password_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_password_placeholder">
								</div>
							</span>
						<?php }
						
						
						
						
						
						
						else if ( !empty($option['type']) && 'date' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="date" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Date Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_date_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_date_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_date_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_date_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_date_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_date_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_date_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_date_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_date_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_date_placeholder">
								</div>
							</span>
						<?php }
						
						
						
						
						else if ( !empty($option['type']) && 'time' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="time" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Time Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_time_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_number_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_time_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_time_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_time_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_time_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_time_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_time_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_time_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_time_placeholder">
								</div>
							</span>
						<?php }
						
						
						
						
						else if ( !empty($option['type']) && 'url' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="url" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('URL Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_url_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_url_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_url_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_url_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_url_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_url_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_url_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_url_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_url_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_url_placeholder">
								</div>
							</span>
						<?php }
						
						
						
						
						else if ( !empty($option['type']) && 'tel' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="tel" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Tel Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_tel_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_tel_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_tel_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_tel_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_tel_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_tel_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_tel_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_tel_required">
									<label><?php esc_html_e('Placeholder', 'book-easy'); ?></label>
									<input type="text" class="regular-text" name="wpb_tel_placeholder_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['placeholder']); ?>" data-name="wpb_tel_placeholder">
								</div>
							</span>
						<?php }
						
						
						
						
						else if ( !empty($option['type']) && 'button' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="button" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Button Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_button_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_button_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_button_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_button_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_button_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_button_desc"><?php esc_html_e($option['description']); ?></textarea>
								</div>
							</span>
						<?php }
						
						
						
						
						else if ( !empty($option['type']) && 'color' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="color" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Color Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_color_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_color_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_color_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_color_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_color_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_color_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_color_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_color_required">
								</div>
							</span>
						<?php }
						
						
						
						
						else if ( !empty($option['type']) && 'range' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="range" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Range Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_range_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_range_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_range_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_range_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_range_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_range_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Min', 'book-easy'); ?></label>
									<input type="number" class="regular-text" name="wpb_range_min_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['number_min']); ?>" data-name="wpb_range_min">
									<label><?php esc_html_e('Max', 'book-easy'); ?></label>
									<input type="number" class="regular-text" name="wpb_range_max_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['number_max']); ?>" data-name="wpb_range_max">
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_range_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_range_required">
								</div>
							</span>
						<?php }
						
						
						
						
						else if ( !empty($option['type']) && 'reset' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="reset" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Reset Fields', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_reset_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_reset_label" />
									<label><?php esc_html_e('Field Width', 'book-easy'); ?></label>
									<select name="wpb_reset_width_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_reset_width">
										<option value="full" <?php selected('full', $option['width']); ?>><?php esc_html_e('Full', 'book-easy'); ?></option>
										<option value="half" <?php selected('half', $option['width']); ?>><?php esc_html_e('Half', 'book-easy'); ?></option>
									</select>
								</div>
							</span>
						<?php }
						
						
						
						
						else if ( !empty($option['type']) && 'checkbox' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="checkbox" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Checkboxes', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_checkbox_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_checkbox_label" />
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_checkbox_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_checkbox_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_checkbox_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_checkbox_required">
									<table class="wpb_form_options">
										<tr>
											<th><?php esc_html_e('Label', 'book-easy'); ?></th>
											<th><?php esc_html_e('Value', 'book-easy'); ?></th>
										</tr>
										<?php
										$lables = !empty($option['labels']) ? $option['labels'] : array('');
										foreach ( $lables as $key1 => $label ) {
											$value = !empty($option['options'][$key1]) ? $option['options'][$key1] : ''; ?>
										<tr class="wpb_field_options">
											<td><input type="text" name="wpb_checkbox_labels_<?php echo esc_attr($key); ?>[]" class="wpb_multi_options" data-name="wpb_checkbox_labels" value="<?php echo esc_attr($label); ?>" /></td>
											<td><input type="text" name="wpb_checkbox_options_<?php echo esc_attr($key); ?>[]" class="wpb_multi_options" data-name="wpb_checkbox_options" value="<?php echo esc_attr($value); ?>" /></td>
											<td><span class="dashicons dashicons-plus-alt wpb_add_options"></span>
												<span class="dashicons dashicons-dismiss wpb_remove_options"></span>
											</td>
										</tr>
										<?php } ?>
									</table>
								</div>
							</span>
						<?php } else if ( !empty($option['type']) && 'radio' == $option['type'] ) { ?>
							<span id="wpb_drag_<?php echo esc_attr($key); ?>" class="drag wpb-content-box">
								<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
								<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="radio" data-name="wpb_type">
								<div class="endpoint_header">
									<div class="wpb_header_text"><?php esc_html_e('Radio Buttons', 'book-easy'); ?></div>
									<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
								</div>
								<div class="add_content_endpoint wpb-content">
									<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
									<input type="text" name="wpb_radio_label_<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($option['label']); ?>" class="regular-text" data-name="wpb_radio_label" />
									<label><?php esc_html_e('Description ', 'book-easy'); ?></label>
									<textarea name="wpb_radio_desc_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_radio_desc"><?php esc_html_e($option['description']); ?></textarea>
									<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
									<input type="checkbox" class="regular-text" name="wpb_radio_required_<?php echo esc_attr($key); ?>" value="yes" <?php checked('yes', $option['required']); ?> data-name="wpb_radio_required">
									<table class="wpb_form_options">
										<tr>
											<th><?php esc_html_e('Label', 'book-easy'); ?></th>
											<th><?php esc_html_e('Value', 'book-easy'); ?></th>
										</tr>
										<?php
                                        $labels = !empty($option['labels']) ? $option['labels'] : array('');
										foreach ( $labels as $key1 => $label ) {
											$value = !empty($option['options'][$key1]) ? $option['options'][$key1] : ''; ?>
										<tr class="wpb_field_options">
											<td><input type="text" name="wpb_radio_labels_<?php echo esc_attr($key); ?>[]" class="wpb_multi_options" data-name="wpb_radio_labels" value="<?php echo esc_attr($label); ?>" /></td>
											<td><input type="text" name="wpb_radio_options_<?php echo esc_attr($key); ?>[]" class="wpb_multi_options" data-name="wpb_radio_options" value="<?php echo esc_attr($value); ?>" /></td>
											<td><span class="dashicons dashicons-plus-alt wpb_add_options"></span>
												<span class="dashicons dashicons-dismiss wpb_remove_options"></span>
											</td>
										</tr>
										<?php } ?>
									</table>
								</div>
							</span>
						<?php } else if ( !empty($option['type']) && 'file' == $option['type'] ) { ?>
								<span id="drag3" class="wpb_drag wpb-content-box">
									<input type="hidden" class="wpb_configs" name="wpb_config[]" value="<?php echo esc_attr($key); ?>">
									<input type="hidden" class="wpb_type" name="wpb_type_<?php echo esc_attr($key); ?>" value="file" data-name="wpb_type">
									<div class="endpoint_header">
										<div class="wpb_header_text"><?php esc_html_e('File Upload', 'book-easy'); ?></div>
										<div class="endpoint_remove"><span class="dashicons dashicons-no-alt"></span></div>
									</div>
									<div class="add_content_endpoint wpb-content">
										<label><?php esc_html_e('Field Label', 'book-easy'); ?></label>
										<input type="text" name="wpb_file_label_<?php echo esc_attr($key); ?>" class="regular-text" value="<?php echo esc_attr($option['label']); ?>" data-name="wpb_file_label" />
										<label><?php esc_html_e('Description', 'book-easy'); ?></label>
										<textarea name="wpb_file_description_<?php echo esc_attr($key); ?>" class="regular-text" data-name="wpb_file_description"><?php esc_html_e($option['description']); ?></textarea>
										<label><?php esc_html_e('Required?', 'book-easy'); ?></label>
										<input type="checkbox" name="wpb_file_required_<?php echo esc_attr($key); ?>" data-name="wpb_file_required" value="yes" <?php checked('yes', $option['required']); ?> />
									</div>
			                    </span>
							<?php } else {
							continue;
						}
					}
				} ?>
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
                if ( isset($_POST['wpb_config']) ) {
                    $tabs = wpb_clean($_POST['wpb_config']);
                    $options = array();
                    if ( !empty($tabs) ) {
                        foreach ( $tabs as $tab ) {
                            $option = array();
							if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'select' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'select';
                                $option['label'] = !empty($_POST['wpb_dropdown_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_dropdown_label_' . esc_attr($tab)]) : '';
								  $option['width'] = !empty($_POST['wpb_dropdown_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_dropdown_width_' . esc_attr($tab)]) : '';
                                $option['description'] = !empty($_POST['wpb_dropdown_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_dropdown_desc_' . esc_attr($tab)]) : '';
								$option['required'] = !empty($_POST['wpb_dropdown_required_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_dropdown_required_' . esc_attr($tab)]) : '';
								$option['multiselect'] = !empty($_POST['wpb_dropdown_multiselect_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_dropdown_multiselect_' . esc_attr($tab)]) : '';
								$option['labels'] = !empty($_POST['wpb_dropdown_labels_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_dropdown_labels_' . esc_attr($tab)]) : array();
								$option['options'] = !empty($_POST['wpb_dropdown_values_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_dropdown_values_' . esc_attr($tab)]) : array();
                                $options[] = $option;
							} else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'text' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'text';
                                $option['label'] = !empty($_POST['wpb_text_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_text_label_' . esc_attr($tab)]) : '';
								 $option['width'] = !empty($_POST['wpb_text_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_text_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_text_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_text_desc_' . esc_attr($tab)]) : '';
								$option['text_min'] = !empty($_POST['wpb_text_min_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_text_min_' . esc_attr($tab)]) : '';
                                $option['text_max'] = !empty($_POST['wpb_text_max_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_text_max_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_text_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_text_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_text_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_text_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							} else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'textarea' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'textarea';
                                $option['label'] = !empty($_POST['wpb_textarea_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_textarea_label_' . esc_attr($tab)]) : '';
								$option['width'] = !empty($_POST['wpb_textarea_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_textarea_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_textarea_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_textarea_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_textarea_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_textarea_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_textarea_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_textarea_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							} else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'number' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'number';
                                $option['label'] = !empty($_POST['wpb_number_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_number_label_' . esc_attr($tab)]) : '';
								  $option['width'] = !empty($_POST['wpb_number_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_number_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_number_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_number_desc_' . esc_attr($tab)]) : '';
								$option['number_min'] = !empty($_POST['wpb_number_min_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_number_min_' . esc_attr($tab)]) : '';
                                $option['number_max'] = !empty($_POST['wpb_number_max_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_number_max_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_number_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_number_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_number_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_number_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'email' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'email';
                                $option['label'] = !empty($_POST['wpb_email_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_email_label_' . esc_attr($tab)]) : '';
								 $option['width'] = !empty($_POST['wpb_email_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_email_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_email_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_email_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_email_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_email_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_email_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_number_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'password' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'password';
                                $option['label'] = !empty($_POST['wpb_password_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_password_label_' . esc_attr($tab)]) : '';
								  $option['width'] = !empty($_POST['wpb_password_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_password_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_password_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_password_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_password_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_password_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_password_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_password_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'date' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'date';
                                $option['label'] = !empty($_POST['wpb_date_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_date_label_' . esc_attr($tab)]) : '';
								  $option['width'] = !empty($_POST['wpb_date_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_date_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_date_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_date_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_date_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_date_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_date_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_date_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'time' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'time';
                                $option['label'] = !empty($_POST['wpb_time_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_time_label_' . esc_attr($tab)]) : '';
								   $option['width'] = !empty($_POST['wpb_time_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_time_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_time_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_time_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_time_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_time_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_time_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_time_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'url' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'url';
                                $option['label'] = !empty($_POST['wpb_url_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_url_label_' . esc_attr($tab)]) : '';
								  $option['width'] = !empty($_POST['wpb_url_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_url_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_url_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_url_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_url_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_url_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_url_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_url_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'tel' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'tel';
                                $option['label'] = !empty($_POST['wpb_tel_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_tel_label_' . esc_attr($tab)]) : '';
								   $option['width'] = !empty($_POST['wpb_tel_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_tel_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_tel_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_tel_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_tel_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_tel_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_tel_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_tel_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'button' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'button';
                                $option['label'] = !empty($_POST['wpb_button_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_button_label_' . esc_attr($tab)]) : '';
								  $option['width'] = !empty($_POST['wpb_button_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_button_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_button_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_button_desc_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'color' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'color';
                                $option['label'] = !empty($_POST['wpb_color_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_color_label_' . esc_attr($tab)]) : '';
								 $option['width'] = !empty($_POST['wpb_color_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_color_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_color_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_color_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_color_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_color_required_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'range' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'range';
                                $option['label'] = !empty($_POST['wpb_range_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_range_label_' . esc_attr($tab)]) : '';
								   $option['width'] = !empty($_POST['wpb_range_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_range_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_range_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_range_desc_' . esc_attr($tab)]) : '';
								$option['number_min'] = !empty($_POST['wpb_range_min_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_range_min_' . esc_attr($tab)]) : '';
                                $option['number_max'] = !empty($_POST['wpb_range_max_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_range_max_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_range_required_' . esc_attr($tab)]) ? wp_kses_post($_POST['wpb_range_required_' . esc_attr($tab)]) : '';
                                $option['placeholder'] = !empty($_POST['wpb_range_placeholder_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_range_placeholder_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							
							 else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'reset' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'reset';
                                $option['label'] = !empty($_POST['wpb_reset_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_reset_label_' . esc_attr($tab)]) : '';
								  $option['width'] = !empty($_POST['wpb_reset_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_reset_width_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							}
							
							
							
							
							else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'checkbox' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'checkbox';
                                $option['label'] = !empty($_POST['wpb_checkbox_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_checkbox_label_' . esc_attr($tab)]) : '';
								  $option['width'] = !empty($_POST['wpb_checkbox_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_checkbox_width_' . esc_attr($tab)]) : '';
                                $option['description'] = !empty($_POST['wpb_checkbox_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_checkbox_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_checkbox_required_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_checkbox_required_' . esc_attr($tab)]) : '';
								$option['labels'] = !empty($_POST['wpb_checkbox_labels_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_checkbox_labels_' . esc_attr($tab)]) : array();
								$option['options'] = !empty($_POST['wpb_checkbox_options_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_checkbox_options_' . esc_attr($tab)]) : array();
                                $options[] = $option;
							} else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'radio' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'radio';
                                $option['label'] = !empty($_POST['wpb_radio_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_radio_label_' . esc_attr($tab)]) : '';
								 $option['width'] = !empty($_POST['wpb_radio_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_radio_width_' . esc_attr($tab)]) : '';
                                $option['description'] = !empty($_POST['wpb_radio_desc_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_radio_desc_' . esc_attr($tab)]) : '';
                                $option['required'] = !empty($_POST['wpb_radio_required_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_radio_required_' . esc_attr($tab)]) : '';
								$option['labels'] = !empty($_POST['wpb_radio_labels_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_radio_labels_' . esc_attr($tab)]) : array();
								$option['options'] = !empty($_POST['wpb_radio_options_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_radio_options_' . esc_attr($tab)]) : array();
                                $options[] = $option;
							} else if ( !empty($_POST['wpb_type_' . esc_attr($tab)]) && 'file' == wpb_clean($_POST['wpb_type_' . esc_attr($tab)]) ) {
                                $option['type'] = 'file';
								$option['label'] = !empty($_POST['wpb_file_label_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_file_label_' . esc_attr($tab)]) : '';
								$option['width'] = !empty($_POST['wpb_file_width_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_file_width_' . esc_attr($tab)]) : '';
								$option['description'] = !empty($_POST['wpb_file_description_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_file_description_' . esc_attr($tab)]) : '';
								$option['required'] = !empty($_POST['wpb_file_required_' . esc_attr($tab)]) ? wpb_clean($_POST['wpb_file_required_' . esc_attr($tab)]) : '';
                                $options[] = $option;
							} else {
                                continue;
							}
                        }
                        update_post_meta($post_id, 'wpb_fields_configs', $options);
                    } else {
                        update_post_meta($post_id, 'wpb_fields_configs', array());
                    }
                }
            }
        }
 	}
 	new Booking_Create_Forms();
}