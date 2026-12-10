<?php
/**
 * Title: About page
 * Slug: quirenote/page-about
 * Categories: quirenote-pages, about
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: A personal about page: who you are, a few asides in the margin, what you care about, and where to find you.
 *
 * @package Quirenote
 */

?>
<!-- wp:paragraph {"className":"qn-lede"} -->
<p class="qn-lede"><?php esc_html_e( 'Hi. I make things on the internet and write about the parts that surprise me.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Write a few sentences about yourself here: what you do during the day, what you do when nobody is asking, and how those two meet.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"is-style-qn-aside"} -->
<p class="is-style-qn-aside"><?php esc_html_e( 'Asides like this one sit in the margin on wide screens. Use them for the things you would say in brackets.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p><?php esc_html_e( 'Then a few more: where you come from, what got you started, what you keep coming back to.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Things I care about', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><?php esc_html_e( 'Tools that respect the people who use them', 'quirenote' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Learning in public, mistakes included', 'quirenote' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><?php esc_html_e( 'Making room for people who think differently', 'quirenote' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Find me elsewhere', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"qn-link-list","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group qn-link-list"><!-- wp:group {"className":"qn-leader-row","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group qn-leader-row"><!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Email', 'quirenote' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"qn-leader-note"} -->
<p class="qn-leader-note"><?php esc_html_e( 'I read everything', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"qn-leader-row","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group qn-leader-row"><!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Newsletter', 'quirenote' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"qn-leader-note"} -->
<p class="qn-leader-note"><?php esc_html_e( 'Once a month', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"qn-leader-row","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group qn-leader-row"><!-- wp:paragraph -->
<p><a href="#"><?php esc_html_e( 'Code', 'quirenote' ); ?></a></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"qn-leader-note"} -->
<p class="qn-leader-note"><?php esc_html_e( 'Open source, mostly WordPress', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
