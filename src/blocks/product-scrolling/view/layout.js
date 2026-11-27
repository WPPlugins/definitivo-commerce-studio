/**
 * Where the cards of a Product Scrolling row sit, read from the page.
 *
 * Where each card sits in the row does not change as the row scrolls, only
 * when it changes size. Reading every rectangle makes the browser lay the
 * page out, so the layout is kept until the caller says the row or a card
 * changed size (the ResizeObserver does), or a card was added or removed.
 */
import { getDistance } from './track';

/**
 * @param {Element} track             The row's element (the scrolling one).
 * @param {Window}  win               The window of the page.
 * @param {Object}  settings
 * @param {boolean} settings.centered Whether each card's stop is the distance
 *                                    that puts it in the middle of the view
 *                                    (the centered arrangement), not the one
 *                                    that puts its start at the row's start.
 * @return {{isRtl: () => boolean, items: () => Element[], measure: () => Object, reset: () => void}}
 * Reader of the row's measures.
 */
export function createLayout( track, win, { centered = false } = {} ) {
	let layout = null;

	const isRtl = () => win.getComputedStyle( track ).direction === 'rtl';
	const items = () => [ ...track.children ];

	const readLayout = () => {
		const rtl = isRtl();
		const box = track.getBoundingClientRect();
		const distance = getDistance( track.scrollLeft );
		const rects = items().map( ( item ) => item.getBoundingClientRect() );
		// Room the stylesheet leaves around the cards (for their shadows) is
		// part of the row's box but not of the view: the first card is at
		// distance 0 and a page is as wide as what lies inside the room.
		const style = win.getComputedStyle( track );
		const before =
			parseFloat( style[ rtl ? 'paddingRight' : 'paddingLeft' ] ) || 0;
		const after =
			parseFloat( style[ rtl ? 'paddingLeft' : 'paddingRight' ] ) || 0;

		const offsets = rects.map( ( rect ) => {
			const start =
				( rtl ? box.right - rect.right : rect.left - box.left ) +
				distance;

			// A card's middle is not changed by the scale that sets the
			// current card apart.
			return centered
				? start + rect.width / 2 - track.clientWidth / 2
				: start - before;
		} );
		const widths = rects.map( ( rect ) => rect.width );
		const stops = [];
		const stopWidths = [];

		// Cards in the same column (two lines) share a stop: the row moves
		// from column to column, never from one card of a column to the other.
		offsets.forEach( ( offset, index ) => {
			if (
				! stops.length ||
				Math.abs( offset - stops[ stops.length - 1 ] ) > 1
			) {
				stops.push( offset );
				stopWidths.push( widths[ index ] );
			}
		} );

		return {
			isRtl: rtl,
			scrollWidth: track.scrollWidth,
			clientWidth: track.clientWidth,
			before,
			viewWidth: track.clientWidth - before - after,
			offsets,
			widths,
			stops,
			stopWidths,
		};
	};

	return {
		isRtl,
		items,
		// The measures of the row now: the kept layout and the distance
		// scrolled, which is read every time.
		measure() {
			if ( ! layout || layout.offsets.length !== track.children.length ) {
				layout = readLayout();
			}

			return { ...layout, distance: getDistance( track.scrollLeft ) };
		},
		// The row or a card changed size: read the layout again.
		reset() {
			layout = null;
		},
	};
}
