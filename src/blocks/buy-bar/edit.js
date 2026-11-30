import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, SelectControl, TextControl } from '@wordpress/components';
import { useMemo } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import ServerSideRender from '@wordpress/server-side-render';

import FontField from '../../editor/FontField';
import ProductPicker from '../../editor/ProductPicker';
import SchemePanel from '../../editor/SchemePanel';
import { useDesignControls } from '../../editor/design-controls';
import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import metadata from './block.json';

const FIELDS = 'wpdefcs-buy-bar-fields';
const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );

/**
 * What the server gets to draw the preview: the class and the style of the
 * block stay out, because the wrapper of the editor already has them.
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} The attributes of the preview.
 */
export function getPreviewAttributes( attributes ) {
	const { className, style, ...rest } = attributes;

	return rest;
}

// While a new preview comes, the last one stays, with no spinner over it.
function KeepPreview( { children } ) {
	return <>{ children }</>;
}

/**
 * The editor of the Buy Bar block: the canvas shows the bar where the block
 * is, as a preview drawn by the server, and says that on the site it stays at
 * the foot of the screen. The sidebar says which product it is of, where its
 * button goes and how it looks.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: 'wpdefcs-buy-bar-editor',
		...PREVIEW_NAVIGATION_PROPS,
	} );
	const previewAttributes = useMemo(
		() => getPreviewAttributes( attributes ),
		[ attributes ]
	);
	const { colorList, fontSize, help, length, panel, presets, toggle } =
		useDesignControls( attributes, setAttributes );
	const fromPage = 'page' === attributes.productSource;
	const onEveryScreen = 'all' === attributes.devices;

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={ __( 'Product', 'definitivo-commerce-studio' ) }
					initialOpen
				>
					<div className={ FIELDS }>
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Which product the bar sells',
								'definitivo-commerce-studio'
							) }
							value={ fromPage ? 'page' : 'manual' }
							options={ [
								{
									value: 'manual',
									label: __(
										'A product I choose',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'page',
									label: __(
										'The product of the page',
										'definitivo-commerce-studio'
									),
								},
							] }
							onChange={ ( productSource ) =>
								setAttributes( { productSource } )
							}
						/>
						{ ! fromPage && (
							<ProductPicker
								max={ 1 }
								productIds={
									attributes.productId
										? [ attributes.productId ]
										: []
								}
								onChange={ ( ids ) =>
									setAttributes( {
										productId: ids[ 0 ] ?? 0,
									} )
								}
								label={ __(
									'Choose a product',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'Type to search the catalog.',
									'definitivo-commerce-studio'
								) }
							/>
						) }
					</div>
				</PanelBody>
				<PanelBody
					title={ __( 'Button', 'definitivo-commerce-studio' ) }
					initialOpen
				>
					<div className={ FIELDS }>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __( 'Text', 'definitivo-commerce-studio' ) }
							placeholder={ __(
								'Buy now',
								'definitivo-commerce-studio'
							) }
							value={ attributes.buttonText }
							onChange={ ( buttonText ) =>
								setAttributes( { buttonText } )
							}
						/>
						<TextControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Anchor it goes to',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'The anchor of the part of this page that has the way to buy, such as the form of the product. The bar leaves the screen while that part is in view. Empty puts the product in the cart; one that asks for a choice first goes to its page.',
								'definitivo-commerce-studio'
							) }
							value={ attributes.targetAnchor }
							onChange={ ( targetAnchor ) =>
								setAttributes( { targetAnchor } )
							}
						/>
					</div>
				</PanelBody>
				<PanelBody
					title={ __(
						'What the bar shows',
						'definitivo-commerce-studio'
					) }
					initialOpen={ false }
				>
					{ toggle(
						'showPhoto',
						__( 'Photo', 'definitivo-commerce-studio' )
					) }
					{ toggle(
						'showName',
						__( 'Name', 'definitivo-commerce-studio' )
					) }
					{ toggle(
						'showPrice',
						__( 'Price', 'definitivo-commerce-studio' )
					) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __( 'Screens', 'definitivo-commerce-studio' ) }
						value={ attributes.devices }
						options={ [
							{
								value: 'mobile',
								label: __(
									'Phones and small tablets',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'all',
								label: __(
									'Every screen',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ ( devices ) => setAttributes( { devices } ) }
					/>
				</PanelBody>
			</InspectorControls>

			<InspectorControls group="styles">
				<SchemePanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				{ panel(
					__( 'Bar', 'definitivo-commerce-studio' ),
					<>
						{ colorList( [
							[
								'surfaceColor',
								__(
									'Background',
									'definitivo-commerce-studio'
								),
							],
							[
								'inkColor',
								__( 'Text', 'definitivo-commerce-studio' ),
							],
						] ) }
						{ help(
							__(
								'Colors left empty follow the theme, or the dark scheme.',
								'definitivo-commerce-studio'
							)
						) }
					</>
				) }
				{ panel(
					__( 'Name and price', 'definitivo-commerce-studio' ),
					<>
						{ colorList( [
							[
								'priceColor',
								__( 'Price', 'definitivo-commerce-studio' ),
							],
						] ) }
						<FontField
							attributes={ attributes }
							setAttributes={ setAttributes }
							name="nameFont"
						/>
						{ fontSize( 'nameSize' ) }
						{ fontSize( 'priceSize' ) }
						{ length(
							'photoRadius',
							__(
								'Corner radius of the photo',
								'definitivo-commerce-studio'
							),
							presets.radius
						) }
					</>
				) }
				{ panel(
					__( 'Button', 'definitivo-commerce-studio' ),
					<>
						{ colorList( [
							[
								'buttonTextColor',
								__( 'Text', 'definitivo-commerce-studio' ),
							],
							[
								'buttonBackgroundColor',
								__(
									'Background',
									'definitivo-commerce-studio'
								),
							],
						] ) }
						<FontField
							attributes={ attributes }
							setAttributes={ setAttributes }
							name="buttonFont"
						/>
						{ fontSize( 'buttonSize' ) }
						{ length(
							'buttonRadius',
							CORNER_RADIUS,
							presets.fullRadius
						) }
					</>
				) }
			</InspectorControls>

			<div { ...blockProps }>
				<p className="wpdefcs-buy-bar-editor__where">
					{ onEveryScreen
						? __(
								'Buy Bar: on the site it stays at the foot of the screen.',
								'definitivo-commerce-studio'
							)
						: __(
								'Buy Bar: on the site it stays at the foot of the screen, on phones and small tablets.',
								'definitivo-commerce-studio'
							) }
				</p>
				<ServerSideRender
					block={ metadata.name }
					attributes={ previewAttributes }
					httpMethod="POST"
					LoadingResponsePlaceholder={ KeepPreview }
				/>
			</div>
		</>
	);
}
