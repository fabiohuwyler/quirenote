/**
 * Quirenote appearance toggle: light, dark or follow the device.
 */
( function () {
	'use strict';
	var api = window.quirenoteAppearance;
	if ( ! api ) {
		return;
	}
	var buttons = document.querySelectorAll( '.qn-appearance-toggle__button' );
	function sync() {
		var current = api.get();
		buttons.forEach( function ( button ) {
			button.setAttribute( 'aria-pressed', button.getAttribute( 'data-qn-appearance-value' ) === current ? 'true' : 'false' );
		} );
	}
	buttons.forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			api.set( button.getAttribute( 'data-qn-appearance-value' ) );
		} );
	} );
	document.addEventListener( 'quirenote:appearance', sync );
	sync();
}() );
