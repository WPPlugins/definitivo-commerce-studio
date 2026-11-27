/**
 * Store counts per product source, for the quick start.
 */
import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';

// Shared by every block in the editor: the store changes rarely while
// editing. One request per list of extra sources ("" for the grid's own).
const requests = new Map();

/**
 * @param {string[]} sources Extra sources to count besides the grid's own,
 *                           such as "best-selling". None by default.
 * @return {Object|null} Counts by source, or null while loading or when the
 * counts are not available.
 */
export default function useSourceCounts( sources = [] ) {
	const [ counts, setCounts ] = useState( null );
	const key = sources.join( ',' );

	useEffect( () => {
		let isMounted = true;

		if ( ! requests.has( key ) ) {
			const path = key
				? `/wpdefcs/v1/source-counts?sources=${ encodeURIComponent(
						key
					) }`
				: '/wpdefcs/v1/source-counts';

			requests.set(
				key,
				apiFetch( { path } ).catch( () => {
					// Let a later quick start try again.
					requests.delete( key );
					return null;
				} )
			);
		}

		requests.get( key ).then( ( result ) => {
			if ( isMounted ) {
				setCounts( result );
			}
		} );

		return () => {
			isMounted = false;
		};
	}, [ key ] );

	return counts;
}
