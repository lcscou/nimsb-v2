( function ( blocks, blockEditor, components, element, i18n, apiFetch, htmlEntities, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;
	var config = window.nimsbTechPlatformsConfig || {};
	var restBase = config.restBase || 'technology-platform';
	var areasRestBase = config.areasRestBase || 'research-areas';
	var categoryMap = config.categories || {
		'omics-and-data-analysis': __( 'OMICS & DATA ANALYSIS', 'nimsb' ),
		'disease-models': __( 'DISEASE MODELS', 'nimsb' ),
	};

	function decodeTitle( post ) {
		var raw = post && post.title && post.title.rendered
			? htmlEntities.decodeEntities( String( post.title.rendered ).replace( /<[^>]*>/g, '' ) ).trim()
			: '';
		return ( raw || __( '(Untitled)', 'nimsb' ) ) + ( post && post.id ? ' (#' + post.id + ')' : '' );
	}

	function buildCategoryOptions() {
		var options = [ { label: __( 'All categories', 'nimsb' ), value: '' } ];
		Object.keys( categoryMap ).forEach( function ( key ) {
			options.push( { label: categoryMap[ key ], value: key } );
		} );
		return options;
	}

	function TechnologyPlatformSelector( props ) {
		var selectedId = Number( props.value || 0 );
		var searchState = element.useState( '' );
		var search = searchState[ 0 ];
		var setSearch = searchState[ 1 ];
		var pageState = element.useState( 1 );
		var page = pageState[ 0 ];
		var setPage = pageState[ 1 ];
		var resultsState = element.useState( [] );
		var results = resultsState[ 0 ];
		var setResults = resultsState[ 1 ];
		var selectedPostState = element.useState( null );
		var selectedPost = selectedPostState[ 0 ];
		var setSelectedPost = selectedPostState[ 1 ];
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
						setError( __( 'Could not load technology platforms. Confirm the post type is available in REST.', 'nimsb' ) );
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
			if ( ! selectedId ) {
				setSelectedPost( null );
				return;
			}
			apiFetch( { path: '/wp/v2/' + restBase + '/' + selectedId + '?_fields=id,title' } ).then( function ( post ) {
				if ( ! cancelled ) {
					setSelectedPost( post );
				}
			} ).catch( function () {
				if ( ! cancelled ) {
					setSelectedPost( { id: selectedId, unavailable: true } );
				}
			} );

			return function () {
				cancelled = true;
			};
		}, [ selectedId ] );

		return el( 'div', { className: 'nimsb-tp-selector' },
			selectedId > 0 && el( 'div', {
				style: {
					display: 'flex',
					alignItems: 'center',
					justifyContent: 'space-between',
					gap: '8px',
					padding: '8px 10px',
					marginBottom: '12px',
					background: '#f6f7f7',
					border: '1px solid #dcdcde',
					borderRadius: '4px',
					fontSize: '12px',
				},
			},
				el( 'span', { style: { flex: '1 1 auto', minWidth: 0, overflowWrap: 'break-word' } },
					selectedPost && ! selectedPost.unavailable
						? decodeTitle( selectedPost )
						: ( selectedPost ? __( 'Unavailable platform', 'nimsb' ) : __( 'Loading platform…', 'nimsb' ) ) + ' (#' + selectedId + ')'
				),
				el( components.Button, {
					size: 'small',
					variant: 'tertiary',
					isDestructive: true,
					onClick: function () { props.onChange( 0 ); },
				}, __( 'Clear', 'nimsb' ) )
			),
			el( components.SearchControl, {
				label: __( 'Search technology platforms', 'nimsb' ),
				value: search,
				onChange: function ( value ) {
					setPage( 1 );
					setSearch( value );
				},
			} ),
			error && el( components.Notice, { status: 'error', isDismissible: false }, error ),
			loading ? el( components.Spinner ) : el( 'div', null,
				results.length === 0 && ! error && el( 'p', { style: { color: '#6a7280', fontSize: '12px' } }, __( 'No technology platforms found.', 'nimsb' ) ),
				results.length > 0 && el( 'ul', {
					style: {
						listStyle: 'none',
						margin: '8px 0',
						padding: 0,
						maxHeight: '220px',
						overflowY: 'auto',
						border: '1px solid #dcdcde',
						borderRadius: '4px',
					},
				}, results.map( function ( post, idx ) {
					var isSelected = selectedId === post.id;
					return el( 'li', {
						key: post.id,
						style: { borderTop: idx > 0 ? '1px solid #f0f0f1' : 'none' },
					},
						el( components.Button, {
							variant: isSelected ? 'primary' : 'tertiary',
							style: {
								width: '100%',
								height: 'auto',
								padding: '6px 8px',
								whiteSpace: 'normal',
								textAlign: 'left',
								justifyContent: 'flex-start',
							},
							onClick: function () {
								setSelectedPost( post );
								props.onChange( post.id );
							},
						}, ( isSelected ? '\u2713 ' : '' ) + decodeTitle( post ) )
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
			el( 'p', { style: { color: '#6a7280', fontSize: '12px', marginTop: '10px', marginBottom: 0 } },
				__( 'Leave unselected when placing this card inside a Technology Platforms Query Loop to use each item automatically.', 'nimsb' )
			)
		);
	}

	blocks.registerBlockType( 'nimsb/technology-platform-card', {
		apiVersion: 3,
		title: __( 'Technology Platform Card', 'nimsb' ),
		description: __( 'Displays a single Technology Platform horizontal card with masked background image and automatic external link support.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'admin-tools',
		keywords: [
			__( 'technology platform', 'nimsb' ),
			__( 'card', 'nimsb' ),
			__( 'facility', 'nimsb' ),
			__( 'nimsb', 'nimsb' ),
		],
		usesContext: [ 'postId', 'postType' ],
		supports: {
			anchor: true,
			customClassName: true,
			html: false,
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var context = props.context || {};
			var blockProps = blockEditor.useBlockProps();

			var effectivePostId = Number( attributes.postId || 0 );
			if ( ! effectivePostId && context.postId && ( ! context.postType || context.postType === 'technology-platform' ) ) {
				effectivePostId = Number( context.postId );
			}

			var renderAttributes = Object.assign( {}, attributes, {
				postId: effectivePostId,
			} );

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, {
						title: __( 'Technology Platform', 'nimsb' ),
						initialOpen: true,
					},
						el( TechnologyPlatformSelector, {
							value: attributes.postId,
							onChange: function ( nextId ) {
								setAttributes( { postId: Number( nextId || 0 ) } );
							},
						} )
					),
					el( components.PanelBody, {
						title: __( 'Card Appearance', 'nimsb' ),
						initialOpen: false,
					},
						el( components.RangeControl, {
							label: __( 'Card min-height (px)', 'nimsb' ),
							value: Number( attributes.cardMinHeight || 130 ),
							min: 80,
							max: 260,
							step: 5,
							onChange: function ( value ) {
								setAttributes( { cardMinHeight: Number( value || 130 ) } );
							},
						} ),
						el( components.RangeControl, {
							label: __( 'Border radius (px)', 'nimsb' ),
							value: Number( attributes.cardRadius !== undefined ? attributes.cardRadius : 28 ),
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
						block: 'nimsb/technology-platform-card',
						attributes: renderAttributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/technology-platforms', {
		apiVersion: 3,
		title: __( 'Technology Platforms List', 'nimsb' ),
		description: __( 'Displays the Technology Platforms card list with ordering, category and research area filtering, and external link handling.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'list-view',
		keywords: [
			__( 'technology platforms', 'nimsb' ),
			__( 'facilities', 'nimsb' ),
			__( 'list', 'nimsb' ),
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
				{ label: __( 'All research areas', 'nimsb' ), value: '' },
			] );
			var areaOptions = areaOptionsState[ 0 ];
			var setAreaOptions = areaOptionsState[ 1 ];

			element.useEffect( function () {
				var cancelled = false;
				apiFetch( {
					path: '/wp/v2/' + areasRestBase + '?per_page=100&_fields=slug,name',
				} ).then( function ( terms ) {
					if ( cancelled || ! Array.isArray( terms ) ) {
						return;
					}
					var next = [ { label: __( 'All research areas', 'nimsb' ), value: '' } ];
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
						title: __( 'Query & Filtering', 'nimsb' ),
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
						el( components.SelectControl, {
							label: __( 'Category (SCF field)', 'nimsb' ),
							value: attributes.category || '',
							options: buildCategoryOptions(),
							onChange: function ( value ) {
								setAttributes( { category: value } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Research Area (taxonomy)', 'nimsb' ),
							value: attributes.researchArea || '',
							options: areaOptions,
							onChange: function ( value ) {
								setAttributes( { researchArea: value } );
							},
						} ),
						el( components.RangeControl, {
							label: __( 'Maximum items (0 = all)', 'nimsb' ),
							value: Number( attributes.limit || 0 ),
							min: 0,
							max: 30,
							onChange: function ( value ) {
								setAttributes( { limit: Number( value || 0 ) } );
							},
						} )
					),
					el( components.PanelBody, {
						title: __( 'Appearance & Texts', 'nimsb' ),
						initialOpen: false,
					},
						el( components.RangeControl, {
							label: __( 'Card min-height (px)', 'nimsb' ),
							value: Number( attributes.cardMinHeight || 130 ),
							min: 80,
							max: 260,
							step: 5,
							onChange: function ( value ) {
								setAttributes( { cardMinHeight: Number( value || 130 ) } );
							},
						} ),
						el( components.RangeControl, {
							label: __( 'Border radius (px)', 'nimsb' ),
							value: Number( attributes.cardRadius !== undefined ? attributes.cardRadius : 28 ),
							min: 0,
							max: 60,
							step: 2,
							onChange: function ( value ) {
								setAttributes( { cardRadius: Number( value ) } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Empty results message', 'nimsb' ),
							value: attributes.emptyMessage || '',
							onChange: function ( value ) {
								setAttributes( { emptyMessage: value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/technology-platforms',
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
