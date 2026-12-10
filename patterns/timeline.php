<?php
/**
 * Title: Timeline
 * Slug: quirenote/timeline
 * Categories: quirenote, quirenote-work, text
 * Keywords: history, log, milestones, steps
 * Description: A vertical timeline: a list in the Timeline style, where the bold text at the start of each item is its date.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'How it went', 'quirenote' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:list {"className":"is-style-qn-timeline"} -->
<ul class="wp-block-list is-style-qn-timeline"><!-- wp:list-item -->
<li><strong><?php esc_html_e( 'Spring', 'quirenote' ); ?></strong><?php esc_html_e( 'A question that would not go away, and a page of notes about it.', 'quirenote' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'Summer', 'quirenote' ); ?></strong><?php esc_html_e( 'The first rough version. Most of it was thrown away, the good part stayed.', 'quirenote' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'Autumn', 'quirenote' ); ?></strong><?php esc_html_e( 'Shown to a few friends. Their questions changed the plan.', 'quirenote' ); ?></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><strong><?php esc_html_e( 'Now', 'quirenote' ); ?></strong><?php esc_html_e( 'Out in the world, and still changing a little every week.', 'quirenote' ); ?></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->
