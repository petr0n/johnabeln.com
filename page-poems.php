<?php 

the_post(); 
$args = array(
	'post_type' 		=> 'poem',
	'post_status'		=> 'publish',
	'posts_per_page'	=> 20,
	'paged'				=> get_query_var('paged')
);
query_posts( $args ); ?>

<div class="container books">
	<section class="page-header">
		<div class="row">
			<div class="col-md-12">
				<div nvs-animation-delay="500" nvs-animation-type="fadeInUp">
					<h1 class="page-title orange"><?php the_title(); ?></h1>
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
	endif; ?>
	<section class="book-rows"><?php /* */
		if( have_posts() ):
			while ( have_posts() ) : the_post(); 
				$series = wp_get_post_terms($post->ID, 'series');
				$genre = wp_get_post_terms($post->ID, 'genre'); ?>
				<div class="row">
					<div class="col-md-8 col-md-offset-2">
						<div class="book">
							<article nvs-animation-delay="250" nvs-animation-type="fadeInUp">
								<h2 class="book-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php 
								if( the_field('sub_title') ) : ?>
									<div class="book-subtitle"><?php echo the_field('sub_title'); ?></div><?php 
								endif; 
								if ($series[0]->name) : ?>
									<div class="book-meta">
										<div class="book-series"><span class="brown">series:</span>&nbsp;&nbsp;<?php echo $series[0]->name; ?></div>
										&nbsp;&nbsp;&nbsp;
										<?php 
										if ($genre[0]->name) : ?>
											|&nbsp;&nbsp;&nbsp;
											<div class="book-genre">
												<span class="brown">genre:</span>&nbsp;&nbsp;<?php 
												echo $genre[0]->name; ?>
											</div><?php
										endif; ?>
									</div><?php 
								endif; 
								echo the_field('home_page_snippet'); ?>
									<div class="composition-body"><?php 
									echo the_field('home_page_snippet'); ?>
								</div>
							</article>
						</div>
						<div class="clearfix"></div>
						<?php get_template_part('partials/color-bar'); ?>
					</div>
				</div><?php 
			endwhile; 
		endif; 
		wp_reset_query(); ?>
	</section>
</div>