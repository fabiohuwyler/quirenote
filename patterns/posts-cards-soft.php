<?php
/**
 * Title: Post cards on soft backgrounds
 * Slug: quirenote/posts-cards-soft
 * Categories: quirenote-posts, query
 * Block Types: core/query
 * Description: A grid of cards, each on the site's soft background, with category, title and date.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":23,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-posts-cards"} -->
<div class="wp-block-query alignwide qn-posts-cards"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3,"minimumColumnWidth":"15rem"}} -->
<!-- wp:group {"className":"is-style-section-soft qn-card","layout":{"type":"flex","orientation":"vertical","justifyContent":"stretch"}} -->
<div class="wp-block-group is-style-section-soft qn-card"><!-- wp:post-terms {"term":"category","className":"qn-chip"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"large"} /-->

<!-- wp:post-excerpt {"excerptLength":16} /-->

<!-- wp:post-date {"format":"F Y","className":"qn-card__date"} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
