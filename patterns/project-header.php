<?php
/**
 * Title: Project header
 * Slug: quirenote/project-header
 * Categories: quirenote-work, portfolio, header
 * Description: For a project page: title, a short summary, year and category, and the featured image wide below.
 *
 * @package Quirenote
 */

?>
<!-- wp:group {"align":"wide","className":"qn-project-header","layout":{"type":"constrained","contentSize":"44rem","justifyContent":"left"}} -->
<div class="wp-block-group alignwide qn-project-header"><!-- wp:group {"className":"qn-work-meta","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group qn-work-meta"><!-- wp:post-date {"format":"Y"} /-->

<!-- wp:post-terms {"term":"<?php echo esc_attr( quirenote_work_taxonomy() ); ?>","className":"qn-chip"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":1} /-->

<!-- wp:post-excerpt {"fontSize":"large","className":"qn-lede"} /--></div>
<!-- /wp:group -->

<!-- wp:post-featured-image {"aspectRatio":"16/9","align":"wide","className":"qn-project-image"} /-->
