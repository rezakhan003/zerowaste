<?php
/**
 * Zero-Waste Lifestyle Pro Features
 * Additional functionality specific to zero-waste lifestyle theme
 *
 * @package ZeroWaste_Lifestyle_Pro
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Zero-Waste Shortcodes
 */
class ZW_Shortcodes {

	public function __construct() {
		add_action( 'init', array( $this, 'register_shortcodes' ) );
	}

	public function register_shortcodes() {
		add_shortcode( 'zw_sustainability_tracker', array( $this, 'sustainability_tracker_shortcode' ) );
		add_shortcode( 'zw_carbon_calculator', array( $this, 'carbon_calculator_shortcode' ) );
		add_shortcode( 'zw_impact_counter', array( $this, 'impact_counter_shortcode' ) );
		add_shortcode( 'zw_recent_tips', array( $this, 'recent_tips_shortcode' ) );
		add_shortcode( 'zw_eco_challenge', array( $this, 'eco_challenge_shortcode' ) );
	}

	/**
	 * Sustainability Tracker Shortcode
	 */
	public function sustainability_tracker_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'show_recycled' => 'true',
			'show_composted' => 'true',
			'show_reduced' => 'true',
			'show_reused' => 'true',
		), $atts );

		ob_start();
		?>
		<div class="sustainability-tracker">
			<?php if ( $atts['show_recycled'] === 'true' ) : ?>
				<div class="tracker-item tracker-recycled">
					<div class="tracker-icon">♻️</div>
					<div class="tracker-content">
						<h4><?php esc_html_e( 'Recycled', 'zerowaste-lifestyle-pro' ); ?></h4>
						<div class="tracker-value" data-counter="150" data-suffix=" items">0 items</div>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $atts['show_composted'] === 'true' ) : ?>
				<div class="tracker-item tracker-composted">
					<div class="tracker-icon">🌱</div>
					<div class="tracker-content">
						<h4><?php esc_html_e( 'Composted', 'zerowaste-lifestyle-pro' ); ?></h4>
						<div class="tracker-value" data-counter="75" data-suffix=" kg">0 kg</div>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $atts['show_reduced'] === 'true' ) : ?>
				<div class="tracker-item tracker-reduced">
					<div class="tracker-icon">📉</div>
					<div class="tracker-content">
						<h4><?php esc_html_e( 'Reduced', 'zerowaste-lifestyle-pro' ); ?></h4>
						<div class="tracker-value" data-counter="300" data-suffix=" kg CO₂">0 kg CO₂</div>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( $atts['show_reused'] === 'true' ) : ?>
				<div class="tracker-item tracker-reused">
					<div class="tracker-icon">🔄</div>
					<div class="tracker-content">
						<h4><?php esc_html_e( 'Reused', 'zerowaste-lifestyle-pro' ); ?></h4>
						<div class="tracker-value" data-counter="89" data-suffix=" items">0 items</div>
					</div>
				</div>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Carbon Calculator Shortcode
	 */
	public function carbon_calculator_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'title' => __( 'Calculate Your Carbon Footprint', 'zerowaste-lifestyle-pro' ),
		), $atts );

		ob_start();
		?>
		<div class="carbon-calculator-widget card">
			<h3><?php echo esc_html( $atts['title'] ); ?></h3>
			<form id="carbon-calculator-form" class="carbon-form">
				<div class="form-group">
					<label for="activity"><?php esc_html_e( 'Activity Type', 'zerowaste-lifestyle-pro' ); ?></label>
					<select id="activity" name="activity" class="form-select" required>
						<option value=""><?php esc_html_e( 'Select an activity', 'zerowaste-lifestyle-pro' ); ?></option>
						<option value="car_miles"><?php esc_html_e( 'Car Miles Driven', 'zerowaste-lifestyle-pro' ); ?></option>
						<option value="electricity"><?php esc_html_e( 'Electricity Used (kWh)', 'zerowaste-lifestyle-pro' ); ?></option>
						<option value="plastic_bags"><?php esc_html_e( 'Plastic Bags Used', 'zerowaste-lifestyle-pro' ); ?></option>
						<option value="meat_meals"><?php esc_html_e( 'Meat Meals Consumed', 'zerowaste-lifestyle-pro' ); ?></option>
					</select>
				</div>
				
				<div class="form-group">
					<label for="amount"><?php esc_html_e( 'Amount', 'zerowaste-lifestyle-pro' ); ?></label>
					<input type="number" id="amount" name="amount" class="form-input" min="0" step="0.1" required>
				</div>
				
				<button type="submit" class="btn btn-primary">
					<?php esc_html_e( 'Calculate Impact', 'zerowaste-lifestyle-pro' ); ?>
				</button>
			</form>
			
			<div id="carbon-result" class="calculation-result" style="display: none;"></div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Impact Counter Shortcode
	 */
	public function impact_counter_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'number' => '100',
			'label' => __( 'Items Saved', 'zerowaste-lifestyle-pro' ),
			'icon' => '🌱',
			'prefix' => '',
			'suffix' => '',
		), $atts );

		ob_start();
		?>
		<div class="impact-counter">
			<div class="counter-icon"><?php echo esc_html( $atts['icon'] ); ?></div>
			<div class="counter-number" data-counter="<?php echo esc_attr( $atts['number'] ); ?>" data-prefix="<?php echo esc_attr( $atts['prefix'] ); ?>" data-suffix="<?php echo esc_attr( $atts['suffix'] ); ?>">
				<?php echo esc_html( $atts['prefix'] . '0' . $atts['suffix'] ); ?>
			</div>
			<div class="counter-label"><?php echo esc_html( $atts['label'] ); ?></div>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Recent Tips Shortcode
	 */
	public function recent_tips_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'count' => 3,
			'category' => '',
		), $atts );

		$args = array(
			'post_type'      => 'zw_tip',
			'posts_per_page' => intval( $atts['count'] ),
			'post_status'    => 'publish',
		);

		if ( ! empty( $atts['category'] ) ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'sustainability_category',
					'field'    => 'slug',
					'terms'    => $atts['category'],
				),
			);
		}

		$recent_tips = new WP_Query( $args );

		ob_start();
		?>
		<div class="recent-tips-widget">
			<?php if ( $recent_tips->have_posts() ) : ?>
				<div class="tips-grid">
					<?php while ( $recent_tips->have_posts() ) : $recent_tips->the_post(); ?>
						<article class="tip-card card">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="tip-thumbnail">
									<a href="<?php the_permalink(); ?>">
										<?php the_post_thumbnail( 'zw-card', array( 'loading' => 'lazy' ) ); ?>
									</a>
								</div>
							<?php endif; ?>
							
							<div class="card-body">
								<h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
								<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 15 ) ); ?></p>
								
								<?php
								$metrics = zw_get_sustainability_metrics( get_the_ID() );
								if ( ! empty( $metrics['co2_savings'] ) ) :
								?>
									<div class="tip-impact">
										<span class="impact-icon">🌍</span>
										<span><?php printf( esc_html__( 'Saves %s kg CO₂', 'zerowaste-lifestyle-pro' ), esc_html( $metrics['co2_savings'] ) ); ?></span>
									</div>
								<?php endif; ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<?php wp_reset_postdata(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'No tips found. Check back soon for new zero-waste advice!', 'zerowaste-lifestyle-pro' ); ?></p>
			<?php endif; ?>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Eco Challenge Shortcode
	 */
	public function eco_challenge_shortcode( $atts ) {
		$atts = shortcode_atts( array(
			'title' => __( '30-Day Zero-Waste Challenge', 'zerowaste-lifestyle-pro' ),
			'description' => __( 'Take on our monthly challenge and track your progress!', 'zerowaste-lifestyle-pro' ),
		), $atts );

		ob_start();
		?>
		<div class="eco-challenge-widget card">
			<div class="challenge-header">
				<span class="challenge-icon">🏆</span>
				<h3><?php echo esc_html( $atts['title'] ); ?></h3>
			</div>
			
			<div class="challenge-content">
				<p><?php echo esc_html( $atts['description'] ); ?></p>
				
				<div class="challenge-progress">
					<div class="progress-bar" data-width="60%">
						<div class="progress-fill"></div>
					</div>
					<span class="progress-text"><?php esc_html_e( '18/30 days completed', 'zerowaste-lifestyle-pro' ); ?></span>
				</div>
				
				<div class="challenge-actions">
					<button class="btn btn-eco"><?php esc_html_e( 'Join Challenge', 'zerowaste-lifestyle-pro' ); ?></button>
					<a href="#" class="challenge-link"><?php esc_html_e( 'View Details', 'zerowaste-lifestyle-pro' ); ?></a>
				</div>
			</div>
		</div>
		<?php
		return ob_get_clean();
	}
}

