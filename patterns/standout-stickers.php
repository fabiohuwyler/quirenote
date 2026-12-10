<?php
/**
 * Title: Standout: sticker row
 * Slug: quirenote/standout-stickers
 * Categories: quirenote-work, portfolio
 * Block Types: core/query
 * Description: A row of small, tilted snapshots with a handwritten-style label, like stickers on a notebook cover. Pick a category or tag in the Query Loop settings to choose which projects appear.
 *
 * @package Quirenote
 */

?>
<!-- wp:query {"queryId":63,"query":{"perPage":6,"pages":0,"offset":0,"postType":"<?php echo esc_attr( quirenote_work_post_type() ); ?>","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false},"align":"wide","className":"qn-standout-stickers"} -->
<div class="wp-block-query alignwide qn-standout-stickers"><!-- wp:post-template {"layout":{"type":"grid","columnCount":6,"minimumColumnWidth":"8.5rem"}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"1","className":"is-style-qn-polaroid"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"className":"qn-pin-title"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'Choose which projects to show in the Query Loop settings, for example by category or tag.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query -->
