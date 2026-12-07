<?php
/**
 * DigiFlash Dashboard Class
 *
 * @package DigiFlash
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * DigiFlash Dashboard Class
 */
class DigiFlash_Dashboard {

	/**
	 * Instance of this class.
	 *
	 * @var object
	 */
	private static $instance = null;

	/**
	 * Plugin configurations
	 *
	 * @var array
	 */
	private $plugins = array(
		'digiblocks' => array(
			'name' => 'DigiBlocks',
			'slug' => 'digiblocks/digiblocks.php',
			'repo_slug' => 'digiblocks',
			'learn_more_url' => 'https://digihold.me/wordpress-gutenberg-blocks/',
		),
		'digicommerce' => array(
			'name' => 'DigiCommerce',
			'slug' => 'digicommerce/digicommerce.php',
			'repo_slug' => 'digicommerce',
			'learn_more_url' => 'https://digihold.me/wordpress-ecommerce-plugin/',
		),
	);

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_filter( 'admin_footer_text', array( $this, 'footer_text' ), 99 );
		add_filter( 'update_footer', array( $this, 'update_footer' ), 99 );

		// AJAX handlers
		add_action( 'wp_ajax_digiflash_install_plugin', array( $this, 'ajax_install_plugin' ) );
		add_action( 'wp_ajax_digiflash_activate_plugin', array( $this, 'ajax_activate_plugin' ) );
		add_action( 'wp_ajax_digiflash_get_plugin_status', array( $this, 'ajax_get_plugin_status' ) );
	}

	/**
	 * Get instance of this class.
	 *
	 * @return DigiFlash_Dashboard
	 */
	public static function get_instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	/**
	 * Add admin menu.
	 */
	public function add_admin_menu() {
		// Check if dashboard should be shown
		if ( apply_filters( 'digiflash_dashboard', true ) ) {
			add_submenu_page(
				'themes.php',
				__( 'DigiFlash', 'digiflash' ),
				__( 'DigiFlash', 'digiflash' ),
				'manage_options',
				'digiflash',
				array( $this, 'render_dashboard_page' )
			);
		}

		// Only show "Get DigiFlash Pro" if pro version is not active and promo is enabled
		if ( ! $this->is_digiflash_pro_active() && apply_filters( 'digiflash_promo', true ) ) {
			add_submenu_page(
				'themes.php',
				__( 'Get DigiFlash Pro', 'digiflash' ),
				__( 'Get DigiFlash Pro', 'digiflash' ),
				'manage_options',
				'digiflash-go-pro',
				'__return_empty_string'
			);
		}
	}

	/**
	 * Enqueue admin assets.
	 *
	 * @param string $hook_suffix The current admin page.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

		// Get DigiFlash Pro button.
		if ( ! $this->is_digiflash_pro_active() && apply_filters( 'digiflash_promo', true ) ) {
			wp_enqueue_style(
				'digiflash-get-pro',
				get_template_directory_uri() . '/assets/css/admin/get-pro' . $suffix . '.css',
				array(),
				wp_get_theme()->get( 'Version' )
			);

			wp_enqueue_script(
				'digiflash-get-pro-js',
				get_template_directory_uri() . '/assets/js/admin/get-pro' . $suffix . '.js',
				array(),
				wp_get_theme()->get( 'Version' ),
				true
			);
		}

		// Only enqueue on our dashboard pages.
		if ( 'appearance_page_digiflash' === $hook_suffix && apply_filters( 'digiflash_dashboard', true ) ) {
			wp_enqueue_style(
				'digiflash-dashboard',
				get_template_directory_uri() . '/assets/css/admin/admin' . $suffix . '.css',
				array(),
				wp_get_theme()->get( 'Version' )
			);

			wp_enqueue_script(
				'digiflash-dashboard-js',
				get_template_directory_uri() . '/assets/js/admin/admin' . $suffix . '.js',
				array(),
				wp_get_theme()->get( 'Version' ),
				true
			);

			wp_localize_script(
				'digiflash-dashboard-js',
				'digiflashVars',
				array(
					'ajax_url' => admin_url( 'admin-ajax.php' ),
					'nonce' => wp_create_nonce( 'digiflash_plugin_action' ),
					'strings' => array(
						'installing' => __( 'Installing...', 'digiflash' ),
						'activating' => __( 'Activating...', 'digiflash' ),
						'install_plugin' => __( 'Install Plugin', 'digiflash' ),
						'activate_plugin' => __( 'Activate Plugin', 'digiflash' ),
						'learn_more' => __( 'Learn More', 'digiflash' ),
						'error' => __( 'An error occurred. Please try again.', 'digiflash' ),
					),
				)
			);
		}
	}

	/**
	 * Check if plugin is installed.
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @return bool
	 */
	public function is_plugin_installed( $plugin_slug ) {
		$installed_plugins = get_plugins();
		return isset( $installed_plugins[ $plugin_slug ] );
	}

	/**
	 * Check if plugin is active.
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @return bool
	 */
	public function is_plugin_active( $plugin_slug ) {
		return is_plugin_active( $plugin_slug );
	}

	/**
	 * Check if DigiFlash Pro is active.
	 *
	 * @return bool
	 */
	public function is_digiflash_pro_active() {
		return class_exists( 'DigiFlash_Pro' );
	}

	/**
	 * Get plugin status.
	 *
	 * @param string $plugin_key Plugin key.
	 * @return array
	 */
	public function get_plugin_status( $plugin_key ) {
		if ( ! isset( $this->plugins[ $plugin_key ] ) ) {
			return array(
				'status' => 'unknown',
				'button_text' => __( 'Unknown', 'digiflash' ),
				'button_class' => 'button-secondary',
			);
		}

		$plugin = $this->plugins[ $plugin_key ];
		$is_installed = $this->is_plugin_installed( $plugin['slug'] );
		$is_active = $is_installed && $this->is_plugin_active( $plugin['slug'] );

		if ( $is_active ) {
			return array(
				'status' => 'active',
				'button_text' => __( 'Learn More', 'digiflash' ),
				'button_class' => 'button-primary',
				'url' => $plugin['learn_more_url'],
			);
		} elseif ( $is_installed ) {
			return array(
				'status' => 'inactive',
				'button_text' => __( 'Activate Plugin', 'digiflash' ),
				'button_class' => 'button-secondary',
			);
		} else {
			return array(
				'status' => 'not_installed',
				'button_text' => __( 'Install Plugin', 'digiflash' ),
				'button_class' => 'button-primary',
			);
		}
	}

	/**
	 * AJAX handler for installing plugin.
	 */
	public function ajax_install_plugin() {
		// Check nonce
		if ( ! wp_verify_nonce( $_POST['nonce'], 'digiflash_plugin_action' ) ) {
			wp_die( __( 'Security check failed.', 'digiflash' ) );
		}

		// Check capabilities
		if ( ! current_user_can( 'install_plugins' ) ) {
			wp_send_json_error( __( 'You do not have permission to install plugins.', 'digiflash' ) );
		}

		$plugin_key = sanitize_text_field( $_POST['plugin'] );

		if ( ! isset( $this->plugins[ $plugin_key ] ) ) {
			wp_send_json_error( __( 'Invalid plugin.', 'digiflash' ) );
		}

		$plugin = $this->plugins[ $plugin_key ];

		// Include necessary files
		if ( ! class_exists( 'Plugin_Upgrader' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		}

		if ( ! function_exists( 'plugins_api' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		}

		// Get plugin information
		$api = plugins_api( 'plugin_information', array( 'slug' => $plugin['repo_slug'] ) );

		if ( is_wp_error( $api ) ) {
			wp_send_json_error( $api->get_error_message() );
		}

		// Install plugin
		$upgrader = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$install = $upgrader->install( $api->download_link );

		if ( is_wp_error( $install ) ) {
			wp_send_json_error( $install->get_error_message() );
		}

		// Activate plugin
		$activate = activate_plugin( $plugin['slug'] );

		if ( is_wp_error( $activate ) ) {
			wp_send_json_error( $activate->get_error_message() );
		}

		wp_send_json_success( array(
			'message' => sprintf( __( '%s has been installed and activated successfully.', 'digiflash' ), $plugin['name'] ),
			'status' => $this->get_plugin_status( $plugin_key ),
		) );
	}

	/**
	 * AJAX handler for activating plugin.
	 */
	public function ajax_activate_plugin() {
		// Check nonce
		if ( ! wp_verify_nonce( $_POST['nonce'], 'digiflash_plugin_action' ) ) {
			wp_die( __( 'Security check failed.', 'digiflash' ) );
		}

		// Check capabilities
		if ( ! current_user_can( 'activate_plugins' ) ) {
			wp_send_json_error( __( 'You do not have permission to activate plugins.', 'digiflash' ) );
		}

		$plugin_key = sanitize_text_field( $_POST['plugin'] );

		if ( ! isset( $this->plugins[ $plugin_key ] ) ) {
			wp_send_json_error( __( 'Invalid plugin.', 'digiflash' ) );
		}

		$plugin = $this->plugins[ $plugin_key ];

		// Activate plugin
		$activate = activate_plugin( $plugin['slug'] );

		if ( is_wp_error( $activate ) ) {
			wp_send_json_error( $activate->get_error_message() );
		}

		wp_send_json_success( array(
			'message' => sprintf( __( '%s has been activated successfully.', 'digiflash' ), $plugin['name'] ),
			'status' => $this->get_plugin_status( $plugin_key ),
		) );
	}

	/**
	 * AJAX handler for getting plugin status.
	 */
	public function ajax_get_plugin_status() {
		// Check nonce
		if ( ! wp_verify_nonce( $_POST['nonce'], 'digiflash_plugin_action' ) ) {
			wp_die( __( 'Security check failed.', 'digiflash' ) );
		}

		$plugin_key = sanitize_text_field( $_POST['plugin'] );

		wp_send_json_success( array(
			'status' => $this->get_plugin_status( $plugin_key ),
		) );
	}

	/**
	 * Get plugins configuration.
	 *
	 * @return array
	 */
	public function get_plugins() {
		return $this->plugins;
	}

	/**
	 * Render dashboard page.
	 */
	public function render_dashboard_page() {
		$active_tab = isset( $_GET['tab'] ) ? sanitize_text_field( $_GET['tab'] ) : 'dashboard';
		
		if ( 'license' === $active_tab ) {
			// Check if pro is active, if not redirect to go pro
			if ( ! $this->is_digiflash_pro_active() ) {
				wp_redirect( admin_url( 'themes.php?page=digiflash-go-pro' ) );
				exit;
			}
			// If pro is active, let the pro plugin handle the license page
			do_action( 'digiflash_render_license_page' );
		} else if ( 'ai' === $active_tab ) {
			// Check if pro is active, if not redirect to go pro
			if ( ! $this->is_digiflash_pro_active() ) {
				wp_redirect( admin_url( 'themes.php?page=digiflash-go-pro' ) );
				exit;
			}
			// If pro is active, let the pro plugin handle the AI page
			do_action( 'digiflash_render_ai_page' );
		} else if ( 'code' === $active_tab ) {
			// Check if pro is active, if not redirect to go pro
			if ( ! $this->is_digiflash_pro_active() ) {
				wp_redirect( admin_url( 'themes.php?page=digiflash-go-pro' ) );
				exit;
			}
			// If pro is active, let the pro plugin handle the Code page
			do_action( 'digiflash_render_code_page' );
		} else {
			// Default dashboard
			include_once get_template_directory() . '/includes/admin/dashboard.php';
    }
	}

	/**
	 * Customize admin footer text
	 *
	 * @param string $text Footer text.
	 * @return string
	 */
	public function footer_text( $text ) {
		$screen = get_current_screen();

		if ( 'appearance_page_digiflash' === $screen->id ) {
			$text = sprintf(
				/* translators: %1$s: Plugin review link */
				esc_html__( 'Please rate %2$sDigiFlash%3$s %4$s&#9733;&#9733;&#9733;&#9733;&#9733;%5$s on %6$sWordPress.org%7$s to help us spread the word.', 'digiflash' ),
				'https://wordpress.org/support/theme/digiflash/reviews/?filter=5#new-post',
				'<strong>',
				'</strong>',
				'<a href="https://wordpress.org/support/theme/digiflash/reviews/?filter=5#new-post" target="_blank" rel="noopener noreferrer">',
				'</a>',
				'<a href="https://wordpress.org/support/theme/digiflash/reviews/?filter=5#new-post" target="_blank" rel="noopener noreferrer">',
				'</a>'
			);
		}

		return $text;
	}

	/**
	 * Customize update footer version
	 *
	 * @param string $version Version text.
	 * @return string
	 */
	public function update_footer( $version ) {
		$screen = get_current_screen();

		if ( 'appearance_page_digiflash' === $screen->id ) {
			$version .= sprintf( ' | %1$s %2$s', 'DigiFlash', wp_get_theme()->get( 'Version' ) );
		}

		return $version;
	}
}

// Initialize dashboard if enabled.
if ( apply_filters( 'digiflash_dashboard', true ) ) {
	DigiFlash_Dashboard::get_instance();
}
