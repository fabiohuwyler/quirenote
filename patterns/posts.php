<?php
/**
 * Title: Post list
 * Slug: quirenote/posts
 * Categories: query
 * Inserter: no
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":1,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"qn-post-list","layout":{"type":"constrained"}} -->
<div class="wp-block-query qn-post-list"><!-- wp:post-template -->
<!-- wp:group {"className":"qn-post-row","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"top"}} -->
<div class="wp-block-group qn-post-row"><!-- wp:post-date {"format":"Y-m-d"} /-->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"medium"} /--></div>
<!-- /wp:group -->

<!-- wp:post-excerpt {"excerptLength":24} /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous {"label":"<?php echo esc_attr__( 'Newer', 'quirenote' ); ?>"} /-->

<!-- wp:query-pagination-next {"label":"<?php echo esc_attr__( 'Older', 'quirenote' ); ?>"} /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing here yet. The page is blank, and waiting.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
