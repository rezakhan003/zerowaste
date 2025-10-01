<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package ZeroWaste_Lifestyle_Pro
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="format-detection" content="telephone=no">
	<meta name="theme-color" content="#3a9b3a">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	
	<!-- Modern Progressive Web App support -->
	<meta name="apple-mobile-web-app-capable" content="yes">
	<meta name="apple-mobile-web-app-status-bar-style" content="default">
	<meta name="apple-mobile-web-app-title" content="<?php bloginfo('name'); ?>">
	
	<!-- SEO and Social Media Meta Tags -->
	<meta name="description" content="<?php 
		if ( is_singular() ) {
			echo esc_attr( wp_strip_all_tags( get_the_excerpt() ?: get_bloginfo( 'description' ) ) );
		} else {
			echo esc_attr( get_bloginfo( 'description' ) );
		}
	?>">
	
	<?php if ( is_singular() && has_post_thumbnail() ) : ?>
		<meta property="og:image" content="<?php echo esc_url( get_the_post_thumbnail_url( null, 'zw-featured' ) ); ?>">
	<?php endif; ?>

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
	
	<!-- Modern Accessibility Skip Links -->
	<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to main content', 'zerowaste-lifestyle-pro' ); ?></a>
	<a class="skip-link" href="#primary-menu"><?php esc_html_e( 'Skip to navigation', 'zerowaste-lifestyle-pro' ); ?></a>

	<!-- Modern Header with Glass Morphism -->
	<header id="masthead" class="site-header" role="banner">
		<div class="container">
			<div class="header-container">
				
				<!-- Site Branding with Modern Logo -->
				<div class="site-branding">
					<?php if ( has_custom_logo() ) : ?>
						<div class="custom-logo-container">
							<?php the_custom_logo(); ?>
						</div>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo" rel="home">
							<div class="logo-icon">ZW</div>
							<div class="logo-text">
								<?php if ( is_front_page() && is_home() ) : ?>
									<h1 class="site-title"><?php bloginfo( 'name' ); ?></h1>
								<?php else : ?>
									<span class="site-title"><?php bloginfo( 'name' ); ?></span>
								<?php endif; ?>
								
								<?php
								$zw_description = get_bloginfo( 'description', 'display' );
								if ( $zw_description || is_customize_preview() ) :
								?>
									<span class="site-description"><?php echo $zw_description; ?></span>
								<?php endif; ?>
							</div>
						</a>
					<?php endif; ?>
				</div><!-- .site-branding -->

				<!-- Modern Navigation System -->
				<nav id="site-navigation" class="main-navigation" role="navigation" aria-label="<?php esc_attr_e( 'Primary Navigation', 'zerowaste-lifestyle-pro' ); ?>">
					
					<!-- Desktop Navigation Menu -->
					<?php if ( has_nav_menu( 'primary' ) ) : ?>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'primary',
								'menu_id'        => 'primary-menu',
								'menu_class'     => 'nav-menu',
								'container'      => false,
								'depth'          => 2,
								'fallback_cb'    => false,
							)
						);
						?>
					<?php else : ?>
						<ul id="primary-menu" class="nav-menu">
							<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'zerowaste-lifestyle-pro' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/zero-waste-tips/' ) ); ?>"><?php esc_html_e( 'Tips', 'zerowaste-lifestyle-pro' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/eco-recipes/' ) ); ?>"><?php esc_html_e( 'Recipes', 'zerowaste-lifestyle-pro' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/diy-guides/' ) ); ?>"><?php esc_html_e( 'DIY Guides', 'zerowaste-lifestyle-pro' ); ?></a></li>
							<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'zerowaste-lifestyle-pro' ); ?></a></li>
						</ul>
					<?php endif; ?>

					<!-- Mobile Menu Toggle -->
					<button class="menu-toggle" aria-controls="mobile-menu" aria-expanded="false" aria-label="<?php esc_attr_e( 'Toggle Mobile Menu', 'zerowaste-lifestyle-pro' ); ?>">
						<span class="hamburger">
							<span class="hamburger-line"></span>
							<span class="hamburger-line"></span>
							<span class="hamburger-line"></span>
						</span>
						<span class="sr-only"><?php esc_html_e( 'Menu', 'zerowaste-lifestyle-pro' ); ?></span>
					</button>

				</nav><!-- #site-navigation -->

				<!-- Sustainability Action Button -->
				<div class="header-actions">
					<a href="<?php echo esc_url( home_url( '/carbon-calculator/' ) ); ?>" class="btn btn-eco">
						<span><?php esc_html_e( 'Calculate Impact', 'zerowaste-lifestyle-pro' ); ?></span>
					</a>
				</div>

			</div><!-- .header-container -->
		</div><!-- .container -->

		<!-- Mobile Menu Drawer -->
		<div class="mobile-menu" id="mobile-menu" aria-hidden="true">
			<div class="mobile-menu-header">
				<h3><?php esc_html_e( 'Navigation', 'zerowaste-lifestyle-pro' ); ?></h3>
				<button class="mobile-menu-close" aria-label="<?php esc_attr_e( 'Close Mobile Menu', 'zerowaste-lifestyle-pro' ); ?>">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			
			<div class="mobile-menu-content">
				<?php if ( has_nav_menu( 'primary' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'menu_class'     => 'mobile-nav-menu',
							'container'      => false,
							'depth'          => 2,
						)
					);
					?>
				<?php else : ?>
					<ul class="mobile-nav-menu">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'zerowaste-lifestyle-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/zero-waste-tips/' ) ); ?>"><?php esc_html_e( 'Zero-Waste Tips', 'zerowaste-lifestyle-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/eco-recipes/' ) ); ?>"><?php esc_html_e( 'Eco Recipes', 'zerowaste-lifestyle-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/diy-guides/' ) ); ?>"><?php esc_html_e( 'DIY Guides', 'zerowaste-lifestyle-pro' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About', 'zerowaste-lifestyle-pro' ); ?></a></li>
					</ul>
				<?php endif; ?>

				<!-- Mobile Actions -->
				<div class="mobile-menu-actions">
					<a href="<?php echo esc_url( home_url( '/carbon-calculator/' ) ); ?>" class="btn btn-primary">
						<?php esc_html_e( 'Calculate Your Impact', 'zerowaste-lifestyle-pro' ); ?>
					</a>
				</div>

				<!-- Social Menu in Mobile -->
				<?php if ( has_nav_menu( 'social' ) ) : ?>
					<div class="mobile-social-menu">
						<h4><?php esc_html_e( 'Follow Us', 'zerowaste-lifestyle-pro' ); ?></h4>
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'social',
								'menu_class'     => 'social-links',
								'container'      => false,
								'depth'          => 1,
								'link_before'    => '<span class="sr-only">',
								'link_after'     => '</span>',
							)
						);
						?>
					</div>
				<?php endif; ?>
			</div><!-- .mobile-menu-content -->
		</div><!-- .mobile-menu -->

		<!-- Mobile Menu Overlay -->
		<div class="mobile-menu-overlay" aria-hidden="true"></div>

	</header><!-- #masthead -->

	<!-- Sustainability Progress Bar (Optional) -->
	<?php if ( is_front_page() || is_home() ) : ?>
		<div class="sustainability-progress-bar" role="complementary" aria-label="<?php esc_attr_e( 'Sustainability Progress', 'zerowaste-lifestyle-pro' ); ?>">
			<div class="container">
				<div class="progress-items">
					<div class="progress-item">
						<span class="progress-icon">♻️</span>
						<span class="progress-text"><?php esc_html_e( 'Tips Shared', 'zerowaste-lifestyle-pro' ); ?></span>
						<span class="progress-count"><?php echo esc_html( wp_count_posts( 'zw_tip' )->publish ?? 0 ); ?></span>
					</div>
					<div class="progress-item">
						<span class="progress-icon">🌱</span>
						<span class="progress-text"><?php esc_html_e( 'Recipes Created', 'zerowaste-lifestyle-pro' ); ?></span>
						<span class="progress-count"><?php echo esc_html( wp_count_posts( 'eco_recipe' )->publish ?? 0 ); ?></span>
					</div>
					<div class="progress-item">
						<span class="progress-icon">🔨</span>
						<span class="progress-text"><?php esc_html_e( 'DIY Guides', 'zerowaste-lifestyle-pro' ); ?></span>
						<span class="progress-count"><?php echo esc_html( wp_count_posts( 'diy_guide' )->publish ?? 0 ); ?></span>
					</div>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<!-- Main Content Area -->
	<main id="main" class="site-main" role="main"><?php
// Note: Closing main tag and other structure tags will be in footer.php