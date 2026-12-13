<?php
/**
 * DigiFlash screen under Appearance: the dashboard, and the screens DigiFlash Pro adds.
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
	 * @var DigiFlash_Dashboard|null
	 */
	private static $instance = null;

	/**
	 * Plugins the dashboard recommends.
	 *
	 * @var array
	 */
	private $plugins = array(
		'digiblocks'   => array(
			'name'           => 'DigiBlocks',
			'slug'           => 'digiblocks/digiblocks.php',
			'repo_slug'      => 'digiblocks',
			'learn_more_url' => 'https://digihold.me/wordpress-gutenberg-blocks/',
		),
		'digicommerce' => array(
			'name'           => 'DigiCommerce',
			'slug'           => 'digicommerce/digicommerce.php',
			'repo_slug'      => 'digicommerce',
			'learn_more_url' => 'https://digihold.me/wordpress-ecommerce-plugin/',
		),
	);

	/**
	 * Hides the DigiFlash Pro box of the dashboard for this user, for good.
	 */
	public function hide_upgrade() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'You are not allowed to change these settings.', 'digiflash' ), '', array( 'response' => 403 ) );
		}
		check_admin_referer( 'digiflash_hide_upgrade' );
		update_user_meta( get_current_user_id(), 'digiflash_hide_upgrade', 1 );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'themes.php?page=digiflash' ) );
		exit;
	}

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_post_digiflash_hide_upgrade', array( $this, 'hide_upgrade' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_filter( 'admin_footer_text', array( $this, 'footer_text' ), 99 );
		add_filter( 'update_footer', array( $this, 'update_footer' ), 99 );
		add_action( 'wp_ajax_digiflash_install_plugin', array( $this, 'ajax_install_plugin' ) );
		add_action( 'wp_ajax_digiflash_activate_plugin', array( $this, 'ajax_activate_plugin' ) );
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
		add_submenu_page(
			'themes.php',
			__( 'DigiFlash', 'digiflash' ),
			__( 'DigiFlash', 'digiflash' ),
			'manage_options',
			'digiflash',
			array( $this, 'render_dashboard_page' )
		);

		// Only show "Get DigiFlash Pro" if pro version is not active and promo is enabled.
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
		$suffix  = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';
		$version = wp_get_theme( get_template() )->get( 'Version' );

		if ( ! $this->is_digiflash_pro_active() && apply_filters( 'digiflash_promo', true ) ) {
			wp_enqueue_style( 'digiflash-get-pro', get_template_directory_uri() . '/assets/css/admin/get-pro' . $suffix . '.css', array(), $version );
			wp_enqueue_script( 'digiflash-get-pro-js', get_template_directory_uri() . '/assets/js/admin/get-pro' . $suffix . '.js', array(), $version, true );
		}

		if ( 'appearance_page_digiflash' !== $hook_suffix ) {
			return;
		}

		wp_enqueue_style( 'digiflash-dashboard', get_template_directory_uri() . '/assets/css/admin/admin' . $suffix . '.css', array(), $version );
		wp_enqueue_script( 'digiflash-dashboard-js', get_template_directory_uri() . '/assets/js/admin/admin' . $suffix . '.js', array(), $version, true );
		wp_localize_script(
			'digiflash-dashboard-js',
			'digiflashVars',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'digiflash_plugin_action' ),
				'strings'  => array(
					'installing' => __( 'Installing', 'digiflash' ),
					'activating' => __( 'Activating', 'digiflash' ),
					'active'     => __( 'Active', 'digiflash' ),
					'error'      => __( 'Something went wrong. Reload the page and try again.', 'digiflash' ),
					'unsaved'    => __( 'You have changes to save', 'digiflash' ),
				),
			)
		);
	}

	/**
	 * Screens of the DigiFlash page, by tab: the dashboard here, the others from DigiFlash Pro.
	 *
	 * @return array<string, string> Tab => label.
	 */
	public function screens() {
		$screens = array( 'dashboard' => __( 'Dashboard', 'digiflash' ) );

		// DigiFlash Pro 1.0.x has its screens but not the filter.
		if ( $this->is_old_pro() ) {
			$screens['ai']      = __( 'Write with AI', 'digiflash' );
			$screens['code']    = __( 'Code Editor', 'digiflash' );
			$screens['license'] = __( 'License', 'digiflash' );
		}

		/**
		 * Screens shown as tabs in the header of the DigiFlash page.
		 *
		 * @since 1.1.0
		 *
		 * @param array $screens Tab => label. The dashboard tab stays first.
		 */
		return (array) apply_filters( 'digiflash_admin_screens', $screens );
	}

	/**
	 * Address of a tab.
	 *
	 * @param string $tab Tab.
	 * @return string
	 */
	public static function screen_url( $tab ) {
		return admin_url( 'dashboard' === $tab ? 'themes.php?page=digiflash' : 'themes.php?page=digiflash&tab=' . $tab );
	}

	/**
	 * Whether a DigiFlash Pro older than 1.1.0 runs, which prints its screens with their own header.
	 *
	 * @return bool
	 */
	private function is_old_pro() {
		return defined( 'DIGIFLASH_PRO_VERSION' ) && version_compare( DIGIFLASH_PRO_VERSION, '1.1.0', '<' );
	}

	/**
	 * Check if plugin is installed.
	 *
	 * @param string $plugin_slug Plugin slug.
	 * @return bool
	 */
	public function is_plugin_installed( $plugin_slug ) {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}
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
	 * State of a recommended plugin: active, inactive or not_installed.
	 *
	 * @param string $plugin_key Plugin key.
	 * @return string
	 */
	public function get_plugin_status( $plugin_key ) {
		if ( ! isset( $this->plugins[ $plugin_key ] ) ) {
			return 'unknown';
		}
		$slug = $this->plugins[ $plugin_key ]['slug'];
		if ( ! $this->is_plugin_installed( $slug ) ) {
			return 'not_installed';
		}
		return $this->is_plugin_active( $slug ) ? 'active' : 'inactive';
	}

	/**
	 * Checks the request of an install or activate button and returns its plugin.
	 *
	 * @param string $capability Capability the action needs.
	 * @return array Plugin configuration with its key.
	 */
	private function checked_plugin( $capability ) {
		if ( ! check_ajax_referer( 'digiflash_plugin_action', 'nonce', false ) ) {
			wp_send_json_error( __( 'The page has expired. Reload it and try again.', 'digiflash' ), 403 );
		}
		if ( ! current_user_can( $capability ) ) {
			wp_send_json_error( __( 'You are not allowed to do this.', 'digiflash' ), 403 );
		}
		$key = isset( $_POST['plugin'] ) ? sanitize_key( wp_unslash( $_POST['plugin'] ) ) : '';
		if ( ! isset( $this->plugins[ $key ] ) ) {
			wp_send_json_error( __( 'This plugin is not one the dashboard recommends.', 'digiflash' ) );
		}
		return $this->plugins[ $key ] + array( 'key' => $key );
	}

	/**
	 * AJAX: installs then activates a recommended plugin from WordPress.org.
	 */
	public function ajax_install_plugin() {
		$plugin = $this->checked_plugin( 'install_plugins' );

		require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		require_once ABSPATH . 'wp-admin/includes/plugin-install.php';

		$api = plugins_api(
			'plugin_information',
			array(
				'slug'   => $plugin['repo_slug'],
				'fields' => array( 'sections' => false ),
			)
		);
		if ( is_wp_error( $api ) ) {
			wp_send_json_error( $api->get_error_message() );
		}

		$upgrader = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
		$install  = $upgrader->install( $api->download_link );
		if ( is_wp_error( $install ) || ! $install ) {
			wp_send_json_error( is_wp_error( $install ) ? $install->get_error_message() : __( 'The plugin could not be installed.', 'digiflash' ) );
		}

		if ( current_user_can( 'activate_plugins' ) ) {
			$activate = activate_plugin( $plugin['slug'] );
			if ( is_wp_error( $activate ) ) {
				wp_send_json_error( $activate->get_error_message() );
			}
		}

		wp_send_json_success( array( 'status' => $this->get_plugin_status( $plugin['key'] ) ) );
	}

	/**
	 * AJAX: activates an installed recommended plugin.
	 */
	public function ajax_activate_plugin() {
		$plugin   = $this->checked_plugin( 'activate_plugins' );
		$activate = activate_plugin( $plugin['slug'] );
		if ( is_wp_error( $activate ) ) {
			wp_send_json_error( $activate->get_error_message() );
		}
		wp_send_json_success( array( 'status' => $this->get_plugin_status( $plugin['key'] ) ) );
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
	 * Header of every DigiFlash screen.
	 *
	 * @param string $current Current tab.
	 */
	public function render_header( $current ) {
		$screens = $this->screens();
		include get_template_directory() . '/includes/admin/header.php';
	}

	/**
	 * Render the DigiFlash page: the header, then the dashboard or the screen of DigiFlash Pro.
	 */
	public function render_dashboard_page() {
		$screens = $this->screens();
		$tab     = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : 'dashboard'; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Only picks the screen to show.
		if ( ! isset( $screens[ $tab ] ) ) {
			$tab = 'dashboard';
		}

		if ( 'dashboard' !== $tab && $this->is_old_pro() ) {
			echo '<div class="notice notice-info"><p>' . esc_html__( 'Update DigiFlash Pro to 1.1.0 or newer in Plugins to get this screen in the new layout of DigiFlash.', 'digiflash' ) . '</p></div>';
			do_action( "digiflash_render_{$tab}_page" ); // phpcs:ignore WordPress.NamingConventions.ValidHookName.UseUnderscores -- Hook names of DigiFlash Pro 1.0.x.
			return;
		}
		?>
		<div class="wrap digiflash-admin-wrap">
			<?php
			$this->render_header( $tab );
			if ( 'dashboard' === $tab ) {
				include get_template_directory() . '/includes/admin/dashboard.php';
			} else {
				/**
				 * Prints the screen of a tab added through `digiflash_admin_screens`.
				 *
				 * @since 1.1.0
				 */
				do_action( "digiflash_admin_screen_{$tab}" );
			}
			?>
		</div>
		<?php
	}

	/**
	 * Footer text of the DigiFlash screens.
	 *
	 * @param string $text Footer text.
	 * @return string
	 */
	public function footer_text( $text ) {
		$screen = get_current_screen();

		if ( $screen && 'appearance_page_digiflash' === $screen->id ) {
			$text = sprintf(
				/* translators: %s: link to the reviews of DigiFlash on WordPress.org */
				esc_html__( 'Thank you for building with DigiFlash. A %s on WordPress.org helps other people find it.', 'digiflash' ),
				'<a href="https://wordpress.org/support/theme/digiflash/reviews/#new-post" target="_blank" rel="noopener noreferrer">' . esc_html__( 'review', 'digiflash' ) . '</a>'
			);
		}

		return $text;
	}

	/**
	 * Version of DigiFlash beside the version of WordPress.
	 *
	 * @param string $version Version text.
	 * @return string
	 */
	public function update_footer( $version ) {
		$screen = get_current_screen();

		if ( $screen && 'appearance_page_digiflash' === $screen->id ) {
			$version .= sprintf( ' | %1$s %2$s', 'DigiFlash', esc_html( wp_get_theme( get_template() )->get( 'Version' ) ) );
		}

		return $version;
	}
}

// Initialize dashboard if enabled.
if ( apply_filters( 'digiflash_dashboard', true ) ) {
	DigiFlash_Dashboard::get_instance();
}
