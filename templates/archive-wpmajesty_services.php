<?php
if ( ! defined( 'ABSPATH' ) ) exit; 
get_header();
?>

<div class="be-all-services">
    <h1>Our Services</h1>
    <div class="be-service-grid">
        <?php
		if (have_posts()) : while (have_posts()) : the_post();
		$id = get_the_ID();
		$type = get_post_meta( $id, 'wpmajesty_services_appointment_time_types', true );
		$duration = get_post_meta( $id, 'wpmajesty_interval_duration', true );
		$price = get_post_meta( $id, 'wpmajesty_service_price', true );
		$logo = get_post_meta( $id, 'wpmajesty_service_logo', true );
		$custom_schedule = get_post_meta( $id, 'wpmajesty_service_weeks_timing', true );
		$logo_url = wp_get_attachment_url( $logo );
		$banner_url = get_the_post_thumbnail_url( $id, 'full' );
		$permalink = get_the_permalink();
		?>    
			<div class="be-booking-card">
				<a href="<?php echo esc_url( $permalink ); ?>">
					<div class="be-card-banner">
						<img src="<?php echo esc_url( $banner_url ); ?>" alt="Service Banner" />
						<div class="be-card-logo">
							<img src="<?php echo esc_url( $logo_url); ?>" alt="Logo" />
						</div>
					</div>
				</a>
			  	<div class="be-card-body">
					<h3 class="be-service-title"><?php echo esc_html( get_the_title() ); ?></h3>
					<p class="be-provider">with John Coach</p>
					<div class="be-meta">
						<?php if ( $type === 'interval' ) { ?>
							<span>⏰ <?php printf( '%s %s', esc_html( $duration ), esc_html__( 'Minutes', 'booking-and-appointment' ) ); ?></span>
						<?php } else if ( $type === 'custom') {
							if ( ! empty( $custom_schedule ) ) {
								foreach( $custom_schedule as $key => $schedule ) {
									  foreach ($schedule as $slot) {
											$from = $slot['from'] ?? '';
											$to   = $slot['to'] ?? '';
										  	$price   = $slot['price'] ?? 0;
										if (!empty($from) && !empty($to)) {
											$from_ts = strtotime($from);
											$to_ts   = strtotime($to);
											$duration_minutes = ($to_ts - $from_ts) / 60;
											$time = sprintf( '<span>⏰ %s %s</span>', $duration_minutes, esc_html__( 'Minutes', 'booking-and-appointment' ) );
											break 2;
										} else {
											$time = esc_html__( 'slot has no time set', 'booking-and-appointment' );
										}
									}
								}
							}
							echo esc_html($time);
						} else {
							printf( '<span>⏰ %s</span>', esc_html__( 'A day', 'booking-and-appointment' ) );
						} ?>
					</div>
					<div class="be-footer">
						<?php if ( ! empty( $price ) ) { ?>
							<div class="be-price"><?php echo esc_html(wpmajesty_currency_format( $price )); ?></div>
						<?php } ?>
					  	<a href="<?php echo esc_url( $permalink ); ?>" class="be-btn"><?php esc_html_e( 'View Details', 'booking-and-appointment' ); ?></a>
					</div>
			  	</div>
			</div>
        <?php endwhile; endif; ?>
    </div>
</div>

<?php get_footer(); ?>