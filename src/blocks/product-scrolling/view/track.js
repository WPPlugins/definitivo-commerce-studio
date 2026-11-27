/**
 * Position and navigation of the Product Scrolling row, as pure functions.
 *
 * Every function takes measurements and returns numbers, so none of them
 * reads the page. Distances are logical: they count from the start edge of
 * the row (the left in left-to-right text, the right in right-to-left), so
 * the same code serves both directions. The browser's scrollLeft is the only
 * place where the direction shows (see getDistance and toScrollLeft).
 */

// Pixels of difference that do not count: rounding in the browser's layout.
export const TOLERANCE = 1;

// Pixels the pointer moves before a press becomes a drag.
export const DRAG_THRESHOLD = 5;

/**
 * Logical distance scrolled, from the browser's scrollLeft. In right-to-left
 * text, scrollLeft is 0 at the start and goes negative.
 *
 * @param {number} scrollLeft Browser value.
 * @return {number} Distance from the start edge.
 */
export function getDistance( scrollLeft ) {
	return Math.abs( scrollLeft );
}

/**
 * The browser's scrollLeft for a logical distance.
 *
 * @param {number}  distance Distance from the start edge.
 * @param {boolean} isRtl    Whether the text runs right to left.
 * @return {number} Value for scrollTo({ left }).
 */
export function toScrollLeft( distance, isRtl ) {
	return isRtl ? -distance : distance;
}

/**
 * The farthest the row can scroll.
 *
 * @param {Object} metrics
 * @param {number} metrics.scrollWidth Width of all the content.
 * @param {number} metrics.clientWidth Width in view.
 * @return {number} Distance, never negative.
 */
export function getMaxDistance( { scrollWidth, clientWidth } ) {
	return Math.max( 0, scrollWidth - clientWidth );
}

/**
 * Whether the content overflows, so there is somewhere to go. One pixel of
 * difference is rounding, not overflow.
 *
 * @param {Object} metrics   Width of the content and of the view.
 * @param {number} tolerance Pixels that do not count.
 * @return {boolean} True when the row can scroll.
 */
export function isScrollable( metrics, tolerance = TOLERANCE ) {
	return getMaxDistance( metrics ) > tolerance;
}

/**
 * Whether the row is at either end.
 *
 * @param {number} distance  Distance from the start edge.
 * @param {number} max       Farthest distance.
 * @param {number} tolerance Pixels that do not count.
 * @return {{atStart: boolean, atEnd: boolean}} Edges reached.
 */
export function getEdges( distance, max, tolerance = TOLERANCE ) {
	return {
		atStart: distance <= tolerance,
		atEnd: distance >= max - tolerance,
	};
}

/**
 * Index of the first item in view: the first whose start is not behind the
 * scrolled distance.
 *
 * @param {number[]} offsets   Distance of each item's start from the row's.
 * @param {number}   distance  Distance scrolled.
 * @param {number}   tolerance Pixels that do not count.
 * @return {number} Index; the last item when none starts ahead.
 */
export function getFirstIndex( offsets, distance, tolerance = TOLERANCE ) {
	const index = offsets.findIndex(
		( offset ) => offset >= distance - tolerance
	);

	return index < 0 ? Math.max( 0, offsets.length - 1 ) : index;
}

/**
 * How many items are wholly in view, at least one.
 *
 * @param {Object}   args
 * @param {number[]} args.offsets   Distance of each item's start.
 * @param {number[]} args.widths    Width of each item.
 * @param {number}   args.distance  Distance scrolled.
 * @param {number}   args.viewWidth Width in view.
 * @param {number}   args.tolerance Pixels that do not count.
 * @return {number} Count.
 */
export function countVisible( {
	offsets,
	widths,
	distance,
	viewWidth,
	tolerance = TOLERANCE,
} ) {
	const count = offsets.filter(
		( offset, index ) =>
			offset >= distance - tolerance &&
			offset + widths[ index ] <= distance + viewWidth + tolerance
	).length;

	return Math.max( 1, count );
}

/**
 * Where a step forward or back lands: the start of an item, by one item or
 * by what is in view.
 *
 * @param {Object}   args
 * @param {number[]} args.offsets   Distance of each item's start.
 * @param {number[]} args.widths    Width of each item.
 * @param {number}   args.distance  Distance scrolled.
 * @param {number}   args.viewWidth Width in view.
 * @param {number}   args.max       Farthest distance.
 * @param {number}   args.direction 1 toward the end, -1 toward the start.
 * @param {string}   args.step      "item" or "page".
 * @param {string}   args.endAction "stop" or "restart" at the end.
 * @return {number|null} Distance to go to, or null when there is nowhere to go.
 */
