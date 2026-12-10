<?php
/**
 * Title: Featured project
 * Slug: quirenote/work-featured
 * Categories: quirenote-work, portfolio, query
 * Block Types: core/query
 * Description: The latest project large, its featured image as the background, with title, excerpt and a link.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":45,"query":{"perPage":1,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-work-featured"} -->
<div class="wp-block-query alignwide qn-work-featured"><!-- wp:post-template -->
<!-- wp:cover {"useFeaturedImage":true,"dimRatio":60,"overlayColor":"contrast","isUserOverlayColor":true,"minHeight":34,"minHeightUnit":"rem","contentPosition":"bottom left","isDark":true,"className":"qn-feature-cover","layout":{"type":"constrained","contentSize":"38rem","justifyContent":"left"}} -->
<div class="wp-block-cover is-dark has-custom-content-position is-position-bottom-left qn-feature-cover" style="min-height:34rem"><span aria-hidden="true" class="wp-block-cover__background has-contrast-background-color has-background-dim-60 has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"qn-kicker"} -->
<p class="qn-kicker"><?php esc_html_e( 'Latest project', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"isLink":true,"fontSize":"xx-large"} /-->

<!-- wp:post-excerpt {"excerptLength":28,"fontSize":"large"} /-->

<!-- wp:read-more {"content":"<?php echo esc_attr__( 'View project', 'quirenote' ); ?>","className":"qn-arrow-link"} /--></div></div>
<!-- /wp:cover -->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Nothing to show yet. Add a project with a featured image and it appears here.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
