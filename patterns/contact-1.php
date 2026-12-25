<?php
/**
 * Title: Simple Contact Form & Info
 * Slug: digiflash/contact-1
 * Categories: contact
 * Keywords: contact, form, information, simple, clean
 * Description: A clean contact section with contact information and call-to-action for reaching out
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-white-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|70"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">
        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"700px"}} -->
        <div class="wp-block-group">
            <!-- wp:group {"layout":{"type":"flex","justifyContent":"center"}} -->
            <div class="wp-block-group">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"0.75rem","bottom":"0.75rem","left":"1.5rem","right":"1.5rem"}},"border":{"radius":"30px","width":"1px"},"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"borderColor":"primary","backgroundColor":"background","textColor":"primary","fontSize":"small","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-primary-color has-background-background-color has-text-color has-background has-primary-border-color has-border-color has-small-font-size" style="border-width:1px;border-radius:30px;padding-top:0.75rem;padding-right:1.5rem;padding-bottom:0.75rem;padding-left:1.5rem;font-weight:600;text-transform:uppercase;letter-spacing:0.05em">
                    <!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0","bottom":"0"}}}} -->
                    <p style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Get In Touch', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"dark","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.2"><?php
			/* translators: %1$s and %2$s: opening and closing tag of the highlighted words. */
			printf( esc_html__( 'Let\'s Start a %1$sConversation%2$s', 'digiflash' ), '<span style="background: var(--wp--preset--gradient--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">', '</span>' );
			?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7","fontWeight":"400"}},"textColor":"text-muted","fontSize":"large"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-large-font-size" style="line-height:1.7;font-weight:400"><?php esc_html_e( 'We\'d love to hear from you. Send us a message and we\'ll respond as soon as possible.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:columns {"verticalAlignment":"top","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
        <div class="wp-block-columns are-vertically-aligned-top">
            <!-- wp:column {"verticalAlignment":"top","width":"40%"} -->
            <div class="wp-block-column is-vertically-aligned-top" style="flex-basis:40%">
                <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|50"}},"layout":{"type":"constrained"}} -->
                <div class="wp-block-group">
                    <!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-dark-color has-text-color has-x-large-font-size" style="font-weight:600"><?php esc_html_e( 'Contact Information', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
                        <div class="wp-block-group">
                            <!-- wp:group {"style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"1rem","right":"1rem"}},"border":{"radius":"12px"}},"backgroundColor":"light","layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                            <div class="wp-block-group has-light-background-color has-background" style="border-radius:12px;padding-top:1rem;padding-right:1rem;padding-bottom:1rem;padding-left:1rem">
                                <!-- wp:html -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="var(--wp--preset--color--primary)" width="24" height="24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
                                <!-- /wp:html -->
                            </div>
                            <!-- /wp:group -->

                            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                            <div class="wp-block-group">
                                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"medium"} -->
                                <p class="has-dark-color has-text-color has-medium-font-size" style="font-weight:600"><?php esc_html_e( 'Office Address', 'digiflash' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                                <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( '123 Business Street', 'digiflash' ); ?><br><?php esc_html_e( 'Suite 456', 'digiflash' ); ?><br><?php esc_html_e( 'New York, NY 10001', 'digiflash' ); ?></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
                        <div class="wp-block-group">
                            <!-- wp:group {"style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"1rem","right":"1rem"}},"border":{"radius":"12px"}},"backgroundColor":"light","layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                            <div class="wp-block-group has-light-background-color has-background" style="border-radius:12px;padding-top:1rem;padding-right:1rem;padding-bottom:1rem;padding-left:1rem">
                                <!-- wp:html -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="var(--wp--preset--color--primary)" width="24" height="24"><path d="M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24 1.12.37 2.33.57 3.57.57.55 0 1 .45 1 1V20c0 .55-.45 1-1 1-9.39 0-17-7.61-17-17 0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1 0 1.25.2 2.45.57 3.57.11.35.03.74-.25 1.02l-2.2 2.2z"/></svg>
                                <!-- /wp:html -->
                            </div>
                            <!-- /wp:group -->

                            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                            <div class="wp-block-group">
                                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"medium"} -->
                                <p class="has-dark-color has-text-color has-medium-font-size" style="font-weight:600"><?php esc_html_e( 'Phone Number', 'digiflash' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"primary","fontSize":"small"} -->
                                <p class="has-primary-color has-text-color has-small-font-size" style="line-height:1.6"><a href="tel:+1234567890" style="text-decoration:none;color:inherit;"><?php esc_html_e( '+1 (234) 567-8900', 'digiflash' ); ?></a></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
                        <div class="wp-block-group">
                            <!-- wp:group {"style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"1rem","right":"1rem"}},"border":{"radius":"12px"}},"backgroundColor":"light","layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                            <div class="wp-block-group has-light-background-color has-background" style="border-radius:12px;padding-top:1rem;padding-right:1rem;padding-bottom:1rem;padding-left:1rem">
                                <!-- wp:html -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="var(--wp--preset--color--primary)" width="24" height="24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                                <!-- /wp:html -->
                            </div>
                            <!-- /wp:group -->

                            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                            <div class="wp-block-group">
                                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"medium"} -->
                                <p class="has-dark-color has-text-color has-medium-font-size" style="font-weight:600"><?php esc_html_e( 'Email Address', 'digiflash' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"primary","fontSize":"small"} -->
                                <p class="has-primary-color has-text-color has-small-font-size" style="line-height:1.6"><a href="mailto:hello@example.com" style="text-decoration:none;color:inherit;"><?php esc_html_e( 'hello@example.com', 'digiflash' ); ?></a></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:group -->

                        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
                        <div class="wp-block-group">
                            <!-- wp:group {"style":{"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"1rem","right":"1rem"}},"border":{"radius":"12px"}},"backgroundColor":"light","layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                            <div class="wp-block-group has-light-background-color has-background" style="border-radius:12px;padding-top:1rem;padding-right:1rem;padding-bottom:1rem;padding-left:1rem">
                                <!-- wp:html -->
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="var(--wp--preset--color--primary)" width="24" height="24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                <!-- /wp:html -->
                            </div>
                            <!-- /wp:group -->

                            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"constrained"}} -->
                            <div class="wp-block-group">
                                <!-- wp:paragraph {"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"medium"} -->
                                <p class="has-dark-color has-text-color has-medium-font-size" style="font-weight:600"><?php esc_html_e( 'Business Hours', 'digiflash' ); ?></p>
                                <!-- /wp:paragraph -->

                                <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"small"} -->
                                <p class="has-text-muted-color has-text-color has-small-font-size" style="line-height:1.6"><?php esc_html_e( 'Mon - Fri: 9:00 AM - 6:00 PM', 'digiflash' ); ?><br><?php esc_html_e( 'Sat - Sun: Closed', 'digiflash' ); ?></p>
                                <!-- /wp:paragraph -->
                            </div>
                            <!-- /wp:group -->
                        </div>
                        <!-- /wp:group -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column {"verticalAlignment":"top","width":"60%"} -->
            <div class="wp-block-column is-vertically-aligned-top" style="flex-basis:60%">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|50"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
                    <!-- wp:heading {"level":3,"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-dark-color has-text-color has-x-large-font-size" style="font-weight:600"><?php esc_html_e( 'Send us a Message', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Fill out the form below and we\'ll get back to you within 24 hours.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"700","textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"dark","fontSize":"large"} -->
						<p class="has-text-align-center has-dark-color has-text-color has-large-font-size" style="font-weight:700;text-transform:uppercase;letter-spacing:0.1em"><strong><?php esc_html_e( 'YOUR FORM HERE', 'digiflash' ); ?></strong></p>
						<!-- /wp:paragraph -->

                        <!-- wp:paragraph {"style":{"typography":{"fontSize":"0.8rem"}},"textColor":"accent"} -->
                        <p class="has-accent-color has-text-color" style="font-size:0.8rem"><?php esc_html_e( '* Required fields. We respect your privacy and will never share your information.', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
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