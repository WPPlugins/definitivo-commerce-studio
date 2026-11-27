/**
 * The accent color of the Product Hero in the editor: everything the server
 * works out from the accent, the theme's text color and its background color
 * (includes/Blocks/ProductHero/Accent.php, which has the rules in full). Both are
 * tested with the same table, tests/fixtures/hero-accent.json, made by a third
 * implementation.
 */
import { toColorValue } from '../../editor/colors';
import {
	getChannelsContrast,
	getLuminance,
	MIN_TEXT_CONTRAST,
	parseColor,
} from '../../editor/contrast';

// Below this chroma ((max - min) / 255) the accent has no color of its own.
export const NEUTRAL_CHROMA = 0.12;
// The accent is weak when, as text, it takes this much of the text color (percent).
export const WEAK_DARKENING = 35;

// What the accent as text is worked out to: a little above the minimum, so that
// a pill or a card whose color the browser rounds still has it.
const TEXT_TARGET = 4.6;

// The shares of the accent in the tints, in percent: normal and neutral.
export const TINTS = [ 6, 12, 15 ];
export const TINTS_NEUTRAL = [ 2, 4, 5 ];
// The promotion pill, and how near the accent's hue can be to the pill's (degrees).
export const PROMO_BACKGROUND = '#fce7f3';
export const PROMO_TEXT = '#be185d';
export const PROMO_HUE_RANGE = 45;

/**
 * A mix in sRGB, as color-mix() does it, in whole channels: the second one's
 * share is the percent.
 *
 * @param {number[]} first   Channels.
 * @param {number[]} second  Channels.
 * @param {number}   percent Share of the second.
 * @return {number[]} Channels.
 */
export function mix( first, second, percent ) {
	const share = percent / 100;

	return first.map( ( channel, index ) =>
		Math.floor( ( 1 - share ) * channel + share * second[ index ] + 0.5 )
	);
}

export const toHex = ( channels ) =>
	`#${ channels
		.map( ( channel ) => channel.toString( 16 ).padStart( 2, '0' ) )
		.join( '' ) }`;

function best( color, candidates ) {
	return candidates.reduce(
		( winner, candidate ) =>
			getChannelsContrast( color, candidate ) >
			getChannelsContrast( color, winner )
				? candidate
				: winner,
		candidates[ 0 ]
	);
}

function hue( channels ) {
	const [ red, green, blue ] = channels.map( ( channel ) => channel / 255 );
	const most = Math.max( red, green, blue );
	const delta = most - Math.min( red, green, blue );

	if ( 0 === delta ) {
		return 0;
	}

	let degrees;

	if ( most === red ) {
		degrees = ( ( ( green - blue ) / delta + 6 ) % 6 ) * 60;
	} else if ( most === green ) {
		degrees = ( ( blue - red ) / delta + 2 ) * 60;
	} else {
		degrees = ( ( red - green ) / delta + 4 ) * 60;
	}

	return degrees;
}

function darken( accent, ink, backgrounds, minimum ) {
	for ( let percent = 0; percent <= 100; percent++ ) {
		const color = mix( accent, ink, percent );

		if (
			Math.min(
				...backgrounds.map( ( background ) =>
					getChannelsContrast( color, background )
				)
			) >= minimum
		) {
			return [ percent, color ];
		}
	}

	return [ 100, mix( accent, ink, 100 ) ];
}

/**
 * Everything worked out from the three colors.
 *
 * @param {string} accent Accent, #rrggbb.
 * @param {string} ink    Text color of the theme, #rrggbb.
 * @param {string} paper  Background color of the theme, #rrggbb.
 * @param {string} style  plain, gradient or decorated.
 * @return {Object|null} The tone (normal, neutral or weak-accent), whether the
 * theme is dark, the tints, the accent as text, the text on the accent, the
 * muted color and the colors of the promotion pill; null when a color cannot
 * be read.
 */
