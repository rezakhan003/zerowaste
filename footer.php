	</main><!-- #main -->

	<!-- Modern Footer Section -->
	<footer id="colophon" class="site-footer" role="contentinfo">
		
		<!-- Footer Widgets Area -->
		<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) || is_active_sidebar( 'footer-3' ) ) : ?>
			<div class="footer-widgets">
				<div class="container">
					<div class="grid md:grid-cols-3">
						
						<?php if ( is_active_sidebar( 'footer-1' ) ) : ?>
							<div class="footer-widget-area">
								<?php dynamic_sidebar( 'footer-1' ); ?>
							</div>
						<?php endif; ?>

						<?php if ( is_active_sidebar( 'footer-2' ) ) : ?>
							<div class="footer-widget-area">
								<?php dynamic_sidebar( 'footer-2' ); ?>
							</div>
						<?php endif; ?>

						<?php if ( is_active_sidebar( 'footer-3' ) ) : ?>
							<div class="footer-widget-area">
								<?php dynamic_sidebar( 'footer-3' ); ?>
							</div>
						<?php endif; ?>

						<!-- Default Footer Content if no widgets -->
						<?php if ( ! is_active_sidebar( 'footer-1' ) && ! is_active_sidebar( 'footer-2' ) && ! is_active_sidebar( 'footer-3' ) ) : ?>
							
							<!-- About Section -->
							<div class="footer-widget-area">
								<h4><?php esc_html_e( 'About Zero-Waste Living', 'zerowaste-lifestyle-pro' ); ?></h4>
								<p><?php esc_html_e( 'Join our community of eco-conscious individuals working together to create a sustainable future through zero-waste lifestyle choices.', 'zerowaste-lifestyle-pro' ); ?></p>
								<div class="sustainability-stats">
									<div class="stat-item">
										<span class="stat-number"><?php echo esc_html( wp_count_posts()->publish ?? 0 ); ?></span>
										<span class="stat-label"><?php esc_html_e( 'Posts Published', 'zerowaste-lifestyle-pro' ); ?></span>
									</div>
									<div class="stat-item">
										<span class="stat-number"><?php echo esc_html( wp_count_posts( 'zw_tip' )->publish ?? 0 ); ?></span>
										<span class="stat-label"><?php esc_html_e( 'Tips Shared', 'zerowaste-lifestyle-pro' ); ?></span>
									</div>
								</div>
							</div>

							<!-- Quick Links -->
							<div class="footer-widget-area">
								<h4><?php esc_html_e( 'Quick Links', 'zerowaste-lifestyle-pro' ); ?></h4>
								<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer Navigation', 'zerowaste-lifestyle-pro' ); ?>">
									<?php if ( has_nav_menu( 'footer' ) ) : ?>
										<?php
										wp_nav_menu(
											array(
												'theme_location' => 'footer',
												'menu_class'     => 'footer-menu',
												'container'      => false,
												'depth'          => 1,
											)
										);
										?>
									<?php else : ?>
										<ul class="footer-menu">
											<li><a href="<?php echo esc_url( home_url( '/zero-waste-tips/' ) ); ?>"><?php esc_html_e( 'Zero-Waste Tips', 'zerowaste-lifestyle-pro' ); ?></a></li>
											<li><a href="<?php echo esc_url( home_url( '/eco-recipes/' ) ); ?>"><?php esc_html_e( 'Eco Recipes', 'zerowaste-lifestyle-pro' ); ?></a></li>
											<li><a href="<?php echo esc_url( home_url( '/diy-guides/' ) ); ?>"><?php esc_html_e( 'DIY Guides', 'zerowaste-lifestyle-pro' ); ?></a></li>
											<li><a href="<?php echo esc_url( home_url( '/carbon-calculator/' ) ); ?>"><?php esc_html_e( 'Carbon Calculator', 'zerowaste-lifestyle-pro' ); ?></a></li>
											<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Us', 'zerowaste-lifestyle-pro' ); ?></a></li>
											<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'zerowaste-lifestyle-pro' ); ?></a></li>
										</ul>
									<?php endif; ?>
								</nav>
							</div>

							<!-- Newsletter & Social -->
							<div class="footer-widget-area">
								<h4><?php esc_html_e( 'Stay Connected', 'zerowaste-lifestyle-pro' ); ?></h4>
								<p><?php esc_html_e( 'Get weekly zero-waste tips and eco-friendly recipes delivered to your inbox.', 'zerowaste-lifestyle-pro' ); ?></p>
								
								<!-- Newsletter Signup Form -->
								<form class="newsletter-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
									<input type="hidden" name="action" value="zw_newsletter_signup">
									<?php wp_nonce_field( 'zw_newsletter_nonce', 'zw_newsletter_nonce' ); ?>
									<div class="form-group">
										<label for="newsletter-email" class="sr-only"><?php esc_html_e( 'Email Address', 'zerowaste-lifestyle-pro' ); ?></label>
										<input type="email" id="newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Your email address', 'zerowaste-lifestyle-pro' ); ?>" required class="form-input">
										<button type="submit" class="btn btn-primary">
											<?php esc_html_e( 'Subscribe', 'zerowaste-lifestyle-pro' ); ?>
										</button>
									</div>
								</form>

								<!-- Social Media Links -->
								<?php if ( has_nav_menu( 'social' ) ) : ?>
									<div class="social-links">
										<h5><?php esc_html_e( 'Follow Us', 'zerowaste-lifestyle-pro' ); ?></h5>
										<?php
										wp_nav_menu(
											array(
												'theme_location' => 'social',
												'menu_class'     => 'social-menu',
												'container'      => false,
												'depth'          => 1,
												'link_before'    => '<span class="sr-only">',
												'link_after'     => '</span>',
											)
										);
										?>
									</div>
								<?php endif; ?>
							</div>

						<?php endif; ?>

					</div><!-- .grid -->
				</div><!-- .container -->
			</div><!-- .footer-widgets -->
		<?php endif; ?>

		<!-- Sustainability Impact Banner -->
		<div class="sustainability-impact">
			<div class="container">
				<div class="impact-content">
					<h3><?php esc_html_e( 'Together We\'ve Made an Impact', 'zerowaste-lifestyle-pro' ); ?></h3>
					<div class="impact-stats">
						<div class="impact-stat">
							<span class="impact-icon">🌍</span>
							<span class="impact-number" data-count="2847">0</span>
							<span class="impact-label"><?php esc_html_e( 'KG CO₂ Saved', 'zerowaste-lifestyle-pro' ); ?></span>
						</div>
						<div class="impact-stat">
							<span class="impact-icon">♻️</span>
							<span class="impact-number" data-count="1523">0</span>
							<span class="impact-label"><?php esc_html_e( 'Items Recycled', 'zerowaste-lifestyle-pro' ); ?></span>
						</div>
						<div class="impact-stat">
							<span class="impact-icon">🌱</span>
							<span class="impact-number" data-count="892">0</span>
							<span class="impact-label"><?php esc_html_e( 'Plastic Items Avoided', 'zerowaste-lifestyle-pro' ); ?></span>
						</div>
						<div class="impact-stat">
							<span class="impact-icon">💰</span>
							<span class="impact-number" data-count="4312">0</span>
							<span class="impact-label"><?php esc_html_e( 'Dollars Saved', 'zerowaste-lifestyle-pro' ); ?></span>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Footer Bottom -->
		<div class="footer-bottom">
			<div class="container">
				<div class="footer-bottom-content">
					
					<!-- Copyright & Credits -->
					<div class="site-info">
						<p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>. <?php esc_html_e( 'All rights reserved.', 'zerowaste-lifestyle-pro' ); ?></p>
						<p class="theme-credits">
							<?php
							printf(
								/* translators: 1: Theme name, 2: Theme author. */
								esc_html__( 'Powered by %1$s theme for sustainable living.', 'zerowaste-lifestyle-pro' ),
								'<a href="https://zerowastethemes.com/">ZeroWaste Lifestyle Pro</a>'
							);
							?>
						</p>
					</div>

					<!-- Footer Legal Links -->
					<nav class="footer-legal" aria-label="<?php esc_attr_e( 'Legal Navigation', 'zerowaste-lifestyle-pro' ); ?>">
						<ul class="legal-menu">
							<li><a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy Policy', 'zerowaste-lifestyle-pro' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/terms-of-service/' ) ); ?>"><?php esc_html_e( 'Terms of Service', 'zerowaste-lifestyle-pro' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/sustainability-commitment/' ) ); ?>"><?php esc_html_e( 'Sustainability Commitment', 'zerowaste-lifestyle-pro' ); ?></a></li>
						</ul>
					</nav>

					<!-- Back to Top Button -->
					<button class="back-to-top" aria-label="<?php esc_attr_e( 'Back to top', 'zerowaste-lifestyle-pro' ); ?>" title="<?php esc_attr_e( 'Back to top', 'zerowaste-lifestyle-pro' ); ?>">
						<span class="back-to-top-icon" aria-hidden="true">↑</span>
					</button>

				</div><!-- .footer-bottom-content -->
			</div><!-- .container -->
		</div><!-- .footer-bottom -->

	</footer><!-- #colophon -->

</div><!-- #page -->

<!-- Performance Monitoring (Development) -->
<?php if ( WP_DEBUG && current_user_can( 'manage_options' ) ) : ?>
	<div id="performance-monitor" class="sr-only">
		<p>Queries: <?php echo esc_html( get_num_queries() ); ?> | Load time: <?php timer_stop(1); ?>s</p>
	</div>
<?php endif; ?>

<?php wp_footer(); ?>

<!-- Modern Loading Animation -->
<div id="loading-overlay" class="loading-overlay" aria-hidden="true">
	<div class="loading-spinner">
		<div class="spinner-ring"></div>
		<p><?php esc_html_e( 'Loading sustainable content...', 'zerowaste-lifestyle-pro' ); ?></p>
	</div>
</div>

</body>
</html>