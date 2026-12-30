( function ( blocks, blockEditor, components, element, i18n, apiFetch, htmlEntities, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;

	function NewsSelector( props ) {
		var ids = props.ids;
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
		var moreState = element.useState( false );
		var hasMore = moreState[ 0 ];
		var setHasMore = moreState[ 1 ];
		var errorState = element.useState( '' );
		var error = errorState[ 0 ];
		var setError = errorState[ 1 ];

		element.useEffect( function () {
			var cancelled = false;
			setLoading( true );
			setError( '' );
			var timeout = setTimeout( function () {
				var path = '/wp/v2/news?status=publish&per_page=20&page=' + page +
					'&_fields=id,title&search=' + encodeURIComponent( search );
				apiFetch( { path: path, parse: false } ).then( function ( response ) {
					var totalPages = Number( response.headers.get( 'X-WP-TotalPages' ) );
					return response.json().then( function ( posts ) {
						if ( ! cancelled ) {
							setResults( posts );
							setHasMore( page < totalPages );
							setLoading( false );
						}
					} );
				} ).catch( function () {
					if ( ! cancelled ) {
						setResults( [] );
						setError( __( 'Could not load news. Try searching again.', 'nimsb' ) );
						setLoading( false );
					}
				} );
			}, 250 );
			return function () { cancelled = true; clearTimeout( timeout ); };
		}, [ search, page ] );

		element.useEffect( function () {
			var cancelled = false;
			var missing = ids.filter( function ( id ) { return ! selected[ id ]; } );
			missing.forEach( function ( id ) {
				apiFetch( { path: '/wp/v2/news/' + id + '?_fields=id,title' } ).then( function ( post ) {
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
			return function () { cancelled = true; };
		}, [ ids.join( ',' ) ] );

		function title( post ) {
			var text = post.title && post.title.rendered ?
				htmlEntities.decodeEntities( post.title.rendered.replace( /<[^>]*>/g, '' ) ) :
				__( '(Untitled)', 'nimsb' );
			return text + ' (#' + post.id + ')';
		}

		function move( index, offset ) {
			var next = ids.slice();
			var item = next.splice( index, 1 )[ 0 ];
			next.splice( index + offset, 0, item );
			props.onChange( next );
		}

		return el( 'div', { className: 'nimsb-hero-selector' },
			el( components.SearchControl, {
				label: __( 'Search published news', 'nimsb' ),
				value: search,
				onChange: function ( value ) { setPage( 1 ); setSearch( value ); },
			} ),
			error && el( components.Notice, { status: 'error', isDismissible: false }, error ),
			loading ? el( components.Spinner ) : el( 'div', null,
				results.length === 0 && ! error && el( 'p', null, __( 'No news found.', 'nimsb' ) ),
				el( 'ul', null, results.map( function ( post ) {
					return el( 'li', { key: post.id },
						el( components.Button, {
							variant: 'tertiary',
							style: { height: 'auto', whiteSpace: 'normal', textAlign: 'left', justifyContent: 'flex-start' },
							disabled: ids.indexOf( post.id ) !== -1,
							onClick: function () {
								setSelected( function ( current ) {
									var next = Object.assign( {}, current );
									next[ post.id ] = post;
									return next;
								} );
								props.onChange( ids.concat( post.id ) );
							},
						}, '+ ' + title( post ) )
					);
				} ) ),
				el( components.Button, { disabled: page <= 1, onClick: function () { setPage( page - 1 ); } }, __( 'Previous', 'nimsb' ) ),
				el( 'span', null, ' ' + page + ' ' ),
				el( components.Button, { disabled: ! hasMore, onClick: function () { setPage( page + 1 ); } }, __( 'Next', 'nimsb' ) )
			),
			el( 'h3', null, __( 'Selected news', 'nimsb' ) ),
			ids.length === 0 && el( 'p', null, __( 'Select at least one news item.', 'nimsb' ) ),
			el( 'ol', null, ids.map( function ( id, index ) {
				var post = selected[ id ];
				var label = post && ! post.unavailable ? title( post ) :
					( post ? __( 'Unavailable news', 'nimsb' ) : __( 'Loading news', 'nimsb' ) ) + ' (#' + id + ')';
				return el( 'li', { key: id },
					el( 'span', null, label ),
					el( 'div', null,
						el( components.Button, { disabled: index === 0, onClick: function () { move( index, -1 ); }, 'aria-label': __( 'Move up', 'nimsb' ) + ': ' + label }, '\u2191' ),
						el( components.Button, { disabled: index === ids.length - 1, onClick: function () { move( index, 1 ); }, 'aria-label': __( 'Move down', 'nimsb' ) + ': ' + label }, '\u2193' ),
						el( components.Button, { isDestructive: true, onClick: function () { props.onChange( ids.filter( function ( item ) { return item !== id; } ) ); }, 'aria-label': __( 'Remove', 'nimsb' ) + ': ' + label }, __( 'Remove', 'nimsb' ) )
					)
				);
			} ) )
		);
	}

	blocks.registerBlockType( 'nimsb/hero', {
		apiVersion: 3,
		title: __( 'Hero', 'nimsb' ),
		icon: 'cover-image',
		category: 'nimsb-layout',
		supports: { align: [ 'full', 'wide' ], html: false },
		attributes: {
			backgroundType: { type: 'string', default: 'video' },
			backgroundImageId: { type: 'number', default: 0 },
			backgroundImageUrl: { type: 'string', default: '' },
			backgroundVideoId: { type: 'number', default: 0 },
			backgroundVideoUrl: { type: 'string', default: '' },
			postIds: { type: 'array', items: { type: 'number' }, default: [] },
			postSource: { type: 'string', enum: [ 'latest', 'manual' ] },
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var isImage = attributes.backgroundType === 'image';
			var mediaId = isImage ? attributes.backgroundImageId : attributes.backgroundVideoId;
			var mediaUrl = isImage ? attributes.backgroundImageUrl : attributes.backgroundVideoUrl;
			var source = attributes.postSource || ( attributes.postIds.length ? 'manual' : 'latest' );
			return el( 'div', blockEditor.useBlockProps(),
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, { title: __( 'Background', 'nimsb' ) },
						el( components.SelectControl, {
							label: __( 'Background type', 'nimsb' ),
							value: attributes.backgroundType,
							options: [ { label: __( 'Video', 'nimsb' ), value: 'video' }, { label: __( 'Image', 'nimsb' ), value: 'image' } ],
							onChange: function ( value ) { setAttributes( { backgroundType: value } ); },
						} ),
						el( blockEditor.MediaUploadCheck, null,
							el( blockEditor.MediaUpload, {
								onSelect: function ( media ) {
									setAttributes( isImage ? { backgroundImageId: media.id, backgroundImageUrl: media.url } : { backgroundVideoId: media.id, backgroundVideoUrl: media.url } );
								},
								allowedTypes: [ isImage ? 'image' : 'video' ],
								value: mediaId,
								render: function ( mediaProps ) {
									return el( 'div', null,
										mediaUrl && ( isImage ? el( 'img', { src: mediaUrl, alt: '', style: { width: '100%', height: '140px', objectFit: 'cover' } } ) : el( 'p', null, el( 'code', null, mediaUrl ) ) ),
										el( components.Button, { variant: 'secondary', onClick: mediaProps.open }, mediaUrl ? __( 'Replace background', 'nimsb' ) : __( 'Choose background', 'nimsb' ) )
									);
								},
							} )
						)
					),
					el( components.PanelBody, { title: __( 'News', 'nimsb' ) },
						el( components.SelectControl, {
							label: __( 'News source', 'nimsb' ),
							value: source,
							options: [ { label: __( 'Latest three news items', 'nimsb' ), value: 'latest' }, { label: __( 'Select news', 'nimsb' ), value: 'manual' } ],
							onChange: function ( value ) { setAttributes( { postSource: value } ); },
						} ),
						source === 'manual' && el( NewsSelector, { ids: attributes.postIds, onChange: function ( ids ) { setAttributes( { postIds: ids } ); } } )
					)
				),
				el( serverSideRender, { block: 'nimsb/hero', attributes: attributes } )
			);
		},
		save: function () { return null; },
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n, window.wp.apiFetch, window.wp.htmlEntities, window.wp.serverSideRender );
