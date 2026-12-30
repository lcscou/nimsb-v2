( function ( components, data, editor, element, i18n, plugins ) {
	var el = element.createElement;
	var useState = element.useState;
	var useEffect = element.useEffect;
	var __ = i18n.__;

	var PREVIEW_STYLE_ID = 'nimsb-page-layout-editor-preview';

	var LAYOUT_META_DEFAULTS = {
		nimsb_page_show_banner: 'show',
		nimsb_page_banner_height: '',
		nimsb_page_content_width: 'container',
		nimsb_page_header_offset: '',
		nimsb_page_content_padding_top: '',
		nimsb_page_content_padding_right: '',
		nimsb_page_content_padding_bottom: '',
		nimsb_page_content_padding_left: '',
		nimsb_page_content_margin_top: '',
		nimsb_page_content_margin_right: '',
		nimsb_page_content_margin_bottom: '',
		nimsb_page_content_margin_left: '',
	};

	function isValidCssLength( value, allowNegative, allowAuto ) {
		var trimmed = String( value ).trim();
		if ( trimmed === '' ) {
			return true;
		}
		if ( allowAuto && trimmed.toLowerCase() === 'auto' ) {
			return true;
		}
		var re = allowNegative
			? /^-?(?:0|(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:px|rem|em|%|vw|vh|svh|dvh))$/i
			: /^(?:0|(?:[0-9]+(?:\.[0-9]+)?|\.[0-9]+)(?:px|rem|em|%|vw|vh|svh|dvh))$/i;
		return re.test( trimmed );
	}

	function resolveEffectiveShowBanner( meta ) {
		if ( meta.nimsb_page_show_banner === 'show' ) {
			return true;
		}
		if ( meta.nimsb_page_show_banner === 'hide' ) {
			return false;
		}
		var ctx = window.nimsbPageLayoutContext || {};
		if ( typeof ctx.legacyShowBanner === 'boolean' ) {
			return ctx.legacyShowBanner;
		}
		return true;
	}

	function resolveEffectiveContentWidth( meta ) {
		if ( meta.nimsb_page_content_width ) {
			return meta.nimsb_page_content_width;
		}
		var ctx = window.nimsbPageLayoutContext || {};
		return ctx.legacyContentWidth || 'container';
	}

	function buildPreviewCss( settings ) {
		var rules = [];

		if ( ! settings.showBanner ) {
			rules.push( '.nimsb-page-banner { display: none !important; }' );
		} else if ( settings.bannerHeight && isValidCssLength( settings.bannerHeight, false, false ) ) {
			rules.push( '.nimsb-page-banner { min-height: ' + settings.bannerHeight.trim().toLowerCase() + ' !important; }' );
		}

		var contentDecls = [];
		if ( settings.contentWidth === 'full' ) {
			contentDecls.push( 'width: 100% !important' );
			contentDecls.push( 'max-width: none !important' );
			contentDecls.push( 'padding-block: 0' );
			contentDecls.push( 'padding-inline: 0' );
			rules.push(
				'.nimsb-template-default__content .wp-block-post-content.is-layout-constrained > :where(:not(.alignleft):not(.alignright):not(.alignfull)) { max-width: none !important; }'
			);
		} else if ( settings.contentWidth === 'narrow' ) {
			contentDecls.push( 'max-width: 760px !important' );
			rules.push(
				'.nimsb-template-default__content .wp-block-post-content.is-layout-constrained > :where(:not(.alignleft):not(.alignright):not(.alignfull)) { max-width: 760px !important; }'
			);
		}

		[ 'top', 'right', 'bottom', 'left' ].forEach( function ( side ) {
			var pad = settings.padding[ side ];
			if ( pad && isValidCssLength( pad, false, false ) ) {
				contentDecls.push( 'padding-' + side + ': ' + pad.trim().toLowerCase() + ' !important' );
			}
			var mar = settings.margin[ side ];
			if ( mar && isValidCssLength( mar, true, true ) ) {
				contentDecls.push( 'margin-' + side + ': ' + mar.trim().toLowerCase() + ' !important' );
			}
		} );

		if ( contentDecls.length ) {
			rules.push( '.nimsb-template-default__content { ' + contentDecls.join( '; ' ) + '; }' );
		}

		return rules.join( '\n' );
	}

	function syncCanvasPreviewStyle( cssText ) {
		var iframe = document.querySelector( 'iframe[name="editor-canvas"]' );
		var targetDoc = iframe && iframe.contentDocument ? iframe.contentDocument : document;
		if ( ! targetDoc || ! targetDoc.head ) {
			return;
		}
		var styleEl = targetDoc.getElementById( PREVIEW_STYLE_ID );
		if ( ! cssText ) {
			if ( styleEl && styleEl.parentNode ) {
				styleEl.parentNode.removeChild( styleEl );
			}
			return;
		}
		if ( ! styleEl ) {
			styleEl = targetDoc.createElement( 'style' );
			styleEl.id = PREVIEW_STYLE_ID;
			targetDoc.head.appendChild( styleEl );
		}
		styleEl.textContent = cssText;
	}

	function SpacingInput( props ) {
		var value = props.value || '';
		var draftState = useState( value );
		var draft = draftState[ 0 ];
		var setDraft = draftState[ 1 ];

		useEffect( function () {
			setDraft( value );
		}, [ value ] );

		var invalid = draft.trim() !== '' && ! isValidCssLength( draft, props.allowNegative, props.allowAuto );

		return el( components.TextControl, {
			label: props.label,
			value: draft,
			placeholder: props.placeholder || '',
			autoComplete: 'off',
			'aria-invalid': !! invalid,
			__next40pxDefaultSize: true,
			__nextHasNoMarginBottom: true,
			onChange: function ( next ) {
				setDraft( next );
				var trimmed = next.trim();
				if ( trimmed === '' ) {
					props.onChange( '' );
				} else if ( isValidCssLength( trimmed, props.allowNegative, props.allowAuto ) ) {
					props.onChange( trimmed.toLowerCase() );
				}
			},
		} );
	}

	function PageLayoutSettings() {
		var meta = data.useSelect( function ( select ) {
			return select( 'core/editor' ).getEditedPostAttribute( 'meta' ) || {};
		}, [] );
		var editPost = data.useDispatch( 'core/editor' ).editPost;

		var showBanner = resolveEffectiveShowBanner( meta );
		var contentWidth = resolveEffectiveContentWidth( meta );
		var bannerHeight = meta.nimsb_page_banner_height || '';
		var headerOffset = meta.nimsb_page_header_offset || '';

		var bannerHeightDraftState = useState( bannerHeight );
		var bannerHeightDraft = bannerHeightDraftState[ 0 ];
		var setBannerHeightDraft = bannerHeightDraftState[ 1 ];

		useEffect( function () {
			setBannerHeightDraft( bannerHeight );
		}, [ bannerHeight ] );

		var padding = {
			top: meta.nimsb_page_content_padding_top || '',
			right: meta.nimsb_page_content_padding_right || '',
			bottom: meta.nimsb_page_content_padding_bottom || '',
			left: meta.nimsb_page_content_padding_left || '',
		};
		var margin = {
			top: meta.nimsb_page_content_margin_top || '',
			right: meta.nimsb_page_content_margin_right || '',
			bottom: meta.nimsb_page_content_margin_bottom || '',
			left: meta.nimsb_page_content_margin_left || '',
		};

		var previewCss = buildPreviewCss( {
			showBanner: showBanner,
			bannerHeight: bannerHeight,
			contentWidth: contentWidth,
			padding: padding,
			margin: margin,
		} );

		useEffect( function () {
			syncCanvasPreviewStyle( previewCss );
			var iframe = document.querySelector( 'iframe[name="editor-canvas"]' );
			function onLoad() {
				syncCanvasPreviewStyle( previewCss );
			}
			if ( iframe ) {
				iframe.addEventListener( 'load', onLoad );
			}
			return function () {
				if ( iframe ) {
					iframe.removeEventListener( 'load', onLoad );
				}
			};
		}, [ previewCss ] );

		function setMeta( key, value ) {
			var update = {};
			update[ key ] = value;
			editPost( { meta: update } );
		}

		var invalidBannerHeight = bannerHeightDraft.trim() !== '' && ! isValidCssLength( bannerHeightDraft, false, false );
		var hasCustomLayout =
			! showBanner ||
			contentWidth !== 'container' ||
			bannerHeight !== '' ||
			headerOffset !== '' ||
			[ 'top', 'right', 'bottom', 'left' ].some( function ( side ) {
				return padding[ side ] !== '' || margin[ side ] !== '';
			} );

		var gridStyle = {
			display: 'grid',
			gridTemplateColumns: 'repeat(2, minmax(0, 1fr))',
			gap: '8px',
		};

		var sectionLabelStyle = {
			margin: '4px 0 6px',
			fontSize: '11px',
			fontWeight: 500,
			textTransform: 'uppercase',
		};

		var helpStyle = {
			margin: '4px 0 0',
			fontSize: '12px',
			color: '#757575',
		};

		return el(
			editor.PluginDocumentSettingPanel,
			{
				name: 'nimsb-page-layout-settings',
				title: __( 'Page layout', 'nimsb' ),
			},
			el(
				'div',
				{ style: { display: 'flex', flexDirection: 'column', gap: '12px' } },
				el( components.ToggleControl, {
					label: __( 'Show title banner', 'nimsb' ),
					help: showBanner
						? __( 'Displays the top page title banner.', 'nimsb' )
						: __( 'Title banner is hidden on this page.', 'nimsb' ),
					checked: showBanner,
					__nextHasNoMarginBottom: true,
					onChange: function ( next ) {
						setMeta( 'nimsb_page_show_banner', next ? 'show' : 'hide' );
					},
				} ),
				showBanner &&
					el( components.TextControl, {
						label: __( 'Banner height', 'nimsb' ),
						value: bannerHeightDraft,
						placeholder: '300px',
						autoComplete: 'off',
						help: invalidBannerHeight
							? __( 'Use 0 or a CSS length like 300px, 420px, or 50vh.', 'nimsb' )
							: __( 'CSS height, e.g. 300px, 420px, or 50vh. Leave empty for default.', 'nimsb' ),
						'aria-invalid': !! invalidBannerHeight,
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
						onChange: function ( next ) {
							setBannerHeightDraft( next );
							var trimmed = next.trim();
							if ( trimmed === '' ) {
								setMeta( 'nimsb_page_banner_height', '' );
							} else if ( isValidCssLength( trimmed, false, false ) ) {
								setMeta( 'nimsb_page_banner_height', trimmed.toLowerCase() );
							}
						},
					} ),
				el( components.SelectControl, {
					label: __( 'Content width', 'nimsb' ),
					value: contentWidth,
					options: [
						{ label: __( 'Container (1320px)', 'nimsb' ), value: 'container' },
						{ label: __( 'Full width (100%)', 'nimsb' ), value: 'full' },
						{ label: __( 'Narrow (760px)', 'nimsb' ), value: 'narrow' },
					],
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
					onChange: function ( value ) {
						setMeta( 'nimsb_page_content_width', value );
					},
				} ),
				! showBanner &&
					el( components.SelectControl, {
						label: __( 'Fixed header offset', 'nimsb' ),
						value: headerOffset,
						options: [
							{ label: __( 'Auto (100px for Container/Narrow, 0 for Full width)', 'nimsb' ), value: '' },
							{ label: __( 'Enabled (100px)', 'nimsb' ), value: 'on' },
							{ label: __( 'Disabled (0px)', 'nimsb' ), value: 'off' },
						],
						__next40pxDefaultSize: true,
						__nextHasNoMarginBottom: true,
						onChange: function ( value ) {
							setMeta( 'nimsb_page_header_offset', value );
						},
					} ),
				el(
					'div',
					null,
					el( 'p', { style: sectionLabelStyle }, __( 'Content padding', 'nimsb' ) ),
					el(
						'div',
						{ style: gridStyle },
						el( SpacingInput, {
							label: __( 'Top', 'nimsb' ),
							placeholder: contentWidth === 'full' ? '0px' : '3.5rem',
							value: padding.top,
							allowNegative: false,
							allowAuto: false,
							onChange: function ( val ) { setMeta( 'nimsb_page_content_padding_top', val ); },
						} ),
						el( SpacingInput, {
							label: __( 'Bottom', 'nimsb' ),
							placeholder: contentWidth === 'full' ? '0px' : '3.5rem',
							value: padding.bottom,
							allowNegative: false,
							allowAuto: false,
							onChange: function ( val ) { setMeta( 'nimsb_page_content_padding_bottom', val ); },
						} ),
						el( SpacingInput, {
							label: __( 'Left', 'nimsb' ),
							placeholder: contentWidth === 'full' ? '0px' : '0.75rem',
							value: padding.left,
							allowNegative: false,
							allowAuto: false,
							onChange: function ( val ) { setMeta( 'nimsb_page_content_padding_left', val ); },
						} ),
						el( SpacingInput, {
							label: __( 'Right', 'nimsb' ),
							placeholder: contentWidth === 'full' ? '0px' : '0.75rem',
							value: padding.right,
							allowNegative: false,
							allowAuto: false,
							onChange: function ( val ) { setMeta( 'nimsb_page_content_padding_right', val ); },
						} )
					),
					el( 'p', { style: helpStyle }, __( 'CSS length, e.g. 0px, 2rem, 48px. Leave empty for default.', 'nimsb' ) )
				),
				el(
					'div',
					null,
					el( 'p', { style: sectionLabelStyle }, __( 'Content margin', 'nimsb' ) ),
					el(
						'div',
						{ style: gridStyle },
						el( SpacingInput, {
							label: __( 'Top', 'nimsb' ),
							placeholder: '0px',
							value: margin.top,
							allowNegative: true,
							allowAuto: true,
							onChange: function ( val ) { setMeta( 'nimsb_page_content_margin_top', val ); },
						} ),
						el( SpacingInput, {
							label: __( 'Bottom', 'nimsb' ),
							placeholder: '0px',
							value: margin.bottom,
							allowNegative: true,
							allowAuto: true,
							onChange: function ( val ) { setMeta( 'nimsb_page_content_margin_bottom', val ); },
						} ),
						el( SpacingInput, {
							label: __( 'Left', 'nimsb' ),
							placeholder: 'auto',
							value: margin.left,
							allowNegative: true,
							allowAuto: true,
							onChange: function ( val ) { setMeta( 'nimsb_page_content_margin_left', val ); },
						} ),
						el( SpacingInput, {
							label: __( 'Right', 'nimsb' ),
							placeholder: 'auto',
							value: margin.right,
							allowNegative: true,
							allowAuto: true,
							onChange: function ( val ) { setMeta( 'nimsb_page_content_margin_right', val ); },
						} )
					),
					el( 'p', { style: helpStyle }, __( 'CSS length or auto, e.g. 0px, -2rem, auto. Leave empty for default.', 'nimsb' ) )
				),
				hasCustomLayout &&
					el(
						components.Button,
						{
							variant: 'tertiary',
							isDestructive: true,
							onClick: function () {
								editPost( { meta: Object.assign( {}, LAYOUT_META_DEFAULTS ) } );
							},
						},
						__( 'Reset page layout', 'nimsb' )
					)
			)
		);
	}

	window.nimsbPageLayout = {
		resolveEffectiveShowBanner: resolveEffectiveShowBanner,
	};

	plugins.registerPlugin( 'nimsb-page-layout-settings', { render: PageLayoutSettings } );
} )( window.wp.components, window.wp.data, window.wp.editor, window.wp.element, window.wp.i18n, window.wp.plugins );
