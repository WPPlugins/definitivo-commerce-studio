/**
 * "Shopper controls" inspector panel: sorting, category tabs and "Load more"
 * that visitors can use on the site.
 */
import { PanelBody, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import TermChecklist from '../../../editor/TermChecklist';

export default function ShopperControlsPanel( { attributes, setAttributes } ) {
	const {
		source,
		showSortControl,
		showCategoryTabs,
		tabCategories,
		tabCategoryIds,
		showLoadMore,
	} = attributes;
	const isAllCategories = 'all' === tabCategories;
	const isHandPicked = 'manual' === source;

	return (
		<PanelBody
			title={ __( 'Shopper controls', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<p className="wpdefcs-panel-help">
				{ __(
					'Let visitors sort, filter and load more products on the site. Layouts never change these settings.',
					'definitivo-commerce-studio'
				) }
			</p>

			<ToggleControl
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Sort menu', 'definitivo-commerce-studio' ) }
				help={ __(
					'Shoppers can reorder the products by date, price or name.',
					'definitivo-commerce-studio'
				) }
				checked={ showSortControl }
				onChange={ ( value ) =>
					setAttributes( { showSortControl: value } )
				}
			/>

			<ToggleControl
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Category tabs', 'definitivo-commerce-studio' ) }
				help={ __(
					'Each category becomes a tab that narrows the products from the source. “All” shows them all.',
					'definitivo-commerce-studio'
				) }
				checked={ showCategoryTabs }
				onChange={ ( value ) =>
					setAttributes( { showCategoryTabs: value } )
				}
			/>

			{ showCategoryTabs && (
				<div className="wpdefcs-panel-field">
					<TermChecklist
						taxonomy="product_cat"
						label={ __(
							'Tab categories',
							'definitivo-commerce-studio'
						) }
						help={
							isAllCategories
								? __(
										'Every category is a tab by default, including ones added later. Uncheck categories to choose. A category gets a tab only if the products of the source are in it; with a single category, the tabs are hidden.',
										'definitivo-commerce-studio'
									)
								: __(
										'Tabs follow the order you check them. A category gets a tab only if the products of the source are in it; with a single category, the tabs are hidden.',
										'definitivo-commerce-studio'
									)
						}
						termIds={ tabCategoryIds }
						isAllSelected={ isAllCategories }
						onChange={ ( ids, isAll ) =>
							setAttributes(
								isAll
									? {
											tabCategories: 'all',
											tabCategoryIds: [],
										}
									: {
											tabCategories: 'custom',
											tabCategoryIds: ids,
										}
							)
						}
					/>
					{ ! isAllCategories && tabCategoryIds.length === 0 && (
						<p className="wpdefcs-panel-help wpdefcs-panel-help--warning">
							{ __(
								'Choose at least one category to show the tabs.',
								'definitivo-commerce-studio'
							) }
						</p>
					) }
				</div>
			) }

			<ToggleControl
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Load more button', 'definitivo-commerce-studio' ) }
				help={
					isHandPicked
						? __(
								'Not available for hand-picked products.',
								'definitivo-commerce-studio'
							)
						: __(
								'Shoppers can load the next products below the grid, as many at a time as “Number of products”.',
								'definitivo-commerce-studio'
							)
				}
				checked={ showLoadMore && ! isHandPicked }
				disabled={ isHandPicked }
				onChange={ ( value ) =>
					setAttributes( { showLoadMore: value } )
				}
			/>
		</PanelBody>
	);
}
