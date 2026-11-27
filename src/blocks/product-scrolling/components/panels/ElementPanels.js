/**
 * Panels for the card's elements: image, product name, short description,
 * price, rating, sale badge and out-of-stock badge. Each holds every option
 * of its element.
 */
import {
	RangeControl,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import {
	ELEMENT_ALIGN_OPTIONS,
	RATIO_OPTIONS,
} from '../../../../editor/design-options';
import {
	ALIGNMENT,
	BACKGROUND,
	COLOR,
	CORNER_RADIUS,
	DEFAULT,
	TEXT,
} from '../../../../editor/labels';

const HOVER_COLOR = __( 'Color on hover', 'definitivo-commerce-studio' );
import {
	BADGE_POSITION_OPTIONS,
	IMAGE_FIT_OPTIONS,
} from '../../design-options';
import TypographyControls from '../../../../editor/TypographyControls';

const IMAGE_WIDTH_PRESETS = [ '30%', '40%', '50%' ].map( ( size ) => ( {
	name: size,
	value: size,
	size,
} ) );

const TITLE_TAG_OPTIONS = [
	{ value: 'h2', label: __( 'Heading 2', 'definitivo-commerce-studio' ) },
	{ value: 'h3', label: __( 'Heading 3', 'definitivo-commerce-studio' ) },
	{ value: 'h4', label: __( 'Heading 4', 'definitivo-commerce-studio' ) },
	{ value: 'h5', label: __( 'Heading 5', 'definitivo-commerce-studio' ) },
	{ value: 'h6', label: __( 'Heading 6', 'definitivo-commerce-studio' ) },
	{ value: 'p', label: __( 'Paragraph', 'definitivo-commerce-studio' ) },
];

/**
 * @typedef {Object} PanelProps
 * @property {Object}                       attributes    Block attributes.
 * @property {(attributes: Object) => void} setAttributes Block attribute setter.
 * @property {Object}                       controls      From useDesignControls().
 */

/**
 * @param {PanelProps} props
 */
export function ImagePanel( { attributes, controls } ) {
	const { panel, option, length, colorList, set } = controls;

	return panel(
		__( 'Image', 'definitivo-commerce-studio' ),
		<>
			{ 'original' === attributes.imageFit ? (
				<p className="wpdefcs-panel-help">
					{ __(
						'With the original size, each image keeps its own proportions.',
						'definitivo-commerce-studio'
					) }
				</p>
			) : (
				option(
					'imageRatio',
					__( 'Image aspect ratio', 'definitivo-commerce-studio' ),
					RATIO_OPTIONS
				)
			) }
			{ option(
				'imageFit',
				__( 'Image fit', 'definitivo-commerce-studio' ),
				IMAGE_FIT_OPTIONS
			) }
			{ 'horizontal' === attributes.cardLayout &&
				length(
					'imageWidth',
					__( 'Image width', 'definitivo-commerce-studio' ),
					IMAGE_WIDTH_PRESETS,
					{
						emptyLabel: DEFAULT,
						defaultValue: '40%',
						units: [ '%', 'px', 'rem' ],
					}
				) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Image hover effect',
					'definitivo-commerce-studio'
				) }
				value={ attributes.imageHover }
				options={ [
					{
						value: 'auto',
						label: __(
							'As the card’s hover effect',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'zoom',
						label: __( 'Zoom in', 'definitivo-commerce-studio' ),
					},
					{
						value: 'none',
						label: __( 'None', 'definitivo-commerce-studio' ),
					},
				] }
				onChange={ set( 'imageHover' ) }
			/>
			{ controls.toggle(
				'secondImage',
				__(
					'Show the second image on hover',
					'definitivo-commerce-studio'
				),
				__(
					'The first image of the product’s gallery, with a mouse or the keyboard. Products without gallery images keep the main one.',
					'definitivo-commerce-studio'
				)
			) }
			{ colorList( [ [ 'imageBackgroundColor', BACKGROUND ] ] ) }
		</>
	);
}

/**
 * @param {PanelProps} props
 */
export function TitlePanel( { attributes, setAttributes, controls } ) {
	const { panel, fontSize, colorList, set } = controls;

	return panel(
		__( 'Product name', 'definitivo-commerce-studio' ),
		<>
			{ fontSize( 'titleSize' ) }
			<TypographyControls
				element="title"
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			{ colorList( [
				[ 'titleColor', COLOR ],
				[ 'titleHoverColor', HOVER_COLOR ],
			] ) }
			{ controls.option(
				'titleAlign',
				ALIGNMENT,
				ELEMENT_ALIGN_OPTIONS
			) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'HTML element', 'definitivo-commerce-studio' ) }
				value={ attributes.titleTag }
				options={ TITLE_TAG_OPTIONS }
				onChange={ set( 'titleTag' ) }
			/>
		</>
	);
}

/**
 * @param {PanelProps} props
 */
