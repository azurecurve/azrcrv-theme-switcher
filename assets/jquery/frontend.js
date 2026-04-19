/**
 * Theme Switcher — front-end progressive enhancement.
 *
 * When JS is available:
 *  - Hides the no-JS submit button inside each dropdown switcher.
 *  - Wires up the <select> change event to navigate immediately.
 *
 * This is intentionally plain JS with a jQuery wrapper only because
 * ClassicPress loads jQuery by default; no jQuery-specific APIs are used.
 *
 * @since 2.0.0
 */
( function () {
	'use strict';

	function init() {
		var wrappers = document.querySelectorAll( '[data-azrcrv-ts="wrapper"].azrcrv-ts-switcher--dropdown' );

		if ( ! wrappers.length ) {
			return;
		}

		wrappers.forEach( function ( wrapper ) {
			var select = wrapper.querySelector( '.azrcrv-ts-select' );
			var submit = wrapper.querySelector( '.azrcrv-ts-submit' );

			if ( ! select ) {
				return;
			}

			// Hide the fallback submit button.
			if ( submit ) {
				submit.classList.add( 'azrcrv-ts-js-hidden' );
			}

			// Navigate immediately when the selection changes.
			select.addEventListener( 'change', function () {
				var url = this.options[ this.selectedIndex ].value;
				if ( url ) {
					window.location.href = url;
				}
			} );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
