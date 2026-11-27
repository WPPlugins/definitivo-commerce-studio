import { RangeControl, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import ButtonControls from '../../../../editor/ButtonControls';
import {
	BACKGROUND,
	COLOR,
	CORNER_RADIUS,
	DEFAULT,
	INNER_SPACING,
} from '../../../../editor/labels';
import {
	FEATURED_BUTTON_STYLE_OPTIONS,
	FEATURED_BUTTON_WIDTH_OPTIONS,
	FEATURED_IMAGE_POSITION_OPTIONS,
	FEATURED_STYLE_OPTIONS,
} from '../../design-options';
import { DEFAULT_GAP } from './defaults';

const IMAGE_WIDTH_PRESETS = [ '40%', '50%', '60%' ].map( ( size ) => ( {
	name: size,
	value: size,
	size,
} ) );

const BUTTON_COLOR_LABELS = {
	text: __( 'Button text', 'definitivo-commerce-studio' ),
	background: __( 'Button background', 'definitivo-commerce-studio' ),
	border: __( 'Button border', 'definitivo-commerce-studio' ),
	hoverText: __( 'Button text on hover', 'definitivo-commerce-studio' ),
	hoverBackground: __(
		'Button background on hover',
		'definitivo-commerce-studio'
	),
};

/**
 * The highlighted first product, with a section for each of its elements.
 *
 * @param {Object}                       props
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Block attribute setter.
 * @param {Object}                       props.controls      From useDesignControls().
 */
export default function FeaturedPanel( {
	attributes,
	setAttributes,
	controls,
} ) {
	const {
		panel,
		toggle,
		option,
		length,
		fontSize,
		colorList,
		subheading,
		help,
		set,
		presets,
	} = controls;
	const isLinkButton =
		'link' === ( attributes.featuredButtonStyle || attributes.buttonStyle );

	return panel(
		__( 'Featured product', 'definitivo-commerce-studio' ),
		<>
			{ toggle(
				'featuredFirst',
				__(
					'Highlight the first product',
					'definitivo-commerce-studio'
				),
				__(
					'The first product takes a whole row on its own panel, with a label, a larger name and its description.',
					'definitivo-commerce-studio'
				)
			) }
			{ attributes.featuredFirst && (
				<>
					{ option(
						'featuredStyle',
						__( 'Style', 'definitivo-commerce-studio' ),
						FEATURED_STYLE_OPTIONS
					) }
					{ 'split' === attributes.featuredStyle && (
						<>
							{ option(
								'featuredImagePosition',
								__(
									'Image position',
									'definitivo-commerce-studio'
								),
								FEATURED_IMAGE_POSITION_OPTIONS
							) }
							{ length(
								'featuredImageWidth',
								__(
									'Image width',
									'definitivo-commerce-studio'
								),
								IMAGE_WIDTH_PRESETS,
								{
									emptyLabel: DEFAULT,
									defaultValue: '50%',
									units: [ '%', 'px', 'rem' ],
								}
							) }
						</>
					) }
					{ length(
						'featuredPadding',
						INNER_SPACING,
						presets.spacing,
						{ emptyLabel: DEFAULT, defaultValue: DEFAULT_GAP }
					) }
					{ length( 'featuredRadius', CORNER_RADIUS, presets.radius, {
						emptyLabel: DEFAULT,
						defaultValue: '1rem',
					} ) }
					{ colorList( [
						[
							'featuredBackgroundColor',
							'banner' === attributes.featuredStyle
								? __(
										'Shade over image',
										'definitivo-commerce-studio'
									)
								: BACKGROUND,
						],
					] ) }

					{ subheading(
						__( 'Label', 'definitivo-commerce-studio' )
					) }
					{ toggle(
						'showFeaturedLabel',
						__( 'Show label', 'definitivo-commerce-studio' )
					) }
					{ attributes.showFeaturedLabel && (
						<>
							<TextControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								className="wpdefcs-panel-field"
								label={ __(
									'Label text',
									'definitivo-commerce-studio'
								) }
								placeholder={ __(
									'Featured',
									'definitivo-commerce-studio'
								) }
								maxLength={ 40 }
								value={ attributes.featuredLabel }
								onChange={ set( 'featuredLabel' ) }
							/>
							{ colorList( [
								[
									'featuredLabelColor',
									__(
										'Label text',
										'definitivo-commerce-studio'
									),
								],
								[
									'featuredLabelBackgroundColor',
									__(
										'Label background',
										'definitivo-commerce-studio'
									),
								],
							] ) }
						</>
					) }

					{ subheading(
						__( 'Product name', 'definitivo-commerce-studio' )
					) }
					{ fontSize( 'featuredTitleSize' ) }
					{ colorList( [ [ 'featuredTitleColor', COLOR ] ] ) }

					{ subheading(
						__( 'Short description', 'definitivo-commerce-studio' )
					) }
					{ toggle(
						'featuredShowDescription',
						__(
							'Show short description',
							'definitivo-commerce-studio'
						),
						__(
							'Even when the other products hide it.',
							'definitivo-commerce-studio'
						)
					) }
					{ attributes.featuredShowDescription && (
						<>
							<RangeControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								className="wpdefcs-panel-field"
								label={ __(
									'Maximum lines',
									'definitivo-commerce-studio'
								) }
								value={ attributes.featuredDescriptionLines }
								min={ 1 }
								max={ 10 }
								allowReset
								resetFallbackValue={ 4 }
								onChange={ ( value ) =>
									setAttributes( {
										featuredDescriptionLines: value || 4,
									} )
								}
							/>
							{ fontSize( 'featuredDescriptionSize' ) }
							{ colorList( [
								[ 'featuredDescriptionColor', COLOR ],
							] ) }
						</>
					) }

					{ subheading(
						__( 'Price', 'definitivo-commerce-studio' )
					) }
					{ fontSize( 'featuredPriceSize' ) }
					{ colorList( [ [ 'featuredPriceColor', COLOR ] ] ) }

					{ subheading(
						__( 'Button', 'definitivo-commerce-studio' )
					) }
					{ attributes.showButton ? (
						<>
							{ help(
								__(
									'Left as they are, these follow the Button panel.',
									'definitivo-commerce-studio'
								)
							) }
							<ButtonControls
								controls={ controls }
								prefix="featuredButton"
								styleOptions={ FEATURED_BUTTON_STYLE_OPTIONS }
								widthOptions={ FEATURED_BUTTON_WIDTH_OPTIONS }
								isLink={ isLinkButton }
								emptyLabel={ __(
									'Same as the other products',
									'definitivo-commerce-studio'
								) }
								colorLabels={ BUTTON_COLOR_LABELS }
							/>
						</>
					) : (
						help(
							__(
								'Turn on “Show button” in the Button panel to style the featured product’s button.',
								'definitivo-commerce-studio'
							)
						)
					) }
				</>
			) }
		</>
	);
}
