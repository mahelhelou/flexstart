<footer id="footer" class="footer">

	<div class="footer-newsletter">
		<div class="container">
			<div class="row justify-content-center text-center">
				<div class="col-lg-6">
					<h4>Join Our Newsletter</h4>
					<p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
					<form action="forms/newsletter.php" method="post" class="php-email-form">
						<div class="newsletter-form"><input type="email" name="email"><input type="submit"
								value="Subscribe"></div>
						<div class="loading">Loading</div>
						<div class="error-message"></div>
						<div class="sent-message">Your subscription request has been sent. Thank you!</div>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="container footer-top">
		<div class="row gy-4">
			<div class="col-lg-4 col-md-6 footer-about">
				<a href="index.html" class="d-flex align-items-center">
					<span class="sitename">FlexStart</span>
				</a>
				<div class="footer-contact pt-3">
					<p>A108 Adam Street</p>
					<p>New York, NY 535022</p>
					<p class="mt-3"><strong>Phone:</strong> <span>+1 5589 55488 55</span></p>
					<p><strong>Email:</strong> <span>info@example.com</span></p>
				</div>
			</div>

			<div class="col-lg-2 col-md-3 footer-links">
				<h4>Useful Links</h4>
				<ul>
					<li><i class="bi bi-chevron-right"></i> <a href="#hero">Home</a></li>
					<li><i class="bi bi-chevron-right"></i> <a href="#about">About us</a></li>
					<li><i class="bi bi-chevron-right"></i> <a href="#services">Services</a></li>
					<li><i class="bi bi-chevron-right"></i> <a
							href="<?php echo site_url('/terms-of-service') ?>">Terms
							of service</a></li>
				</ul>
			</div>

			<div class="col-lg-2 col-md-3 footer-links">
				<h4>Our Services</h4>
				<ul>
					<?php
                        $services = new WP_Query([
                            'post_type'				=> 'service',
                            'posts_per_page'	=> 4
                        ]);

							if ($services->have_posts()) : while ($services->have_posts()) : $services->the_post(); ?>

					<li><i class="bi bi-chevron-right"></i> <a
							href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</li>

					<?php
							        wp_reset_postdata();
							endwhile;
							endif;
							?>
				</ul>
			</div>

			<div class="col-lg-4 col-md-12">
				<h4>Follow Us</h4>
				<p>Cras fermentum odio eu feugiat lide par naso tierra videa magna derita valies</p>
				<div class="social-links d-flex">
					<a href="https://x.com/mahelhelou"><i class="bi bi-twitter-x"></i></a>
					<a href="https://facebook.com/mahelhelou"><i class="bi bi-facebook"></i></a>
					<a href=""><i class="bi bi-instagram"></i></a>
					<a href="https://linkedin.com/in/mahelhelou"><i class="bi bi-linkedin"></i></a>
				</div>
			</div>

		</div>
	</div>

	<div class="container copyright text-center mt-4">
		<p>© <span>Copyright</span> <strong class="px-1 sitename">FlexStart</strong> <span>All Rights Reserved</span>
		</p>
		<div class="credits">
			<!-- All the links in the footer should remain intact. -->
			<!-- You can delete the links only if you've purchased the pro version. -->
			<!-- Licensing information: https://bootstrapmade.com/license/ -->
			<!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
			Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
		</div>
	</div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
		class="bi bi-arrow-up-short"></i></a>

<?php wp_footer(); ?>
</body>

</html>