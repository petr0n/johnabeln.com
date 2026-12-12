<div class="container">
	<section class="article row">
		<div class="col-sm-8">
			<?php while ( have_posts() ) : the_post(); ?>
				<article class="userFormatted">
					<h1 class="userFormatted-title"><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
			<?php endwhile;
			the_posts_pagination(); ?>
		</div>
		<?php try_get_sidebar(); ?>
	</section>
</div>
