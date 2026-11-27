/**
 * The loop of a Product Scrolling row: after the last product comes the first.
 *
 * The server sends the list once, as ever. While the row scrolls, the script
 * puts a copy of the end of the list before the first product and a copy of its
 * start after the last, hidden from assistive technology and out of the Tab
 * order. The row is then a longer strip, and moving through the copies looks
 * like going on. Once the row has stopped, and only then, it is moved without
 * animation to the same place among the real products. Nothing here changes
 * what the server sent: without the script the list is complete and plain.
 */
import { getDistance, toScrollLeft } from './track';

const CLONE = 'data-wpdefcs-clone';

// Pixels of difference that do not count.
const TOLERANCE = 1;

/**
 * How many copies each end needs: what is in view, and one card more, so the
 * next card is always there to move to.
 *
 * @param {number} viewWidth Width in view.
 * @param {number} step      Width of a card and the space after it.
 * @param {number} total     Products in the row.
 * @return {number} Copies at each end, never more than the products.
 */
export function countClones( viewWidth, step, total ) {
	if ( step <= 0 || total <= 0 ) {
		return 0;
	}

	return Math.min( total, Math.ceil( viewWidth / step ) + 1 );
}

/**
 * The product a place in the strip stands for.
 *
 * @param {number} index  Place in the strip, copies included.
 * @param {number} clones Copies at the start.
 * @param {number} total  Products in the row.
 * @return {number} Index of the product, from 0.
 */
export function getLogicalIndex( index, clones, total ) {
	return total > 0 ? ( ( ( index - clones ) % total ) + total ) % total : 0;
}

/**
 * Where the row has to be moved, without animation, once it has stopped in the
 * copies: the same place among the products. Nothing when it is among them.
 *
 * @param {Object}   args
 * @param {number[]} args.offsets  Distance of each place of the strip.
 * @param {number}   args.distance Distance scrolled.
 * @param {number}   args.clones   Copies at the start.
 * @param {number}   args.total    Products in the row.
 * @return {number|null} The distance to jump to, or null when none is needed.
 */
export function getJumpDistance( { offsets, distance, clones, total } ) {
	if ( ! clones || ! total || offsets.length < clones + total + 1 ) {
		return null;
	}

	const firstProduct = offsets[ clones ];
	const afterLast = offsets[ clones + total ];
	const length = afterLast - firstProduct;

	if ( distance < firstProduct - TOLERANCE ) {
		return distance + length;
	}

	if ( distance >= afterLast - TOLERANCE ) {
		return distance - length;
	}

	return null;
}

// What can take the focus inside a card.
const FOCUSABLE =
	'a[href], button, input, select, textarea, summary, [tabindex], [contenteditable]';

/**
 * A copy of a card for the strip: the same picture, out of the way of assistive
 * technology and of the Tab key, but still there for the mouse. The copies can
 * be in view when the row stops at its end, so they must answer to hover and
 * to the click on a link; a purchase click is handed to the original card (see
 * purchase.js), found by the product's index.
 *
 * @param {Element} item A card of the row.
 * @return {Element} The copy.
 */
export function makeClone( item ) {
	const clone = item.cloneNode( true );

	clone.setAttribute( CLONE, '' );
	clone.setAttribute( 'aria-hidden', 'true' );
	clone.removeAttribute( 'id' );
	clone
		.querySelectorAll( '[id]' )
		.forEach( ( element ) => element.removeAttribute( 'id' ) );
	// Not a product to buy by itself, nor a picture to load later.
	clone
		.querySelectorAll( '[data-product-id], [data-quick-buy]' )
		.forEach( ( element ) => {
			element.removeAttribute( 'data-product-id' );
			element.removeAttribute( 'data-quick-buy' );
		} );
	clone
		.querySelectorAll( 'template, [data-wpdefcs-all]' )
		.forEach( ( element ) => element.remove() );
	// The place of the purchase message stays, but it is not a live region: the
	// original's region speaks, and this one only shows the same words.
	clone
		.querySelectorAll( '[data-wpdefcs-cart-status]' )
		.forEach( ( region ) => {
			region.removeAttribute( 'role' );
			region.replaceChildren();
		} );
	// Out of the Tab order, whatever it is (aria-hidden alone would leave the
	// links focusable, which is what the accessibility rules forbid).
	clone
		.querySelectorAll( FOCUSABLE )
		.forEach( ( element ) => element.setAttribute( 'tabindex', '-1' ) );
	clone
		.querySelectorAll( 'img' )
		.forEach( ( image ) => image.setAttribute( 'loading', 'lazy' ) );

	return clone;
}

