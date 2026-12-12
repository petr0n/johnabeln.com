<?php

// Series taxonomy

// hook into the init action and call create_activity_taxonomies when it fires
add_action( 'init', 'create_series_taxonomy' );

function create_series_taxonomy() {
    $labels = array(
        'name'              => _x( 'Series', 'taxonomy general name' ),
        'singular_name'     => _x( 'Series', 'taxonomy singular name' ),
        'search_items'      => __( 'Search Series' ),
        'all_items'         => __( 'All Series' ),
        'parent_item'       => __( 'Parent Series' ),
        'parent_item_colon' => __( 'Parent Series:' ),
        'edit_item'         => __( 'Edit Series' ),
        'update_item'       => __( 'Update Series' ),
        'add_new_item'      => __( 'Add New Series' ),
        'new_item_name'     => __( 'New Series Name' ),
        'menu_name'         => __( 'Series' ),
    );

    $reg_args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'series' ),
    );
 
    register_taxonomy( 'series', array( 'book' ), $reg_args );
}
