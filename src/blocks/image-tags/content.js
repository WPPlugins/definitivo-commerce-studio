/**
 * The content of the Tagged Image block: its tags and its seal.
 */
import { __, sprintf } from '@wordpress/i18n';

import { hasProductSource } from '../../editor/ProductSourceField';
import { toPlace } from '../hotspots/content';

// The most tags a block has (ImageTags::MAX_TAGS on the server).
export const MAX_TAGS = 8;

export const TONES = [ 'light', 'dark', 'accent' ];

// Where a new tag is born, in turn: places apart from each other.
const STARTS = [
	[ 12, 16 ],
	[ 88, 46 ],
	[ 10, 82 ],
	[ 86, 78 ],
	[ 30, 50 ],
	[ 70, 22 ],
	[ 50, 90 ],
	[ 50, 8 ],
];

/**
 * @param {Object} attributes Block attributes.
 * @return {Object[]} The tags, each with every field it has.
 */
export function getTags( attributes ) {
	return Array.isArray( attributes.tags )
		? attributes.tags.map( ( tag ) => ( {
				text: String( tag?.text ?? '' ),
				x: toPlace( tag?.x ?? 50 ),
				y: toPlace( tag?.y ?? 50 ),
				tone: TONES.includes( tag?.tone ) ? tag.tone : TONES[ 0 ],
			} ) )
		: [];
}

/**
 * A new tag. It is born with a text, so that it is drawn on the photo and
 * can be dragged to its place.
 *
 * @param {number} count How many tags the block already has.
 * @return {Object} The tag.
 */
export function toTag( count ) {
	const [ x, y ] = STARTS[ count % STARTS.length ];

	return {
		text: sprintf(
			/* translators: %d: number of a tag of the photo. */
			__( 'Tag %d', 'definitivo-commerce-studio' ),
			count + 1
		),
		x,
		y,
		tone: TONES[ count % 2 ],
	};
}

/**
 * @param {Object} attributes Block attributes.
 * @return {boolean} Whether the block has something to draw: a photo, a
 *                   product to take it from, a tag or a seal.
 */
export function hasContent( attributes ) {
	const written = ( text ) => '' !== String( text ?? '' ).trim();
	const seal = attributes.seal ?? {};

	return (
		attributes.imageId > 0 ||
		hasProductSource( attributes ) ||
		getTags( attributes ).some( ( tag ) => written( tag.text ) ) ||
		( !! seal.show &&
			( written( seal.top ) ||
				written( seal.value ) ||
				written( seal.bottom ) ) )
	);
}
