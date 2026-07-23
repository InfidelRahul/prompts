<?php
/**
 * Speedx Theme Functions
 *
 * This is the main functions.php file for the Speedx theme.
 * It only loads the bootstrap file - all theme functionality
 * is loaded from inc/theme-bootstrap.php
 *
 * @package Speedx
 * @since 1.0.0
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Load the theme bootstrap.
 * All theme initialization happens in the bootstrap file.
 */
require_once get_template_directory() . '/inc/theme-bootstrap.php';
