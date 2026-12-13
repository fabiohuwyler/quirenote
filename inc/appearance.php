<?php
/**
 * Built-in dark mode: a setting in the Customizer, dark colors for every color style,
 * and an appearance toggle that visitors can use.
 *
 * @package Quirenote
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The color slugs that change between light and dark.
 *
 * @return string[]
 */
function quirenote_palette_slugs() {
	return array( 'base', 'surface', 'rule', 'muted', 'contrast', 'primary', 'secondary' );
}

/**
 * Whether the Dark Palette plugin handles dark mode instead of the theme.
 *
 * @return bool
 */
function quirenote_dark_palette_active() {
	return function_exists( 'dark_palette_default_colors' );
}

/**
 * How the site handles dark mode: "auto" (follow the device, visitors can switch),
 * "light" (never dark) or "dark" (always dark).
 *
 * @return string
 */
function quirenote_dark_mode() {
	if ( quirenote_dark_palette_active() ) {
		return 'plugin';
	}
	$mode = get_theme_mod( 'quirenote_dark_mode', 'auto' );
	return in_array( $mode, array( 'auto', 'light', 'dark' ), true ) ? $mode : 'auto';
}

/**
 * Relative luminance of a hex color, 0 (black) to 1 (white).
 *
 * @param string $hex Color like #a1b2c3.
 * @return float
 */
function quirenote_luminance( $hex ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( ! preg_match( '/^[0-9a-f]{6}$/i', $hex ) ) {
		return 1.0;
	}
	$out = array();
	foreach ( array( 0, 2, 4 ) as $i ) {
		$c     = hexdec( substr( $hex, $i, 2 ) ) / 255;
		$out[] = $c <= 0.03928 ? $c / 12.92 : pow( ( $c + 0.055 ) / 1.055, 2.4 );
	}
	return 0.2126 * $out[0] + 0.7152 * $out[1] + 0.0722 * $out[2];
}

/**
 * Mix two hex colors.
 *
 * @param string $a      First color.
 * @param string $b      Second color.
 * @param float  $amount Share of the second color, 0 to 1.
 * @return string
 */
function quirenote_mix( $a, $b, $amount ) {
	$a   = ltrim( $a, '#' );
	$b   = ltrim( $b, '#' );
	$out = '#';
	foreach ( array( 0, 2, 4 ) as $i ) {
		$out .= sprintf( '%02x', (int) round( hexdec( substr( $a, $i, 2 ) ) * ( 1 - $amount ) + hexdec( substr( $b, $i, 2 ) ) * $amount ) );
	}
	return $out;
}

/**
 * Turn a theme.json palette list into slug => color.
 *
 * @param array $palette Palette entries.
 * @return array
 */
function quirenote_palette_map( $palette ) {
	$map = array();
	foreach ( (array) $palette as $entry ) {
		if ( isset( $entry['slug'], $entry['color'] ) && in_array( $entry['slug'], quirenote_palette_slugs(), true ) ) {
			$map[ $entry['slug'] ] = $entry['color'];
		}
	}
	return $map;
}

/**
 * The color schemes: the default one from theme.json and each color style, each with
 * a light and a dark palette. Dark-first styles (Moss, Basalt) stay dark in both.
 *
 * @return array slug => array( title, light, dark ).
 */
function quirenote_color_schemes() {
	static $schemes = null;
	if ( null !== $schemes ) {
		return $schemes;
	}
	$dir     = get_template_directory();
	$base    = wp_json_file_decode( $dir . '/theme.json', array( 'associative' => true ) );
	$default = quirenote_palette_map( $base['settings']['color']['palette'] );
	$schemes = array(
		'sand' => array(
			'title' => __( 'Sand', 'quirenote' ),
			'light' => $default,
			'dark'  => $base['settings']['custom']['darkPalette'],
		),
	);
	foreach ( glob( $dir . '/styles/*.json' ) as $file ) {
		$data = wp_json_file_decode( $file, array( 'associative' => true ) );
		if ( empty( $data['settings']['color']['palette'] ) ) {
			continue;
		}
		$light = quirenote_palette_map( $data['settings']['color']['palette'] );
		$dark  = isset( $data['settings']['custom']['darkPalette'] ) ? $data['settings']['custom']['darkPalette'] : $schemes['sand']['dark'];
		if ( isset( $light['base'] ) && quirenote_luminance( $light['base'] ) < 0.2 ) {
			$dark = $light;
		}
		$schemes[ basename( $file, '.json' ) ] = array(
			'title' => isset( $data['title'] ) ? $data['title'] : basename( $file, '.json' ),
			'light' => $light,
			'dark'  => $dark,
		);
	}
	return $schemes;
}

