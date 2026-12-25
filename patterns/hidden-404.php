<?php
/**
 * Title: Page not found
 * Slug: digiflash/hidden-404
 * Description: Text, button and search field of the 404 page
 * Inserter: no
 */
?>

<!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontSize":"1.875rem","fontWeight":"300"}}} -->
<h2 class="wp-block-heading has-text-align-center" style="font-size: 1.875rem; font-weight: 300">
    <?php esc_html_e( 'Sorry, the page you are looking for could not be found.', 'digiflash' ); ?>
</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php echo wp_kses_post( __( 'The page you were looking for doesn\'t exist. You may have mistyped the address or the page may have moved.', 'digiflash' ) ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
<div class="wp-block-buttons" style="margin-top: var(--wp--preset--spacing--50)">
    <!-- wp:button -->
    <div class="wp-block-button">
        <a class="wp-block-button__link wp-element-button" href="/"><?php esc_html_e( 'Back to homepage', 'digiflash' ); ?></a>
    </div>
    <!-- /wp:button -->
</div>
<!-- /wp:buttons -->

<!-- wp:spacer {"height":"20px"} -->
<div style="height: 20px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->

<!-- wp:search {"label":"<?php esc_attr_e( 'Search', 'digiflash' ); ?>","showLabel":false,"placeholder":"<?php esc_attr_e( 'Search...', 'digiflash' ); ?>","width":100,"widthUnit":"%","buttonText":"<?php esc_attr_e( 'Search', 'digiflash' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
