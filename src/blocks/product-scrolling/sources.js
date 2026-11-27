/**
 * Product sources offered by the Product Scrolling block. The ones in SOURCES
 * list products of the store and depend on neither the page nor the visitor;
 * the ones in CONTEXT_SOURCES (related products and upsells) follow the product
 * of the page. None of them reads the visitor's cart.
 */
import { __, _n, sprintf } from '@wordpress/i18n';
import {
	category,
	percent,
	pin,
	postDate,
	seen,
	arrowUp,
	link,
	starEmpty,
	starFilled,
	tag,
	trendingUp,
} from '@wordpress/icons';

export const SOURCES = [
	{
		value: 'latest',
		icon: postDate,
		label: __( 'Newest products', 'definitivo-commerce-studio' ),
		description: __(
			'The most recently published products.',
			'definitivo-commerce-studio'
		),
	},
	{
		value: 'manual',
		icon: pin,
		label: __( 'Hand-picked products', 'definitivo-commerce-studio' ),
		description: __(
			'Choose exactly which products appear, in your order.',
			'definitivo-commerce-studio'
		),
	},
	{
		value: 'category',
		icon: category,
		label: __( 'Categories', 'definitivo-commerce-studio' ),
		description: __(
			'Products from one or more categories.',
			'definitivo-commerce-studio'
		),
	},
	{
		value: 'tag',
		icon: tag,
		label: __( 'Tags', 'definitivo-commerce-studio' ),
		description: __(
			'Products with one or more tags.',
			'definitivo-commerce-studio'
		),
	},
	{
		value: 'featured',
		icon: starFilled,
		label: __( 'Featured products', 'definitivo-commerce-studio' ),
		description: __(
			'Products marked as featured in WooCommerce.',
			'definitivo-commerce-studio'
		),
	},
	{
		value: 'on-sale',
		icon: percent,
		label: __( 'Products on sale', 'definitivo-commerce-studio' ),
		description: __(
			'Products with an active sale price.',
			'definitivo-commerce-studio'
		),
	},
	{
		value: 'best-selling',
		icon: trendingUp,
		label: __( 'Best sellers', 'definitivo-commerce-studio' ),
		description: __(
			'The products that sold the most, most sold first.',
			'definitivo-commerce-studio'
		),
	},
	{
		value: 'top-rated',
		icon: starEmpty,
		label: __( 'Top rated products', 'definitivo-commerce-studio' ),
		description: __(
			'The products with the best customer ratings.',
			'definitivo-commerce-studio'
		),
	},
];

/**
 * Sources that depend on a reference product: the product of the page, or one
 * the block names. They are offered apart, as "Depend on the page".
 */
export const CONTEXT_SOURCES = [
	{
		value: 'related',
		icon: link,
		label: __( 'Related products', 'definitivo-commerce-studio' ),
		description: __(
			'On a product page, or with a product you choose.',
			'definitivo-commerce-studio'
		),
	},
	{
		value: 'upsell',
		icon: arrowUp,
		label: __( 'Upsells', 'definitivo-commerce-studio' ),
		description: __(
			'On a product page, or with a product you choose.',
			'definitivo-commerce-studio'
		),
	},
];

/**
 * Sources that depend on the visitor: each one sees the products they opened in
 * this browser. They are offered apart, as "Depend on the visitor".
 */
export const VISITOR_SOURCES = [
	{
		value: 'recent',
		icon: seen,
		label: __( 'Recently viewed', 'definitivo-commerce-studio' ),
		description: __(
			'The products the visitor opened in this browser.',
			'definitivo-commerce-studio'
		),
	},
];

/**
 * Sources that stand in when a related or upsell source has no products: the
 * ones that need no product or category chosen.
 */
export const FALLBACK_SOURCES = [
	'latest',
	'featured',
	'on-sale',
	'best-selling',
	'top-rated',
];

/**
 * @param {string} source Source.
 * @return {boolean} Whether the source depends on a reference product.
 */
export function isContextSource( source ) {
	return CONTEXT_SOURCES.some( ( { value } ) => value === source );
}

/**
 * @param {string} source Source.
 * @return {boolean} Whether the source depends on the visitor.
 */
export function isVisitorSource( source ) {
	return VISITOR_SOURCES.some( ( { value } ) => value === source );
}

/**
 * What a source card says in place of a count, for a source with none.
 */
export const SOURCE_NOTES = {
	recent: __(
		'Each visitor sees the products they opened in this browser.',
		'definitivo-commerce-studio'
	),
	related: __(
		'Calculated by WooCommerce from categories and tags',
		'definitivo-commerce-studio'
	),
};

