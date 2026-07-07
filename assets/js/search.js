/**
 * Handbook Search
 *
 * Keyboard-accessible documentation search overlay.
 * Supports keyboard shortcut (/), arrow key navigation, and screen reader announcements.
 *
 * @package Handbook
 * @since   1.0.0
 */

'use strict';

( function () {

	const OVERLAY_SELECTOR   = '.search-overlay';
	const INPUT_SELECTOR     = '.search-overlay-input';
	const RESULTS_SELECTOR   = '.search-results';
	const TRIGGER_SELECTOR   = '.search-trigger';
	const CLOSE_SELECTOR     = '.search-overlay-close';
	const RESULT_ITEM_CLASS  = 'search-result-item';
	const FOCUSED_CLASS      = 'is-focused';
	const ACTIVE_CLASS       = 'is-active';

	let overlay   = null;
	let input     = null;
	let resultsEl = null;
	let announce  = null;
	let debounceTimer = null;
	let currentFocusedIndex = -1;
	let isOpen = false;

	/**
	 * Initialises the search overlay.
	 */
	function init() {
		overlay   = document.querySelector( OVERLAY_SELECTOR );
		input     = document.querySelector( INPUT_SELECTOR );
		resultsEl = document.querySelector( RESULTS_SELECTOR );

		if ( ! overlay || ! input ) {
			return;
		}

		// Create live region for screen reader announcements.
		announce = document.createElement( 'div' );
		announce.setAttribute( 'aria-live', 'polite' );
		announce.setAttribute( 'aria-atomic', 'true' );
		announce.classList.add( 'screen-reader-text' );
		document.body.appendChild( announce );

		bindEvents();
	}

	/**
	 * Binds all event listeners.
	 */
	function bindEvents() {
		// Open triggers.
		document.querySelectorAll( TRIGGER_SELECTOR ).forEach( function ( trigger ) {
			trigger.addEventListener( 'click', openOverlay );
		} );

		// Close button.
		const closeBtn = overlay.querySelector( CLOSE_SELECTOR );
		if ( closeBtn ) {
			closeBtn.addEventListener( 'click', closeOverlay );
		}

		// Click outside to close.
		overlay.addEventListener( 'click', function ( e ) {
			if ( e.target === overlay ) {
				closeOverlay();
			}
		} );

		// Input handler.
		input.addEventListener( 'input', function () {
			clearTimeout( debounceTimer );
			debounceTimer = setTimeout( function () {
				performSearch( input.value.trim() );
			}, 200 );
		} );

		// Keyboard shortcuts.
		document.addEventListener( 'keydown', function ( e ) {
			// Open with / key (when not in a form field).
			if ( '/' === e.key && ! isOpen ) {
				const activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
				if ( 'input' !== activeTag && 'textarea' !== activeTag && 'select' !== activeTag ) {
					e.preventDefault();
					openOverlay();
					return;
				}
			}

			// Close with Escape.
			if ( 'Escape' === e.key && isOpen ) {
				closeOverlay();
				return;
			}

			// Navigate results with arrow keys.
			if ( isOpen && resultsEl ) {
				if ( 'ArrowDown' === e.key ) {
					e.preventDefault();
					moveFocus( 1 );
				} else if ( 'ArrowUp' === e.key ) {
					e.preventDefault();
					moveFocus( -1 );
				} else if ( 'Enter' === e.key && currentFocusedIndex >= 0 ) {
					e.preventDefault();
					activateFocusedResult();
				}
			}
		} );
	}

	/**
	 * Opens the search overlay.
	 */
	function openOverlay() {
		isOpen = true;
		overlay.classList.add( ACTIVE_CLASS );
		overlay.setAttribute( 'aria-hidden', 'false' );
		document.body.style.overflow = 'hidden';

		// Focus the input after CSS transition.
		setTimeout( function () {
			input.focus();
		}, 50 );
	}

	/**
	 * Closes the search overlay.
	 */
	function closeOverlay() {
		isOpen = false;
		overlay.classList.remove( ACTIVE_CLASS );
		overlay.setAttribute( 'aria-hidden', 'true' );
		document.body.style.overflow = '';
		currentFocusedIndex = -1;

		// Clear results.
		if ( resultsEl ) {
			resultsEl.innerHTML = '';
		}

		input.value = '';
	}

	/**
	 * Performs a search via AJAX.
	 *
	 * @param {string} query Search query string.
	 */
	function performSearch( query ) {
		if ( ! query || query.length < 2 ) {
			if ( resultsEl ) {
				resultsEl.innerHTML = '';
			}
			return;
		}

		if ( ! resultsEl ) {
			return;
		}

		// Show loading state.
		resultsEl.innerHTML = '<p class="search-loading screen-reader-text">' + getLocalizedString( 'searching' ) + '</p>';

		// Use fetch if handbookSearch is not available (graceful fallback).
		if ( 'undefined' === typeof window.handbookSearch ) {
			renderNativeSearchResults( query );
			return;
		}

		const formData = new FormData();
		formData.append( 'action', 'handbook_search' );
		formData.append( 'nonce', window.handbookSearch.nonce );
		formData.append( 'query', query );

		fetch( window.handbookSearch.ajaxUrl, {
			method: 'POST',
			body: formData,
			credentials: 'same-origin',
		} )
			.then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( 'Network response was not ok' );
				}
				return response.json();
			} )
			.then( function ( data ) {
				if ( data.success && data.data && data.data.results ) {
					renderResults( data.data.results, query );
				} else {
					renderNoResults();
				}
			} )
			.catch( function () {
				renderNativeSearchResults( query );
			} );
	}

	/**
	 * Falls back to native WordPress search.
	 *
	 * @param {string} query Search query.
	 */
	function renderNativeSearchResults( query ) {
		if ( ! resultsEl ) {
			return;
		}

		const encodedQuery = encodeURIComponent( query );
		const searchUrl    = window.location.origin + '/?s=' + encodedQuery;

		resultsEl.innerHTML = [
			'<a class="' + RESULT_ITEM_CLASS + '" href="' + escapeHtml( searchUrl ) + '">',
			'<div class="search-result-title">' + getLocalizedString( 'searching' ) + ' &ldquo;' + escapeHtml( query ) + '&rdquo;&hellip;</div>',
			'<div class="search-result-excerpt">Press Enter to see all results.</div>',
			'</a>',
		].join( '' );
	}

	/**
	 * Renders search results into the overlay.
	 *
	 * @param {Array}  results Array of result objects.
	 * @param {string} query   Original search query.
	 */
	function renderResults( results, query ) {
		if ( ! resultsEl ) {
			return;
		}

		currentFocusedIndex = -1;

		if ( ! results.length ) {
			renderNoResults();
			return;
		}

		const fragment = document.createDocumentFragment();

		results.forEach( function ( result ) {
			const item = document.createElement( 'a' );
			item.classList.add( RESULT_ITEM_CLASS );
			item.href = result.url;

			item.innerHTML = [
				'<span class="search-result-type">' + escapeHtml( result.type ) + '</span>',
				'<div class="search-result-title">' + highlightQuery( result.title, query ) + '</div>',
				'<div class="search-result-excerpt">' + highlightQuery( result.excerpt, query ) + '</div>',
			].join( '' );

			fragment.appendChild( item );
		} );

		resultsEl.innerHTML = '';
		resultsEl.appendChild( fragment );

		// Announce results to screen readers.
		const count = results.length;
		announce.textContent = count + ' ' + getLocalizedString( 'results_found' );
	}

	/**
	 * Renders a no-results message.
	 */
	function renderNoResults() {
		if ( ! resultsEl ) {
			return;
		}

		resultsEl.innerHTML = '<p class="search-no-results" style="padding:1rem 1.25rem;font-size:0.875rem;color:var(--hb-color-text-secondary)">' + getLocalizedString( 'no_results' ) + '</p>';
		announce.textContent = getLocalizedString( 'no_results' );
	}

	/**
	 * Moves keyboard focus through result items.
	 *
	 * @param {number} direction +1 for down, -1 for up.
	 */
	function moveFocus( direction ) {
		if ( ! resultsEl ) {
			return;
		}

		const items = Array.from( resultsEl.querySelectorAll( '.' + RESULT_ITEM_CLASS ) );

		if ( ! items.length ) {
			return;
		}

		items.forEach( function ( item ) {
			item.classList.remove( FOCUSED_CLASS );
		} );

		currentFocusedIndex += direction;

		if ( currentFocusedIndex < 0 ) {
			currentFocusedIndex = items.length - 1;
		} else if ( currentFocusedIndex >= items.length ) {
			currentFocusedIndex = 0;
		}

		const focusedItem = items[ currentFocusedIndex ];
		if ( focusedItem ) {
			focusedItem.classList.add( FOCUSED_CLASS );
			focusedItem.scrollIntoView( { block: 'nearest' } );
		}
	}

	/**
	 * Activates (navigates to) the currently focused result item.
	 */
	function activateFocusedResult() {
		if ( ! resultsEl || currentFocusedIndex < 0 ) {
			return;
		}

		const items = Array.from( resultsEl.querySelectorAll( '.' + RESULT_ITEM_CLASS ) );
		const item  = items[ currentFocusedIndex ];

		if ( item && item.href ) {
			window.location.href = item.href;
		}
	}

	/**
	 * Wraps query matches in a highlight span.
	 *
	 * @param {string} text  Text to search within.
	 * @param {string} query Query to highlight.
	 * @return {string} HTML with highlights.
	 */
	function highlightQuery( text, query ) {
		if ( ! query || ! text ) {
			return escapeHtml( text );
		}

		const escaped = query.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' );
		const regex   = new RegExp( '(' + escaped + ')', 'gi' );

		return escapeHtml( text ).replace( regex, '<mark class="search-highlight">$1</mark>' );
	}

	/**
	 * Escapes HTML special characters.
	 *
	 * @param {string} str Input string.
	 * @return {string} HTML-escaped string.
	 */
	function escapeHtml( str ) {
		if ( ! str ) {
			return '';
		}
		return String( str )
			.replace( /&/g, '&amp;' )
			.replace( /</g, '&lt;' )
			.replace( />/g, '&gt;' )
			.replace( /"/g, '&quot;' )
			.replace( /'/g, '&#039;' );
	}

	/**
	 * Retrieves a localized string from the global handbookSearch object.
	 *
	 * @param {string} key String key.
	 * @return {string} Localized string.
	 */
	function getLocalizedString( key ) {
		if ( window.handbookSearch && window.handbookSearch.strings && window.handbookSearch.strings[ key ] ) {
			return window.handbookSearch.strings[ key ];
		}

		const defaults = {
			searching:       'Searching...',
			no_results:      'No results found.',
			results_found:   'results found',
			search_placeholder: 'Search documentation...',
		};

		return defaults[ key ] || key;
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
