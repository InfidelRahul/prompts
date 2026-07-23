<?php
/**
 * Setup Module for Speedx Theme
 *
 * Handles WordPress theme setup, support features, and image sizes.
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
 * Setup Class
 *
 * Initializes theme support features and registers menus and image sizes.
 */
class Setup {

	/**
	 * Register all hooks.
	 */
	public function register() {
		add_action( 'after_setup_theme', array( $this, 'theme_setup' ), 10 );
		add_action( 'init', array( $this, 'register_menus' ), 10 );
		add_action( 'init', array( $this, 'register_image_sizes' ), 10 );
	}

	/**
	 * Set up theme features.
	 */
	public function theme_setup() {
		// Load text domain for translations.
		load_theme_textdomain( 'neomorph', NEOMORPH_DIR . '/languages' );

		// Add default posts feed links to <head>.
		add_theme_support( 'automatic-feed-links' );

		// Let WordPress manage the document title.
		add_theme_support( 'title-tag' );

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );

		// Enable custom logo support.
		add_theme_support(
			'custom-logo',
			array(
				'height'      => 100,
				'width'       => 400,
				'flex-height' => true,
				'flex-width'  => true,
			)
		);

		// Enable support for HTML5 markup.
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'style',
				'script',
			)
		);

		// Enable responsive embeds.
		add_theme_support( 'responsive-embeds' );

		// Enable wide alignment.
		add_theme_support( 'align-wide' );

		// Enable editor styles.
		add_theme_support( 'editor-styles' );

		// Enable block styles.
		add_theme_support( 'wp-block-styles' );

		// Enable appearance tools (WordPress 6.1+).
		add_theme_support( 'appearance-tools' );

		// Add custom background support.
		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'f5f5f5',
			)
		);

		// Add custom header support.
		add_theme_support(
			'custom-header',
			array(
				'default-image'      => '',
				'width'              => 1920,
				'height'             => 400,
				'flex-height'        => true,
				'flex-width'         => true,
				'header-text'        => false,
				'video'              => true,
			)
		);
	}

	/**
	 * Register navigation menus.
	 */
	public function register_menus() {
		register_nav_menus(
			array(
				'primary' => esc_html__( 'Primary Menu', 'neomorph' ),
				'footer'  => esc_html__( 'Footer Menu', 'neomorph' ),
				'mobile'  => esc_html__( 'Mobile Menu', 'neomorph' ),
				'social'  => esc_html__( 'Social Links Menu', 'neomorph' ),
			)
		);
	}

	/**
	 * Register custom image sizes.
	 */
	public function register_image_sizes() {
		// Card images.
		add_image_size( 'neo-card', 400, 300, true );
		add_image_size( 'neo-card-large', 800, 600, true );

		// Hero images.
		add_image_size( 'neo-hero', 1920, 800, true );
		add_image_size( 'neo-hero-small', 1200, 500, true );

		// Product images.
		add_image_size( 'neo-product', 600, 600, true );
		add_image_size( 'neo-product-thumb', 150, 150, true );

		// Thumbnail variations.
		add_image_size( 'neo-thumb', 200, 200, true );
		add_image_size( 'neo-avatar', 100, 100, true );
	}
}