export function deriveAccent( accent, ink, paper, style ) {
	const from = parseColor( accent );
	const text = parseColor( ink );
	const ground = parseColor( paper );

	if ( ! from || ! text || ! ground ) {
		return null;
	}

	const chroma = ( Math.max( ...from ) - Math.min( ...from ) ) / 255;
	const flat = chroma < NEUTRAL_CHROMA;
	const shares = flat ? TINTS_NEUTRAL : TINTS;
	// The neutral tone (the studio) tints the background with the text color.
	const base = flat ? text : from;
	const tint1 = mix( ground, base, shares[ 0 ] );
	const tint2 = mix( ground, base, shares[ 1 ] );
	let last = 0;

	for ( let percent = shares[ 2 ]; percent >= 0; percent-- ) {
		if (
			getChannelsContrast( text, mix( ground, base, percent ) ) >=
			MIN_TEXT_CONTRAST
		) {
			last = percent;
			break;
		}
	}

	const tint3 = mix( ground, base, last );
	const gradient = 'plain' !== style;
	const isDark = getLuminance( ground ) < getLuminance( text );
	const surface = mix( ground, text, 8 );
	// On a dark theme the cards are a step lighter than the background, and the
	// accent as text sits on them too (the titles of the cards, the pills).
	const pageBackgrounds = [ ground, tint2, ...( gradient ? [ tint3 ] : [] ) ];
	// The tone is told by how much the accent needs on the page itself, and the
	// color of the text is worked out on everything it sits on, the cards too.
	const [ darkening ] = darken(
		from,
		text,
		pageBackgrounds,
		MIN_TEXT_CONTRAST
	);
	const [ , asText ] = darken(
		from,
		text,
		isDark ? [ ...pageBackgrounds, surface ] : pageBackgrounds,
		TEXT_TARGET
	);
	const onColor = ( color, first, second ) => {
		const themed = best( color, [ first, second ] );

		return getChannelsContrast( color, themed ) >= MIN_TEXT_CONTRAST
			? themed
			: best( color, [
					[ 0, 0, 0 ],
					[ 255, 255, 255 ],
				] );
	};
	const onAccent = onColor( from, text, ground );
	// The button is the accent, or the text color in the neutral tone.
	const button = flat ? text : from;
	const onButton = flat ? onColor( text, ground, text ) : onAccent;
	const tinted = gradient ? tint3 : tint2;
	let muted = text;

	for ( let percent = 70; percent <= 100; percent++ ) {
		const color = mix( ground, text, percent );

		if (
			Math.min(
				getChannelsContrast( color, ground ),
				getChannelsContrast( color, tinted )
			) >= MIN_TEXT_CONTRAST
		) {
			muted = color;
			break;
		}
	}

	let distance = Math.abs( hue( from ) - hue( parseColor( PROMO_TEXT ) ) );

	distance = Math.min( distance, 360 - distance );

	const near = ! flat && distance <= PROMO_HUE_RANGE;
	// The label and the tag on the field of the Strip: the accent mixed 18% toward
	// the color opposite to the text on it, so the pill never takes the contrast
	// away from its own text.
	const labelBg = mix(
		from,
		getLuminance( onAccent ) > 0.5 ? [ 0, 0, 0 ] : [ 255, 255, 255 ],
		18
	);
	// The line of the countdown reads on every ground of the page (the paper, the
	// three tints and, on a dark theme, the surface of the cards): the text of the
	// promotion pill when it has 4.6:1 on all of them, else the accent as text worked
	// out again on all of them.
	const promoText = near ? asText : parseColor( PROMO_TEXT );
	const countdownGrounds = [ ground, tint1, tint2, tint3 ];

	if ( isDark ) {
		countdownGrounds.push( surface );
	}

	const countdownText =
		Math.min(
			...countdownGrounds.map( ( color ) =>
				getChannelsContrast( promoText, color )
			)
		) >= TEXT_TARGET
			? promoText
			: darken( from, text, countdownGrounds, TEXT_TARGET )[ 1 ];
	let tone = 'normal';

	if ( flat ) {
		tone = 'neutral';
	} else if ( darkening >= WEAK_DARKENING ) {
		tone = 'weak-accent';
	}

	return {
		tone,
		isDark,
		darken: darkening,
		tint1: toHex( tint1 ),
		tint2: toHex( tint2 ),
		tint3: toHex( tint3 ),
		tint3Percent: last,
		accentText: toHex( asText ),
		onAccent: toHex( onAccent ),
		buttonBg: toHex( button ),
		onButton: toHex( onButton ),
		surface: isDark ? toHex( surface ) : '',
		muted: toHex( muted ),
		promoBg: near ? toHex( tint2 ) : PROMO_BACKGROUND,
		promoText: near ? toHex( asText ) : PROMO_TEXT,
		labelBg: toHex( labelBg ),
		countdownText: toHex( countdownText ),
	};
}

/**
 * The backgrounds a text over the block can be on, for the contrast warning:
 * the background of the theme and, with a gradient, its end (the last tint).
 *
 * @param {string} accent Accent, #rrggbb.
 * @param {string} ink    Text color of the theme.
 * @param {string} paper  Background color of the theme.
 * @param {string} style  plain, gradient or decorated.
 * @return {number[][]|null} Channels of each, or null when a color cannot be read.
 */
export function getBackgrounds( accent, ink, paper, style ) {
	const derived = deriveAccent( accent, ink, paper, style );

	if ( ! derived ) {
		return null;
	}

	const base = parseColor( paper );

	return 'plain' === style ? [ base ] : [ base, parseColor( derived.tint3 ) ];
}

const PRESET_COLOR = /^var:preset\|color\|([a-z0-9-]+)$/;
const HEX_COLOR = /^#([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i;

/**
 * A stored color as CSS, as the server prints it: a palette color as its custom
 * property, a hex color as it is, nothing else.
 *
 * @param {string} stored Stored color.
 * @return {string} CSS color, or an empty string.
 */
export function toCssColor( stored ) {
	if ( 'string' !== typeof stored || ! stored ) {
		return '';
	}

	const preset = stored.match( PRESET_COLOR );

	if ( preset ) {
		return `var(--wp--preset--color--${ preset[ 1 ] })`;
	}

	return HEX_COLOR.test( stored ) ? stored : '';
}

/**
 * The accent of the block: the merchant's choice when there is one, else the
 * theme's (which the server tells the editor).
 *
 * @param {Object}   attributes  Block attributes.
 * @param {Object[]} palette     Palette entries: slug and color.
 * @param {Object}   themeAccent The accent of the theme: css and hex.
 * @return {{css: string, hex: string}} The accent as CSS for the stylesheet and
 * as a color that can be read, when it can.
 */
export function resolveAccent( attributes, palette, themeAccent ) {
	const css = toCssColor( attributes.accentColor );

	if ( ! css ) {
		return {
			css: themeAccent?.css ?? '',
			hex: themeAccent?.hex ?? '',
		};
	}

	return { css, hex: toColorValue( attributes.accentColor, palette ) ?? '' };
}
