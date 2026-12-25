<?php
/**
 * Title: Horizontal Pricing Cards
 * Slug: digiflash/pricing-2
 * Categories: pricing
 * Keywords: pricing, plans, horizontal, cards, modern
 * Description: A modern horizontal pricing layout with feature comparison cards
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">
        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"800px"}} -->
        <div class="wp-block-group">
            <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"dark","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.2"><?php
			/* translators: %1$s and %2$s: opening and closing tag of the highlighted words. */
			printf( esc_html__( 'Flexible %1$sPricing%2$s Options', 'digiflash' ), '<span style="background: var(--wp--preset--gradient--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">', '</span>' );
			?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7","fontWeight":"400"}},"textColor":"text-muted","fontSize":"large"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-large-font-size" style="line-height:1.7;font-weight:400"><?php esc_html_e( 'Select the perfect plan for your business needs and scale as you grow.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
        <div class="wp-block-group">
            <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-white-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
                <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
                <div class="wp-block-columns are-vertically-aligned-center">
                    <!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                            <h3 class="wp-block-heading has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Starter Plan', 'digiflash' ); ?></h3>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                            <p class="has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Everything you need to get started with your first project', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
                        <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"baseline"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","fontSize":"3rem","lineHeight":"1"}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="font-size:3rem;font-weight:800;line-height:1"><?php esc_html_e( '$29', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"1rem"}},"textColor":"text-muted"} -->
                            <p class="has-text-muted-color has-text-color" style="font-size:1rem;font-weight:500"><?php esc_html_e( '/mo', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
                        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
                        <div class="wp-block-buttons">
                            <!-- wp:button {"backgroundColor":"primary","textColor":"white","width":75,"style":{"border":{"radius":"50px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}},"typography":{"fontWeight":"600"}}} -->
                            <div class="wp-block-button has-custom-width wp-block-button__width-75">
                                <a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:50px;padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem;font-weight:600"><?php esc_html_e( 'Get Started', 'digiflash' ); ?></a>
                            </div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"neutral"} -->
                <hr class="wp-block-separator has-text-color has-neutral-color has-alpha-channel-opacity has-neutral-background-color has-background" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                <!-- /wp:separator -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
                <div class="wp-block-columns">
                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ 10 Projects', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ 50GB Storage', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Email Support', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Basic Analytics', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem","width":"2px"}},"borderColor":"primary","backgroundColor":"white","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-white-background-color has-background has-primary-border-color has-border-color" style="border-width:2px;border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
                <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
                <div class="wp-block-columns are-vertically-aligned-center">
                    <!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
                            <div class="wp-block-group">
                                <!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                                <h3 class="wp-block-heading has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Pro Plan', 'digiflash' ); ?></h3>
                                <!-- /wp:heading -->

                                <!-- wp:paragraph {"style":{"spacing":{"padding":{"top":"0.25rem","bottom":"0.25rem","left":"0.75rem","right":"0.75rem"}},"border":{"radius":"20px"},"typography":{"fontWeight":"600","fontSize":"0.7rem","textTransform":"uppercase","letterSpacing":"0.05em"}},"backgroundColor":"primary","textColor":"white"} -->
                                <p class="has-white-color has-primary-background-color has-text-color has-background" style="border-radius:20px;padding-top:0.25rem;padding-right:0.75rem;padding-bottom:0.25rem;padding-left:0.75rem;font-size:0.7rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php esc_html_e( 'Popular', 'digiflash' ); ?></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->

                            <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                            <p class="has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Advanced features for growing teams and businesses', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
                        <!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"baseline"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"800","fontSize":"3rem","lineHeight":"1"}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="font-size:3rem;font-weight:800;line-height:1"><?php esc_html_e( '$79', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"1rem"}},"textColor":"text-muted"} -->
                            <p class="has-text-muted-color has-text-color" style="font-size:1rem;font-weight:500"><?php esc_html_e( '/mo', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
                        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
                        <div class="wp-block-buttons">
                            <!-- wp:button {"backgroundColor":"primary","textColor":"white","width":75,"style":{"border":{"radius":"50px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}},"typography":{"fontWeight":"600"}}} -->
                            <div class="wp-block-button has-custom-width wp-block-button__width-75">
                                <a class="wp-block-button__link has-white-color has-primary-background-color has-text-color has-background wp-element-button" style="border-radius:50px;padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem;font-weight:600"><?php esc_html_e( 'Get Started', 'digiflash' ); ?></a>
                            </div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"neutral"} -->
                <hr class="wp-block-separator has-text-color has-neutral-color has-alpha-channel-opacity has-neutral-background-color has-background" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                <!-- /wp:separator -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
                <div class="wp-block-columns">
                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Unlimited Projects', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ 500GB Storage', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Priority Support', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Advanced Analytics', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->
            </div>
            <!-- /wp:group -->

            <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
            <div class="wp-block-group has-white-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
                <!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
                <div class="wp-block-columns are-vertically-aligned-center">
                    <!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                            <h3 class="wp-block-heading has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Enterprise', 'digiflash' ); ?></h3>
                            <!-- /wp:heading -->

                            <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                            <p class="has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Custom solutions for large organizations', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
                        <!-- wp:paragraph {"style":{"typography":{"fontWeight":"700","fontSize":"1.25rem","lineHeight":"1"}},"textColor":"dark"} -->
                        <p class="has-dark-color has-text-color" style="font-size:1.25rem;font-weight:700;line-height:1"><?php esc_html_e( 'Custom Pricing', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column {"verticalAlignment":"center","width":"30%"} -->
                    <div class="wp-block-column is-vertically-aligned-center" style="flex-basis:30%">
                        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"left"}} -->
                        <div class="wp-block-buttons">
                            <!-- wp:button {"backgroundColor":"white","textColor":"primary","width":75,"style":{"border":{"radius":"50px","width":"2px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2rem","right":"2rem"}},"typography":{"fontWeight":"600"}},"borderColor":"primary","className":"is-style-outline"} -->
                            <div class="wp-block-button has-custom-width wp-block-button__width-75 is-style-outline">
                                <a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background has-primary-border-color has-border-color wp-element-button" style="border-width:2px;border-radius:50px;padding-top:1rem;padding-right:2rem;padding-bottom:1rem;padding-left:2rem;font-weight:600"><?php esc_html_e( 'Contact Sales', 'digiflash' ); ?></a>
                            </div>
                            <!-- /wp:button -->
                        </div>
                        <!-- /wp:buttons -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->

                <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"neutral"} -->
                <hr class="wp-block-separator has-text-color has-neutral-color has-alpha-channel-opacity has-neutral-background-color has-background" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                <!-- /wp:separator -->

                <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}}} -->
                <div class="wp-block-columns">
                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Everything in Pro', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Unlimited Storage', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Dedicated Manager', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->

                    <!-- wp:column -->
                    <div class="wp-block-column">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.875rem","lineHeight":"1.8"}},"textColor":"text-muted"} -->
                        <p class="has-text-muted-color has-text-color" style="font-size:0.875rem;line-height:1.8"><?php esc_html_e( '✓ Custom Integration', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:column -->
                </div>
                <!-- /wp:columns -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->