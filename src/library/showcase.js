/**
 * The pictures of the landing pages of the paid tier, which the library shows
 * to who does not have them: every .jpg of the folder showcase/, by the slug
 * of the page it is of. The build copies them and gives each its address.
 */
const files = require.context( './showcase', false, /\.jpg$/ );

/**
 * @param {string} slug Slug of a landing page.
 * @return {string} The address of its picture, or an empty string.
 */
export function getPicture( slug ) {
	const name = `./${ slug }.jpg`;

	return files.keys().includes( name ) ? files( name ) : '';
}