/**
 * @param {Object}        args
 * @param {Element}       args.track The row's element.
 * @param {Window}        args.win   The window of the page.
 * @param {() => boolean} args.isRtl Whether the row is right to left.
 * @return {{sync: () => boolean, clones: () => number, total: () => number, active: () => boolean, jump: (offsets: number[]) => boolean, setPressed: (pressed: boolean) => void, destroy: () => void}}
 * Controller of the copies.
 */
export function createLoop( { track, win, isRtl } ) {
	let added = 0;
	let pressed = false;

	const products = () =>
		[ ...track.children ].filter(
			( child ) => ! child.hasAttribute( CLONE )
		);

	// Changes the row's place without animation and without the snapping
	// pulling it back. "set" gives the browser's scrollLeft to go to.
	const move = ( set ) => {
		const previous = track.style.scrollSnapType;

		track.style.scrollSnapType = 'none';
		track.scrollLeft = set( track.scrollLeft );
		win.requestAnimationFrame( () => {
			track.style.scrollSnapType = previous;
		} );
	};

	// Moves the row to a distance, in the logical direction.
	const place = ( distance ) =>
		move( () => toScrollLeft( distance, isRtl() ) );

	// Brings back to where it was a product that the copies pushed aside: the
	// row moves as far as the product did, in the same direction.
	const keepInPlace = ( product, left ) => {
		const shifted = product.getBoundingClientRect().left - left;

		if ( shifted ) {
			move( ( scrollLeft ) => scrollLeft + shifted );
		}
	};

	const removeClones = () => {
		const clones = [ ...track.children ].filter( ( child ) =>
			child.hasAttribute( CLONE )
		);
		const first = products()[ 0 ];
		const left = first?.getBoundingClientRect().left ?? 0;

		clones.forEach( ( clone ) => clone.remove() );

		if ( first && clones.length ) {
			keepInPlace( first, left );
		}

		added = 0;
	};

	return {
		/**
		 * Puts the copies in, or takes them out, for what the row is now: they
		 * are there only while the products do not fit.
		 *
		 * @return {boolean} Whether the row changed.
		 */
		sync() {
			const list = products();

			if ( list.length < 2 ) {
				const had = added > 0;

				removeClones();

				return had;
			}

			const rects = list.map( ( item ) => item.getBoundingClientRect() );
			const style = win.getComputedStyle( track );
			const rtl = isRtl();
			const padding =
				( parseFloat( style.paddingLeft ) || 0 ) +
				( parseFloat( style.paddingRight ) || 0 );
			const view = track.clientWidth - padding;
			const first = rects[ 0 ];
			const last = rects[ rects.length - 1 ];
			const span = rtl
				? first.right - last.left
				: last.right - first.left;
			const fits = span <= view + TOLERANCE;

			if ( fits ) {
				const had = added > 0;

				if ( had ) {
					removeClones();
				}

				return had;
			}

			const step = rects[ 1 ]
				? Math.abs(
						rtl
							? rects[ 0 ].left - rects[ 1 ].left
							: rects[ 1 ].left - rects[ 0 ].left
					)
				: first.width;
			const count = countClones( view, step, list.length );

			// The copies are enough while they still cover what is in view; a
			// wider view (a window that grew) asks for more.
			if ( added && count <= added ) {
				return false;
			}

			if ( added ) {
				removeClones();
			}

			const anchor = list[ 0 ].getBoundingClientRect().left;

			track.prepend(
				...list.slice( -count ).map( ( item ) => makeClone( item ) )
			);
			track.append(
				...list.slice( 0, count ).map( ( item ) => makeClone( item ) )
			);
			added = count;

			// The products stay where they were in view.
			keepInPlace( list[ 0 ], anchor );

			return true;
		},
		clones: () => added,
		total: () => products().length,
		active: () => added > 0,
		/**
		 * Moves the row to the same place among the products, when it stopped
		 * in the copies and nobody is holding it.
		 *
		 * @param {number[]} offsets Distance of each place of the strip.
		 * @return {boolean} Whether it moved.
		 */
		jump( offsets ) {
			if ( pressed || ! added ) {
				return false;
			}

			const target = getJumpDistance( {
				offsets,
				distance: getDistance( track.scrollLeft ),
				clones: added,
				total: products().length,
			} );

			if ( null === target ) {
				return false;
			}

			place( target );

			return true;
		},
		setPressed( value ) {
			pressed = value;
		},
		destroy() {
			removeClones();
		},
	};
}
