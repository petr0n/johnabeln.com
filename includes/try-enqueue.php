<?php

/**
 * Front End CSS
 */
function try_load_styles() {
	// filemtime as version so a rebuild busts browser caches
	wp_enqueue_style('main-style', get_template_directory_uri() . '/dist/styles/app.css', array(), filemtime(get_template_directory() . '/dist/styles/app.css'), 'screen');
}
add_action('wp_enqueue_scripts', 'try_load_styles');

/**
 * Front End JS
 */
function try_load_scripts() {
	// Theme Script
	wp_enqueue_script('main', get_template_directory_uri() . '/dist/scripts/app.js', array(), filemtime(get_template_directory() . '/dist/scripts/app.js'), true);

	// WordPress Scripts
	if( is_singular() && get_option('thread_comments') ) wp_enqueue_script('comment-reply');

}
add_action('wp_enqueue_scripts', 'try_load_scripts');
