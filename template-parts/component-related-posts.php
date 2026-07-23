<?php
/**
 * Template part for displaying related posts
 *
 * @package Speedx
 */

// Get categories of current post
$categories = get_the_category();
if ( empty( $categories ) ) {
	return;
}

$category_ids = array();
foreach ( $categories as $category ) {
	$category_ids[] = $category->term_id;
}

$args = array(
	'category__in'   => $category_ids,
	'post__not_in'   => array( get_the_ID() ),
	'posts_per_page' => 3,
	'post_status'    => 'publish',
);

$related_posts = new WP_Query( $args );

if ( $related_posts->have_posts() ) :
	?>
	<div class="related-posts">
		<h2 class="related-title"><?php esc_html_e( 'Related Posts', 'speedx' ); ?></h2>
		<div class="related-grid">
			<?php while ( $related_posts->have_posts() ) : ?>
				<?php $related_posts->the_post(); ?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'related-post' ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<a class="related-thumbnail" href="<?php the_permalink(); ?>" aria-hidden="true">
							<?php the_post_thumbnail( 'medium' ); ?>
						</a>
					<?php endif; ?>
					<div class="related-content">
						<h3 class="related-title-small">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h3>
						<div class="related-meta">
							<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo get_the_date(); ?></time>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	</div>
	<?php
	wp_reset_postdata();
endif;
?>
