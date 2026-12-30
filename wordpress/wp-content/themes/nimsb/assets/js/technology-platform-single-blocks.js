( function ( blocks, blockEditor, components, element, i18n, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'nimsb/technology-platform-banner', {
		apiVersion: 3,
		title: __( 'Technology Platform Banner', 'nimsb' ),
		description: __( 'Displays the full-width Technology Platform banner image from the SCF "Banner" field.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'format-image',
		keywords: [
			__( 'technology platform', 'nimsb' ),
			__( 'banner', 'nimsb' ),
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
			var blockProps = blockEditor.useBlockProps();

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, {
						title: __( 'Banner Settings', 'nimsb' ),
						initialOpen: true,
					},
						el( components.ToggleControl, {
							label: __( 'Fallback to Featured Image when Banner field is empty', 'nimsb' ),
							checked: !! attributes.fallbackToFeaturedImage,
							onChange: function ( value ) {
								setAttributes( { fallbackToFeaturedImage: !! value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/technology-platform-banner',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/technology-platform-back-link', {
		apiVersion: 3,
		title: __( 'Technology Platform Back Link', 'nimsb' ),
		description: __( 'Displays the hollow pill button linking back to the Technology Platforms archive.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'arrow-left-alt2',
		keywords: [
			__( 'technology platform', 'nimsb' ),
			__( 'back', 'nimsb' ),
			__( 'button', 'nimsb' ),
			__( 'nimsb', 'nimsb' ),
		],
		supports: {
			anchor: true,
			customClassName: true,
			html: false,
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var blockProps = blockEditor.useBlockProps();

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, {
						title: __( 'Back Button Settings', 'nimsb' ),
						initialOpen: true,
					},
						el( components.TextControl, {
							label: __( 'Button label', 'nimsb' ),
							value: attributes.label || '',
							onChange: function ( value ) {
								setAttributes( { label: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Destination URL', 'nimsb' ),
							help: __( 'Relative path (e.g., /technology-platforms/) or full URL.', 'nimsb' ),
							value: attributes.url || '/technology-platforms/',
							onChange: function ( value ) {
								setAttributes( { url: value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/technology-platform-back-link',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/technology-platform-team', {
		apiVersion: 3,
		title: __( 'Technology Platform Team', 'nimsb' ),
		description: __( 'Displays the platform Team section (title, divider, intro text, and lilac team cards with bio modals) from SCF "Section Team".', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'groups',
		keywords: [
			__( 'technology platform', 'nimsb' ),
			__( 'team', 'nimsb' ),
			__( 'members', 'nimsb' ),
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
			var blockProps = blockEditor.useBlockProps();

			return el( element.Fragment, null,
				el( blockEditor.InspectorControls, null,
					el( components.PanelBody, {
						title: __( 'Team Section Settings', 'nimsb' ),
						initialOpen: true,
					},
						el( components.RangeControl, {
							label: __( 'Desktop columns', 'nimsb' ),
							value: Number( attributes.columns || 4 ),
							min: 2,
							max: 4,
							onChange: function ( value ) {
								setAttributes( { columns: Number( value || 4 ) } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Fallback section title (optional)', 'nimsb' ),
							help: __( 'Used only if SCF "Section Title" is empty while team members exist.', 'nimsb' ),
							value: attributes.defaultTitle || '',
							onChange: function ( value ) {
								setAttributes( { defaultTitle: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Hide section when SCF "Section Team" is empty', 'nimsb' ),
							checked: attributes.hideWhenEmpty !== false,
							onChange: function ( value ) {
								setAttributes( { hideWhenEmpty: !! value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show decorative pattern in bio modals', 'nimsb' ),
							checked: attributes.showPattern !== false,
							onChange: function ( value ) {
								setAttributes( { showPattern: !! value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/technology-platform-team',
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
	window.wp.serverSideRender
);
