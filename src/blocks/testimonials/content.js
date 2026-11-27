/**
 * What the Testimonials block has to show, read from its attributes.
 */
import { hasProductSource } from '../../editor/ProductSourceField';

// The most cards and the most facts a block shows (Testimonials::MAX_CARDS
// and MAX_FACTS on the server).
export const MAX_CARDS = 12;
export const MAX_FACTS = 4;

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

/**
 * Whether a card has anything to draw: the server leaves out a card with no
 * quote.
 *
 * @param {Object} card A card.
 * @return {boolean} True when it would be drawn.
 */
export function hasCardContent( card ) {
	return has( card?.text );
}

/**
 * Whether the block has anything to draw: a text of its heading, the average
 * rating, a photo, a card with a quote or a fact of the strip. The server
 * draws nothing for a block that has none, and the editor then shows a drawing
 * of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const { label, heading, description, summary, imageId, cards, strip } =
		attributes;

	// With a product as the source of the testimonials, the server says what
	// there is to show, or what is missing.
	return (
		hasProductSource( attributes ) ||
		!! imageId ||
		has( heading?.text ) ||
		has( description ) ||
		( false !== label?.show && has( label?.text ) ) ||
		( false !== summary?.show &&
			( has( summary?.score ) ||
				has( summary?.text ) ||
				Number( summary?.stars ) > 0 ) ) ||
		( cards ?? [] ).some( hasCardContent ) ||
		( false !== strip?.show &&
			( strip?.items ?? [] ).some(
				( item ) => has( item?.title ) || has( item?.text )
			) )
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
		imageId: 0,
		name: '',
		verified: false,
		rating: 5,
		text: '',
		...card,
	};
}
