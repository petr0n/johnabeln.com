<?php

/**
 * Register custom widget areas ( aka sidebars )
 */
register_sidebar( array(
	'name' => 'Sidebar',
	'id' => 'sidebar',
	'class' => 'widgetFeed-widget',
	'description' => 'Sidebar',
	'before_widget' => '<li class="widgetFeed-widget %2$s"><div class="widgetFeed-content">',
	'after_widget' => '</div></li>',
	'before_title' => '<h4 class="widgetFeed-title">',
	'after_title' => '</h4>'
));
