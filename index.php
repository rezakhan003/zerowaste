<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package ZeroWaste_Lifestyle_Pro
 */

get_header();
?>

<div class="container">
	<div class="grid lg:grid-cols-3 gap-8">
		
		<!-- Main Content Area -->
		<div class="lg:col-span-2">
			
			<?php if ( is_home() && ! is_front_page() ) : ?>
				<header class="page-header reveal">
					<h1 class="page-title"><?php single_post_title(); ?></h1>
					<div class="page-description">
						<p><?php esc_html_e( 'Discover the latest zero-waste tips, eco-friendly recipes, and sustainable living guides to help you reduce your environmental footprint.', 'zerowaste-lifestyle-pro' ); ?></p>
					</div>
				</header>
			<?php endif; ?>

			<?php if ( is_front_page() && is_home() ) : ?>
				<!-- Hero Section for Front Page -->
				<section class="hero-section reveal">
					<div class="hero-content">
						<h1 class="hero-title">
							<?php esc_html_e( 'Live Zero-Waste,', 'zerowaste-lifestyle-pro' ); ?>
							<span class="text-primary"><?php esc_html_e( 'Save the Planet', 'zerowaste-lifestyle-pro' ); ?></span>
						</h1>
						<p class="hero-description lead">
							<?php esc_html_e( 'Join thousands of eco-warriors in creating a sustainable future. Discover practical tips, delicious recipes, and innovative DIY solutions for zero-waste living.', 'zerowaste-lifestyle-pro' ); ?>
						</p>
						<div class="hero-actions">
							<a href="<?php echo esc_url( home_url( '/zero-waste-tips/' ) ); ?>" class="btn btn-primary">
								<?php esc_html_e( 'Explore Tips', 'zerowaste-lifestyle-pro' ); ?>
							</a>
							<a href="<?php echo esc_url( home_url( '/carbon-calculator/' ) ); ?>" class="btn btn-outline">
								<?php esc_html_e( 'Calculate Impact', 'zerowaste-lifestyle-pro' ); ?>
							</a>
						</div>
					</div>
					
					<?php if ( has_post_thumbnail() && is_singular() ) : ?>
						<div class="hero-image">
							<?php the_post_thumbnail( 'zw-hero', array( 'loading' => 'eager', 'class' => 'hero-img' ) ); ?>
						</div>
					<?php endif; ?>
				</section>

				<!-- Featured Content Categories -->
				<section class="featured-categories reveal">
					<div class="grid md:grid-cols-3">
						<div class="category-card eco-tip-card">
							<div class="card-header">
								<span class="category-icon">💡</span>
								<h3><?php esc_html_e( 'Zero-Waste Tips', 'zerowaste-lifestyle-pro' ); ?></h3>
							</div>
							<div class="card-body">
								<p><?php esc_html_e( 'Practical advice for reducing waste in your daily life.', 'zerowaste-lifestyle-pro' ); ?></p>
								<a href="<?php echo esc_url( home_url( '/zero-waste-tips/' ) ); ?>" class="btn btn-secondary">
									<?php esc_html_e( 'View Tips', 'zerowaste-lifestyle-pro' ); ?>
								</a>
							</div>
						</div>

						<div class="category-card recipe-card">
							<div class="card-header">
								<span class="category-icon">🥗</span>
								<h3><?php esc_html_e( 'Eco Recipes', 'zerowaste-lifestyle-pro' ); ?></h3>
							</div>
							<div class="card-body">
								<p><?php esc_html_e( 'Delicious plant-based recipes with minimal waste.', 'zerowaste-lifestyle-pro' ); ?></p>
								<a href="<?php echo esc_url( home_url( '/eco-recipes/' ) ); ?>" class="btn btn-secondary">
									<?php esc_html_e( 'Browse Recipes', 'zerowaste-lifestyle-pro' ); ?>
								</a>
							</div>
						</div>

						<div class="category-card diy-card">
							<div class="card-header">
								<span class="category-icon">🔨</span>
								<h3><?php esc_html_e( 'DIY Guides', 'zerowaste-lifestyle-pro' ); ?></h3>
							</div>
							<div class="card-body">
								<p><?php esc_html_e( 'Create sustainable alternatives with our step-by-step guides.', 'zerowaste-lifestyle-pro' ); ?></p>
								<a href="<?php echo esc_url( home_url( '/diy-guides/' ) ); ?>" class="btn btn-secondary">
									<?php esc_html_e( 'Start Creating', 'zerowaste-lifestyle-pro' ); ?>
								</a>
							</div>
						</div>
					</div>
				</section>
			<?php endif; ?>

			<!-- Posts Loop -->
			<?php if ( have_posts() ) : ?>
				<section class="posts-section">
					
					<?php if ( ! is_front_page() || ! is_home() ) : ?>
						<header class="section-header reveal">
							<h2><?php esc_html_e( 'Latest Posts', 'zerowaste-lifestyle-pro' ); ?></h2>
							<p><?php esc_html_e( 'Stay updated with our newest content on sustainable living.', 'zerowaste-lifestyle-pro' ); ?></p>
						</header>
					<?php endif; ?>

					<div class="posts-grid">
						<?php
						$post_count = 0;
						while ( have_posts() ) :
							the_post();
							$post_count++;
							?>
							
							<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card card reveal' ); ?> style="animation-delay: <?php echo esc_attr( $post_count * 100 ); ?>ms;">
								
								<?php if ( has_post_thumbnail() ) : ?>
									<div class="post-thumbnail">
										<a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
											<?php the_post_thumbnail( 'zw-featured', array( 'loading' => 'lazy' ) ); ?>
										</a>
										
										<?php
										// Display sustainability badge if metrics exist
										$metrics = zw_get_sustainability_metrics( get_the_ID() );
										if ( ! empty( array_filter( $metrics ) ) ) :
										?>
											<div class="sustainability-badge">
												<span class="badge-icon">🌱</span>
												<span class="badge-text"><?php esc_html_e( 'Eco-Friendly', 'zerowaste-lifestyle-pro' ); ?></span>
											</div>
										<?php endif; ?>
									</div>
								<?php endif; ?>

								<div class="card-body">
									<header class="post-header">
										<?php
										$categories = get_the_category();
										if ( ! empty( $categories ) ) :
										?>
											<div class="post-categories">
												<?php foreach ( $categories as $category ) : ?>
													<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="post-category">
														<?php echo esc_html( $category->name ); ?>
													</a>
												<?php endforeach; ?>
											</div>
										<?php endif; ?>

										<?php
										if ( is_singular() ) :
											the_title( '<h1 class="post-title">', '</h1>' );
										else :
											the_title( '<h2 class="post-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' );
										endif;
										?>

										<div class="post-meta">
											<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
												<?php echo esc_html( get_the_date() ); ?>
											</time>
											<span class="meta-separator">•</span>
											<span class="reading-time">
												<?php
												$word_count = str_word_count( strip_tags( get_the_content() ) );
												$reading_time = ceil( $word_count / 200 );
												printf( 
													/* translators: %d: Reading time in minutes */
													esc_html( _n( '%d min read', '%d min read', $reading_time, 'zerowaste-lifestyle-pro' ) ), 
													$reading_time 
												);
												?>
											</span>
										</div>
									</header>

									<div class="post-excerpt">
										<?php
										if ( has_excerpt() ) {
											the_excerpt();
										} else {
											echo '<p>' . esc_html( wp_trim_words( get_the_content(), 20, '...' ) ) . '</p>';
										}
										?>
									</div>

									<?php
									// Display sustainability metrics if available
									if ( ! empty( array_filter( $metrics ) ) ) :
									?>
										<div class="post-metrics">
											<?php if ( ! empty( $metrics['co2_savings'] ) ) : ?>
												<div class="metric-item">
													<span class="metric-icon">🌍</span>
													<span class="metric-value"><?php echo esc_html( $metrics['co2_savings'] ); ?>kg</span>
													<span class="metric-label"><?php esc_html_e( 'CO₂ Saved', 'zerowaste-lifestyle-pro' ); ?></span>
												</div>
											<?php endif; ?>
											
											<?php if ( ! empty( $metrics['waste_reduced'] ) ) : ?>
												<div class="metric-item">
													<span class="metric-icon">♻️</span>
													<span class="metric-value"><?php echo esc_html( $metrics['waste_reduced'] ); ?>kg</span>
													<span class="metric-label"><?php esc_html_e( 'Waste Reduced', 'zerowaste-lifestyle-pro' ); ?></span>
												</div>
											<?php endif; ?>
										</div>
									<?php endif; ?>

									<footer class="post-footer">
										<a href="<?php the_permalink(); ?>" class="read-more-btn">
											<?php esc_html_e( 'Read More', 'zerowaste-lifestyle-pro' ); ?>
											<span aria-hidden="true">→</span>
										</a>
									</footer>
								</div>
							</article>

						<?php endwhile; ?>
					</div>

					<!-- Modern Pagination -->
					<nav class="pagination-nav reveal" aria-label="<?php esc_attr_e( 'Posts Navigation', 'zerowaste-lifestyle-pro' ); ?>">
						<?php
						echo paginate_links( array(
							'prev_text' => '<span aria-hidden="true">←</span> ' . esc_html__( 'Previous', 'zerowaste-lifestyle-pro' ),
							'next_text' => esc_html__( 'Next', 'zerowaste-lifestyle-pro' ) . ' <span aria-hidden="true">→</span>',
							'type'      => 'list',
						) );
						?>
					</nav>

				</section>
			<?php else : ?>
				
				<!-- No Posts Found -->
				<section class="no-posts-section reveal">
					<div class="no-posts-content">
						<div class="no-posts-icon">🌱</div>
						<h2><?php esc_html_e( 'Nothing to compost here yet!', 'zerowaste-lifestyle-pro' ); ?></h2>
						<p><?php esc_html_e( 'It looks like we don\'t have any content matching your request. Start your zero-waste journey with our featured categories below.', 'zerowaste-lifestyle-pro' ); ?></p>
						<div class="no-posts-actions">
							<a href="<?php echo esc_url( home_url( '/zero-waste-tips/' ) ); ?>" class="btn btn-primary">
								<?php esc_html_e( 'Browse Zero-Waste Tips', 'zerowaste-lifestyle-pro' ); ?>
							</a>
							<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-outline">
								<?php esc_html_e( 'Back to Home', 'zerowaste-lifestyle-pro' ); ?>
							</a>
						</div>
					</div>
				</section>

			<?php endif; ?>

		</div><!-- .main-content -->

		<!-- Sidebar -->
		<aside class="sidebar">
			
			<!-- Sustainability Tracker Widget -->
			<?php if ( is_active_sidebar( 'sustainability-tracker' ) ) : ?>
				<div class="sidebar-section reveal">
					<h3><?php esc_html_e( 'Your Impact', 'zerowaste-lifestyle-pro' ); ?></h3>
					<?php dynamic_sidebar( 'sustainability-tracker' ); ?>
				</div>
			<?php endif; ?>

			<!-- Main Sidebar -->
			<?php if ( is_active_sidebar( 'sidebar-1' ) ) : ?>
				<div class="sidebar-section reveal">
					<?php dynamic_sidebar( 'sidebar-1' ); ?>
				</div>
			<?php else : ?>
				
				<!-- Default Sidebar Content -->
				<div class="sidebar-section card reveal">
					<h3><?php esc_html_e( 'Start Your Zero-Waste Journey', 'zerowaste-lifestyle-pro' ); ?></h3>
					<p><?php esc_html_e( 'Every small action counts towards a more sustainable future. Begin with simple changes and watch your positive impact grow.', 'zerowaste-lifestyle-pro' ); ?></p>
					<a href="<?php echo esc_url( home_url( '/carbon-calculator/' ) ); ?>" class="btn btn-primary">
						<?php esc_html_e( 'Calculate Your Footprint', 'zerowaste-lifestyle-pro' ); ?>
					</a>
				</div>

				<div class="sidebar-section card reveal">
					<h3><?php esc_html_e( 'Recent Eco Tips', 'zerowaste-lifestyle-pro' ); ?></h3>
					<?php
					$recent_tips = new WP_Query( array(
						'post_type'      => 'zw_tip',
						'posts_per_page' => 3,
						'post_status'    => 'publish',
					) );

					if ( $recent_tips->have_posts() ) :
					?>
						<ul class="recent-tips-list">
							<?php while ( $recent_tips->have_posts() ) : $recent_tips->the_post(); ?>
								<li>
									<a href="<?php the_permalink(); ?>">
										<span class="tip-icon">💡</span>
										<span class="tip-title"><?php the_title(); ?></span>
									</a>
								</li>
							<?php endwhile; ?>
						</ul>
						<?php wp_reset_postdata(); ?>
					<?php else : ?>
						<p><?php esc_html_e( 'No tips available yet. Check back soon for more sustainable living advice!', 'zerowaste-lifestyle-pro' ); ?></p>
					<?php endif; ?>
				</div>

			<?php endif; ?>

		</aside><!-- .sidebar -->

	</div><!-- .grid -->
</div><!-- .container -->

<?php
get_footer();?>