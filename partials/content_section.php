<?php  ?>
<section id="full_width_wide" class="<?php echo $params['section_class']; ?>">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 col-lg-offset-2"><?php 
				if(get_sub_field('section_title')) : ?>
					<h2 class="cream"><?php echo get_sub_field('section_title'); ?></h2><?php 
				endif; ?>
				<div class="composition-body">
					<?php echo get_sub_field('section_content'); ?>
				</div>
			</div>
		</div>
	</div>
</section>