export function getTarget( {
	offsets,
	widths,
	distance,
	viewWidth,
	max,
	direction,
	step,
	endAction = 'stop',
} ) {
	const { atStart, atEnd } = getEdges( distance, max );

	if ( max <= TOLERANCE ) {
		return null;
	}

	if ( direction > 0 && atEnd ) {
		return 'restart' === endAction ? 0 : null;
	}

	if ( direction < 0 && atStart ) {
		return null;
	}

	const first = getFirstIndex( offsets, distance );
	const count =
		'page' === step
			? countVisible( { offsets, widths, distance, viewWidth } )
			: 1;
	const last = offsets.length - 1;
	const index =
		direction > 0
			? Math.min( last, first + count )
			: Math.max( 0, first - count );

	// Going back from a card that is cut at the start lands on that card's
	// start: it is the item before the first one wholly in view.
	return Math.min( max, Math.max( 0, offsets[ index ] ?? 0 ) );
}

/**
 * The start of the item nearest to a distance, for settling after a drag.
 *
 * @param {number[]} offsets  Distance of each item's start.
 * @param {number}   distance Distance reached.
 * @param {number}   max      Farthest distance.
 * @return {number} Distance to settle on.
 */
export function snapToItem( offsets, distance, max ) {
	const nearest = offsets.reduce(
		( best, offset ) =>
			Math.abs( offset - distance ) < Math.abs( best - distance )
				? offset
				: best,
		offsets[ 0 ] ?? 0
	);

	return Math.min( max, Math.max( 0, nearest ) );
}

/**
 * Number of stops of the row: what the dots and the bar stand for.
 *
 * @param {number} max       Farthest distance.
 * @param {number} viewWidth Width in view.
 * @return {number} Pages, one when the row does not scroll.
 */
export function getPages( max, viewWidth ) {
	if ( max <= TOLERANCE || viewWidth <= 0 ) {
		return 1;
	}

	return Math.ceil( max / viewWidth ) + 1;
}

/**
 * Distance of a page, the pages being spread evenly from start to end.
 *
 * @param {number} page  Page index.
 * @param {number} pages Number of pages.
 * @param {number} max   Farthest distance.
 * @return {number} Distance.
 */
export function getPageDistance( page, pages, max ) {
	return pages > 1 ? ( max * page ) / ( pages - 1 ) : 0;
}

/**
 * The page a distance belongs to.
 *
 * @param {number} distance Distance scrolled.
 * @param {number} pages    Number of pages.
 * @param {number} max      Farthest distance.
 * @return {number} Page index.
 */
export function getPage( distance, pages, max ) {
	return pages > 1 && max > 0
		? Math.round( ( distance / max ) * ( pages - 1 ) )
		: 0;
}

/**
 * How far along the row is, from 0 to 1.
 *
 * @param {number} distance Distance scrolled.
 * @param {number} max      Farthest distance.
 * @return {number} Progress.
 */
export function getProgress( distance, max ) {
	return max > 0 ? Math.min( 1, Math.max( 0, distance / max ) ) : 0;
}

/**
 * Distance for a drag in progress: the content follows the pointer.
 *
 * @param {Object}  args
 * @param {number}  args.startDistance Distance when the press began.
 * @param {number}  args.startX        Pointer position when it began.
 * @param {number}  args.x             Pointer position now.
 * @param {boolean} args.isRtl         Whether the text runs right to left.
 * @param {number}  args.max           Farthest distance.
 * @return {number} Distance to scroll to.
 */
export function getDragDistance( { startDistance, startX, x, isRtl, max } ) {
	const moved = ( x - startX ) * ( isRtl ? -1 : 1 );

	return Math.min( max, Math.max( 0, startDistance - moved ) );
}

/**
 * What a key does to the row.
 *
 * @param {string}  key   Value of KeyboardEvent.key.
 * @param {boolean} isRtl Whether the text runs right to left.
 * @return {number|string} 1 toward the end, -1 toward the start, "start" or
 * "end" for Home and End, 0 for any other key.
 */
export function getKeyAction( key, isRtl ) {
	switch ( key ) {
		case 'ArrowRight':
			return isRtl ? -1 : 1;
		case 'ArrowLeft':
			return isRtl ? 1 : -1;
		case 'Home':
			return 'start';
		case 'End':
			return 'end';
		default:
			return 0;
	}
}

/**
 * The position text, such as "3 of 12", from a translated template.
 *
 * @param {string} template Text with %1$d and %2$d.
 * @param {number} current  Position of the first item in view, from 1.
 * @param {number} total    Number of items.
 * @return {string} Text.
 */
export function formatPosition( template, current, total ) {
	return template
		.replace( '%1$d', String( current ) )
		.replace( '%2$d', String( total ) );
}