// Initialize shortcodes
new ZW_Shortcodes();

/**
 * Zero-Waste Widgets
 */
class ZW_Sustainability_Tracker_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct(
			'zw_sustainability_tracker',
			esc_html__( 'Sustainability Tracker', 'zerowaste-lifestyle-pro' ),
			array( 'description' => esc_html__( 'Display sustainability metrics and progress tracking.', 'zerowaste-lifestyle-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		echo $args['before_widget'];
		
		if ( ! empty( $instance['title'] ) ) {
			echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
		}
		
		// Display the sustainability tracker
		$shortcode = new ZW_Shortcodes();
		echo $shortcode->sustainability_tracker_shortcode( array() );
		
		echo $args['after_widget'];
	}

	public function form( $instance ) {
		$title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Your Sustainability Impact', 'zerowaste-lifestyle-pro' );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_attr_e( 'Title:', 'zerowaste-lifestyle-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
		return $instance;
	}
}

/**
 * Carbon Calculator Widget
 */
class ZW_Carbon_Calculator_Widget extends WP_Widget {

	public function __construct() {
		parent::__construct(
			'zw_carbon_calculator',
			esc_html__( 'Carbon Footprint Calculator', 'zerowaste-lifestyle-pro' ),
			array( 'description' => esc_html__( 'Allow users to calculate their carbon footprint.', 'zerowaste-lifestyle-pro' ) )
		);
	}

	public function widget( $args, $instance ) {
		echo $args['before_widget'];
		
		$title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Calculate Your Impact', 'zerowaste-lifestyle-pro' );
		
		// Display the carbon calculator
		$shortcode = new ZW_Shortcodes();
		echo $shortcode->carbon_calculator_shortcode( array( 'title' => $title ) );
		
		echo $args['after_widget'];
	}

	public function form( $instance ) {
		$title = ! empty( $instance['title'] ) ? $instance['title'] : esc_html__( 'Calculate Your Impact', 'zerowaste-lifestyle-pro' );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php esc_attr_e( 'Title:', 'zerowaste-lifestyle-pro' ); ?></label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
		</p>
		<?php
	}

	public function update( $new_instance, $old_instance ) {
		$instance = array();
		$instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
		return $instance;
	}
}

// Register widgets
function zw_register_widgets() {
	register_widget( 'ZW_Sustainability_Tracker_Widget' );
	register_widget( 'ZW_Carbon_Calculator_Widget' );
}
add_action( 'widgets_init', 'zw_register_widgets' );

/**
 * AJAX Handlers
 */

// Newsletter signup handler
function zw_handle_newsletter_signup() {
	if ( ! isset( $_POST['zw_newsletter_nonce'] ) || ! wp_verify_nonce( $_POST['zw_newsletter_nonce'], 'zw_newsletter_nonce' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'zerowaste-lifestyle-pro' ) );
	}

	$email = sanitize_email( $_POST['email'] );
	
	if ( ! is_email( $email ) ) {
		wp_redirect( add_query_arg( 'newsletter', 'invalid', wp_get_referer() ) );
		exit;
	}

	// Here you would integrate with your newsletter service
	// For now, we'll just simulate success
	
	wp_redirect( add_query_arg( 'newsletter', 'success', wp_get_referer() ) );
	exit;
}
add_action( 'admin_post_zw_newsletter_signup', 'zw_handle_newsletter_signup' );
add_action( 'admin_post_nopriv_zw_newsletter_signup', 'zw_handle_newsletter_signup' );

