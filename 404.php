<?php get_header(); ?>

<div class="container text-center py-5">
	<div class="display-1 user-select-none">(╯︵╰,)</div>
	<h1 class="h2 fw-bold text-dark mt-4">
		404 - Page Not Found!
	</h1>
	<p class="lead text-muted mt-3">
		Sorry, the page you are looking for doesn’t exist or may have been removed.
	</p>
	<a class="btn btn-primary mt-4 px-4 py-2 rounded-pill"
		href="<?php echo esc_url(home_url('/')); ?>">
		Back to Home
	</a>
</div>

<?php get_footer(); ?>