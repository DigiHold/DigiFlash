<?php
/**
 * Title: Features Grid with Icons
 * Slug: digiflash/features-1
 * Categories: features
 * Keywords: features, grid, icons, services, benefits
 * Description: A clean three-column features grid with icons, perfect for showcasing key benefits or services
 */
?>

<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|80","bottom":"var:preset|spacing|80","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"light","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-light-background-color has-background" style="padding-top:var(--wp--preset--spacing--80);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--80);padding-left:var(--wp--preset--spacing--50)">
    <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|60"}},"layout":{"type":"constrained","contentSize":"1200px"}} -->
    <div class="wp-block-group">
        <!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"constrained","contentSize":"700px"}} -->
        <div class="wp-block-group">
            <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","textTransform":"uppercase","letterSpacing":"0.1em"}},"textColor":"primary","fontSize":"small"} -->
            <p class="has-text-align-center has-primary-color has-text-color has-small-font-size" style="font-weight:600;text-transform:uppercase;letter-spacing:0.1em"><?php esc_html_e( 'Why Choose DigiFlash', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->

            <!-- wp:heading {"textAlign":"center","level":2,"style":{"typography":{"fontWeight":"700","lineHeight":"1.2"}},"textColor":"dark","fontSize":"xx-large"} -->
            <h2 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-xx-large-font-size" style="font-weight:700;line-height:1.2"><?php esc_html_e( 'Powerful Features for Modern Websites', 'digiflash' ); ?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted","fontSize":"large"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-large-font-size" style="line-height:1.6"><?php esc_html_e( 'Everything you need to create stunning, professional websites that engage your visitors and grow your business.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1rem"}},"backgroundColor":"white","className":"feature-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group feature-card has-white-background-color has-background" style="border-radius:1rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M256 480a224 224 0 1 0 0-448 224 224 0 1 0 0 448zM256 0a256 256 0 1 1 0 512 256 256 0 1 1 0-512zm24 96a24 24 0 1 1 -48 0 24 24 0 1 1 48 0zM224 352a32 32 0 1 0 64 0 32 32 0 1 0 -64 0zm-32 0c0-35.3 28.7-64 64-64 17.5 0 33.4 7 44.9 18.4l106.9-64.1c7.6-4.5 17.4-2.1 22 5.5s2.1 17.4-5.5 22L317.4 333.8c1.7 5.8 2.6 11.9 2.6 18.2 0 35.3-28.7 64-64 64s-64-28.7-64-64zM392 144a24 24 0 1 1 -48 0 24 24 0 1 1 48 0zM96 232a24 24 0 1 1 0 48 24 24 0 1 1 0-48zm72-88a24 24 0 1 1 -48 0 24 24 0 1 1 48 0z"></path></svg>
						<!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:600"><?php esc_html_e( 'Lightning Fast', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Optimized for speed with clean code and minimal resource usage. Your site will load instantly, keeping visitors engaged.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1rem"}},"backgroundColor":"white","className":"feature-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group feature-card has-white-background-color has-background" style="border-radius:1rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M480 258.3c-.1 14.1-13.8 29.7-38.1 29.7L344 288c-44.2 0-80 35.8-80 80 0 5.6 .6 11.2 1.7 16.6 2.9 13.8 8.9 27.3 13.2 37 .8 1.7 1.5 3.3 2.1 4.8 5 11.6 6.9 18.2 6.9 23.5 0 19.2-12.3 29.6-22.7 30-3.1 .1-6.2 .2-9.3 .2-123.7 0-224-100.3-224-224S132.3 32 256 32 480 132.3 480 256c0 .8 0 1.6 0 2.3zm32 .3c0-.9 0-1.8 0-2.7 0-141.4-114.6-256-256-256S0 114.6 0 256 114.6 512 256 512c3.5 0 7.1-.1 10.6-.2 31.8-1.3 53.4-30.1 53.4-62 0-14.5-6.1-28.3-12.1-42-4.3-9.8-8.7-19.7-10.8-29.9-.7-3.2-1-6.5-1-9.9 0-26.5 21.5-48 48-48l97.9 0c36.5 0 69.7-24.8 70.1-61.3zM152 256a24 24 0 1 0 -48 0 24 24 0 1 0 48 0zm8-72a24 24 0 1 0 0-48 24 24 0 1 0 0 48zm120-56a24 24 0 1 0 -48 0 24 24 0 1 0 48 0zm72 56a24 24 0 1 0 0-48 24 24 0 1 0 0 48z"/></svg>
						<!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:600"><?php esc_html_e( 'Full Site Editing', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Complete control over every aspect of your site. Customize headers, footers, and templates with the powerful block editor.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1rem"}},"backgroundColor":"white","className":"feature-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group feature-card has-white-background-color has-background" style="border-radius:1rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M320 480c15.5 0 39.4-15 61.5-59.9 19-38.6 32.1-91.3 34.2-148.1l-95.7 0 0-32 95.7 0C413.6 183.2 400.5 130.5 381.5 91.9 359.4 47 335.5 32 320 32s-39.4 15-61.5 59.9c-18.6 37.7-31.5 88.8-34 144l-122.6 36.1-5.3 0 .1 1.5-31.3 9.2C64.5 273.9 64 265 64 256 64 114.6 178.6 0 320 0S576 114.6 576 256 461.4 512 320 512c-22.8 0-45-3-66-8.6l17.7-60.2c18 27.1 35.9 36.7 48.3 36.7zM200.6 344.8l-.3-1.6 .9-.3-.6 1.9zM389.2 469.1c85-27.6 147.7-104.6 154.2-197.1l-95.7 0c-2.7 79.3-25.5 152.9-58.5 197.1zM447.7 240l95.7 0c-6.5-92.5-69.2-169.5-154.2-197.1 33 44.2 55.8 117.8 58.5 197.1zM250.8 42.9C165.8 70.5 103.1 147.5 96.6 240l95.7 0c2.7-79.3 25.5-152.9 58.5-197.1zM87.1 359.8L137.5 385c9.3 4.6 16.8 12.2 21.5 21.5l25.2 50.5 40.5-137.7-137.7 40.5zm156.8-79.5c12.1-3.6 23.4 7.7 19.9 19.9L203.5 505c-4.1 13.9-23.2 15.6-29.7 2.6l-38.3-76.5-92.2 92.2c-6.2 6.2-16.4 6.2-22.6 0s-6.2-16.4 0-22.6l92.2-92.2-76.5-38.3c-13-6.5-11.3-25.6 2.6-29.7l204.8-60.2z"/></svg>
						<!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:600"><?php esc_html_e( 'SEO Optimized', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Built with search engines in mind. Clean markup, fast loading times, and semantic structure help you rank higher.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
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
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1rem"}},"backgroundColor":"white","className":"feature-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group feature-card has-white-background-color has-background" style="border-radius:1rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M523.8 340.7c-5.5-5.5-13.9-6.2-20.1-2.1l-2.5 2.1-48 48-2.1 2.5c-4.1 6.2-3.4 14.7 2.1 20.1s13.9 6.2 20.1 2.1l2.5-2.1 20.7-20.7 0 25.4c0 44.2-35.8 80-80 80-22.6 0-42.9-9.4-57.5-24.5l-22.7 22.7c20.3 20.9 48.7 33.8 80.2 33.8 61.9 0 112-50.1 112-112l0-25.4 20.7 20.7c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6l-48-48zM392.9 14.3c-25.1-20.5-62.2-19-85.7 4.4l-256 256-4.4 4.8c-20.5 25.1-19 62.2 4.4 85.7l128 128 4.6 4.1c21.9 18.1 53 19.4 76.3 3.9l4.8-3.6 4.8-4.4 256-256c23.4-23.4 24.9-60.5 4.4-85.7l-4.4-4.8-128-128-4.8-4.4zm-63 27c11.6-11.6 30.1-12.4 42.6-2.4l3.1 2.8 127.6 127.6c12.5 12.5 12.5 32.8 0 45.2l-255.2 255.3-3.6 3.3c-12.5 9.9-30.8 9-42.4-2.5l-128-128-2.1-2.3c-9.6-11.6-9.7-28.4-.5-40.1l3.3-3.6 255.2-255.3zM169.3 322.6c-6.2-4.1-14.7-3.4-20.1 2.1s-6.2 13.9-2.1 20.1l2.1 2.5 48 48c6.2 6.2 16.4 6.2 22.6 0s6.2-16.4 0-22.6l-48-48-2.5-2.1zM160.5-16c-61.9 0-112 50.1-112 112l0 25.4-20.7-20.7c-6.2-6.2-16.4-6.2-22.6 0s-6.2 16.4 0 22.6l48 48c5.5 5.5 13.9 6.2 20.1 2.1l2.5-2.1 48-48 2.1-2.5c4.1-6.2 3.4-14.7-2.1-20.1s-13.9-6.2-20.1-2.1l-2.5 2.1-20.7 20.7 0-25.4c0-44.2 35.8-80 80-80 22.6 0 42.9 9.4 57.5 24.5l22.7-22.7C220.3-3 191.9-16 160.5-16z"/></svg>
						<!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:600"><?php esc_html_e( 'Responsive Design', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Perfect on every device. Mobile-first approach ensures your content looks amazing on phones, tablets, and desktops.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1rem"}},"backgroundColor":"white","className":"feature-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group feature-card has-white-background-color has-background" style="border-radius:1rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M144.2 32l224 0c9 0 15.4 7.3 15.1 15-6.2 163.9-44.9 239.2-76.1 273.5-15.5 17.1-29.9 24.8-39.3 28.3-4.8 1.8-8.5 2.6-10.6 3-.5 .1-.9 .1-1.2 .2-.3 0-.7-.1-1.2-.2-2.1-.3-5.8-1.1-10.6-3-9.4-3.5-23.8-11.3-39.3-28.3-31.2-34.2-69.8-109.6-76.1-273.5-.3-7.8 6.2-15 15.1-15zm224-32l-224 0c-26.5 0-48.1 21.8-47.1 48.2 .2 5.3 .4 10.6 .7 15.8L48.2 64c-26.1 0-49.1 21.5-46.5 49.5 6.1 65.8 30.3 111.5 62.1 142.9 28.9 28.6 63.3 44.3 93.6 53 29.9 49.4 63.5 66.1 82.9 71.8l0 98.9-96 0c-8.8 0-16 7.2-16 16s7.2 16 16 16l224 0c8.8 0 16-7.2 16-16s-7.2-16-16-16l-96 0 0-98.9c19.8-5.8 54.5-23.1 85-75.3 31-9.8 64.7-26.4 92.9-54.7 31-31.1 54.4-75.4 60.6-137.6 2.8-28.1-20.3-49.6-46.4-49.6l-49.6 0c.3-5.2 .5-10.4 .7-15.8 1-26.5-20.6-48.2-47.1-48.2zm44.2 96l51.8 0c9.3 0 15.3 7.3 14.5 14.4-5.5 55.2-25.8 92.5-51.4 118.1-15.1 15.1-32.3 26.5-49.9 35 16-40.6 28.9-94.9 35-167.5zM136.7 267.8c-17.6-8-35-19-50.5-34.2-26-25.6-47.2-64.2-52.7-123.1-.7-7.2 5.4-14.5 14.6-14.5L100 96c6.3 75.2 20 130.8 36.7 171.8z"/></svg>
						<!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:600"><?php esc_html_e( 'Easy to Use', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'No coding required. Intuitive drag-and-drop interface makes building professional websites accessible to everyone.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1rem"}},"backgroundColor":"white","className":"feature-card","layout":{"type":"constrained"}} -->
                <div class="wp-block-group feature-card has-white-background-color has-background" style="border-radius:1rem;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem;">
                        <!-- wp:html -->
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="80" height="80" fill="var(--wp--preset--color--primary)"><path d="M320 0c-17.7 0-32 14.3-32 32l0 24c0 17.7 14.3 32 32 32l16 0c8.8 0 16 7.2 16 16s-7.2 16-16 16l-16 0c-17.7 0-32 14.3-32 32l0 24c0 17.7 14.3 32 32 32l32 0c0 26.5 21.5 48 48 48s48-21.5 48-48l32 0c17.7 0 32-14.3 32-32l0-112c0-35.3-28.7-64-64-64L320 0zm0 32l128 0c17.7 0 32 14.3 32 32l0 112-48 0c-8.8 0-16 7.2-16 16l0 16c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-16c0-8.8-7.2-16-16-16l-48 0 0-24 16 0c26.5 0 48-21.5 48-48s-21.5-48-48-48l-16 0 0-24zM64 64C28.7 64 0 92.7 0 128L0 448c0 35.3 28.7 64 64 64l320 0c35.3 0 64-28.7 64-64l0-144c0-17.7-14.3-32-32-32l-48 0c-17.7 0-32 14.3-32 32l0 16c0 8.8-7.2 16-16 16s-16-7.2-16-16l0-16c0-17.7-14.3-32-32-32l-32 0 0-176c0-17.7-14.3-32-32-32L64 64zM208 96l0 176-32 0 0-16c0-26.5-21.5-48-48-48s-48 21.5-48 48l0 16-48 0 0-144c0-17.7 14.3-32 32-32l144 0zM80 304c17.7 0 32-14.3 32-32l0-16c0-8.8 7.2-16 16-16s16 7.2 16 16l0 16c0 17.7 14.3 32 32 32l32 0 0 32-16 0c-26.5 0-48 21.5-48 48s21.5 48 48 48l16 0 0 48-144 0c-17.7 0-32-14.3-32-32l0-144 48 0zM240 432c0-17.7-14.3-32-32-32l-16 0c-8.8 0-16-7.2-16-16s7.2-16 16-16l16 0c17.7 0 32-14.3 32-32l0-32 32 0 0 16c0 26.5 21.5 48 48 48s48-21.5 48-48l0-16 48 0 0 144c0 17.7-14.3 32-32 32l-144 0 0-48z"/></svg>
						<!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"600"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:600"><?php esc_html_e( 'Block Patterns', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.6"}},"textColor":"text-muted"} -->
                    <p class="has-text-align-center has-text-muted-color has-text-color" style="line-height:1.6"><?php esc_html_e( 'Pre-designed page sections ready to use. Mix and match patterns to create unique layouts in minutes, not hours.', 'digiflash' ); ?></p>
                    <!-- /wp:paragraph -->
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