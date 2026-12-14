/**
 * Barbel Editorial — small progressive enhancements.
 * No dependencies. Everything degrades gracefully without JavaScript.
 */
( function () {
	'use strict';

	/* ---- Mobile menu ---- */
	var toggle = document.querySelector( '.nav-toggle' );
	var panel = document.getElementById( 'mobile-panel' );

	function setMenu( open ) {
		if ( ! toggle || ! panel ) {
			return;
		}
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		panel.hidden = ! open;
	}

	if ( toggle && panel ) {
		toggle.addEventListener( 'click', function () {
			setMenu( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' && ! panel.hidden ) {
				setMenu( false );
				toggle.focus();
			}
		} );
		window.addEventListener( 'resize', function () {
			if ( window.innerWidth >= 1024 ) {
				setMenu( false );
			}
		} );
	}

	/* ---- Cmd/Ctrl + K focuses the header search ---- */
	var searchInput = document.getElementById( 'header-search-input' );
	var kbd = document.querySelector( '[data-kbd]' );
	var isMac = /Mac|iPhone|iPad/i.test( navigator.platform || navigator.userAgent || '' );

	if ( kbd && ! isMac ) {
		kbd.textContent = 'Ctrl K';
	}
	if ( searchInput ) {
		document.addEventListener( 'keydown', function ( e ) {
			if ( ( e.metaKey || e.ctrlKey ) && e.key.toLowerCase() === 'k' ) {
				// Only hijack the shortcut when the field is actually visible.
				if ( searchInput.offsetParent !== null ) {
					e.preventDefault();
					searchInput.focus();
					searchInput.select();
				}
			}
		} );
	}

	/* ---- Live clocks in the context strip ---- */
	var clocks = document.querySelectorAll( '.strip__clock[data-tz]' );

	function tickClocks() {
		clocks.forEach( function ( el ) {
			var time = el.querySelector( '.js-clock' );
			if ( ! time ) {
				return;
			}
			try {
				time.textContent = new Intl.DateTimeFormat( 'en-GB', {
					hour: '2-digit',
					minute: '2-digit',
					hour12: false,
					timeZone: el.getAttribute( 'data-tz' )
				} ).format( new Date() );
			} catch ( err ) {
				/* Unknown timezone: keep the server-rendered time. */
			}
		} );
	}

	if ( clocks.length && window.Intl && Intl.DateTimeFormat ) {
		tickClocks();
		window.setInterval( tickClocks, 30000 );
	}

	/* ---- Share buttons: native share sheet, else copy the link ---- */
	document.querySelectorAll( '[data-share]' ).forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var url = btn.getAttribute( 'data-url' ) || window.location.href;
			var title = btn.getAttribute( 'data-title' ) || document.title;
			var label = btn.querySelector( '[data-share-label]' );

			function flash() {
				var message = ( window.barbelI18n && window.barbelI18n.copied ) || 'Link copied';
				if ( label ) {
					var original = label.textContent;
					label.textContent = message;
					window.setTimeout( function () {
						label.textContent = original;
					}, 2000 );
				} else {
					var prior = btn.getAttribute( 'aria-label' );
					btn.setAttribute( 'aria-label', message );
					btn.setAttribute( 'title', message );
					window.setTimeout( function () {
						btn.setAttribute( 'aria-label', prior );
						btn.removeAttribute( 'title' );
					}, 2000 );
				}
			}

			if ( navigator.share ) {
				navigator.share( { title: title, url: url } ).catch( function () {} );
			} else if ( navigator.clipboard && navigator.clipboard.writeText ) {
				navigator.clipboard.writeText( url ).then( flash ).catch( function () {} );
			} else {
				window.prompt( title, url );
			}
		} );
	} );
}() );
