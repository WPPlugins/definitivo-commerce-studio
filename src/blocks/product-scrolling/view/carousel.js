/**
 * Navigation of one Product Scrolling row on the page: arrows, indicators,
 * keyboard, dragging with the mouse, the live region and the check that the
 * row really overflows. The measures of the row (layout.js), the indicators
 * (indicators.js) and the mouse drag (pointer.js) have a module each; this one
 * ties them to the row's movement and state.
 *
 * The same controller runs on the site (view.js) and on the editor's preview,
 * so both behave alike. It never changes a size: the row is laid out by CSS
 * and scrolls natively, and this only moves the scroll position and toggles
 * state classes that show or hide controls whose room is already reserved.
 */
import { createIndicators } from './indicators';
import { createLayout } from './layout';
import { attachPointer } from './pointer';
import { createLoop, getLogicalIndex } from './loop';
import { attachSecondImage } from './second-image';
import {
	attachProtections,
	createRotation,
	easeInOut,
	getDuration,
} from './rotation';
import {
	getDistance,
	getEdges,
	getFirstIndex,
	getKeyAction,
	getMaxDistance,
	getPage,
	getPageDistance,
	getPages,
	getProgress,
	getTarget,
	isScrollable,
	snapToItem,
	toScrollLeft,
} from './track';

const ROOT = 'wpdefcs-product-scrolling';

// Pixels kept past a faded edge so the focus ring of a card shows whole.
const FOCUS_RING = 6;

/**
 * Index of the stop nearest to a distance.
 *
 * @param {number[]} offsets  Distance of each stop.
 * @param {number}   distance Distance scrolled.
 * @return {number} Index.
 */
function getNearestIndex( offsets, distance ) {
	return offsets.reduce(
		( best, offset, index ) =>
			Math.abs( offset - distance ) <
			Math.abs( offsets[ best ] - distance )
				? index
				: best,
		0
	);
}

// Time without scrolling after which the movement counts as finished, for
// browsers that do not fire "scrollend".
const SETTLE_DELAY = 150;

// Longest time, since the last scroll event, that a movement the visitor asked
// for waits to reach its target before the live region speaks (X2, SCR-003).
const SAY_TIMEOUT = 1000;

/**
 * @typedef {(root: Element, win: Window) => ((() => void)|null)} PurchaseAttacher
 */

/**
 * @typedef {(root: Element, win: Window) => (Promise<(() => void)|null>|(() => void)|null)} MarqueeAttacher
 */

/**
 * @param {Element}               root                   The block's element.
 * @param {Object}                options
 * @param {boolean}               options.rotate         Whether the row may rotate by itself:
 *                                                       false on the editor's preview, where
 *                                                       nothing ever rotates.
 * @param {MarqueeAttacher|null}  options.attachMarquee
 *                                                       Loads and starts the marquee, for a row that
 *                                                       has one, and returns (or resolves to) its
 *                                                       cleanup. Given by the visitor script only,
 *                                                       which loads the marquee on demand.
 * @param {PurchaseAttacher|null} options.attachPurchase
 *                                                       Makes the buttons add to the cart without
 *                                                       reloading, and returns its cleanup. Given by
 *                                                       the visitor script only: the editor's
 *                                                       preview never buys, and this file must not
 *                                                       import the purchase code, which would bring
 *                                                       it (and the quick buy module) to the editor.
 * @return {{destroy: () => void, update: (say?: boolean) => void, move: (direction: number) => void}|null}
 * Controller, or null when the block has no row.
 */
