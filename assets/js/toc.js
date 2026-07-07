/**
 * Handbook Table of Contents
 *
 * Auto-generates a table of contents from page headings, adds anchor links,
 * and highlights the active section as the user scrolls.
 *
 * @package Handbook
 * @since   1.0.0
 */

'use strict';

( function () {

	/** Heading selectors to include. */
	const HEADING_SELECTORS = '.entry-content h2, .entry-content h3, .entry-content h4';

	/** TOC container selector. */
	const TOC_SELECTOR = '.toc-container';

	/** TOC list target. */
	const TOC_LIST_SELECTOR = '.toc-list';

	/** Scroll offset for sticky header. */
	const SCROLL_OFFSET = 80;

	/** Class added to currently visible heading's TOC link. */
	const ACTIVE_CLASS = 'is-active';

	/**
	 * Slugifies a heading text to create a URL-safe anchor ID.
	 *
	 * @param {string} text Heading text.
	 * @return {string} Slugified string.
	 */
	function slugify( text ) {
		return text
			.toLowerCase()
			.replace( /[^\w\s-]/g, '' )
			.replace( /[\s_-]+/g, '-' )
			.replace( /^-+|-+$/g, '' );
	}

	/**
	 * Builds the TOC and injects anchor links into headings.
	 */
	function buildTOC() {
		const tocContainer = document.querySelector( TOC_SELECTOR );
		const tocList      = document.querySelector( TOC_LIST_SELECTOR );
		const content      = document.querySelector( '.entry-content' );

		if ( ! content ) {
			return;
		}

		const headings = Array.from( content.querySelectorAll( HEADING_SELECTORS ) );

		if ( headings.length < 2 ) {
			// Hide TOC if too few headings.
			if ( tocContainer ) {
				tocContainer.style.display = 'none';
			}
			return;
		}

		const fragment = document.createDocumentFragment();

		headings.forEach( function ( heading ) {
			// Create ID from text if not already present.
			if ( ! heading.id ) {
				heading.id = slugify( heading.textContent.trim() );
			}

			// Ensure uniqueness.
			let id = heading.id;
			let counter = 1;
			while ( document.querySelectorAll( '#' + id ).length > 1 ) {
				id = heading.id + '-' + counter;
				counter++;
			}
			heading.id = id;

			// Add anchor link to heading.
			const anchor = document.createElement( 'a' );
			anchor.classList.add( 'heading-anchor' );
			anchor.href         = '#' + id;
			anchor.setAttribute( 'aria-label', 'Anchor link for: ' + heading.textContent.trim() );
			anchor.innerHTML    = '#';
			heading.appendChild( anchor );

			// Build TOC list item.
			const li  = document.createElement( 'li' );
			const tag = heading.tagName.toLowerCase();
			li.classList.add( 'toc-' + tag );

			const link = document.createElement( 'a' );
			link.href  = '#' + id;
			link.textContent = heading.textContent.replace( '#', '' ).trim();

			link.addEventListener( 'click', function ( e ) {
				e.preventDefault();
				const target = document.getElementById( id );
				if ( target ) {
					const top = target.getBoundingClientRect().top + window.scrollY - SCROLL_OFFSET;
					window.scrollTo( { top, behavior: 'smooth' } );
				}
			} );

			li.appendChild( link );
			fragment.appendChild( li );
		} );

		if ( tocList ) {
			tocList.appendChild( fragment );
		}
	}

	/**
	 * Highlights the active TOC item based on scroll position.
	 */
	function highlightActiveTOCItem() {
		const tocLinks = document.querySelectorAll( TOC_LIST_SELECTOR + ' a' );
		const content  = document.querySelector( '.entry-content' );

		if ( ! tocLinks.length || ! content ) {
			return;
		}

		const headings = Array.from( content.querySelectorAll( HEADING_SELECTORS ) );

		// Find the last heading that has scrolled past.
		let activeId = null;

		headings.forEach( function ( heading ) {
			const rect = heading.getBoundingClientRect();
			if ( rect.top <= SCROLL_OFFSET + 20 ) {
				activeId = heading.id;
			}
		} );

		// Update active class.
		tocLinks.forEach( function ( link ) {
			link.classList.remove( ACTIVE_CLASS );
			const href = link.getAttribute( 'href' );
			if ( activeId && href === '#' + activeId ) {
				link.classList.add( ACTIVE_CLASS );
			}
		} );
	}

	/**
	 * Throttles a function call to limit execution frequency.
	 *
	 * @param {Function} fn       Function to throttle.
	 * @param {number}   interval Minimum time between calls in ms.
	 * @return {Function} Throttled function.
	 */
	function throttle( fn, interval ) {
		let lastTime = 0;
		return function ( ...args ) {
			const now = Date.now();
			if ( now - lastTime >= interval ) {
				lastTime = now;
				fn.apply( this, args );
			}
		};
	}

	/**
	 * Initialises the TOC.
	 */
	function init() {
		buildTOC();

		// Scroll listener for active section highlighting.
		if ( document.querySelector( TOC_LIST_SELECTOR ) ) {
			window.addEventListener(
				'scroll',
				throttle( highlightActiveTOCItem, 100 ),
				{ passive: true }
			);

			// Run once on load.
			highlightActiveTOCItem();
		}
	}

	/**
	 * Initialise when DOM is ready.
	 */
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

} )();
