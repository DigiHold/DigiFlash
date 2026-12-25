<?php
/**
 * Title: No posts found
 * Slug: digiflash/hidden-no-posts
 * Description: Message shown when a list of posts is empty
 * Inserter: no
 */
?>

<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained","contentSize":"600px"}} -->
<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
    <!-- wp:heading {"textAlign":"center","level":2} -->
    <h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'No posts found', 'digiflash' ); ?></h2>
    <!-- /wp:heading -->

    <!-- wp:paragraph {"align":"center"} -->
    <p class="has-text-align-center"><?php esc_html_e( 'It looks like nothing was found. Maybe try a search?', 'digiflash' ); ?></p>
    <!-- /wp:paragraph -->

    <!-- wp:search {"showLabel":false,"placeholder":"<?php esc_attr_e( 'Search posts...', 'digiflash' ); ?>","width":100,"widthUnit":"%","buttonText":"<?php esc_attr_e( 'Search', 'digiflash' ); ?>","buttonPosition":"button-inside","buttonUseIcon":true} /-->
</div>
<!-- /wp:group -->
