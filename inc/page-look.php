<?php
/**
 * Page look: a color scheme and accent color, and a header name, per post or page.
 *
 * @package Quirenote
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The settings, with their types.
 *
 * @return array
 */
function quirenote_look_fields() {
	return array(
		'quirenote_scheme'         => 'string',
		'quirenote_accent'         => 'string',
		'quirenote_header_name'    => 'string',
		'quirenote_header_link'    => 'string',
		'quirenote_header_inherit' => 'boolean',
	);
}

/**
 * Post types that get the Page look settings.
 *
 * @return string[]
 */
function quirenote_look_post_types() {
	$types = get_post_types(
		array(
			'public'       => true,
			'show_in_rest' => true,
		)
	);
	unset( $types['attachment'] );
	/**
	 * Filters the post types with Page look settings.
	 *
	 * @param string[] $types Post type slugs.
	 */
	return (array) apply_filters( 'quirenote_look_post_types', array_values( $types ) );
}

/**
 * Register the settings as post meta, so the editor can save them.
 */
function quirenote_register_look_meta() {
	foreach ( quirenote_look_post_types() as $type ) {
		add_post_type_support( $type, 'custom-fields' );
		foreach ( quirenote_look_fields() as $key => $kind ) {
			register_post_meta(
				$type,
				$key,
				array(
					'type'              => $kind,
					'single'            => true,
					'show_in_rest'      => true,
					'default'           => 'boolean' === $kind ? false : '',
					'sanitize_callback' => 'quirenote_sanitize_look_' . ( 'quirenote_header_link' === $key ? 'url' : ( 'quirenote_accent' === $key ? 'color' : ( 'boolean' === $kind ? 'bool' : 'text' ) ) ),
					'auth_callback'     => function ( $allowed, $meta_key, $post_id ) {
						return current_user_can( 'edit_post', $post_id );
					},
				)
			);
		}
	}
}
add_action( 'init', 'quirenote_register_look_meta', 20 );

/**
 * Sanitize a text setting.
 *
 * @param mixed $value Value.
 * @return string
 */
function quirenote_sanitize_look_text( $value ) {
	return sanitize_text_field( (string) $value );
}

/**
 * Sanitize a link.
 *
 * @param mixed $value Value.
 * @return string
 */
function quirenote_sanitize_look_url( $value ) {
	return esc_url_raw( trim( (string) $value ) );
}

/**
 * Sanitize a hex color.
 *
 * @param mixed $value Value.
 * @return string
 */
function quirenote_sanitize_look_color( $value ) {
	$color = sanitize_hex_color( (string) $value );
	return $color ? strtolower( $color ) : '';
}

/**
 * Sanitize a yes/no setting.
 *
 * @param mixed $value Value.
 * @return bool
 */
function quirenote_sanitize_look_bool( $value ) {
	return (bool) $value;
}

/**
 * A setting for the current post: its own, or one shared by a parent page that
 * passes its settings on to child pages.
 *
 * @param string $key Meta key.
 * @return array array( value, post ID it comes from ), or empty values.
 */
function quirenote_look_value( $key ) {
	if ( ! is_singular() ) {
		return array( '', 0 );
	}
	$post_id = get_queried_object_id();
	$value   = get_post_meta( $post_id, $key, true );
	if ( '' !== $value && null !== $value ) {
		return array( $value, $post_id );
	}
	foreach ( get_post_ancestors( $post_id ) as $ancestor ) {
		if ( ! get_post_meta( $ancestor, 'quirenote_header_inherit', true ) ) {
			continue;
		}
		$value = get_post_meta( $ancestor, $key, true );
		if ( '' !== $value && null !== $value ) {
			return array( $value, $ancestor );
		}
	}
	return array( '', 0 );
}

/**
 * The light and dark palettes of the current page, if it has its own colors.
 *
 * @param array $light Site light palette.
 * @param array $dark  Site dark palette.
 * @return array|null array( light, dark ), or null for the site's colors.
 */
function quirenote_page_palettes( $light, $dark ) {
	list( $scheme ) = quirenote_look_value( 'quirenote_scheme' );
	list( $accent ) = quirenote_look_value( 'quirenote_accent' );
	$schemes        = quirenote_color_schemes();
	if ( ( '' === $scheme || ! isset( $schemes[ $scheme ] ) ) && '' === $accent ) {
		return null;
	}
	if ( isset( $schemes[ $scheme ] ) ) {
		$light = $schemes[ $scheme ]['light'];
		$dark  = $schemes[ $scheme ]['dark'];
	}
	if ( '' !== $accent && sanitize_hex_color( $accent ) ) {
		$light['primary'] = $accent;
		$dark['primary']  = quirenote_luminance( $accent ) < 0.3 ? quirenote_mix( $accent, '#ffffff', 0.4 ) : $accent;
	}
	return array( $light, $dark );
}

/**
 * Keep track of whether blocks are being drawn inside a header template part.
 *
 * @param array|null $change Use true when a header starts, false when it ends, null to read.
 * @return bool
 */
