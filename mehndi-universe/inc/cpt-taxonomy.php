<?php
/**
 * Register Custom Post Type and Taxonomy
 *
 * @package Mehndi_Universe
 */

function mehndi_universe_register_cpt_taxonomy() {

	/**
	 * Taxonomy: Design Category
	 */
	$labels = array(
		'name'              => _x( 'Design Categories', 'taxonomy general name', 'mehndi-universe' ),
		'singular_name'     => _x( 'Design Category', 'taxonomy singular name', 'mehndi-universe' ),
		'search_items'      => __( 'Search Design Categories', 'mehndi-universe' ),
		'all_items'         => __( 'All Design Categories', 'mehndi-universe' ),
		'parent_item'       => __( 'Parent Design Category', 'mehndi-universe' ),
		'parent_item_colon' => __( 'Parent Design Category:', 'mehndi-universe' ),
		'edit_item'         => __( 'Edit Design Category', 'mehndi-universe' ),
		'update_item'       => __( 'Update Design Category', 'mehndi-universe' ),
		'add_new_item'      => __( 'Add New Design Category', 'mehndi-universe' ),
		'new_item_name'     => __( 'New Design Category Name', 'mehndi-universe' ),
		'menu_name'         => __( 'Design Category', 'mehndi-universe' ),
	);

	$args = array(
		'hierarchical'      => true,
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'show_in_rest'      => true,
		'rewrite'           => array( 'slug' => 'design-category' ),
	);

	register_taxonomy( 'design_category', array( 'mehndi-designs' ), $args );

	/**
	 * Post Type: Mehndi Designs
	 */
	$labels = array(
		'name'                  => _x( 'Designs', 'Post type general name', 'mehndi-universe' ),
		'singular_name'         => _x( 'Design', 'Post type singular name', 'mehndi-universe' ),
		'menu_name'             => _x( 'Designs', 'Admin Menu text', 'mehndi-universe' ),
		'name_admin_bar'        => _x( 'Design', 'Add New on Toolbar', 'mehndi-universe' ),
		'add_new'               => __( 'Add New', 'mehndi-universe' ),
		'add_new_item'          => __( 'Add New Design', 'mehndi-universe' ),
		'new_item'              => __( 'New Design', 'mehndi-universe' ),
		'edit_item'             => __( 'Edit Design', 'mehndi-universe' ),
		'view_item'             => __( 'View Design', 'mehndi-universe' ),
		'all_items'             => __( 'All Designs', 'mehndi-universe' ),
		'search_items'          => __( 'Search Designs', 'mehndi-universe' ),
		'parent_item_colon'     => __( 'Parent Designs:', 'mehndi-universe' ),
		'not_found'             => __( 'No designs found.', 'mehndi-universe' ),
		'not_found_in_trash'    => __( 'No designs found in Trash.', 'mehndi-universe' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'mehndi-designs' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'          => 'dashicons-art',
		'show_in_rest'       => true, // Enables Gutenberg editor and REST API
		'supports'           => array( 'title', 'thumbnail', 'revisions' ),
	);

	register_post_type( 'mehndi-designs', $args );

}
add_action( 'init', 'mehndi_universe_register_cpt_taxonomy' );
