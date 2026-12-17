( function ( blocks, blockEditor, components, element, data, i18n ) {
	var el = element.createElement;
	var InspectorControls = blockEditor.InspectorControls;
	var PanelColorSettings = blockEditor.PanelColorSettings;
	var useBlockProps = blockEditor.useBlockProps;
	var Fragment = element.Fragment;

	function formatTitle( title, andColor ) {
		var match = title.match( /^(.+?)\s+(and)\s+(.+)$/i );
		if ( ! match ) {
			return title;
		}

		return [
			match[ 1 ],
			el( 'br', { key: 'line-break' } ),
			el( 'span', {
				key: 'and',
				className: 'nimsb-page-title__and',
				style: { color: andColor },
			}, match[ 2 ] ),
			' ' + match[ 3 ],
		];
	}

	blocks.registerBlockType( 'nimsb/page-title', {
		apiVersion: 3,
		title: i18n.__( 'Page title', 'nimsb' ),
		icon: 'heading',
		category: 'theme',
		supports: {
			html: false,
			color: { text: true },
			typography: {
				fontSize: true,
				lineHeight: true,
				textAlign: true,
				__experimentalFontFamily: true,
				__experimentalFontStyle: true,
				__experimentalFontWeight: true,
				__experimentalLetterSpacing: true,
				__experimentalTextDecoration: true,
				__experimentalTextTransform: true,
				__experimentalDefaultControls: { fontSize: true },
			},
		},
		attributes: {
			andColor: { type: 'string', default: '#00D1D4' },
		},
		edit: function ( props ) {
			var attributes = props.attributes;
			var setAttributes = props.setAttributes;
			var title = data.useSelect( function ( select ) {
				return select( 'core/editor' ).getEditedPostAttribute( 'title' ) || '';
			}, [] );
			var andColor = attributes.andColor || '#00D1D4';

			return el( Fragment, null,
				el( InspectorControls, null,
					el( PanelColorSettings, {
						title: i18n.__( 'Title accent', 'nimsb' ),
						colorSettings: [ {
							value: andColor,
							label: i18n.__( 'Color for "and"', 'nimsb' ),
							onChange: function ( color ) {
								setAttributes( { andColor: color || '#00D1D4' } );
							},
						} ],
					} )
				),
				el( 'h1', useBlockProps( { className: 'nimsb-page-title' } ),
					formatTitle( title || i18n.__( 'Page title', 'nimsb' ), andColor )
				)
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.data, window.wp.i18n );
