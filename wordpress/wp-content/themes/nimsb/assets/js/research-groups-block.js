( function ( blocks, blockEditor, components, element, i18n, apiFetch, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;
	var config = window.nimsbResearchGroupsConfig || {};
	var areaRestBase = config.areaRestBase || 'research-area';
	var locationMap = config.locations || {
		lisbon: __( 'Lisbon', 'nimsb' ),
		oeiras: __( 'Oeiras', 'nimsb' ),
		other: __( 'Other', 'nimsb' ),
	};

	function buildLocationOptions() {
		var options = [ { label: __( 'All locations (none pre-selected)', 'nimsb' ), value: '' } ];
		Object.keys( locationMap ).forEach( function ( key ) {
			options.push( { label: locationMap[ key ], value: key } );
		} );
		return options;
	}

	blocks.registerBlockType( 'nimsb/research-groups', {
		apiVersion: 3,
		title: __( 'Research Groups Directory', 'nimsb' ),
		description: __( 'Displays a filterable directory of Research Group cards with lab name search, research area and location filters, and conditional Joining Soon section.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'networking',
		keywords: [
			__( 'research groups', 'nimsb' ),
			__( 'labs', 'nimsb' ),
			__( 'directory', 'nimsb' ),
			__( 'filters', 'nimsb' ),
			__( 'nimsb', 'nimsb' ),
		],
		supports: {
			align: [ 'wide', 'full' ],
			anchor: true,
			customClassName: true,
			html: false,
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = blockEditor.useBlockProps();

			var areaOptionsState = element.useState( [
				{ label: __( 'All research areas (none pre-selected)', 'nimsb' ), value: '' },
			] );
			var areaOptions = areaOptionsState[ 0 ];
			var setAreaOptions = areaOptionsState[ 1 ];

			element.useEffect( function () {
				var cancelled = false;
				apiFetch( {
					path: '/wp/v2/' + areaRestBase + '?per_page=100&_fields=slug,name',
				} ).then( function ( terms ) {
					if ( cancelled || ! Array.isArray( terms ) ) {
						return;
					}
					var next = [ { label: __( 'All research areas (none pre-selected)', 'nimsb' ), value: '' } ];
					terms.forEach( function ( term ) {
						if ( term && term.slug ) {
							next.push( { label: term.name || term.slug, value: term.slug } );
						}
					} );
					setAreaOptions( next );
				} ).catch( function () {
					// Keep default option if taxonomy terms cannot be loaded in REST.
				} );
				return function () {
					cancelled = true;
				};
			}, [] );

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, {
						title: __( 'Query & Conditionals', 'nimsb' ),
						initialOpen: true,
					},
						el( components.SelectControl, {
							label: __( 'Order by', 'nimsb' ),
							value: attributes.orderBy || 'title',
							options: [
								{ label: __( 'Title', 'nimsb' ), value: 'title' },
								{ label: __( 'Custom Order (SCF field)', 'nimsb' ), value: 'order' },
								{ label: __( 'Publish Date', 'nimsb' ), value: 'date' },
							],
							onChange: function ( value ) {
								setAttributes( { orderBy: value } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Order direction', 'nimsb' ),
							value: attributes.order || 'ASC',
							options: [
								{ label: __( 'Ascending (A–Z / 1–9)', 'nimsb' ), value: 'ASC' },
								{ label: __( 'Descending (Z–A / 9–1)', 'nimsb' ), value: 'DESC' },
							],
							onChange: function ( value ) {
								setAttributes( { order: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Separate "Joining Soon" groups into their own section', 'nimsb' ),
							help: __( 'When enabled, groups marked as Joining Soon appear in a dedicated section below the active groups (hidden automatically if none match).', 'nimsb' ),
							checked: attributes.groupJoiningSoon !== false,
							onChange: function ( value ) {
								setAttributes( { groupJoiningSoon: !! value } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Joining Soon visibility', 'nimsb' ),
							value: attributes.joiningSoonFilter || 'all',
							options: [
								{ label: __( 'All groups', 'nimsb' ), value: 'all' },
								{ label: __( 'Current groups only', 'nimsb' ), value: 'current' },
								{ label: __( 'Joining Soon only', 'nimsb' ), value: 'joining_soon' },
							],
							onChange: function ( value ) {
								setAttributes( { joiningSoonFilter: value } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Default Research Area filter', 'nimsb' ),
							value: attributes.defaultResearchArea || '',
							options: areaOptions,
							onChange: function ( value ) {
								setAttributes( { defaultResearchArea: value } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Default Location filter', 'nimsb' ),
							value: attributes.defaultLocation || '',
							options: buildLocationOptions(),
							onChange: function ( value ) {
								setAttributes( { defaultLocation: value } );
							},
						} )
					),
					el( components.PanelBody, {
						title: __( 'Filters Bar', 'nimsb' ),
						initialOpen: false,
					},
						el( components.ToggleControl, {
							label: __( 'Show filters bar', 'nimsb' ),
							checked: attributes.showFilters !== false,
							onChange: function ( value ) {
								setAttributes( { showFilters: !! value } );
							},
						} ),
						attributes.showFilters !== false && el( element.Fragment, null,
							el( components.ToggleControl, {
								label: __( 'Show lab name search input', 'nimsb' ),
								checked: attributes.showSearchFilter !== false,
								onChange: function ( value ) {
									setAttributes( { showSearchFilter: !! value } );
								},
							} ),
							el( components.ToggleControl, {
								label: __( 'Show Research Area dropdown', 'nimsb' ),
								checked: attributes.showResearchAreaFilter !== false,
								onChange: function ( value ) {
									setAttributes( { showResearchAreaFilter: !! value } );
								},
							} ),
							el( components.ToggleControl, {
								label: __( 'Show Location dropdown', 'nimsb' ),
								checked: attributes.showLocationFilter !== false,
								onChange: function ( value ) {
									setAttributes( { showLocationFilter: !! value } );
								},
							} ),
							el( components.ToggleControl, {
								label: __( 'Sync active filters with page URL', 'nimsb' ),
								help: __( 'Updates URL parameters (?name, ?research_area, ?location) so filtered views can be shared or navigated with Back/Forward.', 'nimsb' ),
								checked: attributes.syncWithUrl !== false,
								onChange: function ( value ) {
									setAttributes( { syncWithUrl: !! value } );
								},
							} )
						)
					),
					el( components.PanelBody, {
						title: __( 'Editable Texts & Labels', 'nimsb' ),
						initialOpen: false,
					},
						el( components.TextControl, {
							label: __( 'Search input placeholder', 'nimsb' ),
							value: attributes.searchPlaceholder || '',
							onChange: function ( value ) {
								setAttributes( { searchPlaceholder: value, searchLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'All research areas option', 'nimsb' ),
							value: attributes.researchAreaAllLabel || '',
							onChange: function ( value ) {
								setAttributes( { researchAreaAllLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Research area screen-reader label', 'nimsb' ),
							value: attributes.researchAreaLabel || '',
							onChange: function ( value ) {
								setAttributes( { researchAreaLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'All locations option', 'nimsb' ),
							value: attributes.locationAllLabel || '',
							onChange: function ( value ) {
								setAttributes( { locationAllLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Location screen-reader label', 'nimsb' ),
							value: attributes.locationLabel || '',
							onChange: function ( value ) {
								setAttributes( { locationLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Search button label', 'nimsb' ),
							value: attributes.submitLabel || '',
							onChange: function ( value ) {
								setAttributes( { submitLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Clear filters button label (aria-label)', 'nimsb' ),
							value: attributes.clearLabel || '',
							onChange: function ( value ) {
								setAttributes( { clearLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Current groups section heading (optional)', 'nimsb' ),
							help: __( 'Leave empty to hide the heading above active research groups, matching the default layout.', 'nimsb' ),
							value: attributes.currentSectionTitle || '',
							onChange: function ( value ) {
								setAttributes( { currentSectionTitle: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Joining Soon section heading', 'nimsb' ),
							value: attributes.joiningSoonSectionTitle || '',
							onChange: function ( value ) {
								setAttributes( { joiningSoonSectionTitle: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Empty results message', 'nimsb' ),
							value: attributes.emptyMessage || '',
							onChange: function ( value ) {
								setAttributes( { emptyMessage: value } );
							},
						} )
					),
					el( components.PanelBody, {
						title: __( 'Layout & Cards', 'nimsb' ),
						initialOpen: false,
					},
						el( components.RangeControl, {
							label: __( 'Desktop columns', 'nimsb' ),
							value: Number( attributes.columns || 3 ),
							min: 1,
							max: 4,
							onChange: function ( value ) {
								setAttributes( { columns: Number( value || 3 ) } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show research areas on card hover', 'nimsb' ),
							checked: attributes.showResearchArea !== false,
							onChange: function ( value ) {
								setAttributes( { showResearchArea: !! value } );
							},
						} ),
						el( components.RangeControl, {
							label: __( 'Card height (px)', 'nimsb' ),
							value: Number( attributes.cardHeight || 420 ),
							min: 260,
							max: 600,
							step: 10,
							onChange: function ( value ) {
								setAttributes( { cardHeight: Number( value || 420 ) } );
							},
						} ),
						el( components.RangeControl, {
							label: __( 'Card border radius (px)', 'nimsb' ),
							value: Number( attributes.cardRadius !== undefined ? attributes.cardRadius : 30 ),
							min: 0,
							max: 60,
							step: 2,
							onChange: function ( value ) {
								setAttributes( { cardRadius: Number( value ) } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/research-groups',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.components,
	window.wp.element,
	window.wp.i18n,
	window.wp.apiFetch,
	window.wp.serverSideRender
);
