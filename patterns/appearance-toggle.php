<?php
/**
 * Title: Appearance toggle
 * Slug: quirenote/appearance-toggle
 * Categories: quirenote, header
 * Keywords: dark mode, light, theme switcher, color mode
 * Description: Lets visitors choose light, dark or their device's setting. The three paragraphs are the button labels that screen readers announce. Hidden when Dark mode is set to always light or always dark.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"className":"qn-appearance-toggle","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group qn-appearance-toggle"><!-- wp:paragraph -->
<p><?php esc_html_e( 'Light', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Dark', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Automatic', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
