/**
 * Quirenote: line asides up with the paragraph they follow.
 *
 * On wide screens, asides float into the right margin. CSS alone starts each one
 * below the paragraph it follows; this nudges it up so it starts level with that
 * paragraph, without letting two asides overlap. Without JavaScript the asides
 * still sit in the margin, just a little lower.
 */
( function () {
	'use strict';

	var wide = window.matchMedia( '(min-width: 72em)' );
	var GAP = 16;
	var frame = 0;

	function place() {
		var asides = document.querySelectorAll( '.qn-sheet .is-style-qn-aside' );
		var lastBottom = -Infinity;
		var i, aside, prev, top, want;

		frame = 0;

		for ( i = 0; i < asides.length; i++ ) {
			asides[ i ].style.removeProperty( 'transform' );
		}
		if ( ! wide.matches ) {
			return;
		}
		for ( i = 0; i < asides.length; i++ ) {
			aside = asides[ i ];
			if ( window.getComputedStyle( aside ).float !== 'right' ) {
				continue;
			}
			prev = aside.previousElementSibling;
			top = aside.getBoundingClientRect().top;
			want = prev ? prev.getBoundingClientRect().top : top;
			want = Math.max( want, lastBottom + GAP );
			if ( Math.abs( want - top ) > 0.5 ) {
				aside.style.transform = 'translateY(' + Math.round( want - top ) + 'px)';
			}
			lastBottom = want + aside.offsetHeight;
		}
	}

	function schedule() {
		if ( ! frame ) {
			frame = window.requestAnimationFrame( place );
		}
	}

	function init() {
		if ( ! document.querySelector( '.qn-sheet .is-style-qn-aside' ) ) {
			return;
		}
		place();
		window.addEventListener( 'resize', schedule );
		if ( wide.addEventListener ) {
			wide.addEventListener( 'change', schedule );
		}
		if ( document.fonts && document.fonts.ready ) {
			document.fonts.ready.then( schedule );
		}
		window.addEventListener( 'load', schedule );
		if ( window.ResizeObserver ) {
			new window.ResizeObserver( schedule ).observe( document.querySelector( '.qn-sheet' ) );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
