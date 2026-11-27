/**
 * What a Product Scrolling row may do by itself: nothing, rotate step by step,
 * or move without stopping (the marquee).
 *
 * The rules are the server's (ProductScrolling::normalize_motion()); the editor
 * follows them so that it never offers what the site would ignore.
 */

export const MOTIONS = [ 'none', 'rotation', 'marquee' ];

// Arrangements whose row has several columns in one line.
const MARQUEE_ARRANGEMENTS = [ 'row', 'featured' ];

/**
 * A block saved before there were choices has only the switch "rotate", which
 * means "rotation".
 *
 * @param {Object} attributes Block attributes.
 * @return {string} "none", "rotation" or "marquee".
 */
export function getMotion( attributes ) {
	if ( MOTIONS.includes( attributes.motion ) ) {
		return attributes.motion;
	}

	return attributes.rotate ? 'rotation' : 'none';
}

/**
 * Whether the marquee works with the layout of the block: it needs a row of
 * several products, so not the Spotlight (one at a time), the Centered
 * arrangement or the Two Rows.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} Whether the marquee may be on.
 */
export function canMarquee( attributes ) {
	return (
		MARQUEE_ARRANGEMENTS.includes( attributes.arrangement ) &&
		Number( attributes.visibleDesktop ) >= 2
	);
}

/**
 * The attributes that set the movement. "rotate" stays in step with it, for
 * the readers that only know the switch.
 *
 * @param {string} motion "none", "rotation" or "marquee".
 * @return {Object} Attributes to set.
 */
export function getMotionAttributes( motion ) {
	return { motion, rotate: 'rotation' === motion };
}
