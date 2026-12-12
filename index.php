<?php the_post(); ?>

<div class="container">
	<?php if ( have_posts() ) : ?>
		<?php
			// Start the loop.
			while ( have_posts() ) : the_post(); ?>
	<section class="article row">
		<article class="userFormatted col-sm-8">
			<h1 class="userFormatted-title"><?php the_title(); ?></h1>xx3
			<?php the_content(); ?>
		</article>
			<?php endwhile;
			endif; ?>
		<?php try_get_sidebar(); ?>
	</section>
</div>

<?php /*

<!-- <section id="book">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<h4 class="cursive red">Featured Book</h4>
			</div>
		</div>
		<div class="row">
			<div class="col-lg-3">
				<img src="images/rings-of-paris-book.png" alt="Rings of Paris">
			</div>
			<div class="col-lg-9">
				<div class="book">
					<h2 class="book-title">Rings of Paris</h2>
					<p class="book-subtitle">SoftWaters European Series, No. 2</p>
					<div class="book-meta">
						<div class="book-series"><span class="brown">series:</span> <a href="">SoftWaters European Series</a></div>&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;
						<div class="book-genre"><span class="brown">genre:</span> European Murder Mystery</div>
					</div>
					<p class="book-desc">On the next European trip, Beth and Gannon Waters make this a combination work and vacation for the two of them. After some encouragement, close friends the Spears also make this a vacation trip, the location is Paris.</p>
					<p class="pull-right"><a href="">Read More</a></p>
				</div>
			</div>
		</div>
	</div>
</section>
<div class="color-bar">
	<div class="color brown-bg"></div>
	<div class="color teal-bg"></div>
	<div class="color cream-bg"></div>
	<div class="color orange-bg"></div>
	<div class="color red-bg"></div>
</div>



<section id="about" class="shadow-dark">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 mx-auto">
				<h2 class="cursive cream">About John</h2>
				<img src="images/headshot.jpg" alt="John Abeln">
				<p class="lead">Having escaped corporate life, I began writing fiction writing more seriously, getting My work published through Amazon, his primary marketing base. Beside the murder/mystery genre, John has also ventured into Science Fiction, and twenty-first century children short stories as well. His books are available in paperback and Kindle.</p>
			</div>
		</div>
	</div>
</section>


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
 -->
 */ ?>