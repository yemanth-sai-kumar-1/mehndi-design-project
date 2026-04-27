<?php
/**
 * Theme setup functions
 *
 * @package Mehndi_Universe
 */

if ( ! function_exists( 'mehndi_universe_setup' ) ) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 */
	function mehndi_universe_setup() {
		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Let WordPress manage the document title.
		add_theme_support( 'title-tag' );

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );

		// Define Custom Image Sizes
		// Used for main listing/archive grids
		add_image_size( 'mehndi_thumb', 800, 1000, true ); 
		
		// Used for single page big hero images
		add_image_size( 'mehndi_large', 2400, 1600, true ); 
		
		// Used for single page details additional images (mobile optimized shapes, much taller)
		add_image_size( 'mehndi_mobile_port', 800, 1600, true ); 

		// Register Navigation Menus
		register_nav_menus(
			array(
				'menu-1' => esc_html__( 'Primary Menu', 'mehndi-universe' ),
				'footer' => esc_html__( 'Footer Menu', 'mehndi-universe' ),
			)
		);

		// Switch default core markup for search form, comment form, and comments to output valid HTML5.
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
	}
endif;
add_action( 'after_setup_theme', 'mehndi_universe_setup' );

/**
 * Remove standard image sizes to save space, if necessary.
 * Or just keep our custom ones.
 */
function mehndi_universe_remove_default_image_sizes( $sizes ) {
	// unset( $sizes['medium']);
	// unset( $sizes['large']);
	// unset( $sizes['medium_large']);
	return $sizes;
}
// add_filter('intermediate_image_sizes_advanced', 'mehndi_universe_remove_default_image_sizes');
