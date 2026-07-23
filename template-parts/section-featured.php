<?php
/**
 * Template part for displaying featured section
 *
 * @package Speedx
 */

$featured_args = array(
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
	'meta_key'       => '_thumbnail_id',
);

$featured_posts = new WP_Query( $featured_args );

if ( $featured_posts->have_posts() ) :
	?>
	<section class="featured-section">
		<div class="container">
			<header class="section-header">
				<h2 class="section-title"><?php esc_html_e( 'Featured Posts', 'speedx' ); ?></h2>
			</header>

			<div class="featured-grid">
				<?php while ( $featured_posts->have_posts() ) : ?>
					<?php $featured_posts->the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'featured-post' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="featured-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true">
								<?php the_post_thumbnail( 'large' ); ?>
							</a>
						<?php endif; ?>

						<div class="featured-content">
							<header class="entry-header">
								<?php the_title( '<h3 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h3>' ); ?>
							</header>

							<div class="entry-meta">
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo get_the_date(); ?></time>
							</div>

							<div class="entry-summary">
								<?php wp_trim_words( get_the_excerpt(), 25 ); ?>
							</div>

							<footer class="entry-footer">
								<a href="<?php the_permalink(); ?>" class="read-more-link">
									<?php esc_html_e( 'Read More', 'speedx' ); ?>
								</a>
							</footer>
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
