<?php
/**
 * Quirenote functions.
 *
 * @package Quirenote
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/appearance.php';
require get_template_directory() . '/inc/page-look.php';

/**
 * Theme setup: editor styles, and the Aside post format for field notes.
 */
function quirenote_setup() {
	add_editor_style( 'style.css' );
	add_theme_support( 'post-formats', array( 'aside', 'status' ) );
}
add_action( 'after_setup_theme', 'quirenote_setup' );

/**
 * Front-end stylesheet, and the small script that lines asides up in the margin.
 */
function quirenote_enqueue_styles() {
	$theme = wp_get_theme( get_template() );
	wp_enqueue_style( 'quirenote-style', get_template_directory_uri() . '/style.css', array(), $theme->get( 'Version' ) );

	if ( is_singular() ) {
		wp_enqueue_script(
			'quirenote-asides',
			get_template_directory_uri() . '/assets/js/asides.js',
			array(),
			$theme->get( 'Version' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'quirenote_enqueue_styles' );

/**
 * Resolve "file:./" background images in section styles to the theme's URL.
 *
 * WordPress resolves these paths for site and block backgrounds, but not yet for
 * section styles (block style variations), where the soft backgrounds live.
 *
 * @param WP_Theme_JSON_Data $theme_json Theme data.
 * @return WP_Theme_JSON_Data
 */
function quirenote_resolve_section_backgrounds( $theme_json ) {
	$data = $theme_json->get_data();
	if ( empty( $data['styles']['blocks'] ) || ! is_array( $data['styles']['blocks'] ) ) {
		return $theme_json;
	}
	$changed = false;
	foreach ( $data['styles']['blocks'] as $block => $block_styles ) {
		if ( empty( $block_styles['variations'] ) || ! is_array( $block_styles['variations'] ) ) {
			continue;
		}
		foreach ( $block_styles['variations'] as $variation => $styles ) {
			$url = isset( $styles['background']['backgroundImage']['url'] ) ? $styles['background']['backgroundImage']['url'] : '';
			if ( is_string( $url ) && 0 === strpos( $url, 'file:./' ) ) {
				$data['styles']['blocks'][ $block ]['variations'][ $variation ]['background']['backgroundImage']['url'] = get_theme_file_uri( substr( $url, 7 ) );
				$changed = true;
			}
		}
	}
	return $changed ? $theme_json->update_with( $data ) : $theme_json;
}
add_filter( 'wp_theme_json_data_theme', 'quirenote_resolve_section_backgrounds' );

/**
 * Block styles: asides, image frames, and pill or plain navigation. Background patterns are section styles in theme.json.
 */
function quirenote_register_block_styles() {
	$aside = array(
		'name'  => 'qn-aside',
		'label' => __( 'Aside', 'quirenote' ),
	);
	register_block_style( 'core/paragraph', $aside );
	register_block_style( 'core/group', $aside );

	$sticky = array(
		'name'  => 'qn-sticky',
		'label' => __( 'Sticky note', 'quirenote' ),
	);
	register_block_style( 'core/group', $sticky );
	register_block_style( 'core/paragraph', $sticky );

	register_block_style(
		'core/categories',
		array(
			'name'  => 'qn-filter',
			'label' => __( 'Filter pills', 'quirenote' ),
		)
	);

	register_block_style(
		'core/list',
		array(
			'name'  => 'qn-timeline',
			'label' => __( 'Timeline', 'quirenote' ),
		)
	);

	foreach ( array( 'core/image', 'core/post-featured-image' ) as $image_block ) {
		register_block_style(
			$image_block,
			array(
				'name'  => 'qn-framed',
				'label' => __( 'Framed', 'quirenote' ),
			)
		);
		register_block_style(
			$image_block,
			array(
				'name'  => 'qn-polaroid',
				'label' => __( 'Polaroid', 'quirenote' ),
			)
		);
		register_block_style(
			$image_block,
			array(
				'name'  => 'qn-taped',
				'label' => __( 'Taped', 'quirenote' ),
			)
		);
	}
	register_block_style(
		'core/navigation',
		array(
			'name'  => 'qn-pill',
			'label' => __( 'Pill', 'quirenote' ),
		)
	);
	register_block_style(
		'core/navigation',
		array(
			'name'  => 'qn-plain',
			'label' => __( 'Plain', 'quirenote' ),
		)
	);
}
add_action( 'init', 'quirenote_register_block_styles' );

/**
 * Pattern category for the theme's patterns.
 */
function quirenote_register_pattern_category() {
	register_block_pattern_category(
		'quirenote',
		array(
			'label'       => __( 'Quirenote', 'quirenote' ),
			'description' => __( 'Layouts with asides, notes and earthy backgrounds.', 'quirenote' ),
		)
	);
}
add_action( 'init', 'quirenote_register_pattern_category' );

/**
 * Pattern category for the post list patterns.
 */
function quirenote_register_posts_pattern_category() {
	register_block_pattern_category(
		'quirenote-posts',
		array(
			'label'       => __( 'Quirenote: Posts', 'quirenote' ),
			'description' => __( 'Ways to list your posts.', 'quirenote' ),
		)
	);
}
add_action( 'init', 'quirenote_register_posts_pattern_category' );

/**
 * The post type that holds portfolio work, if the site has one.
 *
 * The Work patterns use it as their default, so they show projects right away on
 * sites with a portfolio post type (for example Twentig's Portfolio, also when it is
 * renamed). Everyone else gets regular posts, and any Query Loop can be switched in
 * the block settings.
 *
 * @return string Post type slug.
 */
function quirenote_work_post_type() {
	// Benchnote's projects come first when that plugin is active.
	if ( post_type_exists( 'benchnote_project' ) ) {
		return apply_filters( 'quirenote_work_post_type', 'benchnote_project' );
	}
	foreach ( get_post_types(
		array(
			'public'   => true,
			'_builtin' => false,
		),
		'objects'
	) as $name => $object ) {
		$slug = is_array( $object->rewrite ) && isset( $object->rewrite['slug'] ) ? trim( $object->rewrite['slug'], '/' ) : '';
		if ( in_array( $name, array( 'portfolio', 'work', 'project', 'projects' ), true ) || false !== strpos( $name, 'portfolio' ) || in_array( $slug, array( 'work', 'portfolio', 'projects' ), true ) ) {
			/**
			 * Filters the post type the Work patterns show.
			 *
			 * @param string $post_type Post type slug.
			 */
			return apply_filters( 'quirenote_work_post_type', $name );
		}
	}
	return apply_filters( 'quirenote_work_post_type', 'post' );
}

/**
 * The taxonomy the Work patterns show as labels: the first category-like taxonomy of
 * the work post type, or regular categories.
 *
 * @return string Taxonomy slug.
 */
function quirenote_work_taxonomy() {
	$post_type = quirenote_work_post_type();
	if ( 'post' !== $post_type ) {
		foreach ( get_object_taxonomies( $post_type, 'objects' ) as $name => $taxonomy ) {
			if ( $taxonomy->public && $taxonomy->hierarchical ) {
				return $name;
			}
		}
		foreach ( get_object_taxonomies( $post_type, 'objects' ) as $name => $taxonomy ) {
			if ( $taxonomy->public ) {
				return $name;
			}
		}
	}
	return 'category';
}

/**
 * Pattern category for the Work patterns.
 */
function quirenote_register_work_pattern_category() {
	register_block_pattern_category(
		'quirenote-work',
		array(
			'label'       => __( 'Quirenote: Work', 'quirenote' ),
			'description' => __( 'Ways to show projects and experiments, with their featured images.', 'quirenote' ),
		)
	);
}
add_action( 'init', 'quirenote_register_work_pattern_category' );

/**
 * Pattern category for the full-page patterns.
 */
function quirenote_register_pages_pattern_category() {
	register_block_pattern_category(
		'quirenote-pages',
		array(
			'label'       => __( 'Quirenote: Pages', 'quirenote' ),
			'description' => __( 'Complete pages to start from: work, about, now, uses and a home page.', 'quirenote' ),
		)
	);
}
add_action( 'init', 'quirenote_register_pages_pattern_category' );

/**
 * The "Filter pills" style of the Terms List block: add an "All" pill first, which
 * links to the archive of all entries and is highlighted there.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function quirenote_render_filter_pills( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( false === strpos( $class, 'is-style-qn-filter' ) || ! empty( $block['attrs']['displayAsDropdown'] ) ) {
		return $content;
	}
	$taxonomy = isset( $block['attrs']['taxonomy'] ) ? $block['attrs']['taxonomy'] : 'category';
	$object   = get_taxonomy( $taxonomy );
	if ( ! $object ) {
		return $content;
	}
	$post_type = isset( $object->object_type[0] ) ? $object->object_type[0] : 'post';
	if ( 'post' === $post_type ) {
		$page = (int) get_option( 'page_for_posts' );
		$all  = $page ? get_permalink( $page ) : home_url( '/' );
	} else {
		$all = get_post_type_archive_link( $post_type );
	}
	if ( ! $all ) {
		return $content;
	}
	$current = is_tax( $taxonomy ) || ( 'category' === $taxonomy && is_category() ) ? '' : ' current-cat';
	$item    = '<li class="cat-item qn-filter-all' . $current . '"><a href="' . esc_url( $all ) . '">' . esc_html__( 'All', 'quirenote' ) . '</a></li>';

	$content = preg_replace( '#(<ul\b[^>]*>)#', '$1' . $item, $content, 1 );
	// Mark the current category's link for screen readers.
	return preg_replace( '#(<li class="[^"]*\bcurrent-cat\b[^"]*"[^>]*>\s*<a )#', '$1aria-current="page" ', $content, 1 );
}
add_filter( 'render_block_core/categories', 'quirenote_render_filter_pills', 10, 2 );
