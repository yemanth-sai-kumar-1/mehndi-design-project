<?php
/**
 * Enqueue scripts and styles conditionally
 *
 * @package Mehndi_Universe
 */

function mehndi_universe_scripts() {
	$theme_version = wp_get_theme()->get( 'Version' );
	
	// 1. Global CSS (Header, Footer, Typography, Variables)
	wp_enqueue_style( 'mehndi-universe-global', get_template_directory_uri() . '/assets/css/global.css', array(), $theme_version );

	// 2. Conditional CSS
	if ( is_front_page() ) {
		wp_enqueue_style( 'mehndi-universe-home', get_template_directory_uri() . '/assets/css/home.css', array('mehndi-universe-global'), $theme_version );
	}

	if ( is_singular( 'mehndi-designs' ) ) {
		wp_enqueue_style( 'mehndi-universe-single', get_template_directory_uri() . '/assets/css/single.css', array('mehndi-universe-global'), $theme_version );
	}

	if ( is_tax( 'design_category' ) || is_post_type_archive( 'mehndi-designs' ) ) {
		wp_enqueue_style( 'mehndi-universe-archive', get_template_directory_uri() . '/assets/css/archive.css', array('mehndi-universe-global'), $theme_version );
		wp_enqueue_style( 'mehndi-universe-home', get_template_directory_uri() . '/assets/css/home.css', array('mehndi-universe-global'), $theme_version ); // We use home grids
	}

	if ( is_page() && ! is_front_page() ) {
		wp_enqueue_style( 'mehndi-universe-pages', get_template_directory_uri() . '/assets/css/pages.css', array('mehndi-universe-global'), $theme_version );
	}
	
	if ( is_404() ) {
		wp_enqueue_style( 'mehndi-universe-404', get_template_directory_uri() . '/assets/css/404.css', array('mehndi-universe-global'), $theme_version );
	}

	// 3. Global JS
	wp_enqueue_script( 'mehndi-universe-main', get_template_directory_uri() . '/assets/js/main.js', array(), $theme_version, true );

	// 4. Conditional JS (Search)
	if ( is_front_page() || is_tax( 'design_category' ) || is_post_type_archive( 'mehndi-designs' ) ) {
		wp_enqueue_script( 'mehndi-universe-search', get_template_directory_uri() . '/assets/js/search.js', array(), $theme_version, true );
		// Pass REST API details to JS
		wp_localize_script( 'mehndi-universe-search', 'muSearchObj', array(
			'rest_url' => esc_url_raw( rest_url() ),
			'nonce'    => wp_create_nonce( 'wp_rest' )
		) );
	}
}
add_action( 'wp_enqueue_scripts', 'mehndi_universe_scripts' );

/**
 * Dequeue block library CSS if not using blocks heavily.
 */
function mehndi_universe_dequeue_dashicons() {
	if ( ! is_user_logged_in() ) {
		wp_deregister_style( 'dashicons' );
	}
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'wc-blocks-style' ); // If WooCommerce is active
}
add_action( 'wp_enqueue_scripts', 'mehndi_universe_dequeue_dashicons', 100 );
