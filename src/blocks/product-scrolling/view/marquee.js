/**
 * The marquee of a Product Scrolling row: the products move by themselves,
 * without stopping, until the visitor or the page asks them to.
 *
 * Loaded on demand (view.js imports it only for a row that has a marquee). The
 * row is a plain scrolling list; this script puts one copy of the list after
 * it and scrolls the row by a few pixels every frame. When the row has scrolled
 * the length of the list it is moved back by that length in the same frame:
 * the copy looks the same as the start, so nothing seems to jump.
 *
 * What stops it (hover, focus, an interaction, the pause button, reduced
 * motion, a small screen, a row that fits, a row out of view, a hidden page) is
 * the same set of reasons as the automatic rotation (see motion.js). While no
 * reason holds it back there are copies of the cards; when one does, they go.
 */
import { makeClone } from './loop';
import { attachProtections, createMotion, MODIFIER_KEYS } from './motion';
import { getDistance, toScrollLeft } from './track';

const ROOT = 'wpdefcs-product-scrolling';

// A frame longer than this (a busy page, a tab that was in the background)
// moves the row as far as this much time would: no leap after a pause.
const MAX_FRAME = 100;

// Pixels per second when the page says nothing.
const DEFAULT_SPEED = 35;

/**
 * @param {Element} root The block's element, with the marquee's data attributes.
 * @param {Window}  win  Window of the page.
 * @return {(() => void)|null} Removes what it added, or null when the block has
 *                             no row.
 */
