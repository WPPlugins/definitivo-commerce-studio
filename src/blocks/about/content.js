/**
 * What the About block has to show, read from its attributes.
 */

/**
 * Whether the block has anything to draw: a text of any element, or a photo.
 * The server draws nothing for a block that has none, and the editor then
 * shows how to start.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const {
		label,
		heading,
		description,
		features,
		highlight,
		buttons,
		imageId,
	} = attributes;
	const has = ( text ) => 'string' === typeof text && '' !== text.trim();

	return (
		!! imageId ||
		has( heading?.text ) ||
		has( description ) ||
		( false !== label?.show && has( label?.text ) ) ||
		( false !== features?.show &&
			( features?.items ?? [] ).some( ( item ) => has( item?.text ) ) ) ||
		( false !== highlight?.show &&
			( has( highlight?.strong ) || has( highlight?.text ) ) ) ||
		( buttons ?? [] ).some(
			( button ) => has( button?.text ) && has( button?.url )
		)
	);
}

// The most highlights a block shows (About::MAX_FEATURES on the server).
export const MAX_FEATURES = 4;
