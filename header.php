<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta content="width=device-width, initial-scale=1.0" name="viewport">
	<meta name="author" content="Mahmoud Elhelou">
	<meta name="description" content="UCAS Course - Content Management Systems - Final Project">

	<link
		href="<?php echo get_template_directory_uri() . '/assets/img/favicon.png'; ?>"
		rel="icon">
	<link
		href="<?php echo get_template_directory_uri() . '/assets/img/apple-touch-icon.png'; ?>"
		rel="apple-touch-icon">
	<?php wp_head(); ?>
</head>

<body class="index-page">

	<header id="header" class="header d-flex align-items-center fixed-top">
		<div class="container-fluid container-xl position-relative d-flex align-items-center">

			<a href="<?php echo site_url('/'); ?>"
				class="logo d-flex align-items-center me-auto">
				<!-- Uncomment the line below if you also wish to use an image logo -->
				<img src="<?php echo get_template_directory_uri() . '/assets/img/logo.png'; ?>"
					alt="Site logo">
				<h1 class="sitename">FlexStart</h1>
			</a>

			<nav id="navmenu" class="navmenu">
				<ul>
					<li><a href="#hero" class="active">Home<br></a></li>
					<li><a href="#about">About</a></li>
					<li><a href="#services">Services</a></li>
					<li><a href="#portfolio">Portfolio</a></li>
					<li><a href="#team">Team</a></li>
					<li><a
							href="<?php echo get_permalink(get_option('page_for_posts')); ?>">Blog</a>
					</li>
					<li><a href="#contact">Contact</a></li>
				</ul>
				<i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
			</nav>

			<a class="btn-getstarted flex-md-shrink-0" href="index.html#about">Login</a>

		</div>
	</header>