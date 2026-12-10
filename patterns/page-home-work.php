<?php
/**
 * Title: Home page: work first
 * Slug: quirenote/page-home-work
 * Categories: quirenote-pages, featured
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: A home page that leads with you and your work: a greeting, your standout projects, the latest writing, and a way to get in touch. Choose the "Wide page without title" template and set the page as your homepage in Settings > Reading.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"qn-hero is-style-section-soft","layout":{"type":"constrained","contentSize":"46rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide qn-hero is-style-section-soft"><!-- wp:paragraph {"className":"qn-kicker"} -->
<p class="qn-kicker"><?php esc_html_e( 'Hello', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'I tinker with things until they make sense, and write about what I find.', 'quirenote' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"qn-lede"} -->
<p class="qn-lede"><?php esc_html_e( 'Replace this with a sentence or two about who you are and what you care about. Keep it short; the work below says the rest.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'See my work', 'quirenote' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php esc_html_e( 'About me', 'quirenote' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:heading {"align":"wide","className":"qn-section-label","fontSize":"small"} -->
<h2 class="wp-block-heading alignwide qn-section-label has-small-font-size"><?php esc_html_e( 'Work I am proud of', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"quirenote/standout-bento"} /-->

<!-- wp:heading {"align":"wide","className":"qn-section-label","fontSize":"small"} -->
<h2 class="wp-block-heading alignwide qn-section-label has-small-font-size"><?php esc_html_e( 'Latest writing', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"quirenote/posts-contents"} /-->

<!-- wp:pattern {"slug":"quirenote/call-to-action"} /-->
