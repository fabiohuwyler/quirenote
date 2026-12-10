<?php
/**
 * Title: Field notes
 * Slug: quirenote/posts-field-notes
 * Categories: quirenote-posts, query
 * Keywords: aside, status, short posts, thoughts, microblog
 * Block Types: core/query
 * Description: A stream of short posts (Aside and Status formats) with their date and full text, without titles.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"className":"qn-field-notes","layout":{"type":"constrained"}} -->
<div class="wp-block-group qn-field-notes"><!-- wp:heading {"fontSize":"large"} -->
<h2 class="wp-block-heading has-large-font-size"><?php esc_html_e( 'Field notes', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":91,"query":{"perPage":8,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false,"format":["aside","status"]}} -->
<div class="wp-block-query"><!-- wp:post-template -->
<!-- wp:post-date {"isLink":true} /-->

<!-- wp:post-content /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php esc_html_e( 'No field notes yet. Write a short post and choose the Aside or Status format in the post settings.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
