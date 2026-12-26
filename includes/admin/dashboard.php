<?php
/**
 * Dashboard of DigiFlash: where to change the site, the plugins that go with the theme, help.
 *
 * @package DigiFlash
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Template included from a method: its variables are local.

$dashboard = DigiFlash_Dashboard::get_instance();
$actions   = array(
	array(
		'title' => __( 'Styles', 'digiflash' ),
		'text'  => __( 'Pick the colors, fonts and spacing that every page of the site uses.', 'digiflash' ),
		'url'   => admin_url( 'site-editor.php?p=%2Fstyles' ),
	),
	array(
		'title' => __( 'Header', 'digiflash' ),
		'text'  => __( 'Change the logo, the menu and the layout at the top of every page.', 'digiflash' ),
		'url'   => admin_url( 'site-editor.php?p=%2Fpattern&postType=wp_template_part&categoryId=header' ),
	),
	array(
		'title' => __( 'Footer', 'digiflash' ),
		'text'  => __( 'Change the links and the text at the bottom of every page.', 'digiflash' ),
		'url'   => admin_url( 'site-editor.php?p=%2Fpattern&postType=wp_template_part&categoryId=footer' ),
	),
	array(
		'title' => __( 'Templates', 'digiflash' ),
		'text'  => __( 'Change how posts, pages, archives and search results are laid out.', 'digiflash' ),
		'url'   => admin_url( 'site-editor.php?p=%2Ftemplate' ),
	),
);
$plugins   = array(
	'digiblocks'   => __( 'Describe your site and its agent builds the pages with blocks you can change by hand.', 'digiflash' ),
	'digicommerce' => __( 'Sell digital products, services and courses from your own WordPress site.', 'digiflash' ),
);
$states    = array(
	'active'        => __( 'Active', 'digiflash' ),
	'inactive'      => __( 'Installed, not active', 'digiflash' ),
	'not_installed' => __( 'Not installed', 'digiflash' ),
);
$config    = $dashboard->get_plugins();
?>
<div class="digiflash-sheet">
	<div class="digiflash-sheet-body">
		<section class="digiflash-sheet-section">
			<h2><?php esc_html_e( 'Shape your site', 'digiflash' ); ?></h2>
			<p class="description"><?php esc_html_e( 'DigiFlash is a block theme, so every change happens in the Site Editor and shows as you make it.', 'digiflash' ); ?></p>
			<ul class="digiflash-list">
				<?php foreach ( $actions as $action ) : ?>
					<li>
						<div>
							<h3><?php echo esc_html( $action['title'] ); ?></h3>
							<p><?php echo esc_html( $action['text'] ); ?></p>
						</div>
						<a class="digiflash-button-secondary" href="<?php echo esc_url( $action['url'] ); ?>"><?php esc_html_e( 'Open', 'digiflash' ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>

		<section class="digiflash-sheet-section">
			<h2><?php esc_html_e( 'Plugins made for DigiFlash', 'digiflash' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Both are free on WordPress.org and take the colors and fonts of the theme.', 'digiflash' ); ?></p>
			<ul class="digiflash-list">
				<?php
				foreach ( $plugins as $key => $text ) :
					$state = $dashboard->get_plugin_status( $key );
					?>
					<li>
						<div>
							<h3><?php echo esc_html( $config[ $key ]['name'] ); ?></h3>
							<p><?php echo esc_html( $text ); ?></p>
						</div>
						<div class="digiflash-list-action">
							<span class="digiflash-plugin-state" data-plugin-state><?php echo esc_html( $states[ $state ] ); ?></span>
							<?php if ( 'not_installed' === $state && current_user_can( 'install_plugins' ) ) : ?>
								<button type="button" class="digiflash-button-secondary" data-plugin="<?php echo esc_attr( $key ); ?>" data-plugin-action="install"><?php esc_html_e( 'Install', 'digiflash' ); ?></button>
							<?php elseif ( 'inactive' === $state && current_user_can( 'activate_plugins' ) ) : ?>
								<button type="button" class="digiflash-button-secondary" data-plugin="<?php echo esc_attr( $key ); ?>" data-plugin-action="activate"><?php esc_html_e( 'Activate', 'digiflash' ); ?></button>
							<?php else : ?>
								<a class="digiflash-button-secondary" href="<?php echo esc_url( $config[ $key ]['learn_more_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Learn more', 'digiflash' ); ?></a>
							<?php endif; ?>
						</div>
					</li>
				<?php endforeach; ?>
			</ul>
			<p class="digiflash-list-message" data-plugin-message role="status" hidden></p>
		</section>

		<?php if ( ! $dashboard->is_digiflash_pro_active() && apply_filters( 'digiflash_promo', true ) && ! get_user_meta( get_current_user_id(), 'digiflash_hide_upgrade', true ) ) : ?>
			<aside class="digiflash-upgrade" aria-label="<?php esc_attr_e( 'DigiFlash Pro', 'digiflash' ); ?>">
				<p class="digiflash-upgrade-title"><?php esc_html_e( 'DigiFlash Pro', 'digiflash' ); ?></p>
				<p><?php esc_html_e( 'For sites that want more patterns and an AI writer in the editor.', 'digiflash' ); ?></p>
				<p class="digiflash-upgrade-price"><?php esc_html_e( 'In DigiBundle with 13 other Pro products, from $129 a year, with a full refund within 30 days.', 'digiflash' ); ?></p>
				<a class="digiflash-button" href="https://digihold.me/pricing/?utm_source=digiflash&amp;utm_medium=dashboard" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'See DigiBundle', 'digiflash' ); ?></a>
				<a class="digiflash-upgrade-hide" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=digiflash_hide_upgrade' ), 'digiflash_hide_upgrade' ) ); ?>"><?php esc_html_e( 'Hide this box', 'digiflash' ); ?></a>
			</aside>
		<?php endif; ?>

		<section class="digiflash-sheet-section">
			<h2><?php esc_html_e( 'Help', 'digiflash' ); ?></h2>
			<ul class="digiflash-list">
				<li>
					<div>
						<h3><?php esc_html_e( 'Documentation', 'digiflash' ); ?></h3>
						<p><?php esc_html_e( 'Guides for every screen of the theme, from the first setup to the templates.', 'digiflash' ); ?></p>
					</div>
					<a class="digiflash-button-secondary" href="https://digihold.me/docs/digiflash/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Read the guides', 'digiflash' ); ?></a>
				</li>
				<li>
					<div>
						<h3><?php esc_html_e( 'Support', 'digiflash' ); ?></h3>
						<p><?php esc_html_e( 'Write to us when something does not work as you expect.', 'digiflash' ); ?></p>
					</div>
					<a class="digiflash-button-secondary" href="<?php echo esc_url( digiflash_support_url() ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Get support', 'digiflash' ); ?></a>
				</li>
				<li>
					<div>
						<h3><?php esc_html_e( 'Community', 'digiflash' ); ?></h3>
						<p><?php esc_html_e( 'Ask other people who build with DigiHold themes and plugins on Facebook.', 'digiflash' ); ?></p>
					</div>
					<a class="digiflash-button-secondary" href="https://www.facebook.com/groups/digihold" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Join the group', 'digiflash' ); ?></a>
				</li>
			</ul>
		</section>
	</div>
</div>