/**
 * Custom Dashboard Widget for Zero-Waste Stats
 */
function zw_dashboard_widget() {
	wp_add_dashboard_widget(
		'zw_sustainability_stats',
		esc_html__( 'Zero-Waste Content Statistics', 'zerowaste-lifestyle-pro' ),
		'zw_dashboard_widget_content'
	);
}
add_action( 'wp_dashboard_setup', 'zw_dashboard_widget' );

function zw_dashboard_widget_content() {
	$tips_count = wp_count_posts( 'zw_tip' );
	$recipes_count = wp_count_posts( 'eco_recipe' );
	$guides_count = wp_count_posts( 'diy_guide' );
	?>
	<div class="zw-dashboard-stats">
		<div class="stat-item">
			<strong><?php echo esc_html( $tips_count->publish ); ?></strong>
			<span><?php esc_html_e( 'Zero-Waste Tips', 'zerowaste-lifestyle-pro' ); ?></span>
		</div>
		<div class="stat-item">
			<strong><?php echo esc_html( $recipes_count->publish ); ?></strong>
			<span><?php esc_html_e( 'Eco Recipes', 'zerowaste-lifestyle-pro' ); ?></span>
		</div>
		<div class="stat-item">
			<strong><?php echo esc_html( $guides_count->publish ); ?></strong>
			<span><?php esc_html_e( 'DIY Guides', 'zerowaste-lifestyle-pro' ); ?></span>
		</div>
	</div>
	
	<p><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=zw_tip' ) ); ?>" class="button"><?php esc_html_e( 'Manage Content', 'zerowaste-lifestyle-pro' ); ?></a></p>
	
	<style>
		.zw-dashboard-stats { display: flex; gap: 20px; margin-bottom: 15px; }
		.zw-dashboard-stats .stat-item { text-align: center; flex: 1; padding: 10px; background: #f0f9f0; border-radius: 4px; }
		.zw-dashboard-stats strong { display: block; font-size: 24px; color: #3a9b3a; }
		.zw-dashboard-stats span { font-size: 12px; color: #666; }
	</style>
	<?php
}

/**
 * Add sustainability data to RSS feeds
 */
function zw_add_sustainability_to_rss() {
	if ( is_feed() ) {
		global $post;
		$metrics = zw_get_sustainability_metrics( $post->ID );
		
		if ( ! empty( array_filter( $metrics ) ) ) {
			echo '<sustainability>';
			if ( ! empty( $metrics['co2_savings'] ) ) {
				echo '<co2_savings>' . esc_html( $metrics['co2_savings'] ) . '</co2_savings>';
			}
			if ( ! empty( $metrics['waste_reduced'] ) ) {
				echo '<waste_reduced>' . esc_html( $metrics['waste_reduced'] ) . '</waste_reduced>';
			}
			echo '</sustainability>';
		}
	}
}
add_action( 'rss2_item', 'zw_add_sustainability_to_rss' );

/**
 * Schema.org structured data for sustainability content
 */
function zw_add_sustainability_schema() {
	if ( is_singular( array( 'zw_tip', 'eco_recipe', 'diy_guide' ) ) ) {
		$metrics = zw_get_sustainability_metrics( get_the_ID() );
		
		if ( ! empty( array_filter( $metrics ) ) ) {
			?>
			<script type="application/ld+json">
			{
				"@context": "https://schema.org",
				"@type": "SustainabilityAction",
				"name": "<?php echo esc_js( get_the_title() ); ?>",
				"description": "<?php echo esc_js( wp_strip_all_tags( get_the_excerpt() ) ); ?>",
				"url": "<?php echo esc_url( get_permalink() ); ?>",
				"potentialAction": {
					"@type": "ConserveAction",
					"result": {
						"@type": "QuantitativeValue",
						"value": "<?php echo esc_js( $metrics['co2_savings'] ?? 0 ); ?>",
						"unitText": "kg CO2"
					}
				}
			}
			</script>
			<?php
		}
	}
}
add_action( 'wp_head', 'zw_add_sustainability_schema' );