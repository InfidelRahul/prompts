<?php
/**
 * The template for displaying sidebar
 *
 * @package Speedx
 */

if ( ! is_active_sidebar( 'sidebar-1' ) && ! is_singular() ) {
	return;
}
?>

<aside id="secondary" class="widget-area" aria-label="<?php esc_attr_e( 'Sidebar', 'speedx' ); ?>">
	<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
		<?php dynamic_sidebar( 'sidebar-1' ); ?>
	<?php endif; ?>
</aside><!-- #secondary -->
