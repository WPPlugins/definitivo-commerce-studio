/**
 * What the Carousel Gallery block has to show, read from its attributes.
 */
import { hasProductSource } from '../../editor/ProductSourceField';

// The most photos a block shows (Gallery::MAX_PHOTOS on the server).
export const MAX_PHOTOS = 12;

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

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

	// With a product as the source of the photos, the server says what there
	// is to show, or what is missing.
	return (
		hasProductSource( attributes ) ||
		has( heading?.text ) ||
		has( description ) ||
		( false !== label?.show && has( label?.text ) ) ||
		( images ?? [] ).some( ( image ) => image?.id > 0 )
	);
}

/**
 * The photos of the block from what the media library gives when photos are
 * chosen: the ID of each, once, with the text the block already had for it.
 *
 * @param {Object[]} chosen What the media library gave.
 * @param {Object[]} before The photos the block had.
 * @return {Object[]} The photos: id and alt.
 */
export function toPhotos( chosen, before = [] ) {
	const texts = new Map(
		before.map( ( image ) => [ image?.id, image?.alt ?? '' ] )
	);
	const seen = new Set();

	return ( chosen ?? [] )
		.filter( ( media ) => {
			const isNew = media?.id > 0 && ! seen.has( media.id );

			seen.add( media?.id );

			return isNew;
		} )
		.slice( 0, MAX_PHOTOS )
		.map( ( media ) => ( {
			id: media.id,
			alt: texts.get( media.id ) ?? '',
		} ) );
}
