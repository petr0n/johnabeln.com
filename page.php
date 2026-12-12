<?php the_post(); ?>
<section class="page-header">
	<div class="container">
		<div class="row">
			<div class="col-md-12">
				<div nvs-animation-delay="500" nvs-animation-type="fadeInUp">
					<h1 class="page-title orange"><?php the_title(); ?></h1>
				</div>
			</div>
		</div>
	</div>
</section><?php 
$ctr = 1;
if (get_field('content_sections')) :
	while(has_sub_field('content_sections')) :
		// var_dump(get_row_layout());
		$section_class = $ctr == 1 ? 'first' : '';
		$params = array(
			'ctr' => $ctr,
			'section_class' => $section_class);
		try_get_template_part('partials', get_row_layout(), true, $params);
		$ctr++;
	endwhile;
endif;
// $ctr = 1;
// if (get_field('page_sections')) :
// 	while(has_sub_field('page_sections')) :
// 		$section_class = $ctr == 1 ? 'first' : '';
// 		$params = array(
// 			'ctr' => $ctr,
// 			'section_class' => $section_class);
// 		try_get_template_part('partials', get_row_layout(), true, $params);
// 		$ctr++;
// 	endwhile;
// endif; ?>

<?php
if ( $post->post_parent == 7 ) : //if poetry page
	$pagelist = get_pages("child_of=".$post->post_parent."&parent=".$post->post_parent."&sort_column=menu_order&sort_order=asc");
	$pages = wp_list_pluck($pagelist, 'ID');
	$current = array_search($post->ID, $pages);
	$prevID = isset($pages[$current-1]) ? $pages[$current-1] : 0;
	$nextID = isset($pages[$current+1]) ? $pages[$current+1] : 0; ?>
	
	<div class="container">
		<div class="row">
			<div class="col-md-12 poetry-nav">
				<div class="navigation"><?php 
					if (!empty($prevID)) : ?>
						<div class="prev">
							<a href="<?php echo get_permalink($prevID); ?>" title="<?php echo esc_attr( get_the_title($prevID) ); ?>">Previous</a>
						</div><?php 
					endif;
					if (!empty($nextID)) : ?>
						<div class="next">
							<a href="<?php echo get_permalink($nextID); ?>" title="<?php echo esc_attr( get_the_title($nextID) ); ?>">Next</a>
						</div><?php 
					endif; ?>
				</div>
			</div>
		</div>
	</div><?php 
endif; ?>