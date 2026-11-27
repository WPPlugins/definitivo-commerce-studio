import {
	BlockControls,
	InspectorControls,
	store as blockEditorStore,
	useBlockProps,
} from '@wordpress/block-editor';
import { ToolbarButton, ToolbarGroup } from '@wordpress/components';
import { useMemo, useState } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import { useColorSettings } from '../../editor/colors';
import { getPluginSettings } from '../../editor/plugin-settings';
import { LayoutGalleryModal } from '../../editor/LayoutGallery';
import {
	getActiveLayout,
	getLayoutAttributes,
	getLayoutValues,
} from '../../editor/layouts';
import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import { getThemePresetSlugs } from '../../editor/theme-presets';
import layouts from '../../layouts/product-hero';
import { getBlockColors } from './block-colors';
import metadata from './block.json';
import ConfigPanels from './components/ConfigPanels';
import HeroThumbnail from './components/HeroThumbnail';
import PerformancePanel from './components/PerformancePanel';
import ProductPanel from './components/ProductPanel';
import QuickStart from './components/QuickStart';
import BackdropPanel from '../../editor/BackdropPanel';
import { getSchemeAccent, getSchemeTheme } from '../../editor/scheme';
import SchemePanel from '../../editor/SchemePanel';
import ElementStyles from './components/ElementStyles';
import LayoutStyles from './components/LayoutStyles';
import { checkContrast } from './contrast-check';
import { resolveAccent } from './accent';
import { canAsk, useHeroProduct } from './store';
import useThemeColors from './theme-colors';
import useTopOfPage from './top-of-page';

// Thumbnails draw each layout as defined, whatever the active theme offers.
function renderThumbnail( layout ) {
	return (
		<HeroThumbnail
			name={ layout.name }
			design={ getLayoutValues( metadata, layout ) }
		/>
	);
}

// What a click on the preview opens: the class of the element, and the group of
// the sidebar that has it.
const PREVIEW_GROUPS = [
	[ '.wpdefcs-hero-badge--pill', 'top' ],
	[ '.wpdefcs-product-hero__title, .wpdefcs-hero-subtitle', 'text' ],
	[ '.wpdefcs-product-hero__description', 'text' ],
	[
		'.wpdefcs-product-hero__price, .wp-block-wpdefcs-hero-price, .wpdefcs-product-hero__countdown, .wpdefcs-product-hero__buttons',
		'purchase',
	],
	[
		'.wpdefcs-product-hero__rating, .wpdefcs-hero-badge--trust, .wpdefcs-hero-proof',
		'trust',
	],
	[ '.wpdefcs-hero-features', 'lists' ],
	[ '.wpdefcs-product-hero__media', 'media' ],
];

/**
 * The group of the sidebar of the element that was clicked in the preview.
 *
 * @param {Element|null} target What was clicked.
 * @return {string} The group, or an empty text.
 */
export function getGroupOfClick( target ) {
	if ( ! target?.closest ) {
		return '';
	}

	const found = PREVIEW_GROUPS.find( ( [ selector ] ) =>
		target.closest( selector )
	);

	return found ? found[ 1 ] : '';
}

/**
 * What the server gets to draw the preview. The colors and the typography go (the
 * stylesheet reads their classes on the root); the alignment, the spacing, the
 * class and the anchor stay out, because the wrapper of the editor already has
 * them and the preview would have them twice.
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} The attributes of the preview.
 */
export function getPreviewAttributes( attributes ) {
	const { align, className, anchor, style, ...rest } = attributes;

	if ( ! style ) {
		return rest;
	}

	const { spacing, ...styles } = style;

	return { ...rest, style: styles };
}

// While a new preview comes, the last one stays, with no spinner over it.
function KeepPreview( { children } ) {
	return <>{ children }</>;
}

/**
 * The editor of the Product Hero (decision 0017): a quick start while there is no
 * product, then a preview of the block, which is the HTML of the server and is
 * not edited, and the sidebar, where the content is set. The groups of the
 * Settings tab (Top, Text, Purchase, Trust, Lists, Media) have the content; the
 * Styles tab has the layout, the widths and the colors.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {string}                    props.clientId      ID of the block in the editor.
 */
