<?php
/**
 * Mehndi Universe functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package Mehndi_Universe
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Require include files
 */
$mehndi_universe_includes = array(
	'/inc/setup.php',             // Theme setup, image sizes, theme support
	'/inc/enqueue.php',           // Conditional CSS/JS enqueuing
	'/inc/cpt-taxonomy.php',      // CPT and Taxonomy registration
	'/inc/acf-fields.php',        // Auto-registration of ACF fields via PHP
	'/inc/template-tags.php',     // Helper functions (picture element output, JSON-LD)
);

foreach ( $mehndi_universe_includes as $file ) {
	$filepath = get_theme_file_path( $file );
	if ( file_exists( $filepath ) ) {
		require_once $filepath;
	}
}
