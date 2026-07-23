<?php
/**
 * Theme Bootstrap Loader
 *
 * This file is loaded by functions.php and initializes the theme.
 * It defines constants, loads the autoloader, and initializes the kernel.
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
define( 'NEOMORPH_VERSION', '1.0.0' );
define( 'NEOMORPH_DIR', get_template_directory() );
define( 'NEOMORPH_URI', get_template_directory_uri() );
define( 'NEOMORPH_SLUG', 'neomorph' );
define( 'NEOMORPH_TEXTDOMAIN', 'neomorph' );
define( 'NEOMORPH_PREFIX', 'neomorph_' );
define( 'NEOMORPH_CSS_PREFIX', 'neo-' );
define( 'NEOMORPH_REST_NAMESPACE', 'neomorph/v1' );
define( 'NEOMORPH_OPT_NAME', 'neomorph_options' );
define( 'NEOMORPH_META_PREFIX', '_neomorph_' );
define( 'NEOMORPH_BUILDER_META_PREFIX', '_neo_builder_' );

/**
 * Load the autoloader for PSR-4 style class loading.
 * Maps the Neomorph namespace to the inc/ directory.
 */
require_once NEOMORPH_DIR . '/inc/class-autoloader.php';

/**
 * Load helper functions.
 * Provides global helper functions prefixed with neomorph_.
 */
require_once NEOMORPH_DIR . '/inc/helpers.php';

/**
 * Initialize the theme kernel.
 * The kernel bootstraps all theme modules and features.
 */
Neomorph\Kernel::get_instance();
