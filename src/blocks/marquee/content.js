/**
 * The content of the Text Marquee block: its phrases.
 */
import { hasProductSource } from '../../editor/ProductSourceField';

// The most phrases a block has (Marquee::MAX_ITEMS on the server).
export const MAX_ITEMS = 12;

/**
 * @param {Object} attributes Block attributes.
 * @return {string[]} The phrases, as the block keeps them.
 */
export function getItems( attributes ) {
	return Array.isArray( attributes.items )
		? attributes.items.filter( ( item ) => 'string' === typeof item )
		: [];
}

/**
 * @param {Object} attributes Block attributes.
 * @return {boolean} Whether a phrase is written, or the block takes its phrases
 *                   from a product.
 */
export function hasContent( attributes ) {
	return (
		hasProductSource( attributes ) ||
		getItems( attributes ).some( ( item ) => '' !== item.trim() )
	);
}
