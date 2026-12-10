<?php
/**
 * Title: Pinboard
 * Slug: quirenote/work-pinboard
 * Categories: quirenote-work, portfolio, query
 * Block Types: core/query
 * Description: Projects pinned to a board as tilted, taped snapshots. For experiments and side projects.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"is-style-soft-dots qn-pinboard-board","layout":{"type":"constrained","contentSize":"72rem"}} -->
<div class="wp-block-group alignwide is-style-soft-dots qn-pinboard-board"><!-- wp:query {"queryId":44,"query":{"perPage":6,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"qn-work-pinboard"} -->
<div class="wp-block-query qn-work-pinboard"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"14rem"}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","className":"is-style-qn-polaroid"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"qn-pin-title"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to show yet. Add a project with a featured image and it appears here.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
