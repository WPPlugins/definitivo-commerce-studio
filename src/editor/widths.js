/**
 * The widths every block of the collection has: the width of the block (the
 * full width, or a card of some pixels, centered) and, independent of it, the
 * width of the content (some pixels, or no limit), with the rounding of the
 * corners of the card.
 *
 * Each is a whole number of pixels kept as text ("1280px"). The server of the
 * block reads them the same way. A new block is the full width, with its
 * content 1280 px wide.
 */

// The width of the block as a card, in pixels; empty is the full width.
export const BLOCK_WIDTH_MIN = 480;
export const BLOCK_WIDTH_MAX = 2560;

// The width of the content, in pixels.
export const CONTENT_WIDTH_MIN = 880;
export const CONTENT_WIDTH_MAX = 2560;

// No limit: what the owner chooses when the content may go from edge to edge.
export const CONTENT_WIDTH_NONE = 'none';

// The width a card and a limited content get when they are turned on, and the
// width of the content while the attribute is empty.
export const WIDTH_DEFAULT = 1280;

// The rounding of the corners of the card, by the name the attribute has.
export const BLOCK_RADIUS = { none: 0, small: 8, medium: 16, large: 24 };
export const BLOCK_RADIUS_DEFAULT = 'large';

const toPixels = ( value ) => {
	const found =
		'string' === typeof value && value.match( /^([1-9]\d{2,3})px$/ );

	return found ? Number( found[ 1 ] ) : 0;
};

/**
 * @param {string|number|boolean|null|undefined} value The attribute.
 * @return {number} Pixels when the block is a card, or 0 for the full width
 * (also for a value out of the range).
 */
export function getBlockWidth( value ) {
	const px = toPixels( value );

	return px >= BLOCK_WIDTH_MIN && px <= BLOCK_WIDTH_MAX ? px : 0;
}

/**
 * @param {string|number|boolean|null|undefined} value The attribute.
 * @return {number} Pixels, or 0 for no limit. Empty, or out of the range, is
 * the default width.
 */
export function getContentWidth( value ) {
	if ( CONTENT_WIDTH_NONE === value ) {
		return 0;
	}

	const px = toPixels( value );

	return px >= CONTENT_WIDTH_MIN && px <= CONTENT_WIDTH_MAX
		? px
		: WIDTH_DEFAULT;
}

/**
 * @param {string|number|boolean|null|undefined} value The attribute.
 * @return {string} The name of the rounding; the large one for anything else.
 */
export function getBlockRadiusName( value ) {
	return 'string' === typeof value && Object.hasOwn( BLOCK_RADIUS, value )
		? value
		: BLOCK_RADIUS_DEFAULT;
}

/**
 * The rounding a block has: a card is large until another is chosen, and the
 * full width is square until its owner chooses a corner (for a block with room
 * at its sides). The server reads it the same way (BlockWidth::get_full_radius).
 *
 * @param {Object} attributes Block attributes.
 * @return {string} The name of the rounding.
 */
export function getRadiusChoice( attributes ) {
	const value = attributes.blockRadius;

	if ( getBlockWidth( attributes.blockWidth ) > 0 ) {
		return getBlockRadiusName( value );
	}

	return 'string' === typeof value && Object.hasOwn( BLOCK_RADIUS, value )
		? value
		: 'none';
}
