import { Notice } from '@wordpress/components';

import { useHeroProduct } from '../store';

/**
 * What the server says about the product of the Hero besides what stops it from
 * showing (the Product panel says that): out of stock, hidden in the catalog,
 * no price, no photo. The merchant sees them in the editor, and visitors never.
 *
 * @param {Object} props
 * @param {number} props.productId The product of the Hero.
 * @param {string} props.source    Where the product comes from.
 * @param {string} props.criterion The criterion of the automatic choice.
 * @return {Object|null} The notices.
 */
export default function ProductNotices( { productId, source, criterion } ) {
	const product = useHeroProduct( productId, source, criterion );
	const notices = ( product?.shown ? product.notices : [] ) ?? [];

	if ( ! notices.length ) {
		return null;
	}

	return (
		<div className="wpdefcs-product-hero__notices">
			{ notices.map( ( notice ) => (
				<Notice
					key={ notice.message }
					status={ 'warning' === notice.level ? 'warning' : 'info' }
					isDismissible={ false }
					className="wpdefcs-product-hero__notice"
				>
					{ notice.message }
				</Notice>
			) ) }
		</div>
	);
}
