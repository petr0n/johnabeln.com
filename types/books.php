<?php

// Xxxx Post Type

//// XXXX : replace "XXXX" with whatever it is you are registering
add_action('init', 'books_register');

function books_register() {
	$labels = array(
		'name' 			=> _x('Books', 'post type general name'),
		'singular_name' => _x('Book', 'post type singular name'),
		'add_new' 		=> _x('Add New', 'book'),
		'add_new_item'  => __('Add New Book'),
		'edit_item' 	=> __('Edit Book'),
		'new_item' 		=> __('New Book'),
		'view_item' 	=> __('View Book'),
		'search_items' 	=> __('Search Book'),
		'not_found' 	=>  __('Nothing found'),
		'parent_item_colon' => ''
	);
	$args = array(
		'labels' 		=> $labels,
		'capability_type' => 'post',
		'supports' 		=> array('title','editor','thumbnail','page-attributes','excerpt','custom-fields'),
		'taxonomies'	=> array('genre', 'series'),
		'menu_icon'		=> 'dashicons-book-alt',
		'public' 		=> true,
		'publicly_queryable' => true,
		'show_ui' 		=> true,
		'query_var' 	=> true,
		'rewrite' 		=> true,
		'hierarchical' 	=> false,
		'menu_position' => null,
		'show_admin_column' => true
	  ); 
	register_post_type( 'book' , $args );
}
