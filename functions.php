<?php
/**
 * DigiFlash functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package DigiFlash
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

// Load admin classes
if ( is_admin() ) {
	require_once get_template_directory() . '/includes/class-digiflash-review-notice.php';
	require_once get_template_directory() . '/includes/class-digiflash-dashboard.php';
}

// Add Get DigiFlash Pro button to Site Editor.
function digiflash_enqueue_site_editor_pro_button( $hook_suffix ) {
	// Only load on site editor page.
	if ( 'site-editor.php' !== $hook_suffix ) {
		return;
	}

	// Only show if pro is not active.
	if ( class_exists( 'DigiFlash_Pro' ) ) {
		return;
	}

	// Only show if promo is enabled.
	if ( ! apply_filters( 'digiflash_promo', true ) ) {
		return;
	}

	// Only show to users who can manage options.
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

	wp_enqueue_style(
		'digiflash-site-editor-pro',
		get_template_directory_uri() . '/assets/css/admin/site-editor-pro' . $suffix . '.css',
		array(),
		wp_get_theme()->get( 'Version' )
	);

	wp_enqueue_script(
		'digiflash-site-editor-pro',
		get_template_directory_uri() . '/assets/js/admin/site-editor-pro' . $suffix . '.js',
		array(),
		wp_get_theme()->get( 'Version' ),
		true
	);

	wp_localize_script(
		'digiflash-site-editor-pro',
		'digiflashProBtn',
		array(
			'url' => 'https://digihold.me/pricing/',
			'text' => __( 'Upgrade', 'digiflash' ),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'digiflash_enqueue_site_editor_pro_button' );

// Adds theme support.
if ( ! function_exists( 'digiflash_theme_support' ) ) :
	/**
	 * Adds theme support.
	 */
	function digiflash_theme_support() {
		add_theme_support( 'post-formats', array( 'aside', 'audio', 'chat', 'gallery', 'image', 'link', 'quote', 'status', 'video' ) );

		add_theme_support(
			'woocommerce',
			array(
				'thumbnail_image_width' => 150,
				'single_image_width'    => 300,
				'product_grid'          => array(
					'default_rows'    => 3,
					'min_rows'        => 1,
					'default_columns' => 3,
					'min_columns'     => 1,
					'max_columns'     => 6,
				),
			)
		);
		add_theme_support( 'wc-product-gallery-zoom' );
		add_theme_support( 'wc-product-gallery-lightbox' );
		add_theme_support( 'wc-product-gallery-slider' );
	}
endif;
add_action( 'after_setup_theme', 'digiflash_theme_support' );

// Enqueue styles and scripts.
if ( ! function_exists( 'digiflash_styles' ) ) :
	/**
	 * Enqueues styles and scripts.
	 */
	function digiflash_styles() {
		// Use minified CSS in production, unminified in development
		$css_suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

		wp_enqueue_style(
			'digiflash-style',
			get_stylesheet_uri(),
			array(),
			wp_get_theme()->get( 'Version' )
		);

		wp_enqueue_style(
			'digiflash-css',
			trailingslashit( get_template_directory_uri() ) . 'assets/css/style' . $css_suffix . '.css',
			array(),
			wp_get_theme()->get( 'Version' )
		);
	}
endif;
add_action( 'wp_enqueue_scripts', 'digiflash_styles' );

// Enqueues editor-style.css in the editors.
if ( ! function_exists( 'digiflash_editor_style' ) ) :
	/**
	 * Enqueues editor-style.css in the editors.
	 */
	function digiflash_editor_style() {
		// Use minified CSS in production, unminified in development
		$css_suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';
		add_editor_style( get_parent_theme_file_uri( 'assets/css/editor-style' . $css_suffix . '.css' ) );
	}
endif;
add_action( 'after_setup_theme', 'digiflash_editor_style' );

// Register block patterns.
if ( ! function_exists( 'digiflash_register_block_patterns' ) ) :
	/**
	 * Register block patterns.
	 */
	function digiflash_register_block_patterns() {
		if ( function_exists( 'register_block_pattern_category' ) ) {
			// Hero Sections.
			register_block_pattern_category(
				'hero',
				array(
					'label'       => __( 'Hero', 'digiflash' ),
					'description' => __( 'Eye-catching hero sections to make a great first impression', 'digiflash' ),
				)
			);

			// Features Sections.
			register_block_pattern_category(
				'features',
				array(
					'label'       => __( 'Features', 'digiflash' ),
					'description' => __( 'Showcase your product or service features effectively', 'digiflash' ),
				)
			);

			// About Sections.
			register_block_pattern_category(
				'about',
				array(
					'label'       => __( 'About', 'digiflash' ),
					'description' => __( 'Tell your story and connect with your audience', 'digiflash' ),
				)
			);

			// Contact Sections.
			register_block_pattern_category(
				'contact',
				array(
					'label'       => __( 'Contact', 'digiflash' ),
					'description' => __( 'Help visitors get in touch with you easily', 'digiflash' ),
				)
			);

			// Call-to-Action Sections.
			register_block_pattern_category(
				'cta',
				array(
					'label'       => __( 'Call to Action', 'digiflash' ),
					'description' => __( 'Drive conversions with compelling call-to-action sections', 'digiflash' ),
				)
			);

			// Services Sections.
			register_block_pattern_category(
				'services',
				array(
					'label'       => __( 'Services', 'digiflash' ),
					'description' => __( 'Present your services in an organized and attractive way', 'digiflash' ),
				)
			);

			// Testimonials Sections.
			register_block_pattern_category(
				'testimonials',
				array(
					'label'       => __( 'Testimonials', 'digiflash' ),
					'description' => __( 'Build trust with customer reviews and testimonials', 'digiflash' ),
				)
			);

			// Pricing Sections.
			register_block_pattern_category(
				'pricing',
				array(
					'label'       => __( 'Pricing', 'digiflash' ),
					'description' => __( 'Display pricing plans and subscription options effectively', 'digiflash' ),
				)
			);

			// FAQ Sections.
			register_block_pattern_category(
				'faq',
				array(
					'label'       => __( 'FAQ', 'digiflash' ),
					'description' => __( 'Answer common questions with organized FAQ sections', 'digiflash' ),
				)
			);

			// DigiFlash General Category (for theme-specific patterns).
			register_block_pattern_category(
				'general',
				array(
					'label'       => __( 'DigiFlash', 'digiflash' ),
					'description' => __( 'Complete page layouts and advanced patterns', 'digiflash' ),
				)
			);
		}
	}
endif;
add_action( 'init', 'digiflash_register_block_patterns' );

// Customize the excerpt length.
if ( ! function_exists( 'digiflash_excerpt_length' ) ) :
	/**
	 * Customizes the excerpt length.
	 *
	 * @param int $length The default excerpt length.
	 */
	function digiflash_excerpt_length( $length ) {
		if ( is_admin() ) {
			return $length;
		}
		return 25;
	}
endif;
add_filter( 'excerpt_length', 'digiflash_excerpt_length' );

// Customize the excerpt more string.
if ( ! function_exists( 'digiflash_excerpt_more' ) ) :
	/**
	 * Customizes the excerpt more string.
	 *
	 * @param string $more The default excerpt more string.
	 */
	function digiflash_excerpt_more( $more ) {
		if ( is_admin() ) {
			return $more;
		}
		return '&hellip;';
	}
endif;
add_filter( 'excerpt_more', 'digiflash_excerpt_more' );
