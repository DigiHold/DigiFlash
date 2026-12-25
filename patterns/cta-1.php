<?php
/**
 * Title: Simple Centered CTA
 * Slug: digiflash/cta-1
 * Categories: call-to-action
 * Keywords: cta, call to action, centered, simple, clean
 * Description: A clean and simple centered call-to-action section with bold messaging and prominent button
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained","contentSize":"700px"}} -->
    <div class="wp-block-group">
        <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2","letterSpacing":"-0.01em"}},"textColor":"dark","fontSize":"xx-large"} -->
        <h2 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.2;letter-spacing:-0.01em"><?php esc_html_e( 'Ready to Transform Your Website?', 'digiflash' ); ?></h2>
        <!-- /wp:heading -->

        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6","fontSize":"1.25rem"}},"textColor":"text-muted"} -->
        <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6;font-size:1.25rem"><?php esc_html_e( 'Join thousands of users who have already upgraded their digital presence with DigiFlash. Get started today and see the difference.', 'digiflash' ); ?></p>
        <!-- /wp:paragraph -->

        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
			<!-- wp:button {"backgroundColor":"primary","textColor":"white","style":{"border":{"radius":"50px"},"spacing":{"padding":{"top":"1.25rem","bottom":"1.25rem","left":"3rem","right":"3rem"}},"typography":{"fontWeight":"600"}},"fontSize":"large"} -->
			<div class="wp-block-button">
				<a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background has-large-font-size has-custom-font-size wp-element-button" style="border-radius:50px;padding-top:1.25rem;padding-right:3rem;padding-bottom:1.25rem;padding-left:3rem;font-weight:600"><?php esc_html_e( 'Get Started Free', 'digiflash' ); ?></a>
			</div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

        <!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
        <div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40)">
            <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem"}},"textColor":"accent"} -->
            <p class="has-accent-color has-text-color" style="font-size:0.875rem"><?php esc_html_e( '✓ No credit card required • ✓ 14-day free trial • ✓ Cancel anytime', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->