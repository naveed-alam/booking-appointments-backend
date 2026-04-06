<?php
defined( 'ABSPATH' ) || exit;
$user = wp_get_current_user();
?>
<div class="be_user_profile_endpoints be_account_detail">
    <form action="" method="post" class="be_edit_profile" <?php do_action('be_edit_account_form_tag'); ?> enctype="multipart/form-data" >
    	<?php do_action('be_fields_begining_of_form'); ?>
    	<p class="be-fields be-fields-half">
    		<label for="account_first_name"><?php esc_html_e( 'First Name', 'book-easy' ); ?></label>
    		<input type="text" name="be_account_first_name" class="be_input_field" id="be_account_first_name" autocomplete="given-name" value="<?php echo esc_attr( $user->first_name ); ?>" />
    	</p>
    	<p class="be-fields be-fields-half">
    		<label for="account_last_name"><?php esc_html_e( 'Last Name', 'book-easy' ); ?></label>
    		<input type="text" class="be_input_field" name="be_account_last_name" id="be_account_last_name" autocomplete="family-name" value="<?php echo esc_attr( $user->last_name ); ?>" />
    	</p>
    	<p class="be-fields be-fields-half">
    		<label for="account_display_name"><?php esc_html_e( 'Nick Name', 'book-easy' ); ?></label>
    		<input type="text" class="be_input_field" name="be_account_nick_name" id="be_account_nick_name" value="<?php echo esc_attr( $user->nickname ); ?>" />
    	</p>
    	<p class="be-fields be-fields-half">
    		<label for="be_account_url"><?php esc_html_e('Website', 'book-easy'); ?></label>
    		<input type="url" class="be_input_field" name="be_account_url" id="be_account_url" autocomplete="url" value="<?php echo esc_attr( $user->user_url ); ?>" />
    	</p>
		<p class="be-clear">
			<h5><?php esc_html_e('About Yourself', 'book-easy'); ?></h5>
			<label for="be-description"><?php esc_html_e('Biographical Info', 'book-easy' ); ?></label>
			<textarea name="be-description" class="be_input_field" id="be-description"><?php esc_html_e( get_user_meta($user->ID, 'description', true) ); ?></textarea>
		</p>
		<p class="be-fields be-fields-half">
			<label for="password_current"><?php esc_html_e( 'Current password', 'book-easy' ); ?></label>
			<input type="password" class="be_input_field" name="be_password_current" id="be_password_current" autocomplete="off" /><br>
			<span><em><?php esc_html_e('leave blank to leave unchanged', 'book-easy'); ?></em></span>
		</p>
		<p class="be-fields be-fields-half">
			<label for="password_1"><?php esc_html_e( 'New password', 'book-easy' ); ?></label>
			<input type="password" class="be_input_field" name="be_new_password" id="be_new_password" autocomplete="off" /><br/>
			<span><em><?php esc_html_e('leave blank to leave unchanged', 'book-easy'); ?></em></span>
		</p>
		<?php do_action('be_fields_end_of_form'); ?>
		<p class="be_update_success"></p>
		<button type="submit" class="button be-button" name="be_save_account_details"><?php esc_html_e( 'Save changes', 'book-easy' ); ?></button>
		<span class="dashicons dashicons-update be_loading"></span>
    </form>
</div>