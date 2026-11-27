/**
 * Picker for the source that needs a selection (products, categories, tags).
 */
import { __ } from '@wordpress/i18n';

import ProductPicker from '../../../editor/ProductPicker';
import TermChecklist from '../../../editor/TermChecklist';

export default function SourceSelection( {
	source,
	attributes,
	setAttributes,
} ) {
	switch ( source ) {
		case 'manual':
			return (
				<ProductPicker
					productIds={ attributes.productIds }
					onChange={ ( productIds ) =>
						setAttributes( { productIds } )
					}
				/>
			);

		case 'category':
			return (
				<TermChecklist
					taxonomy="product_cat"
					label={ __( 'Categories', 'definitivo-commerce-studio' ) }
					termIds={ attributes.categoryIds }
					onChange={ ( categoryIds ) =>
						setAttributes( { categoryIds } )
					}
				/>
			);

		case 'tag':
			return (
				<TermChecklist
					taxonomy="product_tag"
					label={ __( 'Tags', 'definitivo-commerce-studio' ) }
					termIds={ attributes.tagIds }
					onChange={ ( tagIds ) => setAttributes( { tagIds } ) }
				/>
			);

		default:
			return null;
	}
}
