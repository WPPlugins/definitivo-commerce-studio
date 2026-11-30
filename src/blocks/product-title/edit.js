import { InspectorControls, useBlockProps } from '@wordpress/block-editor';
import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { useMemo } from '@wordpress/element';
import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';
import ServerSideRender from '@wordpress/server-side-render';

import FontField from '../../editor/FontField';
import ProductPicker from '../../editor/ProductPicker';
import { useDesignControls } from '../../editor/design-controls';
import { PREVIEW_NAVIGATION_PROPS } from '../../editor/prevent-preview-navigation';
import metadata from './block.json';

const HEADING_LEVELS = [ 1, 2, 3, 4, 5, 6 ];
const WEIGHTS = [ '400', '500', '600', '700', '800', '900' ];
const FIELDS = 'wpdefcs-product-title-fields';

// Where the title sits in its place.
const ALIGN_OPTIONS = [
	{
		value: 'start',
		label: __( 'Start', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignLeft } />,
	},
	{
		value: 'center',
		label: __( 'Center', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignCenter } />,
	},
	{
		value: 'end',
		label: __( 'End', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignRight } />,
	},
];

/**
 * What the server gets to draw the preview: the margin, the class and the
 * anchor stay out, because the wrapper of the editor already has them.
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} The attributes of the preview.
 */
export function getPreviewAttributes( attributes ) {
	const { className, anchor, style, ...rest } = attributes;

	return rest;
}

// While a new preview comes, the last one stays, with no spinner over it.
function KeepPreview( { children } ) {
	return <>{ children }</>;
}

/**
 * The editor of the Product Title block: the canvas is a preview of the
 * title, drawn by the server, and the sidebar says which product it is of and
 * how it is written.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function Edit( { attributes, setAttributes } ) {
	const blockProps = useBlockProps( {
		className: 'wpdefcs-product-title-editor',
		...PREVIEW_NAVIGATION_PROPS,
	} );
	const previewAttributes = useMemo(
		() => getPreviewAttributes( attributes ),
		[ attributes ]
	);
	const { colorList, fontSize, help, length, option, panel } =
		useDesignControls( attributes, setAttributes );
	const fromPage = 'page' === attributes.productSource;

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
								'Which product the title is of',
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
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Title level',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'Use H1 only when this is the main title of the page.',
								'definitivo-commerce-studio'
							) }
							value={ String( attributes.level ?? 2 ) }
							options={ HEADING_LEVELS.map( ( level ) => ( {
								value: String( level ),
								label: `H${ level }`,
							} ) ) }
							onChange={ ( level ) =>
								setAttributes( { level: Number( level ) } )
							}
						/>
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Link the title to the page of the product',
								'definitivo-commerce-studio'
							) }
							checked={ !! attributes.isLink }
							onChange={ ( isLink ) =>
								setAttributes( { isLink } )
							}
						/>
					</div>
				</PanelBody>
			</InspectorControls>

			<InspectorControls group="styles">
				{ panel(
					__( 'Title', 'definitivo-commerce-studio' ),
					<>
						{ colorList( [
							[
								'titleColor',
								__( 'Color', 'definitivo-commerce-studio' ),
							],
						] ) }
						<FontField
							attributes={ attributes }
							setAttributes={ setAttributes }
							name="titleFont"
						/>
						{ fontSize( 'titleSize' ) }
						{ help(
							__(
								'It is the largest the title gets. A long name is written smaller, so no word is broken and the name keeps to its lines.',
								'definitivo-commerce-studio'
							)
						) }
						<RangeControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							className="wpdefcs-panel-field"
							label={ __(
								'Most lines the name takes',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'0 sets no limit: only the longest word is kept in a line.',
								'definitivo-commerce-studio'
							) }
							value={ attributes.maxLines ?? 3 }
							min={ 0 }
							max={ 6 }
							onChange={ ( maxLines ) =>
								setAttributes( { maxLines: maxLines ?? 3 } )
							}
						/>
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							className="wpdefcs-panel-field"
							label={ __(
								'Weight',
								'definitivo-commerce-studio'
							) }
							value={ attributes.titleWeight }
							options={ [
								{
									value: '',
									label: __(
										'The one of the block',
										'definitivo-commerce-studio'
									),
								},
								...WEIGHTS.map( ( weight ) => ( {
									value: weight,
									label: weight,
								} ) ),
							] }
							onChange={ ( titleWeight ) =>
								setAttributes( { titleWeight } )
							}
						/>
						<ToggleControl
							__nextHasNoMarginBottom
							className="wpdefcs-panel-field"
							label={ __(
								'Capital letters',
								'definitivo-commerce-studio'
							) }
							checked={ !! attributes.titleUppercase }
							onChange={ ( titleUppercase ) =>
								setAttributes( { titleUppercase } )
							}
						/>
						{ length(
							'letterSpacing',
							__(
								'Space between letters',
								'definitivo-commerce-studio'
							),
							[]
						) }
						<RangeControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							className="wpdefcs-panel-field"
							label={ __(
								'Height of a line',
								'definitivo-commerce-studio'
							) }
							value={ attributes.lineHeight ?? 1.08 }
							min={ 0.8 }
							max={ 2 }
							step={ 0.01 }
							onChange={ ( lineHeight ) =>
								setAttributes( { lineHeight } )
							}
						/>
						{ option(
							'titleAlign',
							__( 'Alignment', 'definitivo-commerce-studio' ),
							ALIGN_OPTIONS
						) }
					</>
				) }
			</InspectorControls>

			<div { ...blockProps }>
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