/**
 * Sources whose counts the editor asks the server for, by name.
 */
export const EXTRA_COUNT_SOURCES = [ 'best-selling', 'top-rated', 'upsell' ];

/**
 * Sources that set their own order: the best sellers and the best rated.
 */
export const SOURCE_ORDER = { 'best-selling': 'sales', 'top-rated': 'rating' };

/**
 * Sources that need the user to pick products or terms.
 */
export const SOURCES_WITH_SELECTION = [ 'manual', 'category', 'tag' ];

/**
 * Attributes to set when switching source.
 *
 * Hand-picked products default to the order they were picked in; other
 * sources cannot use that order, so it falls back to publish date.
 *
 * @param {string} source     New source.
 * @param {Object} attributes Current block attributes.
 * @return {Object} Attributes for setAttributes().
 */
export function getSourceAttributes( source, attributes ) {
	if ( 'manual' === source ) {
		return { source, orderBy: 'manual' };
	}

	// The upsells keep the order the store set on the product.
	if ( 'upsell' === source ) {
		return { source, orderBy: 'manual' };
	}

	// What the visitor opened comes from the latest to the oldest, and the page
	// shows the newest products until the visitor's own are in.
	if ( 'recent' === source ) {
		return {
			source,
			orderBy: 'manual',
			fallbackMode: 'source',
			fallbackSource: 'latest',
		};
	}

	if ( SOURCE_ORDER[ source ] ) {
		return { source, orderBy: SOURCE_ORDER[ source ], order: 'desc' };
	}

	return {
		source,
		orderBy: 'manual' === attributes.orderBy ? 'date' : attributes.orderBy,
	};
}

/**
 * Whether a source has everything it needs to query products.
 *
 * @param {string} source     Source.
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when the source can be used.
 */
export function isSourceReady( source, attributes ) {
	switch ( source ) {
		case 'manual':
			return attributes.productIds.length > 0;
		case 'category':
			return attributes.categoryIds.length > 0;
		case 'tag':
			return attributes.tagIds.length > 0;
		default:
			return true;
	}
}

/**
 * Describe how much a source offers, from the store's counts.
 *
 * @param {string} source Source.
 * @param {number} count  Products, or categories and tags with products.
 * @return {string} Text for the source card.
 */
export function getSourceCountLabel( source, count ) {
	switch ( source ) {
		case 'category':
			return count
				? sprintf(
						/* translators: %d: number of categories. */
						_n(
							'%d category with products',
							'%d categories with products',
							count,
							'definitivo-commerce-studio'
						),
						count
					)
				: __(
						'No categories with products yet',
						'definitivo-commerce-studio'
					);
		case 'tag':
			return count
				? sprintf(
						/* translators: %d: number of tags. */
						_n(
							'%d tag in use',
							'%d tags in use',
							count,
							'definitivo-commerce-studio'
						),
						count
					)
				: __( 'No tags in use yet', 'definitivo-commerce-studio' );
		case 'featured':
			if ( ! count ) {
				return __(
					'No featured products yet',
					'definitivo-commerce-studio'
				);
			}
			break;
		case 'on-sale':
			if ( ! count ) {
				return __(
					'No products on sale yet',
					'definitivo-commerce-studio'
				);
			}
			break;
		case 'upsell':
			return count
				? sprintf(
						/* translators: %d: number of products. */
						_n(
							'%d product has upsells',
							'%d products have upsells',
							count,
							'definitivo-commerce-studio'
						),
						count
					)
				: __(
						'No product has upsells yet',
						'definitivo-commerce-studio'
					);
		case 'best-selling':
			return count
				? sprintf(
						/* translators: %d: number of products. */
						_n(
							'%d product with sales',
							'%d products with sales',
							count,
							'definitivo-commerce-studio'
						),
						count
					)
				: __( 'No sales yet', 'definitivo-commerce-studio' );
		case 'top-rated':
			return count
				? sprintf(
						/* translators: %d: number of products. */
						_n(
							'%d product with ratings',
							'%d products with ratings',
							count,
							'definitivo-commerce-studio'
						),
						count
					)
				: __( 'No ratings yet', 'definitivo-commerce-studio' );
	}

	return count
		? sprintf(
				/* translators: %d: number of products. */
				_n(
					'%d product',
					'%d products',
					count,
					'definitivo-commerce-studio'
				),
				count
			)
		: __( 'No products yet', 'definitivo-commerce-studio' );
}
