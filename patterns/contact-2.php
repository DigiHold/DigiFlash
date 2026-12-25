<?php
/**
 * Title: Contact Information Boxes
 * Slug: digiflash/contact-2
 * Categories: contact
 * Keywords: contact, information, boxes, email, phone, address
 * Description: A clean contact section with three information boxes displaying email, phone, and address details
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
			printf( esc_html__( 'We\'re Here to %1$sHelp You%2$s', 'digiflash' ), '<span style="background: var(--wp--preset--gradient--primary-gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">', '</span>' );
			?></h2>
            <!-- /wp:heading -->

            <!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1.7","fontWeight":"400"}},"textColor":"text-muted","fontSize":"large"} -->
            <p class="has-text-align-center has-text-muted-color has-text-color has-large-font-size" style="line-height:1.7;font-weight:400"><?php esc_html_e( 'Have questions or need assistance? Reach out to us and our team will get back to you as soon as possible.', 'digiflash' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:group -->

        <!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
        <div class="wp-block-columns">
            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-background-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem">
                        <!-- wp:html -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 576 512" width="64" height="64" fill="var(--wp--preset--color--primary)"><path opacity=".4" d="M48 144c0 26.6 9.1 51.5 25.3 72.4L89 236.7c-5.9 17.8-10.3 30.9-13.1 39.4 27.4-9.1 44.4-14.8 51-17l15.1 5c15.5 5.1 32.3 7.9 50 7.9 83.5 0 144-61.2 144-128S275.6 16 192 16 48 77.2 48 144zM243.3 362.8c13.6 55.5 68.6 101.2 140.7 101.2 17.7 0 34.5-2.8 50-7.9l15.1-5c6.6 2.2 23.6 7.9 51 17-2.8-8.5-7.2-21.7-13.1-39.4l15.7-20.3c16.2-20.9 25.3-45.8 25.3-72.4 0-56.5-43.3-109-107.2-123.9-26.1 76.8-95 133.7-177.6 150.7z"/><path d="M80.9 261l8.1-24.3-15.7-20.3C57.1 195.5 48 170.6 48 144 48 77.2 108.5 16 192 16s144 61.2 144 128-60.5 128-144 128c-17.7 0-34.5-2.8-50-7.9l-15.1-5c-6.6 2.2-23.6 7.9-51 17l5-15.1zM0 352c35.8-11.9 78.1-26 127-42.3 20.3 6.7 42.2 10.3 65 10.3 106 0 192-78.8 192-176S298-32 192-32 0 46.8 0 144C0 181.9 13.1 217.1 35.4 245.8 24.9 277.4 13.1 312.8 0 352zM384 512c22.8 0 44.7-3.6 65-10.3 48.9 16.3 91.3 30.4 127 42.3-13.1-39.2-24.9-74.6-35.4-106.2 22.3-28.7 35.4-63.9 35.4-101.8 0-82.4-61.7-151.5-145-170.7-1.6 16.3-5.1 31.9-10.1 46.9 63.9 14.8 107.2 67.3 107.2 123.9 0 26.6-9.1 51.5-25.3 72.4L487 428.7c5.9 17.8 10.3 30.9 13.1 39.4-27.4-9.1-44.4-14.8-51-17l-15.1 5c-15.5 5.1-32.3 7.9-50 7.9-72.2 0-127.1-45.7-140.7-101.2-15.6 3.2-31.7 5-48.1 5.2 16.4 81.9 94.7 144 188.8 144z"/></svg>
                        <!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Email Us', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"1.125rem"}},"textColor":"primary"} -->
                    <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:1.125rem"><a href="mailto:hello@example.com" style="text-decoration:none;color:inherit;"><?php esc_html_e( 'hello@example.com', 'digiflash' ); ?></a></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-background-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem">
                        <!-- wp:html -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="64" height="64" fill="var(--wp--preset--color--primary)"><path opacity=".4" d="M80 366.5l0 65.5 352 0 0-65.5-105.7-158.5-140.6 0-105.7 158.5zM320 320a64 64 0 1 1 -128 0 64 64 0 1 1 128 0z"/><path d="M0 224l0-96s96-96 256-96 256 96 256 96l0 96-59.6 0-32-48 43.6 0 0-25.9c-9.8-7.6-24.2-17.7-43-27.9-38.7-21.1-94.8-42.1-165-42.1S129.7 101 91 122.1c-18.7 10.2-33.2 20.4-43 27.9l0 25.9 43.6 0-32 48-59.6 0zm478.2-61.9l0 0 0 0zM80 480l-48 0 0-128 128-192 32 0 0-40 40 0 0 40 48 0 0-40 40 0 0 40 32 0 128 192 0 128-400 0zm352-48l0-65.5-105.7-158.5-140.6 0-105.7 158.5 0 65.5 352 0zM192 320a64 64 0 1 1 128 0 64 64 0 1 1 -128 0z"/></svg>
                        <!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Call Us', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"1.125rem"}},"textColor":"primary"} -->
                    <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:1.125rem"><a href="tel:+1234567890" style="text-decoration:none;color:inherit;"><?php esc_html_e( '+1 (234) 567-8900', 'digiflash' ); ?></a></p>
                    <!-- /wp:paragraph -->
                </div>
                <!-- /wp:group -->
            </div>
            <!-- /wp:column -->

            <!-- wp:column -->
            <div class="wp-block-column">
                <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"},"blockGap":"var:preset|spacing|40"},"border":{"radius":"1.5rem"}},"backgroundColor":"background","layout":{"type":"constrained"}} -->
                <div class="wp-block-group has-background-background-color has-background" style="border-radius:1.5rem;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">
                    <!-- wp:group {"style":{"spacing":{"padding":{"bottom":"1rem"}}},"layout":{"type":"flex","justifyContent":"center","verticalAlignment":"center"}} -->
                    <div class="wp-block-group" style="padding-bottom:1rem">
                        <!-- wp:html -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 384 512" width="64" height="64" fill="var(--wp--preset--color--primary)"><path opacity=".4" d="M48 188.6C48 111.7 111.7 48 192 48s144 63.7 144 140.6c0 28.1-9.1 61-25.6 96.5-16.3 35.1-38.4 70.1-61.3 101.5-20.3 28-40.8 52.5-57.2 71.1-16.4-18.6-36.8-43.1-57.2-71.1-22.9-31.4-45-66.4-61.3-101.5-16.4-35.5-25.6-68.4-25.6-96.5zm64 3.4a80 80 0 1 0 160 0 80 80 0 1 0 -160 0z"/><path d="M48 188.6c0 28.1 9.1 61 25.6 96.5 16.3 35.1 38.4 70.1 61.3 101.5 20.3 28 40.8 52.5 57.2 71.1 16.4-18.6 36.8-43.1 57.2-71.1 22.9-31.4 45-66.4 61.3-101.5 16.4-35.5 25.6-68.4 25.6-96.5 0-76.8-63.7-140.6-144-140.6S48 111.7 48 188.6zm336 0c0 111.2-104.3 242.8-159.1 304.4-10.2 11.5-18.7 20.5-24.5 26.5-5.3 5.5-8.4 8.5-8.4 8.5s-3-3-8.4-8.5C177.8 513.5 169.3 504.4 159.1 493 104.3 431.4 0 299.8 0 188.6 0 84.4 86 0 192 0S384 84.4 384 188.6zM224 192a32 32 0 1 0 -64 0 32 32 0 1 0 64 0zm-112 0a80 80 0 1 1 160 0 80 80 0 1 1 -160 0z"/></svg>
                        <!-- /wp:html -->
                    </div>
                    <!-- /wp:group -->

                    <!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"fontWeight":"700"}},"textColor":"dark","fontSize":"x-large"} -->
                    <h3 class="wp-block-heading has-text-align-center has-dark-color has-text-color has-x-large-font-size" style="font-weight:700"><?php esc_html_e( 'Visit Us', 'digiflash' ); ?></h3>
                    <!-- /wp:heading -->

                    <!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600","fontSize":"1.125rem"}},"textColor":"primary"} -->
                    <p class="has-text-align-center has-primary-color has-text-color" style="font-weight:600;font-size:1.125rem"><?php esc_html_e( '123 Business Street, NY 10001', 'digiflash' ); ?></p>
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