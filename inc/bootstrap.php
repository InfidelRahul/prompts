<?php
/**
 * Speedx Theme Bootstrap
 *
 * This file is the main entry point for the Speedx theme.
 * It defines constants, loads the autoloader, and initializes the theme kernel.
 *
 * @package Speedx
 * @since 1.0.0
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Define theme constants.
 */
define( 'SPEEDX_VERSION', '1.0.0' );
define( 'SPEEDX_DIR', get_template_directory() );
define( 'SPEEDX_URI', get_template_directory_uri() );
define( 'SPEEDX_SLUG', 'speedx' );
define( 'SPEEDX_TEXTDOMAIN', 'speedx' );
define( 'SPEEDX_PREFIX', 'speedx_' );
define( 'SPEEDX_CSS_PREFIX', 'neo-' );
define( 'SPEEDX_REST_NAMESPACE', 'speedx/v1' );
define( 'SPEEDX_OPT_NAME', 'speedx_options' );
define( 'SPEEDX_META_PREFIX', '_speedx_' );
define( 'SPEEDX_BUILDER_META_PREFIX', '_neo_builder_' );

/**
 * Load the autoloader for PSR-4 style class loading.
 * Maps the Speedx namespace to the inc/ directory.
 */
require_once SPEEDX_DIR . '/inc/class-autoloader.php';

/**
 * Load helper functions.
 * Provides global helper functions prefixed with speedx_.
 */
require_once SPEEDX_DIR . '/inc/helpers.php';

/**
 * Initialize the theme kernel.
 * The kernel bootstraps all theme modules and features.
 */
Speedx\Kernel::get_instance();
