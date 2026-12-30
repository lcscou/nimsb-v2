( function ( blocks, blockEditor, element, i18n, serverSideRender ) {
	[
		[ 'nimsb/footer-logos', i18n.__( 'Footer logos', 'nimsb' ), 'images-alt2' ],
		[ 'nimsb/footer-social', i18n.__( 'Footer social links', 'nimsb' ), 'share' ],
		[ 'nimsb/footer-copyright', i18n.__( 'Footer copyright', 'nimsb' ), 'editor-textcolor' ],
	].forEach( function ( block ) {
		blocks.registerBlockType( block[ 0 ], {
			apiVersion: 3,
			title: block[ 1 ],
			icon: block[ 2 ],
			category: 'nimsb-layout',
			supports: block[ 0 ] === 'nimsb/footer-copyright' ? {
				html: false,
				color: { text: true, background: true },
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
			} : { html: false },
			edit: function ( props ) {
				return element.createElement(
					'div',
					blockEditor.useBlockProps(),
					element.createElement( serverSideRender, { block: block[ 0 ], attributes: props.attributes } )
				);
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.element, window.wp.i18n, window.wp.serverSideRender );
