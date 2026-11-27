/**
 * Every design option of a button, for a block's button panel or section.
 *
 * Works with the attributes ThemeButton reads on the server: a prefix such
 * as "button" stands for buttonStyle, buttonWidth, buttonTextColor,
 * buttonBackgroundColor, buttonBorderColor, buttonHoverTextColor,
 * buttonHoverBackgroundColor, buttonFontSize, buttonRadius, buttonPaddingY
 * and buttonPaddingX.
 */
import { __ } from '@wordpress/i18n';

import { CORNER_RADIUS } from './labels';

/**
 * @param {Object}   props
 * @param {Object}   props.controls     From useDesignControls().
 * @param {string}   props.prefix       Attribute prefix.
 * @param {Object[]} props.styleOptions Button style options.
 * @param {Object[]} props.widthOptions Button width options.
 * @param {boolean}  props.isLink       Whether the button shows as a text
 *                                      link, which has no box to round, fill
 *                                      or pad.
 * @param {string}   props.emptyLabel   What sizes left empty follow.
 * @param {Object}   props.colorLabels  Labels by color: text, background,
 *                                      border, hoverText, hoverBackground.
 */
export default function ButtonControls( {
	controls,
	prefix,
	styleOptions,
	widthOptions,
	isLink,
	emptyLabel,
	colorLabels,
} ) {
	const { option, colorList, fontSize, length, presets } = controls;

	return (
		<>
			{ option(
				`${ prefix }Style`,
				__( 'Button style', 'definitivo-commerce-studio' ),
				styleOptions
			) }
			{ option(
				`${ prefix }Width`,
				__( 'Button width', 'definitivo-commerce-studio' ),
				widthOptions
			) }
			{ colorList( [
				[ `${ prefix }TextColor`, colorLabels.text ],
				! isLink && [
					`${ prefix }BackgroundColor`,
					colorLabels.background,
				],
				! isLink && [ `${ prefix }BorderColor`, colorLabels.border ],
				[ `${ prefix }HoverTextColor`, colorLabels.hoverText ],
				! isLink && [
					`${ prefix }HoverBackgroundColor`,
					colorLabels.hoverBackground,
				],
			] ) }
			{ fontSize( `${ prefix }FontSize` ) }
			{ ! isLink && (
				<>
					{ length(
						`${ prefix }Radius`,
						CORNER_RADIUS,
						presets.fullRadius,
						{ emptyLabel }
					) }
					{ length(
						`${ prefix }PaddingY`,
						__( 'Vertical padding', 'definitivo-commerce-studio' ),
						presets.spacing,
						{ emptyLabel }
					) }
					{ length(
						`${ prefix }PaddingX`,
						__(
							'Horizontal padding',
							'definitivo-commerce-studio'
						),
						presets.spacing,
						{ emptyLabel }
					) }
				</>
			) }
		</>
	);
}
