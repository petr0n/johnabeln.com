<section id="two_column" class="<?php echo try_class_list(get_sub_field('section_style')); ?>">
	<div class="container"><?php 
		if (get_sub_field('section_title')) : ?>
			<div class="row">
				<div class="col-lg-12">
					<div class="section-title">
						<h3 class="red" nvs-animation-delay="100" nvs-animation-type="bounceInDown"><?php echo get_sub_field('section_title'); ?></h3>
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
</section>