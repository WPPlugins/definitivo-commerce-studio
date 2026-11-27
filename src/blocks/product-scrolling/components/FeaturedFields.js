/**
 * Which product the large card of the featured layout shows: the first of the
 * list, or one the block chose. Tells when the chosen one cannot be shown.
 */
import apiFetch from '@wordpress/api-fetch';
import { Notice, SelectControl } from '@wordpress/components';
import { useEffect, useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

import ProductSelect from './ProductSelect';

/**
 * What the shop says about a product: "ok", "hidden" (not published, private
 * or hidden in the catalog: the public Store API does not know it) or
 * "out-of-stock". Nothing is known until it answers.
 *
 * @param {number} productId Product, or 0 for none.
 * @return {string} "unknown", "ok", "hidden" or "out-of-stock".
 */
export function useProductStatus( productId ) {
	const [ status, setStatus ] = useState( 'unknown' );

	useEffect( () => {
		if ( ! productId ) {
			setStatus( 'unknown' );

			return undefined;
		}

		let current = true;

		apiFetch( { path: `/wc/store/v1/products/${ productId }` } )
			.then( ( product ) => {
				if ( current ) {
					setStatus(
						false === product?.is_in_stock ? 'out-of-stock' : 'ok'
					);
				}
			} )
			.catch( () => {
				if ( current ) {
					setStatus( 'hidden' );
				}
			} );

		return () => {
			current = false;
		};
	}, [ productId ] );

	return status;
}

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Sets block attributes.
 */
export default function FeaturedFields( { attributes, setAttributes } ) {
	const { featuredMode, featuredProductId, outOfStock } = attributes;
	const isChosen = 'choose' === featuredMode;
	const status = useProductStatus( isChosen ? featuredProductId : 0 );
	const cannotShow =
		'hidden' === status ||
		( 'out-of-stock' === status && 'hide' === outOfStock );

	return (
		<>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Featured product', 'definitivo-commerce-studio' ) }
				value={ featuredMode }
				options={ [
					{
						value: 'first',
						label: __(
							'First of the list',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'choose',
						label: __(
							'Choose a product',
							'definitivo-commerce-studio'
						),
					},
				] }
				help={ __(
					'The large card. It leaves the row, so no product shows twice.',
					'definitivo-commerce-studio'
				) }
				onChange={ ( value ) =>
					setAttributes( { featuredMode: value } )
				}
			/>
			{ isChosen && (
				<div className="wpdefcs-panel-field">
					<ProductSelect
						label={ __( 'Product', 'definitivo-commerce-studio' ) }
						selectedId={ featuredProductId }
						onChange={ ( id ) =>
							setAttributes( { featuredProductId: id } )
						}
					/>
				</div>
			) }
			{ isChosen && cannotShow && (
				<Notice status="warning" isDismissible={ false }>
					{ __(
						'This product cannot be shown (it is not published, is hidden in the catalog or is out of stock). The first product of the list is shown instead.',
						'definitivo-commerce-studio'
					) }
				</Notice>
			) }
		</>
	);
}
