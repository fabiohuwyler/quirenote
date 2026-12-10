<?php
/**
 * Title: Footer
 * Slug: quirenote/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"className":"qn-footer is-style-section-soft","layout":{"type":"constrained","contentSize":"72rem"}} -->
<div class="wp-block-group qn-footer is-style-section-soft"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"top"}} -->
<div class="wp-block-group"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:site-title {"level":0} /-->

<!-- wp:site-tagline /--></div>
<!-- /wp:group -->

<!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex","orientation":"vertical"}} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"className":"qn-credit"} -->
<p class="qn-credit"><?php /* translators: %s: WordPress, linked to wordpress.org. */ printf( esc_html__( 'Made with %s', 'quirenote' ), '<a href="' . esc_url( __( 'https://wordpress.org', 'quirenote' ) ) . '">WordPress</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
