/**
 * Quirenote: "Show" setting for the Appearance toggle in the block settings.
 */
( function ( wp ) {
	'use strict';
	var el = wp.element.createElement;
	var __ = wp.i18n.__;

	function classes( className ) {
		return ( className || '' ).split( /\s+/ ).filter( Boolean );
	}
	function currentMode( className ) {
		var list = classes( className );
		if ( list.indexOf( 'qn-toggle--text' ) !== -1 ) {
			return 'text';
		}
		if ( list.indexOf( 'qn-toggle--both' ) !== -1 ) {
			return 'both';
		}
		return 'icons';
	}

	var withToggleSetting = wp.compose.createHigherOrderComponent( function ( BlockEdit ) {
		return function ( props ) {
			if ( props.name !== 'core/group' || classes( props.attributes.className ).indexOf( 'qn-appearance-toggle' ) === -1 ) {
				return el( BlockEdit, props );
			}
			return el(
				wp.element.Fragment,
				null,
				el( BlockEdit, props ),
				el(
					wp.blockEditor.InspectorControls,
					null,
					el(
						wp.components.PanelBody,
						{ title: __( 'Appearance toggle', 'quirenote' ), initialOpen: true },
						el( wp.components.RadioControl, {
							label: __( 'Buttons show', 'quirenote' ),
							selected: currentMode( props.attributes.className ),
							options: [
								{ label: __( 'Icons', 'quirenote' ), value: 'icons' },
								{ label: __( 'Text', 'quirenote' ), value: 'text' },
								{ label: __( 'Icons and text', 'quirenote' ), value: 'both' },
							],
							onChange: function ( mode ) {
								var list = classes( props.attributes.className ).filter( function ( c ) {
									return c !== 'qn-toggle--text' && c !== 'qn-toggle--both';
								} );
								if ( mode !== 'icons' ) {
									list.push( 'qn-toggle--' + mode );
								}
								props.setAttributes( { className: list.join( ' ' ) } );
							},
						} ),
						el( 'p', { className: 'components-base-control__help' }, __( 'The three paragraphs are the labels. With icons only, screen readers still read them.', 'quirenote' ) )
					)
				)
			);
		};
	}, 'quirenoteToggleSetting' );

	wp.hooks.addFilter( 'editor.BlockEdit', 'quirenote/appearance-toggle-setting', withToggleSetting );
}( window.wp ) );
