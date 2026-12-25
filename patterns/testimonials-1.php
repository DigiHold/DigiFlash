<?php
/**
 * Title: Testimonials Grid
 * Slug: digiflash/testimonials-1
 * Categories: testimonials
 * Keywords: testimonials, reviews, customers, feedback, grid
 * Description: A three-column testimonials grid
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">
        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"800px"}} -->
        <div class="wp-block-group">
            <!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
            <div class="wp-block-group">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"0.75rem","bottom":"0.75rem","left":"1.5rem","right":"1.5rem"}},"border":{"radius":"30px","width":"1px"},"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"borderColor":"primary","backgroundColor":"background","textColor":"primary","fontSize":"small","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-primary-color has-background-background-color has-text-color has-background has-primary-border-color has-border-color has-small-font-size" style="border-width:1px;border-radius:30px;padding-top:0.75rem;padding-right:1.5rem;padding-bottom:0.75rem;padding-left:1.5rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em">
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
                    <p style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Testimonials', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"dark","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.2"><?php
			/* translators: %1$s and %2$s: opening and closing tag of the highlighted words. */
			printf( esc_html__( 'What Our %1$sCustomers%2$s Are Saying', 'digiflash' ), '<span style="background: var(--wp--preset--gradient--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">', '</span>' );
			?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7","fontWeight":"400"}},"textColor":"text-muted","fontSize":"large"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-large-font-size" style="line-height:1.7;font-weight:400"><?php esc_html_e( 'Don\'t just take our word for it. Here\'s what real customers have to say about their experience with DigiFlash.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"testimonial-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group testimonial-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"primary"} -->
                        <p class="has-primary-color has-text-color" style="font-size:1.5rem">⭐⭐⭐⭐⭐</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:quote {"style":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"className":"is-style-plain"} -->
                    <blockquote class="wp-block-quote is-style-plain" style="border-style:none;border-width:0px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6","fontWeight":"400"}},"textColor":"dark","fontSize":"medium"} -->
                        <p class="has-text-align-center has-dark-color has-text-color has-medium-font-size" style="line-height:1.6;font-weight:400"><?php esc_html_e( '"DigiFlash completely transformed our website. The design is stunning, and our conversion rates have increased by 40%. Best investment we\'ve made!"', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </blockquote>
                    <!-- /wp:quote -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group">
						<!-- wp:image {"width":"60px","height":"60px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
						<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-4.webp" alt="<?php esc_attr_e( 'Sarah Johnson', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:60px;height:60px"/></figure>
						<!-- /wp:image -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"dark","fontSize":"medium"} -->
                            <p class="has-dark-color has-text-color has-medium-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php esc_html_e( 'Sarah Johnson', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:0.875rem;font-weight:500"><?php esc_html_e( 'CEO, TechStartup', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"testimonial-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group testimonial-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"primary"} -->
                        <p class="has-primary-color has-text-color" style="font-size:1.5rem">⭐⭐⭐⭐⭐</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:quote {"style":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"className":"is-style-plain"} -->
                    <blockquote class="wp-block-quote is-style-plain" style="border-style:none;border-width:0px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6","fontWeight":"400"}},"textColor":"dark","fontSize":"medium"} -->
                        <p class="has-text-align-center has-dark-color has-text-color has-medium-font-size" style="line-height:1.6;font-weight:400"><?php esc_html_e( '"The customization options are incredible. We were able to create a unique design that perfectly represents our brand identity."', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </blockquote>
                    <!-- /wp:quote -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group">
						<!-- wp:image {"width":"60px","height":"60px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
						<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-5.webp" alt="<?php esc_attr_e( 'Michael Chen', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:60px;height:60px"/></figure>
						<!-- /wp:image -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"dark","fontSize":"medium"} -->
                            <p class="has-dark-color has-text-color has-medium-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php esc_html_e( 'Michael Chen', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:0.875rem;font-weight:500"><?php esc_html_e( 'Creative Director', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"testimonial-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group testimonial-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"primary"} -->
                        <p class="has-primary-color has-text-color" style="font-size:1.5rem">⭐⭐⭐⭐⭐</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:quote {"style":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"className":"is-style-plain"} -->
                    <blockquote class="wp-block-quote is-style-plain" style="border-style:none;border-width:0px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6","fontWeight":"400"}},"textColor":"dark","fontSize":"medium"} -->
                        <p class="has-text-align-center has-dark-color has-text-color has-medium-font-size" style="line-height:1.6;font-weight:400"><?php esc_html_e( '"Outstanding support and documentation. The team goes above and beyond to help you succeed. Highly recommended!"', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </blockquote>
                    <!-- /wp:quote -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group">
						<!-- wp:image {"width":"60px","height":"60px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
						<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-6.webp" alt="<?php esc_attr_e( 'Emma Rodriguez', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:60px;height:60px"/></figure>
						<!-- /wp:image -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"dark","fontSize":"medium"} -->
                            <p class="has-dark-color has-text-color has-medium-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php esc_html_e( 'Emma Rodriguez', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:0.875rem;font-weight:500"><?php esc_html_e( 'Marketing Manager', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->

        <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|50"}}}} -->
        <div class="wp-block-columns" style="margin-top:var(--wp--preset--spacing--50)">
            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"testimonial-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group testimonial-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"primary"} -->
                        <p class="has-primary-color has-text-color" style="font-size:1.5rem">⭐⭐⭐⭐⭐</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:quote {"style":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"className":"is-style-plain"} -->
                    <blockquote class="wp-block-quote is-style-plain" style="border-style:none;border-width:0px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6","fontWeight":"400"}},"textColor":"dark","fontSize":"medium"} -->
                        <p class="has-text-align-center has-dark-color has-text-color has-medium-font-size" style="line-height:1.6;font-weight:400"><?php esc_html_e( '"Lightning fast loading times and beautiful responsive design. Our mobile traffic engagement has doubled since switching to DigiFlash."', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </blockquote>
                    <!-- /wp:quote -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group">
						<!-- wp:image {"width":"60px","height":"60px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
						<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-7.webp" alt="<?php esc_attr_e( 'David Kim', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:60px;height:60px"/></figure>
						<!-- /wp:image -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"dark","fontSize":"medium"} -->
                            <p class="has-dark-color has-text-color has-medium-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php esc_html_e( 'David Kim', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:0.875rem;font-weight:500"><?php esc_html_e( 'E-commerce Owner', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"testimonial-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group testimonial-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"primary"} -->
                        <p class="has-primary-color has-text-color" style="font-size:1.5rem">⭐⭐⭐⭐⭐</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:quote {"style":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"className":"is-style-plain"} -->
                    <blockquote class="wp-block-quote is-style-plain" style="border-style:none;border-width:0px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6","fontWeight":"400"}},"textColor":"dark","fontSize":"medium"} -->
                        <p class="has-text-align-center has-dark-color has-text-color has-medium-font-size" style="line-height:1.6;font-weight:400"><?php esc_html_e( '"The block patterns saved us weeks of design work. Professional results without the hefty price tag of custom development."', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </blockquote>
                    <!-- /wp:quote -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group">
						<!-- wp:image {"width":"60px","height":"60px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
						<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-8.webp" alt="<?php esc_attr_e( 'Lisa Thompson', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:60px;height:60px"/></figure>
						<!-- /wp:image -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"dark","fontSize":"medium"} -->
                            <p class="has-dark-color has-text-color has-medium-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php esc_html_e( 'Lisa Thompson', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:0.875rem;font-weight:500"><?php esc_html_e( 'Freelance Designer', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"testimonial-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group testimonial-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","justifyContent":"center"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"1.5rem"}},"textColor":"primary"} -->
                        <p class="has-primary-color has-text-color" style="font-size:1.5rem">⭐⭐⭐⭐⭐</p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:quote {"style":{"border":{"width":"0px","style":"none"},"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0","left":"0","right":"0"}}},"className":"is-style-plain"} -->
                    <blockquote class="wp-block-quote is-style-plain" style="border-style:none;border-width:0px;margin-top:0;margin-bottom:0;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6","fontWeight":"400"}},"textColor":"dark","fontSize":"medium"} -->
                        <p class="has-text-align-center has-dark-color has-text-color has-medium-font-size" style="line-height:1.6;font-weight:400"><?php esc_html_e( '"Exceptional theme with regular updates and new features. The value for money is unbeatable in today\'s market."', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </blockquote>
                    <!-- /wp:quote -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group">
						<!-- wp:image {"width":"60px","height":"60px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
						<figure class="wp-block-image size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-9.webp" alt="<?php esc_attr_e( 'James Wilson', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:60px;height:60px"/></figure>
						<!-- /wp:image -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                        <div class="wp-block-group">
                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"dark","fontSize":"medium"} -->
                            <p class="has-dark-color has-text-color has-medium-font-size" style="margin-top:0;margin-bottom:0;font-weight:600"><?php esc_html_e( 'James Wilson', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->

                            <!-- wp:paragraph {"style":{"typography":{"fontWeight":"500","fontSize":"0.875rem"},"spacing":{"margin":{"top":"0","bottom":"0"}}},"textColor":"primary"} -->
                            <p class="has-primary-color has-text-color" style="margin-top:0;margin-bottom:0;font-size:0.875rem;font-weight:500"><?php esc_html_e( 'Agency Owner', 'digiflash' ); ?></p>
                            <!-- /wp:paragraph -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->