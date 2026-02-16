<?php
/**
 * Register Homestay Custom Post Type
 */

function himalayanmart_register_homestay_cpt() {
	$labels = array(
		'name'               => _x( 'Homestays', 'post type general name', 'himalayanmart' ),
		'singular_name'      => _x( 'Homestay', 'post type singular name', 'himalayanmart' ),
		'menu_name'          => _x( 'Homestays', 'admin menu', 'himalayanmart' ),
		'name_admin_bar'     => _x( 'Homestay', 'add new on admin bar', 'himalayanmart' ),
		'add_new'            => _x( 'Add New', 'homestay', 'himalayanmart' ),
		'add_new_item'       => __( 'Add New Homestay', 'himalayanmart' ),
		'new_item'           => __( 'New Homestay', 'himalayanmart' ),
		'edit_item'          => __( 'Edit Homestay', 'himalayanmart' ),
		'view_item'          => __( 'View Homestay', 'himalayanmart' ),
		'all_items'          => __( 'All Homestays', 'himalayanmart' ),
		'search_items'       => __( 'Search Homestays', 'himalayanmart' ),
		'parent_item_colon'  => __( 'Parent Homestays:', 'himalayanmart' ),
		'not_found'          => __( 'No homestays found.', 'himalayanmart' ),
		'not_found_in_trash' => __( 'No homestays found in Trash.', 'himalayanmart' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'homestay' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'menu_icon'          => 'dashicons-admin-home',
	);

	register_post_type( 'homestay', $args );
}
add_action( 'init', 'himalayanmart_register_homestay_cpt' );
