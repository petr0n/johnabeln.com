<?php 
/*
* Template name: Home Page
*/
 the_post(); 
?>
<?php 

if (have_rows('content_sections')) :
	while(have_rows('content_sections')) : the_row();  
		if ( get_row_layout() == 'featured_book_section' ) : 
			$featured_book = get_sub_field('selected_book');
			if ($featured_book) :  
				// override $post
				$post = $featured_book[0];
				setup_postdata( $post ); 
				$series = try_first_term_name($post->ID, 'series');
				$genre = try_first_term_name($post->ID, 'genre'); ?>
				<section id="featured-book" class="">
					<div class="container">
						<!-- <div class="row">
							<div class="col-lg-11">
								<h3 class="red section-title align-left">Featured Book</h3>
							</div>
						</div> -->
						<div class="row">
							<div class="col-lg-1">
								<div class="ribbon-wrapper" nvs-animation-delay="500" nvs-animation-type="tada">
									<img src="<?php bloginfo('template_url'); ?>/images/featured-book-ribbon.png" alt="Featured Book" class="ribbon">
								</div>
							</div>
							<div class="col-lg-3">
								<figure nvs-animation-delay="500" nvs-animation-type="fadeInUp">
									<img src="<?php echo esc_url( get_field('front_cover_thumb') ); ?>" alt="<?php the_title_attribute(); ?>" class="">
								</figure>
							</div>
							<div class="col-lg-8">
								<div class="book" nvs-animation-delay="500" nvs-animation-type="fadeInUp">
									<h2 class="book-title"><a href="<?php echo get_permalink(); ?>"><?php the_title(); ?></a></h2>
									<p class="book-subtitle"><?php echo the_field('sub_title'); ?></p>
									<div class="book-meta">
										<div class="book-series"><span class="brown">series:</span> <?php echo $series; ?></div>
										&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
										<div class="book-genre"><span class="brown">genre:</span> <?php echo $genre; ?></div>
									</div>
									<div class="book-desc composition-body">
										<?php echo the_field('home_page_snippet'); ?>
									</div>
									<p class="pull-right"><a href="<?php echo get_permalink(); ?>">Read More</a></p>
								</div>
							</div>
						</div>
					</div>
				</section><?php 
				wp_reset_postdata();
			endif; 
			get_template_part('partials/color-bar');
		elseif ( get_row_layout() == 'narrow_column_section' ) : ?>
			<section id="about" class="shadow-dark">
				<div class="container">
					<div class="row">
						<div class="col-lg-8 col-lg-offset-2">
							<div class="section-title">
								<h2 class="cream" nvs-animation-delay="250" nvs-animation-type="fadeInRight"><?php echo get_sub_field('section_title'); ?></h2>
							</div>
							<img src="<?php echo esc_url( get_sub_field('section_image') ); ?>" alt="<?php echo esc_attr( get_sub_field('section_title') ); ?>" nvs-animation-delay="250" nvs-animation-type="fadeInLeftBig">
							<div class="composition-body" nvs-animation-delay="250" nvs-animation-type="fadeInRight">
								<?php echo get_sub_field('section_copy'); ?>
							</div>
						</div>
					</div>
				</div>
			</section><?php 
		elseif ( get_row_layout() == 'content_section' ) : ?>
			<section id="content_section">
				<div class="container">
					<div class="row">
						<div class="col-lg-12">
							<div class="composition-body">
								<?php echo get_sub_field('section_content'); ?>
							</div>
						</div>
					</div>
				</div>
			</section><?php 
		elseif ( get_row_layout() == 'recent_blog_posts' ) : ?>
			<section id="blog">
				<div class="container">
					<div class="row">
						<div class="col-lg-8 col-lg-offset-2">
							<div class="section-title">
								<h3 class="red" nvs-animation-delay="100" nvs-animation-type="bounceInDown">Blog - Recent Posts</h3>
							</div>
							<ul class="two-cols"><?php 
								$args = array(
									'numberposts' => 6,
									'orderby' => 'post_date',
									'order' => 'DESC',
									'post_type' => 'post');
								$recent_posts = wp_get_recent_posts($args);
								foreach( $recent_posts as $recent ) : ?>
									<li>
										<a href="<?php echo get_permalink($recent['ID']); ?>"><?php echo $recent['post_title']; ?></a>
										<div class="dateline"><?php echo date( 'M j, Y', strtotime( $recent['post_date'] ) ); ?></div>
									</li>
								<?php
								endforeach; 
								wp_reset_query(); ?>
							</ul>
						</div>
					</div>
				</div>
			</section><?php 
		elseif ( get_row_layout() == 'horizontal_blocks' ) : ?>
		<section id="horizontal-blocks" class="cream-tiles">
			<div class="row">
				<div class="container">
					<div class="col-lg-12"><h3 class="orange"><?php echo get_sub_field('section_title'); ?></h3></div>
				</div>
			</div>
			<div class="row">
				<div class="container">
					<div class="col-lg-3"></div>
				</div>
			</div>
		</section>
		<?php
		elseif ( get_row_layout() == 'side_by_side_content' ) :  
			//var_dump(get_sub_field('section_style')); ?>
			<section id="side_by_side" class="<?php echo try_class_list(get_sub_field('section_style')); ?>">
				<div class="container"><?php 
					if (get_sub_field('section_title')) : ?>
						<div class="row">
							<div class="col-lg-12">
								<div class="section-title">
									<h3 class="red header-thin" nvs-animation-delay="100" nvs-animation-type="bounceInDown"><?php echo get_sub_field('section_title'); ?></h3>
								</div>
							</div>
						</div><?php 
					endif; ?>
					<div class="row">
						<div class="col-lg-5">
							<div class="composition-body">
								<?php echo get_sub_field('left_content'); ?>
							</div>
						</div>
						<div class="col-lg-5 col-lg-offset-1">
							<div class="composition-body">
								<?php echo get_sub_field('right_content'); ?>
							</div>
						</div>
					</div>
				</div>
			</section><?php
		endif;
	endwhile;
