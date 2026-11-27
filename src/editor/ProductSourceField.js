import { SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import ProductPicker from './ProductPicker';

/**
 * Whether a block takes its content from a product (ProductSource on the
 * server): it does when its source is a product it names or the product of
 * the page.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when it does.
 */
export function hasProductSource( attributes ) {
	return [ 'manual', 'page' ].includes( attributes?.productSource );
}

/**
 * Where a block of content takes what it shows from: what is written or
 * chosen in the block, a product the owner chooses, or the product of the
 * page. With a product to choose, the field to choose it comes under.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates them.
 * @param {string}                    props.label         What the field asks.
 * @param {string}                    props.noneLabel     The option of the content
 *                                                        of the block itself.
 * @param {string}                    props.productLabel  The option of a product
 *                                                        the owner chooses.
 * @param {string}                    props.pageLabel     The option of the product
 *                                                        of the page.
 * @return {Object} The fields.
 */
export default function ProductSourceField( {
	attributes,
	setAttributes,
	label,
	noneLabel,
	productLabel,
	pageLabel,
} ) {
	const source = hasProductSource( attributes )
		? attributes.productSource
		: 'none';

	return (
		<>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ label }
				value={ source }
				options={ [
					{ value: 'none', label: noneLabel },
					{ value: 'manual', label: productLabel },
					{ value: 'page', label: pageLabel },
				] }
				help={
					'page' === source
						? __(
								'For a block in the template of a product: it follows the product of the page that is open. The editor has no page product to show.',
								'definitivo-commerce-studio'
							)
						: undefined
				}
				onChange={ ( productSource ) =>
					setAttributes( { productSource } )
				}
			/>
			{ 'manual' === source && (
				<ProductPicker
					max={ 1 }
					productIds={
						attributes.productId ? [ attributes.productId ] : []
					}
					onChange={ ( ids ) =>
						setAttributes( { productId: ids[ 0 ] ?? 0 } )
					}
					label={ __(
						'Choose a product',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'Type to search the catalog.',
						'definitivo-commerce-studio'
					) }
				/>
			) }
		</>
	);
}
