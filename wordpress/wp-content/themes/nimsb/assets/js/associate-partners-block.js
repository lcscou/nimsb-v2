( function ( blocks, blockEditor, components, element, i18n, apiFetch, htmlEntities, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;
	var config = window.nimsbAssociatePartnersConfig || {};
	var restBase = config.restBase || 'associate-partner';

	function decodeTitle( post ) {
		var raw = post && post.title && post.title.rendered
			? htmlEntities.decodeEntities( String( post.title.rendered ).replace( /<[^>]*>/g, '' ) ).trim()
			: '';
		return ( raw || __( '(Untitled)', 'nimsb' ) ) + ( post && post.id ? ' (#' + post.id + ')' : '' );
	}

	function PartnerSelector( props ) {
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
						setError( __( 'Could not load associate partners. Confirm the Associate Partner post type is available in REST.', 'nimsb' ) );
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

		return el( 'div', { className: 'nimsb-partner-selector' },
			el( components.SearchControl, {
				label: __( 'Search associate partners', 'nimsb' ),
				value: search,
				onChange: function ( value ) {
					setPage( 1 );
					setSearch( value );
				},
			} ),
			error && el( components.Notice, { status: 'error', isDismissible: false }, error ),
			loading ? el( components.Spinner ) : el( 'div', null,
				results.length === 0 && ! error && el( 'p', { style: { color: '#6a7280', fontSize: '12px' } }, __( 'No associate partners found.', 'nimsb' ) ),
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
			}, __( 'Selected partners', 'nimsb' ) + ' (' + ids.length + ')' ),
			ids.length === 0 && el( 'p', { style: { color: '#6a7280', fontSize: '12px', marginTop: 0 } },
				__( 'Click partners above to add them in order.', 'nimsb' )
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
					: ( post ? __( 'Unavailable partner', 'nimsb' ) : __( 'Loading partner…', 'nimsb' ) ) + ' (#' + id + ')';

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

	blocks.registerBlockType( 'nimsb/associate-partners', {
		apiVersion: 3,
		title: __( 'Associate Partners', 'nimsb' ),
		description: __( 'Display Associate Partner institutions as logo cards with rounded title pills.', 'nimsb' ),
		icon: 'building',
		category: 'nimsb-layout',
		supports: {
			align: [ 'wide', 'full' ],
			anchor: true,
			customClassName: true,
			html: false,
		},
		attributes: {
			source: { type: 'string', enum: [ 'manual', 'all' ], default: 'manual' },
			partnerIds: { type: 'array', items: { type: 'number' }, default: [] },
			orderBy: { type: 'string', enum: [ 'title', 'menu_order', 'date' ], default: 'title' },
			order: { type: 'string', enum: [ 'ASC', 'DESC' ], default: 'ASC' },
			limit: { type: 'number', default: 0 },
			columns: { type: 'number', default: 4 },
			boxRadius: { type: 'number', default: 30 },
			showTitle: { type: 'boolean', default: true },
			titleUppercase: { type: 'boolean', default: true },
			grayscaleLogo: { type: 'boolean', default: false },
			linkMode: { type: 'string', enum: [ 'field', 'permalink', 'none' ], default: 'field' },
			openInNewTab: { type: 'boolean', default: true },
			boxBackgroundColor: { type: 'string', default: '' },
			boxBorderColor: { type: 'string', default: '' },
			titleBackgroundColor: { type: 'string', default: '' },
			titleTextColor: { type: 'string', default: '' },
			hoverBorderColor: { type: 'string', default: '' },
			hoverTitleBackgroundColor: { type: 'string', default: '' },
			hoverTitleTextColor: { type: 'string', default: '' },
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = blockEditor.useBlockProps();

			var isEmptyManual = attributes.source === 'manual' && ( ! Array.isArray( attributes.partnerIds ) || attributes.partnerIds.length === 0 );

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, { title: __( 'Partners', 'nimsb' ), initialOpen: true },
						el( components.SelectControl, {
							label: __( 'Source', 'nimsb' ),
							value: attributes.source,
							options: [
								{ label: __( 'Select partners manually', 'nimsb' ), value: 'manual' },
								{ label: __( 'All published associate partners', 'nimsb' ), value: 'all' },
							],
							onChange: function ( value ) {
								setAttributes( { source: value } );
							},
						} ),
						attributes.source === 'manual' && el( PartnerSelector, {
							ids: attributes.partnerIds,
							onChange: function ( nextIds ) {
								setAttributes( { partnerIds: nextIds } );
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
								label: __( 'Maximum partners (0 = all)', 'nimsb' ),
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
							max: 6,
							onChange: function ( value ) {
								setAttributes( { columns: Number( value ) || 4 } );
							},
						} ),
						el( components.RangeControl, {
							label: __( 'Logo box border radius (px)', 'nimsb' ),
							value: attributes.boxRadius,
							min: 0,
							max: 60,
							onChange: function ( value ) {
								setAttributes( { boxRadius: typeof value === 'number' ? value : 30 } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show title pill', 'nimsb' ),
							checked: Boolean( attributes.showTitle ),
							onChange: function ( value ) {
								setAttributes( { showTitle: value } );
							},
						} ),
						attributes.showTitle && el( components.ToggleControl, {
							label: __( 'Uppercase title', 'nimsb' ),
							checked: Boolean( attributes.titleUppercase ),
							onChange: function ( value ) {
								setAttributes( { titleUppercase: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Grayscale logos', 'nimsb' ),
							checked: Boolean( attributes.grayscaleLogo ),
							onChange: function ( value ) {
								setAttributes( { grayscaleLogo: value } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Card link source', 'nimsb' ),
							value: attributes.linkMode,
							options: [
								{ label: __( 'External link field (SCF "link")', 'nimsb' ), value: 'field' },
								{ label: __( 'Partner post permalink', 'nimsb' ), value: 'permalink' },
								{ label: __( 'No link', 'nimsb' ), value: 'none' },
							],
							onChange: function ( value ) {
								setAttributes( { linkMode: value } );
							},
						} ),
						attributes.linkMode !== 'none' && el( components.ToggleControl, {
							label: __( 'Open link in new tab', 'nimsb' ),
							checked: Boolean( attributes.openInNewTab ),
							onChange: function ( value ) {
								setAttributes( { openInNewTab: value } );
							},
						} )
					),
					el( blockEditor.PanelColorSettings, {
						title: __( 'Colors', 'nimsb' ),
						initialOpen: false,
						colorSettings: [
							{
								value: attributes.boxBackgroundColor,
								onChange: function ( color ) {
									setAttributes( { boxBackgroundColor: color || '' } );
								},
								label: __( 'Logo box background', 'nimsb' ),
							},
							{
								value: attributes.boxBorderColor,
								onChange: function ( color ) {
									setAttributes( { boxBorderColor: color || '' } );
								},
								label: __( 'Logo box border', 'nimsb' ),
							},
							{
								value: attributes.titleBackgroundColor,
								onChange: function ( color ) {
									setAttributes( { titleBackgroundColor: color || '' } );
								},
								label: __( 'Title pill background', 'nimsb' ),
							},
							{
								value: attributes.titleTextColor,
								onChange: function ( color ) {
									setAttributes( { titleTextColor: color || '' } );
								},
								label: __( 'Title pill text', 'nimsb' ),
							},
							{
								value: attributes.hoverBorderColor,
								onChange: function ( color ) {
									setAttributes( { hoverBorderColor: color || '' } );
								},
								label: __( 'Hover border (linked cards)', 'nimsb' ),
							},
							{
								value: attributes.hoverTitleBackgroundColor,
								onChange: function ( color ) {
									setAttributes( { hoverTitleBackgroundColor: color || '' } );
								},
								label: __( 'Hover title background', 'nimsb' ),
							},
							{
								value: attributes.hoverTitleTextColor,
								onChange: function ( color ) {
									setAttributes( { hoverTitleTextColor: color || '' } );
								},
								label: __( 'Hover title text', 'nimsb' ),
							},
						],
					} )
				),
				el( 'div', blockProps,
					isEmptyManual
						? el( components.Placeholder, {
							icon: 'building',
							label: __( 'Associate Partners', 'nimsb' ),
							instructions: __( 'Select one or more partners from the Associate Partners post type in the block sidebar, or display all published partners.', 'nimsb' ),
						},
							el( components.Button, {
								variant: 'secondary',
								onClick: function () {
									setAttributes( { source: 'all' } );
								},
							}, __( 'Show all associate partners', 'nimsb' ) )
						)
						: el( serverSideRender, {
							block: 'nimsb/associate-partners',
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
