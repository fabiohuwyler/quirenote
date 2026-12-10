<?php
/**
 * Title: Post footer
 * Slug: quirenote/post-footer
 * Categories: quirenote
 * Inserter: no
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"className":"qn-post-footer","layout":{"type":"constrained"}} -->
<div class="wp-block-group qn-post-footer"><!-- wp:post-terms {"term":"post_tag","prefix":"<?php echo esc_attr_x( 'Filed under: ', 'before tag list', 'quirenote' ); ?>"} /-->

<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->

<!-- wp:group {"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:post-navigation-link {"type":"previous","showTitle":true,"arrow":"arrow"} /-->

<!-- wp:post-navigation-link {"showTitle":true,"arrow":"arrow"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
