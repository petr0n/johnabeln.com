<?php  ?>
<section id="full_width_narrow" class="<?php echo $params['section_class']; ?>">
	<div class="container">
		<div class="row">
			<div class="col-lg-6 col-lg-offset-3"><?php 
				if(get_sub_field('section_title')) : ?>
					<h2 class="cream"><?php echo get_sub_field('section_title'); ?></h2><?php 
				endif; ?>				
				<div class="composition-body"><?php 
					echo get_sub_field('section_copy'); ?>		
				</div>
			</div>
		</div>
	</div>
</section>