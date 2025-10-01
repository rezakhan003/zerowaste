<?php
/**
 * ZeroWaste Lifestyle Pro functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package ZeroWaste_Lifestyle_Pro
 */

if ( ! defined( 'ZW_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( 'ZW_VERSION', '2.0.0' );
}

if ( ! defined( 'ZW_THEME_DIR' ) ) {
	define( 'ZW_THEME_DIR', get_template_directory() );
}

if ( ! defined( 'ZW_THEME_URI' ) ) {
	define( 'ZW_THEME_URI', get_template_directory_uri() );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function zerowaste_lifestyle_pro_setup() {
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 */
	load_theme_textdomain( 'zerowaste-lifestyle-pro', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support( 'title-tag' );

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support( 'post-thumbnails' );

	// Add support for multiple image sizes
	add_image_size( 'zw-hero', 1920, 1080, true );
	add_image_size( 'zw-featured', 800, 450, true );
	add_image_size( 'zw-card', 400, 300, true );
	add_image_size( 'zw-thumbnail', 150, 150, true );

	// This theme uses wp_nav_menu() in multiple locations.
	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Navigation', 'zerowaste-lifestyle-pro' ),
			'footer'  => esc_html__( 'Footer Navigation', 'zerowaste-lifestyle-pro' ),
			'social'  => esc_html__( 'Social Media Menu', 'zerowaste-lifestyle-pro' ),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'zerowaste_lifestyle_pro_custom_background_args',
			array(
				'default-color' => 'f0f9f0',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 100,
			'width'       => 300,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	// Add support for Block Editor features
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'editor-style.css' );
	add_theme_support( 'responsive-embeds' );

	// Add support for custom line height
	add_theme_support( 'custom-line-height' );

	// Add support for custom units
	add_theme_support( 'custom-units' );

	// Add support for custom spacing
	add_theme_support( 'custom-spacing' );

	// Add support for experimental link color
	add_theme_support( 'experimental-link-color' );

	// Add support for Block Editor color palette
	add_theme_support(
		'editor-color-palette',
		array(
			array(
				'name'  => esc_html__( 'Primary Green', 'zerowaste-lifestyle-pro' ),
				'slug'  => 'primary-green',
				'color' => '#3a9b3a',
			),
			array(
				'name'  => esc_html__( 'Secondary Orange', 'zerowaste-lifestyle-pro' ),
				'slug'  => 'secondary-orange',
				'color' => '#f7b32b',
			),
			array(
				'name'  => esc_html__( 'Recycled Teal', 'zerowaste-lifestyle-pro' ),
				'slug'  => 'recycled-teal',
				'color' => '#16a085',
			),
			array(
				'name'  => esc_html__( 'Composted Brown', 'zerowaste-lifestyle-pro' ),
				'slug'  => 'composted-brown',
				'color' => '#8b4513',
			),
		)
	);

	// Add support for Block Editor gradient presets
	add_theme_support(
		'editor-gradient-presets',
		array(
			array(
				'name'     => esc_html__( 'Green to Orange', 'zerowaste-lifestyle-pro' ),
				'gradient' => 'linear-gradient(135deg, #3a9b3a 0%, #f7b32b 100%)',
				'slug'     => 'green-to-orange',
			),
			array(
				'name'     => esc_html__( 'Earth Tones', 'zerowaste-lifestyle-pro' ),
				'gradient' => 'linear-gradient(135deg, #16a085 0%, #8b4513 100%)',
				'slug'     => 'earth-tones',
			),
		)
	);

	// Add support for Block Editor font sizes
	add_theme_support(
		'editor-font-sizes',
		array(
			array(
				'name' => esc_html__( 'Small', 'zerowaste-lifestyle-pro' ),
				'size' => 14,
				'slug' => 'small',
			),
			array(
				'name' => esc_html__( 'Normal', 'zerowaste-lifestyle-pro' ),
				'size' => 18,
				'slug' => 'normal',
			),
			array(
				'name' => esc_html__( 'Large', 'zerowaste-lifestyle-pro' ),
				'size' => 24,
				'slug' => 'large',
			),
			array(
				'name' => esc_html__( 'Huge', 'zerowaste-lifestyle-pro' ),
				'size' => 32,
				'slug' => 'huge',
			),
		)
	);
}
add_action( 'after_setup_theme', 'zerowaste_lifestyle_pro_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function zerowaste_lifestyle_pro_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'zerowaste_lifestyle_pro_content_width', 1280 );
}
add_action( 'after_setup_theme', 'zerowaste_lifestyle_pro_content_width', 0 );

/**
 * Register widget areas.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function zerowaste_lifestyle_pro_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Primary Sidebar', 'zerowaste-lifestyle-pro' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here for the main sidebar.', 'zerowaste-lifestyle-pro' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s card">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="widget-title">',
			'after_title'   => '</h3>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Widget Area 1', 'zerowaste-lifestyle-pro' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Add widgets here for the first footer column.', 'zerowaste-lifestyle-pro' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Widget Area 2', 'zerowaste-lifestyle-pro' ),
			'id'            => 'footer-2',
			'description'   => esc_html__( 'Add widgets here for the second footer column.', 'zerowaste-lifestyle-pro' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer Widget Area 3', 'zerowaste-lifestyle-pro' ),
			'id'            => 'footer-3',
			'description'   => esc_html__( 'Add widgets here for the third footer column.', 'zerowaste-lifestyle-pro' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="widget-title">',
			'after_title'   => '</h4>',
		)
	);

	register_sidebar(
		array(
			'name'          => esc_html__( 'Sustainability Tracker', 'zerowaste-lifestyle-pro' ),
			'id'            => 'sustainability-tracker',
			'description'   => esc_html__( 'Add sustainability tracking widgets here.', 'zerowaste-lifestyle-pro' ),
			'before_widget' => '<div id="%1$s" class="tracker-widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<h4 class="tracker-title">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'zerowaste_lifestyle_pro_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function zerowaste_lifestyle_pro_scripts() {
	// Enqueue Google Fonts
	wp_enqueue_style(
		'zerowaste-lifestyle-pro-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	// Main stylesheet
	wp_enqueue_style( 'zerowaste-lifestyle-pro-style', get_stylesheet_uri(), array(), ZW_VERSION );
	wp_style_add_data( 'zerowaste-lifestyle-pro-style', 'rtl', 'replace' );

	// Main navigation script
	wp_enqueue_script( 'zerowaste-lifestyle-pro-navigation', get_template_directory_uri() . '/js/navigation.js', array(), ZW_VERSION, true );

	// Modern theme functionality
	wp_enqueue_script( 'zerowaste-lifestyle-pro-theme', get_template_directory_uri() . '/js/theme.js', array(), ZW_VERSION, true );

	// Localize script for AJAX
	wp_localize_script( 'zerowaste-lifestyle-pro-theme', 'zwAjax', array(
		'ajaxurl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'zw_nonce' ),
	) );

	// Comment reply script
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	// Intersection Observer for animations
	wp_enqueue_script( 'zerowaste-lifestyle-pro-observer', get_template_directory_uri() . '/js/observer.js', array(), ZW_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'zerowaste_lifestyle_pro_scripts' );

/**
 * Register Custom Post Types for Zero-Waste Content
 */
function zerowaste_lifestyle_pro_register_post_types() {
	
	// Zero-Waste Tips
	register_post_type( 'zw_tip', array(
		'labels' => array(
			'name'          => __( 'Zero-Waste Tips', 'zerowaste-lifestyle-pro' ),
			'singular_name' => __( 'Zero-Waste Tip', 'zerowaste-lifestyle-pro' ),
			'add_new'       => __( 'Add New Tip', 'zerowaste-lifestyle-pro' ),
			'add_new_item'  => __( 'Add New Zero-Waste Tip', 'zerowaste-lifestyle-pro' ),
			'edit_item'     => __( 'Edit Zero-Waste Tip', 'zerowaste-lifestyle-pro' ),
			'new_item'      => __( 'New Zero-Waste Tip', 'zerowaste-lifestyle-pro' ),
			'view_item'     => __( 'View Zero-Waste Tip', 'zerowaste-lifestyle-pro' ),
			'search_items'  => __( 'Search Zero-Waste Tips', 'zerowaste-lifestyle-pro' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-lightbulb',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ),
		'rewrite'      => array( 'slug' => 'zero-waste-tips' ),
		'show_in_rest' => true,
	) );

	// Eco Recipes
	register_post_type( 'eco_recipe', array(
		'labels' => array(
			'name'          => __( 'Eco Recipes', 'zerowaste-lifestyle-pro' ),
			'singular_name' => __( 'Eco Recipe', 'zerowaste-lifestyle-pro' ),
			'add_new'       => __( 'Add New Recipe', 'zerowaste-lifestyle-pro' ),
			'add_new_item'  => __( 'Add New Eco Recipe', 'zerowaste-lifestyle-pro' ),
			'edit_item'     => __( 'Edit Eco Recipe', 'zerowaste-lifestyle-pro' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-carrot',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ),
		'rewrite'      => array( 'slug' => 'eco-recipes' ),
		'show_in_rest' => true,
	) );

	// DIY Guides
	register_post_type( 'diy_guide', array(
		'labels' => array(
			'name'          => __( 'DIY Guides', 'zerowaste-lifestyle-pro' ),
			'singular_name' => __( 'DIY Guide', 'zerowaste-lifestyle-pro' ),
			'add_new'       => __( 'Add New Guide', 'zerowaste-lifestyle-pro' ),
			'add_new_item'  => __( 'Add New DIY Guide', 'zerowaste-lifestyle-pro' ),
			'edit_item'     => __( 'Edit DIY Guide', 'zerowaste-lifestyle-pro' ),
		),
		'public'       => true,
		'has_archive'  => true,
		'menu_icon'    => 'dashicons-hammer',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'comments' ),
		'rewrite'      => array( 'slug' => 'diy-guides' ),
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'zerowaste_lifestyle_pro_register_post_types' );

/**
 * Register Custom Taxonomies
 */
function zerowaste_lifestyle_pro_register_taxonomies() {
	
	// Difficulty Level
	register_taxonomy( 'difficulty_level', array( 'zw_tip', 'eco_recipe', 'diy_guide' ), array(
		'labels' => array(
			'name'         => __( 'Difficulty Levels', 'zerowaste-lifestyle-pro' ),
			'singular_name'=> __( 'Difficulty Level', 'zerowaste-lifestyle-pro' ),
		),
		'hierarchical' => true,
		'public'       => true,
		'show_in_rest' => true,
	) );

	// Sustainability Category
	register_taxonomy( 'sustainability_category', array( 'zw_tip', 'eco_recipe', 'diy_guide' ), array(
		'labels' => array(
			'name'         => __( 'Sustainability Categories', 'zerowaste-lifestyle-pro' ),
			'singular_name'=> __( 'Sustainability Category', 'zerowaste-lifestyle-pro' ),
		),
		'hierarchical' => true,
		'public'       => true,
		'show_in_rest' => true,
	) );

	// Impact Level
	register_taxonomy( 'impact_level', array( 'zw_tip', 'eco_recipe', 'diy_guide' ), array(
		'labels' => array(
			'name'         => __( 'Impact Levels', 'zerowaste-lifestyle-pro' ),
			'singular_name'=> __( 'Impact Level', 'zerowaste-lifestyle-pro' ),
		),
		'hierarchical' => false,
		'public'       => true,
		'show_in_rest' => true,
	) );
}
add_action( 'init', 'zerowaste_lifestyle_pro_register_taxonomies' );

/**
 * Add Custom Fields for Zero-Waste Content
 */
function zerowaste_lifestyle_pro_add_meta_boxes() {
	add_meta_box(
		'zw_sustainability_metrics',
		__( 'Sustainability Metrics', 'zerowaste-lifestyle-pro' ),
		'zerowaste_lifestyle_pro_sustainability_metrics_callback',
		array( 'zw_tip', 'eco_recipe', 'diy_guide' ),
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'zerowaste_lifestyle_pro_add_meta_boxes' );

/**
 * Callback for sustainability metrics meta box
 */
function zerowaste_lifestyle_pro_sustainability_metrics_callback( $post ) {
	wp_nonce_field( 'zw_sustainability_nonce', 'zw_sustainability_nonce' );
	
	$co2_savings = get_post_meta( $post->ID, '_zw_co2_savings', true );
	$waste_reduced = get_post_meta( $post->ID, '_zw_waste_reduced', true );
	$time_required = get_post_meta( $post->ID, '_zw_time_required', true );
	$cost_savings = get_post_meta( $post->ID, '_zw_cost_savings', true );
	?>
	<table class="form-table">
		<tr>
			<th><label for="zw_co2_savings"><?php _e( 'CO2 Savings (kg)', 'zerowaste-lifestyle-pro' ); ?></label></th>
			<td><input type="number" id="zw_co2_savings" name="zw_co2_savings" value="<?php echo esc_attr( $co2_savings ); ?>" step="0.1" /></td>
		</tr>
		<tr>
			<th><label for="zw_waste_reduced"><?php _e( 'Waste Reduced (kg)', 'zerowaste-lifestyle-pro' ); ?></label></th>
			<td><input type="number" id="zw_waste_reduced" name="zw_waste_reduced" value="<?php echo esc_attr( $waste_reduced ); ?>" step="0.1" /></td>
		</tr>
		<tr>
			<th><label for="zw_time_required"><?php _e( 'Time Required (minutes)', 'zerowaste-lifestyle-pro' ); ?></label></th>
			<td><input type="number" id="zw_time_required" name="zw_time_required" value="<?php echo esc_attr( $time_required ); ?>" /></td>
		</tr>
		<tr>
			<th><label for="zw_cost_savings"><?php _e( 'Cost Savings ($)', 'zerowaste-lifestyle-pro' ); ?></label></th>
			<td><input type="number" id="zw_cost_savings" name="zw_cost_savings" value="<?php echo esc_attr( $cost_savings ); ?>" step="0.01" /></td>
		</tr>
	</table>
	<?php
}

/**
 * Save custom field data
 */
function zerowaste_lifestyle_pro_save_sustainability_metrics( $post_id ) {
	if ( ! isset( $_POST['zw_sustainability_nonce'] ) || ! wp_verify_nonce( $_POST['zw_sustainability_nonce'], 'zw_sustainability_nonce' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$fields = array( 'zw_co2_savings', 'zw_waste_reduced', 'zw_time_required', 'zw_cost_savings' );
	
	foreach ( $fields as $field ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, '_' . $field, sanitize_text_field( $_POST[ $field ] ) );
		}
	}
}
add_action( 'save_post', 'zerowaste_lifestyle_pro_save_sustainability_metrics' );

/**
 * Performance Optimizations
 */

// Remove unused WordPress features for better performance
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

// Optimize jQuery loading
function zerowaste_lifestyle_pro_optimize_jquery() {
	if ( ! is_admin() ) {
		wp_deregister_script( 'jquery' );
		wp_register_script( 'jquery', 'https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js', false, '3.6.0', true );
		wp_enqueue_script( 'jquery' );
	}
}
add_action( 'wp_enqueue_scripts', 'zerowaste_lifestyle_pro_optimize_jquery' );

/**
 * Accessibility Enhancements
 */

// Add skip links
function zerowaste_lifestyle_pro_skip_links() {
	?>
	<a class="skip-link sr-only" href="#main"><?php esc_html_e( 'Skip to main content', 'zerowaste-lifestyle-pro' ); ?></a>
	<a class="skip-link sr-only" href="#primary-menu"><?php esc_html_e( 'Skip to navigation', 'zerowaste-lifestyle-pro' ); ?></a>
	<?php
}
add_action( 'wp_body_open', 'zerowaste_lifestyle_pro_skip_links' );

/**
 * Custom functions for zero-waste features
 */

// Get sustainability metrics
function zw_get_sustainability_metrics( $post_id ) {
	return array(
		'co2_savings'    => get_post_meta( $post_id, '_zw_co2_savings', true ),
		'waste_reduced'  => get_post_meta( $post_id, '_zw_waste_reduced', true ),
		'time_required'  => get_post_meta( $post_id, '_zw_time_required', true ),
		'cost_savings'   => get_post_meta( $post_id, '_zw_cost_savings', true ),
	);
}

// Display sustainability badge
function zw_display_sustainability_badge( $post_id ) {
	$metrics = zw_get_sustainability_metrics( $post_id );
	if ( ! empty( array_filter( $metrics ) ) ) {
		?>
		<div class="sustainability-badge">
			<span class="badge-icon">🌱</span>
			<span class="badge-text"><?php _e( 'Eco-Friendly', 'zerowaste-lifestyle-pro' ); ?></span>
		</div>
		<?php
	}
}

/**
 * AJAX Functions
 */

// Calculate carbon footprint
function zw_calculate_carbon_footprint() {
	check_ajax_referer( 'zw_nonce', 'nonce' );
	
	$activity = sanitize_text_field( $_POST['activity'] );
	$amount = floatval( $_POST['amount'] );
	
	// Simple carbon footprint calculation (this would be more complex in real implementation)
	$footprint_factors = array(
		'car_miles'     => 0.4,  // kg CO2 per mile
		'electricity'   => 0.5,  // kg CO2 per kWh
		'plastic_bags'  => 0.006, // kg CO2 per bag
		'meat_meals'    => 3.3,  // kg CO2 per meal
	);
	
	$footprint = isset( $footprint_factors[ $activity ] ) ? $amount * $footprint_factors[ $activity ] : 0;
	
	wp_send_json_success( array(
		'footprint' => round( $footprint, 2 ),
		'message'   => sprintf( __( 'Your %s activity generates approximately %s kg of CO2.', 'zerowaste-lifestyle-pro' ), $activity, $footprint )
	) );
}
add_action( 'wp_ajax_calculate_carbon_footprint', 'zw_calculate_carbon_footprint' );
add_action( 'wp_ajax_nopriv_calculate_carbon_footprint', 'zw_calculate_carbon_footprint' );

/**
 * Include required files.
 */
require get_template_directory() . '/inc/custom-header.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/template-functions.php';
require get_template_directory() . '/inc/customizer.php';

// Load Zero-Waste specific features
if ( file_exists( get_template_directory() . '/inc/zero-waste-features.php' ) ) {
	require get_template_directory() . '/inc/zero-waste-features.php';
}

// Load Jetpack compatibility file.
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

// Load WooCommerce compatibility
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}