export function createCarousel(
	root,
	{ rotate = true, attachPurchase = null, attachMarquee = null } = {}
) {
	const track = root.querySelector( `.${ ROOT }__track` );
	const win = root.ownerDocument.defaultView;

	if ( ! track || ! win ) {
		return null;
	}

	const options = root.dataset;
	const abort = new AbortController();
	const { signal } = abort;

	let frame = 0;
	let timer = 0;
	// The movement the visitor asked for and that the live region still has to
	// say: where it ends, when the row last moved and whether it moved at all.
	let pending = null;
	let animation = 0;
	let rotation = null;
	let detach = null;
	let detachPurchase = null;
	let detachMarquee = null;

	// The centered arrangement: each card is a stop that puts it in the middle,
	// one card at a time, and the card in the middle is the current one.
	const centered = 'centered' === options.arrangement;
	// The loop: copies of the cards at both ends, while the row scrolls.
	const looping = 'loop' === options.endAction;
	// Width in pixels of the faded edges, when the block fades them.
	const fade = Number( options.fade ) || 0;
	const { isRtl, items, measure, reset } = createLayout( track, win, {
		centered,
	} );
	const loop = looping ? createLoop( { track, win, isRtl } ) : null;
	const indicators = createIndicators( root, options );

	const cancelAnimation = () => {
		win.cancelAnimationFrame( animation );
		animation = 0;
		track.classList.remove( 'is-animating' );
	};

	// One step of the rotation: the row is moved by the script for as long as
	// the step lasts, because the browser's own smooth scrolling has no
	// duration to choose. Snapping is off meanwhile and lands on a product.
	const animateTo = ( distance, duration ) => {
		const rtl = isRtl();
		const from = getDistance( track.scrollLeft );
		let begin = null;

		cancelAnimation();
		track.classList.add( 'is-animating' );

		const step = ( now ) => {
			begin ??= now;

			const time = Math.min( 1, ( now - begin ) / duration );

			track.scrollLeft = toScrollLeft(
				from + ( distance - from ) * easeInOut( time ),
				rtl
			);

			if ( time < 1 ) {
				animation = win.requestAnimationFrame( step );
			} else {
				cancelAnimation();
				scheduleSettle();
			}
		};

		animation = win.requestAnimationFrame( step );
	};

	// A marquee in motion writes the row's position on every frame: the controls
	// and the live region would be redrawn for each of them, and say nothing.
	const isMarqueeRunning = () =>
		root.classList.contains( 'is-marquee-running' );

	// What the row shows at a distance: the products in it, the ends it has
	// reached and the position the live region says.
	const stateAt = ( m, distance ) => {
		const max = getMaxDistance( m );
		// The "View all" card at the end is a stop of the row, not a product.
		const isLooping = !! loop?.active();
		// The marquee's copies are not products either.
		const total = isLooping
			? loop.total()
			: m.offsets.length -
				track.querySelectorAll(
					':scope > [data-wpdefcs-all], :scope > [data-wpdefcs-clone]'
				).length;
		// A row that loops has no ends to reach.
		const { atStart, atEnd } = isLooping
			? { atStart: false, atEnd: false }
			: getEdges( distance, max );
		const first = centered
			? getNearestIndex( m.offsets, distance )
			: getFirstIndex( m.offsets, distance );
		// In a loop the card is the product the place of the strip stands for.
		const logical = isLooping
			? getLogicalIndex( first, loop.clones(), total )
			: first;
		// The position is the first card in view, except at the end of the row,
		// where it is the last: the row has shown every card, so it says so.
		// With the centered arrangement it is the card in the middle.
		const position = Math.min(
			atEnd && ! atStart ? total : logical + 1,
			total
		);

		return {
			max,
			isLooping,
			total,
			atStart,
			atEnd,
			first,
			logical,
			position,
		};
	};

	// "nudge" is a small move away from the stops, to clear a faded edge. The
	// browser's snapping would take the row back to the nearest stop, so it is
	// off (is-nudged) until the visitor moves the row some other way.
	const goTo = ( distance, say = true, nudge = false ) => {
		cancelAnimation();
		track.classList.toggle( 'is-nudged', nudge );

		const reduced = win.matchMedia?.(
			'(prefers-reduced-motion: reduce)'
		)?.matches;

		// The position to say is the one of the target, known now: the row may
		// take a while to start moving, and a stop before that is not the end.
		if ( say ) {
			const m = measure();
			const target = Math.min(
				getMaxDistance( m ),
				Math.max( 0, distance )
			);

			pending = {
				position: stateAt( m, target ).position,
				since: Date.now(),
				moved: false,
			};
		} else {
			pending = null;
		}

		track.scrollTo( {
			left: toScrollLeft( distance, isRtl() ),
			behavior: reduced ? 'auto' : 'smooth',
		} );
		scheduleSettle();
	};

	// Brings the controls up to date with the row; "say" also says the new
	// position in the live region, after a movement the visitor asked for.
	const update = ( say = false ) => {
		const m = measure();
		const {
			max,
			isLooping,
			total,
			atStart,
			atEnd,
			first,
			logical,
			position,
		} = stateAt( m, m.distance );
		const pages = pagesOf( m, max );
		const page =
			centered || isLooping ? logical : getPage( m.distance, pages, max );
		const scrollable = loop ? isLooping : isScrollable( m );

		// The faded edges leave alone the side where the row ends; a marquee has
		// no ends (its script keeps both edges open).
		if ( fade && ! root.classList.contains( 'is-marquee' ) ) {
			root.classList.toggle( 'is-at-start', atStart );
			root.classList.toggle( 'is-at-end', atEnd );
		}

		root.classList.add( 'is-js' );
		root.classList.toggle( 'is-scrollable', scrollable );
		root.classList.toggle( 'is-fitted', ! scrollable );
		rotation?.set( 'fitted', ! scrollable );

		if ( centered ) {
			items().forEach( ( item, index ) => {
				item.classList.toggle( 'is-current', index === first );
			} );
		}

		indicators.render(
			{
				atStart,
				atEnd,
				pages,
				page,
				position,
				total,
				progress: isLooping
					? logical / Math.max( 1, total - 1 )
					: getProgress( m.distance, max ),
			},
			say
		);
	};

	// One stop for each card in the centered arrangement; otherwise as many as
	// it takes to cross the row.
	const pagesOf = ( m, max ) => {
		if ( loop?.active() ) {
			return loop.total();
		}

		return centered ? m.offsets.length : getPages( max, m.viewWidth );
	};

	function settle() {
		win.clearTimeout( timer );
		timer = 0;

		// The marquee scrolls the row on every frame: there is nothing to settle.
		if ( isMarqueeRunning() ) {
			return;
		}

		// A row that stopped in the copies is moved to the same place among the
		// products, with no animation, where nobody can see it.
		if ( loop?.jump( measure().offsets ) ) {
			reset();
		}

		let say = false;

		if ( pending ) {
			const m = measure();
			const idle = Date.now() - pending.since;

			if ( stateAt( m, m.distance ).position === pending.position ) {
				// The row got where the visitor sent it.
				say = true;
				pending = null;
			} else if ( idle < SAY_TIMEOUT ) {
				// It has not got there: the browser is late to start the movement,
				// or this stop belongs to an earlier one. The old position is
				// never said; wait for the row to move.
				update();
				timer = win.setTimeout(
					settle,
					Math.min( SETTLE_DELAY, SAY_TIMEOUT - idle )
				);

				return;
			} else {
				// It stopped elsewhere: say where it is, if it moved at all.
				say = pending.moved;
				pending = null;
			}
		}

		update( say );
	}

	function scheduleSettle() {
		win.clearTimeout( timer );
		timer = win.setTimeout( settle, SETTLE_DELAY );
	}

	// Moves one step toward the end (1) or the start (-1).
	const move = ( direction ) => {
		const m = measure();
		const target = getTarget( {
			offsets: m.stops,
			widths: m.stopWidths,
			distance: m.distance,
			viewWidth: m.viewWidth,
			max: getMaxDistance( m ),
			direction,
			step: centered ? 'item' : options.advance,
			endAction: loop?.active() ? 'stop' : options.endAction,
		} );

		if ( null !== target ) {
			goTo( target );
		}
	};

	const onScroll = () => {
		if ( isMarqueeRunning() ) {
			return;
		}

		if ( pending ) {
			pending.moved = true;
			pending.since = Date.now();
		}

		scheduleSettle();

		if ( ! frame ) {
			frame = win.requestAnimationFrame( () => {
				frame = 0;
				update();
			} );
		}
	};

	// Brings the card that holds an element to the middle, when it is not
	// there. Returns whether it had to.
	const centerOther = ( element ) => {
		const item = element.closest?.( `.${ ROOT }__item` );

		if (
			! item ||
			item.parentElement !== track ||
			item.classList.contains( 'is-current' ) ||
			! root.classList.contains( 'is-scrollable' )
		) {
			return false;
		}

		const m = measure();
		const target = m.offsets[ items().indexOf( item ) ];

		if ( undefined === target ) {
			return false;
		}

		goTo( Math.min( getMaxDistance( m ), Math.max( 0, target ) ) );

		return true;
	};

	// A card that gets the keyboard focus in a faded edge is moved out of it,
	// with a little room more for the focus ring.
	const keepOutOfFade = ( element ) => {
		const item = element.closest?.( `.${ ROOT }__item` );

		if ( ! fade || ! item || item.parentElement !== track ) {
			return;
		}

		const m = measure();
		const offset = m.offsets[ items().indexOf( item ) ];
		const width = m.widths[ items().indexOf( item ) ];

		if ( undefined === offset ) {
			return;
		}

		const margin = fade + FOCUS_RING;
		const left = m.before + offset - m.distance;
		const right = left + width;
		const max = getMaxDistance( m );
		let target = null;

		if ( left < margin && m.distance > 0 ) {
			target = m.before + offset - margin;
		} else if ( right > m.clientWidth - margin && m.distance < max ) {
			target = m.before + offset + width - m.clientWidth + margin;
		}

		if ( null !== target ) {
			goTo( Math.min( max, Math.max( 0, target ) ), false, true );
		}
	};

	// The visitor takes the row in hand: it goes back to snapping to the stops.
	const releaseNudge = () => track.classList.remove( 'is-nudged' );

	const onFocusIn = ( event ) => {
		if ( centered ) {
			centerOther( event.target );
		} else {
			keepOutOfFade( event.target );
		}
	};

	const onClick = ( event ) => {
		if ( pointer.takeDragEnd() ) {
			event.preventDefault();
			event.stopPropagation();
			return;
		}

		// A card at the side is brought to the middle first; the same gesture
		// does not open it.
		if ( centered && centerOther( event.target ) ) {
			event.preventDefault();
			event.stopPropagation();
			return;
		}

		const arrow = event.target.closest?.( '[data-wpdefcs-arrow]' );
		const dot = event.target.closest?.( '[data-wpdefcs-dot]' );

		if ( event.target.closest?.( '[data-wpdefcs-rotation]' ) ) {
			rotation?.toggle();
		} else if (
			arrow &&
			'true' !== arrow.getAttribute( 'aria-disabled' )
		) {
			move( 'next' === arrow.dataset.wpdefcsArrow ? 1 : -1 );
		} else if ( dot ) {
			const m = measure();
			const max = getMaxDistance( m );
			const pages = pagesOf( m, max );
			const number = Number( dot.dataset.wpdefcsDot );

			if ( loop?.active() ) {
				// One dot for each product: go to it among the products.
				goTo( m.offsets[ loop.clones() + number ] ?? 0 );

				return;
			}

			const wanted = getPageDistance( number, pages, max );

			goTo( snapToItem( m.stops, wanted, max ) );
		}
	};

	const onKeyDown = ( event ) => {
		const action = getKeyAction( event.key, isRtl() );

		if (
			! action ||
			event.altKey ||
			event.ctrlKey ||
			event.metaKey ||
			event.shiftKey ||
			/^(INPUT|SELECT|TEXTAREA)$/.test( event.target.tagName ) ||
			! root.classList.contains( 'is-scrollable' )
		) {
			return;
		}

		event.preventDefault();

		if ( 'start' === action || 'end' === action ) {
			if ( loop?.active() ) {
				// The first and the last product, not the ends of the strip.
				const { offsets } = measure();

				goTo(
					offsets[
						loop.clones() +
							( 'start' === action ? 0 : loop.total() - 1 )
					] ?? 0
				);
			} else {
				goTo( 'start' === action ? 0 : getMaxDistance( measure() ) );
			}
		} else {
			move( action );
		}
	};

	const observer = new win.ResizeObserver( () => {
		// The copies come and go with the room the products have.
		loop?.sync();
		reset();
		update();
	} );

	observer.observe( track );
	items().forEach( ( item ) => observer.observe( item ) );
	track.addEventListener( 'scroll', onScroll, { signal, passive: true } );
	track.addEventListener( 'scrollend', settle, { signal } );
	track.addEventListener( 'keydown', onKeyDown, { signal } );

	if ( centered || fade ) {
		track.addEventListener( 'focusin', onFocusIn, { signal } );
	}

	if ( fade ) {
		[ 'wheel', 'touchstart', 'pointerdown' ].forEach( ( type ) =>
			track.addEventListener( type, releaseNudge, {
				signal,
				passive: true,
			} )
		);
	}

	const pointer = attachPointer( {
		root,
		track,
		win,
		options,
		signal,
		measure,
		isRtl,
		cancelAnimation,
		goTo,
		alwaysSnap: centered,
	} );
	root.addEventListener( 'click', onClick, { signal, capture: true } );
	attachSecondImage( root, win, signal );

	// Automatic rotation: only where the block asks for it, and never on the
	// editor's preview. It waits for the first check of the row ("fitted")
	// and for the first word from the browser about visibility.
	if ( rotate && '1' === options.rotate ) {
		rotation = createRotation( {
			interval: Number( options.interval ) || 6000,
			timers: win,
			reasons: [ 'fitted' ],
			tick: () => {
				const m = measure();
				// The end of the row takes it back to the start: a rotation
				// that stopped there would stop for good.
				const target = getTarget( {
					offsets: m.stops,
					widths: m.stopWidths,
					distance: m.distance,
					viewWidth: m.viewWidth,
					max: getMaxDistance( m ),
					direction: 1,
					step: options.advance,
					endAction: loop?.active() ? 'stop' : 'restart',
				} );

				if ( null !== target ) {
					animateTo( target, getDuration( options.speed ) );
				}
			},
		} );
		detach = attachProtections( root, win, rotation, {
			mobile: '1' === options.rotateMobile,
		} );
		const syncRotation = () => {
			const button = root.querySelector( '[data-wpdefcs-rotation]' );
			const paused = rotation.isPaused();

			root.classList.toggle( 'is-rotatable', rotation.isRotatable() );
			root.classList.toggle( 'is-rotating', rotation.isRunning() );
			root.classList.toggle( 'is-rotation-paused', paused );
			const label = paused
				? button?.dataset.labelPlay
				: button?.dataset.labelPause;

			if ( label ) {
				button.setAttribute( 'aria-label', label );
			}

			// A rotation that turns the row by itself does not announce each
			// turn: the live region is polite only while it is not running.
			root.querySelector( '[data-wpdefcs-live]' )?.setAttribute(
				'aria-live',
				rotation.isRunning() ? 'off' : 'polite'
			);
		};

		rotation.onChange( syncRotation );
		syncRotation();
	}

	// The marquee is a piece of its own, loaded only for a row that has one.
	if ( rotate && attachMarquee && '1' === options.marquee ) {
		Promise.resolve( attachMarquee( root, win ) )
			.then( ( cleanup ) => {
				if ( signal.aborted ) {
					cleanup?.();
				} else {
					detachMarquee = cleanup;
				}
			} )
			.catch( () => {} );
	}

	// Buying without reloading, after the row's own click handling so that a
	// click ending a drag is never taken for a purchase.
	if ( attachPurchase ) {
		detachPurchase = attachPurchase( root, win );
	}

	if ( loop ) {
		loop.sync();
		reset();

		// Nobody moves the row while it is held, not even to put it right.
		track.addEventListener( 'pointerdown', () => loop.setPressed( true ), {
			signal,
		} );
		const release = () => {
			loop.setPressed( false );
			scheduleSettle();
		};

		win.addEventListener( 'pointerup', release, { signal } );
		win.addEventListener( 'pointercancel', release, { signal } );
	}

	update();

	return {
		update,
		move,
		destroy() {
			abort.abort();
			observer.disconnect();
			win.clearTimeout( timer );
			win.cancelAnimationFrame( frame );
			cancelAnimation();
			detach?.();
			detachPurchase?.();
			detachMarquee?.();
			loop?.destroy();
			rotation?.destroy();
			root.classList.remove(
				'is-js',
				'is-scrollable',
				'is-fitted',
				'is-at-start',
				'is-at-end',
				'is-rotatable',
				'is-rotating',
				'is-rotation-paused'
			);
		},
	};
}
