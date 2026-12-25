<?php
/**
 * Title: Simple Pricing Plans
 * Slug: digiflash/pricing-1
 * Categories: pricing
 * Keywords: pricing, plans, subscription, simple, clean
 * Description: A clean three-column pricing table with simple design and clear call-to-action buttons
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">
        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"700px"}} -->
        <div class="wp-block-group">
            <!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
            <div class="wp-block-group">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"0.75rem","bottom":"0.75rem","left":"1.5rem","right":"1.5rem"}},"border":{"radius":"30px","width":"1px"},"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"borderColor":"primary","backgroundColor":"white","textColor":"primary","fontSize":"small","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-primary-color has-white-background-color has-text-color has-background has-primary-border-color has-border-color has-small-font-size" style="border-width:1px;border-radius:30px;padding-top:0.75rem;padding-right:1.5rem;padding-bottom:0.75rem;padding-left:1.5rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em">
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
                    <p style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Pricing Plans', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"dark","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.2"><?php
			/* translators: %1$s and %2$s: opening and closing tag of the highlighted words. */
			printf( esc_html__( 'Choose Your %1$sPerfect Plan%2$s', 'digiflash' ), '<span style="background: var(--wp--preset--gradient--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">', '</span>' );
			?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7","fontWeight":"400"}},"textColor":"text-muted","fontSize":"large"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-large-font-size" style="line-height:1.7;font-weight:400"><?php esc_html_e( 'Simple, transparent pricing that grows with you. Choose the plan that best fits your needs and start building today.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem","width":"2px"}},"borderColor":"neutral","backgroundColor":"white","className":"pricing-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group pricing-card has-white-background-color has-background has-neutral-border-color has-border-color" style="border-width:2px;border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                        <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Starter', 'digiflash' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.5"}},"textColor":"text-muted"} -->
                        <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.5"><?php esc_html_e( 'Perfect for individuals and small projects getting started', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:group {"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"baseline"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","fontSize":"3rem","lineHeight":"1"}},"textColor":"dark"} -->
                            <p class="has-dark-color has-text-color" style="font-size:3rem;font-weight:800;line-height:1"><?php esc_html_e( '$9', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"}},"textColor":"text-muted","fontSize":"medium"} -->
                            <p class="has-text-muted-color has-text-color has-medium-font-size" style="font-weight:500"><?php esc_html_e( '/month', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.875rem"}},"textColor":"accent"} -->
                        <p class="has-text-align-center has-accent-color has-text-color" style="font-size:0.875rem"><?php esc_html_e( 'Billed monthly', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"neutral","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-neutral-color has-alpha-channel-opacity has-neutral-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ 1 Website', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ 10GB Storage', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ SSL Certificate', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Email Support', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Basic Templates', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
                    <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
                        <!-- wp:button {"backgroundColor":"white","textColor":"primary","style":{"border":{"radius":"50px","width":"2px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}},"typography":{"fontWeight":"600"}},"borderColor":"primary","className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline">
                            <a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background has-primary-border-color has-border-color wp-element-button" style="border-width:2px;border-radius:50px;padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem;font-weight:600"><?php esc_html_e( 'Get Started', 'digiflash' ); ?></a>
                        </div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem","width":"2px"}},"borderColor":"primary","backgroundColor":"white","className":"pricing-card pricing-featured","layout":{"type":"constrained"}} -->
                <div class="wp-block-group pricing-card pricing-featured has-white-background-color has-background has-primary-border-color has-border-color" style="border-width:2px;border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"0.25rem","bottom":"0.25rem","left":"0.75rem","right":"0.75rem"}},"border":{"radius":"20px"},"typography":{"fontWeight":"600","fontSize":"0.75rem","textTransform":"uppercase","letterSpacing":"0.05em"}},"backgroundColor":"primary","textColor":"white"} -->
                            <p class="has-white-color has-primary-background-color has-text-color has-background" style="border-radius:20px;padding-top:0.25rem;padding-right:0.75rem;padding-bottom:0.25rem;padding-left:0.75rem;font-size:0.75rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php esc_html_e( 'Most Popular', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                        <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Professional', 'digiflash' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.5"}},"textColor":"text-muted"} -->
                        <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.5"><?php esc_html_e( 'Great for growing businesses and professional websites', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:group {"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"baseline"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","fontSize":"3rem","lineHeight":"1"}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="font-size:3rem;font-weight:800;line-height:1"><?php esc_html_e( '$29', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"}},"textColor":"text-muted","fontSize":"medium"} -->
                            <p class="has-text-muted-color has-text-color has-medium-font-size" style="font-weight:500"><?php esc_html_e( '/month', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.875rem"}},"textColor":"accent"} -->
                        <p class="has-text-align-center has-accent-color has-text-color" style="font-size:0.875rem"><?php esc_html_e( 'Billed monthly', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"neutral","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-neutral-color has-alpha-channel-opacity has-neutral-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ 5 Websites', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ 100GB Storage', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Advanced SSL', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Priority Support', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Premium Templates', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Analytics Dashboard', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
                    <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
                        <!-- wp:button {"backgroundColor":"primary","textColor":"white","style":{"border":{"radius":"50px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}},"typography":{"fontWeight":"600"}}} -->
                        <div class="wp-block-button">
                            <a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:50px;padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem;font-weight:600"><?php esc_html_e( 'Get Started', 'digiflash' ); ?></a>
                        </div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem","width":"2px"}},"borderColor":"neutral","backgroundColor":"white","className":"pricing-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group pricing-card has-white-background-color has-background has-neutral-border-color has-border-color" style="border-width:2px;border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                        <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Enterprise', 'digiflash' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.5"}},"textColor":"text-muted"} -->
                        <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.5"><?php esc_html_e( 'For large organizations with advanced needs', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:group {"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"baseline"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","fontSize":"3rem","lineHeight":"1"}},"textColor":"dark"} -->
                            <p class="has-dark-color has-text-color" style="font-size:3rem;font-weight:800;line-height:1"><?php esc_html_e( '$99', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500"}},"textColor":"text-muted","fontSize":"medium"} -->
                            <p class="has-text-muted-color has-text-color has-medium-font-size" style="font-weight:500"><?php esc_html_e( '/month', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"0.875rem"}},"textColor":"accent"} -->
                        <p class="has-text-align-center has-accent-color has-text-color" style="font-size:0.875rem"><?php esc_html_e( 'Billed monthly', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"neutral","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-neutral-color has-alpha-channel-opacity has-neutral-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Unlimited Websites', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ 1TB Storage', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Enterprise SSL', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ 24/7 Phone Support', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Custom Templates', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ Advanced Analytics', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                        <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '✓ White Label Options', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
                    <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
                        <!-- wp:button {"backgroundColor":"white","textColor":"primary","style":{"border":{"radius":"50px","width":"2px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}},"typography":{"fontWeight":"600"}},"borderColor":"primary","className":"is-style-outline"} -->
                        <div class="wp-block-button is-style-outline">
                            <a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background has-primary-border-color has-border-color wp-element-button" style="border-width:2px;border-radius:50px;padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem;font-weight:600"><?php esc_html_e( 'Contact Sales', 'digiflash' ); ?></a>
                        </div>
                        <!-- /wp:button -->
                    </div>
                    <!-- /wp:buttons -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->

        <!-- wp:group {"style":{"spacing":{"margin":{"top":"var:preset|spacing|60"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}},"border":{"radius":"1rem"}},"backgroundColor":"background","layout":{"type":"constrained","contentSize":"600px"}} -->
        <div class="wp-block-group has-background-background-color has-background" style="border-radius:1rem;margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"500"}},"textColor":"text-muted","fontSize":"small"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-small-font-size" style="font-weight:500"><?php esc_html_e( 'All plans include a 30-day money-back guarantee and can be cancelled anytime. No setup fees or hidden costs.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->