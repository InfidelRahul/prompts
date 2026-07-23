<?php
/**
 * Assets Module for Speedx Theme
 *
 * Handles enqueuing of CSS and JavaScript files.
 *
 * @package Speedx
 * @since 1.0.0
 */

namespace Speedx\Modules;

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
			'speedx-style',
			get_stylesheet_uri(),
			array(),
			SPEEDX_VERSION
		);

		// Bootstrap Icons.
		wp_enqueue_style(
			'bootstrap-icons',
			SPEEDX_URI . '/assets/vendor/bootstrap-icons/bootstrap-icons.min.css',
			array(),
			SPEEDX_VERSION
		);

		// Design system tokens.
		wp_enqueue_style(
			'speedx-tokens',
			SPEEDX_URI . '/assets/css/tokens.css',
			array(),
			SPEEDX_VERSION
		);

		// Components CSS.
		wp_enqueue_style(
			'speedx-components',
			SPEEDX_URI . '/assets/css/components.css',
			array( 'speedx-tokens' ),
			SPEEDX_VERSION
		);

		// Utilities CSS.
		wp_enqueue_style(
			'speedx-utilities',
			SPEEDX_URI . '/assets/css/utilities.css',
			array( 'speedx-components' ),
			SPEEDX_VERSION
		);

		// Dark mode CSS.
		wp_enqueue_style(
			'speedx-dark-mode',
			SPEEDX_URI . '/assets/css/dark-mode.css',
			array( 'speedx-tokens' ),
			SPEEDX_VERSION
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
			SPEEDX_URI . '/assets/vendor/jquery/jquery-4.0.0.min.js',
			array(),
			'4.0.0',
			true
		);

		wp_enqueue_script( 'jquery' );

		// Main theme script.
		wp_enqueue_script(
			'speedx-main',
			SPEEDX_URI . '/assets/js/main.min.js',
			array( 'jquery' ),
			SPEEDX_VERSION,
			true
		);

		// Localize script with config.
		wp_localize_script(
			'speedx-main',
			'Speedx',
			array(
				'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
				'restUrl'       => rest_url( SPEEDX_REST_NAMESPACE ),
				'nonce'         => wp_create_nonce( 'speedx_nonce' ),
				'themeUrl'      => SPEEDX_URI,
				'version'       => SPEEDX_VERSION,
				'isRTL'         => is_rtl(),
				'darkMode'      => speedx_get_option( 'dark_mode_default', 'auto' ),
				'ajaxEnabled'   => speedx_get_option( 'ajax_enable', true ),
				'frontendEdit'  => speedx_get_option( 'frontend_edit_enable', false ),
				'i18n'          => array(
					'loading'     => esc_html__( 'Loading...', 'speedx' ),
					'error'       => esc_html__( 'An error occurred', 'speedx' ),
					'success'     => esc_html__( 'Success', 'speedx' ),
					'search'      => esc_html__( 'Search...', 'speedx' ),
					'noResults'   => esc_html__( 'No results found', 'speedx' ),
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
			'speedx-admin',
			SPEEDX_URI . '/assets/css/admin.css',
			array(),
			SPEEDX_VERSION
		);
	}
}
