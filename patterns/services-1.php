<?php
/**
 * Title: Modern Service Grid
 * Slug: digiflash/services-1 
 * Categories: services
 * Keywords: services, grid, modern, professional, business
 * Description: A modern three-column service grid with icons and detailed descriptions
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
                    <p style="margin-top:0;margin-bottom:0"><?php esc_html_e( 'Our Services', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:group -->

            <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"dark","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.2"><?php
			/* translators: %1$s and %2$s: opening and closing tag of the highlighted words. */
			printf( esc_html__( 'Solutions Tailored for Your %1$sSuccess%2$s', 'digiflash' ), '<span style="background: var(--wp--preset--gradient--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">', '</span>' );
			?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7","fontWeight":"400"}},"textColor":"text-muted","fontSize":"large"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-large-font-size" style="line-height:1.7;font-weight:400"><?php esc_html_e( 'From concept to execution, we provide comprehensive services designed to help your business thrive in the digital landscape.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"service-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group service-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M185.9 112.3c-6.5 3.2-12.8 6.8-18.8 10.9-8.2 5.5-18.5 6.9-28 3.8L67.4 103.2 29.5 168.8 86 219.1c7.4 6.6 11.3 16.2 10.7 26.1-.5 7.2-.5 14.6 0 21.8 .7 9.9-3.3 19.5-10.7 26.1l-56.5 50.2 37.9 65.7 71.7-23.8c9.4-3.1 19.7-1.7 28 3.8 6 4 12.3 7.7 18.8 10.9 8.9 4.4 15.2 12.6 17.2 22.3l15.2 74 75.8 0 15.2-74c2-9.7 8.4-17.9 17.2-22.3 6.5-3.2 12.8-6.8 18.8-10.9 8.2-5.5 18.5-6.9 28-3.8l71.7 23.8 37.9-65.7-56.5-50.2c-7.4-6.6-11.3-16.2-10.7-26.1 .2-3.6 .4-7.2 .4-10.9s-.1-7.3-.4-10.9c-.7-9.9 3.3-19.5 10.7-26.1l56.5-50.2-37.9-65.7-71.7 23.8c-9.4 3.1-19.7 1.7-28-3.8-6-4-12.3-7.7-18.8-10.9-8.9-4.4-15.2-12.6-17.2-22.3l-15.2-74-75.8 0-15.2 74c-2 9.7-8.4 17.9-17.2 22.3zM325.6 9.5l15.2 74c7.8 3.8 15.4 8.2 22.6 13.1l71.7-23.8c14.4-4.8 30.2 1.2 37.8 14.4l37.9 65.7c7.6 13.2 4.9 29.8-6.5 39.9L447.9 243c.6 8.6 .6 17.5 0 26l56.5 50.2c11.4 10.1 14 26.8 6.5 39.9l-37.9 65.7c-7.6 13.2-23.4 19.2-37.8 14.4l-71.7-23.8c-7.2 4.8-14.7 9.2-22.6 13.1l-15.2 74c-3.1 14.9-16.2 25.5-31.3 25.5l-75.8 0c-15.2 0-28.3-10.7-31.3-25.5l-15.2-74c-7.8-3.8-15.4-8.2-22.6-13.1L77.5 439.2C63.1 444 47.3 438 39.7 424.8L1.8 359.2c-7.6-13.1-4.9-29.8 6.5-39.9L64.7 269c-.6-8.6-.6-17.5 0-26L8.2 192.8c-11.4-10.1-14-26.8-6.5-39.9L39.7 87.2C47.3 74 63.1 68 77.5 72.8l71.7 23.8c7.2-4.8 14.7-9.2 22.6-13.1l15.2-74C190.1-5.3 203.2-16 218.4-16l75.8 0c15.2 0 28.3 10.7 31.3 25.5zM288.1 162.6l-32 192c-1.5 8.7-9.7 14.6-18.4 13.2s-14.6-9.7-13.2-18.4l32-192c1.5-8.7 9.7-14.6 18.4-13.2s14.6 9.7 13.2 18.4zM187.6 227.3l-28.7 28.7 28.7 28.7c6.2 6.2 6.2 16.4 0 22.6s-16.4 6.2-22.6 0l-40-40c-6.2-6.2-6.2-16.4 0-22.6l40-40c6.2-6.2 16.4-6.2 22.6 0s6.2 16.4 0 22.6zm160-22.6l40 40c6.2 6.2 6.2 16.4 0 22.6l-40 40c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6L353.7 256 325 227.3c-6.2-6.2-6.2-16.4 0-22.6s16.4-6.2 22.6 0z"/></svg>
                        <!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Web Development', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Custom websites and web applications built with modern technologies. Responsive, fast, and scalable solutions for your business needs.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ Custom Design', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ Mobile Responsive', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ SEO Optimized', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"service-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group service-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M506.8 59.8c6.5-5.9 7-16.1 1.1-22.6s-16.1-7-22.6-1.1L320.5 185.9 203.3 68.7c-5.6-5.6-14.4-6.3-20.7-1.6l-176 128c-7.1 5.2-8.7 15.2-3.5 22.4s15.2 8.7 22.4 3.5L190.4 101 308.7 219.3c6 6 15.8 6.3 22.1 .5l176-160zM208 240c0-8.8-7.2-16-16-16s-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224zm256 0c0-8.8-7.2-16-16-16s-16 7.2-16 16l0 224c0 8.8 7.2 16 16 16s16-7.2 16-16l0-224zM336 304c0-8.8-7.2-16-16-16s-16 7.2-16 16l0 160c0 8.8 7.2 16 16 16s16-7.2 16-16l0-160zM80 336c0-8.8-7.2-16-16-16s-16 7.2-16 16l0 128c0 8.8 7.2 16 16 16s16-7.2 16-16l0-128z"/></svg>
						<!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Digital Marketing', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Strategic digital marketing campaigns that drive engagement and conversions. From social media to PPC, we cover all channels.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ Social Media Strategy', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ PPC Advertising', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ Analytics & Reporting', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->
                    </div>
                    <!-- /wp:group -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"light","className":"service-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group service-card has-light-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M243.6 37.3c8-3.4 17-3.4 25 0l176.7 75c11.3 4.8 18.9 15.5 18.8 27.6-.5 94-39.4 259.8-195.5 334.5-7.9 3.8-17.2 3.8-25.1 0-156.1-74.7-195-240.4-195.4-334.5-.1-12.1 7.5-22.8 18.8-27.6l176.7-75zM281.1 7.8c-16-6.8-34-6.8-50 0L54.3 82.8c-22 9.3-38.4 31-38.3 57.2 .5 99.2 41.3 280.7 213.6 363.2 16.7 8 36.1 8 52.8 0 172.4-82.5 213.2-264 213.6-363.2 .1-26.2-16.3-47.9-38.3-57.2L281.1 7.8zM256 184a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm56 24c0-30.9-25.1-56-56-56s-56 25.1-56 56c0 25.4 16.9 46.8 40 53.7l0 74.3c0 8.8 7.2 16 16 16s16-7.2 16-16l0-74.3c23.1-6.9 40-28.3 40-53.7z"/></svg>
						<!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Security & Maintenance', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Comprehensive security monitoring and maintenance services to keep your website secure, updated, and performing at its best.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->

                    <!-- wp:separator {"style":{"spacing":{"margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"backgroundColor":"accent-light","className":"is-style-wide"} -->
                    <hr class="wp-block-separator has-text-color has-accent-light-color has-alpha-channel-opacity has-accent-light-background-color has-background is-style-wide" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40)" />
                    <!-- /wp:separator -->

                    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|30"}},"layout":{"type":"constrained"}} -->
                    <div class="wp-block-group">
                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ 24/7 Monitoring', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ Regular Backups', 'digiflash' ); ?></p>
                        <!-- /wp:paragraph -->

                        <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"0.875rem"}},"textColor":"primary"} -->
                        <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:0.875rem"><?php esc_html_e( '✓ Performance Optimization', 'digiflash' ); ?></p>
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