/**
 * The palettes of the site as it is set up now (the color style chosen in the Site
 * Editor, and any colors changed there).
 *
 * @return array array( light, dark ).
 */
function quirenote_site_palettes() {
	$light = quirenote_palette_map( wp_get_global_settings( array( 'color', 'palette', 'theme' ) ) );
	$dark  = (array) wp_get_global_settings( array( 'custom', 'darkPalette' ) );
	$dark  = array_intersect_key( $dark, array_flip( quirenote_palette_slugs() ) );
	if ( isset( $light['base'] ) && quirenote_luminance( $light['base'] ) < 0.2 ) {
		$dark = $light;
	}
	if ( ! $dark ) {
		$dark = quirenote_color_schemes()['sand']['dark'];
	}
	return array( $light, $dark );
}

/**
 * CSS custom properties for a palette.
 *
 * @param array $palette slug => color.
 * @return string
 */
function quirenote_palette_vars( $palette ) {
	$css = '';
	foreach ( $palette as $slug => $color ) {
		if ( in_array( $slug, quirenote_palette_slugs(), true ) && preg_match( '/^#[0-9a-f]{3,8}$/i', $color ) ) {
			$css .= '--wp--preset--color--' . $slug . ':' . $color . ';';
		}
	}
	return $css;
}

/**
 * The CSS that switches colors for light and dark.
 *
 * @param array|null $light Light palette to force (a page's own colors), or null to keep the site's.
 * @param array      $dark  Dark palette.
 * @return string
 */
function quirenote_appearance_css( $light, $dark ) {
	$mode = quirenote_dark_mode();
	$css  = '';
	if ( $light ) {
		$css .= 'html:root{' . quirenote_palette_vars( $light ) . '}';
	}
	// Highlights from the Inkaside plugin get a fainter marker on dark pages.
	$extra = '--marginalia-ink:42%;';
	// A page's own dark mode logo replaces its light one.
	$logo = '{s} .qn-page-logo.has-dark-logo .qn-page-logo__light{display:none}{s} .qn-page-logo.has-dark-logo .qn-page-logo__dark{display:inline-block}';
	if ( 'dark' === $mode ) {
		$css .= 'html:root:root{color-scheme:dark;' . quirenote_palette_vars( $dark ) . '}';
		$css .= 'html:root:root mark.marginalia-highlight{' . $extra . '}';
		$css .= str_replace( '{s}', 'html:root:root', $logo );
	} elseif ( 'auto' === $mode ) {
		$vars = quirenote_palette_vars( $dark );
		$css .= '@media (prefers-color-scheme:dark){html:root:not([data-qn-appearance="light"]){color-scheme:dark;' . $vars . '}html:root:not([data-qn-appearance="light"]) mark.marginalia-highlight{' . $extra . '}' . str_replace( '{s}', 'html:root:not([data-qn-appearance="light"])', $logo ) . '}';
		$css .= 'html:root[data-qn-appearance="dark"]{color-scheme:dark;' . $vars . '}html:root[data-qn-appearance="dark"] mark.marginalia-highlight{' . $extra . '}' . str_replace( '{s}', 'html:root[data-qn-appearance="dark"]', $logo );
	}
	return $css;
}

/**
 * Print the dark mode colors, and the page's own colors when it has any.
 */
function quirenote_enqueue_appearance() {
	if ( 'plugin' === quirenote_dark_mode() ) {
		return;
	}
	list( $light, $dark ) = quirenote_site_palettes();
	$own                  = function_exists( 'quirenote_page_palettes' ) ? quirenote_page_palettes( $light, $dark ) : null;
	if ( $own ) {
		list( $light, $dark ) = $own;
	} else {
		$light = null;
	}
	wp_add_inline_style( 'quirenote-style', quirenote_appearance_css( $light, $dark ) );

	if ( 'auto' === quirenote_dark_mode() ) {
		wp_enqueue_script(
			'quirenote-appearance',
			get_template_directory_uri() . '/assets/js/appearance.js',
			array(),
			wp_get_theme( get_template() )->get( 'Version' ),
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);
	}
}
add_action( 'wp_enqueue_scripts', 'quirenote_enqueue_appearance', 20 );

