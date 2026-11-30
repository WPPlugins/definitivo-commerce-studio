/**
 * The content of the Call to Action block.
 */

// The most notes beside the button (Cta::MAX_NOTES on the server).
export const MAX_NOTES = 3;

/**
 * @param {Object} attributes Block attributes.
 * @return {string[]} The notes, as the block keeps them.
 */
export function getNotes( attributes ) {
	return Array.isArray( attributes.notes )
		? attributes.notes.filter( ( note ) => 'string' === typeof note )
		: [];
}

/**
 * @param {Object} attributes Block attributes.
 * @return {boolean} Whether the block has something written: a title, a text,
 *                   a label, a button or a note.
 */
export function hasContent( attributes ) {
	const written = ( text ) => '' !== String( text ?? '' ).trim();

	return (
		written( attributes.heading?.text ) ||
		written( attributes.description ) ||
		( false !== attributes.label?.show &&
			written( attributes.label?.text ) ) ||
		written( attributes.button?.text ) ||
		getNotes( attributes ).some( written )
	);
}
