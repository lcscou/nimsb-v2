( function ( blocks, blockEditor, components, element, i18n, apiFetch, htmlEntities ) {
	var el = element.createElement;
	var __ = i18n.__;
	var sprintf = i18n.sprintf || function ( text ) {
		var args = Array.prototype.slice.call( arguments, 1 );
		var index = 0;
		return String( text ).replace( /%[sd]/g, function () {
			return args[ index++ ];
		} );
	};
	var config = window.nimsbLottieIconConfig || {};
	var dotLottieScriptUrl = config.dotLottieScriptUrl ||
		'https://cdn.jsdelivr.net/npm/@lottiefiles/dotlottie-wc@latest/dist/dotlottie-wc.js';
	var postTypes = Array.isArray( config.postTypes ) && config.postTypes.length
		? config.postTypes
		: [
			{ slug: 'page', restBase: 'pages', label: __( 'Pages', 'nimsb' ) },
			{ slug: 'post', restBase: 'posts', label: __( 'Posts', 'nimsb' ) },
			{ slug: 'news', restBase: 'news', label: __( 'News', 'nimsb' ) },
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

	/**
	 * Ensures the dotlottie-wc module is loaded inside the editor canvas document
	 * (including WordPress iframe editors used with apiVersion 3).
	 */
	function ensureDotLottieLoaded( doc ) {
		if ( ! doc || ! doc.head ) {
			return;
		}
		if ( doc.defaultView && doc.defaultView.customElements && doc.defaultView.customElements.get( 'dotlottie-wc' ) ) {
			return;
		}
		if ( doc.querySelector( 'script[data-nimsb-dotlottie-wc]' ) ) {
			return;
		}
		var script = doc.createElement( 'script' );
		script.type = 'module';
		script.src = dotLottieScriptUrl;
		script.setAttribute( 'data-nimsb-dotlottie-wc', '1' );
		doc.head.appendChild( script );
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
			return function () {
				cancelled = true;
			};
		}, [ props.postId, currentType.restBase ] );

		element.useEffect( function () {
			var cancelled = false;
			setLoading( true );
			setError( '' );
			var timer = setTimeout( function () {
				var path = '/wp/v2/' + currentType.restBase +
					'?status=publish&per_page=10&page=' + page +
					'&_fields=id,title,link' +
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

		return el( 'div', { className: 'nimsb-lottie-icon-post-selector' },
			el( components.SelectControl, {
				label: __( 'Post type', 'nimsb' ),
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
				label: __( 'Search published content', 'nimsb' ),
				value: search,
				onChange: function ( value ) {
					setPage( 1 );
					setSearch( value );
				},
			} ),
			error && el( components.Notice, { status: 'error', isDismissible: false }, error ),
			loading ? el( components.Spinner ) : el( 'div', null,
				results.length === 0 && ! error && el( 'p', null, __( 'No items found.', 'nimsb' ) ),
				results.length > 0 && el( 'ul', { className: 'nimsb-lottie-icon-post-selector__results' },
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
									} );
								},
							}, formatTitle( post ) )
						);
					} )
				),
				( page > 1 || hasMore ) && el( 'div', { className: 'nimsb-lottie-icon-post-selector__pagination' },
					el( components.Button, {
						variant: 'secondary',
						size: 'small',
						disabled: page <= 1,
						onClick: function () {
							setPage( page - 1 );
						},
					}, __( 'Previous', 'nimsb' ) ),
					el( 'span', null, String( page ) ),
					el( components.Button, {
						variant: 'secondary',
						size: 'small',
						disabled: ! hasMore,
						onClick: function () {
							setPage( page + 1 );
						},
					}, __( 'Next', 'nimsb' ) )
				)
			),
			props.postId > 0 && el( 'div', { className: 'nimsb-lottie-icon-post-selector__selected' },
				el( 'span', null, selectedPost ? formatTitle( selectedPost ) : __( 'Loading item…', 'nimsb' ) ),
				el( components.Button, {
					variant: 'link',
					isDestructive: true,
					onClick: props.onClearPost,
				}, __( 'Clear', 'nimsb' ) )
			)
		);
	}

	blocks.registerBlockType( 'nimsb/lottie-icon', {
		apiVersion: 3,
		title: __( 'LottieIcon', 'nimsb' ),
		description: __( 'Framed Lottie (.json or .lottie) icon connected to a rounded label pill and optional link.', 'nimsb' ),
		icon: 'star-filled',
		category: 'nimsb-layout',
		supports: {
			anchor: true,
			customClassName: true,
			html: false,
		},
		attributes: {
			src: { type: 'string', default: '' },
			mediaId: { type: 'number', default: 0 },
			iconSize: { type: 'number', default: 120 },
			label: { type: 'string', default: '' },
			labelTag: {
				type: 'string',
				enum: [ 'span', 'p', 'h2', 'h3', 'h4', 'h5', 'h6' ],
				default: 'span',
			},
			color: { type: 'string', default: '#FFFFFF' },
			sourceType: { type: 'string', enum: [ 'manual', 'post' ], default: 'manual' },
			postType: { type: 'string', default: 'page' },
			postId: { type: 'number', default: 0 },
			linkUrl: { type: 'string', default: '' },
			linkTarget: { type: 'string', enum: [ '_self', '_blank' ], default: '_self' },
			linkRel: { type: 'string', default: '' },
			linkTitle: { type: 'string', default: '' },
			linkAriaLabel: { type: 'string', default: '' },
			speed: { type: 'number', default: 0.6 },
			loop: { type: 'boolean', default: true },
			playMode: { type: 'string', enum: [ 'hover', 'autoplay' ], default: 'hover' },
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var containerRef = element.useRef( null );
			var playerRef = element.useRef( null );

			element.useEffect( function () {
				if ( containerRef.current && containerRef.current.ownerDocument ) {
					ensureDotLottieLoaded( containerRef.current.ownerDocument );
				}
			}, [] );

			var iconSize = Number( attributes.iconSize ) || 120;
			iconSize = Math.max( 48, Math.min( 320, iconSize ) );
			var paddingSize = Math.round( iconSize * 0.25 );
			var innerIconSize = iconSize - ( paddingSize * 2 );
			var connectorHeight = Math.round( iconSize / 3 );
			var elementColor = attributes.color || '#FFFFFF';
			var labelTag = attributes.labelTag || 'span';
			var playMode = attributes.playMode === 'autoplay' ? 'autoplay' : 'hover';
			var speed = typeof attributes.speed === 'number' ? attributes.speed : 0.6;
			var loop = attributes.loop !== false;

			var inlineStyle = {
				'--nimsb-lottie-size': iconSize + 'px',
				'--nimsb-lottie-color': elementColor,
			};

			var classNames = [
				'nimsb-lottie-icon',
				'nimsb-lottie-icon--editor',
				'lottie-hover-trigger',
			];
			if ( props.isSelected ) {
				classNames.push( 'is-selected' );
			}

			var blockProps = blockEditor.useBlockProps( {
				ref: containerRef,
				className: classNames.join( ' ' ),
				style: inlineStyle,
				onMouseEnter: function () {
					if ( playMode !== 'hover' || ! playerRef.current ) {
						return;
					}
					var win = containerRef.current && containerRef.current.ownerDocument
						? containerRef.current.ownerDocument.defaultView
						: window;
					if ( win && win.matchMedia && win.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
						return;
					}
					var instance = playerRef.current.dotLottie;
					if ( instance && typeof instance.play === 'function' ) {
						instance.play();
					}
				},
				onMouseLeave: function () {
					if ( playMode !== 'hover' || ! playerRef.current ) {
						return;
					}
					var instance = playerRef.current.dotLottie;
					if ( instance && typeof instance.stop === 'function' ) {
						instance.stop();
					}
				},
			} );

			var playerProps = {
				key: [ attributes.src, speed, loop, playMode ].join( '|' ),
				ref: playerRef,
				className: 'nimsb-lottie-icon__player',
				src: attributes.src,
				speed: String( speed ),
			};
			if ( loop ) {
				playerProps.loop = '';
			}
			if ( playMode === 'autoplay' ) {
				playerProps.autoplay = '';
			}

			var ratioHelp = sprintf(
				/* translators: 1: outer box px, 2: inner padding px, 3: inner icon px, 4: connector height px */
				__( 'Outer: %1$dpx · Padding: %2$dpx · Icon: %3$dpx · Connector: %4$dpx', 'nimsb' ),
				iconSize,
				paddingSize,
				innerIconSize,
				connectorHeight
			);

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, { title: __( 'Lottie Animation', 'nimsb' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'File path or URL (.json or .lottie)', 'nimsb' ),
							value: attributes.src,
							placeholder: '/wp-content/uploads/.../icon.json',
							help: __( 'Enter a URL/path to a .json or .lottie file, or select one from the Media Library.', 'nimsb' ),
							onChange: function ( value ) {
								setAttributes( { src: value, mediaId: 0 } );
							},
						} ),
						el( 'div', { style: { display: 'flex', gap: '8px', marginBottom: '16px' } },
							el( blockEditor.MediaUploadCheck, null,
								el( blockEditor.MediaUpload, {
									onSelect: function ( media ) {
										setAttributes( {
											src: ( media && media.url ) || '',
											mediaId: ( media && media.id ) || 0,
										} );
									},
									allowedTypes: [ 'application/json', 'application/zip' ],
									value: attributes.mediaId,
									render: function ( mediaProps ) {
										return el( components.Button, {
											variant: 'secondary',
											onClick: mediaProps.open,
										}, attributes.src ? __( 'Replace file', 'nimsb' ) : __( 'Media Library', 'nimsb' ) );
									},
								} )
							),
							attributes.src && el( components.Button, {
								variant: 'tertiary',
								isDestructive: true,
								onClick: function () {
									setAttributes( { src: '', mediaId: 0 } );
								},
							}, __( 'Clear', 'nimsb' ) )
						),
						el( components.RangeControl, {
							label: __( 'Icon box size (px)', 'nimsb' ),
							value: iconSize,
							min: 48,
							max: 320,
							step: 4,
							help: ratioHelp,
							onChange: function ( value ) {
								setAttributes( { iconSize: Number( value ) || 120 } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Playback mode', 'nimsb' ),
							value: playMode,
							options: [
								{ label: __( 'Play on hover / focus', 'nimsb' ), value: 'hover' },
								{ label: __( 'Autoplay', 'nimsb' ), value: 'autoplay' },
							],
							onChange: function ( value ) {
								setAttributes( { playMode: value } );
							},
						} ),
						el( components.RangeControl, {
							label: __( 'Speed', 'nimsb' ),
							value: speed,
							min: 0.1,
							max: 3,
							step: 0.1,
							onChange: function ( value ) {
								setAttributes( { speed: Number( value ) || 0.6 } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Loop animation', 'nimsb' ),
							checked: loop,
							onChange: function ( value ) {
								setAttributes( { loop: Boolean( value ) } );
							},
						} )
					),
					el( components.PanelBody, { title: __( 'Label', 'nimsb' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'Text', 'nimsb' ),
							value: stripHtml( attributes.label ),
							placeholder: __( 'Our Work', 'nimsb' ),
							onChange: function ( value ) {
								setAttributes( { label: value } );
							},
						} ),
						el( components.SelectControl, {
							label: __( 'Label HTML tag', 'nimsb' ),
							value: labelTag,
							options: [
								{ label: 'SPAN', value: 'span' },
								{ label: 'P', value: 'p' },
								{ label: 'H2', value: 'h2' },
								{ label: 'H3', value: 'h3' },
								{ label: 'H4', value: 'h4' },
								{ label: 'H5', value: 'h5' },
								{ label: 'H6', value: 'h6' },
							],
							onChange: function ( value ) {
								setAttributes( { labelTag: value } );
							},
						} )
					),
					el( components.PanelBody, { title: __( 'Link', 'nimsb' ), initialOpen: true },
						el( components.SelectControl, {
							label: __( 'Link source', 'nimsb' ),
							value: attributes.sourceType,
							options: [
								{ label: __( 'Manual URL', 'nimsb' ), value: 'manual' },
								{ label: __( 'Post type > Content', 'nimsb' ), value: 'post' },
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
								var updates = {
									postId: selected.postId,
									postType: selected.postType,
									linkUrl: selected.linkUrl,
								};
								if ( ! stripHtml( attributes.label ) ) {
									updates.label = selected.title;
								}
								setAttributes( updates );
							},
							onClearPost: function () {
								setAttributes( { postId: 0 } );
							},
						} ),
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
								value: elementColor,
								onChange: function ( color ) {
									setAttributes( { color: color || '#FFFFFF' } );
								},
								label: __( 'Element color', 'nimsb' ),
							},
						],
					} ),
					el( components.PanelBody, { title: __( 'HTML attributes', 'nimsb' ), initialOpen: false },
						el( components.TextControl, {
							label: __( 'HTML ID', 'nimsb' ),
							value: attributes.anchor || '',
							help: __( 'Unique identifier for this element.', 'nimsb' ),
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
					el( 'span', { className: 'nimsb-lottie-icon__box', 'aria-hidden': 'true' },
						attributes.src
							? el( 'dotlottie-wc', playerProps )
							: el( 'span', { className: 'nimsb-lottie-icon__placeholder' }, __( 'Lottie', 'nimsb' ) )
					),
					el( 'span', { className: 'nimsb-lottie-icon__connector', 'aria-hidden': 'true' } ),
					el( blockEditor.RichText, {
						tagName: labelTag,
						className: 'nimsb-lottie-icon__label nimsb-lottie-icon__label-input',
						value: attributes.label,
						allowedFormats: [],
						placeholder: __( 'Our Work', 'nimsb' ),
						onChange: function ( value ) {
							setAttributes( { label: value } );
						},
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
