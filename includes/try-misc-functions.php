<?php

/**
 * Loads template part file
 *
 * @param string $slug The slug name for the generic template or sub-directory
 * @param string $name The name of the specialised template
 * @param bool $echo Echo output immediately or buffered and returned
 * @param array $param Array of additional params to include in scope
 */
function try_get_template_part( $slug, $name, $echo = true, $params = array() ) {
	global $posts, $post, $wp_did_header, $wp_query, $wp_rewrite, $wpdb, $wp_version, $wp, $id, $comment, $user_ID;

	do_action( "get_template_part_{$slug}", $slug, $name );

	$templates = array();
	if ( isset( $name ) ) {
		$templates[] = "{$slug}/{$name}.php";
		$templates[] = "{$slug}-{$name}.php";
	}
	$templates[] = "{$slug}.php";

	$template_file = locate_template( $templates, false, false );

	// e.g. an ACF layout with no matching partial: render nothing instead of a fatal error
	if ( ! $template_file ) return;

	// Add query vars and params to scope
	if ( is_array( $wp_query->query_vars ) ) {
		extract( $wp_query->query_vars, EXTR_SKIP );
	}
	extract( $params, EXTR_SKIP );

	// Buffer output and return if echo is false
	if( !$echo ) ob_start();
	require( $template_file );
	if( !$echo ) return ob_get_clean();
}

/**
 * Renders the current page's ACF "content_sections" flexible content field,
 * one partials/{layout_name}.php per row
 */
function try_render_sections() {
	if ( ! function_exists( 'have_rows' ) ) return; // ACF inactive

	$ctr = 1;
	while ( have_rows( 'content_sections' ) ) : the_row();
		try_get_template_part( 'partials', get_row_layout(), true, array(
			'ctr'           => $ctr,
			'section_class' => $ctr == 1 ? 'first' : '',
		) );
		$ctr++;
	endwhile;
}

/**
 * Turns an ACF select/checkbox value (string or array) into a class attribute string.
 * The "none" choice adds no class.
 *
 * @param array|string|null $styles
 * @return string
 */
function try_class_list( $styles ){
	return implode( ' ', array_diff( array_filter( (array) $styles ), array( 'none' ) ) );
}

/**
 * Name of a post's first term in a taxonomy, or '' if it has none
 *
 * @param int $post_id
 * @param string $taxonomy
 * @return string
 */
function try_first_term_name( $post_id, $taxonomy ) {
	$terms = get_the_terms( $post_id, $taxonomy );
	return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
}

/**
 * Debug tool - displays contents of any variable wrapped in pre tags
 *
 * @param $variable Variable you want to debug
 */
function try_debug( $variable ) {
	echo "<pre>";
	if( is_array( $variable ) || is_object( $variable ) ) {
		print_r( $variable );
	} else {
		var_dump( $variable );
	}
	echo "</pre>";
}
