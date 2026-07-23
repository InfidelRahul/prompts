<?php
/**
 * Template part for displaying services section
 *
 * @package Speedx
 */

$services = get_theme_mod( 'speedx_services', array(
	array(
		'title' => __( 'Fast Performance', 'speedx' ),
		'description' => __( 'Optimized for speed and performance.', 'speedx' ),
		'icon' => 'zap',
	),
	array(
		'title' => __( 'Modern Design', 'speedx' ),
		'description' => __( 'Beautiful neomorphic design system.', 'speedx' ),
		'icon' => 'palette',
	),
	array(
		'title' => __( 'SEO Optimized', 'speedx' ),
		'description' => __( 'Built with SEO best practices.', 'speedx' ),
		'icon' => 'search',
	),
) );
?>

<section class="services-section">
	<div class="container">
		<header class="section-header">
			<h2 class="section-title"><?php esc_html_e( 'Our Services', 'speedx' ); ?></h2>
		</header>

		<div class="services-grid">
			<?php if ( is_array( $services ) ) : ?>
				<?php foreach ( $services as $service ) : ?>
					<div class="service-card">
						<div class="service-icon">
							<svg class="icon" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<?php if ( isset( $service['icon'] ) && 'zap' === $service['icon'] ) : ?>
									<polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
								<?php elseif ( isset( $service['icon'] ) && 'palette' === $service['icon'] ) : ?>
									<path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.586 7.586"></path><circle cx="11" cy="11" r="2"></circle>
								<?php else : ?>
									<circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
								<?php endif; ?>
							</svg>
						</div>
						<h3 class="service-title"><?php echo esc_html( $service['title'] ); ?></h3>
						<p class="service-description"><?php echo esc_html( $service['description'] ); ?></p>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
