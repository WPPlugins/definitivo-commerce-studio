import {
	BlockControls,
	InspectorControls,
	store as blockEditorStore,
	useBlockProps,
} from '@wordpress/block-editor';
import { ToolbarButton, ToolbarGroup } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { useMemo, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import {
	getBlockWidthStyle,
	getFullRadiusStyle,
} from '../../editor/block-width';
import { LayoutGalleryModal } from '../../editor/LayoutGallery';
import ListHeadingPanel from '../../editor/ListHeadingPanel';
import {
	getActiveLayout,
	getLayoutAttributes,
	getLayoutValues,
} from '../../editor/layouts';
import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import { getPluginSettings } from '../../editor/plugin-settings';
import { getThemePresetSlugs } from '../../editor/theme-presets';
import layouts from '../../layouts/product-grid';
import metadata from './block.json';
import DesignPanels from './components/DesignPanels';
import LayoutThumbnail from './components/LayoutThumbnail';
import {
	GridEmptyPreview,
	GridLoadingPreview,
	GridSkeleton,
} from './components/PreviewPlaceholders';
import ProductsPanel from './components/ProductsPanel';
import QuickStart from './components/QuickStart';
import ShopperControlsPanel from './components/ShopperControlsPanel';

const DEFAULT_MAX_PRODUCTS = 24;

// Thumbnails draw each layout as defined, whatever the active theme offers.
function renderThumbnail( layout ) {
	return <LayoutThumbnail design={ getLayoutValues( metadata, layout ) } />;
}

/**
 * Attributes for the server-rendered preview.
 *
 * The editor wrapper already applies the block's width, so a percentage
 * width would otherwise be applied twice (80% of 80%).
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} Attributes without the width.
 */
function getPreviewAttributes( attributes ) {
	return attributes.blockWidth
		? { ...attributes, blockWidth: '' }
		: attributes;
}

export default function Edit( { attributes, setAttributes } ) {
	const [ isQuickStartOpen, setIsQuickStartOpen ] = useState(
		'pending' === attributes.source
	);
	const [ isGalleryOpen, setIsGalleryOpen ] = useState( false );

	const { maxProducts, isPreviewMode } = useSelect( ( select ) => {
		return {
			maxProducts:
				getPluginSettings( select ).maxProducts ?? DEFAULT_MAX_PRODUCTS,
			isPreviewMode:
				!! select( blockEditorStore ).getSettings().isPreviewMode,
		};
	}, [] );

	// The card is the wrapper of the editor, which has the background and the
	// spacing of the block; the preview inside it has only the content.
	const cardStyle = getBlockWidthStyle( attributes );
	const roundedStyle = getFullRadiusStyle( attributes );
	const blockProps = useBlockProps( {
		...PREVIEW_NAVIGATION_PROPS,
		className: [
			'wpdefcs-product-grid-editor',
			cardStyle ? 'wpdefcs-product-grid--block-capped' : '',
			roundedStyle ? 'wpdefcs-product-grid--block-rounded' : '',
		]
			.filter( Boolean )
			.join( ' ' ),
		style: cardStyle ?? roundedStyle,
	} );

	const previewAttributes = useMemo(
		() => getPreviewAttributes( attributes ),
		[ attributes ]
	);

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

	// Pattern and inserter previews cannot fetch products; show the layout.
	if ( isPreviewMode ) {
		return (
			<div { ...blockProps }>
				<GridSkeleton attributes={ attributes } />
			</div>
		);
	}

	if ( isQuickStartOpen || 'pending' === attributes.source ) {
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

	return (
		<>
			<BlockControls group="block">
				<ToolbarGroup>
					<ToolbarButton onClick={ () => setIsGalleryOpen( true ) }>
						{ __( 'Choose layout', 'definitivo-commerce-studio' ) }
					</ToolbarButton>
				</ToolbarGroup>
			</BlockControls>

			<InspectorControls>
				<ProductsPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
					maxProducts={ maxProducts }
				/>

				<ListHeadingPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>

				<ShopperControlsPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</InspectorControls>

			<InspectorControls group="styles">
				<DesignPanels
					attributes={ attributes }
					setAttributes={ setAttributes }
					activeLayout={ activeLayout }
					isModified={ isModified }
					onChooseLayout={ () => setIsGalleryOpen( true ) }
					onRestoreLayout={ () => applyLayout( activeLayout ) }
				/>
			</InspectorControls>

			<div { ...blockProps }>
				<ServerSideRender
					block={ metadata.name }
					attributes={ previewAttributes }
					httpMethod="POST"
					skipBlockSupportAttributes
					LoadingResponsePlaceholder={ GridLoadingPreview }
					EmptyResponsePlaceholder={ GridEmptyPreview }
				/>
			</div>

			{ isGalleryOpen && (
				<LayoutGalleryModal
					help={ __(
						'The layout sets the structure and look of the grid. Products, text and colors stay as they are.',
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
