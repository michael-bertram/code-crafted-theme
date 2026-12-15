/* Code Crafted UI: header scroll state and a keyboard shortcut for search. No dependencies. */
( function () {
	var header = document.querySelector( '.site-header' );
	var onScroll = function () { if ( header ) { header.classList.toggle( 'is-scrolled', window.scrollY > 8 ); } };
	onScroll();
	window.addEventListener( 'scroll', onScroll, { passive: true } );

	var field = document.querySelector( '.site-header .wp-block-search__input' );
	var wrap = document.querySelector( '.site-header .wp-block-search__inside-wrapper' );
	if ( ! field ) { return; }
	var isMac = /Mac|iPhone|iPad/.test( navigator.platform || navigator.userAgent );
	if ( wrap && window.matchMedia( '(hover: hover)' ).matches ) { wrap.setAttribute( 'data-hint', isMac ? '⌘K' : 'Ctrl K' ); }
	document.addEventListener( 'keydown', function ( e ) {
		if ( ( e.metaKey || e.ctrlKey ) && e.key.toLowerCase() === 'k' ) { e.preventDefault(); field.focus(); field.select(); }
	} );
} )();
