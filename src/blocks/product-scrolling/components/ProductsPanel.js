/**
 * "Products" inspector panel: everything that decides which products appear.
 */
import {
	PanelBody,
	RangeControl,
	SelectControl,
	TextControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import ProductPicker from '../../../editor/ProductPicker';
import TermChecklist from '../../../editor/TermChecklist';
import {
	CONTEXT_SOURCES,
	getSourceAttributes,
	SOURCE_ORDER,
	SOURCES,
	VISITOR_SOURCES,
} from '../sources';
import ContextNotice from './ContextNotice';
import FeaturedFields from './FeaturedFields';
import FilterFields from './FilterFields';
import PinnedFields from './PinnedFields';
import SourceSelection from './SourceSelection';

const DIRECTION_LABELS = {
	date: {
		desc: __( 'Newest first', 'definitivo-commerce-studio' ),
		asc: __( 'Oldest first', 'definitivo-commerce-studio' ),
	},
	title: {
		asc: __( 'A to Z', 'definitivo-commerce-studio' ),
		desc: __( 'Z to A', 'definitivo-commerce-studio' ),
	},
	price: {
		asc: __( 'Lowest price first', 'definitivo-commerce-studio' ),
		desc: __( 'Highest price first', 'definitivo-commerce-studio' ),
	},
	sales: {
		desc: __( 'Most sold first', 'definitivo-commerce-studio' ),
		asc: __( 'Least sold first', 'definitivo-commerce-studio' ),
	},
	rating: {
		desc: __( 'Best rated first', 'definitivo-commerce-studio' ),
		asc: __( 'Worst rated first', 'definitivo-commerce-studio' ),
	},
};

export default function ProductsPanel( {
	attributes,
	setAttributes,
	maxProducts,
	situation = null,
} ) {
	const {
		source,
		orderBy,
		order,
		limit,
		carouselLabel,
		excludeProductIds,
		excludeCategoryIds,
		outOfStock,
	} = attributes;

	// The best sellers and the best rated set their own order, and the products
	// a visitor opened come from the latest to the oldest.
	const isRecent = 'recent' === source;
	const hasOwnOrder = !! SOURCE_ORDER[ source ] || isRecent;

	const orderByOptions = [
		{
			value: 'date',
			label: __( 'Publish date', 'definitivo-commerce-studio' ),
		},
		{
			value: 'title',
			label: __( 'Name', 'definitivo-commerce-studio' ),
		},
		{
			value: 'price',
			label: __( 'Price', 'definitivo-commerce-studio' ),
		},
		{
			value: 'sales',
			label: __( 'Sales', 'definitivo-commerce-studio' ),
		},
		{
			value: 'rating',
			label: __( 'Rating', 'definitivo-commerce-studio' ),
		},
		{
			value: 'random',
			label: __( 'Random', 'definitivo-commerce-studio' ),
		},
	];

	if ( 'manual' === source ) {
		orderByOptions.unshift( {
			value: 'manual',
			label: __( 'Order picked', 'definitivo-commerce-studio' ),
		} );
	}

	if ( 'upsell' === source ) {
		orderByOptions.unshift( {
			value: 'manual',
			label: __(
				'Order set in the product',
				'definitivo-commerce-studio'
			),
		} );
	}

	return (
		<PanelBody
			title={ __( 'Products', 'definitivo-commerce-studio' ) }
			initialOpen={ false }
		>
			<p className="wpdefcs-panel-help">
				{ __(
					'Choose which products appear. Layouts never change these settings.',
					'definitivo-commerce-studio'
				) }
			</p>

			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				label={ __( 'Source', 'definitivo-commerce-studio' ) }
				value={ source }
				options={ [
					...SOURCES,
					...CONTEXT_SOURCES,
					...VISITOR_SOURCES,
				].map( ( { value, label } ) => ( { value, label } ) ) }
				onChange={ ( value ) =>
					setAttributes( getSourceAttributes( value, attributes ) )
				}
			/>

			<ContextNotice
				situation={ situation }
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>

			<div className="wpdefcs-panel-field">
				<SourceSelection
					source={ source }
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			</div>

			{ hasOwnOrder && (
				<p className="wpdefcs-panel-help">
					{ isRecent &&
						__(
							'Ordered from the product the visitor opened last.',
							'definitivo-commerce-studio'
						) }
					{ 'best-selling' === source &&
						__(
							'Ordered by sales, the most sold first.',
							'definitivo-commerce-studio'
						) }
					{ 'top-rated' === source &&
						__(
							'Ordered by rating, the best rated first.',
							'definitivo-commerce-studio'
						) }
				</p>
			) }

			{ ! hasOwnOrder && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					label={ __( 'Order by', 'definitivo-commerce-studio' ) }
					value={ orderBy }
					options={ orderByOptions }
					onChange={ ( value ) =>
						setAttributes( { orderBy: value } )
					}
				/>
			) }

			{ ! hasOwnOrder && 'random' === orderBy && (
				<p className="wpdefcs-panel-help">
					{ __(
						'The products are drawn from the whole source. With page caching, the order changes when the cache is renewed.',
						'definitivo-commerce-studio'
					) }
				</p>
			) }

			{ ! hasOwnOrder && 'manual' !== orderBy && 'random' !== orderBy && (
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					label={ __( 'Direction', 'definitivo-commerce-studio' ) }
					value={ order }
					options={ [ 'desc', 'asc' ].map( ( value ) => ( {
						value,
						label: DIRECTION_LABELS[ orderBy ][ value ],
					} ) ) }
					onChange={ ( value ) => setAttributes( { order: value } ) }
				/>
			) }

			{ 'manual' !== source && (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					className="wpdefcs-panel-field"
					label={ __(
						'Number of products',
						'definitivo-commerce-studio'
					) }
					value={ Math.min( limit, maxProducts ) }
					min={ 1 }
					max={ maxProducts }
					onChange={ ( value ) =>
						setAttributes( { limit: value || 1 } )
					}
				/>
			) }

			{ 'manual' !== source && (
				<PinnedFields
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			) }

			{ 'manual' !== source && (
				<FilterFields
					attributes={ attributes }
					setAttributes={ setAttributes }
					counts={
						! CONTEXT_SOURCES.some(
							( item ) => item.value === source
						)
					}
				/>
			) }

			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Out-of-stock products',
					'definitivo-commerce-studio'
				) }
				value={ outOfStock }
				options={ [
					{
						value: 'store',
						label: __(
							'Follow the store setting',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'last',
						label: __(
							'Show them last',
							'definitivo-commerce-studio'
						),
					},
					{
						value: 'hide',
						label: __( 'Hide them', 'definitivo-commerce-studio' ),
					},
				] }
				help={ __(
					'A store that hides out-of-stock products always hides them.',
					'definitivo-commerce-studio'
				) }
				onChange={ ( value ) => setAttributes( { outOfStock: value } ) }
			/>

			{ 'manual' !== source && (
				<>
					<div className="wpdefcs-panel-field">
						<ProductPicker
							productIds={ excludeProductIds }
							unavailableIds={ attributes.pinnedProductIds }
							label={ __(
								'Leave out products',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'Type to search the catalog. These products never appear in the row.',
								'definitivo-commerce-studio'
							) }
							onChange={ ( ids ) =>
								setAttributes( { excludeProductIds: ids } )
							}
						/>
					</div>
					<div className="wpdefcs-panel-field">
						<TermChecklist
							searchOnServer
							taxonomy="product_cat"
							label={ __(
								'Leave out categories',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'Products in these categories, and in their subcategories, never appear in the row.',
								'definitivo-commerce-studio'
							) }
							termIds={ excludeCategoryIds }
							onChange={ ( ids ) =>
								setAttributes( { excludeCategoryIds: ids } )
							}
						/>
					</div>
				</>
			) }

			{ 'featured' === attributes.arrangement && (
				<FeaturedFields
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			) }

			<TextControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Carousel label', 'definitivo-commerce-studio' ) }
				help={ __(
					'Read out by screen readers. Leave empty to use the title, or “Products”.',
					'definitivo-commerce-studio'
				) }
				value={ carouselLabel }
				onChange={ ( value ) =>
					setAttributes( { carouselLabel: value } )
				}
			/>
		</PanelBody>
	);
}
