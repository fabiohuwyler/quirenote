<?php
/**
 * Title: Uses page
 * Slug: quirenote/page-uses
 * Categories: quirenote-pages
 * Post Types: page
 * Block Types: core/post-content
 * Viewport Width: 1400
 * Description: A "uses" page: the tools, apps and things you work with, listed like a book's contents with a note on each.
 *
 * @package Quirenote
 */

$quirenote_uses = array(
	__( 'Desk', 'quirenote' )          => array(
		__( 'Computer', 'quirenote' )         => __( 'what it is, and why', 'quirenote' ),
		__( 'Keyboard', 'quirenote' )         => __( 'the one I would rebuy', 'quirenote' ),
		__( 'Notebook and pen', 'quirenote' ) => __( 'still the best thinking tool', 'quirenote' ),
	),
	__( 'Software', 'quirenote' )      => array(
		__( 'Editor', 'quirenote' )    => __( 'where the code happens', 'quirenote' ),
		__( 'Notes app', 'quirenote' ) => __( 'where the ideas wait', 'quirenote' ),
		__( 'WordPress', 'quirenote' ) => __( 'this site, and a lot of my work', 'quirenote' ),
	),
	__( 'Making things', 'quirenote' ) => array(
		__( 'A habit', 'quirenote' )          => __( 'small, daily, boring, works', 'quirenote' ),
		__( 'A favourite tool', 'quirenote' ) => __( 'the one I reach for first', 'quirenote' ),
	),
);
?>
<!-- wp:paragraph {"className":"qn-lede"} -->
<p class="qn-lede"><?php esc_html_e( 'The things I use to make things. Updated whenever something changes.', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->
<?php foreach ( $quirenote_uses as $quirenote_group => $quirenote_items ) : ?>

<!-- wp:heading {"className":"qn-section-label","fontSize":"small"} -->
<h2 class="wp-block-heading qn-section-label has-small-font-size"><?php echo esc_html( $quirenote_group ); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"className":"qn-link-list","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group qn-link-list">
	<?php foreach ( $quirenote_items as $quirenote_name => $quirenote_note ) : ?>
<!-- wp:group {"className":"qn-leader-row","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group qn-leader-row"><!-- wp:paragraph -->
<p><?php echo esc_html( $quirenote_name ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"qn-leader-note"} -->
<p class="qn-leader-note"><?php echo esc_html( $quirenote_note ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
	<?php endforeach; ?>
</div>
<!-- /wp:group -->
<?php endforeach; ?>
