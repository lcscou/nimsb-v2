( function ( blocks, blockEditor, components, element, data, hooks, i18n, richText ) {
	var el = element.createElement;
	var __ = i18n.__;
	var formatName = 'nimsb/title-style';

	function TitleStyle( props ) {
		var isOpenState = element.useState( false );
		var isOpen = isOpenState[ 0 ];
		var setIsOpen = isOpenState[ 1 ];
		var stylesState = element.useState( {} );
		var styles = stylesState[ 0 ];
		var setStyles = stylesState[ 1 ];
		var selection = element.useRef();
		var invalidSize = styles.size && ( ! /^[1-9][0-9]{0,2}$/.test( styles.size ) || Number( styles.size ) > 300 );

		function open() {
			var parsed = document.createElement( 'span' ).style;
			parsed.cssText = props.activeAttributes.style || '';
			var rgb = parsed.color.match( /^rgb\(\s*(\d+),\s*(\d+),\s*(\d+)\s*\)$/ );
			selection.current = props.value;
			setStyles( {
				color: rgb ? '#' + rgb.slice( 1 ).map( function ( part ) {
					return Number( part ).toString( 16 ).padStart( 2, '0' );
				} ).join( '' ) : parsed.color,
				size: parsed.fontSize.replace( /px$/, '' ),
				weight: parsed.fontWeight,
			} );
			setIsOpen( true );
		}

		function update( changes ) {
			var next = Object.assign( {}, styles, changes );
			setStyles( next );
			if ( next.size && ( ! /^[1-9][0-9]{0,2}$/.test( next.size ) || Number( next.size ) > 300 ) ) {
				return;
			}
			var declarations = [];
			if ( next.color ) {
				declarations.push( 'color:' + next.color );
			}
			if ( next.size ) {
				declarations.push( 'font-size:' + next.size + 'px' );
			}
			if ( next.weight ) {
				declarations.push( 'font-weight:' + next.weight );
			}
			selection.current = declarations.length
				? richText.applyFormat( selection.current, { type: formatName, attributes: { style: declarations.join( ';' ) } } )
				: richText.removeFormat( selection.current, formatName );
			props.onChange( selection.current );
		}

		return el( element.Fragment, null,
			el( blockEditor.RichTextToolbarButton, {
				icon: 'edit',
				title: __( 'Selected text style', 'nimsb' ),
				isActive: props.isActive,
				disabled: props.value.start === props.value.end,
				onClick: open,
			} ),
			isOpen && el( components.Popover, {
				onClose: function () { setIsOpen( false ); },
				focusOnMount: 'firstElement',
			},
				el( 'div', { style: { padding: '16px', width: '280px' } },
					el( 'p', null, __( 'Selected text color', 'nimsb' ) ),
					el( blockEditor.ColorPalette, {
						value: styles.color || undefined,
						enableAlpha: false,
						onChange: function ( color ) { update( { color: color || '' } ); },
					} ),
					el( components.TextControl, {
						label: __( 'Selected text size (px)', 'nimsb' ),
						type: 'number',
						min: 1,
						max: 300,
						value: styles.size || '',
						help: invalidSize
							? __( 'Enter a whole number from 1 to 300.', 'nimsb' )
							: __( 'Leave empty to inherit the title size. Use 1 to 300 pixels.', 'nimsb' ),
						'aria-invalid': !! invalidSize,
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
						onChange: function ( size ) { update( { size: size } ); },
					} ),
					el( components.SelectControl, {
						label: __( 'Selected text weight', 'nimsb' ),
						value: styles.weight || '',
						options: [
							{ label: __( 'Inherit', 'nimsb' ), value: '' },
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
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
						onChange: function ( weight ) { update( { weight: weight } ); },
					} ),
					el( components.Button, {
						variant: 'secondary',
						onClick: function () {
							selection.current = richText.removeFormat( selection.current, formatName );
							props.onChange( selection.current );
							setIsOpen( false );
						},
					}, __( 'Clear selection style', 'nimsb' ) )
				)
			)
		);
	}

	richText.registerFormatType( formatName, {
		title: __( 'Selected text style', 'nimsb' ),
		tagName: 'span',
		className: 'nimsb-title-style',
		attributes: { style: 'style' },
		edit: TitleStyle,
	} );

	hooks.addFilter( 'editor.postContentBlockTypes', 'nimsb/page-title', function ( blockTypes ) {
		return blockTypes.concat( 'nimsb/page-title' );
	} );

	blocks.registerBlockType( 'nimsb/page-title', {
		apiVersion: 3,
		title: i18n.__( 'Page title', 'nimsb' ),
		icon: 'heading',
		category: 'nimsb-layout',
		supports: { html: false, inserter: false },
		edit: function () {
			var page = data.useSelect( function ( select ) {
				var editor = select( 'core/editor' );
				return {
					title: editor.getEditedPostAttribute( 'title' ) || '',
					meta: editor.getEditedPostAttribute( 'meta' ) || {},
					postType: editor.getCurrentPostType(),
				};
			}, [] );
			var editPost = data.useDispatch( 'core/editor' ).editPost;
			var meta = page.meta;
			var style = {};
			if ( meta.nimsb_page_title_color ) {
				style.color = meta.nimsb_page_title_color;
			}
			if ( meta.nimsb_page_title_size ) {
				style.fontSize = meta.nimsb_page_title_size + 'px';
			}
			if ( meta.nimsb_page_title_weight ) {
				style.fontWeight = meta.nimsb_page_title_weight;
			}
			var blockProps = blockEditor.useBlockProps( { className: 'nimsb-page-title', style: style } );
			if ( page.postType === 'page' ) {
				var markup = meta.nimsb_page_title_markup || '';
				if ( ! markup || richText.create( { html: markup } ).text !== page.title ) {
					markup = richText.toHTMLString( { value: richText.create( { text: page.title } ) } );
				}
				return el( blockEditor.RichText, Object.assign( {}, blockProps, {
					tagName: 'h1',
					value: markup,
					allowedFormats: [ formatName ],
					placeholder: __( 'Page title', 'nimsb' ),
					onChange: function ( html ) {
						editPost( {
							title: richText.create( { html: html } ).text,
							meta: { nimsb_page_title_markup: html },
						} );
					},
				} ) );
			}
			return el( 'h1', blockProps,
				i18n.__( 'Page title', 'nimsb' )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.data, window.wp.hooks, window.wp.i18n, window.wp.richText );
