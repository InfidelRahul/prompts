<?php
/**
 * The template for displaying search results pages
 *
 * @package Speedx
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container">
		<div class="content-area">
			<header class="page-header">
				<h1 class="page-title">
					<?php
					/* translators: %s: search query. */
					printf( esc_html__( 'Search Results for: %s', 'speedx' ), '<span>' . get_search_query() . '</span>' );
					?>
				</h1>
			</header>

			<?php if ( have_posts() ) : ?>

				<div class="posts-grid">
					<?php
					/* Start the Loop */
					while ( have_posts() ) :
						the_post();

						/**
						 * Run the loop for the search to output the results.
						 * If you want to overload this in a child theme then include a file
						 * called content-search.php and that will be used instead.
						 */
						get_template_part( 'template-parts/content', 'search' );

					endwhile;
					?>
				</div>

				<?php
				the_posts_pagination(
					array(
						'mid_size'  => 2,
						'prev_text' => sprintf(
							'%s <span class="nav-prev-text">%s</span>',
							'<svg class="icon icon-arrow-left" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
							__( 'Previous', 'speedx' )
						),
						'next_text' => sprintf(
							'<span class="nav-next-text">%s</span> %s',
							__( 'Next', 'speedx' ),
							'<svg class="icon icon-arrow-right" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
						),
					)
				);

			else :

				get_template_part( 'template-parts/content', 'none' );

			endif;
			?>
		</div>
	</div>
</main>

<?php
get_sidebar();
get_footer();
