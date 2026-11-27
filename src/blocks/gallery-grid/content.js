/**
 * What the Grid Gallery block has to show, read from its attributes.
 */

// The most photos a block shows (GalleryGrid::MAX_PHOTOS on the server).
export const MAX_PHOTOS = 12;

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

/**
 * A photo as the block keeps it: the ID of the image, what it says to who
 * cannot see it and its caption.
 *
 * @param {Object} media What the media library gave: id and alt.
 * @return {Object} The photo.
 */
export function toPhoto( media ) {
	return {
		id: media.id,
		alt: 'string' === typeof media.alt ? media.alt : '',
		icon: '',
		title: '',
		text: '',
	};
}

/**
 * The photos of the block with the ones chosen in the media library after
 * them. A photo the block already has is not added again, and the block
 * keeps what it had: the order and the captions.
 *
 * @param {Object[]} images The photos of the block.
 * @param {Object[]} chosen What the media library gave.
 * @return {Object[]} The photos.
 */
export function addPhotos( images, chosen ) {
	const next = [ ...( images ?? [] ) ];
	const seen = new Set( next.map( ( image ) => image?.id ) );

	( chosen ?? [] ).forEach( ( media ) => {
		if ( media?.id > 0 && ! seen.has( media.id ) ) {
			seen.add( media.id );
			next.push( toPhoto( media ) );
		}
	} );

	return next.slice( 0, MAX_PHOTOS );
}

/**
 * Whether the block has anything to draw: a text of its heading, or a photo.
 * The server draws nothing for a block that has none, and the editor then
 * shows a drawing of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const { label, heading, description, images } = attributes;

	return (
		has( heading?.text ) ||
		has( description ) ||
		( false !== label?.show && has( label?.text ) ) ||
		( images ?? [] ).some( ( image ) => image?.id > 0 )
	);
}
