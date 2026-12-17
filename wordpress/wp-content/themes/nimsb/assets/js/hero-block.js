( function ( blocks, blockEditor, components, element, i18n, data, serverSideRender ) {
	var InspectorControls = blockEditor.InspectorControls;
	var MediaUpload = blockEditor.MediaUpload;
	var MediaUploadCheck = blockEditor.MediaUploadCheck;
	var PanelBody = components.PanelBody;
	var Button = components.Button;
	var SelectControl = components.SelectControl;
	var FormTokenField = components.FormTokenField;
	var Spinner = components.Spinner;
	var Placeholder = components.Placeholder;
	var el = element.createElement;

	blocks.registerBlockType( 'nimsb/hero', {
		apiVersion: 3,
		title: i18n.__( 'Hero', 'nimsb' ),
		icon: 'cover-image',
		category: 'media',
		supports: {
			align: [ 'full', 'wide' ],
			html: false,
		},
		attributes: {
			backgroundType: { type: 'string', default: 'video' },
			backgroundImageId: { type: 'number', default: 0 },
			backgroundImageUrl: { type: 'string', default: '' },
			backgroundVideoId: { type: 'number', default: 0 },
			backgroundVideoUrl: { type: 'string', default: '' },
			postIds: { type: 'array', items: { type: 'number' }, default: [] },
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var posts = data.useSelect( function ( select ) {
				return select( 'core' ).getEntityRecords( 'postType', 'news', {
					per_page: 100,
					status: 'publish',
					_embed: true,
					orderby: 'date',
					order: 'desc',
				} );
			}, [] );

			var postOptions = ( posts || [] ).map( function ( post ) {
				return {
					id: post.id,
					title: post.title ? post.title.rendered : i18n.__( '(Untitled)', 'nimsb' ),
				};
			} );
			var selectedTitles = postOptions
				.filter( function ( post ) { return ( attributes.postIds || [] ).includes( post.id ); } )
				.map( function ( post ) { return post.title; } );

			function choosePosts( titles ) {
				var ids = titles.map( function ( title ) {
					var match = postOptions.find( function ( post ) { return post.title === title; } );
					return match ? match.id : null;
				} ).filter( function ( id ) { return id !== null; } );
				setAttributes( { postIds: ids } );
			}

			var backgroundControls = [
				el( SelectControl, {
					key: 'backgroundType',
					label: i18n.__( 'Background type', 'nimsb' ),
					value: attributes.backgroundType,
					options: [
						{ label: i18n.__( 'Video', 'nimsb' ), value: 'video' },
						{ label: i18n.__( 'Image', 'nimsb' ), value: 'image' },
					],
					onChange: function ( value ) { setAttributes( { backgroundType: value } ); },
				} ),
			];

			if ( attributes.backgroundType === 'image' ) {
				backgroundControls.push(
					el( MediaUploadCheck, { key: 'image-check' },
						el( MediaUpload, {
							onSelect: function ( media ) {
								setAttributes( { backgroundImageId: media.id, backgroundImageUrl: media.url } );
							},
							allowedTypes: [ 'image' ],
							value: attributes.backgroundImageId,
							render: function ( mediaProps ) {
								return el( 'div', null,
									attributes.backgroundImageUrl ? el( 'img', {
										src: attributes.backgroundImageUrl,
										alt: '',
										style: { width: '100%', height: '140px', objectFit: 'cover', marginBottom: '8px' },
									} ) : null,
									el( Button, { variant: 'secondary', onClick: mediaProps.open },
										attributes.backgroundImageUrl ? i18n.__( 'Replace background image', 'nimsb' ) : i18n.__( 'Choose background image', 'nimsb' )
									)
								);
							},
						} )
					)
				);
			} else {
				backgroundControls.push(
					el( MediaUploadCheck, { key: 'video-check' },
						el( MediaUpload, {
							onSelect: function ( media ) {
								setAttributes( { backgroundVideoId: media.id, backgroundVideoUrl: media.url } );
							},
							allowedTypes: [ 'video' ],
							value: attributes.backgroundVideoId,
							render: function ( mediaProps ) {
								return el( 'div', null,
									attributes.backgroundVideoUrl ? el( 'p', null, el( 'code', null, attributes.backgroundVideoUrl ) ) : null,
									el( Button, { variant: 'secondary', onClick: mediaProps.open },
										attributes.backgroundVideoUrl ? i18n.__( 'Replace background video', 'nimsb' ) : i18n.__( 'Choose background video', 'nimsb' )
									)
								);
							},
						} )
					)
				);
			}

			var newsControl;
			if ( posts === undefined ) {
				newsControl = el( Spinner );
			} else {
				newsControl = el( FormTokenField, {
					label: i18n.__( 'News slides', 'nimsb' ),
					value: selectedTitles,
					suggestions: postOptions.map( function ( post ) { return post.title; } ),
					onChange: choosePosts,
					help: i18n.__( 'Leave empty to use the latest three published news items.', 'nimsb' ),
				} );
			}

			return el(
				'div',
				blockEditor.useBlockProps(),
				el( InspectorControls, null,
					el( PanelBody, { title: i18n.__( 'Background', 'nimsb' ) }, backgroundControls ),
					el( PanelBody, { title: i18n.__( 'News', 'nimsb' ) }, newsControl )
				),
				el( serverSideRender, {
					block: 'nimsb/hero',
					attributes: attributes,
					EmptyResponsePlaceholder: function () {
						return el( Placeholder, { icon: 'cover-image', label: i18n.__( 'Hero', 'nimsb' ) },
							i18n.__( 'Configure the hero and choose news slides.', 'nimsb' )
						);
					},
				} )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.i18n, window.wp.data, window.wp.serverSideRender );
