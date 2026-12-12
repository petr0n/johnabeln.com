<?php

// Xxxx Post Type

//// XXXX : replace "XXXX" with whatever it is you are registering
add_action('init', 'poems_register');

function poems_register() {
	$labels = array(
		'name' 			=> _x('Poems', 'post type general name'),
		'singular_name' => _x('Poem', 'post type singular name'),
		'add_new' 		=> _x('Add New', 'poem'),
		'add_new_item'  => __('Add New Poem'),
		'edit_item' 	=> __('Edit Poem'),
		'new_item' 		=> __('New Poem'),
		'view_item' 	=> __('View Poems'),
		'search_items' 	=> __('Search Poem'),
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
	register_post_type( 'poem' , $args );
}
