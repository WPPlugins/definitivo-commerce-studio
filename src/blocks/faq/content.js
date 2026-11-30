/**
 * What the FAQ block has to show, read from its attributes.
 */
import { hasProductSource } from '../../editor/ProductSourceField';

// The most questions and the most facts a block shows (Faq::MAX_ITEMS and
// MAX_FACTS on the server).
export const MAX_ITEMS = 20;
export const MAX_FACTS = 4;

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

/**
 * Whether a question is drawn: the server leaves out a question with no
 * answer, and an answer with no question.
 *
 * @param {Object} item A question.
 * @return {boolean} True when it has both.
 */
export function isShown( item ) {
	return has( item?.question ) && has( item?.answer );
}

/**
 * A new question, with nothing written.
 *
 * @return {Object} The question.
 */
export function toItem() {
	return { question: '', answer: '', open: false };
}

/**
 * Whether the block has anything to draw: a text of its heading, a photo, a
 * question with its answer or a fact. The server draws nothing for a block
 * that has none, and the editor then shows a drawing of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const { label, heading, description, imageId, items, strip } = attributes;

	return (
		hasProductSource( attributes ) ||
		has( heading?.text ) ||
		has( description ) ||
		imageId > 0 ||
		( false !== label?.show && has( label?.text ) ) ||
		( items ?? [] ).some( isShown ) ||
		( false !== strip?.show &&
			( strip?.items ?? [] ).some(
				( fact ) => has( fact?.title ) || has( fact?.text )
			) )
	);
}
