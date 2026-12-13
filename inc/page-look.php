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
		'quirenote_logo'           => 'integer',
		'quirenote_logo_dark'      => 'integer',
		'quirenote_logo_mode'      => 'string',
		'quirenote_logo_width'     => 'integer',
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
					'default'           => quirenote_look_default( $kind ),
					'sanitize_callback' => quirenote_look_sanitizer( $key, $kind ),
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
 * Default value of a setting by its type.
 *
 * @param string $kind Type.
 * @return mixed
 */
function quirenote_look_default( $kind ) {
	if ( 'boolean' === $kind ) {
		return false;
	}
	return 'integer' === $kind ? 0 : '';
}

/**
 * The sanitize callback of a setting.
 *
 * @param string $key  Meta key.
 * @param string $kind Type.
 * @return string Callback name.
 */
function quirenote_look_sanitizer( $key, $kind ) {
	$special = array(
		'quirenote_header_link' => 'url',
		'quirenote_accent'      => 'color',
		'quirenote_logo_mode'   => 'logo_mode',
		'quirenote_logo_width'  => 'width',
	);
	if ( isset( $special[ $key ] ) ) {
		return 'quirenote_sanitize_look_' . $special[ $key ];
	}
	if ( 'boolean' === $kind ) {
		return 'quirenote_sanitize_look_bool';
	}
	return 'integer' === $kind ? 'absint' : 'quirenote_sanitize_look_text';
}

/**
 * Sanitize how the header logo is shown.
 *
 * @param mixed $value Value.
 * @return string
 */
function quirenote_sanitize_look_logo_mode( $value ) {
	return 'logo' === $value ? 'logo' : '';
}

/**
 * Sanitize the logo width, in pixels (0 = automatic).
 *
 * @param mixed $value Value.
 * @return int
 */
