<?php
/**
 * Template part for displaying author bio
 *
 * @package Speedx
 */
?>

<div class="author-bio">
	<div class="author-avatar">
		<?php echo get_avatar( get_the_author_meta( 'ID' ), 80 ); ?>
	</div>
	<div class="author-info">
		<h3 class="author-title">
			<?php
			/* translators: %s: Author name. */
			printf( esc_html__( 'About %s', 'speedx' ), get_the_author() );
			?>
		</h3>
		<p class="author-description"><?php the_author_meta( 'description' ); ?></p>
		<div class="author-links">
			<?php if ( get_the_author_meta( 'user_url' ) ) : ?>
				<a href="<?php echo esc_url( get_the_author_meta( 'user_url' ) ); ?>" class="author-website" target="_blank" rel="noopener noreferrer">
					<svg class="icon icon-link" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
					<?php esc_html_e( 'Website', 'speedx' ); ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
</div>
