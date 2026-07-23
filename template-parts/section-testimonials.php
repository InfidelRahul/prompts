<?php
/**
 * Template part for displaying testimonials section
 *
 * @package Speedx
 */

$testimonials = get_theme_mod( 'speedx_testimonials', array(
	array(
		'content' => __( 'Speedx is an amazing theme! Fast, beautiful, and easy to customize.', 'speedx' ),
		'author' => __( 'John Doe', 'speedx' ),
		'role' => __( 'CEO, Company', 'speedx' ),
	),
	array(
		'content' => __( 'The best WordPress theme I have ever used. Highly recommended!', 'speedx' ),
		'author' => __( 'Jane Smith', 'speedx' ),
		'role' => __( 'Developer', 'speedx' ),
	),
	array(
		'content' => __( 'Perfect for any business website. The design is stunning.', 'speedx' ),
		'author' => __( 'Mike Johnson', 'speedx' ),
		'role' => __( 'Designer', 'speedx' ),
	),
) );
?>

<section class="testimonials-section">
	<div class="container">
		<header class="section-header">
			<h2 class="section-title"><?php esc_html_e( 'What People Say', 'speedx' ); ?></h2>
		</header>

		<div class="testimonials-grid">
			<?php if ( is_array( $testimonials ) ) : ?>
				<?php foreach ( $testimonials as $testimonial ) : ?>
					<div class="testimonial-card">
						<div class="testimonial-content">
							<svg class="icon icon-quote" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"></path></svg>
							<p><?php echo esc_html( $testimonial['content'] ); ?></p>
						</div>
						<div class="testimonial-author">
							<div class="author-info">
								<span class="author-name"><?php echo esc_html( $testimonial['author'] ); ?></span>
								<span class="author-role"><?php echo esc_html( $testimonial['role'] ); ?></span>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>
</section>
