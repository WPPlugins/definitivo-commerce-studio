/**
 * Products to suggest in the quick start: the featured, the ones on sale and
 * the newest, as the Store API lists them (the same list the visitor's shop
 * reads, so nothing here needs more than a published product).
 */
import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';

const FIELDS = 'id,name,images';
const PER_LIST = 4;

export const SUGGESTIONS = [
	{ key: 'featured', query: 'featured=true' },
	{ key: 'onSale', query: 'on_sale=true' },
	{ key: 'newest', query: 'orderby=date&order=desc' },
];

// One request per list for the whole session of the editor: the store changes
// little while a post is edited.
const requests = new Map();

/**
 * @param {string} query The filter of the list.
 * @return {Promise<Object[]>} The products, none if the request fails.
 */
function load( query ) {
	if ( ! requests.has( query ) ) {
		requests.set(
			query,
			apiFetch( {
				path: `/wc/store/v1/products?${ query }&per_page=${ PER_LIST }&_fields=${ FIELDS }`,
			} ).catch( () => {
				// Let a later quick start try again.
				requests.delete( query );

				return [];
			} )
		);
	}

	return requests.get( query );
}

/**
 * Forget what was loaded (for the tests).
 */
export function clearSuggestions() {
	requests.clear();
}

/**
 * @return {{lists: Object<string, Object[]>|null}} The lists by key, or null
 * while they load.
 */
export default function useSuggestions() {
	const [ lists, setLists ] = useState( null );

	useEffect( () => {
		let isMounted = true;

		Promise.all( SUGGESTIONS.map( ( { query } ) => load( query ) ) ).then(
			( results ) => {
				if ( isMounted ) {
					setLists(
						Object.fromEntries(
							SUGGESTIONS.map( ( { key }, index ) => [
								key,
								results[ index ],
							] )
						)
					);
				}
			}
		);

		return () => {
			isMounted = false;
		};
	}, [] );

	return { lists };
}
