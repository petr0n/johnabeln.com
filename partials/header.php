<nav class="navbar navbar-expand-lg fixed-top" id="mainNav">
	<div class="container">
		<!-- <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
			<span class="navbar-toggler-icon"></span>
		</button> -->
		<div class="page-title">
			<h1 class="brown"><a href="/">John Abeln</a></h1>
			<p class="lead orange">author/writer/adventurer</p>
		</div>
		<div class="mobile-nav-wrapper">
			<div class="nav-wrapper">
				<div class="nav-icon" role="button" tabindex="0" aria-label="Menu">
					<span></span>
					<span></span>
					<span></span>
					<span></span>
				</div>
			</div>
			<?php wp_nav_menu( array(
				'theme_location' => 'primary-navigation',
				'container' => 'div',
				'container_class' => 'collapse navbar-collapse',
				'container_id' => 'navbarResponsive',
				'menu' => 'Header',
				'menu_class' => 'navbar-nav ml-auto',
				'menu_id' => 'menu-main-nav'
			)); ?>
		</div>
	</div>
</nav> 
<header class="header">
	<div class="header-container container">
	</div>
</header>
<div class="color-bar" nvs-animation-delay="100" nvs-animation-type="zoomIn">
	<div class="color brown-bg"></div>
	<div class="color teal-bg"></div>
	<div class="color cream-bg"></div>
	<div class="color orange-bg"></div>
	<div class="color red-bg"></div>
</div>
