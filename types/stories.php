<?php

// Xxxx Post Type

//// XXXX : replace "XXXX" with whatever it is you are registering
add_action('init', 'stories_register');

function stories_register() {
	$labels = array(
		'name' 			=> _x('Stories', 'post type general name'),
		'singular_name' => _x('Story', 'post type singular name'),
		'add_new' 		=> _x('Add New', 'story'),
		'add_new_item'  => __('Add New Story'),
		'edit_item' 	=> __('Edit Story'),
		'new_item' 		=> __('New Story'),
		'view_item' 	=> __('View Stories'),
		'search_items' 	=> __('Search Story'),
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
	register_post_type( 'story' , $args );
}
