/**
 * How many products the criteria of a block match, before its limit of
 * products: the number the site has, which the editor shows.
 */
import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';

// The attributes the count depends on, and nothing else, so a change of color
// does not ask the store again.
const KEYS = [
	'source',
	'productIds',
	'categoryIds',
	'tagIds',
	'outOfStock',
	'excludeProductIds',
	'excludeCategoryIds',
	'filterCategoryIds',
	'filterTagIds',
	'filterBrandIds',
	'filterAttributes',
];

const DELAY = 400;

/**
 * @param {Object}  attributes Block attributes.
 * @param {boolean} enabled    Whether to ask at all.
 * @return {number|null} Products that match, or null while it is not known.
 */
export default function useMatchCount( attributes, enabled = true ) {
	const [ total, setTotal ] = useState( null );
	const query = JSON.stringify(
		Object.fromEntries( KEYS.map( ( key ) => [ key, attributes[ key ] ] ) )
	);

	useEffect( () => {
		if ( ! enabled ) {
			setTotal( null );

			return undefined;
		}

		let current = true;
		const timer = setTimeout( () => {
			apiFetch( {
				path: `/wpdefcs/v1/match-count?attributes=${ encodeURIComponent(
					query
				) }`,
			} )
				.then( ( result ) => {
					if ( current ) {
						setTotal( Number( result?.total ) );
					}
				} )
				.catch( () => {
					if ( current ) {
						setTotal( null );
					}
				} );
		}, DELAY );

		return () => {
			current = false;
			clearTimeout( timer );
		};
	}, [ query, enabled ] );

	return total;
}
