<?php
/**
 * Title: Work showcase
 * Slug: quirenote/work-showcase
 * Categories: quirenote-work, portfolio, query
 * Block Types: core/query
 * Description: Projects one by one, large image beside the text, alternating sides.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":42,"query":{"perPage":4,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-work-showcase"} -->
<div class="wp-block-query alignwide qn-work-showcase"><!-- wp:post-template -->
<!-- wp:group {"className":"qn-showcase-row","layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group qn-showcase-row"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2","className":"is-style-qn-framed"} /-->

<!-- wp:group {"className":"qn-showcase-text","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group qn-showcase-text"><!-- wp:group {"className":"qn-work-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group qn-work-meta"><!-- wp:post-date {"format":"Y"} /-->

<!-- wp:post-terms {"term":"<?php echo esc_attr( quirenote_work_taxonomy() ); ?>","className":"qn-chip"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"isLink":true,"fontSize":"x-large"} /-->

<!-- wp:post-excerpt {"excerptLength":30} /-->

<!-- wp:read-more {"content":"<?php echo esc_attr__( 'View project', 'quirenote' ); ?>","className":"qn-arrow-link"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to show yet. Add a project with a featured image and it appears here.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
