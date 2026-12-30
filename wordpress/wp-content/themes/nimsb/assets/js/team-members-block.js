( function ( blocks, blockEditor, components, element, i18n, apiFetch, htmlEntities, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;
	var config = window.nimsbTeamMembersConfig || {};
	var restBase = config.restBase || 'teams';
	var presets = config.presets || {
		lilac: {
			label: __( 'Lilac (Board of Directors)', 'nimsb' ),
			cardBackgroundColor: '#DDB5FA',
			cardTextColor: '#5462E6',
			cardHoverTextColor: '#FFFFFF',
		},
		'secondary-blue': {
			label: __( 'Secondary Blue (Coordination / Supervisory)', 'nimsb' ),
			cardBackgroundColor: '#5462E6',
			cardTextColor: '#FFFFFF',
			cardHoverTextColor: '#DDB5FA',
		},
		custom: {
			label: __( 'Custom', 'nimsb' ),
		},
	};

	function decodeTitle( post ) {
		var raw = post && post.title && post.title.rendered
			? htmlEntities.decodeEntities( String( post.title.rendered ).replace( /<[^>]*>/g, '' ) ).trim()
			: '';
		return ( raw || __( '(Untitled)', 'nimsb' ) ) + ( post && post.id ? ' (#' + post.id + ')' : '' );
	}

	function TeamMemberSelector( props ) {
		var ids = Array.isArray( props.ids ) ? props.ids : [];
		var searchState = element.useState( '' );
		var search = searchState[ 0 ];
		var setSearch = searchState[ 1 ];
		var pageState = element.useState( 1 );
		var page = pageState[ 0 ];
		var setPage = pageState[ 1 ];
		var resultsState = element.useState( [] );
		var results = resultsState[ 0 ];
		var setResults = resultsState[ 1 ];
		var selectedState = element.useState( {} );
		var selected = selectedState[ 0 ];
		var setSelected = selectedState[ 1 ];
		var loadingState = element.useState( true );
		var loading = loadingState[ 0 ];
		var setLoading = loadingState[ 1 ];
		var hasMoreState = element.useState( false );
		var hasMore = hasMoreState[ 0 ];
		var setHasMore = hasMoreState[ 1 ];
		var errorState = element.useState( '' );
		var error = errorState[ 0 ];
		var setError = errorState[ 1 ];

		element.useEffect( function () {
			var cancelled = false;
			setLoading( true );
			setError( '' );
			var timer = setTimeout( function () {
				var path = '/wp/v2/' + restBase +
					'?status=publish&per_page=20&page=' + page +
					'&_fields=id,title' +
					( search ? '&search=' + encodeURIComponent( search ) : '' );
				apiFetch( { path: path, parse: false } ).then( function ( response ) {
					var totalPages = Number( response.headers.get( 'X-WP-TotalPages' ) || 1 );
					return response.json().then( function ( posts ) {
						if ( ! cancelled ) {
							setResults( Array.isArray( posts ) ? posts : [] );
							setHasMore( page < totalPages );
							setLoading( false );
						}
					} );
				} ).catch( function () {
					if ( ! cancelled ) {
						setResults( [] );
						setHasMore( false );
						setError( __( 'Could not load team members. Confirm the Teams post type is available in REST.', 'nimsb' ) );
						setLoading( false );
					}
				} );
			}, 250 );

			return function () {
				cancelled = true;
				clearTimeout( timer );
			};
		}, [ search, page ] );

		element.useEffect( function () {
			var cancelled = false;
			var missing = ids.filter( function ( id ) {
				return ! selected[ id ];
			} );
			missing.forEach( function ( id ) {
				apiFetch( { path: '/wp/v2/' + restBase + '/' + id + '?_fields=id,title' } ).then( function ( post ) {
					if ( ! cancelled ) {
						setSelected( function ( current ) {
							var next = Object.assign( {}, current );
							next[ id ] = post;
							return next;
						} );
					}
				} ).catch( function () {
					if ( ! cancelled ) {
						setSelected( function ( current ) {
							var next = Object.assign( {}, current );
							next[ id ] = { id: id, unavailable: true };
							return next;
						} );
					}
				} );
			} );

			return function () {
				cancelled = true;
			};
		}, [ ids.join( ',' ) ] );

		function move( index, offset ) {
			var next = ids.slice();
			var item = next.splice( index, 1 )[ 0 ];
			next.splice( index + offset, 0, item );
			props.onChange( next );
		}

		return el( 'div', { className: 'nimsb-team-selector' },
			el( components.SearchControl, {
				label: __( 'Search team members', 'nimsb' ),
				value: search,
				onChange: function ( value ) {
					setPage( 1 );
					setSearch( value );
				},
			} ),
			error && el( components.Notice, { status: 'error', isDismissible: false }, error ),
			loading ? el( components.Spinner ) : el( 'div', null,
				results.length === 0 && ! error && el( 'p', { style: { color: '#6a7280', fontSize: '12px' } }, __( 'No team members found.', 'nimsb' ) ),
				results.length > 0 && el( 'ul', {
					style: {
						listStyle: 'none',
						margin: '8px 0',
						padding: 0,
						maxHeight: '200px',
						overflowY: 'auto',
						border: '1px solid #dcdcde',
						borderRadius: '4px',
					},
				}, results.map( function ( post, idx ) {
					var alreadyAdded = ids.indexOf( post.id ) !== -1;
					return el( 'li', {
						key: post.id,
						style: { borderTop: idx > 0 ? '1px solid #f0f0f1' : 'none' },
					},
						el( components.Button, {
							variant: 'tertiary',
							disabled: alreadyAdded,
							style: {
								width: '100%',
								height: 'auto',
								padding: '6px 8px',
								whiteSpace: 'normal',
								textAlign: 'left',
								justifyContent: 'flex-start',
							},
							onClick: function () {
								setSelected( function ( current ) {
									var next = Object.assign( {}, current );
									next[ post.id ] = post;
									return next;
								} );
								props.onChange( ids.concat( post.id ) );
							},
						}, ( alreadyAdded ? '\u2713 ' : '+ ' ) + decodeTitle( post ) )
					);
				} ) ),
				( page > 1 || hasMore ) && el( 'div', {
					style: {
						display: 'flex',
						alignItems: 'center',
						justifyContent: 'space-between',
						gap: '8px',
						marginTop: '6px',
					},
				},
					el( components.Button, {
						variant: 'secondary',
						size: 'small',
						disabled: page <= 1,
						onClick: function () { setPage( page - 1 ); },
					}, __( 'Previous', 'nimsb' ) ),
					el( 'span', { style: { fontSize: '12px' } }, String( page ) ),
					el( components.Button, {
						variant: 'secondary',
						size: 'small',
						disabled: ! hasMore,
						onClick: function () { setPage( page + 1 ); },
					}, __( 'Next', 'nimsb' ) )
				)
			),
			el( 'p', {
				style: {
					fontWeight: 600,
					fontSize: '11px',
					textTransform: 'uppercase',
					margin: '16px 0 6px',
				},
			}, __( 'Selected members', 'nimsb' ) + ' (' + ids.length + ')' ),
			ids.length === 0 && el( 'p', { style: { color: '#6a7280', fontSize: '12px', marginTop: 0 } },
				__( 'Click members above to add them in order.', 'nimsb' )
			),
			ids.length > 0 && el( 'ol', {
				style: {
					margin: 0,
					padding: 0,
					listStyle: 'none',
					display: 'flex',
					flexDirection: 'column',
					gap: '6px',
				},
			}, ids.map( function ( id, index ) {
				var post = selected[ id ];
				var label = post && ! post.unavailable
					? decodeTitle( post )
					: ( post ? __( 'Unavailable member', 'nimsb' ) : __( 'Loading member…', 'nimsb' ) ) + ' (#' + id + ')';

				return el( 'li', {
					key: id,
					style: {
						display: 'flex',
						alignItems: 'center',
						justifyContent: 'space-between',
						gap: '6px',
						padding: '6px 8px',
						background: '#f6f7f7',
						borderRadius: '4px',
						fontSize: '12px',
					},
				},
					el( 'span', { style: { flex: '1 1 auto', minWidth: 0, overflowWrap: 'break-word' } }, label ),
					el( 'div', { style: { display: 'flex', alignItems: 'center', gap: '2px', flexShrink: 0 } },
						el( components.Button, {
							size: 'small',
							variant: 'tertiary',
							disabled: index === 0,
							onClick: function () { move( index, -1 ); },
							'aria-label': __( 'Move up', 'nimsb' ) + ': ' + label,
						}, '\u2191' ),
						el( components.Button, {
							size: 'small',
							variant: 'tertiary',
							disabled: index === ids.length - 1,
							onClick: function () { move( index, 1 ); },
							'aria-label': __( 'Move down', 'nimsb' ) + ': ' + label,
						}, '\u2193' ),
						el( components.Button, {
							size: 'small',
							variant: 'tertiary',
							isDestructive: true,
							onClick: function () {
								props.onChange( ids.filter( function ( item ) { return item !== id; } ) );
							},
							'aria-label': __( 'Remove', 'nimsb' ) + ': ' + label,
						}, '\u00D7' )
					)
				);
			} ) )
		);
	}

	blocks.registerBlockType( 'nimsb/team-members', {
		apiVersion: 3,
		title: __( 'Team Members', 'nimsb' ),
		description: __( 'Display members from the Teams post type as cards with a profile modal.', 'nimsb' ),
		icon: 'groups',
		category: 'nimsb-layout',
		supports: {
			align: [ 'wide', 'full' ],
			anchor: true,
			customClassName: true,
			html: false,
		},
		attributes: {
			source: { type: 'string', enum: [ 'manual', 'all' ], default: 'manual' },
			memberIds: { type: 'array', items: { type: 'number' }, default: [] },
			orderBy: { type: 'string', enum: [ 'title', 'menu_order', 'date' ], default: 'title' },
			order: { type: 'string', enum: [ 'ASC', 'DESC' ], default: 'ASC' },
			limit: { type: 'number', default: 0 },
			columns: { type: 'number', default: 3 },
			colorPreset: { type: 'string', enum: [ 'lilac', 'secondary-blue', 'custom' ], default: 'lilac' },
			cardBackgroundColor: { type: 'string', default: '' },
			cardTextColor: { type: 'string', default: '' },
			cardHoverTextColor: { type: 'string', default: '' },
			cardHoverBackgroundColor: { type: 'string', default: '' },
			modalBackgroundColor: { type: 'string', default: '' },
			modalTextColor: { type: 'string', default: '' },
			modalRoleColor: { type: 'string', default: '' },
			modalScrollbarThumbColor: { type: 'string', default: '' },
			cardRadius: { type: 'number', default: 32 },
			roleUppercase: { type: 'boolean', default: false },
			grayscalePhoto: { type: 'boolean', default: true },
			showContactLinks: { type: 'boolean', default: true },
			showPattern: { type: 'boolean', default: true },
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = blockEditor.useBlockProps();

			var presetOptions = Object.keys( presets ).map( function ( key ) {
				return {
					label: ( presets[ key ] && presets[ key ].label ) || key,
					value: key,
				};
			} );

			var isEmptyManual = attributes.source === 'manual' && ( ! Array.isArray( attributes.memberIds ) || attributes.memberIds.length === 0 );

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, { title: __( 'Members', 'nimsb' ), initialOpen: true },
						el( components.SelectControl, {
							label: __( 'Source', 'nimsb' ),
							value: attributes.source,
							options: [
								{ label: __( 'Select members manually', 'nimsb' ), value: 'manual' },
								{ label: __( 'All published team members', 'nimsb' ), value: 'all' },
							],
							onChange: function ( value ) {
								setAttributes( { source: value } );
							},
						} ),
						attributes.source === 'manual' && el( TeamMemberSelector, {
							ids: attributes.memberIds,
							onChange: function ( nextIds ) {
								setAttributes( { memberIds: nextIds } );
							},
						} ),
						attributes.source === 'all' && el( element.Fragment, null,
							el( components.SelectControl, {
								label: __( 'Order by', 'nimsb' ),
								value: attributes.orderBy,
								options: [
									{ label: __( 'Name (Title)', 'nimsb' ), value: 'title' },
									{ label: __( 'Menu order', 'nimsb' ), value: 'menu_order' },
									{ label: __( 'Publish date', 'nimsb' ), value: 'date' },
								],
								onChange: function ( value ) {
									setAttributes( { orderBy: value } );
								},
							} ),
							el( components.SelectControl, {
								label: __( 'Order', 'nimsb' ),
								value: attributes.order,
								options: [
									{ label: __( 'Ascending', 'nimsb' ), value: 'ASC' },
									{ label: __( 'Descending', 'nimsb' ), value: 'DESC' },
								],
								onChange: function ( value ) {
									setAttributes( { order: value } );
								},
							} ),
							el( components.RangeControl, {
								label: __( 'Maximum members (0 = all)', 'nimsb' ),
								value: attributes.limit,
								min: 0,
								max: 50,
								onChange: function ( value ) {
									setAttributes( { limit: Number( value ) || 0 } );
								},
							} )
						)
					),
					el( components.PanelBody, { title: __( 'Layout & Display', 'nimsb' ), initialOpen: true },
						el( components.RangeControl, {
							label: __( 'Desktop columns', 'nimsb' ),
							value: attributes.columns,
							min: 1,
							max: 4,
							onChange: function ( value ) {
								setAttributes( { columns: Number( value ) || 3 } );
							},
						} ),
						el( components.RangeControl, {
							label: __( 'Card border radius (px)', 'nimsb' ),
							value: attributes.cardRadius,
							min: 0,
							max: 60,
							onChange: function ( value ) {
								setAttributes( { cardRadius: typeof value === 'number' ? value : 32 } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Uppercase role on card', 'nimsb' ),
							checked: Boolean( attributes.roleUppercase ),
							onChange: function ( value ) {
								setAttributes( { roleUppercase: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Grayscale photos', 'nimsb' ),
							checked: Boolean( attributes.grayscalePhoto ),
							onChange: function ( value ) {
								setAttributes( { grayscalePhoto: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show contact links in modal', 'nimsb' ),
							help: __( 'Displays ORCID, Email, LinkedIn, and CiênciaVitae when filled on the member.', 'nimsb' ),
							checked: Boolean( attributes.showContactLinks ),
							onChange: function ( value ) {
								setAttributes( { showContactLinks: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show decorative random pattern in modal', 'nimsb' ),
							help: __( 'Randomly varies between the 6 NIMSB SVG patterns.', 'nimsb' ),
							checked: Boolean( attributes.showPattern ),
							onChange: function ( value ) {
								setAttributes( { showPattern: value } );
							},
						} )
					),
					el( components.PanelBody, { title: __( 'Card Style Preset', 'nimsb' ), initialOpen: true },
						el( components.SelectControl, {
							label: __( 'Color preset', 'nimsb' ),
							value: attributes.colorPreset,
							options: presetOptions,
							onChange: function ( value ) {
								if ( value === 'lilac' || value === 'secondary-blue' ) {
									setAttributes( {
										colorPreset: value,
										cardBackgroundColor: '',
										cardTextColor: '',
										cardHoverTextColor: '',
										cardHoverBackgroundColor: '',
									} );
								} else {
									setAttributes( { colorPreset: value } );
								}
							},
						} )
					),
					el( blockEditor.PanelColorSettings, {
						title: __( 'Card Colors', 'nimsb' ),
						initialOpen: false,
						colorSettings: [
							{
								value: attributes.cardBackgroundColor,
								onChange: function ( color ) {
									setAttributes( { cardBackgroundColor: color || '' } );
								},
								label: __( 'Card background', 'nimsb' ),
							},
							{
								value: attributes.cardTextColor,
								onChange: function ( color ) {
									setAttributes( { cardTextColor: color || '' } );
								},
								label: __( 'Card text & icon', 'nimsb' ),
							},
							{
								value: attributes.cardHoverTextColor,
								onChange: function ( color ) {
									setAttributes( { cardHoverTextColor: color || '' } );
								},
								label: __( 'Card hover text & icon', 'nimsb' ),
							},
							{
								value: attributes.cardHoverBackgroundColor,
								onChange: function ( color ) {
									setAttributes( { cardHoverBackgroundColor: color || '' } );
								},
								label: __( 'Card hover background', 'nimsb' ),
							},
						],
					} ),
					el( blockEditor.PanelColorSettings, {
						title: __( 'Modal Colors', 'nimsb' ),
						initialOpen: false,
						colorSettings: [
							{
								value: attributes.modalBackgroundColor,
								onChange: function ( color ) {
									setAttributes( { modalBackgroundColor: color || '' } );
								},
								label: __( 'Modal background', 'nimsb' ),
							},
							{
								value: attributes.modalTextColor,
								onChange: function ( color ) {
									setAttributes( { modalTextColor: color || '' } );
								},
								label: __( 'Modal text & close icon', 'nimsb' ),
							},
							{
								value: attributes.modalRoleColor,
								onChange: function ( color ) {
									setAttributes( { modalRoleColor: color || '' } );
								},
								label: __( 'Modal role', 'nimsb' ),
							},
							{
								value: attributes.modalScrollbarThumbColor,
								onChange: function ( color ) {
									setAttributes( { modalScrollbarThumbColor: color || '' } );
								},
								label: __( 'Modal scrollbar accent', 'nimsb' ),
							},
						],
					} )
				),
				el( 'div', blockProps,
					isEmptyManual
						? el( components.Placeholder, {
							icon: 'groups',
							label: __( 'Team Members', 'nimsb' ),
							instructions: __( 'Select one or more members from the Teams post type in the block sidebar, or display all published members.', 'nimsb' ),
						},
							el( components.Button, {
								variant: 'secondary',
								onClick: function () {
									setAttributes( { source: 'all' } );
								},
							}, __( 'Show all team members', 'nimsb' ) )
						)
						: el( serverSideRender, {
							block: 'nimsb/team-members',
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
	window.wp.htmlEntities,
	window.wp.serverSideRender
);
