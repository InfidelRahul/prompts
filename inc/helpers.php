<?php
/**
 * Global Helper Functions for Speedx Theme
 *
 * Provides global functions prefixed with neomorph_ for common operations.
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
 * @return Neomorph\Kernel The kernel instance.
 */
function neomorph() {
	return Neomorph\Kernel::get_instance();
}

/**
 * Get a theme option from Redux options.
 *
 * @param string $key     Option key.
 * @param mixed  $default Default value if option not set.
 * @return mixed The option value.
 */
function neomorph_get_option( $key, $default = null ) {
	$options = get_option( NEOMORPH_OPT_NAME, array() );
	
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
function neomorph_get_meta( $post_id, $key, $default = null ) {
	$value = get_post_meta( $post_id, NEOMORPH_META_PREFIX . $key, true );
	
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
function neomorph_get_builder_meta( $post_id, $key, $default = null ) {
	$value = get_post_meta( $post_id, NEOMORPH_BUILDER_META_PREFIX . $key, true );
	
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
function neomorph_is_redux_active() {
	return class_exists( 'ReduxFrameworkPlugin' ) || function_exists( 'redux' );
}

/**
 * Check if WooCommerce is enabled in theme options.
 *
 * @return bool True if WooCommerce is enabled, false otherwise.
 */
function neomorph_is_woocommerce_enabled() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return false;
	}
	
	return neomorph_get_option( 'woocommerce_enable', true );
}

/**
 * Get the theme version.
 *
 * @return string The theme version.
 */
function neomorph_get_version() {
	return NEOMORPH_VERSION;
}

/**
 * Get the theme directory path.
 *
 * @return string The theme directory path.
 */
function neomorph_get_dir() {
	return NEOMORPH_DIR;
}

/**
 * Get the theme directory URI.
 *
 * @return string The theme directory URI.
 */
function neomorph_get_uri() {
	return NEOMORPH_URI;
}

/**
 * Get the theme text domain.
 *
 * @return string The text domain.
 */
function neomorph_get_textdomain() {
	return NEOMORPH_TEXTDOMAIN;
}

/**
 * Escape HTML output.
 *
 * @param string $content Content to escape.
 * @return string Escaped content.
 */
function neomorph_esc_html( $content ) {
	return esc_html( $content );
}

/**
 * Escape attribute output.
 *
 * @param string $content Content to escape.
 * @return string Escaped content.
 */
function neomorph_esc_attr( $content ) {
	return esc_attr( $content );
}

/**
 * Escape URL output.
 *
 * @param string $url URL to escape.
 * @return string Escaped URL.
 */
function neomorph_esc_url( $url ) {
	return esc_url( $url );
}

/**
 * Translate a string.
 *
 * @param string $text Text to translate.
 * @return string Translated text.
 */
function neomorph__( $text ) {
	return __( $text, NEOMORPH_TEXTDOMAIN );
}

/**
 * Translate and echo a string.
 *
 * @param string $text Text to translate.
 */
function neomorph_e( $text ) {
	echo esc_html( __( $text, NEOMORPH_TEXTDOMAIN ) );
}
