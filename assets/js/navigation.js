/**
 * Handbook Navigation
 *
 * Handles mobile menu toggle, focus trapping, and keyboard navigation.
 *
 * @package Handbook
 * @since   1.0.0
 */

'use strict';

( function () {

	/**
	 * Mobile menu controller.
	 */
	const MobileMenu = {

		trigger: null,
		menu: null,
		overlay: null,
		isOpen: false,
		previousFocus: null,

		/** Focusable elements query. */
		FOCUSABLE: 'a[href], button:not([disabled]), input, textarea, select, details, [tabindex]:not([tabindex="-1"])',

		/**
		 * Initialises the mobile menu.
		 */
		init() {
			this.trigger = document.querySelector( '.mobile-menu-toggle' );
			this.menu    = document.querySelector( '.handbook-sidebar' );

			if ( ! this.trigger || ! this.menu ) {
				return;
			}

			this.createOverlay();
			this.bindEvents();
		},

		/**
		 * Creates the backdrop overlay element.
		 */
		createOverlay() {
			this.overlay = document.createElement( 'div' );
			this.overlay.classList.add( 'mobile-menu-overlay' );
			this.overlay.setAttribute( 'aria-hidden', 'true' );
			this.overlay.style.cssText = [
				'position:fixed',
				'inset:0',
				'background:rgba(0,0,0,0.4)',
				'z-index:90',
				'display:none',
				'cursor:pointer',
			].join( ';' );
			document.body.appendChild( this.overlay );
		},

		/**
		 * Binds all event listeners.
		 */
		bindEvents() {
			// Toggle button.
			this.trigger.addEventListener( 'click', () => this.toggle() );

			// Backdrop.
			this.overlay.addEventListener( 'click', () => this.close() );

			// Escape key.
			document.addEventListener( 'keydown', ( e ) => {
				if ( this.isOpen && 'Escape' === e.key ) {
					this.close();
				}
			} );

			// Trap focus inside the open menu.
			this.menu.addEventListener( 'keydown', ( e ) => {
				if ( this.isOpen && 'Tab' === e.key ) {
					this.trapFocus( e );
				}
			} );
		},

		/**
		 * Toggles menu open/closed.
		 */
		toggle() {
			this.isOpen ? this.close() : this.open();
		},

		/**
		 * Opens the mobile menu.
		 */
		open() {
			this.previousFocus = document.activeElement;
			this.isOpen        = true;

			this.menu.classList.add( 'is-open' );
			this.trigger.setAttribute( 'aria-expanded', 'true' );
			this.overlay.style.display = 'block';

			// Prevent body scroll.
			document.body.style.overflow = 'hidden';

			// Move focus to first focusable element.
			const firstFocusable = this.menu.querySelector( this.FOCUSABLE );
			if ( firstFocusable ) {
				firstFocusable.focus();
			}
		},

		/**
		 * Closes the mobile menu.
		 */
		close() {
			this.isOpen = false;

			this.menu.classList.remove( 'is-open' );
			this.trigger.setAttribute( 'aria-expanded', 'false' );
			this.overlay.style.display = 'none';

			// Restore body scroll.
			document.body.style.overflow = '';

			// Restore focus to trigger.
			if ( this.previousFocus ) {
				this.previousFocus.focus();
				this.previousFocus = null;
			}
		},

		/**
		 * Traps keyboard focus inside the open menu.
		 *
		 * @param {KeyboardEvent} e Keyboard event.
		 */
		trapFocus( e ) {
			const focusable = Array.from( this.menu.querySelectorAll( this.FOCUSABLE ) );
			const first     = focusable[ 0 ];
			const last      = focusable[ focusable.length - 1 ];

			if ( e.shiftKey ) {
				if ( document.activeElement === first ) {
					last.focus();
					e.preventDefault();
				}
			} else {
				if ( document.activeElement === last ) {
					first.focus();
					e.preventDefault();
				}
			}
		},
	};

	/**
	 * Initialise when DOM is ready.
	 */
	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', () => MobileMenu.init() );
	} else {
		MobileMenu.init();
	}

} )();
