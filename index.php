<?php get_header(); ?>

<main class="main">

	<!-- Page Title -->
	<div class="page-title">
		<div class="heading">
			<div class="container">
				<div class="row d-flex justify-content-center text-center">
					<div class="col-lg-8">
						<h1>Blog</h1>
						<p class="mb-0">Odio et unde deleniti. Deserunt numquam exercitationem. Officiis quo odio sint
							voluptas consequatur ut a odio voluptatem. Sit dolorum debitis veritatis natus dolores.
							Quasi ratione sint. Sit quaerat ipsum dolorem.</p>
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

	<div class="container">
		<div class="row">

			<div class="col-lg-8">

				<!-- Blog Posts Section -->
				<section id="blog-posts" class="blog-posts section">

					<div class="container">

						<div class="row gy-4">

							<?php
$blog_posts = new WP_Query([
    'post_type'      => 'post',
    'posts_per_page' => 10
]);

if ($blog_posts->have_posts()) :
    while ($blog_posts->have_posts()) : $blog_posts->the_post(); ?>

							<div class="col-12">
								<article>

									<div class="post-img">
										<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'full'); ?>"
											alt="<?php the_title(); ?>"
											class="img-fluid">
									</div>

									<h2 class="title">
										<a
											href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
									</h2>

									<div class="meta-top">
										<ul>
											<li class="d-flex align-items-center"><i class="bi bi-person"></i>
												<?php the_author(); ?>
											</li>
											<li class="d-flex align-items-center"><i class="bi bi-clock"></i>
												<?php the_time('M j, Y'); ?>
											</li>
											<li class="d-flex align-items-center"><i class="bi bi-chat-dots"></i>
												<?php comments_number('0 Comments', '1 Comment', '% Comments'); ?>
											</li>
										</ul>
									</div>

									<div class="content">
										<?php the_excerpt(); ?>
										<div class="read-more">
											<a
												href="<?php the_permalink(); ?>">Read
												More</a>
										</div>
									</div>

								</article>
							</div>

							<?php endwhile;
    wp_reset_postdata(); // Reset **after** the loop
endif;
?>

						</div><!-- End blog posts list -->

					</div>

				</section><!-- /Blog Posts Section -->

				<!-- Blog Pagination Section -->
				<section id="blog-pagination" class="blog-pagination section">

					<div class="container">
						<div class="d-flex justify-content-center">
							<ul>
								<li><a href="#"><i class="bi bi-chevron-left"></i></a></li>
								<li><a href="#">1</a></li>
								<li><a href="#" class="active">2</a></li>
								<li><a href="#">3</a></li>
								<li><a href="#">4</a></li>
								<li>...</li>
								<li><a href="#">10</a></li>
								<li><a href="#"><i class="bi bi-chevron-right"></i></a></li>
							</ul>
						</div>
					</div>

				</section><!-- /Blog Pagination Section -->

			</div>

			<?php get_sidebar(); ?>

		</div>
	</div>

</main>

<?php get_footer(); ?>