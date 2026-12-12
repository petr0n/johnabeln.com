<section class="book-page-header">
	<div class="container">
		<div class="row">
			<div class="col-md-3">
				<figure nvs-animation-delay="500" nvs-animation-type="fadeInUp">
					<img src="<?php echo esc_url( get_field('front_cover_thumb') ); ?>" alt="<?php the_title_attribute(); ?>" class="">
				</figure>
			</div>
			<div class="col-md-6">
				<div class="book" nvs-animation-delay="500" nvs-animation-type="fadeInUp">
					<h1 class="book-title"><?php the_title(); ?></h1><?php 
					$series = try_first_term_name($post->ID, 'series');
					$genre = try_first_term_name($post->ID, 'genre');  ?>
					<div class="book-meta">
						<div class="book-series"><span class="brown">Series:</span> <?php echo $series; ?></div><br>
						<div class="book-genre"><span class="brown">Genre:</span> <?php echo $genre; ?></div>
					</div>
					<div class="book-desc composition-body"><?php 
						// echo the_field('home_page_snippet');
						echo the_field('book_page_content'); ?>
					</div>
				</div>
			</div>
			<div class="col-md-3">
				<?php if ( get_field('amazon_link_url') ) : ?>
				<div class="buynow-wrapper">
					<div class="buynow-txt">
						Purchase on Amazon
					</div>
					<div class="buynow-btn">
						<a href="<?php echo esc_url( get_field('amazon_link_url') ); ?>" target="_blank" rel="noopener">BUY NOW</a>
					</div>
				</div>
				<?php endif; ?>
			</div>

		</div>
	</div>
</section>
<?php 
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
endif;

?>

