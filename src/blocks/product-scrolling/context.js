/**
 * What the editor tells about a related or upsell source: which situation the
 * block is in, from the reference product and what it offers.
 */
import { __, sprintf } from '@wordpress/i18n';

import { isContextSource } from './sources';

/**
 * Whether what is edited is the product page template, which shows the page's
 * own product.
 *
 * @param {string|undefined} postType Type of what is edited, such as "wp_template".
 * @param {string|number}    postId   Its ID; a template's is "theme//slug".
 * @return {boolean} True for the single product template.
 */
export function isProductTemplate( postType, postId ) {
	return (
		'wp_template' === postType &&
		/(^|\/\/)single-product($|-)/.test( String( postId ) )
	);
}

/**
 * The situations of section 7 of the product plan, for a context source.
 *
 * @param {Object}      args
 * @param {Object}      args.attributes        Block attributes.
 * @param {boolean}     args.isProductTemplate Whether the product template is edited.
 * @param {Object|null} args.info              The editor route's answer for the
 *                                             product the preview reads, or null
 *                                             while it loads.
 * @return {Object|null} Null when the source does not depend on a product, or
 * when nothing needs saying. Otherwise "kind" is:
 * - "choose-product": a chosen reference with no product chosen yet;
 * - "missing-product": the chosen product is gone or not published;
 * - "no-products": the reference has no products for this source;
 * - "not-product-page": automatic reference outside the product template;
 * - "template": automatic reference in the product template (only the preview
 *   label is shown).
 */
export function getContextSituation( {
	attributes,
	isProductTemplate: isTemplate,
	info,
} ) {
	const { source, referenceMode, referenceProductId, previewProductId } =
		attributes;

	if ( ! isContextSource( source ) ) {
		return null;
	}

	const product = info?.product ?? null;
	const isLoaded = null !== info;

	if ( 'chosen' === referenceMode ) {
		if ( ! referenceProductId ) {
			return { kind: 'choose-product', source };
		}

		if ( isLoaded && ! product ) {
			return { kind: 'missing-product', source };
		}

		return product && 0 === product.count
			? { kind: 'no-products', source, product }
			: null;
	}

	// Automatic: the page's product, which the editor knows only in the
	// product template; elsewhere the preview uses an example.
	const example = previewProductId && product ? product : null;

	if ( isTemplate ) {
		return example && 0 === example.count
			? { kind: 'no-products', source, product: example, example }
			: { kind: 'template', source, example };
	}

	return { kind: 'not-product-page', source, example };
}

/**
 * The words of a situation's warning, or null when it has none.
 *
 * @param {Object|null} situation     From getContextSituation().
 * @param {string}      fallbackLabel Name of the stand-in source, when the block has one.
 * @return {string|null} The warning.
 */
export function getSituationMessage( situation, fallbackLabel = '' ) {
	if ( ! situation ) {
		return null;
	}

	const { kind, source, product } = situation;

	switch ( kind ) {
		case 'choose-product':
			return __(
				'Choose the product this carousel is about. On the site it stays hidden until you do.',
				'definitivo-commerce-studio'
			);
		case 'missing-product':
			return __(
				'The chosen product is gone or not published. On the site this carousel stays hidden; choose another product or another source.',
				'definitivo-commerce-studio'
			);
		case 'no-products':
			return 'upsell' === source
				? sprintf(
						/* translators: %s: product name. */
						__(
							'The product “%s” has no upsells. Register them under Product data > Linked Products, or choose another source.',
							'definitivo-commerce-studio'
						),
						product.title
					)
				: sprintf(
						/* translators: %s: product name. */
						__(
							'The product “%s” has no related products. WooCommerce relates products by shared categories and tags; add some, or choose another source.',
							'definitivo-commerce-studio'
						),
						product.title
					);
		case 'not-product-page':
			return fallbackLabel
				? sprintf(
						/* translators: %s: name of a product source. */
						__(
							'This page is not a product page. On the site, this carousel will show %s. To use it here, choose a reference product, or place the block in the product page template.',
							'definitivo-commerce-studio'
						),
						fallbackLabel
					)
				: __(
						'This page is not a product page. On the site, this carousel will be hidden. To use it here, choose a reference product, or place the block in the product page template.',
						'definitivo-commerce-studio'
					);
		default:
			return null;
	}
}
