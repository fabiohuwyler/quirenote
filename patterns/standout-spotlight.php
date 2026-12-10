<?php
/**
 * Title: Standout work: spotlight
 * Slug: quirenote/standout-spotlight
 * Categories: quirenote-work, portfolio, featured
 * Block Types: core/query
 * Description: One project you are proud of, large: framed image beside its title, summary, year and a button. Shows the latest project; pick a category or tag in the Query Loop settings to choose which.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"is-style-section-soft qn-standout-spotlight","layout":{"type":"constrained","contentSize":"72rem"}} -->
<div class="wp-block-group alignwide is-style-section-soft qn-standout-spotlight"><!-- wp:query {"queryId":51,"query":{"perPage":1,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"qn-standout-query"} -->
<div class="wp-block-query qn-standout-query"><!-- wp:post-template -->
<!-- wp:group {"className":"qn-spotlight-row","layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"18rem"}} -->
<div class="wp-block-group qn-spotlight-row"><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3","className":"is-style-qn-framed"} /-->

<!-- wp:group {"className":"qn-spotlight-text","layout":{"type":"flex","orientation":"vertical","justifyContent":"left"}} -->
<div class="wp-block-group qn-spotlight-text"><!-- wp:paragraph {"className":"qn-kicker"} -->
<p class="qn-kicker"><?php esc_html_e( 'Standout', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"isLink":true,"fontSize":"xx-large"} /-->

<!-- wp:post-excerpt {"excerptLength":40,"fontSize":"large"} /-->

<!-- wp:group {"className":"qn-work-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group qn-work-meta"><!-- wp:post-date {"format":"Y"} /-->

<!-- wp:post-terms {"term":"<?php echo esc_attr( quirenote_work_taxonomy() ); ?>","className":"qn-chip"} /--></div>
<!-- /wp:group -->

<!-- wp:read-more {"content":"<?php echo esc_attr__( 'See the project', 'quirenote' ); ?>","className":"qn-button-link"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Choose which projects to show in the Query Loop settings, for example by category or tag.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
