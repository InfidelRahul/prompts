<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package Speedx
 */

get_header();
?>

<main id="primary" class="site-main">
	<div class="container">
		<div class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( '404 - Page Not Found', 'speedx' ); ?></h1>
			</header>

			<div class="page-content">
				<p><?php esc_html_e( 'It looks like nothing was found at this location. Maybe try a search?', 'speedx' ); ?></p>

				<?php get_search_form(); ?>

				<div class="error-suggestions">
					<h2><?php esc_html_e( 'You might want to try:', 'speedx' ); ?></h2>
					<ul>
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to Homepage', 'speedx' ); ?></a></li>
						<li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Browse Recent Posts', 'speedx' ); ?></a></li>
						<?php
						// Display some recent posts
						$recent_posts = wp_get_recent_posts(
							array(
								'numberposts' => 5,
								'post_status' => 'publish',
							)
						);
						if ( ! empty( $recent_posts ) ) :
							echo '<li>' . esc_html__( 'Read recent articles:', 'speedx' ) . '</li>';
							foreach ( $recent_posts as $post ) :
								?>
									<li><a href="<?php echo esc_url( get_permalink( $post['ID'] ) ); ?>"><?php echo esc_html( $post['post_title'] ); ?></a></li>
								<?php
							endforeach;
						endif;
						?>
					</ul>
				</div>
			</div>
		</div>
	</div>
</main>

<?php
get_footer();
