<?php
/**
 * Title: Featured post and list
 * Slug: quirenote/posts-featured
 * Categories: quirenote-posts, query, featured
 * Description: The latest post large on a soft background, followed by a short list of the next ones.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"qn-featured","layout":{"type":"constrained","contentSize":"72rem"}} -->
<div class="wp-block-group alignwide qn-featured"><!-- wp:query {"queryId":24,"query":{"perPage":1,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"qn-featured__lead"} -->
<div class="wp-block-query qn-featured__lead"><!-- wp:post-template -->
<!-- wp:group {"className":"is-style-section-soft qn-featured__card","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
<div class="wp-block-group is-style-section-soft qn-featured__card"><!-- wp:paragraph {"className":"qn-kicker"} -->
<p class="qn-kicker"><?php esc_html_e( 'Latest', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:post-title {"isLink":true,"fontSize":"xx-large"} /-->

<!-- wp:post-excerpt {"excerptLength":36,"fontSize":"large"} /-->

<!-- wp:post-date /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->

<!-- wp:query {"queryId":25,"query":{"perPage":4,"pages":0,"offset":1,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"className":"qn-featured__more"} -->
<div class="wp-block-query qn-featured__more"><!-- wp:post-template {"layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"12rem"}} -->
<!-- wp:post-date {"format":"Y-m-d"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"medium"} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
