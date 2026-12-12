<?php the_post(); ?>

<div class="container">
	<section class="page-header">
		<div class="row">
			<div class="col-md-12">
				<h1 class="page-title orange"><?php the_title(); ?></h1>
			</div>
		</div>
	</section>
	<section class="article row">
		<article class="composition-body col-sm-12">
			<?php the_content(); ?>
		</article>
	</section>
</div>