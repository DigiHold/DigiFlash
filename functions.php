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

/**
 * Gives the texts that the language pack of WordPress.org doesn't have yet. WordPress loads the pack in place of the
 * file shipped with the theme, so a text newer than the pack would show in English.
 */
function digiflash_complete_language_pack() {
	$locale = determine_locale();
	$pack   = WP_LANG_DIR . '/themes/digiflash-' . $locale . '.mo';
	if ( is_readable( $pack ) ) {
		load_textdomain( 'digiflash', $pack );
		load_textdomain( 'digiflash', get_template_directory() . '/languages/' . $locale . '.mo' );
	}
}
add_action( 'init', 'digiflash_complete_language_pack', 0 );
add_action( 'change_locale', 'digiflash_complete_language_pack', 0 );

// Adds theme support.
if ( ! function_exists( 'digiflash_theme_support' ) ) :
	/**
	 * Adds theme support.
	 */
	function digiflash_theme_support() {
		// Translations shipped with the theme, until the ones of WordPress.org are installed.
		load_theme_textdomain( 'digiflash', get_template_directory() . '/languages' );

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

// Mobile menu overlays for the Navigation block (WordPress 7.0 and later).
if ( ! function_exists( 'digiflash_menu_overlays' ) ) :
	/**
	 * Lists the mobile menu overlays of the parts folder.
	 *
	 * @return array<string, string> Titles by template part slug.
	 */
	function digiflash_menu_overlays() {
		return array(
			'menu-overlay-light'  => __( 'Mobile menu: Light', 'digiflash' ),
			'menu-overlay-dark'   => __( 'Mobile menu: Dark', 'digiflash' ),
			'menu-overlay-drawer' => __( 'Mobile menu: Side drawer', 'digiflash' ),
		);
	}
endif;

if ( ! function_exists( 'digiflash_menu_overlays_available' ) ) :
	/**
	 * Whether WordPress knows the Navigation Overlay area (7.0 and later).
	 *
	 * @return bool
	 */
	function digiflash_menu_overlays_available() {
		return defined( 'WP_TEMPLATE_PART_AREA_NAVIGATION_OVERLAY' );
	}
endif;

if ( ! function_exists( 'digiflash_add_menu_overlays' ) ) :
	/**
	 * Declares the overlays in the Navigation Overlay area.
	 *
	 * @param WP_Theme_JSON_Data $theme_json Theme data.
	 * @return WP_Theme_JSON_Data
	 */
	function digiflash_add_menu_overlays( $theme_json ) {
		if ( ! digiflash_menu_overlays_available() ) {
			return $theme_json;
		}

		$data  = $theme_json->get_data();
		$parts = isset( $data['templateParts'] ) ? $data['templateParts'] : array();

		// A child theme.json replaces the parent list entry by entry: the parent entries go first.
		if ( is_child_theme() && file_exists( get_stylesheet_directory() . '/theme.json' ) ) {
			$parent = wp_json_file_decode( get_template_directory() . '/theme.json', array( 'associative' => true ) );
			$own    = array_column( $parts, 'name' );
			$first  = array();
			foreach ( isset( $parent['templateParts'] ) ? (array) $parent['templateParts'] : array() as $part ) {
				if ( isset( $part['name'] ) && ! in_array( $part['name'], $own, true ) ) {
					$part['title'] = isset( $part['title'] ) ? translate_with_gettext_context( $part['title'], 'Template part name', 'digiflash' ) : $part['name']; // phpcs:ignore WordPress.WP.I18n -- Titles of the parent theme.json.
					$first[]       = $part;
				}
			}
			$parts = array_merge( $first, $parts );
		}

		$names = array_column( $parts, 'name' );
		foreach ( digiflash_menu_overlays() as $name => $title ) {
			if ( ! in_array( $name, $names, true ) ) {
				$parts[] = array(
					'name'  => $name,
					'title' => $title,
					'area'  => WP_TEMPLATE_PART_AREA_NAVIGATION_OVERLAY,
				);
			}
		}

		return $theme_json->update_with(
			array(
				'version'       => WP_Theme_JSON::LATEST_SCHEMA,
				'templateParts' => $parts,
			)
		);
	}
endif;
add_filter( 'wp_theme_json_data_theme', 'digiflash_add_menu_overlays' );

if ( ! function_exists( 'digiflash_hide_menu_overlays' ) ) :
	/**
	 * Hides the overlays from the Site Editor before WordPress 7.0, where they cannot be used.
	 *
	 * @param WP_Block_Template[] $query_result  Templates found.
	 * @param array               $query         Query arguments.
	 * @param string              $template_type Template type.
	 * @return WP_Block_Template[]
	 */
	function digiflash_hide_menu_overlays( $query_result, $query, $template_type ) {
		if ( 'wp_template_part' !== $template_type || digiflash_menu_overlays_available() ) {
			return $query_result;
		}

		$slugs = array_keys( digiflash_menu_overlays() );
		return array_values(
			array_filter(
				$query_result,
				static function ( $template ) use ( $slugs ) {
					return ! ( 'theme' === $template->source && in_array( $template->slug, $slugs, true ) );
				}
			)
		);
	}
endif;
add_filter( 'get_block_templates', 'digiflash_hide_menu_overlays', 10, 3 );

if ( ! function_exists( 'digiflash_hide_menu_overlay_file' ) ) :
	/**
	 * Hides an overlay asked for by its ID before WordPress 7.0.
	 *
	 * @param WP_Block_Template|null $block_template Template found.
	 * @param string                 $id             Template ID.
	 * @param string                 $template_type  Template type.
	 * @return WP_Block_Template|null
	 */
	function digiflash_hide_menu_overlay_file( $block_template, $id, $template_type ) {
		if ( 'wp_template_part' !== $template_type || ! $block_template || digiflash_menu_overlays_available() ) {
			return $block_template;
		}
		return array_key_exists( $block_template->slug, digiflash_menu_overlays() ) ? null : $block_template;
	}
endif;
add_filter( 'get_block_file_template', 'digiflash_hide_menu_overlay_file', 10, 3 );

if ( ! function_exists( 'digiflash_menu_overlay_ref' ) ) :
	/**
	 * Keeps the menu of the navigation being rendered with a theme overlay.
	 *
	 * @param int|null $ref Menu ID to keep; null to read it.
	 * @return int
	 */
	function digiflash_menu_overlay_ref( $ref = null ) {
		static $kept = 0;
		if ( null !== $ref ) {
			$kept = (int) $ref;
		}
		return $kept;
	}
endif;

if ( ! function_exists( 'digiflash_menu_overlay_navigation' ) ) :
	/**
	 * Shows the menu of the opening navigation in a theme overlay. The navigation of an overlay
	 * has no menu of its own, and core would show the most recent menu of the site instead.
	 *
	 * @param array $parsed_block Block about to render.
	 * @return array
	 */
	function digiflash_menu_overlay_navigation( $parsed_block ) {
		if ( ! isset( $parsed_block['blockName'] ) || 'core/navigation' !== $parsed_block['blockName'] ) {
			return $parsed_block;
		}
		$attrs = isset( $parsed_block['attrs'] ) ? (array) $parsed_block['attrs'] : array();

		// Core renders the navigation of an overlay while its opening navigation renders.
		if ( ! empty( $attrs['_isWithinOverlayTemplatePart'] ) ) {
			if ( empty( $attrs['ref'] ) && digiflash_menu_overlay_ref() ) {
				$parsed_block['attrs']['ref'] = digiflash_menu_overlay_ref();
			}
			return $parsed_block;
		}

		$overlay = isset( $attrs['overlay'] ) ? preg_replace( '#^.*//#', '', (string) $attrs['overlay'] ) : '';
		digiflash_menu_overlay_ref( ! empty( $attrs['ref'] ) && array_key_exists( $overlay, digiflash_menu_overlays() ) ? $attrs['ref'] : 0 );
		return $parsed_block;
	}
endif;
add_filter( 'render_block_data', 'digiflash_menu_overlay_navigation' );

/**
 * Where Support leads: the WordPress.org forum, or the support space of the digihold.me account while a licence
 * covers DigiFlash Pro on this site.
 *
 * @return string
 */
function digiflash_support_url() {
	if ( function_exists( 'digihold_license' ) && did_action( 'plugins_loaded' ) && digihold_license()->can_update( 'digiflash-pro' ) ) {
		return 'https://digihold.me/my-account/?section=support';
	}
	return 'https://wordpress.org/support/theme/digiflash/';
}
