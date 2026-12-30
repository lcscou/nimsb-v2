( function ( data, editor, element, i18n, plugins ) {
	var el = element.createElement;
	var __ = i18n.__;

	function PageTitleSettings() {
		var PageTitleControls = window.nimsbPageTitle && window.nimsbPageTitle.PageTitleControls;
		var meta = data.useSelect( function ( select ) {
			return select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
		}, [] );

		if ( ! PageTitleControls ) {
			return null;
		}

		var ctx = window.nimsbPageLayoutContext || {};
		var showBanner = meta.nimsb_page_show_banner === 'show'
			? true
			: ( meta.nimsb_page_show_banner === 'hide'
				? false
				: ( typeof ctx.legacyShowBanner === 'boolean' ? ctx.legacyShowBanner : true ) );

		return el(
			editor.PluginDocumentSettingPanel,
			{
				name: 'nimsb-page-title-settings',
				title: __( 'Banner title', 'nimsb' ),
			},
			showBanner
				? el( PageTitleControls, { showTemplateNote: true } )
				: el( 'p', { style: { margin: 0 } }, __( 'Title banner is hidden for this page. Enable it in Page layout to customize the banner title.', 'nimsb' ) )
		);
	}

	plugins.registerPlugin( 'nimsb-page-title-settings', { render: PageTitleSettings } );
} )( window.wp.data, window.wp.editor, window.wp.element, window.wp.i18n, window.wp.plugins );