export function attachMarquee( root, win ) {
	const track = root.querySelector( `.${ ROOT }__track` );

	if ( ! track ) {
		return null;
	}

	const speed = Number( root.dataset.marqueeSpeed ) || DEFAULT_SPEED;
	const direction = '1' === root.dataset.marqueeReverse ? -1 : 1;
	const abort = new AbortController();
	const { signal } = abort;
	// A row that fits is held from the start; the first measure lets it go.
	const motion = createMotion( [ 'fitted' ] );

	let clones = [];
	let length = 0;
	let position = 0;
	let frame = 0;
	let last = null;
	let running = false;
	// The direction of the text, read when the row is measured or starts, not on
	// each frame (the style would be computed again for every one).
	let rtl = false;
	// A pointer is pressed on the row: it has stopped, but must not snap yet.
	let pressed = false;

	const cards = () =>
		[ ...track.children ].filter(
			( item ) => ! item.hasAttribute( 'data-wpdefcs-clone' )
		);

	// The length of the list: from the start of the first card to the start of
	// the copy that follows the last one, which is the width of the cards plus
	// the gap after them.
	const measure = () => {
		const items = cards();

		if ( items.length < 2 ) {
			return { width: 0, length: 0 };
		}

		const first = items[ 0 ].getBoundingClientRect();
		const end = items[ items.length - 1 ].getBoundingClientRect();
		const width = Math.abs(
			rtl ? first.right - end.left : end.right - first.left
		);
		const gap = parseFloat( win.getComputedStyle( track ).columnGap ) || 0;

		return { width, length: width + gap };
	};

	// The list is as wide as the row, or narrower: nothing to move (M3).
	const checkFit = () => {
		rtl = win.getComputedStyle( track ).direction === 'rtl';

		const { width, length: period } = measure();

		length = period;
		motion.set( 'fitted', width <= track.clientWidth + 1 );
	};

	const addClones = () => {
		if ( clones.length ) {
			return;
		}

		clones = cards().map( makeClone );
		track.append( ...clones );
	};

	const removeClones = () => {
		clones.forEach( ( clone ) => clone.remove() );
		clones = [];
	};

	// Where the row is, as a distance within one list.
	const read = () => {
		const distance = getDistance( track.scrollLeft );

		return length > 0 ? ( ( distance % length ) + length ) % length : 0;
	};

	const write = () => {
		track.scrollLeft = toScrollLeft( position, rtl );
	};

	const step = ( now ) => {
		frame = win.requestAnimationFrame( step );

		if ( null === last ) {
			last = now;

			return;
		}

		const elapsed = Math.min( MAX_FRAME, now - last );

		last = now;
		position += ( direction * speed * elapsed ) / 1000;

		// One list further, or one list back: the copy shows the same place.
		if ( position >= length ) {
			position -= length;
		} else if ( position < 0 ) {
			position += length;
		}

		write();
	};

	const stopLoop = () => {
		win.cancelAnimationFrame( frame );
		frame = 0;
		last = null;
		running = false;
		root.classList.remove( 'is-marquee-running' );
	};

	const startLoop = () => {
		if ( running ) {
			return;
		}

		running = true;
		rtl = win.getComputedStyle( track ).direction === 'rtl';
		// After the visitor scrolled by hand the row is where they left it.
		position = read();
		// Going backwards starts one list in, where the row has room to go back.
		if ( direction < 0 && 0 === position ) {
			position = length;
		}

		write();
		root.classList.add( 'is-marquee-running' );
		frame = win.requestAnimationFrame( step );
	};

	// Stopped by the visitor (the button or an interaction): the row snaps to a
	// card again. Held by the pointer or the focus, it is still the marquee's.
	// While a pointer is pressed the row stays where it is: snapping then would
	// move it up to half a card under the pointer, and the click would miss the
	// button it was aimed at. It snaps when the pointer is released.
	const markStopped = () => {
		root.classList.toggle(
			'is-marquee-stopped',
			motion.isRotatable() && motion.isPaused() && ! pressed
		);
	};

	// Brings the page up to date with the state of the movement: the copies,
	// the classes the stylesheet reads, the pause button and its name.
	const sync = () => {
		const movable = motion.isRotatable();
		const button = root.querySelector( '[data-wpdefcs-rotation]' );
		const paused = motion.isPaused();

		if ( movable ) {
			addClones();
		} else {
			stopLoop();
			removeClones();
		}

		root.classList.toggle( 'is-marquee', movable );
		root.classList.toggle( 'is-rotatable', movable );
		root.classList.toggle( 'is-rotating', motion.isRunning() );
		root.classList.toggle( 'is-rotation-paused', paused );
		markStopped();

		if ( movable ) {
			// Both ends of the row are open: nothing is fading at a straight edge.
			root.classList.remove( 'is-at-start', 'is-at-end' );
		}

		const label = paused
			? button?.dataset.labelPlay
			: button?.dataset.labelPause;

		if ( label ) {
			button.setAttribute( 'aria-label', label );
		}

		// A row that keeps moving is not announced; one that cannot move is a
		// plain row, and says where it is when the visitor moves it.
		root.querySelector( '[data-wpdefcs-live]' )?.setAttribute(
			'aria-live',
			movable ? 'off' : 'polite'
		);

		if ( motion.isRunning() ) {
			startLoop();
		} else {
			stopLoop();
		}
	};

	// Before the protections hear the press, so that the row is known to be held
	// when it stops. The release can come anywhere on the page, or never as such
	// (the browser takes the pointer for a scroll and cancels it).
	root.addEventListener(
		'pointerdown',
		() => {
			pressed = true;
		},
		{ signal, capture: true }
	);
	[ 'pointerup', 'pointercancel' ].forEach( ( type ) =>
		root.ownerDocument.addEventListener(
			type,
			() => {
				if ( pressed ) {
					pressed = false;
					markStopped();
				}
			},
			{ signal, capture: true }
		)
	);

	const detachProtections = attachProtections( root, win, motion, {
		mobile: '1' === root.dataset.marqueeMobile,
		alsoStopBy: [ 'wheel', 'touchstart' ],
		// Tab only walks through the cards (and back to the button): it is the
		// way to read them, and it stops the row by the focus, not for good.
		ignoreKeys: [ 'Tab', ...MODIFIER_KEYS ],
	} );

	motion.onChange( sync );
	root.addEventListener(
		'click',
		( event ) => {
			if ( event.target.closest?.( '[data-wpdefcs-rotation]' ) ) {
				motion.toggle();
			}
		},
		{ signal }
	);

	const observer = new win.ResizeObserver( checkFit );

	observer.observe( track );
	checkFit();
	sync();

	return () => {
		abort.abort();
		observer.disconnect();
		detachProtections();
		stopLoop();
		removeClones();
		motion.destroy();
		root.classList.remove(
			'is-marquee',
			'is-rotatable',
			'is-rotating',
			'is-rotation-paused',
			'is-marquee-stopped'
		);
	};
}
