( function ( editor, element, i18n, plugins ) {
	var el = element.createElement;
	var __ = i18n.__;

	function PageTitleSettings() {
		var PageTitleControls = window.nimsbPageTitle && window.nimsbPageTitle.PageTitleControls;
		if ( ! PageTitleControls ) {
			return null;
		}

		return el(
			editor.PluginDocumentSettingPanel,
			{
				name: 'nimsb-page-title-settings',
				title: __( 'Banner title', 'nimsb' ),
			},
			el( PageTitleControls, { showTemplateNote: true } )
		);
	}

	plugins.registerPlugin( 'nimsb-page-title-settings', { render: PageTitleSettings } );
} )( window.wp.editor, window.wp.element, window.wp.i18n, window.wp.plugins );
