<?php get_header(); ?>

<main class="main">

	<!-- Page Title -->
	<div class="page-title">
		<div class="heading">
			<div class="container">
				<div class="row d-flex justify-content-center text-center">
					<div class="col-lg-8">
						<h1>
							<?php single_cat_title(); ?>
						</h1>
						<p class="mb-0">
							<?php echo wp_trim_words(category_description(), 18); ?>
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
					<li><a
							href="<?php echo site_url('/categories'); ?>">Categories</a>
					</li>
					<li class="current"><?php single_cat_title(); ?>
					</li>
				</ol>
			</div>
		</nav>
	</div><!-- End Page Title -->

	<!-- Starter Section Section -->
	<section id="starter-section" class="starter-section section">
		<div class="container" data-aos="fade-up">
			<?php
            // Display the category description/content
            echo category_description();
?>
		</div>
	</section><!-- /Starter Section Section -->

</main>

<?php get_footer(); ?>