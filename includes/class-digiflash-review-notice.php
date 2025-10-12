<?php
/**
 * DigiFlash Theme Review Notice
 *
 * @package DigiFlash
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * DigiFlash review notice class
 */
class DigiFlash_Review_Notice {
	/**
	 * Instance of this class.
	 *
	 * @var null
	 */
	private static $instance = null;

	/**
	 * Constructor
	 */
	private function __construct() {
		// Add review notice
		add_action( 'admin_notices', array( $this, 'maybe_show_review_notice' ) );

		// Handle AJAX dismiss for review notice
		add_action( 'wp_ajax_digiflash_dismiss_review_notice', array( $this, 'ajax_dismiss_review_notice' ) );

		// Enqueue admin scripts
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_scripts' ) );

		// Set activation timestamp on theme activation if not already set
		if ( ! get_option( 'digiflash_activation_timestamp' ) ) {
			update_option( 'digiflash_activation_timestamp', time() );
		}
	}

	/**
	 * Get the instance of this class.
	 *
	 * @return DigiFlash_Review_Notice
	 */
	public static function instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Check if review notice should be shown
	 */
	public function maybe_show_review_notice() {
		// Only show to administrators
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		// Get current screen
		$screen = get_current_screen();

		// Don't show on edit pages
		if ( $screen && 0 === strpos( $screen->base, 'edit' ) ) {
			return;
		}

		// Don't show notice if user has dismissed it
		if ( get_option( 'digiflash_review_notice_dismissed' ) ) {
			return;
		}

		// Don't show if temporarily dismissed
		if ( get_transient( 'digiflash_review_notice_dismissed_temporarily' ) ) {
			return;
		}

		// Get activation timestamp
		$activation_timestamp = get_option( 'digiflash_activation_timestamp' );

		// If no timestamp, set it now
		if ( empty( $activation_timestamp ) ) {
			update_option( 'digiflash_activation_timestamp', time() );
			return;
		}

		// Check if theme has been active for at least 14 days
		$two_weeks = 14 * DAY_IN_SECONDS;
		if ( ( time() - $activation_timestamp ) < $two_weeks ) {
			return;
		}

		// Show the notice
		?>
		<div class="notice digiflash-review-notice">
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80"><circle cx="256" cy="256" r="256" fill="#e74c3c"/><polygon points="360.2169 218.6951 257.2737 218.6951 308.6 78.3129 151.7831 293.3049 254.7263 293.3049 203.4 433.6871 360.2169 218.6951" fill="#ffd83b"/></svg>
			<div class="digiflash-review-content">
				<p class="digiflash-review-text">
					<?php
					printf(
						/* translators: %1$s: Plugin review link */
						esc_html__( 'Do you like %2$sDigiFlash%3$s? Please consider leaving a 5-star review %4$s&#9733;&#9733;&#9733;&#9733;&#9733;%5$s on %6$sWordPress.org%7$s to help us spread the word!', 'digiflash' ),
						'https://wordpress.org/support/theme/digiflash/reviews/#new-post',
						'<strong>',
						'</strong>',
						'<a href="https://wordpress.org/support/theme/digiflash/reviews/#new-post" target="_blank" rel="noopener noreferrer">',
						'</a>',
						'<a href="https://wordpress.org/support/theme/digiflash/reviews/#new-post" target="_blank" rel="noopener noreferrer">',
						'</a>'
					);
					?>
				</p>

				<p class="digiflash-review-buttons">
					<a href="https://wordpress.org/support/theme/digiflash/reviews/#new-post" class="button digiflash-leave-review" target="_blank">
						<?php esc_html_e( 'Leave a Review', 'digiflash' ); ?>
					</a>
					<a href="#" class="button digiflash-dismiss-review-notice" data-permanent="true">
						<?php esc_html_e( 'Already Done', 'digiflash' ); ?>
					</a>
					<a href="#" class="button digiflash-dismiss-review-notice digiflash-later-review">
						<?php esc_html_e( 'Maybe Later', 'digiflash' ); ?>
					</a>
				</p>
			</div>
		</div>
		<?php
	}

	/**
	 * Enqueue script for the notice dismiss functionality
	 */
	public function enqueue_admin_scripts() {
		// Only enqueue on admin pages where the notice might show
		$screen = get_current_screen();
		if ( ! $screen || ( $screen && 0 === strpos( $screen->base, 'edit' ) ) ) {
			return;
		}

		// Check if notice is dismissed or not ready to show
		if ( get_option( 'digiflash_review_notice_dismissed' ) || 
			 get_transient( 'digiflash_review_notice_dismissed_temporarily' ) ) {
			return;
		}

		$activation_timestamp = get_option( 'digiflash_activation_timestamp' );
		$two_weeks = 14 * DAY_IN_SECONDS;
		
		if ( empty( $activation_timestamp ) || ( time() - $activation_timestamp ) < $two_weeks ) {
			return;
		}

		// Use minified files in production, unminified in development
		$suffix = ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) ? '' : '.min';

		// Enqueue CSS file for review notice
		wp_enqueue_style(
			'digiflash-review-notice-css',
			get_template_directory_uri() . '/assets/css/admin/review-notice' . $suffix . '.css',
			array(),
			wp_get_theme()->get( 'Version' )
		);

		// Enqueue JS file for review notice
		wp_enqueue_script(
			'digiflash-review-notice-js',
			get_template_directory_uri() . '/assets/js/admin/review-notice' . $suffix . '.js',
			array(),
			wp_get_theme()->get( 'Version' ),
			true
		);

		wp_localize_script(
			'digiflash-review-notice-js',
			'digiFlashReviewVars',
			array(
				'ajaxurl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'digiflash_dismiss_review' ),
			)
		);
	}

	/**
	 * Handle AJAX dismiss review notice
	 */
	public function ajax_dismiss_review_notice() {
		// Verify nonce
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'digiflash_dismiss_review' ) ) {
			wp_send_json_error( 'Invalid nonce' );
		}

		// Check user permissions
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( 'Insufficient permissions' );
		}

		$permanent = isset( $_POST['permanent'] ) && 'true' === $_POST['permanent'];

		if ( $permanent ) {
			update_option( 'digiflash_review_notice_dismissed', true );
		} else {
			// Remind again after 30 days
			set_transient( 'digiflash_review_notice_dismissed_temporarily', true, 30 * DAY_IN_SECONDS );
		}

		wp_send_json_success();
	}
}

// Initialize review notice
DigiFlash_Review_Notice::instance();