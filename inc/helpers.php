<?php
/**
 * Global Helper Functions for Speedx Theme
 *
 * Provides global functions prefixed with speedx_ for common operations.
 *
 * @package Speedx
 * @since 1.0.0
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get the theme kernel instance.
 *
 * @return Speedx\Kernel The kernel instance.
 */
function speedx() {
	return Speedx\Kernel::get_instance();
}

/**
 * Get a theme option from Redux options.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value if option not set.
 * @return mixed The option value.
 */
function speedx_get_option( $key, $default = null ) {
	$options = get_option( SPEEDX_OPT_NAME, array() );
	
	if ( isset( $options[ $key ] ) ) {
		return $options[ $key ];
	}
	
	return $default;
}

/**
 * Get a post meta value with prefix.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key (without prefix).
 * @param mixed  $default Default value if meta not set.
 * @return mixed The meta value.
 */
function speedx_get_meta( $post_id, $key, $default = null ) {
	$value = get_post_meta( $post_id, SPEEDX_META_PREFIX . $key, true );
	
	if ( '' === $value || false === $value ) {
		return $default;
	}
	
	return $value;
}

/**
 * Get a builder meta value with prefix.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Meta key (without prefix).
 * @param mixed  $default Default value if meta not set.
 * @return mixed The meta value.
 */
function speedx_get_builder_meta( $post_id, $key, $default = null ) {
	$value = get_post_meta( $post_id, SPEEDX_BUILDER_META_PREFIX . $key, true );
	
	if ( '' === $value || false === $value ) {
		return $default;
	}
	
	return $value;
}

/**
 * Check if Redux Framework is active.
 *
 * @return bool True if Redux is active, false otherwise.
 */
function speedx_is_redux_active() {
	return class_exists( 'ReduxFrameworkPlugin' ) || function_exists( 'redux' );
}

/**
 * Check if WooCommerce is enabled in theme options.
 *
 * @return bool True if WooCommerce is enabled, false otherwise.
 */
function speedx_is_woocommerce_enabled() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return false;
	}
	
	return speedx_get_option( 'woocommerce_enable', true );
}

/**
 * Get the theme version.
 *
 * @return string The theme version.
 */
function speedx_get_version() {
	return SPEEDX_VERSION;
}

/**
 * Get the theme directory path.
 *
 * @return string The theme directory path.
 */
function speedx_get_dir() {
	return SPEEDX_DIR;
}

/**
 * Get the theme directory URI.
 *
 * @return string The theme directory URI.
 */
function speedx_get_uri() {
	return SPEEDX_URI;
}

/**
 * Get the theme text domain.
 *
 * @return string The text domain.
 */
function speedx_get_textdomain() {
	return SPEEDX_TEXTDOMAIN;
}

/**
 * Escape HTML output.
 *
 * @param string $content Content to escape.
 * @return string Escaped content.
 */
function speedx_esc_html( $content ) {
	return esc_html( $content );
}

/**
 * Escape attribute output.
 *
 * @param string $content Content to escape.
 * @return string Escaped content.
 */
function speedx_esc_attr( $content ) {
	return esc_attr( $content );
}

/**
 * Escape URL output.
 *
 * @param string $url URL to escape.
 * @return string Escaped URL.
 */
function speedx_esc_url( $url ) {
	return esc_url( $url );
}

/**
 * Translate a string.
 *
 * @param string $text Text to translate.
 * @return string Translated text.
 */
function speedx__( $text ) {
	return __( $text, SPEEDX_TEXTDOMAIN );
}

/**
 * Translate and echo a string.
 *
 * @param string $text Text to translate.
 */
function speedx_e( $text ) {
	echo esc_html( __( $text, SPEEDX_TEXTDOMAIN ) );
}
