<div class="col-lg-4 sidebar">
	<div class="widgets-container">
		<!-- Custom widgets -->
		<?php if (is_active_sidebar('blog-sidebar')) : ?>
		<?php dynamic_sidebar('blog-sidebar'); ?>
		<?php endif; ?>
		<!-- Search Widget -->
		<div class="search-widget widget-item">
			<h3 class="widget-title">Search</h3>
			<!-- Form -->
			<form role="search" method="get" class="search-form"
				action="<?php echo esc_url(home_url('/')); ?>">
				<input type="search" class="search-field" placeholder="Search …"
					value="<?php echo get_search_query(); ?>"
					name="s" />
				<button type="submit" class="search-submit" title="Search">
					<i class="bi bi-search"></i>
				</button>
			</form>

		</div>
		<!--/Search Widget -->

		<!-- Categories Widget -->
		<div class="categories-widget widget-item">
			<h3 class="widget-title">Categories</h3>
			<ul class="mt-3">
				<?php
                $categories = get_categories(array(
        'orderby' => 'name',
        'order'   => 'ASC',
        'number'  => 7, // <-- limit to 7 categories
    ));

		foreach ($categories as $category) {
		    echo '<li>';
		    echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">';
		    echo esc_html($category->name) . ' <span>(' . intval($category->count) . ')</span>';
		    echo '</a>';
		    echo '</li>';
		}
		?>
			</ul>

		</div>
		<!--/Categories Widget -->

		<!-- Recent Posts Widget -->
		<div class="recent-posts-widget widget-item">
			<h3 class="widget-title">Recent Posts</h3>

			<?php
    $recent_posts = new WP_Query([
		'post_type'      => 'post',
		'posts_per_page' => 5, // Number of recent posts
		'orderby'        => 'date',
		'order'          => 'DESC',
    ]);

		if ($recent_posts->have_posts()) :
		    while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
			<div class="post-item d-flex mb-3">
				<?php if (has_post_thumbnail()) : ?>
				<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'thumbnail'); ?>"
					alt="<?php the_title(); ?>"
					class="flex-shrink-0 me-2" />
				<?php else : ?>
				<img src="<?php echo get_template_directory_uri(); ?>/assets/img/blog/default-thumbnail.jpg"
					alt="<?php the_title(); ?>"
					class="flex-shrink-0 me-2" />
				<?php endif; ?>
				<div>
					<h4><a
							href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h4>
					<time
						datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
				</div>
			</div>
			<?php endwhile;
		wp_reset_postdata();
		else : ?>
			<p>No recent posts found.</p>
			<?php endif; ?>
		</div>
		<!--/Recent Posts Widget -->

		<!-- Tags Widget -->
		<div class="tags-widget widget-item">
			<h3 class="widget-title">Tags</h3>
			<ul>
				<?php
  $tags = get_tags();
		if ($tags) :
		    foreach ($tags as $tag) : ?>
				<li>
					<a
						href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>">
						<?php echo esc_html($tag->name); ?>
					</a>
				</li>
				<?php endforeach;
		endif;
		?>
			</ul>

		</div>
		<!--/Tags Widget -->
	</div>
</div>