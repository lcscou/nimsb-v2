( function ( blocks, blockEditor, components, element, i18n, serverSideRender ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var __ = i18n.__;
	var ServerSideRender = serverSideRender;

	function renderBackChevron() {
		return el(
			'svg',
			{
				className: 'nimsb-single-news__back-icon',
				width: 16,
				height: 16,
				viewBox: '0 0 294 485',
				fill: 'none',
				'aria-hidden': 'true',
				style: { transform: 'rotate(180deg)' },
			},
			el( 'path', {
				d: 'M52.8316 484.673C40.1316 484.673 27.4399 479.873 17.6899 470.24C-1.95173 450.832 -2.1434 419.173 17.2649 399.532L172.682 242.223L14.7733 85.4816C-4.8184 66.0316 -4.9434 34.3732 14.5149 14.7732C33.9733 -4.82676 65.6316 -4.93509 85.2233 14.5149L278.532 206.398C298.098 225.823 298.257 257.415 278.873 277.023L88.3983 469.815C78.6233 479.715 65.7233 484.673 52.8316 484.673Z',
				fill: 'currentColor',
			} )
		);
	}

	blocks.registerBlockType( 'nimsb/news-back-link', {
		apiVersion: 3,
		title: __( 'Back to News Link', 'nimsb' ),
		description: __( 'Displays a pill link back to the News archive.', 'nimsb' ),
		icon: 'arrow-left-alt2',
		category: 'nimsb-layout',
		attributes: {
			label: {
				type: 'string',
				default: 'Back to news and events',
			},
		},
		supports: {
			html: false,
			inserter: false,
		},
		edit: function ( props ) {
			var label = props.attributes.label || __( 'Back to news and events', 'nimsb' );
			var blockProps = blockEditor.useBlockProps( {
				className: 'nimsb-single-news__back',
			} );

			return el(
				Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Back Link Settings', 'nimsb' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'Button label', 'nimsb' ),
							value: props.attributes.label || '',
							onChange: function ( value ) {
								props.setAttributes( { label: value } );
							},
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el(
						'span',
						{ className: 'nimsb-single-news__back-btn' },
						renderBackChevron(),
						el( 'span', null, label )
					)
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/news-related', {
		apiVersion: 3,
		title: __( 'Related News', 'nimsb' ),
		description: __( 'Displays recent related news items in a responsive slider.', 'nimsb' ),
		icon: 'grid-view',
		category: 'nimsb-layout',
		usesContext: [ 'postId', 'postType' ],
		attributes: {
			label: {
				type: 'string',
				default: 'News and events you might also be interested in',
			},
		},
		supports: {
			align: [ 'full' ],
			html: false,
			inserter: false,
		},
		edit: function ( props ) {
			var blockProps = blockEditor.useBlockProps();

			return el(
				Fragment,
				null,
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Related News Settings', 'nimsb' ), initialOpen: true },
						el( components.TextControl, {
							label: __( 'Section label', 'nimsb' ),
							value: props.attributes.label || '',
							onChange: function ( value ) {
								props.setAttributes( { label: value } );
							},
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					el( ServerSideRender, {
						block: 'nimsb/news-related',
						attributes: props.attributes,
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
	window.wp.serverSideRender
);
