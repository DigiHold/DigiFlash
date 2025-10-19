<?php
/**
 * Title: Single Testimonial Centered
 * Slug: digiflash/testimonials-2
 * Categories: testimonials
 * Keywords: testimonial, review, customer, feedback, single
 * Description: A single centered testimonial with image, quote, name and website
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"800px"}} -->
    <div class="wp-block-group">
        <!-- wp:image {"align":"center","width":"120px","height":"120px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%","width":"4px"},"spacing":{"margin":{"bottom":"var:preset|spacing|60"}},"shadow":"6px 6px 9px rgba(0, 0, 0, 0.2)"},"borderColor":"white"} -->
        <figure class="wp-block-image aligncenter size-full is-resized has-custom-border" style="margin-bottom:var(--wp--preset--spacing--60)"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-1.webp" alt="<?php esc_attr_e( 'Customer testimonial', 'digiflash' ); ?>" class="has-border-color has-white-border-color" style="border-width:4px;border-radius:50%;box-shadow:6px 6px 9px rgba(0, 0, 0, 0.2);aspect-ratio:1;object-fit:cover;width:120px;height:120px"/></figure>
        <!-- /wp:image -->

        <!-- wp:quote {"style":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"className":"is-style-plain"} -->
        <blockquote class="wp-block-quote is-style-plain" style="border-style:none;border-width:0px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7","fontSize":"1.25rem","fontWeight":"400"}},"textColor":"dark"} -->
            <p class="has-text-align-center has-dark-color has-text-color" style="font-size:1.25rem;font-weight:400;line-height:1.7"><?php esc_html_e( 'DigiFlash has completely transformed the way we build websites. The performance is outstanding, and our clients couldn\'t be happier with the results. It\'s become an essential tool in our agency.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </blockquote>
        <!-- /wp:quote -->

        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30","margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700","fontSize":"1.125rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"dark"} -->
            <p class="has-text-align-center has-dark-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:1.125rem;font-weight:700"><?php esc_html_e( 'Michael Anderson', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"500"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary","fontSize":"medium"} -->
            <p class="has-text-align-center has-primary-color has-text-color has-medium-font-size" style="margin-top:0;margin-bottom:0;font-weight:500"><?php esc_html_e( 'Creative Agency Pro', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->