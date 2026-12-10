<?php
/**
 * Title: Standout work: numbered trio
 * Slug: quirenote/standout-trio
 * Categories: quirenote-work, portfolio, featured
 * Block Types: core/query
 * Description: Three standout projects side by side, numbered, with image, title and a line on why it matters. Shows the latest three; pick a category or tag in the Query Loop settings to choose which.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"qn-standout-trio","layout":{"type":"constrained","contentSize":"72rem"}} -->
<div class="wp-block-group alignwide qn-standout-trio"><!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group"><!-- wp:heading {"fontSize":"x-large"} -->
<h2 class="wp-block-heading has-x-large-font-size"><?php esc_html_e( 'Work I am proud of', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"qn-kicker"} -->
<p class="qn-kicker"><?php esc_html_e( 'Standout', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":53,"query":{"perPage":3,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"qn-trio-query"} -->
<div class="wp-block-query qn-trio-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5","className":"qn-trio-image"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":16} /-->

<!-- wp:post-date {"format":"Y"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Choose which projects to show in the Query Loop settings, for example by category or tag.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
