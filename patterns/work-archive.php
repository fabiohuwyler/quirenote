<?php
/**
 * Title: Work archive
 * Slug: quirenote/work-archive
 * Categories: quirenote-work, portfolio, query
 * Inserter: no
 * Description: Grid of projects for the work archive.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":46,"query":{"perPage":12,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","className":"qn-work-grid"} -->
<div class="wp-block-query alignwide qn-work-grid"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"16rem"}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->

<!-- wp:group {"className":"qn-work-meta","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group qn-work-meta"><!-- wp:post-terms {"term":"<?php echo esc_attr( quirenote_work_taxonomy() ); ?>","className":"qn-chip"} /-->

<!-- wp:post-date {"format":"Y"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":2,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":18} /-->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"paginationArrow":"arrow","layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:query-pagination-previous /-->

<!-- wp:query-pagination-next /-->
<!-- /wp:query-pagination -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to show yet. Add a project with a featured image and it appears here.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
