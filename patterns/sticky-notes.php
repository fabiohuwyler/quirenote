<?php
/**
 * Title: Sticky notes
 * Slug: quirenote/sticky-notes
 * Categories: quirenote, text
 * Keywords: note, ideas, board, quick
 * Description: Three small tilted notes in a row, for ideas, reminders or loose thoughts.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"},"blockGap":"var:preset|spacing|40"}},"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group alignwide" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)"><!-- wp:group {"className":"is-style-qn-sticky","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-qn-sticky"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Try next', 'quirenote' ); ?></strong><br><?php esc_html_e( 'A smaller version that works offline.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-qn-sticky","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-qn-sticky"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Question', 'quirenote' ); ?></strong><br><?php esc_html_e( 'Who would use this every day, and why?', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-qn-sticky","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-qn-sticky"><!-- wp:paragraph -->
<p><strong><?php esc_html_e( 'Remember', 'quirenote' ); ?></strong><br><?php esc_html_e( 'Done is a good start. Write down what you learned.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
