<?php
/**
 * Title: Posts with margin notes
 * Slug: quirenote/posts-margin-notes
 * Categories: quirenote-posts, query
 * Block Types: core/query
 * Description: Each post as a title, with its excerpt set beside it like a note in the margin.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":21,"query":{"perPage":5,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-posts-margin"} -->
<div class="wp-block-query alignwide qn-posts-margin"><!-- wp:post-template -->
<!-- wp:group {"className":"qn-margin-row","layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group qn-margin-row"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:post-date {"format":"M Y"} /-->

<!-- wp:post-title {"isLink":true,"fontSize":"x-large"} /--></div>
<!-- /wp:group -->

<!-- wp:post-excerpt {"excerptLength":28,"className":"is-style-qn-aside"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'No posts yet.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
