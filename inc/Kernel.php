<?php
/**
 * Kernel Class for Speedx Theme
 *
 * Main kernel class that initializes and coordinates all theme modules.
 * Implements singleton pattern for global access.
 *
 * @package Speedx
 * @since 1.0.0
 */

namespace Neomorph;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Kernel Class
 *
 * Initializes the theme and loads all modules in the correct order.
 */
class Kernel {

	/**
	 * Singleton instance.
	 *
	 * @var Kernel|null
	 */
	private static $instance = null;

	/**
	 * Array of loaded modules.
	 *
	 * @var array
	 */
	private $modules = array();

	/**
	 * Get singleton instance.
	 *
	 * @return Kernel The kernel instance.
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Constructor - Initialize the theme.
	 */
	private function __construct() {
		$this->load_modules();
		$this->register_modules();
	}

	/**
	 * Prevent cloning.
	 */
	private function __clone() {}

	/**
	 * Prevent unserialization.
	 */
	public function __wakeup() {
		throw new \Exception( 'Cannot unserialize singleton' );
	}

	/**
	 * Load module classes.
	 * Modules are loaded via autoloader, but we instantiate them here.
	 */
	private function load_modules() {
		// Core modules.
		$this->modules['setup']        = new Modules\Setup();
		$this->modules['assets']       = new Modules\Assets();
		$this->modules['design']       = new Modules\Design_System();
		
		// Optional modules (loaded conditionally).
		if ( neomorph_is_redux_active() ) {
			$this->modules['redux'] = new Redux\Config();
		}
		
		// WooCommerce module (loaded if enabled).
		if ( neomorph_is_woocommerce_enabled() ) {
			$this->modules['woocommerce'] = new WooCommerce\Integration();
		}
	}

	/**
	 * Register all modules.
	 * Each module has a register() method to hook into WordPress.
	 */
	private function register_modules() {
		foreach ( $this->modules as $module ) {
			if ( method_exists( $module, 'register' ) ) {
				$module->register();
			}
		}
	}

	/**
	 * Get a loaded module by key.
	 *
	 * @param string $key Module key.
	 * @return object|null The module instance or null if not found.
	 */
	public function get_module( $key ) {
		if ( isset( $this->modules[ $key ] ) ) {
			return $this->modules[ $key ];
		}
		return null;
	}

	/**
	 * Get all loaded modules.
	 *
	 * @return array Array of module instances.
	 */
	public function get_modules() {
		return $this->modules;
	}
}