export function DescriptionPanel( { attributes, setAttributes, controls } ) {
	const { panel, toggle, fontSize, colorList } = controls;

	return panel(
		__( 'Short description', 'definitivo-commerce-studio' ),
		<>
			{ toggle(
				'showDescription',
				__( 'Show short description', 'definitivo-commerce-studio' ),
				__(
					'Shown as plain text below the product name. Products without one show nothing.',
					'definitivo-commerce-studio'
				)
			) }
			{ attributes.showDescription && (
				<>
					{ fontSize( 'descriptionSize' ) }
					<TypographyControls
						element="description"
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Maximum lines',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'Longer descriptions end with “…”.',
							'definitivo-commerce-studio'
						) }
						value={ attributes.descriptionLines }
						min={ 1 }
						max={ 10 }
						allowReset
						resetFallbackValue={ 2 }
						onChange={ ( value ) =>
							setAttributes( { descriptionLines: value || 2 } )
						}
					/>
					{ colorList( [
						[ 'descriptionColor', COLOR ],
						[ 'descriptionHoverColor', HOVER_COLOR ],
					] ) }
					{ controls.option(
						'descriptionAlign',
						ALIGNMENT,
						ELEMENT_ALIGN_OPTIONS
					) }
				</>
			) }
		</>
	);
}

/**
 * @param {PanelProps} props
 */
export function PricePanel( { attributes, setAttributes, controls } ) {
	const { panel, toggle, fontSize, colorList } = controls;

	return panel(
		__( 'Price', 'definitivo-commerce-studio' ),
		<>
			{ toggle(
				'showPrice',
				__( 'Show price', 'definitivo-commerce-studio' )
			) }
			{ attributes.showPrice && (
				<>
					{ toggle(
						'showSaving',
						__(
							'Show how much an offer saves',
							'definitivo-commerce-studio'
						),
						__(
							'Beside the price of a product on sale, as in -20%.',
							'definitivo-commerce-studio'
						)
					) }
					{ fontSize( 'priceSize' ) }
					<TypographyControls
						element="price"
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
					{ colorList( [
						[ 'priceColor', COLOR ],
						[ 'priceHoverColor', HOVER_COLOR ],
					] ) }
					{ controls.option(
						'priceAlign',
						ALIGNMENT,
						ELEMENT_ALIGN_OPTIONS
					) }
				</>
			) }
		</>
	);
}

/**
 * @param {PanelProps} props
 */
export function RatingPanel( { attributes, controls } ) {
	const { panel, toggle, fontSize, colorList } = controls;

	return panel(
		__( 'Rating', 'definitivo-commerce-studio' ),
		<>
			{ toggle(
				'showRating',
				__( 'Show rating', 'definitivo-commerce-studio' ),
				__(
					'Only products with reviews show stars.',
					'definitivo-commerce-studio'
				)
			) }
			{ attributes.showRating && (
				<>
					{ fontSize( 'ratingSize' ) }
					{ colorList( [
						[
							'ratingColor',
							__( 'Stars', 'definitivo-commerce-studio' ),
						],
						[ 'ratingHoverColor', HOVER_COLOR ],
					] ) }
					{ controls.option(
						'ratingAlign',
						ALIGNMENT,
						ELEMENT_ALIGN_OPTIONS
					) }
				</>
			) }
		</>
	);
}

/**
 * @param {PanelProps} props
 */
export function SaleBadgePanel( { attributes, controls } ) {
	const { panel, toggle, option, fontSize, colorList } = controls;

	return panel(
		__( 'Sale badge', 'definitivo-commerce-studio' ),
		<>
			{ toggle(
				'showSaleBadge',
				__( 'Show sale badge', 'definitivo-commerce-studio' )
			) }
			{ attributes.showSaleBadge && (
				<>
					{ option(
						'badgePosition',
						__( 'Badge position', 'definitivo-commerce-studio' ),
						BADGE_POSITION_OPTIONS
					) }
					{ fontSize( 'badgeSize' ) }
					{ controls.length(
						'badgeRadius',
						CORNER_RADIUS,
						controls.presets.fullRadius
					) }
					{ colorList( [
						[ 'badgeTextColor', TEXT ],
						[ 'badgeBackgroundColor', BACKGROUND ],
					] ) }
				</>
			) }
		</>
	);
}

/**
 * @param {PanelProps} props
 */
export function StockBadgePanel( { attributes, controls } ) {
	const { panel, toggle, option, fontSize, colorList, set } = controls;

	return panel(
		__( 'Out-of-stock badge', 'definitivo-commerce-studio' ),
		<>
			{ toggle(
				'showStockBadge',
				__( 'Show out-of-stock badge', 'definitivo-commerce-studio' ),
				__(
					'Shown on products that are out of stock, with WooCommerce’s text unless you set your own.',
					'definitivo-commerce-studio'
				)
			) }
			{ attributes.showStockBadge && (
				<>
					<TextControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'Badge text',
							'definitivo-commerce-studio'
						) }
						placeholder={ __(
							'Out of stock',
							'definitivo-commerce-studio'
						) }
						maxLength={ 40 }
						value={ attributes.stockBadgeText }
						onChange={ set( 'stockBadgeText' ) }
					/>
					{ option(
						'stockBadgePosition',
						__( 'Badge position', 'definitivo-commerce-studio' ),
						BADGE_POSITION_OPTIONS
					) }
					{ fontSize( 'stockBadgeSize' ) }
					{ controls.length(
						'stockBadgeRadius',
						CORNER_RADIUS,
						controls.presets.fullRadius
					) }
					{ colorList( [
						[ 'stockBadgeTextColor', TEXT ],
						[ 'stockBadgeBackgroundColor', BACKGROUND ],
					] ) }
				</>
			) }
			{ toggle(
				'dimOutOfStock',
				__( 'Fade the image', 'definitivo-commerce-studio' ),
				__(
					'Products out of stock show their image faded and in gray.',
					'definitivo-commerce-studio'
				)
			) }
		</>
	);
}
