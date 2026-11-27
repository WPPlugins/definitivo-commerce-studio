/**
 * What starts and stops the movement of a Product Scrolling row, shared by the
 * automatic rotation and the marquee.
 *
 * The movement runs only while nothing asks it to stop. Each thing that asks is
 * a reason: the visitor's hover and focus pause it for as long as they last, an
 * interaction or the pause button stops it until the visitor starts it again,
 * and the rest (reduced motion, a small screen with the movement off, a row
 * that fits, a row out of view or a hidden page) keep it from running at all.
 */

// Reasons that mean the row should not rotate here at all, so the pause
// button is not shown either.
const STRUCTURAL = [ 'reduced', 'mobile', 'fitted' ];

// Reasons the visitor ends by pressing "start".
const STOPPED_BY_VISITOR = [ 'user', 'interaction' ];

// What "start" also ends: the pointer and the focus are still on the button
// that was just pressed, and pressing it is the visitor's own choice to rotate.
// They count again when the pointer or the focus reaches something else.
const ENDED_BY_START = [ ...STOPPED_BY_VISITOR, 'hover', 'focus' ];

const MOBILE = '(max-width: 599px)';

// Keys that do nothing by themselves: pressed alone, a modifier is no interaction.
export const MODIFIER_KEYS = [ 'Shift', 'Control', 'Alt', 'Meta' ];
const REDUCED_MOTION = '(prefers-reduced-motion: reduce)';

/**
 * The reasons that hold a movement, and the listeners that hear of a change.
 * It has no idea of the page or of what moves.
 *
 * @param {string[]} initial Reasons that hold it from the start.
 * @return {Object} Controller.
 */
export function createMotion( initial = [] ) {
	const reasons = new Set( initial );
	const listeners = [];

	const changed = () => listeners.forEach( ( listener ) => listener() );

	const control = {
		isRunning: () => 0 === reasons.size,

		// Whether moving is possible here, as opposed to paused for now.
		isRotatable: () =>
			! STRUCTURAL.some( ( reason ) => reasons.has( reason ) ),

		// Whether the visitor stopped it, and can start it again.
		isPaused: () =>
			STOPPED_BY_VISITOR.some( ( reason ) => reasons.has( reason ) ),

		has: ( reason ) => reasons.has( reason ),

		set( reason, on ) {
			if ( on === reasons.has( reason ) ) {
				return;
			}

			if ( on ) {
				reasons.add( reason );
			} else {
				reasons.delete( reason );
			}

			changed();
		},

		// The pause button: starts it after the visitor stopped it, or stops it.
		toggle() {
			if ( control.isPaused() ) {
				ENDED_BY_START.forEach( ( reason ) =>
					reasons.delete( reason )
				);
			} else {
				reasons.add( 'user' );
			}

			changed();
		},

		// Listeners run in the order they were added.
		onChange: ( listener ) => listeners.push( listener ),

		destroy() {
			listeners.length = 0;
		},
	};

	return control;
}

/**
 * Connects a movement to the page: what the visitor does and what the
 * browser says.
 *
 * @param {Element}  root               The block's element.
 * @param {Window}   win                Window of the page.
 * @param {Object}   rotation           From createMotion() or createRotation().
 * @param {Object}   options
 * @param {boolean}  options.mobile     Whether it moves on a small screen.
 * @param {string[]} options.alsoStopBy More events of the row that end the
 *                                      movement until the visitor starts it
 *                                      (the marquee: the wheel and touch).
 * @param {string[]} options.ignoreKeys Keys that are not an interaction (the
 *                                      marquee: Tab, which only walks through
 *                                      the cards, and the modifier keys alone).
 * @return {() => void} Removes what it added.
 */
export function attachProtections(
	root,
	win,
	rotation,
	{ mobile, alsoStopBy = [], ignoreKeys = [] }
) {
	const doc = root.ownerDocument;
	const abort = new AbortController();
	const { signal } = abort;
	const watchers = [];

	// Reduced motion and small screens: asked of the browser, and followed.
	const watch = ( query, reason, isOn ) => {
		const list = win.matchMedia?.( query );

		if ( ! list ) {
			return;
		}

		const sync = () => rotation.set( reason, isOn( list.matches ) );

		sync();
		list.addEventListener( 'change', sync, { signal } );
		watchers.push( list );
	};

	watch( REDUCED_MOTION, 'reduced', ( matches ) => matches );
	watch( MOBILE, 'mobile', ( matches ) => matches && ! mobile );

	// The pause button is the visitor's own choice: it never counts as an
	// interaction that stops the rotation.
	const isToggle = ( event ) =>
		!! event.target.closest?.( '[data-wpdefcs-rotation]' );
	const interact = ( event ) => {
		if ( ! isToggle( event ) ) {
			rotation.set( 'interaction', true );
		}
	};

	root.addEventListener( 'mouseenter', () => rotation.set( 'hover', true ), {
		signal,
	} );
	// After "start" the pointer is still over the button, which has no new
	// "enter" to tell: reaching any other element of the row pauses it again.
	root.addEventListener(
		'mouseover',
		( event ) => {
			if ( ! isToggle( event ) ) {
				rotation.set( 'hover', true );
			}
		},
		{ signal }
	);
	root.addEventListener( 'mouseleave', () => rotation.set( 'hover', false ), {
		signal,
	} );
	root.addEventListener( 'focusin', () => rotation.set( 'focus', true ), {
		signal,
	} );
	root.addEventListener(
		'focusout',
		( event ) => {
			if ( ! root.contains( event.relatedTarget ) ) {
				rotation.set( 'focus', false );
			}
		},
		{ signal }
	);
	alsoStopBy.forEach( ( type ) =>
		root.addEventListener( type, interact, { signal, passive: true } )
	);
	root.addEventListener( 'pointerdown', interact, { signal, capture: true } );
	root.addEventListener(
		'keydown',
		( event ) => {
			if ( ! ignoreKeys.includes( event.key ) ) {
				interact( event );
			}
		},
		{ signal, capture: true }
	);
	doc.addEventListener(
		'visibilitychange',
		() => rotation.set( 'hidden', doc.hidden ),
		{ signal }
	);
	rotation.set( 'hidden', doc.hidden );

	// Only a row in view rotates.
	let observer = null;

	if ( win.IntersectionObserver ) {
		rotation.set( 'offscreen', true );
		observer = new win.IntersectionObserver(
			( entries ) =>
				rotation.set(
					'offscreen',
					! entries[ entries.length - 1 ].isIntersecting
				),
			{ threshold: 0.3 }
		);
		observer.observe( root );
	}

	return () => {
		abort.abort();
		observer?.disconnect();
		watchers.length = 0;
	};
}
