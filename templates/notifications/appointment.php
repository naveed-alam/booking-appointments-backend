<?php
$settings              = get_option('be_email_display_all_settings');
$body_bg_color         = !empty($settings['be_email_body_bg_color']) ? $settings['be_email_body_bg_color'] : '#fff';
$body_text_color       = !empty($settings['be_email_body_text_color']) ? $settings['be_email_body_text_color'] : '#000';
$header_bg_color       = !empty($settings['be_email_header_bg_color']) ? $settings['be_email_header_bg_color'] : '#fff';
$header_text_color     = !empty($settings['be_email_header_text_color']) ? $settings['be_email_header_text_color'] : '#000';
$template_border_color = !empty($settings['be_email_border_color']) ? $settings['be_email_border_color'] : '#fff';
$footer_bg_color       = !empty($settings['be_email_footer_bg_color']) ? $settings['be_email_footer_bg_color'] : '#333';
$footer_text_color     = !empty($settings['be_email_footer_text_color']) ? $settings['be_email_footer_text_color'] : '#fff';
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
				background-color: <?php echo esc_attr($body_bg_color); ?>;
				color: <?php echo esc_attr($body_text_color); ?>;
			}
			.be-email-body p, .be-email-body a, .be-email-body span, .be-email-body strong{
				color: <?php echo esc_attr($body_text_color); ?>;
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
				background-color: <?php echo esc_attr($header_bg_color); ?>;
				text-align: center;
				padding-top: 15px;
				padding-bottom: 15px;
				padding-left: 15px;
				padding-right: 15px;
				color: <?php echo esc_attr($header_text_color); ?>;
			}
			.be-email-header {
				border-bottom: 1px solid #eee;
			}
			.be-email-header a, .be-email-footer a {
				color: <?php echo esc_attr($header_text_color); ?>;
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
				border:1px solid <?php echo esc_attr($template_border_color); ?>;
			}
			.be_email_header{
				text-align:center;
				background:<?php echo esc_attr($header_bg_color); ?>;
				color:<?php echo esc_attr($header_text_color); ?>;
				padding:10px;
			}
			.be_email_footer{
				padding:10px;
				text-align:center;
				background:<?php echo esc_attr($footer_bg_color); ?>;
				color:<?php echo esc_attr($footer_text_color); ?>;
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