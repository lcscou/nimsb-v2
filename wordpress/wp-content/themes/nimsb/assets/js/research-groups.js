( function () {
	'use strict';

	function initDirectory( root ) {
		var rawConfig = root.getAttribute( 'data-nimsb-rg-config' );
		if ( ! rawConfig ) {
			return;
		}

		var config;
		try {
			config = JSON.parse( rawConfig );
		} catch ( err ) {
			return;
		}

		var form = root.querySelector( '[data-nimsb-rg-form]' );
		var results = root.querySelector( '[data-nimsb-rg-results]' );
		var clearButton = root.querySelector( '[data-nimsb-rg-clear]' );

		if ( ! form || ! results || ! config.endpoint ) {
			return;
		}

		var nameInput = form.querySelector( '[name="name"]' );
		var areaSelect = form.querySelector( '[name="research_area"]' );
		var locationSelect = form.querySelector( '[name="location"]' );
		var activeController = null;

		function getFilters() {
			return {
				name: nameInput ? String( nameInput.value || '' ).trim() : '',
				research_area: areaSelect ? String( areaSelect.value || '' ) : ( config.defaultResearchArea || '' ),
				location: locationSelect ? String( locationSelect.value || '' ) : ( config.defaultLocation || '' ),
			};
		}

		function hasActiveFilters( filters ) {
			filters = filters || getFilters();
			return Boolean( filters.name || filters.research_area || filters.location );
		}

		function updateClearButton( filters ) {
			var isActive = hasActiveFilters( filters );
			form.classList.toggle( 'is-filter-active', isActive );
			if ( clearButton ) {
				clearButton.hidden = ! isActive;
			}
		}

		function buildPageUrl( filters ) {
			var url = new URL( config.baseUrl || window.location.href, window.location.origin );
			var params = url.searchParams;

			params.delete( 'name' );
			params.delete( 'research_area' );
			params.delete( 'location' );

			if ( filters.name ) {
				params.set( 'name', filters.name );
			}
			if ( filters.research_area ) {
				params.set( 'research_area', filters.research_area );
			}
			if ( filters.location ) {
				params.set( 'location', filters.location );
			}

			url.search = params.toString();
			return url.toString();
		}

		function syncUrl( filters, replace ) {
			if ( ! config.syncWithUrl || ! window.history ) {
				return;
			}
			var nextUrl = buildPageUrl( filters );
			if ( replace ) {
				window.history.replaceState( { nimsbResearchGroupsFilters: filters }, '', nextUrl );
				return;
			}
			if ( nextUrl !== window.location.href ) {
				window.history.pushState( { nimsbResearchGroupsFilters: filters }, '', nextUrl );
			}
		}

		function setLoading( isLoading ) {
			form.classList.toggle( 'is-loading', isLoading );
			results.classList.toggle( 'is-loading', isLoading );
			results.setAttribute( 'aria-busy', isLoading ? 'true' : 'false' );
		}

		function buildEndpointUrl( filters ) {
			var url = new URL( config.endpoint, window.location.origin );
			var params = url.searchParams;

			params.set( 'name', filters.name );
			params.set( 'research_area', filters.research_area );
			params.set( 'location', filters.location );
			params.set( 'order_by', config.orderBy || 'title' );
			params.set( 'order', config.order || 'ASC' );
			params.set( 'group_joining_soon', config.groupJoiningSoon === false ? '0' : '1' );
			params.set( 'joining_soon_filter', config.joiningSoonFilter || 'all' );
			params.set( 'current_heading', config.currentSectionTitle || '' );
			params.set( 'joining_soon_heading', config.joiningSoonSectionTitle || '' );
			params.set( 'empty_message', config.emptyMessage || '' );
			params.set( 'show_research_area', config.showResearchArea === false ? '0' : '1' );
			params.set( 'card_height', String( config.cardHeight || 420 ) );
			params.set( 'card_radius', String( config.cardRadius !== undefined ? config.cardRadius : 30 ) );

			return url.toString();
		}

		function fetchResults( filters, replaceHistory ) {
			if ( activeController && typeof activeController.abort === 'function' ) {
				activeController.abort();
			}

			var controller = typeof window.AbortController === 'function' ? new window.AbortController() : null;
			activeController = controller;

			setLoading( true );
			syncUrl( filters, Boolean( replaceHistory ) );
			updateClearButton( filters );

			var fetchOptions = {
				method: 'GET',
				headers: {
					Accept: 'application/json',
				},
			};
			if ( controller ) {
				fetchOptions.signal = controller.signal;
			}

			window.fetch( buildEndpointUrl( filters ), fetchOptions )
				.then( function ( response ) {
					if ( ! response.ok ) {
						throw new Error( 'Request failed' );
					}
					return response.json();
				} )
				.then( function ( data ) {
					if ( activeController !== controller ) {
						return;
					}
					if ( data && typeof data.html === 'string' ) {
						results.innerHTML = data.html;
					}
				} )
				.catch( function ( err ) {
					if ( err && err.name === 'AbortError' ) {
						return;
					}
					// Fallback to normal GET navigation if REST request fails.
					if ( config.syncWithUrl ) {
						window.location.assign( buildPageUrl( filters ) );
					}
				} )
				.finally( function () {
					if ( activeController === controller ) {
						setLoading( false );
					}
				} );
		}

		function clearFilters() {
			if ( nameInput ) {
				nameInput.value = '';
			}
			if ( areaSelect ) {
				areaSelect.value = '';
			}
			if ( locationSelect ) {
				locationSelect.value = '';
			}
			fetchResults( getFilters(), false );
		}

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			fetchResults( getFilters(), false );
		} );

		if ( clearButton ) {
			clearButton.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				clearFilters();
			} );
		}

		if ( config.syncWithUrl ) {
			window.addEventListener( 'popstate', function () {
				var url = new URL( window.location.href );
				var filters = {
					name: url.searchParams.get( 'name' ) || '',
					research_area: url.searchParams.get( 'research_area' ) || '',
					location: url.searchParams.get( 'location' ) || '',
				};

				if ( nameInput ) {
					nameInput.value = filters.name;
				}
				if ( areaSelect ) {
					areaSelect.value = filters.research_area;
				}
				if ( locationSelect ) {
					locationSelect.value = filters.location;
				}

				fetchResults( filters, true );
			} );
		}

		updateClearButton( getFilters() );
		if ( config.syncWithUrl ) {
			syncUrl( getFilters(), true );
		}
	}

	function initAll() {
		var roots = document.querySelectorAll( '[data-nimsb-rg-config]' );
		for ( var i = 0; i < roots.length; i++ ) {
			initDirectory( roots[ i ] );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', initAll );
	} else {
		initAll();
	}
} )();
