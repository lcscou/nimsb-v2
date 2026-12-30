( function ( blocks, blockEditor, components, element, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'nimsb/accordion-controls', {
		apiVersion: 3,
		title: __( 'Accordion Controls', 'nimsb' ),
		description: __( 'Buttons to open or close all items in WordPress Accordion blocks inside the active tab or section.', 'nimsb' ),
		icon: 'list-view',
		category: 'nimsb-layout',
		supports: {
			anchor: true,
			customClassName: true,
			html: false,
			spacing: {
				margin: [ 'top', 'bottom' ],
			},
		},
		attributes: {
			openLabel: {
				type: 'string',
				default: 'Open all tabs',
			},
			closeLabel: {
				type: 'string',
				default: 'Close all tabs',
			},
			alignment: {
				type: 'string',
				enum: [ 'left', 'center', 'right' ],
				default: 'right',
			},
			showOpenButton: {
				type: 'boolean',
				default: true,
			},
			showCloseButton: {
				type: 'boolean',
				default: true,
			},
			targetAccordionId: {
				type: 'string',
				default: '',
			},
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var alignment = attributes.alignment || 'right';
			var showOpen = attributes.showOpenButton !== false;
			var showClose = attributes.showCloseButton !== false;

			var blockProps = blockEditor.useBlockProps( {
				className: 'nimsb-accordion-controls is-align-' + alignment,
			} );

			return el(
				element.Fragment,
				null,
				el(
					blockEditor.BlockControls,
					null,
					el( blockEditor.AlignmentToolbar, {
						value: alignment,
						onChange: function ( nextAlign ) {
							setAttributes( { alignment: nextAlign || 'right' } );
						},
					} )
				),
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: __( 'Buttons', 'nimsb' ), initialOpen: true },
						el( components.ToggleControl, {
							label: __( 'Show "Open all" button', 'nimsb' ),
							checked: showOpen,
							onChange: function ( value ) {
								setAttributes( { showOpenButton: Boolean( value ) } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						showOpen && el( components.TextControl, {
							label: __( 'Open all label', 'nimsb' ),
							value: attributes.openLabel,
							onChange: function ( value ) {
								setAttributes( { openLabel: value } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						el( components.ToggleControl, {
							label: __( 'Show "Close all" button', 'nimsb' ),
							checked: showClose,
							onChange: function ( value ) {
								setAttributes( { showCloseButton: Boolean( value ) } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						showClose && el( components.TextControl, {
							label: __( 'Close all label', 'nimsb' ),
							value: attributes.closeLabel,
							onChange: function ( value ) {
								setAttributes( { closeLabel: value } );
							},
							__nextHasNoMarginBottom: true,
						} ),
						el( components.SelectControl, {
							label: __( 'Alignment', 'nimsb' ),
							value: alignment,
							options: [
								{ label: __( 'Left', 'nimsb' ), value: 'left' },
								{ label: __( 'Center', 'nimsb' ), value: 'center' },
								{ label: __( 'Right', 'nimsb' ), value: 'right' },
							],
							onChange: function ( value ) {
								setAttributes( { alignment: value || 'right' } );
							},
							__nextHasNoMarginBottom: true,
						} )
					),
					el(
						components.PanelBody,
						{ title: __( 'Target scope', 'nimsb' ), initialOpen: false },
						el( components.TextControl, {
							label: __( 'Target Accordion HTML anchor (optional)', 'nimsb' ),
							value: attributes.targetAccordionId || '',
							placeholder: 'support-unit-accordions',
							help: __( 'Leave empty to automatically control all WordPress Accordions inside the current tab panel or closest parent section.', 'nimsb' ),
							onChange: function ( value ) {
								setAttributes( { targetAccordionId: value } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				),
				el(
					'div',
					blockProps,
					! showOpen && ! showClose && el(
						'p',
						{ className: 'nimsb-accordion-controls__empty' },
						__( 'Enable at least one button in the block sidebar.', 'nimsb' )
					),
					showOpen && el(
						'span',
						{ className: 'nimsb-accordion-controls__btn nimsb-accordion-controls__btn--open' },
						el( blockEditor.RichText, {
							tagName: 'span',
							value: attributes.openLabel,
							allowedFormats: [],
							placeholder: __( 'Open all tabs', 'nimsb' ),
							onChange: function ( value ) {
								setAttributes( { openLabel: value } );
							},
						} )
					),
					showClose && el(
						'span',
						{ className: 'nimsb-accordion-controls__btn nimsb-accordion-controls__btn--close' },
						el( blockEditor.RichText, {
							tagName: 'span',
							value: attributes.closeLabel,
							allowedFormats: [],
							placeholder: __( 'Close all tabs', 'nimsb' ),
							onChange: function ( value ) {
								setAttributes( { closeLabel: value } );
							},
						} )
					)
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
	window.wp.i18n
);
