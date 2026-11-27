/**
 * The contrast warning of the Product Hero: an estimate, never a block.
 *
 * It looks at the worst case, with no pixel read (decision 0014): the text on
 * the color of the block, and on the end of its gradient when it has one.
 *
 * The title has no color of its own: the stylesheet makes it follow the text
 * color of the block when that was chosen, and the estimate uses that color;
 * when the text color was not chosen, the title keeps the heading color of the
 * theme, which the estimate takes as the theme's text color. The title is large
 * text (3:1) when it is 24 px, or 18.66 px in bold; smaller, it needs 4.5:1 like
 * the description, the price and the buttons. A color that cannot be read gives
 * no warning.
 */
import {
	getChannelsContrast,
	getContrast,
	MIN_TEXT_CONTRAST,
	parseColor,
} from '../../editor/contrast';
import { getBackgrounds } from './accent';

export const MIN_LARGE_CONTRAST = 3;

// A color that cannot be read gives no ratio.
const isKnown = ( ratio ) => null !== ratio && ! Number.isNaN( ratio );

/**
 * @param {Object}  input
 * @param {Object}  input.theme           The theme's colors: ink (text) and paper
 *                                        (background), as rgb() or hex.
 * @param {Object}  input.colors          The colors chosen: text, secondary
 *                                        text and background (of the block). Empty
 *                                        or missing is the theme's.
 * @param {string}  input.backgroundStyle How the background is drawn: plain,
 *                                        gradient or decorated.
 * @param {string}  input.accent          The accent as a color that can be read; the
 *                                        end of a soft gradient is tinted with it.
 * @param {boolean} input.titleLarge      Whether the title is large text; true unless
 *                                        the merchant made it small.
 * @return {{ratio: number, state: string, titleMin: number, secondary?: number}|null}
 * The contrast in the worst case, the least the title needs, and "ok", "text"
 * (the description and the buttons fall short, the title does not) or "all";
 * "secondary" is the contrast of the secondary text the merchant chose, when it
 * is under 4.5:1; null when it cannot be known.
 */
export function checkContrast( {
	theme,
	colors,
	backgroundStyle = 'plain',
	accent = '',
	titleLarge = true,
} ) {
	const { ink, paper } = theme;
	const background = colors.background || paper;
	// With no background of the merchant's, the soft gradient runs from the
	// background of the theme to the accent at a low share: the text must read
	// on both ends (the worst case).
	const ends =
		! colors.background && 'plain' !== backgroundStyle
			? getBackgrounds( accent, ink, paper, backgroundStyle )
			: null;
	// What the text is read against, and the ratio of one text color on it.
	const against = ( text ) => {
		if ( ! ends ) {
			return getContrast( text, background );
		}

		const channels = parseColor( text );

		return channels
			? Math.min(
					...ends.map( ( end ) =>
						getChannelsContrast( channels, end )
					)
				)
			: null;
	};

	const ratio = against( colors.text || ink );
	const titleRatio = ratio;
	const titleMin = titleLarge ? MIN_LARGE_CONTRAST : MIN_TEXT_CONTRAST;
	// The secondary text the merchant chose is a small text: it needs 4.5:1.
	const secondaryRatio = colors.secondary
		? against( colors.secondary )
		: null;
	const secondary =
		isKnown( secondaryRatio ) && secondaryRatio < MIN_TEXT_CONTRAST
			? { secondary: secondaryRatio }
			: {};

	if ( isKnown( titleRatio ) && titleRatio < titleMin ) {
		return { ratio: titleRatio, state: 'all', titleMin, ...secondary };
	}

	if ( ! isKnown( ratio ) ) {
		return secondary.secondary
			? {
					ratio: secondary.secondary,
					state: 'ok',
					titleMin,
					...secondary,
				}
			: null;
	}

	return {
		ratio,
		state: ratio < MIN_TEXT_CONTRAST ? 'text' : 'ok',
		titleMin,
		...secondary,
	};
}