function quirenote_sanitize_look_width( $value ) {
	return min( 600, absint( $value ) );
}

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
	if ( ! empty( $value ) ) {
		return array( $value, $post_id );
	}
	foreach ( get_post_ancestors( $post_id ) as $ancestor ) {
		if ( ! get_post_meta( $ancestor, 'quirenote_header_inherit', true ) ) {
			continue;
		}
		$value = get_post_meta( $ancestor, $key, true );
		if ( ! empty( $value ) ) {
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
		quirenote_page_logo_shown( false );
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
 * Whether a Site Logo block in the current header already shows the page's logo.
 *
 * @param bool|null $set True to mark it, false to reset, null to read.
 * @return bool
 */
function quirenote_page_logo_shown( $set = null ) {
	static $shown = false;
	if ( null !== $set ) {
		$shown = (bool) $set;
	}
	return $shown;
}

/**
 * The page's own header logo, if it has one (its own, or shared by a parent page).
 *
 * @return array|null Logo ID, dark logo ID, mode ('logo' = logo only), width.
 */
function quirenote_page_logo() {
	list( $logo, $from ) = quirenote_look_value( 'quirenote_logo' );
	$logo                = absint( $logo );
	if ( ! $logo || ! wp_attachment_is_image( $logo ) ) {
		return null;
	}
	$dark = absint( get_post_meta( $from, 'quirenote_logo_dark', true ) );
	return array(
		'id'    => $logo,
		'dark'  => $dark && wp_attachment_is_image( $dark ) ? $dark : 0,
		'mode'  => (string) get_post_meta( $from, 'quirenote_logo_mode', true ),
		'width' => absint( get_post_meta( $from, 'quirenote_logo_width', true ) ),
	);
}

/**
 * The page's logo as images: one for light mode, and one for dark mode if set.
 *
 * @param array  $logo  From quirenote_page_logo().
 * @param string $alt   Alternative text ('' when the name is next to it).
 * @param int    $width Width in pixels, 0 for the theme's default size.
 * @return string
 */
function quirenote_page_logo_html( $logo, $alt, $width ) {
	$attrs = array(
		'alt'      => $alt,
		'loading'  => false,
		'decoding' => 'async',
	);
	if ( $width ) {
		$attrs['style'] = 'width:' . $width . 'px;height:auto';
	}
	$html = wp_get_attachment_image( $logo['id'], 'medium', false, array_merge( $attrs, array( 'class' => 'qn-page-logo__img qn-page-logo__light' ) ) );
	if ( $logo['dark'] ) {
		$html .= wp_get_attachment_image( $logo['dark'], 'medium', false, array_merge( $attrs, array( 'class' => 'qn-page-logo__img qn-page-logo__dark' ) ) );
	}
	return '<span class="qn-page-logo' . ( $logo['dark'] ? ' has-dark-logo' : '' ) . '">' . $html . '</span>';
}

/**
 * The link of the header name: the page's own, or the site's.
 *
 * @return array|null array( URL, mark as current page ), or null to keep the site's link.
 */
function quirenote_header_link() {
	list( $name, $from ) = quirenote_look_value( 'quirenote_header_name' );
	if ( '' === $name ) {
		return null;
	}
	$own_link = get_post_meta( $from, 'quirenote_header_link', true );
	return array( $own_link ? $own_link : get_permalink( $from ), get_queried_object_id() === (int) $from && ! $own_link );
}

/**
 * Show the page's own logo in the header's Site Logo block.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function quirenote_render_page_logo_block( $content, $block ) {
	if ( ! quirenote_in_header() || '' === trim( $content ) ) {
		return $content;
	}
	$logo = quirenote_page_logo();
	if ( ! $logo ) {
		return $content;
	}
	list( $name ) = quirenote_look_value( 'quirenote_header_name' );
	$name         = '' !== $name ? $name : get_bloginfo( 'name' );
	$width        = $logo['width'] ? $logo['width'] : ( isset( $block['attrs']['width'] ) ? absint( $block['attrs']['width'] ) : 0 );
	$content      = preg_replace( '#<img\b[^>]*>#', quirenote_page_logo_html( $logo, $name, $width ), $content, 1 );
	$link         = quirenote_header_link();
	if ( $link ) {
		$tags = new WP_HTML_Tag_Processor( $content );
		if ( $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'href', esc_url( $link[0] ) );
			$tags->remove_attribute( 'rel' );
		}
		$content = $tags->get_updated_html();
	}
	quirenote_page_logo_shown( true );
	return $content;
}
add_filter( 'render_block_core/site-logo', 'quirenote_render_page_logo_block', 10, 2 );

/**
 * Show the page's own name and logo in the Site Title block of the header.
 *
 * @param string $content Block HTML.
 * @return string
 */
function quirenote_render_header_name( $content ) {
	if ( ! quirenote_in_header() || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
		return $content;
	}
	list( $name ) = quirenote_look_value( 'quirenote_header_name' );
	$logo         = quirenote_page_logo();
	if ( '' === $name && ! $logo ) {
		return $content;
	}
	$link = quirenote_header_link();
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $logo && $tags->next_tag() ) {
		$tags->add_class( 'qn-has-page-logo' );
		if ( 'logo' === $logo['mode'] ) {
			$tags->add_class( 'qn-logo-only' );
		}
	}
	if ( $link && $tags->next_tag( 'a' ) ) {
		$tags->set_attribute( 'href', esc_url( $link[0] ) );
		$tags->remove_attribute( 'rel' );
		if ( $link[1] ) {
			$tags->set_attribute( 'aria-current', 'page' );
		}
	}
	$content = $tags->get_updated_html();

	if ( ! preg_match( '#(<a\b[^>]*>)(.*?)(</a>)#s', $content, $match ) ) {
		return $content;
	}
	$text  = '' !== $name ? esc_html( $name ) : $match[2];
	$inner = $text;
	if ( $logo ) {
		$label = 'logo' === $logo['mode'] ? '<span class="screen-reader-text">' . $text . '</span>' : '<span class="qn-site-title__text">' . $text . '</span>';
		$inner = ( quirenote_page_logo_shown() ? '' : quirenote_page_logo_html( $logo, '', $logo['width'] ) ) . $label;
	}
	return str_replace( $match[0], $match[1] . $inner . $match[3], $content );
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
		array( 'wp-plugins', 'wp-editor', 'wp-edit-post', 'wp-block-editor', 'wp-components', 'wp-data', 'wp-core-data', 'wp-element', 'wp-i18n' ),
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
		. '.quirenote-look__logo{margin-bottom:16px}.quirenote-look__logo-preview{display:block;max-width:100%;max-height:80px;margin:0 0 8px;padding:8px;border-radius:4px;background:#f0f0f0}.quirenote-look__logo-preview.is-dark{background:#1e1e1e}.quirenote-look__logo-buttons{display:flex;gap:8px}'
		. '.quirenote-look__notice{margin:8px 0}.quirenote-look hr{margin:16px 0}.quirenote-look .components-base-control,.quirenote-look .components-radio-control{margin-bottom:12px}'
	);
}
add_action( 'enqueue_block_editor_assets', 'quirenote_enqueue_look_editor' );
