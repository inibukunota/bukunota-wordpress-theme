( function () {
	'use strict';

	const nav = document.querySelector( '.site-nav' );
	if ( ! nav ) {
		return;
	}

	const toggle = nav.querySelector( '.menu-toggle' );
	const menu = nav.querySelector( '.primary-menu' );
	if ( ! toggle || ! menu ) {
		return;
	}

	toggle.addEventListener( 'click', function () {
		const isOpen = nav.classList.toggle( 'is-open' );
		toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
	} );

	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
			nav.classList.remove( 'is-open' );
			toggle.setAttribute( 'aria-expanded', 'false' );
			toggle.focus();
		}
	} );
} )();
