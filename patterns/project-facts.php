<?php
/**
 * Title: Project facts
 * Slug: quirenote/project-facts
 * Categories: quirenote-work, portfolio
 * Description: Role, year, tools and a link, set out in four short columns.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"qn-facts","layout":{"type":"grid","columnCount":4,"minimumColumnWidth":"10rem"}} -->
<div class="wp-block-group alignwide qn-facts"><!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"qn-fact-label"} -->
<p class="qn-fact-label"><?php esc_html_e( 'Role', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Idea, design and code', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"qn-fact-label"} -->
<p class="qn-fact-label"><?php esc_html_e( 'Year', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( '2025 – ongoing', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"qn-fact-label"} -->
<p class="qn-fact-label"><?php esc_html_e( 'Tools', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'WordPress, PHP, a notebook', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"qn-fact-label"} -->
<p class="qn-fact-label"><?php esc_html_e( 'Link', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'See it live', 'quirenote' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
