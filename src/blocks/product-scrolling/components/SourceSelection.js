/**
 * Picker for the source that needs a selection (products, categories, tags).
 */
import { __ } from '@wordpress/i18n';

import ProductPicker from '../../../editor/ProductPicker';
import TermChecklist from '../../../editor/TermChecklist';
import ContextFields from './ContextFields';

export default function SourceSelection( {
	source,
	attributes,
	setAttributes,
	showPageHint = false,
} ) {
	switch ( source ) {
		case 'related':
		case 'upsell':
			return (
				<ContextFields
					attributes={ attributes }
					setAttributes={ setAttributes }
					showPageHint={ showPageHint }
				/>
			);

		case 'recent':
			return (
				<ContextFields
					withReference={ false }
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			);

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
					searchOnServer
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
					searchOnServer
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
