<?php get_header(); ?>

<main class="main">

	<!-- Page Title -->
	<div class="page-title">
		<div class="heading">
			<div class="container">
				<div class="row d-flex justify-content-center text-center">
					<div class="col-lg-8">
						<h1>Blog Details</h1>
						<p class="mb-0">
							<?php echo wp_strip_all_tags(wp_trim_words(get_the_content(), 30)) ?>
						</p>
					</div>
				</div>
			</div>
		</div>
		<nav class="breadcrumbs">
			<div class="container">
				<ol>
					<li><a
							href="<?php echo site_url('/') ?>">Home</a>
					</li>
					<li><a
							href="<?php echo get_permalink(get_option('page_for_posts')) ?>">Blog</a>
					</li>
					<li class="current"><?php the_title(); ?></li>
				</ol>
			</div>
		</nav>
	</div><!-- End Page Title -->

	<div class="container">
		<div class="row">

			<div class="col-lg-8">

				<!-- Blog Details Section -->
				<section id="blog-details" class="blog-details section">
					<div class="container">

						<article class="article">

							<div class="post-img">
								<img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'large'); ?>"
									alt="<?php the_title(); ?>"
									class="img-fluid">
							</div>

							<h2 class="title"><?php the_title(); ?>
							</h2>

							<div class="meta-top">
								<ul>
									<!-- Author -->
									<li class="d-flex align-items-center">
										<i class="bi bi-person"></i>
										<a
											href="<?php echo get_author_posts_url(get_the_author_meta('ID')); ?>">
											<?php the_author(); ?>
										</a>
									</li>

									<!-- Date -->
									<li class="d-flex align-items-center">
										<i class="bi bi-clock"></i>
										<a
											href="<?php the_permalink(); ?>">
											<time
												datetime="<?php echo get_the_date('c'); ?>">
												<?php echo get_the_date('M j, Y'); ?>
											</time>
										</a>
									</li>

									<!-- Comments -->
									<li class="d-flex align-items-center">
										<i class="bi bi-chat-dots"></i>
										<a
											href="<?php comments_link(); ?>">
											<?php comments_number('0 Comments', '1 Comment', '% Comments'); ?>
										</a>
									</li>
								</ul>
							</div><!-- End meta top -->


							<div class="content">
								<p>
									Similique neque nam consequuntur ad non maxime aliquam quas. Quibusdam animi
									praesentium. Aliquam et laboriosam eius aut nostrum quidem aliquid dicta.
									Et eveniet enim. Qui velit est ea dolorem doloremque deleniti aperiam unde soluta.
									Est cum et quod quos aut ut et sit sunt. Voluptate porro consequatur assumenda
									perferendis dolore.
								</p>

								<p>
									Sit repellat hic cupiditate hic ut nemo. Quis nihil sunt non reiciendis. Sequi in
									accusamus harum vel aspernatur. Excepturi numquam nihil cumque odio. Et voluptate
									cupiditate.
								</p>

								<blockquote>
									<p>
										Et vero doloremque tempore voluptatem ratione vel aut. Deleniti sunt animi aut.
										Aut eos aliquam doloribus minus autem quos.
									</p>
								</blockquote>

								<p>
									Sed quo laboriosam qui architecto. Occaecati repellendus omnis dicta inventore
									tempore provident voluptas mollitia aliquid. Id repellendus quia. Asperiores nihil
									magni dicta est suscipit perspiciatis. Voluptate ex rerum assumenda dolores nihil
									quaerat.
									Dolor porro tempora et quibusdam voluptas. Beatae aut at ad qui tempore corrupti
									velit quisquam rerum. Omnis dolorum exercitationem harum qui qui blanditiis neque.
									Iusto autem itaque. Repudiandae hic quae aspernatur ea neque qui. Architecto
									voluptatem magni. Vel magnam quod et tempora deleniti error rerum nihil tempora.
								</p>

								<h3>Et quae iure vel ut odit alias.</h3>
								<p>
									Officiis animi maxime nulla quo et harum eum quis a. Sit hic in qui quos fugit ut
									rerum atque. Optio provident dolores atque voluptatem rem excepturi molestiae qui.
									Voluptatem laborum omnis ullam quibusdam perspiciatis nulla nostrum. Voluptatum est
									libero eum nesciunt aliquid qui.
									Quia et suscipit non sequi. Maxime sed odit. Beatae nesciunt nesciunt accusamus quia
									aut ratione aspernatur dolor. Sint harum eveniet dicta exercitationem minima.
									Exercitationem omnis asperiores natus aperiam dolor consequatur id ex sed. Quibusdam
									rerum dolores sint consequatur quidem ea.
									Beatae minima sunt libero soluta sapiente in rem assumenda. Et qui odit voluptatem.
									Cum quibusdam voluptatem voluptatem accusamus mollitia aut atque aut.
								</p>
								<img src="assets/img/blog/blog-inside-post.jpg" class="img-fluid" alt="">

								<h3>Ut repellat blanditiis est dolore sunt dolorum quae.</h3>
								<p>
									Rerum ea est assumenda pariatur quasi et quam. Facilis nam porro amet nostrum. In
									assumenda quia quae a id praesentium. Quos deleniti libero sed occaecati aut porro
									autem. Consectetur sed excepturi sint non placeat quia repellat incidunt labore.
									Autem facilis hic dolorum dolores vel.
									Consectetur quasi id et optio praesentium aut asperiores eaque aut. Explicabo omnis
									quibusdam esse. Ex libero illum iusto totam et ut aut blanditiis. Veritatis numquam
									ut illum ut a quam vitae.
								</p>
								<p>
									Alias quia non aliquid. Eos et ea velit. Voluptatem maxime enim omnis ipsa voluptas
									incidunt. Nulla sit eaque mollitia nisi asperiores est veniam.
								</p>

							</div><!-- End post content -->

							<!-- <div class="meta-bottom">
								<i class="bi bi-folder"></i>
								<ul class="cats">
									<li><a href="#">Business</a></li>
								</ul>

								<i class="bi bi-tags"></i>
								<ul class="tags">
									<li><a href="#">Creative</a></li>
									<li><a href="#">Tips</a></li>
									<li><a href="#">Marketing</a></li>
								</ul>
							</div>End meta bottom -->

						</article>

					</div>
				</section><!-- /Blog Details Section -->


				<!-- Blog Comments Section -->
				<section id="blog-comments" class="blog-comments section">
					<div class="container">

						<?php if (have_comments()) : ?>
						<h4 class="comments-count">
							<?php comments_number('No Comments', '1 Comment', '% Comments'); ?>
						</h4>

						<ol class="comment-list">
							<?php
                wp_list_comments([
                    'style'       => 'ol',
                    'short_ping'  => true,
                    'avatar_size' => 64,
                    'reply_text'  => '<i class="bi bi-reply-fill"></i> Reply',
                ]);
						    ?>
						</ol>
						<?php else : ?>
						<h4 class="comments-count">No Comments</h4>
						<?php endif; ?>

						<!-- Comment Form -->
						<div class="comment-respond">
							<?php
            comment_form([
						    'class_submit' => 'btn btn-primary', // add Bootstrap class
						    'title_reply'  => 'Leave a Comment',
						    'comment_field' =>
						        '<p class="comment-form-comment"><textarea id="comment" name="comment" cols="45" rows="5" placeholder="Your Comment*" required></textarea></p>',
						    'fields' => [
						        'author' =>
						            '<p class="comment-form-author"><input id="author" name="author" type="text" placeholder="Name*" required></p>',
						        'email' =>
						            '<p class="comment-form-email"><input id="email" name="email" type="email" placeholder="Email*" required></p>',
						    ],
            ]);
