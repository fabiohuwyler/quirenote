<?php
/**
 * Title: Standout: tickets
 * Slug: quirenote/standout-tickets
 * Categories: quirenote-work, portfolio
 * Block Types: core/query
 * Description: Projects as small tickets with a perforated edge: a square image, a number, the title and the year. Pick a category or tag in the Query Loop settings to choose which projects appear.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":64,"query":{"perPage":3,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-standout-tickets"} -->
<div class="wp-block-query alignwide qn-standout-tickets"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"17rem"}} -->
<!-- wp:group {"className":"qn-ticket","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"stretch"}} -->
<div class="wp-block-group qn-ticket"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","width":"6rem","height":"6rem"} /-->

<!-- wp:group {"className":"qn-ticket-text","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group qn-ticket-text"><!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /-->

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
