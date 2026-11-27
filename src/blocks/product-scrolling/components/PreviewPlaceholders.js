/**
 * Loading and empty states for the server-rendered preview: the block's
 * skeleton, and the shared markers (src/editor/PreviewPlaceholders.js) with
 * the block's skeleton, icon and title.
 */
import { __ } from '@wordpress/i18n';

import {
	EmptyPreview,
	LoadingPreview,
} from '../../../editor/PreviewPlaceholders';
import productScrollingIcon from '../icon';

/**
 * A row of empty cards, in the space the products will take.
 *
 * @param {Object} props
 * @param {Object} props.attributes Block attributes.
 */
export function ScrollingSkeleton( { attributes } ) {
	const count = Math.min( attributes.visibleDesktop + 1, 7 );

	return (
		<div
			className={ [
				'wpdefcs-product-scrolling',
				`wpdefcs-product-scrolling--ratio-${ attributes.imageRatio.replace(
					':',
					'-'
				) }`,
				`wpdefcs-product-scrolling--card-${ attributes.cardStyle }`,
				`wpdefcs-product-scrolling--layout-${ attributes.cardLayout }`,
			].join( ' ' ) }
			style={ {
				'--wpdefcs-visible-desktop': attributes.visibleDesktop,
				'--wpdefcs-visible-tablet': attributes.visibleTablet,
				'--wpdefcs-visible-mobile': attributes.visibleMobile,
			} }
			aria-hidden="true"
		>
			<div className="wpdefcs-product-scrolling__viewport">
				<div className="wpdefcs-product-scrolling__track">
					{ Array.from( { length: count } ).map( ( _, index ) => (
						<div
							className="wpdefcs-product-scrolling__item"
							key={ index }
						>
							<div className="wpdefcs-product-scrolling__card wpdefcs-scrolling-skeleton">
								<div className="wpdefcs-product-scrolling__media" />
								<div className="wpdefcs-product-scrolling__content">
									<span className="wpdefcs-scrolling-skeleton__line" />
									<span className="wpdefcs-scrolling-skeleton__line wpdefcs-scrolling-skeleton__line--short" />
								</div>
							</div>
						</div>
					) ) }
				</div>
			</div>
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
export function ScrollingLoadingPreview( { attributes, children } ) {
	return (
		<LoadingPreview
			fallback={ <ScrollingSkeleton attributes={ attributes } /> }
		>
			{ children }
		</LoadingPreview>
	);
}

export function ScrollingEmptyPreview() {
	return (
		<EmptyPreview
			icon={ productScrollingIcon }
			label={ __( 'Product Carousel', 'definitivo-commerce-studio' ) }
		/>
	);
}
