( function ( blocks, blockEditor, components, element, i18n, serverSideRender ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'nimsb/research-group-know-better-header', {
		apiVersion: 3,
		title: __( 'Know Better Our Research Header', 'nimsb' ),
		description: __( 'Displays the Back to Lab button, Know Better Our Research heading, lab title, and decorative graphic.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'heading',
		keywords: [
			__( 'research group', 'nimsb' ),
			__( 'know better', 'nimsb' ),
			__( 'header', 'nimsb' ),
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
						el( components.TextControl, {
							label: __( 'Main heading', 'nimsb' ),
							value: attributes.pageTitle || '',
							onChange: function ( value ) {
								setAttributes( { pageTitle: value } );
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
							help: __( 'Use %s to insert the Research Group name dynamically (e.g., "Back to %s").', 'nimsb' ),
							value: attributes.backLabelTemplate || '',
							onChange: function ( value ) {
								setAttributes( { backLabelTemplate: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Show decorative graphic', 'nimsb' ),
							checked: attributes.showGraphic !== false,
							onChange: function ( value ) {
								setAttributes( { showGraphic: !! value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/research-group-know-better-header',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/research-group-know-better-details', {
		apiVersion: 3,
		title: __( 'Research Group Overview & Methods', 'nimsb' ),
		description: __( 'Displays the Overview and Strategy bordered cards alongside the Main Interest, Methods, and Animal Models sidebar.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'layout',
		keywords: [
			__( 'research group', 'nimsb' ),
			__( 'overview', 'nimsb' ),
			__( 'strategy', 'nimsb' ),
			__( 'methods', 'nimsb' ),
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
						title: __( 'Editable Headings', 'nimsb' ),
						initialOpen: true,
					},
						el( components.TextControl, {
							label: __( 'Overview heading', 'nimsb' ),
							value: attributes.overviewTitle || '',
							onChange: function ( value ) {
								setAttributes( { overviewTitle: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Strategy heading', 'nimsb' ),
							value: attributes.strategyTitle || '',
							onChange: function ( value ) {
								setAttributes( { strategyTitle: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Main Interest heading', 'nimsb' ),
							value: attributes.mainInterestTitle || '',
							onChange: function ( value ) {
								setAttributes( { mainInterestTitle: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Methods heading', 'nimsb' ),
							value: attributes.methodsTitle || '',
							onChange: function ( value ) {
								setAttributes( { methodsTitle: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Animal Models heading', 'nimsb' ),
							value: attributes.animalModelsTitle || '',
							onChange: function ( value ) {
								setAttributes( { animalModelsTitle: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Hide empty cards automatically', 'nimsb' ),
							checked: attributes.hideEmptyCards !== false,
							onChange: function ( value ) {
								setAttributes( { hideEmptyCards: !! value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/research-group-know-better-details',
						attributes: attributes,
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	blocks.registerBlockType( 'nimsb/research-group-know-better-projects', {
		apiVersion: 3,
		title: __( 'Research Group Projects', 'nimsb' ),
		description: __( 'Displays linked Projects for the current Research Group with description and funding metadata.', 'nimsb' ),
		category: 'nimsb-layout',
		icon: 'portfolio',
		keywords: [
			__( 'research group', 'nimsb' ),
			__( 'projects', 'nimsb' ),
			__( 'grants', 'nimsb' ),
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
						title: __( 'Section Settings', 'nimsb' ),
						initialOpen: true,
					},
						el( components.TextControl, {
							label: __( 'Section heading', 'nimsb' ),
							value: attributes.sectionTitle || '',
							onChange: function ( value ) {
								setAttributes( { sectionTitle: value } );
							},
						} ),
						el( components.ToggleControl, {
							label: __( 'Hide section when no projects are linked', 'nimsb' ),
							checked: !! attributes.hideWhenEmpty,
							onChange: function ( value ) {
								setAttributes( { hideWhenEmpty: !! value } );
							},
						} ),
						! attributes.hideWhenEmpty && el( components.TextControl, {
							label: __( 'Empty state message', 'nimsb' ),
							value: attributes.emptyMessage || '',
							onChange: function ( value ) {
								setAttributes( { emptyMessage: value } );
							},
						} )
					),
					el( components.PanelBody, {
						title: __( 'Metadata Row Labels', 'nimsb' ),
						initialOpen: false,
					},
						el( components.TextControl, {
							label: __( 'Start date label', 'nimsb' ),
							value: attributes.startDateLabel || '',
							onChange: function ( value ) {
								setAttributes( { startDateLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'End date label', 'nimsb' ),
							value: attributes.endDateLabel || '',
							onChange: function ( value ) {
								setAttributes( { endDateLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Funded under label', 'nimsb' ),
							value: attributes.fundedUnderLabel || '',
							onChange: function ( value ) {
								setAttributes( { fundedUnderLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Funding scheme label', 'nimsb' ),
							value: attributes.fundingSchemeLabel || '',
							onChange: function ( value ) {
								setAttributes( { fundingSchemeLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'Grant agreement ID label', 'nimsb' ),
							value: attributes.grantIdLabel || '',
							onChange: function ( value ) {
								setAttributes( { grantIdLabel: value } );
							},
						} ),
						el( components.TextControl, {
							label: __( 'DOI label', 'nimsb' ),
							value: attributes.doiLabel || '',
							onChange: function ( value ) {
								setAttributes( { doiLabel: value } );
							},
						} )
					)
				),
				el( 'div', blockProps,
					el( serverSideRender, {
						block: 'nimsb/research-group-know-better-projects',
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
