/* Code Crafted UI. No dependencies.
 * - Header: transparent at the top, sticky glass once scrolled; reading progress bar.
 * - Same-page links in the header and footer become #anchors, so the Page Jump
 *   Assistant plugin (if active) gives its soft jump; otherwise they are plain jumps.
 * - Highlights the nav item for the section in view.
 * - Shows the "ask or jump" box on long pages only (needs the plugin).
 * - Cmd/Ctrl+K focuses whichever search box is showing. */
( function () {
	var doc = document.documentElement;
	var body = document.body;
	var header = document.querySelector( '.site-header' );
	var bar = document.querySelector( '.site-header .reading-progress' );

	var onScroll = function () {
		var max = doc.scrollHeight - window.innerHeight;
		if ( header ) { header.classList.toggle( 'is-scrolled', window.scrollY > 8 ); }
		if ( bar ) { bar.style.setProperty( '--cc-progress', max > 0 ? Math.min( 1, window.scrollY / max ) : 0 ); }
	};
	onScroll();
	window.addEventListener( 'scroll', onScroll, { passive: true } );
	window.addEventListener( 'resize', onScroll );

	// Same-page links -> #id, so the plugin (or the browser) handles the jump.
	document.querySelectorAll( '.site-header a[href*="#"], footer a[href*="#"]' ).forEach( function ( a ) {
		var url;
		try { url = new URL( a.href, location.href ); } catch ( e ) { return; }
		if ( url.origin === location.origin && url.pathname === location.pathname && url.hash.length > 1 && document.getElementById( decodeURIComponent( url.hash.slice( 1 ) ) ) ) {
			a.setAttribute( 'href', url.hash );
		}
	} );

	// Close the mobile menu after choosing a same-page link.
	document.addEventListener( 'click', function ( e ) {
		var a = e.target.closest && e.target.closest( '.wp-block-navigation__responsive-container.is-menu-open a[href^="#"]' );
		if ( ! a ) { return; }
		var close = document.querySelector( '.wp-block-navigation__responsive-container.is-menu-open .wp-block-navigation__responsive-container-close' );
		if ( close ) { close.click(); }
	} );

	// Highlight the nav item for the section in view.
	var navLinks = Array.prototype.slice.call( document.querySelectorAll( '.cc-main-nav a[href^="#"]' ) );
	if ( navLinks.length && 'IntersectionObserver' in window ) {
		var byId = {};
		navLinks.forEach( function ( a ) { byId[ a.getAttribute( 'href' ).slice( 1 ) ] = a; } );
		var io = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( en ) {
				var a = byId[ en.target.id ];
				if ( a && en.isIntersecting ) {
					navLinks.forEach( function ( l ) { l.classList.remove( 'is-active-section' ); } );
					a.classList.add( 'is-active-section' );
				}
			} );
		}, { rootMargin: '-45% 0px -50% 0px' } );
		Object.keys( byId ).forEach( function ( id ) { var el = document.getElementById( id ); if ( el ) { io.observe( el ); } } );
	}

	// Ask box only on long pages with several sections.
	var ask = document.querySelector( '.site-header .pja-ask' );
	var checkLong = function () {
		if ( ! ask ) { return; }
		var sections = document.querySelectorAll( 'main section[id]' ).length;
		body.classList.toggle( 'cc-long', sections >= 3 && doc.scrollHeight > window.innerHeight * 2.2 );
	};
	checkLong();
	window.addEventListener( 'load', checkLong );

	// Keyboard hint and shortcut.
	var isMac = /Mac|iPhone|iPad/.test( navigator.platform || navigator.userAgent );
	var visibleField = function () {
		var f = body.classList.contains( 'cc-long' ) ? document.querySelector( '.site-header .pja-input' ) : document.querySelector( '.site-header .wp-block-search__input' );
		return f;
	};
	if ( window.matchMedia( '(hover: hover)' ).matches && ask ) { ask.setAttribute( 'data-hint', isMac ? '⌘K' : 'Ctrl K' ); }
	document.addEventListener( 'keydown', function ( e ) {
		if ( ( e.metaKey || e.ctrlKey ) && e.key.toLowerCase() === 'k' ) {
			var f = visibleField();
			if ( ! f ) { return; }
			e.preventDefault();
			var search = f.closest( '.wp-block-search' );
			if ( search && search.classList.contains( 'wp-block-search__searchfield-hidden' ) ) {
				var btn = search.querySelector( '.wp-block-search__button' );
				if ( btn ) { btn.click(); }
			}
			f.focus();
			if ( f.select ) { f.select(); }
		}
	} );
} )();

/* "On this page": built from the lesson's sections, so it always matches the content. */
( function () {
	var toc = document.querySelector( '.cc-toc' );
	if ( ! toc ) { return; }
	var secs = Array.prototype.slice.call( document.querySelectorAll( '.cc-lesson-body section[id]' ) );
	var links = [];
	secs.forEach( function ( s ) {
		var h = s.querySelector( 'h2, h3' );
		if ( ! h ) { return; }
		var a = document.createElement( 'a' );
		a.href = '#' + s.id;
		a.textContent = h.textContent.replace( /\s+/g, ' ' ).trim();
		toc.appendChild( a );
		links.push( a );
	} );
	if ( ! links.length || ! ( 'IntersectionObserver' in window ) ) { return; }
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( en ) {
			if ( ! en.isIntersecting ) { return; }
			links.forEach( function ( l ) { l.classList.toggle( 'is-active', l.getAttribute( 'href' ) === '#' + en.target.id ); } );
		} );
	}, { rootMargin: '-30% 0px -60% 0px' } );
	secs.forEach( function ( s ) { io.observe( s ); } );
} )();

/* Lesson bars sit over the hero: tell the CSS how tall the bar is. */
( function () {
	var bar = document.querySelector( '.site-header.cc-lesson-bar' );
	if ( ! bar ) { return; }
	var set = function () { document.documentElement.style.setProperty( '--cc-bar-h', bar.offsetHeight + 'px' ); };
	set();
	window.addEventListener( 'resize', set );
	window.addEventListener( 'load', set );
} )();
