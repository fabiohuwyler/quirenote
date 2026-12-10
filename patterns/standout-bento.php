<?php
/**
 * Title: Standout work: bento
 * Slug: quirenote/standout-bento
 * Categories: quirenote-work, portfolio, featured
 * Block Types: core/query
 * Description: Three projects you are proud of: one large tile and two smaller ones, each on its featured image. Shows the latest three; pick a category or tag in the Query Loop settings to choose which.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":52,"query":{"perPage":3,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-standout-bento"} -->
<div class="wp-block-query alignwide qn-standout-bento"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:cover {"useFeaturedImage":true,"dimRatio":50,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":17,"minHeightUnit":"rem","contentPosition":"bottom left","isDark":true,"className":"qn-bento-tile","layout":{"type":"constrained"}} -->
<div class="wp-block-cover is-dark has-custom-content-position is-position-bottom-left qn-bento-tile" style="min-height:17rem"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:post-terms {"term":"<?php echo esc_attr( quirenote_work_taxonomy() ); ?>","className":"qn-chip"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"x-large"} /-->

<!-- wp:post-date {"format":"Y"} /--></div></div>
<!-- /wp:cover -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Choose which projects to show in the Query Loop settings, for example by category or tag.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
