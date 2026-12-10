<?php
/**
 * Title: Posts as a table of contents
 * Slug: quirenote/posts-contents
 * Categories: quirenote-posts, query
 * Block Types: core/query
 * Description: A compact list of titles joined to their dates by a dotted line, like the contents page of a book.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":22,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"qn-posts-contents"} -->
<div class="wp-block-query qn-posts-contents"><!-- wp:heading {"level":2,"className":"qn-kicker"} -->
<h2 class="wp-block-heading qn-kicker"><?php esc_html_e( 'Contents', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:post-template -->
<!-- wp:group {"className":"qn-contents-row","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group qn-contents-row"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /-->

<!-- wp:post-date {"format":"Y"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
