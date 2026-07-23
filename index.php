<?php
/**
 * Main template file
 *
 * This is the main template file for the Speedx theme.
 * It serves as a fallback for all requests.
 *
 * @package Speedx
 * @since 1.0.0
 */

get_header();
?>

<main id="neo-main" class="neo-main">
	<div class="neo-container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', get_post_type() );
			endwhile;

			the_posts_pagination(
				array(
					'mid_size'  => 2,
					'prev_text' => '<i class="bi bi-chevron-left"></i>',
					'next_text' => '<i class="bi bi-chevron-right"></i>',
				)
			);
		else :
			get_template_part( 'template-parts/content', 'none' );
		endif;
		?>
	</div>
</main>

<?php
get_footer();
