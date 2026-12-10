<?php
/**
 * Title: Essay with asides
 * Slug: quirenote/essay-with-asides
 * Categories: quirenote, text
 * Block Types: core/post-content
 * Post Types: post, page
 * Description: Paragraphs with asides that sit in the margin on wide screens.
 *
 * @package Quirenote
 */

?>
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Start with the argument. Write it plainly, the way you would say it to a friend across a table, and let the side thoughts wait.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-qn-aside"} -->
<p class="is-style-qn-aside"><?php esc_html_e( 'This is an aside. On wide screens it moves into the margin, next to the paragraph it follows. On phones it stays in the text.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Then let the side thoughts in, one at a time, close to the sentence that caused them. A reader can follow the main line without stopping, or wander off into the margin and come back.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph -->
<p><?php esc_html_e( 'A margin is where a text admits it is still thinking.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></blockquote>
<!-- /wp:quote -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'End where you began, but a little further along.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
