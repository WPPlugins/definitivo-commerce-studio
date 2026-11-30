/**
 * The content of the Product Highlights block: its heading, its highlights
 * and its figure.
 */
import { hasProductSource } from '../../editor/ProductSourceField';

// The most highlights a block has (Highlights on the server).
export const MAX_ITEMS = 6;

/**
 * @param {Object} attributes Block attributes.
 * @return {Object[]} The highlights written in the block: title and text.
 */
export function getItems( attributes ) {
	return Array.isArray( attributes.items )
		? attributes.items.map( ( item ) => ( {
				title: String( item?.title ?? '' ),
				text: String( item?.text ?? '' ),
			} ) )
		: [];
}

/**
 * @param {Object} attributes Block attributes.
 * @return {boolean} Whether the block has something to show: a title, a text,
 *                   a highlight, or a product to take them from.
 */
export function hasContent( attributes ) {
	const written = ( text ) => '' !== String( text ?? '' ).trim();

	return (
		hasProductSource( attributes ) ||
		written( attributes.heading?.text ) ||
		written( attributes.description ) ||
		( false !== attributes.label?.show &&
			written( attributes.label?.text ) ) ||
		getItems( attributes ).some(
			( item ) => written( item.title ) || written( item.text )
		)
	);
}
