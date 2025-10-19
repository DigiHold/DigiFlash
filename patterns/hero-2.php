<?php
/**
 * Title: Modern Split Hero with Image
 * Slug: digiflash/hero-2
 * Categories: hero
 * Keywords: hero, banner, header, image, split, two-column
 * Description: A modern split-layout hero section with content on the left and a featured image on the right
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" style="padding-top:0;padding-right:var(--wp--preset--spacing--50);padding-bottom:0;padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}}} -->
    <div class="wp-block-columns are-vertically-aligned-center" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
        <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40","padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group" style="padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.1em","fontSize":"0.875rem"}},"textColor":"text-muted"} -->
                <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;font-weight:600;text-transform:uppercase;letter-spacing:0.1em"><?php esc_html_e( 'Welcome to DigiFlash', 'digiflash' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600","lineHeight":"1.2","fontSize":"3rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"dark"} -->
                <p class="has-dark-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:3rem;font-weight:600;line-height:1.2"><?php esc_html_e( 'Unleashing', 'digiflash' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:heading {"level":1,"style":{"typography":{"fontWeight":"700","lineHeight":"1.1","fontSize":"5.8rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary"} -->
                <h1 class="wp-block-heading has-primary-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:5.8rem;font-weight:700;line-height:1.1"><?php esc_html_e( 'Creative Potential', 'digiflash' ); ?></h1>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6","fontSize":"1rem"},"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"textColor":"text-muted"} -->
                <p class="has-text-muted-color has-text-color" style="margin-top:var(--wp--preset--spacing--40);font-size:1rem;line-height:1.6"><?php esc_html_e( 'Create stunning websites with our modern block theme. Speed, flexibility, and seamless customization.', 'digiflash' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"},"blockGap":"2rem"}}} -->
                <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
                    <!-- wp:button {"backgroundColor":"primary","textColor":"white","style":{"border":{"radius":"50px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2.5rem","right":"2.5rem"}},"typography":{"fontSize":"1.1rem","fontWeight":"600"}}} -->
                    <div class="wp-block-button">
                        <a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background has-custom-font-size wp-element-button" style="border-radius:50px;padding-top:1rem;padding-right:2.5rem;padding-bottom:1rem;padding-left:2.5rem;font-size:1.1rem;font-weight:600"><?php esc_html_e( 'Get Started', 'digiflash' ); ?></a>
                    </div>
                    <!-- /wp:button -->

                    <!-- wp:button {"backgroundColor":"white","textColor":"primary","style":{"border":{"radius":"50px","width":"2px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2.5rem","right":"2.5rem"}},"typography":{"fontSize":"1.1rem","fontWeight":"600"}},"borderColor":"primary"} -->
                    <div class="wp-block-button">
                        <a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background has-border-color has-primary-border-color has-custom-font-size wp-element-button" style="border-width:2px;border-radius:50px;padding-top:1rem;padding-right:2.5rem;padding-bottom:1rem;padding-left:2.5rem;font-size:1.1rem;font-weight:600"><?php esc_html_e( 'Portfolio', 'digiflash' ); ?></a>
                    </div>
                    <!-- /wp:button -->
                </div>
                <!-- /wp:buttons -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:column -->

        <!-- wp:column {"verticalAlignment":"center","width":"50%"} -->
        <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:50%">
            <!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"1.5rem"}}} -->
            <figure class="wp-block-image size-full has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/hero-2.webp" alt="<?php esc_attr_e( 'DigiFlash Hero Image', 'digiflash' ); ?>" style="border-radius:1.5rem"/></figure>
            <!-- /wp:image -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->