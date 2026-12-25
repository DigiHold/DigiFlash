<?php
/**
 * Title: Meet Our Team
 * Slug: digiflash/about-1
 * Categories: about
 * Keywords: about, team, staff, people, members
 * Description: A professional team showcase section featuring team members with photos, roles, and social links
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
                    <p style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Our Team', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"dark","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.2"><?php
			/* translators: %1$s and %2$s: opening and closing tag of the highlighted words. */
			printf( esc_html__( 'Meet the People Behind %1$sDigiFlash%2$s', 'digiflash' ), '<span style="background: var(--wp--preset--gradient--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">', '</span>' );
			?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7","fontWeight":"400"}},"textColor":"text-muted","fontSize":"large"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-large-font-size" style="line-height:1.7;font-weight:400"><?php esc_html_e( 'Our passionate team of designers, developers, and digital strategists work together to create exceptional web experiences.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"team-member","layout":{"type":"constrained"}} -->
                <div class="wp-block-group team-member has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:image {"align":"center","width":"150px","height":"150px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
                    <figure class="wp-block-image aligncenter size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-1.webp" alt="<?php esc_attr_e( 'Sarah Johnson', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:150px;height:150px"/></figure>
                    <!-- /wp:image -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"large"} -->
                        <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-large-font-size" style="font-weight:700"><?php esc_html_e( 'Sarah Johnson', 'digiflash' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"primary","fontSize":"small"} -->
                        <p class="has-text-align-center has-primary-color has-text-color has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php esc_html_e( 'Creative Director', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                        <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Sarah brings 8+ years of design expertise to every project, ensuring beautiful and functional user experiences.', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","iconBackgroundColor":"primary","iconBackgroundColorValue":"primary","size":"has-small-icon-size","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
                        <ul class="wp-block-social-links has-small-icon-size has-icon-color has-icon-background-color">
                            <!-- wp:social-link {"url":"#","service":"twitter"} /-->
                            <!-- wp:social-link {"url":"#","service":"linkedin"} /-->
                            <!-- wp:social-link {"url":"#","service":"dribbble"} /-->
                        </ul>
                        <!-- /wp:social-links -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"team-member","layout":{"type":"constrained"}} -->
                <div class="wp-block-group team-member has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:image {"align":"center","width":"150px","height":"150px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
                    <figure class="wp-block-image aligncenter size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-2.webp" alt="<?php esc_attr_e( 'Marcus Chen', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:150px;height:150px"/></figure>
                    <!-- /wp:image -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"large"} -->
                        <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-large-font-size" style="font-weight:700"><?php esc_html_e( 'Marcus Chen', 'digiflash' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"primary","fontSize":"small"} -->
                        <p class="has-text-align-center has-primary-color has-text-color has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php esc_html_e( 'Lead Developer', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                        <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Marcus specializes in performance optimization and clean code architecture, making DigiFlash lightning fast.', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","iconBackgroundColor":"primary","iconBackgroundColorValue":"primary","size":"has-small-icon-size","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
                        <ul class="wp-block-social-links has-small-icon-size has-icon-color has-icon-background-color">
                            <!-- wp:social-link {"url":"#","service":"github"} /-->
                            <!-- wp:social-link {"url":"#","service":"linkedin"} /-->
                            <!-- wp:social-link {"url":"#","service":"twitter"} /-->
                        </ul>
                        <!-- /wp:social-links -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"team-member","layout":{"type":"constrained"}} -->
                <div class="wp-block-group team-member has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:image {"align":"center","width":"150px","height":"150px","aspectRatio":"1","scale":"cover","sizeSlug":"full","style":{"border":{"radius":"50%"}}} -->
                    <figure class="wp-block-image aligncenter size-full is-resized has-custom-border"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/person-3.webp" alt="<?php esc_attr_e( 'Emma Rodriguez', 'digiflash' ); ?>" style="border-radius:50%;aspect-ratio:1;object-fit:cover;width:150px;height:150px"/></figure>
                    <!-- /wp:image -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"large"} -->
                        <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-large-font-size" style="font-weight:700"><?php esc_html_e( 'Emma Rodriguez', 'digiflash' ); ?></h3>
                        <!-- /wp:heading -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.05em"}},"textColor":"primary","fontSize":"small"} -->
                        <p class="has-text-align-center has-primary-color has-text-color has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.05em"><?php esc_html_e( 'UX Strategist', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                        <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Emma focuses on user research and creating intuitive experiences that drive engagement and conversions.', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:social-links {"iconColor":"white","iconColorValue":"#ffffff","iconBackgroundColor":"primary","iconBackgroundColorValue":"primary","size":"has-small-icon-size","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|30"}}},"layout":{"type":"flex","justifyContent":"center"}} -->
                        <ul class="wp-block-social-links has-small-icon-size has-icon-color has-icon-background-color">
                            <!-- wp:social-link {"url":"#","service":"behance"} /-->
                            <!-- wp:social-link {"url":"#","service":"linkedin"} /-->
                            <!-- wp:social-link {"url":"#","service":"instagram"} /-->
                        </ul>
                        <!-- /wp:social-links -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->
        </div>
        <!-- /wp:columns -->

        <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"margin":{"top":"var:preset|spacing|60"}},"border":{"radius":"1.5rem"}},"backgroundColor":"primary","layout":{"type":"constrained","contentSize":"800px"}} -->
        <div class="wp-block-group has-primary-background-color has-background" style="border-radius:1.5rem;margin-top:var(--wp--preset--spacing--60);padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
            <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained"}} -->
            <div class="wp-block-group">
                <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"white","fontSize":"x-large"} -->
                <h3 class="wp-block-heading has-text-align-center has-white-color has-text-color has-x-large-font-size" style="font-weight:700;line-height:1.2"><?php esc_html_e( 'Want to Join Our Team?', 'digiflash' ); ?></h3>
                <!-- /wp:heading -->

                <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"background"} -->
                <p class="has-text-align-center has-background-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'We\'re always looking for talented individuals who share our passion for creating exceptional digital experiences.', 'digiflash' ); ?></p>
                <!-- /wp:paragraph -->

                <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
                <div class="wp-block-buttons" style="margin-top:var(--wp--preset--spacing--50)">
                    <!-- wp:button {"backgroundColor":"white","textColor":"primary","style":{"border":{"radius":"50px"},"spacing":{"padding":{"top":"1rem","bottom":"1rem","left":"2.5rem","right":"2.5rem"}},"typography":{"fontWeight":"600"}}} -->
                    <div class="wp-block-button">
                        <a class="wp-block-button__link has-primary-color has-white-background-color has-text-color has-background wp-element-button" style="border-radius:50px;padding-top:1rem;padding-right:2.5rem;padding-bottom:1rem;padding-left:2.5rem;font-weight:600"><?php esc_html_e( 'View Open Positions', 'digiflash' ); ?></a>
                    </div>
                    <!-- /wp:button -->
                </div>
                <!-- /wp:buttons -->
            </div>
            <!-- /wp:group -->
        </div>
        <!-- /wp:group -->
    </div>
    <!-- /wp:group -->
</div>
<!-- /wp:group -->