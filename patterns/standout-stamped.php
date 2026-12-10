<?php
/**
 * Title: Standout: stamped list
 * Slug: quirenote/standout-stamped
 * Categories: quirenote-work, portfolio
 * Block Types: core/query
 * Description: A two-column list where each project carries a small round image ringed like a stamp, with title, category and year. Pick a category or tag in the Query Loop settings to choose which projects appear.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":62,"query":{"perPage":6,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-standout-stamped"} -->
<div class="wp-block-query alignwide qn-standout-stamped"><!-- wp:post-template {"layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"20rem"}} -->
<!-- wp:group {"className":"qn-stamp-row","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group qn-stamp-row"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","width":"3.5rem","height":"3.5rem"} /-->

<!-- wp:group {"className":"qn-stamp-text","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group qn-stamp-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /-->

<!-- wp:post-terms {"term":"<?php echo esc_attr( quirenote_work_taxonomy() ); ?>"} /--></div>
<!-- /wp:group -->

<!-- wp:post-date {"format":"Y"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Choose which projects to show in the Query Loop settings, for example by category or tag.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
