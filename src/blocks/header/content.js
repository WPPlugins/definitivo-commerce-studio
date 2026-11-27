/**
 * What the Page Header block has to show, read from its attributes.
 */

// The most links a bar has (Header::MAX_LINKS on the server).
export const MAX_LINKS = 6;

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

/**
 * Whether a link is drawn: the server leaves out a link with no text or no
 * address.
 *
 * @param {Object} link A link.
 * @return {boolean} True when it has both.
 */
export function isShown( link ) {
	return has( link?.text ) && has( link?.url );
}

/**
 * A new link, with nothing written.
 *
 * @return {Object} The link.
 */
export function toLink() {
	return { text: '', url: '' };
}

/**
 * The anchors of the blocks of a page, as the addresses a link of the bar may
 * have ("#benefits"), each once, in the order of the page.
 *
 * @param {Object[]} blocks The blocks of the page.
 * @return {string[]} The addresses.
 */
export function getAnchors( blocks ) {
	const found = new Set();
	const read = ( list ) =>
		( list ?? [] ).forEach( ( block ) => {
			const anchor = block?.attributes?.anchor;

			if ( has( anchor ) ) {
				found.add( `#${ anchor.trim() }` );
			}

			read( block?.innerBlocks );
		} );

	read( blocks );

	return [ ...found ];
}

/**
 * Whether the block has anything to draw: the brand (a logo or a name), a
 * link or the button. The server draws nothing for a block that has none, and
 * the editor then shows a drawing of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const { brand, links, button } = attributes;

	return (
		has( brand?.text ) ||
		brand?.imageId > 0 ||
		( links ?? [] ).some( isShown ) ||
		( false !== button?.show && has( button?.text ) && has( button?.url ) )
	);
}
