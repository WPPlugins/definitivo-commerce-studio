/**
 * The content of the Product Specs block: its heading, its options and its
 * specifications.
 */
import { hasProductSource } from '../../editor/ProductSourceField';

// The most options and specifications a block has (Specs on the server).
export const MAX_CHIPS = 12;
export const MAX_ROWS = 30;

/**
 * @param {Object} attributes Block attributes.
 * @return {string[]} The options, as the block keeps them.
 */
export function getChips( attributes ) {
	return Array.isArray( attributes.chips )
		? attributes.chips.filter( ( chip ) => 'string' === typeof chip )
		: [];
}

/**
 * @param {Object} attributes Block attributes.
 * @return {Object[]} The specifications written in the block: name and value.
 */
export function getRows( attributes ) {
	return Array.isArray( attributes.rows )
		? attributes.rows.map( ( row ) => ( {
				name: String( row?.name ?? '' ),
				value: String( row?.value ?? '' ),
			} ) )
		: [];
}

/**
 * @param {Object} attributes Block attributes.
 * @return {boolean} Whether the block has something to show: a title, a text,
 *                   an option, a specification, or a product to take them from.
 */
export function hasContent( attributes ) {
	const written = ( text ) => '' !== String( text ?? '' ).trim();

	return (
		hasProductSource( attributes ) ||
		written( attributes.heading?.text ) ||
		written( attributes.description ) ||
		( false !== attributes.label?.show &&
			written( attributes.label?.text ) ) ||
		getChips( attributes ).some( written ) ||
		getRows( attributes ).some(
			( row ) => written( row.name ) && written( row.value )
		)
	);
}
