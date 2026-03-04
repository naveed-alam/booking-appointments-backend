<?php
if( !defined( 'ABSPATH' ) ) {
    die();
}
if ( !function_exists('be_currency_format') ) {
	function be_currency_format( $price = '' ) {
		$currency_symbol = get_option('be_currency_symbol');
		$currency_symbol = !empty($currency_symbol) ? $currency_symbol : '$';
		if ( 'right' == get_option('be_currency_position') ) {
			$price = sprintf('%s%s', $price, $currency_symbol);
		} else {
			$price = sprintf('%s%s', $currency_symbol, $price);
		}
		return $price;
	}
}
if ( !function_exists('be_currencies') ) {
function be_currencies() {
	return array(
		'United Arab Emirates Dirham' => array('currency_name' =>'United Arab Emirates Dirham', 'currency_symbol' => 'د.إ'),
		'Australian Dollars' => array('currency_name' =>'Australian Dollars', 'currency_symbol' => '$'),
		'Brazilian Real' => array('currency_name' =>'Brazilian Real', 'currency_symbol' => 'R$'),
		'Bulgarian Lev' => array('currency_name' =>'Bulgarian Lev', 'currency_symbol' => 'лв.'),
		'Canadian Dollars' => array('currency_name' =>'Canadian Dollars', 'currency_symbol' => '$'),
		'Chilean Peso' => array('currency_name' =>'Chilean Peso', 'currency_symbol' => '$'),
		'Chinese Yuan' => array('currency_name' =>'Chinese Yuan', 'currency_symbol' => '¥'),
		'Czech Koruna' => array('currency_name' =>'Czech Koruna', 'currency_symbol' => 'Kč'),
		'Danish Krone' => array('currency_name' =>'Danish Krone', 'currency_symbol' => 'kr'),
		'Euros' => array('currency_name' =>'Euros', 'currency_symbol' => '€'),
		'Hong Kong Dollar' => array('currency_name' =>'Hong Kong Dollar', 'currency_symbol' => '$'),
		'Croatia kuna' => array('currency_name' =>'Croatia kuna', 'currency_symbol' => 'Kn'),
		'Hungarian Forint' => array('currency_name' =>'Hungarian Forint', 'currency_symbol' => 'Ft'),
		'Icelandic krona' => array('currency_name' =>'Icelandic krona', 'currency_symbol' => 'Kr.'),
		'Indonesia Rupiah' => array('currency_name' =>'Indonesia Rupiah', 'currency_symbol' => 'Rp'),
		'Indian Rupee' => array('currency_name' =>'Indian Rupee ', 'currency_symbol' => 'Rs.'),
		'Israeli Shekel' => array('currency_name' =>'Israeli Shekel', 'currency_symbol' => '₪'),
		'Japanese Yen' => array('currency_name' =>'Japanese Yen', 'currency_symbol' => '¥'),
		'South Korean Won' => array('currency_name' =>'South Korean Won', 'currency_symbol' => '₩'),
		'Malaysian Ringgits' => array('currency_name' =>'Malaysian Ringgits', 'currency_symbol' => 'RM'),
		'Mexican Peso' => array('currency_name' =>'Mexican Peso', 'currency_symbol' => '$'),
		'Nigerian Naira' => array('currency_name' =>'Nigerian Naira', 'currency_symbol' => '₦'),
		'Norwegian Krone' => array('currency_name' =>'Norwegian Krone', 'currency_symbol' => 'kr'),
		'New Zealand Dollar' => array('currency_name' =>'New Zealand Dollar', 'currency_symbol' => '$'),																	
		'Philippine Pesos' => array('currency_name' =>'Philippine Pesos', 'currency_symbol' => '₱'),
		'Pounds Sterling' => array('currency_name' =>'Pounds Sterling', 'currency_symbol' => '£'),
		'Romanian Leu' => array('currency_name' =>'Romanian Leu', 'currency_symbol' => 'lei'),
		'Russian Ruble' => array('currency_name' =>'Russian Ruble', 'currency_symbol' => 'руб.'),
		'Singapore Dollar' => array('currency_name' =>'Singapore Dollar', 'currency_symbol' => '$'),
		'South African rand' => array('currency_name' =>'South African rand ', 'currency_symbol' => 'R'),
		'Swedish Krona' => array('currency_name' =>'Swedish Krona', 'currency_symbol' => 'kr'),
		'Swiss Franc' => array('currency_name' =>'Swiss Franc', 'currency_symbol' => 'CHF'),
		'Taiwan New Dollars' => array('currency_name' =>'Bulgarian Lev', 'currency_symbol' => 'NT$'),
		'Thai Baht' => array('currency_name' =>'Thai Baht', 'currency_symbol' => '฿'),
		'Turkish Lira' => array('currency_name' =>'Turkish Lira', 'currency_symbol' => 'TL'),
		'US Dollars' => array('currency_name' =>'US Dollars', 'currency_symbol' => '$'),
		'Vietnamese Dong' => array('currency_name' =>'Vietnamese Dong', 'currency_symbol' => '₫')
	);
}
}
if ( !function_exists('be_send_email') ) {
	function be_send_email( $appointment_id, $guest_email ) {
		$email_template_settings = get_option('be_email_display_all_settings');
		$client_email_settings = get_option('be_all_email_settings');
		$provider_email_settings = get_option('be_all_providers_email_settings');
		$provider_id = get_post_meta($appointment_id, 'be_appointment_provider_id', true);
		$date = get_post_meta($appointment_id, 'be_appointment_booking_date', true);
		$capacity = get_post_meta($appointment_id, 'be_appointment_booking_quantity', true);
		$start_time = get_post_meta($appointment_id, 'be_appointment_booking_date_slot_from_time', true);
		$end_time = get_post_meta($appointment_id, 'be_appointment_booking_date_slot_to_time', true);
		$time = sprintf('%s - %s', $start_time, $end_time);
		$appointment_status = get_post_meta($appointment_id, 'be_appointment_status', true);
		$current_user_id = get_post_meta($appointment_id, 'be_appointment_user', true);
		$current_user = get_user_by('id', $current_user_id);
		$provider_user_id = get_post_meta($provider_id, 'be_provider_user', true);
		$provider_user = get_user_by('id', $provider_user_id);
		$headers[] = 'Content-Type: text/html; charset=UTF-8';
		$from_name = !empty($email_template_settings['be_set_email_from_name']) ? $email_template_settings['be_set_email_from_name'] : ''; 
		$from_email = !empty($email_template_settings['be_set_from_email']) ? $email_template_settings['be_set_from_email'] : ''; 
		$headers[] = 'From: ' . $from_name . ' <' . $from_email . '>';
		if ( 'pending' == $appointment_status ) {
			$client_status = !empty($client_email_settings['client_appointment_pending_email_enable']) ? $client_email_settings['client_appointment_pending_email_enable'] : '';
			$client_subject = !empty($client_email_settings['client_appointment_pending_email_subject']) ? $client_email_settings['client_appointment_pending_email_subject'] : '';
			$client_email_body = !empty($client_email_settings['client_appointment_pending_email_body']) ? $client_email_settings['client_appointment_pending_email_body'] : '';
			$provider_status = !empty($provider_email_settings['provider_appointment_pending_email_enable']) ? $provider_email_settings['provider_appointment_pending_email_enable'] : '';
			$provider_subject = !empty($provider_email_settings['provider_appointment_pending_email_subject']) ? $provider_email_settings['provider_appointment_pending_email_subject'] : '';
			$provider_email_body = !empty($provider_email_settings['provider_appointment_pending_email_body']) ? $provider_email_settings['provider_appointment_pending_email_body'] : '';
		} else if ( 'processing' == $appointment_status ) {
			$client_status = !empty($client_email_settings['client_appointment_processing_email_enable']) ? $client_email_settings['client_appointment_processing_email_enable'] : '';
			$client_subject = !empty($client_email_settings['client_appointment_processing_email_subject']) ? $client_email_settings['client_appointment_processing_email_subject'] : '';
			$client_email_body = !empty($client_email_settings['client_appointment_processing_email_body']) ? $client_email_settings['client_appointment_processing_email_body'] : '';
			$provider_status = !empty($provider_email_settings['provider_appointment_processing_email_enable']) ? $provider_email_settings['provider_appointment_processing_email_enable'] : '';
			$provider_subject = !empty($provider_email_settings['provider_appointment_processing_email_subject']) ? $provider_email_settings['provider_appointment_processing_email_subject'] : '';
			$provider_email_body = !empty($provider_email_settings['provider_appointment_processing_email_body']) ? $provider_email_settings['provider_appointment_processing_email_body'] : '';
		} else if ( 'confirmation' == $appointment_status ) {
			$client_status = !empty($client_email_settings['client_appointment_confirmation_email_enable']) ? $client_email_settings['client_appointment_confirmation_email_enable'] : '';
			$client_subject = !empty($client_email_settings['client_appointment_confirmation_email_subject']) ? $client_email_settings['client_appointment_confirmation_email_subject'] : '';
			$client_email_body = !empty($client_email_settings['client_appointment_confirmation_email_body']) ? $client_email_settings['client_appointment_confirmation_email_body'] : '';
			$provider_status = !empty($provider_email_settings['provider_appointment_confirmation_email_enable']) ? $provider_email_settings['provider_appointment_confirmation_email_enable'] : '';
			$provider_subject = !empty($provider_email_settings['provider_appointment_confirmation_email_subject']) ? $provider_email_settings['provider_appointment_confirmation_email_subject'] : '';
			$provider_email_body = !empty($provider_email_settings['provider_appointment_confirmation_email_body']) ? $provider_email_settings['provider_appointment_confirmation_email_body'] : '';
		} else if ( 'completed' == $appointment_status ) {
			$client_status = !empty($client_email_settings['client_appointment_completed_email_enable']) ? $client_email_settings['client_appointment_completed_email_enable'] : '';
    		$client_subject = !empty($client_email_settings['client_appointment_completed_email_subject']) ? $client_email_settings['client_appointment_completed_email_subject'] : '';
    		$client_email_body = !empty($client_email_settings['client_appointment_completed_email_body']) ? $client_email_settings['client_appointment_completed_email_body'] : '';
    		$provider_status = !empty($provider_email_settings['provider_appointment_completed_email_enable']) ? $provider_email_settings['provider_appointment_completed_email_enable'] : '';
    		$provider_subject = !empty($provider_email_settings['provider_appointment_completed_email_subject']) ? $provider_email_settings['provider_appointment_completed_email_subject'] : '';
    		$provider_email_body = !empty($provider_email_settings['provider_appointment_completed_email_body']) ? $provider_email_settings['provider_appointment_completed_email_body'] : '';
		} else if ( 'cancelled' == $appointment_status ) {
			$client_status = !empty($client_email_settings['client_appointment_cancelled_email_enable']) ? $client_email_settings['client_appointment_cancelled_email_enable'] : '';
    		$client_subject = !empty($client_email_settings['client_appointment_cancelled_email_subject']) ? $client_email_settings['client_appointment_cancelled_email_subject'] : '';
    		$client_email_body = !empty($client_email_settings['client_appointment_cancelled_email_body']) ? $client_email_settings['client_appointment_cancelled_email_body'] : '';
    		$provider_status = !empty($provider_email_settings['provider_appointment_cancelled_email_enable']) ? $provider_email_settings['provider_appointment_cancelled_email_enable'] : '';
    		$provider_subject = !empty($provider_email_settings['provider_appointment_cancelled_email_subject']) ? $provider_email_settings['provider_appointment_cancelled_email_subject'] : '';
   			$provider_email_body = !empty($provider_email_settings['provider_appointment_cancelled_email_body']) ? $provider_email_settings['provider_appointment_cancelled_email_body'] : '';
		} else if ( 'refunded' == $appointment_status ) {
			$client_status = !empty($client_email_settings['client_appointment_refunded_email_enable']) ? $client_email_settings['client_appointment_refunded_email_enable'] : '';
    		$client_subject = !empty($client_email_settings['client_appointment_refunded_email_subject']) ? $client_email_settings['client_appointment_refunded_email_subject'] : '';
    		$client_email_body = !empty($client_email_settings['client_appointment_refunded_email_body']) ? $client_email_settings['client_appointment_refunded_email_body'] : '';
    		$provider_status = !empty($provider_email_settings['provider_appointment_refunded_email_enable']) ? $provider_email_settings['provider_appointment_refunded_email_enable'] : '';
    		$provider_subject = !empty($provider_email_settings['provider_appointment_refunded_email_subject']) ? $provider_email_settings['provider_appointment_refunded_email_subject'] : '';
    		$provider_email_body = !empty($provider_email_settings['provider_appointment_refunded_email_body']) ? $provider_email_settings['provider_appointment_refunded_email_body'] : '';
		} else if ( 'failed' == $appointment_status ) {
			$client_status = !empty($client_email_settings['client_appointment_failed_email_enable']) ? $client_email_settings['client_appointment_failed_email_enable'] : '';
    		$client_subject = !empty($client_email_settings['client_appointment_failed_email_subject']) ? $client_email_settings['client_appointment_failed_email_subject'] : '';
    		$client_email_body = !empty($client_email_settings['client_appointment_failed_email_body']) ? $client_email_settings['client_appointment_failed_email_body'] : '';
    		$provider_status = !empty($provider_email_settings['provider_appointment_failed_email_enable']) ? $provider_email_settings['provider_appointment_failed_email_enable'] : '';
    		$provider_subject = !empty($provider_email_settings['provider_appointment_failed_email_subject']) ? $provider_email_settings['provider_appointment_failed_email_subject'] : '';
    		$provider_email_body = !empty($provider_email_settings['provider_appointment_failed_email_body']) ? $provider_email_settings['provider_appointment_failed_email_body'] : '';
		}
		$client_name = !empty($current_user->display_name) ? $current_user->display_name : $guest_email;
		$provider_user_name = !empty($provider_user->display_name) ? $provider_user->display_name : '';
		$client_email_body = str_replace('{appointment_client}', $client_name, $client_email_body);
		$client_email_body = str_replace('{appointment_status}', $appointment_status, $client_email_body);
		$client_email_body = str_replace('{appointment_date}', $date, $client_email_body);
		$client_email_body = str_replace('{appointment_time}', $time, $client_email_body);
		$client_email_body = str_replace('{appointment_capacity}', $capacity, $client_email_body);
		$provider_email_body = str_replace('{appointment_provider}', $provider_user_name, $provider_email_body);
		$provider_email_body = str_replace('{appointment_status}', $appointment_status, $provider_email_body);
		$provider_email_body = str_replace('{appointment_link}', get_edit_post_link($appointment_id), $provider_email_body);
		$provider_email_body = str_replace('{appointment_date}', $date, $provider_email_body);
		$provider_email_body = str_replace('{appointment_time}', $time, $provider_email_body);
		$provider_email_body = str_replace('{appointment_capacity}', $capacity, $provider_email_body);
		if ( 'yes' == $client_status ) {
			$email = !empty($current_user->user_email) ? $current_user->user_email : $guest_email;
			$client_email_body = be_email_template( $client_email_body );
			wp_mail($email, $client_subject, $client_email_body, $headers);
		}
		if ( 'yes' == $provider_status ) {
			$provider_email_body = be_email_template( $provider_email_body );
			wp_mail($provider_user->user_email, $provider_subject, $provider_email_body, $headers);
		}
	}
}
if ( !function_exists('wpb_clean') ) {
    function wpb_clean( $var ) {
        if ( is_array( $var ) ) {
            return array_map( 'wpb_clean', $var );
        } else {
            return is_scalar( $var ) ? sanitize_text_field( $var ) : $var;
        }
    }
}
if ( !function_exists('be_email_template') ) {
	function be_email_template( $body_html ) {
		$settings = get_option('be_email_display_all_settings');
		$body_bg_color = !empty($settings['be_email_body_bg_color']) ? $settings['be_email_body_bg_color'] : '#fff';
		$body_text_color = !empty($settings['be_email_body_text_color']) ? $settings['be_email_body_text_color'] : '#000';
		$header_bg_color = !empty($settings['be_email_header_bg_color']) ? $settings['be_email_header_bg_color'] : '#fff';
		$header_text_color = !empty($settings['be_email_header_text_color']) ? $settings['be_email_header_text_color'] : '#000';
		$template_border_color = !empty($settings['be_email_border_color']) ? $settings['be_email_border_color'] : '#fff';
		$footer_bg_color = !empty($settings['be_email_footer_bg_color']) ? $settings['be_email_footer_bg_color'] : '#333';
		$footer_text_color = !empty($settings['be_email_footer_text_color']) ? $settings['be_email_footer_text_color'] : '#fff';
		ob_start();
		?>
		<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<title>Booking</title>	
	<link href="https://fonts.googleapis.com/css2?family=Work+Sans:ital,wght@0,100;0,300;0,400;0,500;0,700;1,600&display=swap" rel="stylesheet">
	<style>
	.be-email {
		width: 690px; 
		padding-left: 0; 
		padding-right: 0;
		font-size: 15px; 
		font-family: Arial, sans-serif; 
		line-height: 1.4em; 
		letter-spacing: -0.03em;
		margin-top: 0;
		margin-bottom: 0;
		margin-left: auto;
		margin-right: auto;
		background-color: <?php echo esc_html($body_bg_color); ?>;
		color: <?php echo esc_html($body_text_color); ?>;
	}
	.be-email-body p, .be-email-body a, .be-email-body span, .be-email-body strong{
		color: <?php echo esc_html($body_text_color); ?>;
	}
	.be-email ul {
		list-style: none;
		padding-top: 0;
		padding-bottom: 0;
		padding-left: 0;
		padding-right: 0;
		margin-top: 0;
		margin-bottom: 0;
		margin-left: 0;
		margin-right: 0;
	}
	.be-email p {
		padding-top: 0;
		padding-bottom: 0;
		padding-left: 0;
		padding-right: 0;
		margin-top: 0;
		margin-bottom: 0;
		margin-left: 0;
		margin-right: 0;
	}
	.be-email a {
		text-decoration: none;
	}
	.be-email-header, .be-email-footer {
		background-color: <?php echo esc_html($header_bg_color); ?>;
		text-align: center;
		padding-top: 15px;
		padding-bottom: 15px;
		padding-left: 15px;
		padding-right: 15px;
		color: <?php echo esc_html($header_text_color); ?>;
	}
	.be-email-header {
		border-bottom: 1px solid #eee;
	}
	.be-email-header a, .be-email-footer a {
		color: <?php echo esc_html($header_text_color); ?>;
	}
	.be-email-logo {
		max-width: 230px;
		width: auto;
		height: auto;
	}
	.be-email-header__brand {
		font-size: 21px;
		margin-top: 8px;
		margin-bottom: 8px;
		margin-left: 8px;
		margin-right: 8px;
		display: inline-block;
	}
	.be-email-body {
		padding-top: 15px;
		padding-bottom: 15px;
		padding-left: 15px;
		padding-right: 15px;
	}
	.be-email{
		border:1px solid <?php echo esc_html($template_border_color); ?>;
	}
	.be_email_header{
		text-align:center;
		background:<?php echo esc_html($header_bg_color); ?>;
		color:<?php echo esc_html($header_text_color); ?>;
		padding:10px;
	}
	.be_email_footer{
		padding:10px;
		text-align:center;
		background:<?php echo esc_html($footer_bg_color); ?>;
		color:<?php echo esc_html($footer_text_color); ?>;
	}
</style>
</head>
<body style="max-width:700px; width:100%; margin: 0 auto;">
<div class="be-email">
	<div class="be_email_header">
		<?php 
		$logo_id = !empty($settings['be_email_logo']) ? $settings['be_email_logo'] : '';
		if ( !empty($logo_id) ) { 
			$logo_url = wp_get_attachment_url($logo_id); 
			?>
			<div class="be_email_logo"><img class="be-email-logo" src="<?php echo esc_url($logo_url); ?>" /></div>
			<?php 
		}
		$header_text = !empty($settings['be_email_header_text']) ? $settings['be_email_header_text'] : '';
		if ( !empty($header_text) ) { 
			?>
			<div class="be_header_text"><?php echo wp_kses_post($header_text); ?></div>
		<?php } ?>
	</div>
	<div class="be-email-body"><?php echo $body_html; ?></div>
	<?php 
	$footer_text = !empty($settings['be_email_footer_text']) ? $settings['be_email_footer_text'] : '';
	if ( !empty($footer_text) ) { 
		?>
		<div class="be_email_footer">
			<div class="be_footer_text"><?php echo wp_kses_post( $footer_text ); ?></div>
		</div>
	<?php } ?>
</div>
</body>
</html>
<?php
		return ob_get_clean();
	}
}