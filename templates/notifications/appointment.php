<?php
if ( ! defined( 'ABSPATH' ) ) exit; 
$settings = get_option('wpmajesty_email_display_all_settings', array());
$body_bg_color         = ! empty($settings['wpmajesty_email_body_bg_color']) ? $settings['wpmajesty_email_body_bg_color'] : '#f5f6fa';
$body_text_color       = ! empty($settings['wpmajesty_email_body_text_color']) ? $settings['wpmajesty_email_body_text_color'] : '#333333';
$header_bg_color       = ! empty($settings['wpmajesty_email_header_bg_color']) ? $settings['wpmajesty_email_header_bg_color'] : '#ffffff';
$header_text_color     = ! empty($settings['wpmajesty_email_header_text_color']) ? $settings['wpmajesty_email_header_text_color'] : '#111111';
$template_border_color = ! empty($settings['wpmajesty_email_border_color']) ? $settings['wpmajesty_email_border_color'] : '#e5e7eb';
$footer_bg_color       = ! empty($settings['wpmajesty_email_footer_bg_color']) ? $settings['wpmajesty_email_footer_bg_color'] : '#f9fafb';
$footer_text_color     = ! empty($settings['wpmajesty_email_footer_text_color']) ? $settings['wpmajesty_email_footer_text_color'] : '#666666';
?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title><?php echo esc_html( $subject ?? '' ); ?></title>
	</head>
	<body style="margin:0; padding:0; background-color: <?php echo esc_attr($body_bg_color); ?>; font-family: Arial, sans-serif;">

	<!-- OUTER WRAPPER -->
		<table width="100%" cellpadding="0" cellspacing="0" style="background-color: <?php echo esc_attr($body_bg_color); ?>; padding: 30px 0;">
			<tr>
				<td align="center">
					<table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border:1px solid <?php echo esc_attr($template_border_color); ?>; border-radius:8px; overflow:hidden;">
						<tr>
							<td style="background: <?php echo esc_attr($header_bg_color); ?>; text-align:center; padding:20px; border-bottom:1px solid <?php echo esc_attr($template_border_color); ?>; color: <?php echo esc_attr($header_text_color); ?>;">
							<?php
							$logo_id = ! empty($settings['wpmajesty_email_logo']) ? $settings['wpmajesty_email_logo'] : '';
							if ( $logo_id ) {
								$logo_url = wp_get_attachment_url($logo_id);
								if ( $logo_url ) {
									echo '<img src="'.esc_url($logo_url).'" style="max-width:180px; margin-bottom:10px;" width="70" />';
								}
							}
							$header_text = ! empty($settings['wpmajesty_email_header_text']) ? $settings['wpmajesty_email_header_text'] : '';
							if ( $header_text ) {
								echo '<div style="font-size:18px; font-weight:600;">'.wp_kses_post($header_text).'</div>';
							}
							?>
							</td>
						</tr>
						<tr>
							<td style="padding:25px; color: <?php echo esc_attr($body_text_color); ?>; font-size:15px; line-height:1.6;">
							<?php echo wp_kses_post($appointment_data); ?>
							</td>
						</tr>
						<?php
						$footer_text = ! empty($settings['wpmajesty_email_footer_text']) ? $settings['wpmajesty_email_footer_text'] : '';
						if ( $footer_text ) :
						?>
						<tr>
							<td style="background: <?php echo esc_attr($footer_bg_color); ?>; text-align:center; padding:15px; font-size:13px; color: <?php echo esc_attr($footer_text_color); ?>; border-top:1px solid <?php echo esc_attr($template_border_color); ?>;">
							<?php echo wp_kses_post($footer_text); ?>
							</td>
						</tr>
						<?php endif; ?>
					</table>
				</td>
			</tr>
		</table>
	</body>
</html>