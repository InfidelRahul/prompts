<?php
/**
 * Template part for displaying search results
 *
 * @package Speedx
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'speedx-search-result' ); ?>>
	<header class="entry-header">
		<?php the_title( sprintf( '<h2 class="entry-title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>

		<div class="entry-meta">
			<span class="posted-on">
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo get_the_date(); ?></time>
			</span>
			<span class="byline">
				<?php the_author_posts_link(); ?>
			</span>
		</div>
	</header>

	<div class="entry-summary">
		<?php the_excerpt(); ?>
	</div>
</article>
