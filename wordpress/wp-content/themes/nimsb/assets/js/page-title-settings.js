( function ( blockEditor, components, data, editor, element, i18n, plugins ) {
	var el = element.createElement;
	var __ = i18n.__;

	function PageTitleSettings() {
		var meta = data.useSelect( function ( select ) {
			return select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
		}, [] );
		var editPostMeta = data.useDispatch( 'core/editor' ).editPost;

		function setMeta( key, value ) {
			var update = {};
			update[ key ] = value;
			editPostMeta( { meta: update } );
		}

		return el( editor.PluginDocumentSettingPanel, {
			name: 'nimsb-page-title-settings',
			title: __( 'Banner title', 'nimsb' ),
		},
			el( 'p', null, __( 'These settings apply to this page when it uses the Pages template.', 'nimsb' ) ),
			el( 'p', null, __( 'Text color', 'nimsb' ) ),
			el( blockEditor.ColorPalette, {
				value: meta.nimsb_page_title_color || undefined,
				onChange: function ( color ) {
					setMeta( 'nimsb_page_title_color', color || '' );
				},
				enableAlpha: false,
			} ),
			el( components.TextControl, {
				label: __( 'Text size (px)', 'nimsb' ),
				type: 'number',
				min: 1,
				max: 300,
				help: __( 'Leave empty to use the default size.', 'nimsb' ),
				value: meta.nimsb_page_title_size || '',
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( value ) {
					setMeta( 'nimsb_page_title_size', value === '' ? 0 : Number( value ) );
				},
			} ),
			el( components.SelectControl, {
				label: __( 'Font weight', 'nimsb' ),
				value: meta.nimsb_page_title_weight || '',
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				options: [
					{ label: __( 'Default', 'nimsb' ), value: '' },
					{ label: '100', value: '100' },
					{ label: '200', value: '200' },
					{ label: '300', value: '300' },
					{ label: '400', value: '400' },
					{ label: '500', value: '500' },
					{ label: '600', value: '600' },
					{ label: '700', value: '700' },
					{ label: '800', value: '800' },
					{ label: '900', value: '900' },
				],
				onChange: function ( value ) {
					setMeta( 'nimsb_page_title_weight', value );
				},
			} )
		);
	}

	plugins.registerPlugin( 'nimsb-page-title-settings', { render: PageTitleSettings } );
} )( window.wp.blockEditor, window.wp.components, window.wp.data, window.wp.editor, window.wp.element, window.wp.i18n, window.wp.plugins );
