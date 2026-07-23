<?php
/**
 * Design System Module for Speedx Theme
 *
 * Registers the neomorphic design system and CSS variables.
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
 * Design_System Class
 *
 * Handles design token registration and dynamic CSS generation.
 */
class Design_System {

	/**
	 * Register all hooks.
	 */
	public function register() {
		add_action( 'wp_head', array( $this, 'output_css_variables' ), 1 );
		add_action( 'wp_enqueue_scripts', array( $this, 'add_inline_critical_css' ), 100 );
	}

	/**
	 * Output CSS variables in head.
	 */
	public function output_css_variables() {
		?>
<style id="neomorph-tokens">
:root {
	/* Colors - Light Mode */
	--neo-bg-primary: #f0f2f5;
	--neo-surface-primary: #ffffff;
	--neo-surface-secondary: #f5f7fa;
	--neo-text-primary: #2d3436;
	--neo-text-secondary: #636e72;
	--neo-text-muted: #b2bec3;
	--neo-primary: #6c5ce7;
	--neo-primary-hover: #5b4cdb;
	--neo-accent: #00cec9;
	--neo-success: #00b894;
	--neo-warning: #fdcb6e;
	--neo-error: #ff7675;
	
	/* Shadows - Light Mode */
	--neo-shadow-light: rgba(255, 255, 255, 0.8);
	--neo-shadow-dark: rgba(0, 0, 0, 0.1);
	--neo-shadow-raised-sm: 5px 5px 10px var(--neo-shadow-dark), -5px -5px 10px var(--neo-shadow-light);
	--neo-shadow-raised-md: 8px 8px 16px var(--neo-shadow-dark), -8px -8px 16px var(--neo-shadow-light);
	--neo-shadow-raised-lg: 12px 12px 24px var(--neo-shadow-dark), -12px -12px 24px var(--neo-shadow-light);
	--neo-shadow-inset-sm: inset 3px 3px 6px var(--neo-shadow-dark), inset -3px -3px 6px var(--neo-shadow-light);
	--neo-shadow-inset-md: inset 5px 5px 10px var(--neo-shadow-dark), inset -5px -5px 10px var(--neo-shadow-light);
	--neo-shadow-hover: 10px 10px 20px var(--neo-shadow-dark), -10px -10px 20px var(--neo-shadow-light);
	--neo-shadow-active: inset 2px 2px 4px var(--neo-shadow-dark), inset -2px -2px 4px var(--neo-shadow-light);
	--neo-shadow-disabled: 2px 2px 4px var(--neo-shadow-dark), -2px -2px 4px var(--neo-shadow-light);
	
	/* Border Radius */
	--neo-radius-xs: 4px;
	--neo-radius-sm: 8px;
	--neo-radius-md: 12px;
	--neo-radius-lg: 16px;
	--neo-radius-xl: 24px;
	--neo-radius-full: 9999px;
	
	/* Spacing Scale */
	--neo-spacing-xs: 0.25rem;
	--neo-spacing-sm: 0.5rem;
	--neo-spacing-md: 1rem;
	--neo-spacing-lg: 1.5rem;
	--neo-spacing-xl: 2rem;
	--neo-spacing-2xl: 3rem;
	--neo-spacing-3xl: 4rem;
	
	/* Typography Scale */
	--neo-font-family-base: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
	--neo-font-size-xs: 0.75rem;
	--neo-font-size-sm: 0.875rem;
	--neo-font-size-base: 1rem;
	--neo-font-size-lg: 1.125rem;
	--neo-font-size-xl: 1.25rem;
	--neo-font-size-2xl: 1.5rem;
	--neo-font-size-3xl: 2rem;
	--neo-font-size-4xl: 2.5rem;
	--neo-line-height-tight: 1.25;
	--neo-line-height-base: 1.6;
	--neo-line-height-relaxed: 1.75;
	
	/* Transitions */
	--neo-transition-fast: 150ms ease;
	--neo-transition-base: 250ms ease;
	--neo-transition-slow: 350ms ease;
	--neo-easing: cubic-bezier(0.4, 0, 0.2, 1);
	
	/* Container */
	--neo-container-max: 1200px;
	--neo-container-padding: 1.5rem;
}

/* Dark Mode Tokens */
[data-theme="dark"] {
	--neo-bg-primary: #1a1a2e;
	--neo-surface-primary: #16213e;
	--neo-surface-secondary: #0f3460;
	--neo-text-primary: #eaeaea;
	--neo-text-secondary: #a0a0a0;
	--neo-text-muted: #6b6b6b;
	--neo-primary: #8b7ec8;
	--neo-primary-hover: #9d8fd6;
	--neo-accent: #4db8c7;
	--neo-success: #2dd4bf;
	--neo-warning: #fbbf24;
	--neo-error: #f87171;
	
	/* Shadows - Dark Mode (softer) */
	--neo-shadow-light: rgba(50, 50, 80, 0.5);
	--neo-shadow-dark: rgba(0, 0, 0, 0.4);
	--neo-shadow-raised-sm: 4px 4px 8px var(--neo-shadow-dark), -4px -4px 8px var(--neo-shadow-light);
	--neo-shadow-raised-md: 6px 6px 12px var(--neo-shadow-dark), -6px -6px 12px var(--neo-shadow-light);
	--neo-shadow-raised-lg: 10px 10px 20px var(--neo-shadow-dark), -10px -10px 20px var(--neo-shadow-light);
	--neo-shadow-inset-sm: inset 2px 2px 4px var(--neo-shadow-dark), inset -2px -2px 4px var(--neo-shadow-light);
	--neo-shadow-inset-md: inset 4px 4px 8px var(--neo-shadow-dark), inset -4px -4px 8px var(--neo-shadow-light);
	--neo-shadow-hover: 8px 8px 16px var(--neo-shadow-dark), -8px -8px 16px var(--neo-shadow-light);
	--neo-shadow-active: inset 1px 1px 2px var(--neo-shadow-dark), inset -1px -1px 2px var(--neo-shadow-light);
	--neo-shadow-disabled: 1px 1px 2px var(--neo-shadow-dark), -1px -1px 2px var(--neo-shadow-light);
}
</style>
		<?php
	}

