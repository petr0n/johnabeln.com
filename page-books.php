<?php 

the_post(); 
$args = array(
	'post_type' 		=> 'book',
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
	if (get_field('page_sections')) :
		while(has_sub_field('page_sections')) :
			$section_class = $ctr == 1 ? 'first' : '';
			$params = array(
				'ctr' => $ctr,
				'section_class' => $section_class);
			try_get_template_part('partials', get_row_layout(), true, $params);
			$ctr++;
		endwhile;
	endif; ?>
	<section class="book-rows row">
		<div class="col-md-8"><?php 
		if( have_posts() ):
			while ( have_posts() ) : the_post(); 
				$series = wp_get_post_terms($post->ID, 'series');
				$genre = wp_get_post_terms($post->ID, 'genre'); 
				$post_slug =  get_post_field( 'post_name', $post_id ); ?>
				<div class="row">
					<div class="">
						<div class="book">
							<article>
								<div id="<?php echo $post_slug; ?>"></div>
								<h2 class="book-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php 
								if( the_field('sub_title') ) : ?>
									<div class="book-subtitle"><?php echo the_field('sub_title'); ?></div><?php 
								endif; 
								if ($series[0]->name) : ?>
									<div class="book-meta">
										<div class="book-series"><span class="brown">series:</span>&nbsp;&nbsp;<?php echo $series[0]->name; ?></div>
										&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
										<div class="book-genre"><span class="brown">genre:</span>&nbsp;&nbsp;<?php echo $genre[0]->name; ?></div>
									</div><?php 
								endif; ?>
								<div class="composition-body"><?php 
									// echo the_field('home_page_snippet'); 
									echo the_field('book_page_content');?>
								</div>
							</article>
							<figure>
								<a href="<?php the_permalink(); ?>"><img src="<?php echo get_field('front_cover_thumb'); ?>" alt="<?php the_title(); ?>"></a>
								<br><br>
								<div class="buynow-wrapper">
									<div class="buynow-txt">
										Purchase on Amazon
									</div>
									<div class="buynow-btn">
										<a href="<?php echo get_field('amazon_link_url'); ?>" target="_blank">BUY NOW</a>
									</div>
								</div>
							</figure>
						</div>
						<div class="clearfix"></div>
						<?php get_template_part('partials/color-bar'); ?>
					</div>
				</div><?php 
			endwhile; 
		endif; 
		// wp_reset_query(); ?></div>
		<div class="col-md-2 book-nav">
			Browse Books
			<?php 
				if( have_posts() ):
					while ( have_posts() ) : the_post(); 
						$series = wp_get_post_terms($post->ID, 'series');
						$genre = wp_get_post_terms($post->ID, 'genre'); 
						$post_slug =  get_post_field( 'post_name', $post_id ); ?>
							<div class="book"><p class="book-title"><a href="#<?php echo $post_slug; ?>"><?php the_title(); ?></a></p></div>
						<?php 
					endwhile; 
				endif; 
			wp_reset_query(); ?>
		</div>
	</section>
</div>