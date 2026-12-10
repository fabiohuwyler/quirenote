<?php
/**
 * Title: Newsletter call to action
 * Slug: quirenote/call-to-action
 * Categories: quirenote, call-to-action
 * Description: A dark panel with a dotted background and a button.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"qn-panel is-style-section-ink","layout":{"type":"constrained","contentSize":"36rem"}} -->
<div class="wp-block-group alignwide qn-panel is-style-section-ink"><!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center"><?php esc_html_e( 'Letters, once a month', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center"><?php esc_html_e( 'New essays and the notes that did not fit anywhere else. No more, no less.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Subscribe', 'quirenote' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
