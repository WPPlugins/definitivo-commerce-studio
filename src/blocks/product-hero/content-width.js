/**
 * The width of the content of the Hero (HERO-004): how wide the content is at
 * most. A whole number of pixels, from MIN to MAX, kept as text ("1200px") in the
 * attribute `contentWidth`; "none" is no limit; empty is the width of the layout
 * (decision 0016): 1280 for the Launch. The server reads it
 * the same way (ProductHero.php, get_content_width); both are tested with
 * tests/fixtures/hero-content-width.json.
 */
export const CONTENT_WIDTH_MIN = 880;
export const CONTENT_WIDTH_MAX = 2560;

// No limit: what the merchant chooses when the content may go from edge to edge.
export const CONTENT_WIDTH_NONE = 'none';

// The width a merchant gets when the limit is turned on.
export const CONTENT_WIDTH_DEFAULT = '1280px';

// The layouts that have a width of the content for now (they are redone one at
// a time, HERO-004), and the width each has while the attribute is empty (0
// would be no limit).
export const WIDTH_LAYOUTS = [ 'split', 'spotlight', 'immersive' ];

// The width of the block as a card, in pixels; empty is the full width.
export const BLOCK_WIDTH_MIN = 480;
export const BLOCK_WIDTH_MAX = 2560;
export const CONTENT_WIDTH_OF_LAYOUT = {
	split: 1280,
	spotlight: 1280,
	immersive: 1280,
};

/**
 * @param {string|number|boolean|null|undefined} value  The attribute.
 * @param {string}                               layout The layout.
 * @return {number} Pixels, or 0 for no limit. Empty, or out of the range, is
 * the width of the layout; a layout with no width of the content has no limit.
 */
export function getContentWidth( value, layout ) {
	if ( ! WIDTH_LAYOUTS.includes( layout ) ) {
		return 0;
	}

	if ( CONTENT_WIDTH_NONE === value ) {
		return 0;
	}

	const found =
		'string' === typeof value && value.match( /^([1-9]\d{2,3})px$/ );
	const px = found ? Number( found[ 1 ] ) : 0;

	return px >= CONTENT_WIDTH_MIN && px <= CONTENT_WIDTH_MAX
		? px
		: CONTENT_WIDTH_OF_LAYOUT[ layout ];
}

/**
 * @param {string|number|boolean|null|undefined} value  The attribute.
 * @param {string}                               layout The layout.
 * @return {number} Pixels when the block is a card, or 0 for the full width
 * (also for a value out of the range, and for a layout with no card yet).
 */
export function getBlockWidth( value, layout ) {
	const found =
		WIDTH_LAYOUTS.includes( layout ) &&
		'string' === typeof value &&
		value.match( /^([1-9]\d{2,3})px$/ );
	const px = found ? Number( found[ 1 ] ) : 0;

	return px >= BLOCK_WIDTH_MIN && px <= BLOCK_WIDTH_MAX ? px : 0;
}

// The rounding of the corners of the card, by the name the attribute `blockRadius`
// has: in pixels. The large one is the default, and what a Hero saved before the
// control has. The server reads it the same way (ProductHero.php,
// get_card_radius); both are tested with the "radiusCases" of the same table.
export const BLOCK_RADIUS = { none: 0, small: 8, medium: 16, large: 24 };
export const BLOCK_RADIUS_DEFAULT = 'large';

/**
 * @param {string|number|boolean|null|undefined} value The attribute.
 * @return {number} Pixels. Empty, or anything else, is the large corner (24).
 */
export function getBlockRadius( value ) {
	return 'string' === typeof value &&
		Object.prototype.hasOwnProperty.call( BLOCK_RADIUS, value )
		? BLOCK_RADIUS[ value ]
		: BLOCK_RADIUS[ BLOCK_RADIUS_DEFAULT ];
}
