<?php
/**
 * Theme functions for Accessible WP Theme.
 *
 * @package Accessible_WP_Theme
 */

if ( ! function_exists( 'accessible_wp_theme_setup' ) ) {
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function accessible_wp_theme_setup() {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support(
			'html5',
			array(
				'search-form',
				'comment-form',
				'comment-list',
				'gallery',
				'caption',
				'script',
				'style',
				'navigation-widgets',
			)
		);

		register_nav_menus(
			array(
				'primary' => __( 'Primary Menu', 'accessible-wp-theme' ),
			)
		);
	}
}
add_action( 'after_setup_theme', 'accessible_wp_theme_setup' );

/**
 * Enqueue styles and scripts.
 */
function accessible_wp_theme_scripts() {
	wp_enqueue_style(
		'accessible-wp-theme-style',
		get_stylesheet_uri(),
		array(),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'accessible_wp_theme_scripts' );

