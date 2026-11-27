import {
	BorderControl,
	Notice,
	RangeControl,
	SelectControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { fromColorValue, toColorValue } from '../../../../editor/colors';
import { getContrast, MIN_TEXT_CONTRAST } from '../../../../editor/contrast';
import {
	ALIGN_OPTIONS,
	HOVER_OPTIONS,
	SHADOW_OPTIONS,
} from '../../../../editor/design-options';
import {
	BACKGROUND,
	BORDER,
	CORNER_RADIUS,
	DEFAULT,
	INNER_SPACING,
} from '../../../../editor/labels';
import { CARD_LAYOUT_OPTIONS, CARD_STYLE_OPTIONS } from '../../design-options';

// The shadow of the active card is its own: "Auto" has no meaning for it.
const ACTIVE_SHADOW_OPTIONS = SHADOW_OPTIONS.filter(
	( { value } ) => 'auto' !== value
);

/**
 * Card layout, surface, corners, shadow, spacing and hover.
 *
 * @param {Object}                       props
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Block attribute setter.
 * @param {Object}                       props.controls      From useDesignControls().
 */
export default function CardPanel( { attributes, setAttributes, controls } ) {
	const {
		panel,
		option,
		toggle,
		length,
		colorList,
		subheading,
		help,
		presets,
	} = controls;
	const isOverlay = 'overlay' === attributes.cardLayout;
	const isGradient = 'gradient' === attributes.cardBackgroundMode;
	const text = toColorValue(
		attributes.titleColor ||
			( attributes.textColor
				? `var:preset|color|${ attributes.textColor }`
				: attributes.style?.color?.text ),
		controls.palette
	);
	// The editor only warns, and only when it can read the colors.
	const lowContrast =
		isGradient &&
		[ attributes.cardGradientStartColor, attributes.cardGradientEndColor ]
			.map( ( stored ) => toColorValue( stored, controls.palette ) )
			.some( ( color ) => {
				const ratio = getContrast( text, color );

				return null !== ratio && ratio < MIN_TEXT_CONTRAST;
			} );

	return panel(
		__( 'Card', 'definitivo-commerce-studio' ),
		<>
			{ option(
				'cardLayout',
				__( 'Card layout', 'definitivo-commerce-studio' ),
				CARD_LAYOUT_OPTIONS
			) }
			{ option(
				'cardStyle',
				__( 'Card style', 'definitivo-commerce-studio' ),
				CARD_STYLE_OPTIONS
			) }
			<div className="wpdefcs-panel-field">
				<BorderControl
					__next40pxDefaultSize
					label={ BORDER }
					colors={ controls.colors }
					disableCustomColors={ ! controls.allowCustom }
					enableAlpha
					enableStyle
					value={ {
						width: attributes.cardBorderWidth || undefined,
						style: attributes.cardBorderStyle || undefined,
						color: toColorValue(
							attributes.cardBorderColor,
							controls.palette
						),
					} }
					onChange={ ( border ) =>
						setAttributes( {
							cardBorderWidth: border?.width || '',
							cardBorderStyle: border?.style || '',
							cardBorderColor: fromColorValue(
								border?.color,
								controls.palette
							),
						} )
					}
				/>
				{ help(
					__(
						'Leave empty to use the card style’s border.',
						'definitivo-commerce-studio'
					)
				) }
			</div>
			{ length( 'radius', CORNER_RADIUS, presets.radius, {
				emptyLabel: DEFAULT,
				defaultValue: '0.25rem',
			} ) }
			{ option(
				'cardShadow',
				__( 'Shadow', 'definitivo-commerce-studio' ),
				SHADOW_OPTIONS
			) }
			{ 'none' !== attributes.cardShadow &&
				colorList( [
					[
						'cardShadowColor',
						__( 'Shadow color', 'definitivo-commerce-studio' ),
					],
				] ) }
			{ length( 'cardPadding', INNER_SPACING, presets.spacing, {
				emptyLabel: __(
					'From card style',
					'definitivo-commerce-studio'
				),
				defaultValue: '0',
			} ) }
			{ option(
				'hoverEffect',
				__( 'Hover effect', 'definitivo-commerce-studio' ),
				HOVER_OPTIONS
			) }
			{ toggle(
				'equalHeight',
				__( 'Same height for all cards', 'definitivo-commerce-studio' ),
				__(
					'Off: each card is as tall as its own content.',
					'definitivo-commerce-studio'
				)
			) }
			{ option(
				'contentAlign',
				__( 'Content alignment', 'definitivo-commerce-studio' ),
				ALIGN_OPTIONS
			) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Card background', 'definitivo-commerce-studio' ) }
				value={ attributes.cardBackgroundMode }
				options={ [
					{
						value: 'solid',
						label: __(
							'Solid color',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'gradient',
						label: __( 'Gradient', 'definitivo-commerce-studio' ),
					},
				] }
				onChange={ ( value ) =>
					setAttributes( { cardBackgroundMode: value } )
				}
			/>
			{ isGradient && (
				<>
					{ colorList( [
						[
							'cardGradientStartColor',
							__(
								'Gradient start',
								'definitivo-commerce-studio'
							),
						],
						[
							'cardGradientEndColor',
							__( 'Gradient end', 'definitivo-commerce-studio' ),
						],
					] ) }
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __( 'Angle', 'definitivo-commerce-studio' ) }
						value={ attributes.cardGradientAngle }
						min={ 0 }
						max={ 360 }
						allowReset
						resetFallbackValue={ 180 }
						onChange={ ( value ) =>
							setAttributes( {
								cardGradientAngle: value ?? 180,
							} )
						}
					/>
					{ lowContrast && (
						<Notice status="warning" isDismissible={ false }>
							{ __(
								'The text of the card has low contrast against one of the gradient colors.',
								'definitivo-commerce-studio'
							) }
						</Notice>
					) }
				</>
			) }
			{ colorList( [
				! isGradient && [ 'cardBackgroundColor', BACKGROUND ],
				isOverlay && [
					'overlayColor',
					__( 'Shade over image', 'definitivo-commerce-studio' ),
				],
				isOverlay && [
					'overlayTextColor',
					__( 'Text over image', 'definitivo-commerce-studio' ),
				],
			] ) }
			{ isOverlay && (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					label={ __(
						'Shade intensity',
						'definitivo-commerce-studio'
					) }
					value={ attributes.overlayStrength ?? 50 }
					min={ 0 }
					max={ 100 }
					step={ 5 }
					onChange={ ( overlayStrength ) =>
						setAttributes( {
							overlayStrength: overlayStrength ?? 50,
						} )
					}
				/>
			) }
			{ 'centered' === attributes.arrangement && (
				<>
					{ subheading(
						__( 'Active card', 'definitivo-commerce-studio' )
					) }
					{ help(
						__(
							'The card in the middle. Leave empty to style it like the others, only bigger.',
							'definitivo-commerce-studio'
						)
					) }
					{ colorList( [
						[ 'activeCardBackgroundColor', BACKGROUND ],
						[ 'activeCardBorderColor', BORDER ],
					] ) }
					{ option(
						'activeCardShadow',
						__( 'Shadow', 'definitivo-commerce-studio' ),
						ACTIVE_SHADOW_OPTIONS
					) }
				</>
			) }
		</>
	);
}
