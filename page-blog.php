<?php 

the_post(); 
$args = array(
	'post_type' 		=> 'post',
	'post_status'		=> 'publish',
	'posts_per_page'	=> 10,
	'orderby'   => 'date',
  'order' => 'DESC',
	'paged'				=> get_query_var('paged')
);
query_posts( $args ); ?>


<div class="container blog">
	<section class="page-header">
		<div class="row">
			<div class="col-md-12" style="text-align: center;">
				<h1 class="red">John's Blog</h1>
			</div>
		</div>
	</section>
	<section class="row">
		<div class="col-md-8"><?php 
			if( have_posts() ):
				while ( have_posts() ) : the_post(); ?>
					<article>
						<h2 class="article-title"><?php the_title(); ?></h2>
						<div class="date"><?php the_time('F jS, Y') ?></div>
						<div class="composition-body"><?php 
							the_content(); ?>
						</div>
					</article>
					<div class="hr">&nbsp;</div><?php 
				endwhile; 
			endif; 
			the_posts_pagination();
			wp_reset_query(); ?>
		</div><?php 
		try_get_sidebar(); ?>
	</section>
</div>