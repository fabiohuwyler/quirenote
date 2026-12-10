<?php
/**
 * Title: Now page
 * Slug: quirenote/page-now
 * Categories: quirenote-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: A "now" page: what you are building, reading, learning and thinking about at the moment. Update it every month or two.
 *
 * @package Quirenote
 */

?>
<!-- wp:paragraph {"className":"qn-kicker"} -->
<p class="qn-kicker"><?php esc_html_e( 'Last updated: write the month here', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"qn-lede"} -->
<p class="qn-lede"><?php esc_html_e( 'What I am up to right now. Not a to-do list, more a snapshot.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-qn-aside"} -->
<p class="is-style-qn-aside"><?php esc_html_e( 'A now page tells people what you are focused on these days, instead of what you did years ago.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:group {"className":"qn-now-grid","layout":{"type":"grid","columnCount":2,"minimumColumnWidth":"14rem"}} -->
<div class="wp-block-group qn-now-grid"><!-- wp:group {"className":"is-style-section-raised qn-now-card","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-section-raised qn-now-card"><!-- wp:heading {"className":"qn-section-label"} -->
<h2 class="wp-block-heading qn-section-label"><?php esc_html_e( 'Building', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The project that keeps me up at night, in one or two sentences.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-section-raised qn-now-card","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-section-raised qn-now-card"><!-- wp:heading {"className":"qn-section-label"} -->
<h2 class="wp-block-heading qn-section-label"><?php esc_html_e( 'Reading', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The book on the nightstand, and the one I keep not finishing.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-section-raised qn-now-card","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-section-raised qn-now-card"><!-- wp:heading {"className":"qn-section-label"} -->
<h2 class="wp-block-heading qn-section-label"><?php esc_html_e( 'Learning', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'A skill, a language, an instrument. How it is going, honestly.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"is-style-section-raised qn-now-card","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group is-style-section-raised qn-now-card"><!-- wp:heading {"className":"qn-section-label"} -->
<h2 class="wp-block-heading qn-section-label"><?php esc_html_e( 'Thinking about', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'The question that keeps coming back, even when I try to put it down.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
