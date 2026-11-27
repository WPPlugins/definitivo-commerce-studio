/**
 * Filters of the Products panel: categories, tags, brands and attributes that
 * narrow the source. Between groups a product must match all (AND); inside a
 * group, any term is enough (OR).
 */
import { Notice } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { _n, __, sprintf } from '@wordpress/i18n';

import { getPluginSettings } from '../../../editor/plugin-settings';
import TermChecklist from '../../../editor/TermChecklist';
import useMatchCount from '../use-match-count';
import AttributeFilters from './AttributeFilters';

const EMPTY = {
	filterCategoryIds: [],
	filterTagIds: [],
	filterBrandIds: [],
	filterAttributes: [],
};

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Sets block attributes.
 * @param {boolean}                   props.counts        Whether the number of
 *                                                        matching products is known
 *                                                        (not for related products
 *                                                        and upsells, which follow a
 *                                                        product).
 */
export default function FilterFields( {
	attributes,
	setAttributes,
	counts = true,
} ) {
	const hasBrands = useSelect(
		( select ) => !! getPluginSettings( select ).hasBrands,
		[]
	);
	const total = useMatchCount( attributes, counts );
	const hasFilters =
		attributes.filterCategoryIds.length > 0 ||
		attributes.filterTagIds.length > 0 ||
		attributes.filterBrandIds.length > 0 ||
		attributes.filterAttributes.some(
			( filter ) => filter.termIds?.length > 0
		);

	return (
		<>
			<p className="wpdefcs-panel-help">
				{ __(
					'Filters narrow the source: a product must match every group, and any term of a group.',
					'definitivo-commerce-studio'
				) }
			</p>
			<div className="wpdefcs-panel-field">
				<TermChecklist
					searchOnServer
					taxonomy="product_cat"
					label={ __(
						'Only these categories',
						'definitivo-commerce-studio'
					) }
					termIds={ attributes.filterCategoryIds }
					onChange={ ( ids ) =>
						setAttributes( { filterCategoryIds: ids } )
					}
				/>
			</div>
			<div className="wpdefcs-panel-field">
				<TermChecklist
					searchOnServer
					taxonomy="product_tag"
					label={ __(
						'Only these tags',
						'definitivo-commerce-studio'
					) }
					termIds={ attributes.filterTagIds }
					onChange={ ( ids ) =>
						setAttributes( { filterTagIds: ids } )
					}
				/>
			</div>
			{ hasBrands && (
				<div className="wpdefcs-panel-field">
					<TermChecklist
						searchOnServer
						taxonomy="product_brand"
						label={ __(
							'Only these brands',
							'definitivo-commerce-studio'
						) }
						termIds={ attributes.filterBrandIds }
						onChange={ ( ids ) =>
							setAttributes( { filterBrandIds: ids } )
						}
					/>
				</div>
			) }
			<AttributeFilters
				value={ attributes.filterAttributes }
				onChange={ ( filters ) =>
					setAttributes( { filterAttributes: filters } )
				}
			/>
			{ null !== total && total > 0 && (
				<p className="wpdefcs-panel-help">
					{ sprintf(
						/* translators: %d: number of products that match. */
						_n(
							'%d product matches.',
							'%d products match.',
							total,
							'definitivo-commerce-studio'
						),
						total
					) }
				</p>
			) }
			{ 0 === total && (
				// The button goes in "actions", not among the children: a Notice reads
				// its children aloud by rendering them to a string, which breaks
				// when one of them is a component with hooks that goes away.
				<Notice
					status="warning"
					isDismissible={ false }
					actions={
						hasFilters
							? [
									{
										label: __(
											'Clear the filters',
											'definitivo-commerce-studio'
										),
										variant: 'link',
										onClick: () => setAttributes( EMPTY ),
									},
								]
							: []
					}
				>
					{ __(
						'No product matches these criteria. Visitors see nothing.',
						'definitivo-commerce-studio'
					) }
				</Notice>
			) }
		</>
	);
}
