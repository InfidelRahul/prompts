<?php
/**
 * Assets Module for Speedx Theme
 *
 * Handles enqueuing of CSS and JavaScript files.
 *
 * @package Speedx
 * @since 1.0.0
 */

namespace Neomorph\Modules;

// Prevent direct access.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Assets Class
 *
 * Registers and enqueues all theme styles and scripts.
 */
class Assets {

	/**
	 * Register all hooks.
	 */
	public function register() {
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_styles' ), 10 );
		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_scripts' ), 10 );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_styles' ), 10 );
	}

	/**
	 * Enqueue frontend styles.
	 */
	public function enqueue_styles() {
		// Main stylesheet.
		wp_enqueue_style(
			'neomorph-style',
			get_stylesheet_uri(),
			array(),
			NEOMORPH_VERSION
		);

		// Bootstrap Icons.
		wp_enqueue_style(
			'bootstrap-icons',
			NEOMORPH_URI . '/assets/vendor/bootstrap-icons/bootstrap-icons.min.css',
			array(),
			NEOMORPH_VERSION
		);

		// Design system tokens.
		wp_enqueue_style(
			'neomorph-tokens',
			NEOMORPH_URI . '/assets/css/tokens.css',
			array(),
			NEOMORPH_VERSION
		);

		// Components CSS.
		wp_enqueue_style(
			'neomorph-components',
			NEOMORPH_URI . '/assets/css/components.css',
			array( 'neomorph-tokens' ),
			NEOMORPH_VERSION
		);

		// Utilities CSS.
		wp_enqueue_style(
			'neomorph-utilities',
			NEOMORPH_URI . '/assets/css/utilities.css',
			array( 'neomorph-components' ),
			NEOMORPH_VERSION
		);

		// Dark mode CSS.
		wp_enqueue_style(
			'neomorph-dark-mode',
			NEOMORPH_URI . '/assets/css/dark-mode.css',
			array( 'neomorph-tokens' ),
			NEOMORPH_VERSION
		);
	}

	/**
	 * Enqueue frontend scripts.
	 */
	public function enqueue_scripts() {
		// jQuery 4 for frontend only.
		wp_deregister_script( 'jquery' );
		wp_register_script(
			'jquery',
			NEOMORPH_URI . '/assets/vendor/jquery/jquery-4.0.0.min.js',
			array(),
			'4.0.0',
			true
		);

		wp_enqueue_script( 'jquery' );

		// Main theme script.
		wp_enqueue_script(
			'neomorph-main',
			NEOMORPH_URI . '/assets/js/main.min.js',
			array( 'jquery' ),
			NEOMORPH_VERSION,
			true
		);

		// Localize script with config.
		wp_localize_script(
			'neomorph-main',
			'Neomorph',
			array(
				'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
				'restUrl'       => rest_url( NEOMORPH_REST_NAMESPACE ),
				'nonce'         => wp_create_nonce( 'neomorph_nonce' ),
				'themeUrl'      => NEOMORPH_URI,
				'version'       => NEOMORPH_VERSION,
				'isRTL'         => is_rtl(),
				'darkMode'      => neomorph_get_option( 'dark_mode_default', 'auto' ),
				'ajaxEnabled'   => neomorph_get_option( 'ajax_enable', true ),
				'frontendEdit'  => neomorph_get_option( 'frontend_edit_enable', false ),
				'i18n'          => array(
					'loading'     => esc_html__( 'Loading...', 'neomorph' ),
					'error'       => esc_html__( 'An error occurred', 'neomorph' ),
					'success'     => esc_html__( 'Success', 'neomorph' ),
					'search'      => esc_html__( 'Search...', 'neomorph' ),
					'noResults'   => esc_html__( 'No results found', 'neomorph' ),
				),
			)
		);
	}

	/**
	 * Enqueue admin styles.
	 * Uses WordPress core jQuery in admin.
	 */
	public function enqueue_admin_styles() {
		// Admin-specific styles if needed.
		wp_enqueue_style(
			'neomorph-admin',
			NEOMORPH_URI . '/assets/css/admin.css',
			array(),
			NEOMORPH_VERSION
		);
	}
}
