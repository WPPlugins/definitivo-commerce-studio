import { BorderControl, RangeControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import { fromColorValue, toColorValue } from '../../../../editor/colors';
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

/**
 * Card layout, surface, corners, shadow, spacing and hover.
 *
 * @param {Object}                       props
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Block attribute setter.
 * @param {Object}                       props.controls      From useDesignControls().
 */
export default function CardPanel( { attributes, setAttributes, controls } ) {
	const { panel, option, length, colorList, help, presets } = controls;
	const isOverlay = 'overlay' === attributes.cardLayout;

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
			{ option(
				'contentAlign',
				__( 'Content alignment', 'definitivo-commerce-studio' ),
				ALIGN_OPTIONS
			) }
			{ colorList( [
				[ 'cardBackgroundColor', BACKGROUND ],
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
		</>
	);
}