/**
 * Apply the visitor's choice before the page is drawn, so it never flashes light.
 */
function quirenote_appearance_boot_script() {
	if ( 'auto' !== quirenote_dark_mode() ) {
		return;
	}
	$script = '(function(){var d=document.documentElement,k="quirenote-appearance",p="auto",m=window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)");'
		. 'try{p=localStorage.getItem(k)||"auto";}catch(e){}'
		. 'function a(){var dark=p==="dark"||(p==="auto"&&!!m&&m.matches);d.setAttribute("data-qn-appearance",dark?"dark":"light");d.setAttribute("data-qn-preference",p);}'
		. 'd.className+=" qn-js";a();if(m&&m.addEventListener){m.addEventListener("change",a);}'
		. 'window.quirenoteAppearance={get:function(){return p;},set:function(v){p=v==="light"||v==="dark"?v:"auto";try{if(p==="auto"){localStorage.removeItem(k);}else{localStorage.setItem(k,p);}}catch(e){}a();document.dispatchEvent(new CustomEvent("quirenote:appearance",{detail:p}));}};})();';
	wp_print_inline_script_tag( $script, array( 'id' => 'quirenote-appearance-boot' ) );
}
add_action( 'wp_head', 'quirenote_appearance_boot_script', 1 );

/**
 * Icons for the toggle.
 *
 * @param string $name light, dark or auto.
 * @return string
 */
function quirenote_appearance_icon( $name ) {
	$paths = array(
		'light' => '<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M5.3 18.7l1.4-1.4M17.3 6.7l1.4-1.4"/>',
		'dark'  => '<path d="M19.5 14.5A8 8 0 0 1 9.5 4.5a8 8 0 1 0 10 10z"/>',
		'auto'  => '<rect x="3" y="4.5" width="18" height="12" rx="2"/><path d="M8.5 20h7M12 16.5V20"/>',
	);
	return '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $paths[ $name ] . '</svg>';
}

/**
 * Turn the "Appearance toggle" group into real buttons on the front end. The three
 * paragraphs inside the group are the button labels, so they can be renamed.
 *
 * @param string $content Block HTML.
 * @param array  $block   Parsed block.
 * @return string
 */
function quirenote_render_appearance_toggle( $content, $block ) {
	$class = isset( $block['attrs']['className'] ) ? (string) $block['attrs']['className'] : '';
	if ( empty( $block['blockName'] ) || 'core/group' !== $block['blockName'] || false === strpos( ' ' . $class . ' ', ' qn-appearance-toggle ' ) ) {
		return $content;
	}
	if ( 'auto' !== quirenote_dark_mode() ) {
		return '';
	}
	$defaults = array(
		'light' => __( 'Light', 'quirenote' ),
		'dark'  => __( 'Dark', 'quirenote' ),
		'auto'  => __( 'Automatic', 'quirenote' ),
	);
	$labels   = array();
	foreach ( (array) $block['innerBlocks'] as $inner ) {
		$text = trim( wp_strip_all_tags( isset( $inner['innerHTML'] ) ? $inner['innerHTML'] : '' ) );
		if ( '' !== $text ) {
			$labels[] = $text;
		}
	}
	// What the buttons show, set in the block settings: icons (default), text, or both.
	$show = 'icons';
	if ( false !== strpos( ' ' . $class . ' ', ' qn-toggle--text ' ) ) {
		$show = 'text';
	} elseif ( false !== strpos( ' ' . $class . ' ', ' qn-toggle--both ' ) ) {
		$show = 'both';
	}
	$html = '';
	$i    = 0;
	foreach ( $defaults as $value => $label ) {
		$label = isset( $labels[ $i ] ) ? $labels[ $i ] : $label;
		++$i;
		$icon  = 'text' === $show ? '' : quirenote_appearance_icon( $value );
		$text  = 'icons' === $show ? '<span class="screen-reader-text">' . esc_html( $label ) . '</span>' : '<span class="qn-appearance-toggle__label">' . esc_html( $label ) . '</span>';
		$title = 'icons' === $show ? ' title="' . esc_attr( $label ) . '"' : '';
		$html .= '<button type="button" class="qn-appearance-toggle__button" data-qn-appearance-value="' . esc_attr( $value ) . '" aria-pressed="' . ( 'auto' === $value ? 'true' : 'false' ) . '"' . $title . '>' . $icon . $text . '</button>';
	}
	// Keep classes that WordPress or the user added to the group: block visibility
	// (wp-block-hidden-mobile and so on) and any additional CSS classes.
	$classes = array( 'qn-appearance-toggle' );
	foreach ( preg_split( '/\s+/', $class ) as $extra ) {
		if ( '' !== $extra && 'qn-appearance-toggle' !== $extra ) {
			$classes[] = $extra;
		}
	}
	$tags = new WP_HTML_Tag_Processor( $content );
	if ( $tags->next_tag() ) {
		foreach ( (array) $tags->class_list() as $existing ) {
			if ( 0 === strpos( $existing, 'wp-block-hidden-' ) ) {
				$classes[] = $existing;
			}
		}
	}
	$classes = array_unique( $classes );

	return '<div class="' . esc_attr( implode( ' ', $classes ) ) . '" role="group" aria-label="' . esc_attr__( 'Color mode', 'quirenote' ) . '">' . $html . '</div>';
}
// Early, so that WordPress block supports such as "Hide on mobile" still apply to the result.
add_filter( 'render_block', 'quirenote_render_appearance_toggle', 5, 2 );

