/**
 * What the editor's route says about a related or upsell source: the product
 * the preview reads, how many products it gives, and an example product.
 */
import apiFetch from '@wordpress/api-fetch';
import { useSelect } from '@wordpress/data';
import { useEffect, useState } from '@wordpress/element';

import { isProductTemplate } from './context';

// Asked once for each source and product, while the editor is open.
const requests = new Map();

/**
 * @param {string} source    "related" or "upsell".
 * @param {number} productId Product the preview reads; 0 for none.
 * @return {Object|null} The route's answer, or null while it loads or when it
 * is not available.
 */
export function useContextInfo( source, productId ) {
	const [ info, setInfo ] = useState( null );
	const isContext = 'related' === source || 'upsell' === source;
	const key = `${ source }:${ productId }`;

	useEffect( () => {
		let isMounted = true;

		if ( ! isContext ) {
			setInfo( null );
			return undefined;
		}

		if ( ! requests.has( key ) ) {
			requests.set(
				key,
				apiFetch( {
					path: `/wpdefcs/v1/context-preview?source=${ source }&product=${ productId }`,
				} ).catch( () => {
					requests.delete( key );
					return null;
				} )
			);
		}

		requests.get( key ).then( ( result ) => {
			if ( isMounted ) {
				setInfo( result );
			}
		} );

		return () => {
			isMounted = false;
		};
	}, [ key, isContext, source, productId ] );

	return info;
}

/**
 * @return {boolean} Whether the product page template is being edited.
 */
export function useIsProductTemplate() {
	return useSelect( ( select ) => {
		// The store is not there outside the post and site editors.
		const editor = select( 'core/editor' );

		return isProductTemplate(
			editor?.getCurrentPostType?.(),
			editor?.getCurrentPostId?.()
		);
	}, [] );
}
