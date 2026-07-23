<?php
/**
 * Template part for displaying CTA (Call to Action) section
 *
 * @package Speedx
 */

$cta_title = get_theme_mod( 'speedx_cta_title', __( 'Ready to Get Started?', 'speedx' ) );
$cta_description = get_theme_mod( 'speedx_cta_description', __( 'Join thousands of satisfied users and build your website with Speedx today.', 'speedx' ) );
$cta_button_text = get_theme_mod( 'speedx_cta_button_text', __( 'Get Started Now', 'speedx' ) );
$cta_button_url = get_theme_mod( 'speedx_cta_button_url', '#' );
?>

<section class="cta-section">
	<div class="container">
		<div class="cta-content">
			<h2 class="cta-title"><?php echo esc_html( $cta_title ); ?></h2>
			<p class="cta-description"><?php echo esc_html( $cta_description ); ?></p>
			<?php if ( $cta_button_text && $cta_button_url ) : ?>
				<a href="<?php echo esc_url( $cta_button_url ); ?>" class="cta-button">
					<?php echo esc_html( $cta_button_text ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</section>