function quirenote_in_header( $change = null ) {
	static $depth = 0;
	if ( true === $change ) {
		++$depth;
	} elseif ( false === $change && $depth > 0 ) {
		--$depth;
	}
	return $depth > 0;
}

/**
 * Whether a parsed block is a header template part.
 *
 * @param array $block Parsed block.
 * @return bool
 */
function quirenote_is_header_part( $block ) {
	if ( empty( $block['blockName'] ) || 'core/template-part' !== $block['blockName'] ) {
		return false;
	}
	$slug = isset( $block['attrs']['slug'] ) ? (string) $block['attrs']['slug'] : '';
	$tag  = isset( $block['attrs']['tagName'] ) ? (string) $block['attrs']['tagName'] : '';
	return 'header' === $tag || 0 === strpos( $slug, 'header' );
}

/**
 * A header template part starts.
 *
 * @param array $block Parsed block.
 * @return array
 */
function quirenote_header_part_start( $block ) {
	if ( quirenote_is_header_part( $block ) ) {
		quirenote_in_header( true );
	}
	return $block;
}
add_filter( 'render_block_data', 'quirenote_header_part_start' );

/**
 * A header template part ends.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function quirenote_header_part_end( $content, $block ) {
	if ( quirenote_is_header_part( $block ) ) {
		quirenote_in_header( false );
	}
	return $content;
}
add_filter( 'render_block', 'quirenote_header_part_end', 10, 2 );

/**
 * Show the page's own header name in the Site Title block of the header.
 *
 * @param string $content Block HTML.
 * @return string
 */
function quirenote_render_header_name( $content ) {
	if ( ! quirenote_in_header() ) {
		return $content;
	}
	list( $name, $from ) = quirenote_look_value( 'quirenote_header_name' );
	if ( '' === $name || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $content;
	}
	$own_link = get_post_meta( $from, 'quirenote_header_link', true );
	$link     = $own_link ? $own_link : get_permalink( $from );

	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag( 'a' ) ) {
		$tags->set_attribute( 'href', esc_url( $link ) );
		$tags->remove_attribute( 'rel' );
		if ( get_queried_object_id() === (int) $from && ! $own_link ) {
			$tags->set_attribute( 'aria-current', 'page' );
		}
	}
	$content = $tags->get_updated_html();
	return preg_replace( '#(<a\b[^>]*>).*?(</a>)#s', '${1}' . esc_html( $name ) . '${2}', $content, 1 );
}
add_filter( 'render_block_core/site-title', 'quirenote_render_header_name' );

/**
 * The Page look panel in the editor.
 */
function quirenote_enqueue_look_editor() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'post' !== $screen->base || ! in_array( $screen->post_type, quirenote_look_post_types(), true ) ) {
		return;
	}
	$schemes = array();
	foreach ( quirenote_color_schemes() as $slug => $scheme ) {
		$schemes[] = array(
			'slug'  => $slug,
			'title' => $scheme['title'],
			'light' => $scheme['light'],
		);
	}
	list( $light ) = quirenote_site_palettes();
	wp_enqueue_script(
		'quirenote-page-look',
		get_template_directory_uri() . '/assets/js/page-look.js',
		array( 'wp-plugins', 'wp-editor', 'wp-edit-post', 'wp-components', 'wp-data', 'wp-core-data', 'wp-element', 'wp-i18n' ),
		wp_get_theme( get_template() )->get( 'Version' ),
		true
	);
	wp_add_inline_script(
		'quirenote-page-look',
		'window.quirenoteLook = ' . wp_json_encode(
			array(
				'schemes'      => $schemes,
				'site'         => $light,
				'hierarchical' => is_post_type_hierarchical( $screen->post_type ),
				'siteName'     => get_bloginfo( 'name' ),
			)
		) . ';',
		'before'
	);
	wp_set_script_translations( 'quirenote-page-look', 'quirenote' );

	wp_register_style( 'quirenote-page-look', false, array(), wp_get_theme( get_template() )->get( 'Version' ) );
	wp_enqueue_style( 'quirenote-page-look' );
	wp_add_inline_style(
		'quirenote-page-look',
		'.quirenote-look__label{margin:0 0 8px;font-size:11px;font-weight:500;text-transform:uppercase}'
		. '.quirenote-look__schemes{display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:16px}'
		. '.quirenote-look__scheme.components-button{height:auto;padding:6px;gap:8px;justify-content:flex-start;border-radius:4px;box-shadow:inset 0 0 0 1px #ddd}'
		. '.quirenote-look__scheme.components-button.is-current{box-shadow:inset 0 0 0 2px var(--wp-admin-theme-color,#3858e9)}'
		. '.quirenote-look-swatch{display:inline-flex;gap:2px;padding:4px;border:1px solid;border-radius:999px}'
		. '.quirenote-look-swatch i{width:9px;height:9px;border-radius:50%}'
		. '.quirenote-look__notice{margin:8px 0}.quirenote-look hr{margin:16px 0}.quirenote-look .components-base-control{margin-bottom:12px}'
	);
}
add_action( 'enqueue_block_editor_assets', 'quirenote_enqueue_look_editor' );