export default function Edit( { attributes, setAttributes, clientId } ) {
	const [ isQuickStartOpen, setIsQuickStartOpen ] = useState(
		! canAsk(
			attributes.productId,
			attributes.productSource,
			attributes.autoCriterion
		)
	);
	const [ isGalleryOpen, setIsGalleryOpen ] = useState( false );
	const [ open, setOpen ] = useState( '' );
	const [ focusSeq, setFocusSeq ] = useState( 0 );
	const [ element, setElement ] = useState( null );
	const top = useTopOfPage( clientId );
	const pageColors = useThemeColors( element );
	const theme = getSchemeTheme( attributes, pageColors );
	const { palette } = useColorSettings();
	const { isPreviewMode, postId } = useSelect(
		( select ) => ( {
			isPreviewMode:
				!! select( blockEditorStore ).getSettings().isPreviewMode,
			postId: select( 'core/editor' )?.getCurrentPostId?.() ?? 0,
		} ),
		[]
	);

	const siteAccent = useSelect(
		( select ) => getPluginSettings( select ).heroAccent,
		[]
	);
	const themeAccent = getSchemeAccent( attributes, siteAccent );
	const accent = resolveAccent( attributes, palette, themeAccent );
	const product = useHeroProduct(
		attributes.productId,
		attributes.productSource,
		attributes.autoCriterion
	);
	const blockProps = useBlockProps( {
		ref: setElement,
		className: 'wpdefcs-product-hero-editor',
		...PREVIEW_NAVIGATION_PROPS,
		// A click on an element of the preview opens its group of the sidebar.
		onClick: ( event ) => {
			const group = getGroupOfClick( event.target );

			if ( group ) {
				setOpen( group );
				setFocusSeq( ( seq ) => seq + 1 );
			}
		},
	} );

	// Layout values pointing to presets the theme lacks count as the defaults,
	// both when applying a layout and when telling whether it was modified.
	const themePresetSlugs = useMemo( () => getThemePresetSlugs(), [] );
	const { layout: activeLayout, isModified } = getActiveLayout(
		metadata,
		attributes,
		layouts,
		themePresetSlugs
	);
	const applyLayout = ( layout ) =>
		setAttributes(
			getLayoutAttributes( metadata, layout, themePresetSlugs )
		);

	const previewAttributes = useMemo(
		() => getPreviewAttributes( attributes ),
		[ attributes ]
	);

	const colors = getBlockColors( attributes, palette );
	const contrast = checkContrast( {
		layoutName: attributes.layoutName,
		theme,
		colors,
		backgroundStyle: attributes.backgroundStyle,
		accent: accent.hex,
	} );

	// Pattern and inserter previews cannot fetch products; show the layout.
	if ( isPreviewMode ) {
		return <div { ...blockProps }>{ renderThumbnail( activeLayout ) }</div>;
	}

	if (
		isQuickStartOpen ||
		! canAsk(
			attributes.productId,
			attributes.productSource,
			attributes.autoCriterion
		)
	) {
		return (
			<div { ...blockProps }>
				<QuickStart
					attributes={ attributes }
					setAttributes={ setAttributes }
					layouts={ layouts }
					activeLayoutName={ activeLayout.name }
					renderThumbnail={ renderThumbnail }
					onApplyLayout={ applyLayout }
					onFinish={ () => setIsQuickStartOpen( false ) }
				/>
			</div>
		);
	}

	const panelProps = { attributes, setAttributes };

	return (
		<>
			{ /* With one layout there is nothing to choose: the gallery is for more. */ }
			{ layouts.length > 1 && (
				<BlockControls group="block">
					<ToolbarGroup>
						<ToolbarButton
							onClick={ () => setIsGalleryOpen( true ) }
						>
							{ __(
								'Choose layout',
								'definitivo-commerce-studio'
							) }
						</ToolbarButton>
					</ToolbarGroup>
				</BlockControls>
			) }

			<InspectorControls>
				<ProductPanel
					{ ...panelProps }
					clientId={ clientId }
					product={ product }
				/>
				<ConfigPanels
					{ ...panelProps }
					product={ product }
					open={ open }
					setOpen={ setOpen }
					focusSeq={ focusSeq }
				/>
				<PerformancePanel { ...panelProps } top={ top } />
			</InspectorControls>

			<InspectorControls group="styles">
				<SchemePanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<LayoutStyles
					{ ...panelProps }
					activeLayout={ activeLayout }
					onChooseLayout={
						layouts.length > 1
							? () => setIsGalleryOpen( true )
							: undefined
					}
					contrast={ contrast }
				/>
				<BackdropPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<ElementStyles
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</InspectorControls>

			<div { ...blockProps }>
				<ServerSideRender
					block={ metadata.name }
					attributes={ previewAttributes }
					httpMethod="POST"
					urlQueryArgs={ postId ? { post_id: postId } : undefined }
					LoadingResponsePlaceholder={ KeepPreview }
				/>
			</div>

			{ isGalleryOpen && (
				<LayoutGalleryModal
					help={ __(
						'The layout sets the shape and the look of the highlight. Product, texts and colors stay as they are.',
						'definitivo-commerce-studio'
					) }
					layouts={ layouts }
					activeLayoutName={ activeLayout.name }
					isModified={ isModified }
					renderThumbnail={ renderThumbnail }
					onSelect={ applyLayout }
					onClose={ () => setIsGalleryOpen( false ) }
				/>
			) }
		</>
	);
}
