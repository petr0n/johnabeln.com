<?php

/**
 * add custom classes to nav items - bootstrapping them
 */
add_filter('nav_menu_css_class','arg_menu_classes',110,3);

function arg_menu_classes($classes, $item, $args) {
	if($args->theme_location === 'primary-navigation') { // name need menu
		$classes[] = 'nav-item'; // add classes
	}
	return $classes;
}
add_filter( 'nav_menu_link_attributes', 'menu_add_class', 10, 3 );

function menu_add_class( $atts, $item, $args ) {
	$class = 'nav-link js-scroll-trigger'; // or something based on $item
	$atts['class'] = $class;
	return $atts;
}