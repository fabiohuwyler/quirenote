<?php
/**
 * Title: Before and after
 * Slug: quirenote/before-after
 * Categories: quirenote-work, gallery
 * Keywords: compare, redesign, progress
 * Description: Two pictures side by side with Before and After labels, and a short caption below.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"qn-before-after","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide qn-before-after"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"qn-ba-label"} -->
<p class="qn-ba-label"><?php esc_html_e( 'Before', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/before.svg" alt="<?php esc_attr_e( 'A rough sketch of a page layout with dashed boxes and question marks.', 'quirenote' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"qn-ba-label"} -->
<p class="qn-ba-label"><?php esc_html_e( 'After', 'quirenote' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/after.svg" alt="<?php esc_attr_e( 'The finished page: a pill navigation, a large picture and a short text with a button.', 'quirenote' ); ?>"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"textColor":"muted","fontSize":"small"} -->
<p class="has-muted-color has-text-color has-small-font-size"><?php esc_html_e( 'From the first sketch to the page as it is now. Replace both pictures with your own.', 'quirenote' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