/**
 * The Dark mode setting in Appearance > Customize.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function quirenote_customize_dark_mode( $wp_customize ) {
	$wp_customize->add_section(
		'quirenote_dark_mode',
		array(
			'title'       => __( 'Dark mode', 'quirenote' ),
			'priority'    => 30,
			'description' => quirenote_dark_palette_active()
				? __( 'The Dark Palette plugin is active and handles dark mode. Deactivate it to use the theme’s own dark mode.', 'quirenote' )
				: __( 'Each color style comes with matching dark colors. To let visitors switch, add the Appearance toggle pattern to your header or footer in the Site Editor.', 'quirenote' ),
		)
	);
	$wp_customize->add_setting(
		'quirenote_dark_mode',
		array(
			'default'           => 'auto',
			'sanitize_callback' => 'quirenote_sanitize_dark_mode',
		)
	);
	$wp_customize->add_control(
		'quirenote_dark_mode',
		array(
			'section' => 'quirenote_dark_mode',
			'label'   => __( 'When should the site be dark?', 'quirenote' ),
			'type'    => 'radio',
			'choices' => array(
				'auto'  => __( 'Follow the visitor’s device. The Appearance toggle lets them switch.', 'quirenote' ),
				'light' => __( 'Never. Always light, and the toggle is hidden.', 'quirenote' ),
				'dark'  => __( 'Always dark, and the toggle is hidden.', 'quirenote' ),
			),
		)
	);
}
add_action( 'customize_register', 'quirenote_customize_dark_mode' );

/**
 * Keep the dark mode setting to the known values.
 *
 * @param string $value Setting.
 * @return string
 */
function quirenote_sanitize_dark_mode( $value ) {
	return in_array( $value, array( 'auto', 'light', 'dark' ), true ) ? $value : 'auto';
}

/**
 * A direct link to the Dark mode setting under Appearance.
 */
function quirenote_customize_menu() {
	if ( current_user_can( 'customize' ) ) {
		add_theme_page( __( 'Dark mode', 'quirenote' ), __( 'Dark mode', 'quirenote' ), 'edit_theme_options', esc_url( admin_url( 'customize.php?autofocus[section]=quirenote_dark_mode' ) ) );
	}
}
add_action( 'admin_menu', 'quirenote_customize_menu' );

/**
 * Editor: a "Show" setting for the Appearance toggle (icons, text, or both).
 */
function quirenote_enqueue_toggle_editor() {
	wp_enqueue_script(
		'quirenote-toggle-editor',
		get_template_directory_uri() . '/assets/js/toggle-editor.js',
		array( 'wp-hooks', 'wp-compose', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ),
		wp_get_theme( get_template() )->get( 'Version' ),
		true
	);
	wp_set_script_translations( 'quirenote-toggle-editor', 'quirenote' );
}
add_action( 'enqueue_block_editor_assets', 'quirenote_enqueue_toggle_editor' );
