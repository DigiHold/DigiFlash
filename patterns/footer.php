<?php
/**
 * Title: Footer
 * Slug: digiflash/footer
 * Description: Footer with a description, contact details, links and social icons
 * Inserter: no
 */
?>

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|40"}},"border":{"top":{"color":"var:preset|color|background","width":"1px"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-white-background-color has-background" style="border-top-color: var(--wp--preset--color--background); border-top-width: 1px; padding-top: var(--wp--preset--spacing--60); padding-bottom: var(--wp--preset--spacing--40);">
    <!-- wp:columns {"style":{"spacing":{"blockGap":{"top":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
    <div class="wp-block-columns">
        <!-- wp:column -->
        <div class="wp-block-column">
			<!-- wp:site-title {"style":{"elements":{"link":{"color":{"text":"var:preset|color|dark"}}},"typography":{"fontWeight":"700","fontSize":"1.5rem"}}} /-->
			<!-- wp:paragraph {"style":{"color":{"text":"var:preset|color|neutral"}}} -->
			<p class="has-text-muted-color has-text-color"><?php esc_html_e( 'DigiFlash is a modern WordPress block theme designed for speed and performance. Perfect for any type of website with beautiful design.', 'digiflash' ); ?></p>
			<!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.25rem"}},"textColor":"dark"} -->
            <h3 class="wp-block-heading has-dark-color has-text-color" style="font-size: 1.25rem"><?php esc_html_e( 'Contact details', 'digiflash' ); ?></h3>
            <!-- /wp:heading -->

			<!-- wp:html -->
			<p class="has-text-muted-color has-text-color" style="font-size: 0.875rem">20 Cooper Square, New York,<br>NY 10003, USA</p>
			<p class="has-text-muted-color has-text-color" style="font-size: 0.875rem">contact@example.com</p>
			<p class="has-text-muted-color has-text-color" style="font-size: 0.875rem">555 555-5555</p>
			<!-- /wp:html -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.25rem"}},"textColor":"dark"} -->
            <h3 class="wp-block-heading has-dark-color has-text-color" style="font-size: 1.25rem"><?php esc_html_e( 'Quick Links', 'digiflash' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"fontSize":"0.875rem"}}} -->
        	<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Home', 'digiflash' ); ?>","url":"#"} /-->
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'About Us', 'digiflash' ); ?>","url":"#"} /-->
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Contact Us', 'digiflash' ); ?>","url":"#"} /-->
			<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Terms of Service', 'digiflash' ); ?>","url":"#"} /-->
			<!-- /wp:navigation -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"style":{"typography":{"fontSize":"1.25rem"}},"textColor":"dark"} -->
            <h3 class="wp-block-heading has-dark-color has-text-color" style="font-size: 1.25rem"><?php esc_html_e( 'Follow Us', 'digiflash' ); ?></h3>
            <!-- /wp:heading -->

            <!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","iconBackgroundColor":"primary","iconBackgroundColorValue":"primary","style":{"spacing":{"blockGap":{"top":"var:preset|spacing|30","left":"var:preset|spacing|30"}}}} -->
            <ul class="wp-block-social-links has-icon-color has-icon-background-color">
                <!-- wp:social-link {"url":"#","service":"twitter"} /-->
                <!-- wp:social-link {"url":"#","service":"facebook"} /-->
                <!-- wp:social-link {"url":"#","service":"instagram"} /-->
                <!-- wp:social-link {"url":"#","service":"linkedin"} /-->
                <!-- wp:social-link {"url":"#","service":"youtube"} /-->
            </ul>
            <!-- /wp:social-links -->

            <!-- wp:spacer {"height":"10px"} -->
            <div style="height: 10px" aria-hidden="true" class="wp-block-spacer"></div>
            <!-- /wp:spacer -->

            <!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'digiflash' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search the site...', 'digiflash' ); ?>","width":100,"widthUnit":"%","buttonText":"<?php esc_attr_e( 'Search', 'digiflash' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->

    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|40"}}},"backgroundColor":"background","className":"is-style-wide"} -->
    <hr class="wp-block-separator has-text-color has-background-color has-alpha-channel-opacity has-background-background-color has-background is-style-wide" style="margin-top: var(--wp--preset--spacing--50); margin-bottom: var(--wp--preset--spacing--40);" />
    <!-- /wp:separator -->

    <!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
    <div class="wp-block-group">
        <!-- wp:paragraph {"style":{"color":{"text":"var:preset|color|neutral"},"elements":{"link":{"color":{"text":"var:preset|color|neutral"}}}},"fontSize":"small"} -->
        <p class="has-text-muted-color has-text-color has-link-color has-small-font-size"><?php esc_html_e( '© 2025 DigiFlash. All rights reserved.', 'digiflash' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"horizontal"},"style":{"spacing":{"blockGap":"var:preset|spacing|40"},"typography":{"fontSize":"0.875rem"}}} -->
        <!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Privacy Policy', 'digiflash' ); ?>","url":"#"} /-->
        <!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Terms of Service', 'digiflash' ); ?>","url":"#"} /-->
        <!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Contact', 'digiflash' ); ?>","url":"#"} /-->
        <!-- /wp:navigation -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->