?>
						</div><!-- End Comment Form -->

					</div>
				</section><!-- /Blog Comments Section -->


				<!-- Comment Form Section -->
				<section id="comment-form" class="comment-form section">
					<div class="container">

						<?php
        comment_form([
            'class_form'   => 'row g-3', // form container class
            'class_submit' => 'btn btn-primary',
            'title_reply'  => '<h4>Post Comment</h4>',
            'comment_notes_before' => '<p>Your email address will not be published. Required fields are marked *</p>',
            'comment_field' =>
                '<div class="col-12 form-group"><textarea name="comment" class="form-control" placeholder="Your Comment*" required></textarea></div>',
            'fields' => [
                'author' =>
                    '<div class="col-md-6 form-group"><input id="author" name="author" type="text" class="form-control" placeholder="Your Name*" required></div>',
                'email' =>
                    '<div class="col-md-6 form-group"><input id="email" name="email" type="email" class="form-control" placeholder="Your Email*" required></div>',
                'url' =>
                    '<div class="col-12 form-group"><input id="url" name="url" type="url" class="form-control" placeholder="Your Website"></div>',
            ],
            'submit_button' => '<div class="col-12 text-center"><button type="submit" class="btn btn-primary">%1$s</button></div>',
        ]);
?>

					</div>
				</section><!-- /Comment Form Section -->


			</div>

			<?php get_sidebar(); ?>

		</div>
	</div>

</main>

<?php get_footer(); ?>