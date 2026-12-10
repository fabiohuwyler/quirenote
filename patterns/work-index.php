<?php
/**
 * Title: Work index
 * Slug: quirenote/work-index
 * Categories: quirenote-work, portfolio, query
 * Block Types: core/query
 * Description: A compact list of projects: year, title, category and a small preview of the featured image.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":43,"query":{"perPage":12,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-work-index"} -->
<div class="wp-block-query alignwide qn-work-index"><!-- wp:post-template -->
<!-- wp:group {"className":"qn-index-row","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group qn-index-row"><!-- wp:post-date {"format":"Y"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-terms {"term":"<?php echo esc_attr( quirenote_work_taxonomy() ); ?>"} /-->

<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","width":"9rem"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to show yet. Add a project with a featured image and it appears here.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
