<?php
/**
 * Title: Work page
 * Slug: quirenote/page-work
 * Categories: quirenote-pages, quirenote-work, portfolio
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: A complete work page: a short intro, a row of standout projects, and all projects in a grid. Choose the "Wide page without title" template for it.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"qn-page-intro","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide qn-page-intro"><!-- wp:paragraph {"className":"qn-kicker"} -->
<p class="qn-kicker"><?php esc_html_e( 'Work', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading"><?php esc_html_e( 'Things I made, broke, and made again.', 'quirenote' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"qn-lede"} -->
<p class="qn-lede"><?php esc_html_e( 'Apps, plugins, experiments and the occasional side quest. Some are finished. Most are still growing.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"align":"wide","className":"qn-section-label","fontSize":"small"} -->
<h2 class="wp-block-heading alignwide qn-section-label has-small-font-size"><?php esc_html_e( 'Favourites', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"quirenote/standout-badges"} /-->

<!-- wp:heading {"align":"wide","className":"qn-section-label","fontSize":"small"} -->
<h2 class="wp-block-heading alignwide qn-section-label has-small-font-size"><?php esc_html_e( 'All projects', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:pattern {"slug":"quirenote/work-filter"} /-->

<!-- wp:pattern {"slug":"quirenote/work-grid"} /-->
