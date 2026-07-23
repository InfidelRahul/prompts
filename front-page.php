<?php
/**
 * The template for displaying the front page
 *
 * @package Speedx
 */

get_header();
?>

<main id="primary" class="site-main">
	<?php
	// Front page sections
	get_template_part( 'template-parts/section', 'hero' );
	get_template_part( 'template-parts/section', 'featured' );
	get_template_part( 'template-parts/section', 'services' );
	get_template_part( 'template-parts/section', 'latest-posts' );
	get_template_part( 'template-parts/section', 'testimonials' );
	get_template_part( 'template-parts/section', 'cta' );
	?>
</main>

<?php
get_footer();
