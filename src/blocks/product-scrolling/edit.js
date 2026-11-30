import {
	BlockControls,
	InspectorControls,
	RichText,
	store as blockEditorStore,
	useBlockProps,
} from '@wordpress/block-editor';
import { ToolbarButton, ToolbarGroup } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { useEffect, useMemo, useRef, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import {
	getBlockWidthStyle,
	getFullRadiusStyle,
} from '../../editor/block-width';
import { LayoutGalleryModal } from '../../editor/LayoutGallery';
import {
	getActiveLayout,
	getLayoutAttributes,
	getLayoutValues,
} from '../../editor/layouts';
import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import { getPluginSettings } from '../../editor/plugin-settings';
import { getSchemeAccent, isDark } from '../../editor/scheme';
import { toCssSize } from '../../editor/sizes';
import { getThemePresetSlugs } from '../../editor/theme-presets';
import useDevice from '../../editor/use-device';
import layouts from '../../layouts/product-scrolling';
import metadata from './block.json';
import { getContextSituation } from './context';
import ContextNotice from './components/ContextNotice';
import DesignPanels from './components/DesignPanels';
import {
	ScrollingEmptyPreview,
	ScrollingLoadingPreview,
	ScrollingSkeleton,
} from './components/PreviewPlaceholders';
import HeaderPanel from './components/panels/HeaderPanel';
import MovementPanel from './components/panels/MovementPanel';
import NavigationPanel from './components/panels/NavigationPanel';
import ProductsPanel from './components/ProductsPanel';
import QuickStart from './components/QuickStart';
import ScrollingThumbnail from './components/ScrollingThumbnail';
import { useContextInfo, useIsProductTemplate } from './use-context-info';
import { canMarquee, getMotion, getMotionAttributes } from './motion';
import { isContextSource } from './sources';
import usePreviewCarousel from './use-preview-carousel';

const DEFAULT_MAX_PRODUCTS = 24;

// The seed of the random order of the preview: drawn once when the editor
// loads, so the order stays put while the post is open and changes only when
// it is opened again. It goes in the URL of the request, never in the content.
const PREVIEW_QUERY = {
	wpdefcs_seed: Math.floor( Math.random() * 2147483646 ) + 1,
};

// Inline formats the title and the subtitle keep; the server cleans the rest.
// The title also takes the highlight, which the site draws in the accent.
const TITLE_FORMATS = [
	'core/bold',
	'core/italic',
	'core/link',
	'core/strikethrough',
	'core/text-color',
];

const HEADING_FORMATS = [
	'core/bold',
	'core/italic',
	'core/link',
	'core/strikethrough',
];

// Thumbnails draw each layout as defined, whatever the active theme offers.
function renderThumbnail( layout ) {
	return (
		<ScrollingThumbnail design={ getLayoutValues( metadata, layout ) } />
	);
}

/**
 * Attributes for the server-rendered preview.
 *
 * The editor wrapper already applies the block's width, so a percentage
 * width would otherwise be applied twice (80% of 80%). The title and the
 * subtitle are written in the block and the preview draws neither, so they
 * stay out: typing them must not ask the server for the row again.
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} Attributes without the width, the title and the subtitle.
 */
export function getPreviewAttributes( attributes ) {
	const { title, subtitle, ...rest } = attributes;

	return rest.blockWidth ? { ...rest, blockWidth: '' } : rest;
}

// The heading's sizes and colors: the attribute, the CSS variable and the class
// the site's stylesheet uses for it, so the editor draws what the site draws.
const HEADER_STYLES = [
	[
		'headerTitleSize',
		'--wpdefcs-header-title-size',
		'has-header-title-size',
	],
	[
		'headerSubtitleSize',
		'--wpdefcs-header-subtitle-size',
		'has-header-subtitle-size',
	],
	[
		'headerTitleColor',
		'--wpdefcs-header-title-color',
		'has-header-title-color',
	],
	[
		'headerSubtitleColor',
		'--wpdefcs-header-subtitle-color',
		'has-header-subtitle-color',
	],
	[
		'headerLabelColor',
		'--wpdefcs-header-label-color',
		'has-header-label-color',
	],
	[
		'headerLabelBackgroundColor',
		'--wpdefcs-header-label-bg',
		'has-header-label-bg',
	],
	[
		'headerLabelSize',
		'--wpdefcs-header-label-size',
		'has-header-label-size',
	],
	[
		'headerLabelRadius',
		'--wpdefcs-header-label-radius',
		'has-header-label-radius',
	],
	[
		'headerHighlightColor',
		'--wpdefcs-header-highlight-color',
		'has-header-highlight-color',
	],
];

/**
 * The classes and CSS variables the editor's heading shares with the site's.
 *
 * @param {Object} attributes Block attributes.
 * @return {{classes: string[], style: Object}} What to put on the heading.
 */
export function getHeaderStyle( attributes ) {
	const classes = [];
	const style = {};

	if ( 'center' === attributes.headerAlign ) {
		classes.push( 'wpdefcs-product-scrolling--header-center' );
	}

	HEADER_STYLES.forEach( ( [ name, variable, suffix ] ) => {
		const value = toCssSize( attributes[ name ] );

		if ( value ) {
			classes.push( `wpdefcs-product-scrolling--${ suffix }` );
			style[ variable ] = value;
		}
	} );

	return { classes, style };
}

/**
 * The heading above the row, written in the block. The server's preview draws
 * only the row and its controls, so this stands in for the heading and the
 * "View all" link of the site.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Sets block attributes.
 * @return {Element} The heading.
 */
export function ScrollingHeader( { attributes, setAttributes } ) {
	const { title, subtitle, headingTag, viewAllType, viewAllText } =
		attributes;
	const { classes, style } = getHeaderStyle( attributes );

	return (
		<div
			className={ [
				'wpdefcs-product-scrolling__header',
				'wpdefcs-product-scrolling__header--editor',
				...classes,
			].join( ' ' ) }
			style={ style }
		>
			<div className="wpdefcs-product-scrolling__header-text">
				{ false !== attributes.showHeaderLabel &&
					'' !== ( attributes.headerLabel ?? '' ).trim() && (
						<p className="wpdefcs-product-scrolling__header-label">
							{ attributes.headerLabel }
						</p>
					) }
				{ false !== attributes.showTitle && (
					<RichText
						tagName={ headingTag }
						className="wpdefcs-product-scrolling__header-title"
						aria-label={ __(
							'Title',
							'definitivo-commerce-studio'
						) }
						placeholder={ __(
							'Add a title…',
							'definitivo-commerce-studio'
						) }
						value={ title }
						allowedFormats={ TITLE_FORMATS }
						onChange={ ( value ) =>
							setAttributes( { title: value } )
						}
					/>
				) }
				{ false !== attributes.showSubtitle && (
					<RichText
						tagName="p"
						className="wpdefcs-product-scrolling__header-subtitle"
						aria-label={ __(
							'Subtitle',
							'definitivo-commerce-studio'
						) }
						placeholder={ __(
							'Add a subtitle…',
							'definitivo-commerce-studio'
						) }
						value={ subtitle }
						allowedFormats={ HEADING_FORMATS }
						onChange={ ( value ) =>
							setAttributes( { subtitle: value } )
						}
					/>
				) }
			</div>
			{ 'none' !== viewAllType && (
				<div className="wpdefcs-product-scrolling__header-end">
					<RichText
						tagName="span"
						className="wpdefcs-product-scrolling__view-all"
						aria-label={ __(
							'“View all” text',
							'definitivo-commerce-studio'
						) }
						placeholder={ __(
							'View all',
							'definitivo-commerce-studio'
						) }
						value={ viewAllText }
						allowedFormats={ [] }
						onChange={ ( value ) =>
							setAttributes( { viewAllText: value } )
						}
					/>
				</div>
			) }
		</div>
	);
}

export default function Edit( { attributes, setAttributes } ) {
	const [ isQuickStartOpen, setIsQuickStartOpen ] = useState(
		'pending' === attributes.source
	);
	const [ isGalleryOpen, setIsGalleryOpen ] = useState( false );
	const [ device, setDevice ] = useDevice();

	const { maxProducts, isPreviewMode, siteAccent } = useSelect(
		( select ) => {
			return {
				siteAccent: getPluginSettings( select ).heroAccent,
				maxProducts:
					getPluginSettings( select ).maxScrollingProducts ??
					DEFAULT_MAX_PRODUCTS,
				isPreviewMode:
					!! select( blockEditorStore ).getSettings().isPreviewMode,
			};
		},
		[]
	);

	// Related and upsell sources: what the editor knows about the product the
	// preview reads, and the situation it puts the block in.
	//
	// Until the user chooses an example, the preview reads the one the editor
	// suggests. It is kept here and not written to the block, so opening a
	// block never marks the post as changed (the site never reads it anyway).
	const isTemplate = useIsProductTemplate();
	const [ suggestedId, setSuggestedId ] = useState( 0 );
	const previewProductId =
		attributes.previewProductId ||
		( isContextSource( attributes.source ) &&
		'auto' === attributes.referenceMode
			? suggestedId
			: 0 );
	const contextProductId =
		'chosen' === attributes.referenceMode
			? attributes.referenceProductId
			: previewProductId;
	const contextInfo = useContextInfo( attributes.source, contextProductId );
	const situation = getContextSituation( {
		attributes: { ...attributes, previewProductId },
		isProductTemplate: isTemplate,
		info: contextInfo,
	} );

	useEffect( () => {
		if ( contextInfo ) {
			setSuggestedId( contextInfo.suggestion?.id || 0 );
		}
	}, [ contextInfo ] );

	// A layout that cannot hold a marquee (the Spotlight, the Centered and the Two
	// Rows) turns it off when it is chosen, and says so.
	const notices = useDispatch( 'core/notices' );
	const marqueeLost =
		'marquee' === getMotion( attributes ) && ! canMarquee( attributes );

	useEffect( () => {
		if ( marqueeLost ) {
			setAttributes( getMotionAttributes( 'none' ) );
			notices?.createInfoNotice?.(
				__(
					'The marquee was turned off: this layout does not support it.',
					'definitivo-commerce-studio'
				),
				{ type: 'snackbar' }
			);
		}
		// Only the change of the layout matters, not the identity of the callbacks.
		// eslint-disable-next-line react-hooks/exhaustive-deps
	}, [ marqueeLost ] );

	// The card is the wrapper of the editor, which has the background and the
	// spacing of the block; the preview inside it has only the content.
	const cardStyle = getBlockWidthStyle( attributes );
	const roundedStyle = getFullRadiusStyle( attributes );
	const previewRef = useRef( null );
	const blockProps = useBlockProps( {
		...PREVIEW_NAVIGATION_PROPS,
		ref: previewRef,
		className: [
			'wpdefcs-product-scrolling-editor',
			cardStyle ? 'wpdefcs-product-scrolling--block-capped' : '',
			roundedStyle ? 'wpdefcs-product-scrolling--block-rounded' : '',
			isDark( attributes )
				? 'wpdefcs-product-scrolling-editor--dark'
				: '',
		]
			.filter( Boolean )
			.join( ' ' ),
		// The heading is drawn here, outside the server's preview: it needs the
		// accent the preview has.
		style: {
			...( cardStyle ?? roundedStyle ),
			'--wpdefcs-accent':
				toCssSize( attributes.accentColor ) ||
				getSchemeAccent( attributes, siteAccent )?.css,
		},
	} );

	const showsQuickStart = isQuickStartOpen || 'pending' === attributes.source;

	// The preview's row gets the visitor's navigation; the block's tree
	// changes between the quick start and the preview.
	usePreviewCarousel( previewRef, [ isPreviewMode, showsQuickStart ] );

	const previewAttributes = useMemo(
		() => getPreviewAttributes( { ...attributes, previewProductId } ),
		[ attributes, previewProductId ]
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
				<ScrollingSkeleton attributes={ attributes } />
			</div>
		);
	}

	if ( showsQuickStart ) {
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
					situation={ situation }
				/>
				<HeaderPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<NavigationPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<MovementPanel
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
					device={ device }
					onDevice={ setDevice }
					onChooseLayout={ () => setIsGalleryOpen( true ) }
					onRestoreLayout={ () => applyLayout( activeLayout ) }
				/>
			</InspectorControls>

			<div { ...blockProps }>
				<ContextNotice
					situation={ situation }
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				<ScrollingHeader
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				{ 'recent' === attributes.source && (
					<p className="wpdefcs-context-notice__preview">
						{ __(
							'Preview with example products. On the site, each visitor sees the ones they opened.',
							'definitivo-commerce-studio'
						) }
					</p>
				) }
				<ServerSideRender
					block={ metadata.name }
					attributes={ previewAttributes }
					urlQueryArgs={ PREVIEW_QUERY }
					httpMethod="POST"
					skipBlockSupportAttributes
					LoadingResponsePlaceholder={ ScrollingLoadingPreview }
					EmptyResponsePlaceholder={ ScrollingEmptyPreview }
				/>
			</div>

			{ isGalleryOpen && (
				<LayoutGalleryModal
					help={ __(
						'The layout sets the structure and look of the carousel. Products, text, colors and behavior stay as they are.',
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
