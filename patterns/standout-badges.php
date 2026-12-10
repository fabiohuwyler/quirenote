<?php
/**
 * Title: Standout: badges
 * Slug: quirenote/standout-badges
 * Categories: quirenote-work, portfolio
 * Block Types: core/query
 * Description: Compact pill-shaped badges, each with a round thumbnail, title and year. Fits several projects in one or two lines. Pick a category or tag in the Query Loop settings to choose which projects appear.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":61,"query":{"perPage":6,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-standout-badges"} -->
<div class="wp-block-query alignwide qn-standout-badges"><!-- wp:post-template {"layout":{"type":"grid","minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"qn-badge","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group qn-badge"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","width":"2.75rem","height":"2.75rem"} /-->

<!-- wp:group {"className":"qn-badge-text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group qn-badge-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"small"} /-->

<!-- wp:post-date {"format":"Y"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Choose which projects to show in the Query Loop settings, for example by category or tag.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
