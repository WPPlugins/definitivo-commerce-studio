/**
 * The templates of the pages of the store the library offers: a pattern that
 * says the template of the site it is for. Using one saves its content as
 * that template, the way the editor of the site does, by the REST API of
 * WordPress: for every product of the store or for one product alone.
 */
import apiFetch from '@wordpress/api-fetch';

// The template of the page of every product, the one a product may have alone.
const PRODUCT_TEMPLATE = 'single-product';

/**
 * @param {Object} page An entry of the library.
 * @return {boolean} Whether it is a template of the site.
 */
export function isTemplate( page ) {
	return 'template' === page?.kind && !! page.templateType;
}

/**
 * @param {Object} page An entry of the library.
 * @return {boolean} Whether the template may be used for one product alone.
 */
export function canBeForOneProduct( page ) {
	return isTemplate( page ) && PRODUCT_TEMPLATE === page.templateType;
}

/**
 * The slug of the template a page of the library is saved as.
 *
 * @param {Object} page          A template of the library.
 * @param {string} [productSlug] The slug of a product, for a template of that
 *                               product alone.
 * @return {string} The slug.
 */
export function getTemplateSlug( page, productSlug = '' ) {
	return productSlug && canBeForOneProduct( page )
		? `${ page.templateType }-${ productSlug }`
		: page.templateType;
}

/**
 * The template the site has with a slug, if it has one.
 *
 * @param {string} theme The theme the templates are saved for.
 * @param {string} slug  The slug of the template.
 * @return {Promise<Object|null>} The template, or null.
 */
export function getTemplate( theme, slug ) {
	return apiFetch( {
		path: `/wp/v2/templates/${ theme }//${ slug }?context=edit`,
	} ).catch( () => null );
}

/**
 * The slug, the name and the address of a product.
 *
 * @param {number} productId The ID of the product.
 * @return {Promise<Object>} { slug, title, link }.
 */
export function getProduct( productId ) {
	return apiFetch( {
		path: `/wp/v2/product/${ productId }?_fields=slug,title,link`,
	} ).then( ( product ) => ( {
		slug: product.slug,
		title: product.title?.rendered ?? '',
		link: product.link ?? '',
	} ) );
}

/**
 * Save the content of a template of the library as a template of the site.
 * One the site already has, of the theme or changed by its owner, gets the
 * new content; one it does not have is created.
 *
 * @param {Object} template
 * @param {string} template.theme   The theme the templates are saved for.
 * @param {string} template.slug    The slug of the template.
 * @param {string} template.title   Its title, used when it is created.
 * @param {string} template.content Its content.
 * @return {Promise<Object>} The template, as the REST API gives it.
 */
export async function saveTemplate( { theme, slug, title, content } ) {
	const existing = await getTemplate( theme, slug );

	if ( existing ) {
		return apiFetch( {
			path: `/wp/v2/templates/${ theme }//${ slug }`,
			method: 'POST',
			data: { content },
		} );
	}

	return apiFetch( {
		path: '/wp/v2/templates',
		method: 'POST',
		data: { slug, theme, title, content, status: 'publish' },
	} );
}
