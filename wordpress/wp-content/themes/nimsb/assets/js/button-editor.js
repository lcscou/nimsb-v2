( function ( blockEditor, components, compose, element, hooks, i18n ) {
	const el = element.createElement;
	const className = 'has-chevron-right';

	const withButtonIcon = compose.createHigherOrderComponent( function ( BlockEdit ) {
		return function ( props ) {
			if ( props.name !== 'core/button' ) {
				return el( BlockEdit, props );
			}

			const classes = ( props.attributes.className || '' ).split( /\s+/ ).filter( Boolean );
			const hasChevron = classes.includes( className );

			return el(
				element.Fragment,
				null,
				el( BlockEdit, props ),
				el(
					blockEditor.InspectorControls,
					null,
					el(
						components.PanelBody,
						{ title: i18n.__( 'Button icon', 'nimsb' ) },
						el( components.ToggleControl, {
							label: i18n.__( 'Show right chevron', 'nimsb' ),
							checked: hasChevron,
							onChange: function ( enabled ) {
								const updated = classes.filter( function ( item ) {
									return item !== className;
								} );
								if ( enabled ) {
									updated.push( className );
								}
								props.setAttributes( { className: updated.join( ' ' ) || undefined } );
							},
							__nextHasNoMarginBottom: true,
						} )
					)
				)
			);
		};
	}, 'withButtonIcon' );

	hooks.addFilter( 'editor.BlockEdit', 'nimsb/button-icon', withButtonIcon );
} )( window.wp.blockEditor, window.wp.components, window.wp.compose, window.wp.element, window.wp.hooks, window.wp.i18n );
