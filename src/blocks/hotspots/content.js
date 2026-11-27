/**
 * What the Product Hotspots block has to show, read from its attributes, and
 * the place of a point in the photo.
 */
import { __, sprintf } from '@wordpress/i18n';

// The most points a photo has (Hotspots::MAX_POINTS on the server).
export const MAX_POINTS = 6;

const has = ( text ) => 'string' === typeof text && '' !== text.trim();

/**
 * A place in the photo, on one axis: from 0 to 100 % of it, with one decimal,
 * and the middle for what is not a number. The server reads it the same way
 * (Hotspots::get_place()).
 *
 * @param {number|string|null|undefined} value A number, or anything else.
 * @return {number} The place.
 */
export function toPlace( value ) {
	const number = Number( value );

	if ( null === value || '' === value || ! Number.isFinite( number ) ) {
		return 50;
	}

	return Math.round( Math.min( 100, Math.max( 0, number ) ) * 10 ) / 10;
}

/**
 * The place in the photo of a point of the screen.
 *
 * @param {number} clientX Where the pointer is, across.
 * @param {number} clientY Where the pointer is, down.
 * @param {Object} box     The box of the photo on the screen: left, top,
 *                         width and height.
 * @return {{x: number, y: number}} The place, in % of the photo.
 */
export function getPlace( clientX, clientY, box ) {
	if ( ! ( box?.width > 0 ) || ! ( box?.height > 0 ) ) {
		return { x: 50, y: 50 };
	}

	return {
		x: toPlace( ( ( clientX - box.left ) / box.width ) * 100 ),
		y: toPlace( ( ( clientY - box.top ) / box.height ) * 100 ),
	};
}

// Where the new points are born, so that they do not sit on each other.
const STARTS = [
	[ 30, 60 ],
	[ 55, 25 ],
	[ 70, 65 ],
	[ 40, 35 ],
	[ 62, 45 ],
	[ 48, 75 ],
];

/**
 * A new point. It is born with a title, so that it is drawn on the photo and
 * can be dragged to its place.
 *
 * @param {number} count How many points the block already has.
 * @return {Object} The point.
 */
export function toPoint( count ) {
	const [ x, y ] = STARTS[ count % STARTS.length ];

	return {
		x,
		y,
		icon: '',
		title: sprintf(
			/* translators: %d: number of a point of the photo. */
			__( 'Point %d', 'definitivo-commerce-studio' ),
			count + 1
		),
		subtitle: '',
		text: '',
		imageId: 0,
		imageAlt: '',
	};
}

/**
 * The points with one of them in another place of the photo.
 *
 * @param {Object[]}               points The points.
 * @param {number}                 index  The point that moves.
 * @param {{x: number, y: number}} place  Where it goes.
 * @return {Object[]} The points.
 */
export function withPlace( points, index, place ) {
	return ( points ?? [] ).map( ( point, at ) =>
		at === index
			? { ...point, x: toPlace( place.x ), y: toPlace( place.y ) }
			: point
	);
}

/**
 * Whether the block has anything to draw: a text of its heading, the photo or
 * a point with a title. The server draws nothing for a block that has none,
 * and the editor then shows a drawing of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const { label, heading, description, imageId, points } = attributes;

	return (
		has( heading?.text ) ||
		has( description ) ||
		imageId > 0 ||
		( false !== label?.show && has( label?.text ) ) ||
		( points ?? [] ).some( ( point ) => has( point?.title ) )
	);
}
