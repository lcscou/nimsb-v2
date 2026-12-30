( function ( blocks, blockEditor, components, element, data, hooks, i18n, richText ) {
	var el = element.createElement;
	var Fragment = element.Fragment;
	var useState = element.useState;
	var useEffect = element.useEffect;
	var useRef = element.useRef;
	var __ = i18n.__;
	var formatName = 'nimsb/title-style';

	var FONT_FAMILY_VARS = {
		display: 'var(--wp--preset--font-family--display)',
		body: 'var(--wp--preset--font-family--body)',
	};

	var STYLE_META_DEFAULTS = {
		nimsb_page_title_color: '',
		nimsb_page_title_size: 0,
		nimsb_page_title_weight: '',
		nimsb_page_title_transform: '',
		nimsb_page_title_letter_spacing: '',
		nimsb_page_title_line_height: '',
		nimsb_page_title_align: '',
		nimsb_page_title_font_style: '',
		nimsb_page_title_font_family: '',
	};

	function isValidSize( value ) {
		var trimmed = String( value ).trim();
		return /^[1-9][0-9]{0,2}$/.test( trimmed ) && Number( trimmed ) <= 300;
	}

	function isValidCssLength( value ) {
		var trimmed = String( value ).trim();
		return /^-?(?:0|(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:px|rem|em|ch))$/i.test( trimmed );
	}

	function isValidLineHeight( value ) {
		var trimmed = String( value ).trim();
		if ( ! /^(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:px|rem|em|%)?$/i.test( trimmed ) ) {
			return false;
		}
		var numeric = parseFloat( trimmed );
		return numeric > 0 && numeric <= 500;
	}

	function buildPageTitleStyle( meta ) {
		var style = {};
		if ( ! meta ) {
			return style;
		}
		if ( meta.nimsb_page_title_color ) {
			style.color = meta.nimsb_page_title_color;
		}
		if ( meta.nimsb_page_title_size && meta.nimsb_page_title_size >= 1 && meta.nimsb_page_title_size <= 300 ) {
			style.fontSize = meta.nimsb_page_title_size + 'px';
		}
		if ( meta.nimsb_page_title_weight ) {
			style.fontWeight = meta.nimsb_page_title_weight;
		}
		if ( meta.nimsb_page_title_transform ) {
			style.textTransform = meta.nimsb_page_title_transform;
		}
		if ( meta.nimsb_page_title_letter_spacing && isValidCssLength( meta.nimsb_page_title_letter_spacing ) ) {
			style.letterSpacing = meta.nimsb_page_title_letter_spacing.trim();
		}
		if ( meta.nimsb_page_title_line_height && isValidLineHeight( meta.nimsb_page_title_line_height ) ) {
			style.lineHeight = meta.nimsb_page_title_line_height.trim();
		}
		if ( meta.nimsb_page_title_align ) {
			style.textAlign = meta.nimsb_page_title_align;
		}
		if ( meta.nimsb_page_title_font_style ) {
			style.fontStyle = meta.nimsb_page_title_font_style;
		}
		if ( meta.nimsb_page_title_font_family && FONT_FAMILY_VARS[ meta.nimsb_page_title_font_family ] ) {
			style.fontFamily = FONT_FAMILY_VARS[ meta.nimsb_page_title_font_family ];
		}
		return style;
	}

	function hasCustomTitleStyle( meta ) {
		if ( ! meta ) {
			return false;
		}
		return Object.keys( STYLE_META_DEFAULTS ).some( function ( key ) {
			var value = meta[ key ];
			return value !== undefined && value !== null && value !== '' && value !== 0;
		} );
	}

	function PageTitleControls( props ) {
		var meta = data.useSelect( function ( select ) {
			return select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
		}, [] );
		var editPost = data.useDispatch( 'core/editor' ).editPost;

		var sizeMeta = meta.nimsb_page_title_size ? String( meta.nimsb_page_title_size ) : '';
		var spacingMeta = meta.nimsb_page_title_letter_spacing || '';
		var lineHeightMeta = meta.nimsb_page_title_line_height || '';

		var sizeDraftState = useState( sizeMeta );
		var sizeDraft = sizeDraftState[ 0 ];
		var setSizeDraft = sizeDraftState[ 1 ];

		var spacingDraftState = useState( spacingMeta );
		var spacingDraft = spacingDraftState[ 0 ];
		var setSpacingDraft = spacingDraftState[ 1 ];

		var lineHeightDraftState = useState( lineHeightMeta );
		var lineHeightDraft = lineHeightDraftState[ 0 ];
		var setLineHeightDraft = lineHeightDraftState[ 1 ];

		useEffect( function () {
			setSizeDraft( sizeMeta );
		}, [ sizeMeta ] );

		useEffect( function () {
			setSpacingDraft( spacingMeta );
		}, [ spacingMeta ] );

		useEffect( function () {
			setLineHeightDraft( lineHeightMeta );
		}, [ lineHeightMeta ] );

		function setMeta( key, value ) {
			var update = {};
			update[ key ] = value;
			editPost( { meta: update } );
		}

		var invalidSize = sizeDraft !== '' && ! isValidSize( sizeDraft );
		var invalidSpacing = spacingDraft.trim() !== '' && ! isValidCssLength( spacingDraft );
		var invalidLineHeight = lineHeightDraft.trim() !== '' && ! isValidLineHeight( lineHeightDraft );

		return el(
			'div',
			{ style: { display: 'flex', flexDirection: 'column', gap: '12px' } },
			props.showTemplateNote &&
				el( 'p', { style: { margin: 0 } }, __( 'These settings apply to this page when it uses the Pages template.', 'nimsb' ) ),
			el(
				'div',
				null,
				el( 'p', { style: { margin: '0 0 8px' } }, __( 'Text color', 'nimsb' ) ),
				el( blockEditor.ColorPalette, {
					value: meta.nimsb_page_title_color || undefined,
					onChange: function ( color ) {
						setMeta( 'nimsb_page_title_color', color || '' );
					},
					enableAlpha: false,
					clearable: true,
				} )
			),
			el( components.SelectControl, {
				label: __( 'Letter case', 'nimsb' ),
				value: meta.nimsb_page_title_transform || '',
				options: [
					{ label: __( 'Default (as typed)', 'nimsb' ), value: '' },
					{ label: __( 'Uppercase', 'nimsb' ), value: 'uppercase' },
					{ label: __( 'Capitalize', 'nimsb' ), value: 'capitalize' },
					{ label: __( 'Lowercase', 'nimsb' ), value: 'lowercase' },
					{ label: __( 'None', 'nimsb' ), value: 'none' },
				],
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( value ) {
					setMeta( 'nimsb_page_title_transform', value );
				},
			} ),
			el( components.TextControl, {
				label: __( 'Text size (px)', 'nimsb' ),
				type: 'number',
				min: 1,
				max: 300,
				placeholder: '40',
				value: sizeDraft,
				help: invalidSize
					? __( 'Enter a whole number from 1 to 300.', 'nimsb' )
					: __( 'Leave empty for the default responsive size (up to 40px).', 'nimsb' ),
				'aria-invalid': !! invalidSize,
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( value ) {
					setSizeDraft( value );
					if ( value === '' ) {
						setMeta( 'nimsb_page_title_size', 0 );
					} else if ( isValidSize( value ) ) {
						setMeta( 'nimsb_page_title_size', Number( value ) );
					}
				},
			} ),
			el( components.TextControl, {
				label: __( 'Letter spacing', 'nimsb' ),
				value: spacingDraft,
				placeholder: '0.3rem',
				autoComplete: 'off',
				help: invalidSpacing
					? __( 'Use 0 or a CSS length like 2px, 0.3rem, or 0.1em.', 'nimsb' )
					: __( 'CSS spacing, e.g. 0.3rem, 2px, or 0px. Leave empty for default.', 'nimsb' ),
				'aria-invalid': !! invalidSpacing,
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( value ) {
					setSpacingDraft( value );
					var trimmed = value.trim();
					if ( trimmed === '' ) {
						setMeta( 'nimsb_page_title_letter_spacing', '' );
					} else if ( isValidCssLength( trimmed ) ) {
						setMeta( 'nimsb_page_title_letter_spacing', trimmed.toLowerCase() );
					}
				},
			} ),
			el( components.TextControl, {
				label: __( 'Line height', 'nimsb' ),
				value: lineHeightDraft,
				placeholder: '1.2',
				autoComplete: 'off',
				help: invalidLineHeight
					? __( 'Use a positive number or CSS unit like 1.2, 1.4, or 48px.', 'nimsb' )
					: __( 'Number or CSS unit, e.g. 1.2 or 48px. Leave empty for default.', 'nimsb' ),
				'aria-invalid': !! invalidLineHeight,
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( value ) {
					setLineHeightDraft( value );
					var trimmed = value.trim();
					if ( trimmed === '' ) {
						setMeta( 'nimsb_page_title_line_height', '' );
					} else if ( isValidLineHeight( trimmed ) ) {
						setMeta( 'nimsb_page_title_line_height', trimmed.toLowerCase() );
					}
				},
			} ),
			el( components.SelectControl, {
				label: __( 'Text alignment', 'nimsb' ),
				value: meta.nimsb_page_title_align || '',
				options: [
					{ label: __( 'Default (left)', 'nimsb' ), value: '' },
					{ label: __( 'Left', 'nimsb' ), value: 'left' },
					{ label: __( 'Center', 'nimsb' ), value: 'center' },
					{ label: __( 'Right', 'nimsb' ), value: 'right' },
				],
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( value ) {
					setMeta( 'nimsb_page_title_align', value );
				},
			} ),
			el( components.SelectControl, {
				label: __( 'Font family', 'nimsb' ),
				value: meta.nimsb_page_title_font_family || '',
				options: [
					{ label: __( 'Default (Display — Video Light)', 'nimsb' ), value: '' },
					{ label: __( 'Display (Video Light)', 'nimsb' ), value: 'display' },
					{ label: __( 'Body (Roboto)', 'nimsb' ), value: 'body' },
				],
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( value ) {
					setMeta( 'nimsb_page_title_font_family', value );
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
			} ),
			el( components.SelectControl, {
				label: __( 'Font style', 'nimsb' ),
				value: meta.nimsb_page_title_font_style || '',
				options: [
					{ label: __( 'Default (normal)', 'nimsb' ), value: '' },
					{ label: __( 'Normal', 'nimsb' ), value: 'normal' },
					{ label: __( 'Italic', 'nimsb' ), value: 'italic' },
				],
				__next40pxDefaultSize: true,
				__nextHasNoMarginBottom: true,
				onChange: function ( value ) {
					setMeta( 'nimsb_page_title_font_style', value );
				},
			} ),
			hasCustomTitleStyle( meta ) &&
				el(
					components.Button,
					{
						variant: 'tertiary',
						isDestructive: true,
						onClick: function () {
							editPost( { meta: Object.assign( {}, STYLE_META_DEFAULTS ) } );
						},
					},
					__( 'Reset banner title style', 'nimsb' )
				)
		);
	}

	function TitleStyle( props ) {
		var isOpenState = useState( false );
		var isOpen = isOpenState[ 0 ];
		var setIsOpen = isOpenState[ 1 ];
		var stylesState = useState( {} );
		var styles = stylesState[ 0 ];
		var setStyles = stylesState[ 1 ];
		var selection = useRef();
		var invalidSize = styles.size && ! isValidSize( styles.size );
		var invalidLetterSpacing = styles.letterSpacing && styles.letterSpacing.trim() !== '' && ! isValidCssLength( styles.letterSpacing );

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
				transform: parsed.textTransform,
				letterSpacing: parsed.letterSpacing,
				fontStyle: parsed.fontStyle,
			} );
			setIsOpen( true );
		}

		function update( changes ) {
			var next = Object.assign( {}, styles, changes );
			setStyles( next );
			if ( next.size && ! isValidSize( next.size ) ) {
				return;
			}
			if ( next.letterSpacing && next.letterSpacing.trim() !== '' && ! isValidCssLength( next.letterSpacing ) ) {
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
			if ( next.transform ) {
				declarations.push( 'text-transform:' + next.transform );
			}
			if ( next.letterSpacing && next.letterSpacing.trim() !== '' ) {
				declarations.push( 'letter-spacing:' + next.letterSpacing.trim().toLowerCase() );
			}
			if ( next.fontStyle ) {
				declarations.push( 'font-style:' + next.fontStyle );
			}
			selection.current = declarations.length
				? richText.applyFormat( selection.current, { type: formatName, attributes: { style: declarations.join( ';' ) } } )
				: richText.removeFormat( selection.current, formatName );
			props.onChange( selection.current );
		}

		return el( Fragment, null,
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
				el( 'div', { style: { display: 'flex', flexDirection: 'column', gap: '12px', padding: '16px', width: '280px' } },
					el( 'div', null,
						el( 'p', { style: { margin: '0 0 8px' } }, __( 'Selected text color', 'nimsb' ) ),
						el( blockEditor.ColorPalette, {
							value: styles.color || undefined,
							enableAlpha: false,
							clearable: true,
							onChange: function ( color ) { update( { color: color || '' } ); },
						} )
					),
					el( components.SelectControl, {
						label: __( 'Selected text case', 'nimsb' ),
						value: styles.transform || '',
						options: [
							{ label: __( 'Inherit', 'nimsb' ), value: '' },
							{ label: __( 'None (as typed)', 'nimsb' ), value: 'none' },
							{ label: __( 'Uppercase', 'nimsb' ), value: 'uppercase' },
							{ label: __( 'Capitalize', 'nimsb' ), value: 'capitalize' },
							{ label: __( 'Lowercase', 'nimsb' ), value: 'lowercase' },
						],
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
						onChange: function ( transform ) { update( { transform: transform } ); },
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
					el( components.TextControl, {
						label: __( 'Selected letter spacing', 'nimsb' ),
						value: styles.letterSpacing || '',
						placeholder: '0.3rem',
						autoComplete: 'off',
						help: invalidLetterSpacing
							? __( 'Use 0 or a CSS length like 2px, 0.3rem, or 0.1em.', 'nimsb' )
							: __( 'Leave empty to inherit. Examples: 2px, 0.3rem, 0px.', 'nimsb' ),
						'aria-invalid': !! invalidLetterSpacing,
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
						onChange: function ( letterSpacing ) { update( { letterSpacing: letterSpacing } ); },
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
					el( components.SelectControl, {
						label: __( 'Selected font style', 'nimsb' ),
						value: styles.fontStyle || '',
						options: [
							{ label: __( 'Inherit', 'nimsb' ), value: '' },
							{ label: __( 'Normal', 'nimsb' ), value: 'normal' },
							{ label: __( 'Italic', 'nimsb' ), value: 'italic' },
						],
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
						onChange: function ( fontStyle ) { update( { fontStyle: fontStyle } ); },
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

	window.nimsbPageTitle = {
		PageTitleControls: PageTitleControls,
	};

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
		title: __( 'Page title', 'nimsb' ),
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
			var style = buildPageTitleStyle( meta );
			var blockProps = blockEditor.useBlockProps( { className: 'nimsb-page-title', style: style } );
			var AlignmentControl = blockEditor.AlignmentControl || blockEditor.AlignmentToolbar;

			if ( page.postType === 'page' ) {
				var markup = meta.nimsb_page_title_markup || '';
				if ( ! markup || richText.create( { html: markup } ).text !== page.title ) {
					markup = richText.toHTMLString( { value: richText.create( { text: page.title } ) } );
				}
				return el(
					Fragment,
					null,
					AlignmentControl &&
						el(
							blockEditor.BlockControls,
							{ group: 'block' },
							el( AlignmentControl, {
								value: meta.nimsb_page_title_align || undefined,
								onChange: function ( nextAlign ) {
									editPost( { meta: { nimsb_page_title_align: nextAlign || '' } } );
								},
							} )
						),
					el(
						blockEditor.InspectorControls,
						null,
						el(
							components.PanelBody,
							{
								title: __( 'Banner title style', 'nimsb' ),
								initialOpen: true,
							},
							el( PageTitleControls, { showTemplateNote: false } )
						)
					),
					el( blockEditor.RichText, Object.assign( {}, blockProps, {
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
					} ) )
				);
			}
			return el( 'h1', blockProps, __( 'Page title', 'nimsb' ) );
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp.blocks, window.wp.blockEditor, window.wp.components, window.wp.element, window.wp.data, window.wp.hooks, window.wp.i18n, window.wp.richText );
