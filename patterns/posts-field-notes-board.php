<?php
/**
 * Title: Field notes board
 * Slug: quirenote/posts-field-notes-board
 * Categories: quirenote-posts, query
 * Keywords: aside, status, short posts, sticky notes, pinboard
 * Block Types: core/query
 * Description: Short posts (Aside and Status formats) as small tilted sticky notes in a grid.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":92,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"format":["aside","status"]},"align":"wide","className":"qn-field-notes-board"} -->
<div class="wp-block-query alignwide qn-field-notes-board"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<!-- wp:group {"className":"is-style-qn-sticky","layout":{"type":"default"}} -->
<div class="wp-block-group is-style-qn-sticky"><!-- wp:post-date {"isLink":true} /-->

<!-- wp:post-content /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'No field notes yet. Write a short post and choose the Aside or Status format in the post settings.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
