/**
 * Handbook Collapsible Navigation
 *
 * Adds expand/collapse behaviour to nested sidebar navigation items.
 * Preserves expanded state for the current active branch.
 *
 * @package Handbook
 * @since   1.0.0
 */

'use strict';

( function () {

	/**
	 * Initialises collapsible sidebar navigation.
	 */
	function initCollapsibleNav() {
		const navWrapper = document.querySelector( '.sidebar-nav' );

		if ( ! navWrapper ) {
			return;
		}

		const parentItems = navWrapper.querySelectorAll( '.menu-item-has-children' );

		parentItems.forEach( function ( item ) {
			const toggle  = item.querySelector( '.submenu-toggle' );
			const submenu = item.querySelector( '.sub-menu' );

			if ( ! toggle || ! submenu ) {
				return;
			}

			// Auto-expand active ancestors.
			const isActiveAncestor = item.classList.contains( 'current-menu-ancestor' )
				|| item.classList.contains( 'current_page_ancestor' )
				|| item.querySelector( '.current-menu-item' )
				|| item.querySelector( '.current_page_item' );

			if ( isActiveAncestor ) {
				expandItem( item, toggle, submenu );
			}

			// Click handler.
			toggle.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				const isExpanded = 'true' === toggle.getAttribute( 'aria-expanded' );

				if ( isExpanded ) {
					collapseItem( item, toggle, submenu );
				} else {
					expandItem( item, toggle, submenu );
				}
			} );
		} );
	}

	/**
	 * Expands a collapsible navigation item.
	 *
	 * @param {Element} item    List item element.
	 * @param {Element} toggle  Toggle button element.
	 * @param {Element} submenu Submenu element.
	 */
	function expandItem( item, toggle, submenu ) {
		item.classList.add( 'is-expanded' );
		toggle.setAttribute( 'aria-expanded', 'true' );
		submenu.removeAttribute( 'hidden' );

		// Animate height.
		animateHeight( submenu, 'expand' );
	}

	/**
	 * Collapses a collapsible navigation item.
	 *
	 * @param {Element} item    List item element.
	 * @param {Element} toggle  Toggle button element.
	 * @param {Element} submenu Submenu element.
	 */
	function collapseItem( item, toggle, submenu ) {
		item.classList.remove( 'is-expanded' );
		toggle.setAttribute( 'aria-expanded', 'false' );

		// Animate height before hiding.
		animateHeight( submenu, 'collapse', function () {
			submenu.setAttribute( 'hidden', '' );
		} );
	}

	/**
	 * Animates the height of a collapsing/expanding element.
	 * Respects prefers-reduced-motion.
	 *
	 * @param {Element}  el        Element to animate.
	 * @param {string}   direction 'expand' or 'collapse'.
	 * @param {Function} callback  Optional callback after collapse completes.
	 */
	function animateHeight( el, direction, callback ) {
		// Skip animation if user prefers reduced motion.
		if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			if ( 'collapse' === direction && callback ) {
				callback();
			}
			return;
		}

		if ( 'expand' === direction ) {
			el.style.display  = 'block';
			el.style.overflow = 'hidden';

			const targetHeight    = el.scrollHeight + 'px';
			el.style.maxHeight    = '0';
			el.style.transition   = 'max-height 200ms ease-out';

			// Force reflow.
			void el.offsetHeight;

			el.style.maxHeight = targetHeight;

			el.addEventListener( 'transitionend', function done() {
				el.style.maxHeight  = '';
				el.style.overflow   = '';
				el.style.transition = '';
				el.removeEventListener( 'transitionend', done );
			} );

		} else if ( 'collapse' === direction ) {
			const currentHeight   = el.scrollHeight + 'px';
			el.style.maxHeight    = currentHeight;
			el.style.overflow     = 'hidden';
			el.style.transition   = 'max-height 200ms ease-out';

			// Force reflow.
			void el.offsetHeight;

			el.style.maxHeight = '0';

			el.addEventListener( 'transitionend', function done() {
				el.style.maxHeight  = '';
				el.style.overflow   = '';
				el.style.transition = '';
				el.removeEventListener( 'transitionend', done );

				if ( callback ) {
					callback();
				}
			} );
		}
	}

	/**
	 * Initialise when DOM is ready.
	 */
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', initCollapsibleNav );
	} else {
		initCollapsibleNav();
	}

} )();
