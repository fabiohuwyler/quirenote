<?php
/**
 * Title: Work grid
 * Slug: quirenote/work-grid
 * Categories: quirenote-work, portfolio, query
 * Block Types: core/query
 * Description: Projects in a grid of cards with featured image, category, year, title and a short excerpt.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":41,"query":{"perPage":6,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-work-grid"} -->
<div class="wp-block-query alignwide qn-work-grid"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:group {"className":"qn-work-meta","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group qn-work-meta"><!-- wp:post-terms {"term":"<?php echo esc_attr( quirenote_work_taxonomy() ); ?>","className":"qn-chip"} /-->

<!-- wp:post-date {"format":"Y"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":18} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to show yet. Add a project with a featured image and it appears here.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
