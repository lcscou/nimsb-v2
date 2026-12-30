( function () {
	'use strict';

	/**
	 * Resolves the target core/accordion elements controlled by a controls wrapper.
	 *
	 * Priority:
	 * 1. Explicit HTML ID from `data-nimsb-accordion-target` (either the accordion itself or a container).
	 * 2. Containing `.wp-block-tab-panel` (keeps actions scoped to the active tab).
	 * 3. Closest ancestor element that contains at least one `.wp-block-accordion`.
	 *
	 * @param {HTMLElement} wrapper
	 * @return {HTMLElement[]}
	 */
	function resolveAccordions( wrapper ) {
		var explicitTarget = ( wrapper.getAttribute( 'data-nimsb-accordion-target' ) || '' ).replace( /^#/, '' ).trim();
		if ( explicitTarget ) {
			var targetEl = document.getElementById( explicitTarget );
			if ( ! targetEl ) {
				return [];
			}
			if ( targetEl.classList.contains( 'wp-block-accordion' ) ) {
				return [ targetEl ];
			}
			return Array.prototype.slice.call( targetEl.querySelectorAll( '.wp-block-accordion' ) );
		}

		var tabPanel = wrapper.closest( '.wp-block-tab-panel' );
		if ( tabPanel ) {
			return Array.prototype.slice.call( tabPanel.querySelectorAll( '.wp-block-accordion' ) );
		}

		var node = wrapper.parentElement;
		while ( node && node !== document.documentElement ) {
			var found = node.querySelectorAll( '.wp-block-accordion' );
			if ( found.length > 0 ) {
				return Array.prototype.slice.call( found );
			}
			node = node.parentElement;
		}

		return [];
	}

	/**
	 * Synchronizes every accordion item via its native core/accordion toggle button
	 * so WordPress's Interactivity API state stays consistent.
	 *
	 * @param {HTMLElement[]} accordions
	 * @param {'open'|'close'} action
	 */
	function setAccordionsState( accordions, action ) {
		var wantOpen = action === 'open';

		accordions.forEach( function ( accordion ) {
			var toggles = accordion.querySelectorAll( '.wp-block-accordion-heading__toggle' );
			toggles.forEach( function ( toggle ) {
				var isExpanded = toggle.getAttribute( 'aria-expanded' ) === 'true';
				if ( wantOpen && ! isExpanded ) {
					toggle.click();
				} else if ( ! wantOpen && isExpanded ) {
					toggle.click();
				}
			} );
		} );
	}

	document.addEventListener( 'click', function ( event ) {
		var button = event.target && event.target.closest
			? event.target.closest( '[data-nimsb-accordion-action]' )
			: null;

		if ( ! button ) {
			return;
		}

		var wrapper = button.closest( '[data-nimsb-accordion-controls]' );
		if ( ! wrapper ) {
			return;
		}

		var action = button.getAttribute( 'data-nimsb-accordion-action' );
		if ( action !== 'open' && action !== 'close' ) {
			return;
		}

		var accordions = resolveAccordions( wrapper );
		if ( accordions.length === 0 ) {
			return;
		}

		setAccordionsState( accordions, action );
	} );
} )();
