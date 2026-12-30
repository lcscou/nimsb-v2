( function ( blockEditor, blocks, components, compose, data, element, hooks, i18n ) {
	const el = element.createElement;
	const Fragment = element.Fragment;
	const useEffect = element.useEffect;
	const useRef = element.useRef;
	const __ = i18n.__;

	const TARGET_BLOCKS = [ 'core/navigation-submenu', 'core/navigation-link' ];

	const VARIATION_IDS = {
		submenuNoLink: 'core/navigation-submenu/nimsb-submenu-no-link',
		columnTitle: 'core/navigation-submenu/nimsb-column-title',
	};

	const CUSTOM_ATTRIBUTES = {
		nimsbNoLink: { type: 'boolean', default: false },
		nimsbItemRole: { type: 'string', default: '' },
		nimsbTextColor: { type: 'string', default: '' },
		nimsbHoverColor: { type: 'string', default: '' },
		nimsbFontFamily: { type: 'string', default: '' },
		nimsbFontSize: { type: 'string', default: '' },
		nimsbFontWeight: { type: 'string', default: '' },
		nimsbLetterSpacing: { type: 'string', default: '' },
		nimsbTextTransform: { type: 'string', default: '' },
		nimsbSpacingBottom: { type: 'string', default: '' },
	};

	const STYLE_ATTRIBUTE_KEYS = [
		'nimsbTextColor',
		'nimsbHoverColor',
		'nimsbFontFamily',
		'nimsbFontSize',
		'nimsbFontWeight',
		'nimsbLetterSpacing',
		'nimsbTextTransform',
		'nimsbSpacingBottom',
	];

	const FONT_FAMILY_VARS = {
		body: 'var(--wp--preset--font-family--body)',
		display: 'var(--wp--preset--font-family--display)',
	};

	const SubmenuNoLinkIcon = el(
		components.SVG,
		{ xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 24 24', width: 24, height: 24 },
		el( components.Path, {
			d: 'M4 6h16v1.5H4V6zm0 5.25h10v1.5H4v-1.5zm12.5 0h3.5l-1.75 2.5-1.75-2.5zM4 16.5h16V18H4v-1.5z',
		} )
	);

	const ColumnTitleIcon = el(
		components.SVG,
		{ xmlns: 'http://www.w3.org/2000/svg', viewBox: '0 0 24 24', width: 24, height: 24 },
		el( components.Path, {
			d: 'M5 5h14v2H5V5zm0 4.5h9V11H5V9.5zm0 4h11V15H5v-1.5zm0 4h7V19H5v-1.5z',
		} )
	);

	const SUBMENU_VARIATIONS = [
		{
			name: 'nimsb-submenu-no-link',
			title: __( 'Submenu (No link)', 'nimsb' ),
			description: __( 'Add a submenu container without a page or URL link.', 'nimsb' ),
			icon: SubmenuNoLinkIcon,
			attributes: {
				label: __( 'Submenu', 'nimsb' ),
				url: '#',
				kind: 'custom',
				nimsbNoLink: true,
			},
			isActive: function ( blockAttributes ) {
				return Boolean( blockAttributes.nimsbNoLink ) && blockAttributes.nimsbItemRole !== 'column-title';
			},
			scope: [ 'inserter', 'transform' ],
		},
		{
			name: 'nimsb-column-title',
			title: __( 'Mega Menu Column Title', 'nimsb' ),
			description: __( 'Add a non-link column heading to organize mega menu items.', 'nimsb' ),
			icon: ColumnTitleIcon,
			attributes: {
				label: __( 'Column Title', 'nimsb' ),
				url: '#',
				kind: 'custom',
				nimsbNoLink: true,
				nimsbItemRole: 'column-title',
			},
			isActive: function ( blockAttributes ) {
				return blockAttributes.nimsbItemRole === 'column-title';
			},
			scope: [ 'inserter', 'transform' ],
		},
	];

	function hasAnyCustomStyle( attributes ) {
		return STYLE_ATTRIBUTE_KEYS.some( function ( key ) {
			return Boolean( attributes && attributes[ key ] && String( attributes[ key ] ).trim() );
		} );
	}

	function buildPreviewStyles( attributes ) {
		const styles = {};
		if ( ! attributes ) {
			return styles;
		}
		if ( attributes.nimsbTextColor ) {
			styles[ '--nimsb-nav-item-color' ] = attributes.nimsbTextColor;
		}
		if ( attributes.nimsbHoverColor ) {
			styles[ '--nimsb-nav-item-hover-color' ] = attributes.nimsbHoverColor;
		}
		if ( attributes.nimsbFontFamily && FONT_FAMILY_VARS[ attributes.nimsbFontFamily ] ) {
			styles[ '--nimsb-nav-item-font-family' ] = FONT_FAMILY_VARS[ attributes.nimsbFontFamily ];
		}
		if ( attributes.nimsbFontSize ) {
			styles[ '--nimsb-nav-item-font-size' ] = attributes.nimsbFontSize;
		}
		if ( attributes.nimsbFontWeight ) {
			styles[ '--nimsb-nav-item-font-weight' ] = attributes.nimsbFontWeight;
		}
		if ( attributes.nimsbLetterSpacing ) {
			styles[ '--nimsb-nav-item-letter-spacing' ] = attributes.nimsbLetterSpacing;
		}
		if ( attributes.nimsbTextTransform ) {
			styles[ '--nimsb-nav-item-text-transform' ] = attributes.nimsbTextTransform;
		}
		if ( attributes.nimsbSpacingBottom ) {
			styles[ '--nimsb-nav-item-spacing-bottom' ] = attributes.nimsbSpacingBottom;
		}
		return styles;
	}

	/**
	 * Register custom attributes, usesContext, and submenu variations on the client.
	 */
	function extendNavigationBlockSettings( settings, name ) {
		if ( ! TARGET_BLOCKS.includes( name ) ) {
			return settings;
		}

		const nextUsesContext = Array.isArray( settings.usesContext )
			? settings.usesContext.slice()
			: [];
		if ( ! nextUsesContext.includes( 'core/isInsideSubmenu' ) ) {
			nextUsesContext.push( 'core/isInsideSubmenu' );
		}

		const nextSettings = Object.assign( {}, settings, {
			attributes: Object.assign( {}, settings.attributes, CUSTOM_ATTRIBUTES ),
			usesContext: nextUsesContext,
		} );

		if ( name === 'core/navigation-submenu' ) {
			const existingVariations = Array.isArray( settings.variations )
				? settings.variations.slice()
				: [];
			const byName = {};
			SUBMENU_VARIATIONS.forEach( function ( variation ) {
				byName[ variation.name ] = variation;
			} );

			const merged = SUBMENU_VARIATIONS.map( function ( variation ) {
				const serverVariation = existingVariations.find( function ( item ) {
					return item && item.name === variation.name;
				} );
				return serverVariation
					? Object.assign( {}, serverVariation, {
						icon: variation.icon,
						isActive: variation.isActive,
					} )
					: variation;
			} );

			existingVariations.forEach( function ( item ) {
				if ( item && ! byName[ item.name ] ) {
					merged.push( item );
				}
			} );

			nextSettings.variations = merged;
		}

		return nextSettings;
	}
	hooks.addFilter(
		'blocks.registerBlockType',
		'nimsb/navigation-item-settings',
		extendNavigationBlockSettings
	);

	/**
	 * Ensure our linkless submenu & column title variations appear inside the
	 * 6-item QuickInserter ("+ Add block") in Navigation and Navigation Submenu.
	 */
	function usePrioritizeNavigationVariations( clientId, blockName ) {
		const blockListSettings = data.useSelect(
			function ( select ) {
				return select( blockEditor.store ).getBlockListSettings( clientId );
			},
			[ clientId ]
		);
		const blockEditorDispatch = data.useDispatch( blockEditor.store );

		useEffect(
			function () {
				if ( ! blockListSettings || ! blockEditorDispatch.updateBlockListSettings ) {
					return;
				}

				const current = Array.isArray( blockListSettings.prioritizedInserterBlocks )
					? blockListSettings.prioritizedInserterBlocks
					: [];

				const desiredPrefix =
					blockName === 'core/navigation-submenu'
						? [
							VARIATION_IDS.columnTitle,
							VARIATION_IDS.submenuNoLink,
							'core/navigation-link/page',
							'core/navigation-link/custom-link',
						]
						: [
							'core/navigation-link/page',
							'core/navigation-link/custom-link',
							VARIATION_IDS.submenuNoLink,
							VARIATION_IDS.columnTitle,
						];

				const alreadyPrioritized = desiredPrefix.every( function ( id ) {
					return current.includes( id );
				} );

				if ( alreadyPrioritized ) {
					return;
				}

				const nextPrioritized = desiredPrefix.slice();
				current.forEach( function ( id ) {
					if ( ! nextPrioritized.includes( id ) ) {
						nextPrioritized.push( id );
					}
				} );

				blockEditorDispatch.updateBlockListSettings(
					clientId,
					Object.assign( {}, blockListSettings, {
						prioritizedInserterBlocks: nextPrioritized,
					} )
				);
			},
			[ clientId, blockName, blockListSettings, blockEditorDispatch ]
		);
	}

	/**
	 * Clear url entity binding from metadata if present.
	 */
	function clearUrlBindingFromMetadata( metadata ) {
		if ( ! metadata || ! metadata.bindings || ! metadata.bindings.url ) {
			return metadata;
		}
		const nextBindings = Object.assign( {}, metadata.bindings );
		delete nextBindings.url;
		const nextMetadata = Object.assign( {}, metadata );
		if ( Object.keys( nextBindings ).length ) {
			nextMetadata.bindings = nextBindings;
		} else {
			delete nextMetadata.bindings;
		}
		return Object.keys( nextMetadata ).length ? nextMetadata : undefined;
	}

	/**
	 * Inspector controls rendered inside group="content" so they work in BOTH:
	 * - Appearance -> Editor -> Navigation sidebar popover (contentOnly mode)
	 * - Block Editor / Site Editor canvas right sidebar
	 */
	function NavigationItemControls( props ) {
		const attributes = props.attributes || {};
		const setAttributes = props.setAttributes;

		const isNoLink = Boolean( attributes.nimsbNoLink );
		const itemRole = attributes.nimsbItemRole || '';
		const currentUrl = typeof attributes.url === 'string' ? attributes.url : '';
		const hasCustomStyle = hasAnyCustomStyle( attributes );

		const prevUrlRef = useRef( currentUrl );

		// If the user explicitly assigns a real page/URL while "No link" is on,
		// automatically turn "No link" off so the chosen link works as expected.
		useEffect(
			function () {
				const prevUrl = prevUrlRef.current;
				prevUrlRef.current = currentUrl;
				if ( isNoLink && currentUrl !== prevUrl ) {
					const trimmed = currentUrl.trim();
					if ( trimmed !== '' && trimmed !== '#' ) {
						setAttributes( { nimsbNoLink: false } );
					}
				}
			},
			[ currentUrl, isNoLink, setAttributes ]
		);

		const themeColors = data.useSelect( function ( select ) {
			const settings = select( blockEditor.store ).getSettings();
			return Array.isArray( settings && settings.colors ) ? settings.colors : [];
		}, [] );

		function handleNoLinkToggle( enabled ) {
			if ( enabled ) {
				const nextAttrs = {
					nimsbNoLink: true,
					url: '#',
					kind: 'custom',
					id: undefined,
					type: undefined,
					opensInNewTab: false,
					rel: undefined,
				};
				if ( attributes.metadata && attributes.metadata.bindings && attributes.metadata.bindings.url ) {
					nextAttrs.metadata = clearUrlBindingFromMetadata( attributes.metadata );
				}
				prevUrlRef.current = '#';
				setAttributes( nextAttrs );
			} else {
				const nextAttrs = { nimsbNoLink: false };
				if ( currentUrl.trim() === '#' ) {
					nextAttrs.url = '';
					prevUrlRef.current = '';
				}
				setAttributes( nextAttrs );
			}
		}

		function handleRoleChange( nextRole ) {
			const nextAttrs = { nimsbItemRole: nextRole };
			if ( nextRole === 'column-title' && ! isNoLink && ( ! currentUrl.trim() || currentUrl.trim() === '#' ) ) {
				nextAttrs.nimsbNoLink = true;
				nextAttrs.url = '#';
				nextAttrs.kind = 'custom';
				nextAttrs.id = undefined;
				nextAttrs.type = undefined;
				prevUrlRef.current = '#';
			}
			setAttributes( nextAttrs );
		}

		function handleResetStyles() {
			const resetAttrs = {};
			STYLE_ATTRIBUTE_KEYS.forEach( function ( key ) {
				resetAttrs[ key ] = '';
			} );
			setAttributes( resetAttrs );
		}

		const colorSwatchLabelStyle = {
			display: 'block',
			fontSize: '11px',
			fontWeight: 500,
			textTransform: 'uppercase',
			marginBottom: '6px',
		};

		return el(
			blockEditor.InspectorControls,
			{ group: 'content' },
			el(
				components.PanelBody,
				{
					title: __( 'NIMSB Menu Item', 'nimsb' ),
					initialOpen: true,
				},
				el( components.ToggleControl, {
					label: __( 'No link (organization only)', 'nimsb' ),
					help: isNoLink
						? __( 'Rendered without a link on the site. No page or URL is required.', 'nimsb' )
						: __( 'Enable for submenu triggers or mega menu column titles without a link.', 'nimsb' ),
					checked: isNoLink,
					onChange: handleNoLinkToggle,
					__nextHasNoMarginBottom: true,
				} ),
				el( components.SelectControl, {
					label: __( 'Item role', 'nimsb' ),
					value: itemRole,
					options: [
						{ label: __( 'Default (automatic by level)', 'nimsb' ), value: '' },
						{ label: __( 'Mega menu column title', 'nimsb' ), value: 'column-title' },
					],
					onChange: handleRoleChange,
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} )
			),
			el(
				components.PanelBody,
				{
					title: __( 'Item Style', 'nimsb' ),
					initialOpen: hasCustomStyle || itemRole === 'column-title',
				},
				el(
					'div',
					{ style: { marginBottom: '12px' } },
					el( 'span', { style: colorSwatchLabelStyle }, __( 'Text color', 'nimsb' ) ),
					el( components.ColorPalette, {
						colors: themeColors,
						value: attributes.nimsbTextColor || undefined,
						onChange: function ( value ) {
							setAttributes( { nimsbTextColor: value || '' } );
						},
						enableAlpha: true,
						clearable: true,
					} )
				),
				el(
					'div',
					{ style: { marginBottom: '12px' } },
					el( 'span', { style: colorSwatchLabelStyle }, __( 'Active / Hover color', 'nimsb' ) ),
					el( components.ColorPalette, {
						colors: themeColors,
						value: attributes.nimsbHoverColor || undefined,
						onChange: function ( value ) {
							setAttributes( { nimsbHoverColor: value || '' } );
						},
						enableAlpha: true,
						clearable: true,
					} )
				),
				el( components.SelectControl, {
					label: __( 'Font family', 'nimsb' ),
					value: attributes.nimsbFontFamily || '',
					options: [
						{ label: __( 'Default (inherit)', 'nimsb' ), value: '' },
						{ label: __( 'Display (Video Light)', 'nimsb' ), value: 'display' },
						{ label: __( 'Body (Roboto)', 'nimsb' ), value: 'body' },
					],
					onChange: function ( value ) {
						setAttributes( { nimsbFontFamily: value } );
					},
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} ),
				el( components.SelectControl, {
					label: __( 'Font weight', 'nimsb' ),
					value: attributes.nimsbFontWeight || '',
					options: [
						{ label: __( 'Default (inherit)', 'nimsb' ), value: '' },
						{ label: __( '300 — Light', 'nimsb' ), value: '300' },
						{ label: __( '400 — Regular', 'nimsb' ), value: '400' },
						{ label: __( '500 — Medium', 'nimsb' ), value: '500' },
						{ label: __( '600 — Semi-bold', 'nimsb' ), value: '600' },
						{ label: __( '700 — Bold', 'nimsb' ), value: '700' },
						{ label: __( '800 — Extra-bold', 'nimsb' ), value: '800' },
					],
					onChange: function ( value ) {
						setAttributes( { nimsbFontWeight: value } );
					},
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} ),
				el( components.SelectControl, {
					label: __( 'Text transform', 'nimsb' ),
					value: attributes.nimsbTextTransform || '',
					options: [
						{ label: __( 'Default (inherit)', 'nimsb' ), value: '' },
						{ label: __( 'Uppercase', 'nimsb' ), value: 'uppercase' },
						{ label: __( 'Capitalize', 'nimsb' ), value: 'capitalize' },
						{ label: __( 'Lowercase', 'nimsb' ), value: 'lowercase' },
						{ label: __( 'None', 'nimsb' ), value: 'none' },
					],
					onChange: function ( value ) {
						setAttributes( { nimsbTextTransform: value } );
					},
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} ),
				el( components.TextControl, {
					label: __( 'Font size', 'nimsb' ),
					value: attributes.nimsbFontSize || '',
					placeholder: '13px',
					help: __( 'CSS size, e.g. 13px or 0.875rem.', 'nimsb' ),
					onChange: function ( value ) {
						setAttributes( { nimsbFontSize: value } );
					},
					autoComplete: 'off',
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} ),
				el( components.TextControl, {
					label: __( 'Letter spacing', 'nimsb' ),
					value: attributes.nimsbLetterSpacing || '',
					placeholder: '0.2em',
					help: __( 'CSS spacing, e.g. 0.2em or 2px.', 'nimsb' ),
					onChange: function ( value ) {
						setAttributes( { nimsbLetterSpacing: value } );
					},
					autoComplete: 'off',
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} ),
				el( components.TextControl, {
					label: __( 'Bottom spacing', 'nimsb' ),
					value: attributes.nimsbSpacingBottom || '',
					placeholder: '17px',
					help: __( 'Space below the column title or item.', 'nimsb' ),
					onChange: function ( value ) {
						setAttributes( { nimsbSpacingBottom: value } );
					},
					autoComplete: 'off',
					__next40pxDefaultSize: true,
					__nextHasNoMarginBottom: true,
				} ),
				hasCustomStyle &&
					el(
						components.Button,
						{
							variant: 'tertiary',
							isDestructive: true,
							onClick: handleResetStyles,
							style: { marginTop: '8px' },
						},
						__( 'Reset item style', 'nimsb' )
					)
			)
		);
	}

	const withNavigationEnhancements = compose.createHigherOrderComponent( function ( BlockEdit ) {
		return function ( props ) {
			if ( props.name === 'core/navigation' ) {
				usePrioritizeNavigationVariations( props.clientId, props.name );
				return el( BlockEdit, props );
			}

			if ( props.name === 'core/navigation-submenu' ) {
				usePrioritizeNavigationVariations( props.clientId, props.name );
				return el(
					Fragment,
					null,
					el( BlockEdit, props ),
					el( NavigationItemControls, props )
				);
			}

			if ( props.name === 'core/navigation-link' ) {
				return el(
					Fragment,
					null,
					el( BlockEdit, props ),
					el( NavigationItemControls, props )
				);
			}

			return el( BlockEdit, props );
		};
	}, 'withNavigationEnhancements' );

	hooks.addFilter( 'editor.BlockEdit', 'nimsb/navigation-item-controls', withNavigationEnhancements );

	/**
	 * Mirror frontend classes and CSS custom properties on the editor canvas wrapper
	 * so column title & item style adjustments preview live.
	 */
	const withNavigationItemPreview = compose.createHigherOrderComponent( function ( BlockListBlock ) {
		return function ( props ) {
			if ( ! TARGET_BLOCKS.includes( props.name ) ) {
				return el( BlockListBlock, props );
			}

			const attributes = props.attributes || {};
			const extraClasses = [];
			if ( attributes.nimsbNoLink ) {
				extraClasses.push( 'nimsb-nav-item--no-link' );
			}
			if ( attributes.nimsbItemRole === 'column-title' ) {
				extraClasses.push( 'is-nimsb-column-title' );
			}
			const previewStyles = buildPreviewStyles( attributes );
			const hasStyles = Object.keys( previewStyles ).length > 0;
			if ( hasStyles ) {
				extraClasses.push( 'has-nimsb-nav-custom-style' );
			}

			if ( ! extraClasses.length && ! hasStyles ) {
				return el( BlockListBlock, props );
			}

			const existingWrapperProps = props.wrapperProps || {};
			const mergedClassName = [ existingWrapperProps.className, extraClasses.join( ' ' ) ]
				.filter( Boolean )
				.join( ' ' );
			const mergedStyle = Object.assign( {}, existingWrapperProps.style, previewStyles );

			return el(
				BlockListBlock,
				Object.assign( {}, props, {
					wrapperProps: Object.assign( {}, existingWrapperProps, {
						className: mergedClassName || undefined,
						style: mergedStyle,
					} ),
				} )
			);
		};
	}, 'withNavigationItemPreview' );

	hooks.addFilter( 'editor.BlockListBlock', 'nimsb/navigation-item-preview', withNavigationItemPreview );
} )(
	window.wp.blockEditor,
	window.wp.blocks,
	window.wp.components,
	window.wp.compose,
	window.wp.data,
	window.wp.element,
	window.wp.hooks,
	window.wp.i18n
);
