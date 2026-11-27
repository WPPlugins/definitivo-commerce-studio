/**
 * Dragging a Product Scrolling row with the mouse.
 *
 * Touch and pen scroll the row natively; only the mouse needs this. The click
 * that ends a drag is told apart, so it never opens a product.
 */
import {
	DRAG_THRESHOLD,
	getDistance,
	getDragDistance,
	getMaxDistance,
	snapToItem,
	toScrollLeft,
} from './track';

/**
 * @param {Object}                     deps
 * @param {Element}                    deps.root            The block's element.
 * @param {Element}                    deps.track           The row's element.
 * @param {Window}                     deps.win             The window of the page.
 * @param {Object}                     deps.options         The block's data attributes.
 * @param {Object}                     deps.signal          Abort signal that ends the listeners.
 * @param {() => Object}               deps.measure         Measures of the row now.
 * @param {() => boolean}              deps.isRtl           Whether the row is right to left.
 * @param {() => void}                 deps.cancelAnimation Stops the rotation's step.
 * @param {(distance: number) => void} deps.goTo            Moves the row to a distance.
 * @param {boolean}                    deps.alwaysSnap      Whether a drag always ends on a card, whatever the block says.
 * @return {{takeDragEnd: () => boolean}} Reader of the end of a drag.
 */
export function attachPointer( {
	root,
	track,
	win,
	options,
	signal,
	measure,
	isRtl,
	cancelAnimation,
	goTo,
	alwaysSnap = false,
} ) {
	let drag = null;
	let wasDragged = false;

	const onPointerDown = ( event ) => {
		// Touching the row takes it over from the rotation's step.
		cancelAnimation();

		if (
			'1' !== options.drag ||
			'mouse' !== event.pointerType ||
			0 !== event.button ||
			! root.classList.contains( 'is-scrollable' )
		) {
			return;
		}

		drag = {
			startX: event.clientX,
			startDistance: getDistance( track.scrollLeft ),
			moved: false,
		};
	};

	const onPointerMove = ( event ) => {
		if ( ! drag ) {
			return;
		}

		// The button was released where this page could not hear it, over a
		// frame or outside the window: the drag is over.
		if ( 'mouse' === event.pointerType && 0 === event.buttons ) {
			onPointerUp();
			return;
		}

		if (
			! drag.moved &&
			Math.abs( event.clientX - drag.startX ) < DRAG_THRESHOLD
		) {
			return;
		}

		if ( ! drag.moved ) {
			// From here on the pointer belongs to the row, so its release is
			// heard even over a frame. Not before: a click that never moves
			// keeps its own target.
			try {
				track.setPointerCapture?.( event.pointerId );
			} catch {
				// A pointer that is already gone has nothing to capture.
			}
		}

		drag.moved = true;
		track.classList.add( 'is-dragging' );

		const rtl = isRtl();

		// Only the widths: where the cards sit has not changed.
		track.scrollLeft = toScrollLeft(
			getDragDistance( {
				startDistance: drag.startDistance,
				startX: drag.startX,
				x: event.clientX,
				isRtl: rtl,
				max: getMaxDistance( {
					scrollWidth: track.scrollWidth,
					clientWidth: track.clientWidth,
				} ),
			} ),
			rtl
		);
	};

	function onPointerUp() {
		if ( ! drag ) {
			return;
		}

		const { moved } = drag;

		drag = null;
		track.classList.remove( 'is-dragging' );

		if ( moved ) {
			// The click that ends a drag must not open a product.
			wasDragged = true;
			win.setTimeout( () => {
				wasDragged = false;
			}, 0 );

			if ( alwaysSnap || '1' !== options.free ) {
				const m = measure();

				goTo( snapToItem( m.stops, m.distance, getMaxDistance( m ) ) );
			}
		}
	}

	track.addEventListener( 'pointerdown', onPointerDown, { signal } );
	track.addEventListener( 'dragstart', ( e ) => e.preventDefault(), {
		signal,
	} );
	win.addEventListener( 'pointermove', onPointerMove, { signal } );
	win.addEventListener( 'pointerup', onPointerUp, { signal } );
	win.addEventListener( 'pointercancel', onPointerUp, { signal } );

	return {
		// Whether the click being heard ends a drag; it counts once.
		takeDragEnd() {
			const ended = wasDragged;

			wasDragged = false;

			return ended;
		},
	};
}