	/**
	 * Add critical inline CSS for above-the-fold content.
	 */
	public function add_inline_critical_css() {
		$critical_css = '
/* Critical CSS - Above the fold */
body {
	font-family: var(--neo-font-family-base);
	font-size: var(--neo-font-size-base);
	line-height: var(--neo-line-height-base);
	color: var(--neo-text-primary);
	background-color: var(--neo-bg-primary);
	margin: 0;
	padding: 0;
	transition: background-color var(--neo-transition-base), color var(--neo-transition-base);
}

.neo-container {
	max-width: var(--neo-container-max);
	margin: 0 auto;
	padding: 0 var(--neo-container-padding);
}

/* Skip link for accessibility */
.neo-skip-link {
	position: absolute;
	top: -9999px;
	left: 50%;
	transform: translateX(-50%);
	z-index: 9999;
	padding: var(--neo-spacing-sm) var(--neo-spacing-md);
	background: var(--neo-primary);
	color: #fff;
	text-decoration: none;
	border-radius: var(--neo-radius-sm);
}

.neo-skip-link:focus {
	top: var(--neo-spacing-md);
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
	*,
	*::before,
	*::after {
		animation-duration: 0.01ms !important;
		animation-iteration-count: 1 !important;
		transition-duration: 0.01ms !important;
	}
}
';
		wp_add_inline_style( 'neomorph-style', $critical_css );
	}

	/**
	 * Get a design token value.
	 *
	 * @param string $token Token name.
	 * @return string|null Token value or null if not found.
	 */
	public static function get_token( $token ) {
		$tokens = array(
			'bg-primary'        => 'var(--neo-bg-primary)',
			'surface-primary'   => 'var(--neo-surface-primary)',
			'text-primary'      => 'var(--neo-text-primary)',
			'primary'           => 'var(--neo-primary)',
			'radius-sm'         => 'var(--neo-radius-sm)',
			'radius-md'         => 'var(--neo-radius-md)',
			'spacing-md'        => 'var(--neo-spacing-md)',
			'transition-base'   => 'var(--neo-transition-base)',
		);

		if ( isset( $tokens[ $token ] ) ) {
			return $tokens[ $token ];
		}

		return null;
	}
}
