/**
 * Quirenote: the Page look panel (color scheme, accent color, header name).
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var useEffect = wp.element.useEffect;
	var __ = wp.i18n.__;
	var c = wp.components;
	var data = wp.data;
	var config = window.quirenoteLook || { schemes: [], site: {} };
	var Panel = ( wp.editor && wp.editor.PluginDocumentSettingPanel ) || ( wp.editPost && wp.editPost.PluginDocumentSettingPanel );
	if ( ! Panel ) {
		return;
	}

	function luminance( hex ) {
		var m = /^#?([0-9a-f]{6})$/i.exec( hex || '' );
		if ( ! m ) {
			return 1;
		}
		return [ 0, 2, 4 ].map( function ( i ) {
			var v = parseInt( m[ 1 ].substr( i, 2 ), 16 ) / 255;
			return v <= 0.03928 ? v / 12.92 : Math.pow( ( v + 0.055 ) / 1.055, 2.4 );
		} ).reduce( function ( sum, v, i ) {
			return sum + v * [ 0.2126, 0.7152, 0.0722 ][ i ];
		}, 0 );
	}
	function contrast( a, b ) {
		var x = luminance( a ), y = luminance( b );
		return ( Math.max( x, y ) + 0.05 ) / ( Math.min( x, y ) + 0.05 );
	}
	function schemeBySlug( slug ) {
		return config.schemes.filter( function ( s ) {
			return s.slug === slug;
		} )[ 0 ];
	}
	function palette( meta ) {
		var scheme = schemeBySlug( meta.quirenote_scheme );
		var colors = Object.assign( {}, scheme ? scheme.light : config.site );
		if ( meta.quirenote_accent ) {
			colors.primary = meta.quirenote_accent;
		}
		return colors;
	}

	/** Show the page's colors in the editor canvas. */
	function preview( meta ) {
		var css = '';
		if ( meta.quirenote_scheme || meta.quirenote_accent ) {
			var colors = palette( meta );
			css = '.editor-styles-wrapper{' + Object.keys( colors ).map( function ( slug ) {
				return '--wp--preset--color--' + slug + ':' + colors[ slug ] + ';';
			} ).join( '' ) + '}';
		}
		var frame = document.querySelector( 'iframe[name="editor-canvas"]' );
		var docs = [ document ];
		if ( frame && frame.contentDocument ) {
			docs.push( frame.contentDocument );
		}
		docs.forEach( function ( doc ) {
			var tag = doc.getElementById( 'quirenote-look-preview' );
			if ( ! tag && doc.head ) {
				tag = doc.createElement( 'style' );
				tag.id = 'quirenote-look-preview';
				doc.head.appendChild( tag );
			}
			if ( tag && tag.textContent !== css ) {
				tag.textContent = css;
			}
		} );
	}

	function Swatch( props ) {
		var colors = props.colors;
		return el(
			'span',
			{ className: 'quirenote-look-swatch', 'aria-hidden': true, style: { background: colors.base, borderColor: colors.rule || colors.surface } },
			el( 'i', { style: { background: colors.contrast } } ),
			el( 'i', { style: { background: colors.primary } } ),
			el( 'i', { style: { background: colors.secondary } } )
		);
	}


	/** Choose, replace or remove an image from the Media Library. */
	function LogoPicker( props ) {
		var media = data.useSelect( function ( select ) {
			return props.value ? select( 'core' ).getMedia( props.value, { context: 'view' } ) : null;
		}, [ props.value ] );
		var MediaUpload = wp.blockEditor && wp.blockEditor.MediaUpload;
		var MediaUploadCheck = ( wp.blockEditor && wp.blockEditor.MediaUploadCheck ) || Fragment;
		if ( ! MediaUpload ) {
			return null;
		}
		var thumb = media && ( ( media.media_details && media.media_details.sizes && media.media_details.sizes.medium && media.media_details.sizes.medium.source_url ) || media.source_url );
		return el(
			'div',
			{ className: 'quirenote-look__logo' },
			el( 'p', { className: 'quirenote-look__label' }, props.label ),
			thumb ? el( 'img', { src: thumb, alt: '', className: 'quirenote-look__logo-preview' + ( props.dark ? ' is-dark' : '' ) } ) : null,
			el(
				MediaUploadCheck,
				null,
				el( MediaUpload, {
					allowedTypes: [ 'image' ],
					value: props.value || undefined,
					onSelect: function ( item ) {
						props.onChange( item && item.id ? item.id : 0 );
					},
					render: function ( upload ) {
						return el(
							'div',
							{ className: 'quirenote-look__logo-buttons' },
							el( c.Button, { variant: 'secondary', size: 'compact', onClick: upload.open }, props.value ? __( 'Replace', 'quirenote' ) : __( 'Choose image', 'quirenote' ) ),
							props.value
								? el( c.Button, { variant: 'tertiary', size: 'compact', isDestructive: true, onClick: function () {
										props.onChange( 0 );
								  } }, __( 'Remove', 'quirenote' ) )
								: null
						);
					},
				} )
			),
			props.help ? el( 'p', { className: 'components-base-control__help' }, props.help ) : null
		);
	}

	function LookPanel() {
		var postType = data.useSelect( function ( select ) {
			return select( 'core/editor' ).getCurrentPostType();
		}, [] );
		var entity = wp.coreData.useEntityProp( 'postType', postType, 'meta' );
		var meta = entity[ 0 ] || {};
		var setMeta = entity[ 1 ];
		var themeColors = data.useSelect( function ( select ) {
			var settings = select( 'core/block-editor' ).getSettings();
			return ( settings && settings.colors ) || [];
		}, [] );

		useEffect( function () {
			preview( meta );
			var timer = setInterval( function () {
				preview( meta );
			}, 1500 );
			return function () {
				clearInterval( timer );
			};
		}, [ meta.quirenote_scheme, meta.quirenote_accent ] );

		if ( ! meta || typeof meta.quirenote_scheme === 'undefined' ) {
			return null;
		}
		function set( key, value ) {
			var next = {};
			next[ key ] = value;
			setMeta( Object.assign( {}, meta, next ) );
		}

		var colors = palette( meta );
		var ratio = meta.quirenote_accent ? contrast( meta.quirenote_accent, colors.base ) : 99;
		var schemeOptions = [ { slug: '', title: __( 'Site default', 'quirenote' ), light: config.site } ].concat( config.schemes );

		return el(
			Panel,
			{ name: 'quirenote-page-look', title: __( 'Page look', 'quirenote' ), className: 'quirenote-look' },
			el( 'p', { className: 'quirenote-look__label' }, __( 'Color scheme', 'quirenote' ) ),
			el(
				'div',
				{ className: 'quirenote-look__schemes', role: 'radiogroup', 'aria-label': __( 'Color scheme', 'quirenote' ) },
				schemeOptions.map( function ( scheme ) {
					var current = ( meta.quirenote_scheme || '' ) === scheme.slug;
					return el(
						c.Button,
						{
							key: scheme.slug || 'default',
							role: 'radio',
							'aria-checked': current,
							className: 'quirenote-look__scheme' + ( current ? ' is-current' : '' ),
							onClick: function () {
								set( 'quirenote_scheme', scheme.slug );
							},
						},
						el( Swatch, { colors: scheme.light } ),
						el( 'span', null, scheme.title )
					);
				} )
			),
			el( 'p', { className: 'quirenote-look__label' }, __( 'Accent color', 'quirenote' ) ),
			el( c.ColorPalette, {
				colors: themeColors,
				value: meta.quirenote_accent || undefined,
				enableAlpha: false,
				clearable: true,
				onChange: function ( value ) {
					set( 'quirenote_accent', value && /^#[0-9a-f]{3,6}$/i.test( value ) ? value : '' );
				},
			} ),
			ratio < 3
				? el( c.Notice, { status: 'warning', isDismissible: false, className: 'quirenote-look__notice' }, __( 'This color is hard to see on the page background. Links and buttons may be difficult to read.', 'quirenote' ) )
				: null,
			el( 'p', { className: 'components-base-control__help' }, __( 'Links, buttons, labels and markers use the accent color. In dark mode it gets a little lighter.', 'quirenote' ) ),
			el( 'hr' ),
			el( c.TextControl, {
				label: __( 'Name in the header', 'quirenote' ),
				help: __( 'Shown instead of the site title on this page, for example the name of a newsletter or a series. Leave empty to show the site title.', 'quirenote' ),
				placeholder: config.siteName,
				value: meta.quirenote_header_name || '',
				onChange: function ( value ) {
					set( 'quirenote_header_name', value );
				},
				__nextHasNoMarginBottom: true,
			} ),
			meta.quirenote_header_name
				? el( c.TextControl, {
						label: __( 'Header name links to', 'quirenote' ),
						help: __( 'Leave empty to link to this page.', 'quirenote' ),
						type: 'url',
						value: meta.quirenote_header_link || '',
						onChange: function ( value ) {
							set( 'quirenote_header_link', value );
						},
						__nextHasNoMarginBottom: true,
				  } )
				: null,
			el( 'hr' ),
			el( LogoPicker, {
				label: __( 'Logo in the header', 'quirenote' ),
				value: meta.quirenote_logo,
				help: __( 'Shown instead of the site logo, or in front of the name. The alt text comes from the Media Library.', 'quirenote' ),
				onChange: function ( id ) {
					set( 'quirenote_logo', id );
				},
			} ),
			meta.quirenote_logo
				? el(
						Fragment,
						null,
						el( LogoPicker, {
							label: __( 'Logo for dark mode', 'quirenote' ),
							value: meta.quirenote_logo_dark,
							dark: true,
							help: __( 'Optional. Used when the site is dark, for example a light version of your logo.', 'quirenote' ),
							onChange: function ( id ) {
								set( 'quirenote_logo_dark', id );
							},
						} ),
						el( c.RadioControl, {
							label: __( 'Show', 'quirenote' ),
							selected: meta.quirenote_logo_mode === 'logo' ? 'logo' : '',
							options: [
								{ label: __( 'Logo and name', 'quirenote' ), value: '' },
								{ label: __( 'Logo only', 'quirenote' ), value: 'logo' },
							],
							onChange: function ( value ) {
								set( 'quirenote_logo_mode', value );
							},
						} ),
						el( c.RangeControl, {
							label: __( 'Logo width (pixels)', 'quirenote' ),
							help: __( 'Leave at 0 for the theme’s size.', 'quirenote' ),
							value: meta.quirenote_logo_width || 0,
							min: 0,
							max: 400,
							step: 4,
							onChange: function ( value ) {
								set( 'quirenote_logo_width', value || 0 );
							},
							__nextHasNoMarginBottom: true,
						} )
				  )
				: null,
			config.hierarchical
				? el( c.ToggleControl, {
						label: __( 'Use for child pages too', 'quirenote' ),
						help: __( 'Pages below this one get the same colors, header name and logo, unless they have their own.', 'quirenote' ),
						checked: !! meta.quirenote_header_inherit,
						onChange: function ( value ) {
							set( 'quirenote_header_inherit', value );
						},
						__nextHasNoMarginBottom: true,
				  } )
				: null
		);
	}

	wp.plugins.registerPlugin( 'quirenote-page-look', { render: LookPanel } );
}( window.wp ) );
