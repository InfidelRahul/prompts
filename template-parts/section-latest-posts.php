<?php
/**
 * Template part for displaying latest posts section
 *
 * @package Speedx
 */

$latest_posts_args = array(
	'posts_per_page' => 6,
	'post_status'    => 'publish',
	'post_type'      => 'post',
);

$latest_posts = new WP_Query( $latest_posts_args );

if ( $latest_posts->have_posts() ) :
	?>
	<section class="latest-posts-section">
		<div class="container">
			<header class="section-header">
				<h2 class="section-title"><?php esc_html_e( 'Latest Posts', 'speedx' ); ?></h2>
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>" class="view-all-link">
					<?php esc_html_e( 'View All', 'speedx' ); ?>
					<svg class="icon icon-arrow-right" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
				</a>
			</header>

			<div class="posts-grid">
				<?php while ( $latest_posts->have_posts() ) : ?>
					<?php $latest_posts->the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'latest-post-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="post-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true">
								<?php the_post_thumbnail( 'medium' ); ?>
							</a>
						<?php endif; ?>

						<div class="post-content">
							<header class="entry-header">
								<?php the_title( '<h3 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>' ); ?>
							</header>

							<div class="entry-meta">
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo get_the_date(); ?></time>
							</div>

							<div class="entry-summary">
								<?php wp_trim_words( get_the_excerpt(), 20 ); ?>
							</div>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
		</div>
	</section>
	<?php
	wp_reset_postdata();
endif;
?>
