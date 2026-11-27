/**
 * Products pinned to the start of the row: they come first, in the order
 * chosen, and then come those of the source. They ignore the source and the
 * filters, but not whether a product can be shown at all.
 */
import apiFetch from '@wordpress/api-fetch';
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

import ProductPicker from '../../../editor/ProductPicker';

/**
 * The pinned products the shop would not show: not published, private or hidden
 * in the catalog (the public Store API does not list them), or out of stock when
 * the block hides those.
 *
 * @param {number[]} ids             Pinned product IDs.
 * @param {boolean}  hidesOutOfStock Whether the block hides out-of-stock products.
 * @return {number[]} IDs the row will skip.
 */
export function useSkippedPins( ids, hidesOutOfStock ) {
	const [ skipped, setSkipped ] = useState( [] );
	const key = ids.join( ',' );

	useEffect( () => {
		if ( ! ids.length ) {
			setSkipped( [] );

			return undefined;
		}

		let current = true;

		apiFetch( {
			path: `/wc/store/v1/products?include=${ key }&per_page=100`,
		} )
			.then( ( products ) => {
				if ( ! current ) {
					return;
				}

				const known = new Map(
					( Array.isArray( products ) ? products : [] ).map(
						( product ) => [ product.id, product ]
					)
				);

				setSkipped(
					ids.filter( ( id ) => {
						const product = known.get( id );

						return (
							! product ||
							( hidesOutOfStock && false === product.is_in_stock )
						);
					} )
				);
			} )
			.catch( () => current && setSkipped( [] ) );

		return () => {
			current = false;
		};
		// eslint-disable-next-line react-hooks/exhaustive-deps -- `key` stands for `ids`.
	}, [ key, hidesOutOfStock ] );

	return skipped;
}

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Sets block attributes.
 */
export default function PinnedFields( { attributes, setAttributes } ) {
	const skipped = useSkippedPins(
		attributes.pinnedProductIds,
		'hide' === attributes.outOfStock
	);

	return (
		<div className="wpdefcs-panel-field">
			<ProductPicker
				productIds={ attributes.pinnedProductIds }
				unavailableIds={ attributes.excludeProductIds }
				skippedIds={ skipped }
				skippedLabel={ __(
					'Not shown:',
					'definitivo-commerce-studio'
				) }
				label={ __(
					'Pin products to the start',
					'definitivo-commerce-studio'
				) }
				help={ __(
					'They come first, in this order, whatever the source and the filters say. They count in the number of products.',
					'definitivo-commerce-studio'
				) }
				onChange={ ( ids ) =>
					setAttributes( { pinnedProductIds: ids } )
				}
			/>
		</div>
	);
}
