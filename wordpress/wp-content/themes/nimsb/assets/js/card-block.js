( function ( blocks, blockEditor, components, element, i18n, apiFetch, htmlEntities ) {
	var el = element.createElement;
	var __ = i18n.__;
	var config = window.nimsbCardBlockConfig || {};
	var stylesMap = config.styles || {
		'call-card': {
			label: __( 'Call Card (Image + Box)', 'nimsb' ),
			description: __( 'Rounded image container paired with a solid rounded title box.', 'nimsb' ),
			isDefault: true,
		},
	};
	var postTypes = Array.isArray( config.postTypes ) && config.postTypes.length
		? config.postTypes
		: [
			{ slug: 'news', restBase: 'news', label: __( 'News', 'nimsb' ) },
			{ slug: 'post', restBase: 'posts', label: __( 'Posts', 'nimsb' ) },
			{ slug: 'page', restBase: 'pages', label: __( 'Pages', 'nimsb' ) },
		];

	function stripHtml( value ) {
		return htmlEntities.decodeEntities( String( value || '' ).replace( /<[^>]*>/g, '' ) ).trim();
	}

	function findPostType( slug ) {
		for ( var i = 0; i < postTypes.length; i++ ) {
			if ( postTypes[ i ].slug === slug ) {
				return postTypes[ i ];
			}
		}
		return postTypes[ 0 ];
	}

	function getStyleOptions() {
		return Object.keys( stylesMap ).map( function ( key ) {
			return {
				label: stylesMap[ key ].label || key,
				value: key,
			};
		} );
	}

	function getVariations() {
		return Object.keys( stylesMap ).map( function ( key ) {
			return {
				name: 'card-' + key,
				title: stylesMap[ key ].label || key,
				description: stylesMap[ key ].description || '',
				attributes: { cardStyle: key },
				isDefault: Boolean( stylesMap[ key ].isDefault ),
				scope: [ 'inserter', 'transform' ],
			};
		} );
	}

	function getFeaturedMedia( post ) {
		var embedded = post && post._embedded && post._embedded[ 'wp:featuredmedia' ];
		if ( ! Array.isArray( embedded ) || ! embedded.length ) {
			return { id: 0, url: '', alt: '' };
		}
		var media = embedded[ 0 ];
		if ( ! media || media.code ) {
			return { id: 0, url: '', alt: '' };
		}
		var sizes = media.media_details && media.media_details.sizes;
		var url = ( sizes && sizes.large && sizes.large.source_url ) || media.source_url || '';
		return {
			id: media.id || 0,
			url: url,
			alt: media.alt_text || '',
		};
	}

	function PostSelector( props ) {
		var currentType = findPostType( props.postType );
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
			if ( ! props.postId ) {
				setSelectedPost( null );
				return;
			}
			var cancelled = false;
			apiFetch( {
				path: '/wp/v2/' + currentType.restBase + '/' + props.postId + '?_fields=id,title,link',
			} ).then( function ( post ) {
				if ( ! cancelled ) {
					setSelectedPost( post );
				}
			} ).catch( function () {
				if ( ! cancelled ) {
					setSelectedPost( { id: props.postId, unavailable: true } );
				}
			} );
			return function () { cancelled = true; };
		}, [ props.postId, currentType.restBase ] );

		element.useEffect( function () {
			var cancelled = false;
			setLoading( true );
			setError( '' );
			var timer = setTimeout( function () {
				var path = '/wp/v2/' + currentType.restBase +
					'?status=publish&per_page=10&page=' + page +
					'&_embed=wp:featuredmedia&_fields=id,title,link,featured_media,_links,_embedded' +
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
						setError( __( 'Could not load items. Try another search.', 'nimsb' ) );
						setLoading( false );
					}
				} );
			}, 250 );
			return function () {
				cancelled = true;
				clearTimeout( timer );
			};
		}, [ currentType.restBase, search, page ] );

		function formatTitle( post ) {
			if ( ! post || post.unavailable ) {
				return __( 'Unavailable item', 'nimsb' ) + ( post ? ' (#' + post.id + ')' : '' );
			}
			var raw = post.title && post.title.rendered ? stripHtml( post.title.rendered ) : __( '(Untitled)', 'nimsb' );
			return raw + ' (#' + post.id + ')';
		}

		return el( 'div', { className: 'nimsb-card-post-selector' },
			el( components.SelectControl, {
				label: __( 'Content type', 'nimsb' ),
				value: currentType.slug,
				options: postTypes.map( function ( type ) {
					return { label: type.label, value: type.slug };
				} ),
				onChange: function ( nextType ) {
					setPage( 1 );
					setSearch( '' );
					props.onChangePostType( nextType );
				},
			} ),
			el( components.SearchControl, {
				label: __( 'Search published items', 'nimsb' ),
				value: search,
				onChange: function ( value ) {
					setPage( 1 );
					setSearch( value );
				},
			} ),
			error && el( components.Notice, { status: 'error', isDismissible: false }, error ),
			loading ? el( components.Spinner ) : el( 'div', null,
				results.length === 0 && ! error && el( 'p', null, __( 'No items found.', 'nimsb' ) ),
				results.length > 0 && el( 'ul', { className: 'nimsb-card-post-selector__results' },
					results.map( function ( post ) {
						var isSelected = props.postId === post.id;
						return el( 'li', { key: post.id },
							el( components.Button, {
								variant: isSelected ? 'primary' : 'tertiary',
								style: {
									width: '100%',
									height: 'auto',
									padding: '0.5rem 0.75rem',
									whiteSpace: 'normal',
									textAlign: 'left',
									justifyContent: 'flex-start',
								},
								onClick: function () {
									setSelectedPost( post );
									props.onSelectPost( {
										postId: post.id,
										postType: currentType.slug,
										title: post.title && post.title.rendered ? stripHtml( post.title.rendered ) : '',
										linkUrl: post.link || '',
										media: getFeaturedMedia( post ),
									} );
								},
							}, formatTitle( post ) )
						);
					} )
				),
				( page > 1 || hasMore ) && el( 'div', { className: 'nimsb-card-post-selector__pagination' },
					el( components.Button, {
						variant: 'secondary',
						size: 'small',
						disabled: page <= 1,
						onClick: function () { setPage( page - 1 ); },
					}, __( 'Previous', 'nimsb' ) ),
					el( 'span', null, String( page ) ),
					el( components.Button, {
						variant: 'secondary',
						size: 'small',
						disabled: ! hasMore,
						onClick: function () { setPage( page + 1 ); },
					}, __( 'Next', 'nimsb' ) )
				)
			),
			props.postId > 0 && el( 'div', { className: 'nimsb-card-post-selector__selected' },
				el( 'span', null, selectedPost ? formatTitle( selectedPost ) : __( 'Loading item…', 'nimsb' ) ),
				el( components.Button, {
					variant: 'link',
					isDestructive: true,
					onClick: props.onClearPost,
				}, __( 'Clear', 'nimsb' ) )
			)
		);
	}

	function CallCardPreview( props ) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var titleTag = attributes.titleTag || 'h3';

		return el( element.Fragment, null,
			attributes.showImage && el( 'div', { className: 'call-before-bg-img' },
				el( 'div', { className: 'inner-container call-bg-image position-relative d-block' },
					el( blockEditor.MediaUploadCheck, null,
						el( blockEditor.MediaUpload, {
							onSelect: function ( media ) {
								setAttributes( {
									imageId: media.id || 0,
									imageUrl: ( media.sizes && media.sizes.large && media.sizes.large.url ) || media.url || '',
									imageAlt: media.alt || attributes.imageAlt || '',
								} );
							},
							allowedTypes: [ 'image' ],
							value: attributes.imageId,
							render: function ( mediaProps ) {
								if ( attributes.imageUrl ) {
									return el( element.Fragment, null,
										el( 'img', {
											className: 'img-bg-col',
											src: attributes.imageUrl,
											alt: attributes.imageAlt || '',
										} ),
										el( 'div', { className: 'nimsb-card__media-overlay' },
											el( components.Button, {
												variant: 'secondary',
												size: 'small',
												onClick: mediaProps.open,
											}, __( 'Replace image', 'nimsb' ) ),
											el( components.Button, {
												variant: 'secondary',
												size: 'small',
												isDestructive: true,
												onClick: function () {
													setAttributes( { imageId: 0, imageUrl: '', imageAlt: '' } );
												},
											}, __( 'Remove', 'nimsb' ) )
										)
									);
								}
								return el( 'div', { className: 'nimsb-card__image-placeholder' },
									el( components.Button, {
										variant: 'secondary',
										onClick: mediaProps.open,
									}, __( 'Add image', 'nimsb' ) )
								);
							},
						} )
					)
				)
			),
			el( 'div', { className: 'content nimsb-card__content' },
				el( blockEditor.RichText, {
					tagName: titleTag,
					className: 'call__card--title fs-6 unl-card-heading h-fit nimsb-card__title-input',
					value: attributes.title,
					allowedFormats: [],
					placeholder: __( 'Card title…', 'nimsb' ),
					onChange: function ( value ) {
						setAttributes( { title: value } );
					},
				} )
			)
		);
	}

	blocks.registerBlockType( 'nimsb/card', {
		apiVersion: 3,
		title: __( 'Card', 'nimsb' ),
		description: __( 'Reusable card with selectable visual styles and link options.', 'nimsb' ),
		icon: 'id-alt',
		category: 'nimsb-layout',
		supports: {
			anchor: true,
			customClassName: true,
			html: false,
		},
		attributes: {
			cardStyle: {
				type: 'string',
				enum: Object.keys( stylesMap ),
				default: 'call-card',
			},
			linkUrl: { type: 'string', default: '' },
			linkTarget: { type: 'string', enum: [ '_self', '_blank' ], default: '_self' },
			linkRel: { type: 'string', default: '' },
			linkTitle: { type: 'string', default: '' },
			linkAriaLabel: { type: 'string', default: '' },
			sourceType: { type: 'string', enum: [ 'manual', 'post' ], default: 'manual' },
			postType: { type: 'string', default: 'news' },
			postId: { type: 'number', default: 0 },
			showImage: { type: 'boolean', default: true },
			imageId: { type: 'number', default: 0 },
			imageUrl: { type: 'string', default: '' },
			imageAlt: { type: 'string', default: '' },
			title: { type: 'string', default: '' },
			titleTag: { type: 'string', enum: [ 'h2', 'h3', 'h4', 'p', 'div' ], default: 'h3' },
			boxBackgroundColor: { type: 'string', default: '' },
			boxTextColor: { type: 'string', default: '' },
		},
		variations: getVariations(),
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var activeStyle = stylesMap[ attributes.cardStyle ] ? attributes.cardStyle : 'call-card';
			var hasCustomColors = Boolean( attributes.boxBackgroundColor || attributes.boxTextColor );
			var inlineStyle = {};

			if ( attributes.boxBackgroundColor ) {
				inlineStyle[ '--nimsb-card-box-bg' ] = attributes.boxBackgroundColor;
			}
			if ( attributes.boxTextColor ) {
				inlineStyle[ '--nimsb-card-box-text' ] = attributes.boxTextColor;
			}

			var classNames = [
				'nimsb-card',
				'nimsb-card--' + activeStyle,
				'nimsb-card--editor',
				'call__card--link',
				'd-block',
				'text-decoration-none',
			];
			if ( hasCustomColors ) {
				classNames.push( 'has-custom-colors' );
			}
			if ( props.isSelected ) {
				classNames.push( 'is-selected' );
			}

			var blockProps = blockEditor.useBlockProps( {
				className: classNames.join( ' ' ),
				style: inlineStyle,
			} );

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, { title: __( 'Card style', 'nimsb' ), initialOpen: true },
						el( components.SelectControl, {
							label: __( 'Style', 'nimsb' ),
							value: activeStyle,
							options: getStyleOptions(),
							help: ( stylesMap[ activeStyle ] && stylesMap[ activeStyle ].description ) || '',
							onChange: function ( value ) {
								setAttributes( { cardStyle: value } );
							},
						} )
					),
					el( components.PanelBody, { title: __( 'Content', 'nimsb' ), initialOpen: true },
						el( components.SelectControl, {
							label: __( 'Source', 'nimsb' ),
							value: attributes.sourceType,
							options: [
								{ label: __( 'Manual', 'nimsb' ), value: 'manual' },
								{ label: __( 'Select existing post', 'nimsb' ), value: 'post' },
							],
							onChange: function ( value ) {
								setAttributes( { sourceType: value } );
							},
						} ),
						attributes.sourceType === 'post' && el( PostSelector, {
							postType: attributes.postType,
							postId: attributes.postId,
							onChangePostType: function ( nextType ) {
								setAttributes( { postType: nextType } );
							},
							onSelectPost: function ( selected ) {
								setAttributes( {
									postId: selected.postId,
									postType: selected.postType,
									title: selected.title,
									linkUrl: selected.linkUrl,
									imageId: selected.media.id,
									imageUrl: selected.media.url,
									imageAlt: selected.media.alt || selected.title,
								} );
							},
							onClearPost: function () {
								setAttributes( { postId: 0 } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show image', 'nimsb' ),
							checked: attributes.showImage,
							onChange: function ( value ) {
								setAttributes( { showImage: value } );
							},
						} ),
						attributes.showImage && el( components.TextControl, {
							label: __( 'Image alt text', 'nimsb' ),
							value: attributes.imageAlt,
							help: __( 'Describes the image for screen readers.', 'nimsb' ),
							onChange: function ( value ) {
								setAttributes( { imageAlt: value } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Title HTML tag', 'nimsb' ),
							value: attributes.titleTag,
							options: [
								{ label: 'H2', value: 'h2' },
								{ label: 'H3', value: 'h3' },
								{ label: 'H4', value: 'h4' },
								{ label: 'P', value: 'p' },
								{ label: 'DIV', value: 'div' },
							],
							onChange: function ( value ) {
								setAttributes( { titleTag: value } );
							},
						} )
					),
					el( components.PanelBody, { title: __( 'Link', 'nimsb' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'URL', 'nimsb' ),
							value: attributes.linkUrl,
							placeholder: 'https://...',
							onChange: function ( value ) {
								setAttributes( { linkUrl: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Open in new tab', 'nimsb' ),
							checked: attributes.linkTarget === '_blank',
							onChange: function ( value ) {
								setAttributes( { linkTarget: value ? '_blank' : '_self' } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Rel attribute', 'nimsb' ),
							value: attributes.linkRel,
							placeholder: 'nofollow sponsored',
							help: attributes.linkTarget === '_blank'
								? __( 'noopener noreferrer is added automatically for new tabs.', 'nimsb' )
								: '',
							onChange: function ( value ) {
								setAttributes( { linkRel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Link title', 'nimsb' ),
							value: attributes.linkTitle,
							onChange: function ( value ) {
								setAttributes( { linkTitle: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Aria label', 'nimsb' ),
							value: attributes.linkAriaLabel,
							onChange: function ( value ) {
								setAttributes( { linkAriaLabel: value } );
							},
						} )
					),
					el( blockEditor.PanelColorSettings, {
						title: __( 'Colors', 'nimsb' ),
						initialOpen: true,
						colorSettings: [
							{
								value: attributes.boxBackgroundColor,
								onChange: function ( color ) {
									setAttributes( { boxBackgroundColor: color || '' } );
								},
								label: __( 'Box background', 'nimsb' ),
							},
							{
								value: attributes.boxTextColor,
								onChange: function ( color ) {
									setAttributes( { boxTextColor: color || '' } );
								},
								label: __( 'Box text', 'nimsb' ),
							},
						],
					} ),
					el( components.PanelBody, { title: __( 'HTML attributes', 'nimsb' ), initialOpen: false },
						el( components.TextControl, {
							label: __( 'HTML ID', 'nimsb' ),
							value: attributes.anchor || '',
							help: __( 'Unique identifier for this card element.', 'nimsb' ),
							onChange: function ( value ) {
								setAttributes( { anchor: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'CSS classes', 'nimsb' ),
							value: attributes.className || '',
							help: __( 'Separate multiple classes with spaces.', 'nimsb' ),
							onChange: function ( value ) {
								setAttributes( { className: value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					activeStyle === 'call-card' && el( CallCardPreview, {
						attributes: attributes,
						setAttributes: setAttributes,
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
	window.wp.htmlEntities
);
