<?php
/* Template Name: Categories Page */
get_header();
?>

<main class="main">

	<!-- Page Title -->
	<div class="page-title">
		<div class="heading">
			<div class="container">
				<div class="row d-flex justify-content-center text-center">
					<div class="col-lg-8">
						<h1><?php the_title(); ?></h1>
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

	<!-- Categories Section -->
	<section id="categories-section" class="categories-section section">
		<div class="container text-center" data-aos="fade-up">
			<?php
            $categories = get_categories(array(
                'orderby' => 'random',
                'order'   => 'ASC',
                                'hide_empty' => 0,
            ));

if ($categories) {
    foreach ($categories as $category) {
        // Random font size between 18px and 40px
        $font_size = rand(18, 40);
        echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" ';
        echo 'style="display:inline-block; margin:8px; font-size:' . $font_size . 'px; text-decoration:none;" ';
        echo 'class="category-link">';
        echo esc_html($category->name);
        echo '</a>';
    }
} else {
    echo '<p>No categories found.</p>';
}
?>
		</div>
	</section><!-- /Categories Section -->

</main>

<?php get_footer(); ?>