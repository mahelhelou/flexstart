<?php get_header(); ?>

<main class="main">

	<!-- Page Title -->
	<div class="page-title">
		<div class="heading">
			<div class="container">
				<div class="row d-flex justify-content-center text-center">
					<div class="col-lg-8">
						<h1><?php the_title(); ?></h1>
						<p class="mb-0">
							<?php echo wp_trim_words(get_the_content(), 18) ?>
						</p>
					</div>
				</div>
			</div>
		</div>
		<nav class="breadcrumbs">
			<div class="container">
				<ol>
					<li><a
							href="<?php echo site_url('/'); ?>">Home</a>
					</li>
					<li class="current"><?php the_title(); ?></li>
				</ol>
			</div>
		</nav>
	</div><!-- End Page Title -->

	<!-- Starter Section Section -->
	<section id="starter-section" class="starter-section section">

		<!-- Section Title -->
		<!-- <div class="container section-title" data-aos="fade-up">
			<h2>Starter Section</h2>
			<p>Extended Section Title</p>
		</div>End Section Title -->

		<div class="container" data-aos="fade-up">
			<!-- <p>Use this page as a starter for your own custom pages.</p> -->
			<?php the_content(); ?>
		</div>

	</section><!-- /Starter Section Section -->

</main>

<?php get_footer(); ?>