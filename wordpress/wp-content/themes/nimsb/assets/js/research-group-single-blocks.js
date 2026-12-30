( function ( blocks, blockEditor, components, element, i18n, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'nimsb/research-group-header', {
		apiVersion: 3,
		title: __( 'Research Group Header', 'nimsb' ),
		description: __( 'Displays the single Research Group banner (title, research area, back button) and overlapping featured image.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'cover-image',
		keywords: [
			__( 'research group', 'nimsb' ),
			__( 'header', 'nimsb' ),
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
						title: __( 'Header Settings', 'nimsb' ),
						initialOpen: true,
					},
						el( components.ToggleControl, {
							label: __( 'Show Research Area subtitle', 'nimsb' ),
							checked: attributes.showResearchArea !== false,
							onChange: function ( value ) {
								setAttributes( { showResearchArea: !! value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show Back button', 'nimsb' ),
							checked: attributes.showBackButton !== false,
							onChange: function ( value ) {
								setAttributes( { showBackButton: !! value } );
							},
						} ),
						attributes.showBackButton !== false && el( components.TextControl, {
							label: __( 'Back button label', 'nimsb' ),
							value: attributes.backLabel || '',
							onChange: function ( value ) {
								setAttributes( { backLabel: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show overlapping featured image frame', 'nimsb' ),
							checked: attributes.showFeaturedImage !== false,
							onChange: function ( value ) {
								setAttributes( { showFeaturedImage: !! value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/research-group-header',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/research-group-about', {
		apiVersion: 3,
		title: __( 'Research Group About', 'nimsb' ),
		description: __( 'Displays the About section with Principal Investigator card, bio modal, Send Email, ORCID publications, and Know Better Our Research buttons.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'id',
		keywords: [
			__( 'research group', 'nimsb' ),
			__( 'about', 'nimsb' ),
			__( 'bio', 'nimsb' ),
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
						title: __( 'Editable Labels', 'nimsb' ),
						initialOpen: true,
					},
						el( components.TextControl, {
							label: __( 'Section title suffix', 'nimsb' ),
							help: __( 'Appears after the Research Group name (e.g., "Jacinto Lab about").', 'nimsb' ),
							value: attributes.titleSuffix || '',
							onChange: function ( value ) {
								setAttributes( { titleSuffix: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Send Email button label', 'nimsb' ),
							value: attributes.sendEmailLabel || '',
							onChange: function ( value ) {
								setAttributes( { sendEmailLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'ORCID publications button label', 'nimsb' ),
							value: attributes.publicationsButtonLabel || '',
							onChange: function ( value ) {
								setAttributes( { publicationsButtonLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Know Better Our Research button label', 'nimsb' ),
							value: attributes.knowBetterButtonLabel || '',
							onChange: function ( value ) {
								setAttributes( { knowBetterButtonLabel: value } );
							},
						} )
					),
					el( components.PanelBody, {
						title: __( 'Modal Options', 'nimsb' ),
						initialOpen: false,
					},
						el( components.ToggleControl, {
							label: __( 'Show decorative pattern in bio modal', 'nimsb' ),
							checked: attributes.showPattern !== false,
							onChange: function ( value ) {
								setAttributes( { showPattern: !! value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/research-group-about',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/research-group-team', {
		apiVersion: 3,
		title: __( 'Research Group Team', 'nimsb' ),
		description: __( 'Displays the linked team members for the current Research Group with profile bio modals.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'groups',
		keywords: [
			__( 'research group', 'nimsb' ),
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
						el( components.TextControl, {
							label: __( 'Section title suffix', 'nimsb' ),
							value: attributes.titleSuffix || '',
							onChange: function ( value ) {
								setAttributes( { titleSuffix: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Box subtitle', 'nimsb' ),
							value: attributes.subtitle || '',
							onChange: function ( value ) {
								setAttributes( { subtitle: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Hide section when no team members are assigned', 'nimsb' ),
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
						block: 'nimsb/research-group-team',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/research-group-publications', {
		apiVersion: 3,
		title: __( 'Research Group Publications', 'nimsb' ),
		description: __( 'Displays the Selected Publications list from the current Research Group SCF repeater.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'book-alt',
		keywords: [
			__( 'research group', 'nimsb' ),
			__( 'publications', 'nimsb' ),
			__( 'papers', 'nimsb' ),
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
						title: __( 'Publications Settings', 'nimsb' ),
						initialOpen: true,
					},
						el( components.TextControl, {
							label: __( 'Section title suffix', 'nimsb' ),
							value: attributes.titleSuffix || '',
							onChange: function ( value ) {
								setAttributes( { titleSuffix: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Hide section when no publications are listed', 'nimsb' ),
							checked: attributes.hideWhenEmpty !== false,
							onChange: function ( value ) {
								setAttributes( { hideWhenEmpty: !! value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/research-group-publications',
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
