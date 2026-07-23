<?php
/**
 * PSR-4 Autoloader for Speedx Theme
 *
 * Loads classes from the Neomorph namespace mapped to the inc/ directory.
 *
 * @package Speedx
 * @since 1.0.0
 */

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register the autoloader for Neomorph namespace.
 *
 * Maps Neomorph\* classes to files in the inc/ directory.
 * Example: Neomorph\Kernel -> inc/Kernel.php
 *          Neomorph\Modules\Setup -> inc/Modules/Setup.php
 */
spl_autoload_register(
	function ( $class ) {
		// Define the namespace prefix.
		$prefix = 'Neomorph\\';
		
		// Define the base directory for the namespace.
		$base_dir = NEOMORPH_DIR . '/inc/';
		
		// Check if the class uses the namespace prefix.
		$len = strlen( $prefix );
		if ( strncmp( $prefix, $class, $len ) !== 0 ) {
			return;
		}
		
		// Get the relative class name.
		$relative_class = substr( $class, $len );
		
		// Replace namespace separators with directory separators.
		$file = $base_dir . str_replace( '\\', '/', $relative_class ) . '.php';
		
		// If the file exists, require it.
		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
);
