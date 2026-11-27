/**
 * Product sources offered by the Product Grid.
 */
import { __, _n, sprintf } from '@wordpress/i18n';
import {
	category,
	percent,
	pin,
	postDate,
	starFilled,
	tag,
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
];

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