endif; ?>	




<?php /*

<section id="blog">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 mx-auto">
				<h3 class="cursive red">Blog - Recent Posts</h3>
				<ul class="two-cols">
					<li>
						<a href="">His books are available in paperback and Kindle</a>
						<div class="dateline">- July 5th 2017</div>
					</li>
					<li>
						<a href="">His books are available in paperback and Kindle</a>
						<div class="dateline">- July 5th 2017</div>
					</li>
					<li>
						<a href="">His books are available in paperback and Kindle</a>
						<div class="dateline">- July 5th 2017</div>
					</li>
					<li>
						<a href="">His books are available in paperback and Kindle</a>
						<div class="dateline">- July 5th 2017</div>
					</li>
					<li>
						<a href="">His books are available in paperback and Kindle</a>
						<div class="dateline">- July 5th 2017</div>
					</li>
				</ul>
			</div>
		</div>
	</div>
</section>




<section id="books">
	<div class="container">
		<div class="row">
			<div class="col-lg-12 mx-auto" style="text-align: center;">
				<h2 class="red">SoftWaters European Series</h2>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-3">
				<img src="images/the-arena-cover-flat.jpg" alt="">
				<h3 class="orange">The Arena</h3>
				<h6>No. 1</h6>
				<p><a href="">Read More</a>
			</div>
			<div class="col-lg-3">
				<img src="images/rings-of-paris-cover-flat.jpg" alt="">
				<h3 class="orange">Rings of Paris</h3>
				<h6>No. 2</h6>
				<p><a href="">Read More</a>
			</div>
			<div class="col-lg-3">
				<img src="images/summer-sundays-cover-flat.jpg" alt="">
				<h3 class="orange">Summer Sundays</h3>
				<h6>No. 3</h6>
				<p><a href="">Read More</a>
			</div>
			<div class="col-lg-3">
				<img src="images/a-small-warmth-cover-flat.jpg" alt="">
				<h3 class="orange">A Small Warmth</h3>
				<h6>No. 4</h6>
				<p><a href="">Read More</a>
			</div>
		</div>
	</div>
</section>


<section id="poetry">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 mx-auto">
				<h2 class="red">Poetry</h2>
				<p class="lead">Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aut optio velit inventore, expedita quo laboriosam possimus ea consequatur vitae, doloribus consequuntur ex. Nemo assumenda laborum vel, labore ut velit dignissimos.</p>
			</div>
		</div>
	</div>
</section>
*/ ?>
