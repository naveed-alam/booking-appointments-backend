<?php
defined( 'ABSPATH' ) || exit;
$user = wp_get_current_user();
?>
<div class="wpmajesty_user_profile_endpoints wpmajesty_account_detail">
    <form action="" method="post" class="wpmajesty_edit_profile" <?php do_action('wpmajesty_edit_account_form_tag'); ?> enctype="multipart/form-data" >
    	<?php do_action('wpmajesty_fields_begining_of_form'); ?>
    	<p class="be-fields be-fields-half">
    		<label for="account_first_name"><?php esc_html_e( 'First Name', 'booking-and-appointment' ); ?></label>
    		<input type="text" name="wpmajesty_account_first_name" class="wpmajesty_input_field" id="wpmajesty_account_first_name" autocomplete="given-name" value="<?php echo esc_attr( $user->first_name ); ?>" />
    	</p>
    	<p class="be-fields be-fields-half">
    		<label for="account_last_name"><?php esc_html_e( 'Last Name', 'booking-and-appointment' ); ?></label>
    		<input type="text" class="wpmajesty_input_field" name="wpmajesty_account_last_name" id="wpmajesty_account_last_name" autocomplete="family-name" value="<?php echo esc_attr( $user->last_name ); ?>" />
    	</p>
    	<p class="be-fields be-fields-half">
    		<label for="account_display_name"><?php esc_html_e( 'Nick Name', 'booking-and-appointment' ); ?></label>
    		<input type="text" class="wpmajesty_input_field" name="wpmajesty_account_nick_name" id="wpmajesty_account_nick_name" value="<?php echo esc_attr( $user->nickname ); ?>" />
    	</p>
    	<p class="be-fields be-fields-half">
    		<label for="wpmajesty_account_url"><?php esc_html_e('Website', 'booking-and-appointment'); ?></label>
    		<input type="url" class="wpmajesty_input_field" name="wpmajesty_account_url" id="wpmajesty_account_url" autocomplete="url" value="<?php echo esc_attr( $user->user_url ); ?>" />
    	</p>
		<p class="be-clear">
			<h5><?php esc_html_e('About Yourself', 'booking-and-appointment'); ?></h5>
			<label for="be-description"><?php esc_html_e('Biographical Info', 'booking-and-appointment' ); ?></label>
			<textarea name="be-description" class="wpmajesty_input_field" id="be-description"><?php echo esc_html( get_user_meta($user->ID, 'description', true) ); ?></textarea>
		</p>
		<p class="be-fields be-fields-half">
			<label for="password_current"><?php esc_html_e( 'Current password', 'booking-and-appointment' ); ?></label>
			<input type="password" class="wpmajesty_input_field" name="wpmajesty_password_current" id="wpmajesty_password_current" autocomplete="off" /><br>
			<span><em><?php esc_html_e('leave blank to leave unchanged', 'booking-and-appointment'); ?></em></span>
		</p>
		<p class="be-fields be-fields-half">
			<label for="password_1"><?php esc_html_e( 'New password', 'booking-and-appointment' ); ?></label>
			<input type="password" class="wpmajesty_input_field" name="wpmajesty_new_password" id="wpmajesty_new_password" autocomplete="off" /><br/>
			<span><em><?php esc_html_e('leave blank to leave unchanged', 'booking-and-appointment'); ?></em></span>
		</p>
		<?php do_action('wpmajesty_fields_end_of_form'); ?>
		<p class="wpmajesty_update_success"></p>
		<button type="submit" class="button be-button" name="wpmajesty_save_account_details"><?php esc_html_e( 'Save changes', 'booking-and-appointment' ); ?></button>
		<span class="dashicons dashicons-update wpmajesty_loading"></span>
    </form>
</div>