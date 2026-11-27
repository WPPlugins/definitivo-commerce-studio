/**
 * What the Features block has to show, read from its attributes.
 */

// The most cards a block shows (Features::MAX_CARDS on the server).
export const MAX_CARDS = 6;

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

/**
 * Whether a card has anything to draw: a text of any of its elements, or a
 * photo. The server leaves out a card that has none.
 *
 * @param {Object} card A card.
 * @return {boolean} True when it would be drawn.
 */
export function hasCardContent( card ) {
	return (
		!! card?.imageId ||
		has( card?.label ) ||
		has( card?.stat ) ||
		has( card?.title ) ||
		has( card?.text )
	);
}

/**
 * Whether the block has anything to draw: a text of its heading, or a card.
 * The server draws nothing for a block that has none, and the editor then
 * shows a drawing of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const { label, heading, description, cards } = attributes;

	return (
		has( heading?.text ) ||
		has( description ) ||
		( false !== label?.show && has( label?.text ) ) ||
		( cards ?? [] ).some( hasCardContent )
	);
}

/**
 * A card as the block keeps it, with every field it has.
 *
 * @param {Object} card What is known of the card.
 * @return {Object} The card.
 */
export function toCard( card = {} ) {
	return {
		// Whether the card has a photo: with one to come, its place is drawn.
		showImage: false,
		imageId: 0,
		imageAlt: '',
		focalX: 0.5,
		focalY: 0.5,
		icon: '',
		label: '',
		stat: '',
		title: '',
		text: '',
		tone: 'light',
		overlayColor: '',
		overlayStrength: 50,
		...card,
	};
}
