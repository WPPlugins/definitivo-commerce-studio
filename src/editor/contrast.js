/**
 * Contrast between two colors, as the WCAG defines it.
 */

const HEX = /^#([0-9a-f]{3}|[0-9a-f]{4}|[0-9a-f]{6}|[0-9a-f]{8})$/i;

/**
 * @param {string} value Color as #rgb, #rgba, #rrggbb or #rrggbbaa.
 * @return {number[]|null} Red, green and blue from 0 to 255, or null when the
 * value is not a hex color (names, functions and variables are not read).
 */
export function parseHex( value ) {
	const match = String( value ?? '' )
		.trim()
		.match( HEX );

	if ( ! match ) {
		return null;
	}

	const digits =
		match[ 1 ].length <= 4
			? [ ...match[ 1 ] ].map( ( digit ) => digit + digit ).join( '' )
			: match[ 1 ];

	return [ 0, 2, 4 ].map( ( start ) =>
		parseInt( digits.slice( start, start + 2 ), 16 )
	);
}

const RGB =
	/^rgba?\(\s*(\d{1,3})(?:\s*,\s*|\s+)(\d{1,3})(?:\s*,\s*|\s+)(\d{1,3})\s*(?:[,/]\s*[\d.]+%?\s*)?\)$/i;

/**
 * @param {string} value Color as hex, or as rgb() or rgba() (what a browser
 *                       reports for a computed color).
 * @return {number[]|null} Red, green and blue from 0 to 255, or null when the
 * value is not one of those (names and variables are not read). The opacity of
 * an rgba() color is not considered.
 */
export function parseColor( value ) {
	const hex = parseHex( value );

	if ( hex ) {
		return hex;
	}

	const match = String( value ?? '' )
		.trim()
		.match( RGB );
	const channels = match ? match.slice( 1, 4 ).map( Number ) : null;

	return channels && channels.every( ( channel ) => channel <= 255 )
		? channels
		: null;
}

/**
 * Relative luminance, as the WCAG defines it.
 *
 * @param {number[]} channels Red, green and blue from 0 to 255.
 * @return {number} From 0 to 1.
 */
export function getLuminance( channels ) {
	return luminance( channels );
}

/**
 * Contrast between two colors given as channels.
 *
 * @param {number[]} first  Red, green and blue; they may be fractions.
 * @param {number[]} second Another color.
 * @return {number} From 1 to 21.
 */
export function getChannelsContrast( first, second ) {
	const [ light, dark ] = [ luminance( first ), luminance( second ) ].sort(
		( x, y ) => y - x
	);

	return ( light + 0.05 ) / ( dark + 0.05 );
}

function luminance( [ red, green, blue ] ) {
	const [ r, g, b ] = [ red, green, blue ].map( ( channel ) => {
		const unit = channel / 255;

		return unit <= 0.03928
			? unit / 12.92
			: ( ( unit + 0.055 ) / 1.055 ) ** 2.4;
	} );

	return 0.2126 * r + 0.7152 * g + 0.0722 * b;
}

/**
 * @param {string} first  A hex color, or rgb() or rgba().
 * @param {string} second Another one.
 * @return {number|null} Contrast from 1 to 21, or null when a color cannot be
 * read.
 */
export function getContrast( first, second ) {
	const a = parseColor( first );
	const b = parseColor( second );

	if ( ! a || ! b ) {
		return null;
	}

	return getChannelsContrast( a, b );
}

export const MIN_TEXT_CONTRAST = 4.5;
