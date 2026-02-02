<?php
/**
 * Register a custom post type called "book".
 *
 * @see get_post_type_labels() for label keys.
 */
function donacion_register_post_type() {
	$labels = array(
		'name'                  => _x( 'Causes', 'Post type general name', 'donacion-core' ),
		'singular_name'         => _x( 'Causes', 'Post type singular name', 'donacion-core' ),
		'menu_name'             => _x( 'Causes', 'Admin Menu text', 'donacion-core' ),
		'name_admin_bar'        => _x( 'Causes', 'Add New on Toolbar', 'donacion-core' ),
		'add_new'               => __( 'Add New', 'donacion-core' ),
		'add_new_item'          => __( 'Add New Causes', 'donacion-core' ),
		'new_item'              => __( 'New Causes', 'donacion-core' ),
		'edit_item'             => __( 'Edit Causes', 'donacion-core' ),
		'view_item'             => __( 'View Causes', 'donacion-core' ),
		'all_items'             => __( 'All Causes', 'donacion-core' ),
		'search_items'          => __( 'Search Causes', 'donacion-core' ),
		'parent_item_colon'     => __( 'Parent Causes:', 'donacion-core' ),
		'not_found'             => __( 'No books found.', 'donacion-core' ),
		'not_found_in_trash'    => __( 'No books found in Trash.', 'donacion-core' ),
		'featured_image'        => _x( 'Causes Cover Image', 'Overrides the “Featured Image” phrase for this post type. Added in 4.3', 'donacion-core' ),
		'set_featured_image'    => _x( 'Set cover image', 'Overrides the “Set featured image” phrase for this post type. Added in 4.3', 'donacion-core' ),
		'remove_featured_image' => _x( 'Remove cover image', 'Overrides the “Remove featured image” phrase for this post type. Added in 4.3', 'donacion-core' ),
		'use_featured_image'    => _x( 'Use as cover image', 'Overrides the “Use as featured image” phrase for this post type. Added in 4.3', 'donacion-core' ),
		'archives'              => _x( 'Causes archives', 'The post type archive label used in nav menus. Default “Post Archives”. Added in 4.4', 'donacion-core' ),
		'insert_into_item'      => _x( 'Insert into book', 'Overrides the “Insert into post”/”Insert into page” phrase (used when inserting media into a post). Added in 4.4', 'donacion-core' ),
		'uploaded_to_this_item' => _x( 'Uploaded to this book', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase (used when viewing media attached to a post). Added in 4.4', 'donacion-core' ),
		'filter_items_list'     => _x( 'Filter books list', 'Screen reader text for the filter links heading on the post type listing screen. Default “Filter posts list”/”Filter pages list”. Added in 4.4', 'donacion-core' ),
		'items_list_navigation' => _x( 'Causes list navigation', 'Screen reader text for the pagination heading on the post type listing screen. Default “Posts list navigation”/”Pages list navigation”. Added in 4.4', 'donacion-core' ),
		'items_list'            => _x( 'Causes list', 'Screen reader text for the items list heading on the post type listing screen. Default “Posts list”/”Pages list”. Added in 4.4', 'donacion-core' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'causes' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'supports'           => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments' ),
	);

	register_post_type( 'causes', $args );

	$labels = array(
		'name'              => _x( 'Causes Category', 'taxonomy general name', 'donacion-core' ),
		'singular_name'     => _x( 'Causes Category', 'taxonomy singular name', 'donacion-core' ),
		'search_items'      => __( 'Search Causes Category', 'donacion-core' ),
		'all_items'         => __( 'All Causes Category', 'donacion-core' ),
		'view_item'         => __( 'View Causes Category', 'donacion-core' ),
		'parent_item'       => __( 'Parent Causes Category', 'donacion-core' ),
		'parent_item_colon' => __( 'Parent Causes Category:', 'donacion-core' ),
		'edit_item'         => __( 'Edit Causes Category', 'donacion-core' ),
		'update_item'       => __( 'Update Causes Category', 'donacion-core' ),
		'add_new_item'      => __( 'Add New Causes Category', 'donacion-core' ),
		'new_item_name'     => __( 'New Causes Name Category', 'donacion-core' ),
		'not_found'         => __( 'No Causes Found Category', 'donacion-core' ),
		'back_to_items'     => __( 'Back to Causes Category', 'donacion-core' ),
		'menu_name'         => __( 'Causes Category', 'donacion-core' ),
	);

	$args = array(
		'labels'            => $labels,
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'causes_cat' ),
		'show_in_rest'      => true,
	);


	register_taxonomy( 'causes_cat', 'causes', $args );

}

add_action( 'init', 'donacion_register_post_type' );

