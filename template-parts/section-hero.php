<?php
/**
 * Template part for displaying hero section
 *
 * @package Speedx
 */

$hero_title = get_theme_mod( 'speedx_hero_title', __( 'Welcome to Speedx', 'speedx' ) );
$hero_subtitle = get_theme_mod( 'speedx_hero_subtitle', __( 'Fast, Modern, and Beautiful WordPress Theme', 'speedx' ) );
$hero_button_text = get_theme_mod( 'speedx_hero_button_text', __( 'Get Started', 'speedx' ) );
$hero_button_url = get_theme_mod( 'speedx_hero_button_url', '#' );
$hero_image = get_theme_mod( 'speedx_hero_image' );
?>

<section class="hero-section">
	<div class="container">
		<div class="hero-content">
			<h1 class="hero-title"><?php echo esc_html( $hero_title ); ?></h1>
			<p class="hero-subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
			<?php if ( $hero_button_text && $hero_button_url ) : ?>
				<a href="<?php echo esc_url( $hero_button_url ); ?>" class="hero-button">
					<?php echo esc_html( $hero_button_text ); ?>
				</a>
			<?php endif; ?>
		</div>
		<?php if ( $hero_image ) : ?>
			<div class="hero-image">
				<img src="<?php echo esc_url( $hero_image ); ?>" alt="<?php echo esc_attr( $hero_title ); ?>">
			</div>
		<?php endif; ?>
	</div>
</section>
