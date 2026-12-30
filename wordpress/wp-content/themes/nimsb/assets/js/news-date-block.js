( function ( blocks, blockEditor, coreData, dateUtils, element, i18n ) {
	var el = element.createElement;
	var __ = i18n.__;

	blocks.registerBlockType( 'nimsb/news-date', {
		apiVersion: 3,
		title: __( 'News Date Badge', 'nimsb' ),
		description: __( 'Displays the news publication day, month, and year as a vertical badge.', 'nimsb' ),
		icon: 'calendar-alt',
		category: 'nimsb-layout',
		usesContext: [ 'postId', 'postType' ],
		supports: {
			html: false,
			inserter: false,
		},
		edit: function ( props ) {
			var context = props.context || {};
			var postId = context.postId;
			var postType = context.postType || 'news';
			var entityProp = coreData.useEntityProp( 'postType', postType, 'date', postId );
			var rawDate = entityProp && entityProp[ 0 ] ? entityProp[ 0 ] : new Date().toISOString();

			var day = dateUtils.dateI18n( 'd', rawDate );
			var month = dateUtils.dateI18n( 'M', rawDate );
			var year = dateUtils.dateI18n( 'Y', rawDate );
			var fullDate = dateUtils.dateI18n( 'F j, Y', rawDate );

			var blockProps = blockEditor.useBlockProps( {
				className: 'nimsb-news-card__date',
				dateTime: rawDate,
				'aria-label': fullDate,
			} );

			return el(
				'time',
				blockProps,
				el( 'span', { className: 'nimsb-news-card__date-day' }, day ),
				el( 'span', { className: 'nimsb-news-card__date-month' }, month ),
				el( 'span', { className: 'nimsb-news-card__date-year' }, year )
			);
		},
		save: function () {
			return null;
		},
	} );
} )(
	window.wp.blocks,
	window.wp.blockEditor,
	window.wp.coreData,
	window.wp.date,
	window.wp.element,
	window.wp.i18n
);
