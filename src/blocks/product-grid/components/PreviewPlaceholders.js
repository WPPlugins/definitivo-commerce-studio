/**
 * Loading and empty states for the server-rendered preview: the grid's
 * skeleton, and the shared markers (src/editor/PreviewPlaceholders.js) with
 * the grid's skeleton, icon and title.
 */
import { __ } from '@wordpress/i18n';

import {
	EmptyPreview,
	LoadingPreview,
} from '../../../editor/PreviewPlaceholders';
import { toCssSize } from '../../../editor/sizes';
import productGridIcon from '../icon';

// Size attributes and the CSS variable each one sets, as on the server.
const SIZE_VARIABLES = {
	gap: '--wpdefcs-gap',
	rowGap: '--wpdefcs-row-gap',
	radius: '--wpdefcs-radius',
	titleSize: '--wpdefcs-title-size',
};

/**
 * Same wrapper classes and columns as the server render, so the skeleton
 * occupies the space the products will take.
 *
 * @param {Object} attributes Block attributes.
 * @return {Object} Props for the grid wrapper.
 */
function getGridProps( attributes ) {
	return {
		className: [
			'wpdefcs-product-grid',
			`wpdefcs-product-grid--ratio-${ attributes.imageRatio.replace(
				':',
				'-'
			) }`,
			`wpdefcs-product-grid--card-${ attributes.cardStyle }`,
			`wpdefcs-product-grid--layout-${ attributes.cardLayout }`,
			attributes.featuredFirst && 'wpdefcs-product-grid--featured-first',
			`wpdefcs-product-grid--align-${ attributes.contentAlign }`,
		]
			.filter( Boolean )
			.join( ' ' ),
		style: {
			...Object.fromEntries(
				Object.entries( SIZE_VARIABLES )
					.filter( ( [ name ] ) => attributes[ name ] )
					.map( ( [ name, variable ] ) => [
						variable,
						toCssSize( attributes[ name ] ),
					] )
			),
			'--wpdefcs-columns-desktop': attributes.columnsDesktop,
			'--wpdefcs-columns-tablet': attributes.columnsTablet,
			'--wpdefcs-columns-mobile': attributes.columnsMobile,
		},
	};
}

export function GridSkeleton( { attributes } ) {
	const expected =
		'manual' === attributes.source
			? attributes.productIds.length
			: attributes.limit;
	const count = Math.max(
		1,
		Math.min(
			expected || attributes.columnsDesktop,
			attributes.columnsDesktop * 2
		)
	);

	return (
		<div { ...getGridProps( attributes ) } aria-hidden="true">
			<ul className="wpdefcs-product-grid__items">
				{ Array.from( { length: count } ).map( ( _, index ) => (
					<li className="wpdefcs-product-grid__item" key={ index }>
						<div className="wpdefcs-product-grid__card wpdefcs-skeleton">
							<div className="wpdefcs-product-grid__media" />
							<div className="wpdefcs-product-grid__content">
								<span className="wpdefcs-skeleton__line" />
								<span className="wpdefcs-skeleton__line wpdefcs-skeleton__line--short" />
							</div>
						</div>
					</li>
				) ) }
			</ul>
		</div>
	);
}

/**
 * Keeps the previous render on screen while a new one loads; shows the
 * skeleton on the first load.
 *
 * @param {Object}  props
 * @param {Object}  props.attributes Block attributes.
 * @param {Element} props.children   Previous render, when there is one.
 */
export function GridLoadingPreview( { attributes, children } ) {
	return (
		<LoadingPreview fallback={ <GridSkeleton attributes={ attributes } /> }>
			{ children }
		</LoadingPreview>
	);
}

export function GridEmptyPreview() {
	return (
		<EmptyPreview
			icon={ productGridIcon }
			label={ __( 'Product Grid', 'definitivo-commerce-studio' ) }
		/>
	);
}
