<?php
if ( ! defined( 'ABSPATH' ) ) exit; 
get_header();
?>
<div class="be-service-single">
    <h1><?php the_title(); ?></h1>
    <div class="service-booking">
		<?php
		$id = get_the_ID();
		$user_id = get_current_user_id();
		$form_id = get_post_meta( $id, 'wpmajesty_service_form_id', true );
		?>
		<div id="be-booking-root" data-current_user="<?php echo esc_attr( $user_id ); ?>" data-form_id="<?php echo esc_attr( $form_id ); ?>" data-service_id="<?php echo esc_attr( $id ); ?>"></div>
    </div>
</div>
<?php get_footer(); ?>