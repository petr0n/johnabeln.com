<?php  ?>
<section id="quote-section">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 col-lg-offset-2"><?php 
				if(get_sub_field('section_title')) : ?>
					<h2 class="red"><?php echo get_sub_field('section_title'); ?></h2><?php 
				endif; ?>
				<div class="quote">
					<div class="quote-copy"><?php 
						echo get_sub_field('section_content'); ?>
					</div><?php 
					if (get_sub_field('quote_byline')) : ?>
						<div class="quote-byline">&mdash; <?php 
							echo get_sub_field('quote_byline'); ?>
						</div><?php 
					endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>