/**
 * The color scheme of a block, as the server reads it (Scheme): the colors of
 * the dark scheme, for what the editor works out from the colors of the theme.
 */

// The text and the background of the dark scheme.
export const DARK = { ink: 'rgb(244, 246, 248)', paper: 'rgb(15, 19, 25)' };

const DARK_INK = '#f4f6f8';

// How much of the accent of the theme the accent of the dark scheme keeps; the
// rest is white.
const DARK_ACCENT_PART = 28;

/**
 * Whether a block is dark.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when it is.
 */
export function isDark( attributes ) {
	return 'dark' === attributes?.colorScheme;
}

/**
 * The background and the text a block is drawn on: the theme's, or the ones
 * of the dark scheme.
 *
 * @param {Object}                       attributes Block attributes.
 * @param {{ink: string, paper: string}} theme      The colors of the theme.
 * @return {{ink: string, paper: string}} The colors.
 */
export function getSchemeTheme( attributes, theme ) {
	return isDark( attributes ) ? DARK : theme;
}

/**
 * The accent of a block that chose none: the theme's, or in the dark scheme a
 * light color with the hue of the theme's.
 *
 * @param {Object}                      attributes  Block attributes.
 * @param {{css: string, hex: string}=} themeAccent The accent of the theme.
 * @return {{css: string, hex: string}|undefined} The accent.
 */
export function getSchemeAccent( attributes, themeAccent ) {
	if ( ! isDark( attributes ) ) {
		return themeAccent;
	}

	const hex = /^#[0-9a-f]{6}$/i.test( themeAccent?.hex ?? '' )
		? themeAccent.hex
		: '';

	if ( ! hex ) {
		return { css: DARK_INK, hex: DARK_INK };
	}

	const light =
		'#' +
		[ 1, 3, 5 ]
			.map( ( at ) =>
				Math.round(
					( parseInt( hex.slice( at, at + 2 ), 16 ) *
						DARK_ACCENT_PART +
						255 * ( 100 - DARK_ACCENT_PART ) ) /
						100
				)
					.toString( 16 )
					.padStart( 2, '0' )
			)
			.join( '' );

	return { css: light, hex: light };
}
