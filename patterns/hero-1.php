<?php
/**
 * Title: Classic Centered Hero
 * Slug: digiflash/hero-1
 * Categories: hero
 * Keywords: hero, banner, header, cta
 * Description: A classic centered hero section with large heading and call-to-action button
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"primary","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"800px"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"textAlign":"center","level":1,"style":{"typography":{"fontSize":"3.5rem","fontWeight":"700","lineHeight":"1.1"}},"textColor":"white"} -->
        <h1 class="wp-block-heading has-text-align-center has-white-color has-text-color has-custom-font-size" style="font-size:3.5rem;font-weight:700;line-height:1.1"><?php esc_html_e( 'Transform Your Digital Presence', 'digiflash' ); ?></h1>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"1.25rem","lineHeight":"1.6"}},"textColor":"background"} -->
        <p class="has-text-align-center has-background-color has-text-color has-custom-font-size" style="font-size:1.25rem;line-height:1.6"><?php esc_html_e( 'Create stunning websites with our modern block theme. Perfect for businesses, portfolios, and creative agencies looking to make a lasting impression.', 'digiflash' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"2rem"}}} -->
        <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
            <!-- wp:button {"backgroundColor":"white","textColor":"primary","style":{"border":{"radius":"50px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2.5rem","right":"2.5rem"}},"typography":{"fontSize":"1.1rem","fontWeight":"600"}}} -->
            <div class="wp-block-button">
                <a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background has-custom-font-size wp-element-button" style="border-radius:50px;padding-top:1rem;padding-right:2.5rem;padding-bottom:1rem;padding-left:2.5rem;font-size:1.1rem;font-weight:600"><?php esc_html_e( 'Get Started Today', 'digiflash' ); ?></a>
            </div>
            <!-- /wp:button -->

            <!-- wp:button {"backgroundColor":"primary-dark","textColor":"white","style":{"border":{"radius":"50px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2.5rem","right":"2.5rem"}},"typography":{"fontSize":"1.1rem","fontWeight":"600"}},"className":"is-style-outline"} -->
            <div class="wp-block-button">
                <a class="wp-block-button__link has-white-color has-primary-dark-background-color has-text-color has-background has-custom-font-size wp-element-button" style="border-radius:50px;padding-top:1rem;padding-right:2.5rem;padding-bottom:1rem;padding-left:2.5rem;font-size:1.1rem;font-weight:600"><?php esc_html_e( 'View Portfolio', 'digiflash' ); ?></a>
            </div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->