/**
 * The cards of the "Recently viewed" source, drawn for the visitor (SCR-003,
 * decision 0013).
 *
 * Loaded on demand: view.js asks for it only for a block that carries the
 * signed data. The page holds the other source, or a hidden block, and is the
 * same for every visitor. Here the visitor's history, kept only in this browser
 * by the script that records visits, is sent to the site as a list of product
 * IDs; the answer is the block drawn with those products, and it takes the
 * place of the children of the block.
 */

// The key of the history, as the script that records visits writes it.
const KEY = 'wpdefcs_recently_viewed';

// Each item of the history is kept for 30 days.
const AGE = 30 * 24 * 60 * 60 * 1000;

// Products asked for at most, and at least for a row to be worth drawing.
const MAX = 24;
const MIN = 2;

const TRACK = '.wpdefcs-product-scrolling__track';

// The most the swap waits for the visitor to leave the block (milliseconds).
const WAIT = 10000;

/**
 * The product IDs of the history, the latest first, without the product of the
 * page and without what is too old. With a consent plugin that does not allow
 * the category, there is none; nor is there while the site has such a plugin
 * and it cannot answer yet.
 *
 * @param {Window}  win             Window of the page.
 * @param {number}  reference       Product of the page, or 0.
 * @param {string}  category        Consent category of the history.
 * @param {boolean} consentExpected Whether the site has a consent plugin.
 * @return {number[]} IDs.
 */
export function readHistory(
	win,
	reference,
	category = 'preferences',
	consentExpected = false
) {
	let list = [];
	const canAnswer = 'function' === typeof win.wp_has_consent;

	if ( canAnswer ? ! win.wp_has_consent( category ) : consentExpected ) {
		// The visitor said no: what an earlier visit kept goes. With no answer
		// yet, the history stays as it is, unread.
		if ( canAnswer ) {
			forgetHistory( win );
		}

		return [];
	}

	try {
		list = JSON.parse( win.localStorage.getItem( KEY ) || '[]' );
	} catch {
		return [];
	}

	const now = Date.now();
	const kept = ( Array.isArray( list ) ? list : [] ).filter(
		( item ) => item && item.id > 0 && now - item.t < AGE
	);

	// What is too old leaves the browser when the history is read, not only
	// when another product is opened.
	if ( Array.isArray( list ) && kept.length !== list.length ) {
		try {
			if ( kept.length ) {
				win.localStorage.setItem( KEY, JSON.stringify( kept ) );
			} else {
				win.localStorage.removeItem( KEY );
			}
		} catch {}
	}

	const ids = kept
		.filter( ( item ) => item.id !== reference )
		.map( ( item ) => Number( item.id ) );

	return [ ...new Set( ids ) ].slice( 0, MAX );
}

/**
 * Takes the history out of the browser.
 *
 * @param {Window} win Window of the page.
 */
export function forgetHistory( win ) {
	try {
		win.localStorage.removeItem( KEY );
	} catch {}
}

/**
 * Waits until the consent plugin of the site can answer: its script may come
 * after this one, and the history is not read before it says the visitor
 * allows it. It is there once the page has loaded; a site without such a
 * plugin does not wait.
 *
 * @param {Window}  win             Window of the page.
 * @param {boolean} consentExpected Whether the site has a consent plugin.
 * @return {Promise<void>} Resolves when the history can be asked for.
 */
export function untilConsentAnswers( win, consentExpected ) {
	if (
		! consentExpected ||
		'function' === typeof win.wp_has_consent ||
		'complete' === win.document.readyState
	) {
		return Promise.resolve();
	}

	return new Promise( ( resolve ) =>
		win.addEventListener( 'load', () => resolve(), { once: true } )
	);
}

/**
 * Puts the block that the site drew in the place of the one on the page,
 * without replacing the block's own element, which the Interactivity API has
 * already taken: its children are swapped, and its class, style, data and aria
 * attributes are copied.
 *
 * @param {Element} root The block on the page.
 * @param {Element} next The block the site drew.
 */
function swap( root, next ) {
	const trackId = root.querySelector( TRACK )?.id;

	root.className = next.className;

	if ( next.hasAttribute( 'style' ) ) {
		root.setAttribute( 'style', next.getAttribute( 'style' ) );
	} else {
		root.removeAttribute( 'style' );
	}

	// What the page had and the drawn block does not: the signed data.
	root.getAttributeNames()
		.filter(
			( name ) =>
				name.startsWith( 'data-' ) && ! next.hasAttribute( name )
		)
		.forEach( ( name ) => root.removeAttribute( name ) );
	next.getAttributeNames()
		.filter( ( name ) => /^(data|aria)-/.test( name ) )
		.forEach( ( name ) =>
			root.setAttribute( name, next.getAttribute( name ) )
		);

	root.replaceChildren(
		...[ ...next.childNodes ].map( ( node ) =>
			root.ownerDocument.importNode( node, true )
		)
	);

	// The site numbers the rows of its own answer from one: the row keeps the id
	// the page gave it, which no other row has.
	const track = root.querySelector( TRACK );

	if ( trackId && track && track.id !== trackId ) {
		const drawn = track.id;

		track.id = trackId;
		root.querySelectorAll( '[aria-controls]' ).forEach( ( element ) => {
			if ( element.getAttribute( 'aria-controls' ) === drawn ) {
				element.setAttribute( 'aria-controls', trackId );
			}
		} );
	}
}

/**
 * Whether the visitor is using the block: the focus is in it, or the dialog of
 * the quick buy is open.
 *
 * @param {Element} root The block.
 * @return {boolean} Whether to leave the block as it is.
 */
function isInUse( root ) {
	return (
		root.contains( root.ownerDocument.activeElement ) ||
		!! root.querySelector( 'dialog[open]' )
	);
}

/**
 * Waits for the focus to leave the block, once and for as long as WAIT says.
 *
 * @param {Element} root The block.
 * @param {Window}  win  Window of the page.
 * @return {Promise<boolean>} True when the block is free, false when the wait
 *                            ran out and the page stays as it is.
 */
function untilFree( root, win ) {
	if ( ! isInUse( root ) ) {
		return Promise.resolve( true );
	}

	return new Promise( ( resolve ) => {
		const finish = ( free ) => {
			win.clearTimeout( timer );
			root.removeEventListener( 'focusout', onFocusOut );
			resolve( free );
		};
		const onFocusOut = ( event ) => {
			if (
				! root.contains( event.relatedTarget ) &&
				! root.querySelector( 'dialog[open]' )
			) {
				finish( true );
			}
		};
		const timer = win.setTimeout( () => finish( false ), WAIT );

		root.addEventListener( 'focusout', onFocusOut );
	} );
}

/**
 * @param {Element}                                         root           The block on the page.
 * @param {(root: Element, options: Object) => Object|null} createCarousel Makes the controller of a row.
 * @param {Object}                                          options        What the page gives createCarousel().
 * @param {Object}                                          state          The controller of the row now, in
 *                                                                         state.carousel.
 * @return {Promise<void>} Resolves when the visitor's cards are in place, or
 *                         when there is nothing to change.
 */
export async function recentlyViewed( root, createCarousel, options, state ) {
	const win = root.ownerDocument.defaultView;
	const {
		wpdefcsRecent: block,
		wpdefcsSig: sig,
		wpdefcsRecentUrl: url,
	} = root.dataset;
	let reference = 0;
	let category;

	try {
		const data = JSON.parse( block );

		reference = Number( data.r ) || 0;
		category = data.c || undefined;
	} catch {
		return;
	}

	const consentExpected = '1' === root.dataset.wpdefcsConsent;

	// Consent taken back on this page: the history leaves the browser, and the
	// block goes back to what the page had for every visitor.
	let revoked = false;
	let before = null;
	let wasHidden = false;

	win.document.addEventListener(
		'wp_listen_for_consent_change',
		( event ) => {
			if ( 'deny' !== event.detail?.[ category || 'preferences' ] ) {
				return;
			}

			revoked = true;
			forgetHistory( win );

			if ( before ) {
				state.carousel?.destroy();
				swap( root, before );
				root.toggleAttribute( 'hidden', wasHidden );
				state.carousel = wasHidden
					? null
					: createCarousel( root, options );
				before = null;
			}
		}
	);

	await untilConsentAnswers( win, consentExpected );

	const ids = readHistory( win, reference, category, consentExpected );

	if ( ids.length < MIN || ! url || ! win.fetch ) {
		return;
	}

	wasHidden = root.hasAttribute( 'hidden' );

	// The row keeps the height it has until the cards are in, so the page below
	// does not move.
	if ( ! wasHidden ) {
		root.style.minHeight = `${ root.offsetHeight }px`;
	}

	try {
		const response = await win.fetch( url, {
			method: 'POST',
			credentials: 'omit',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify( { ids, block, sig } ),
		} );
		const data = response.ok ? await response.json() : null;

		// Fewer products than a row needs: the page keeps what it has.
		if ( ! data || data.count < MIN ) {
			return;
		}

		const next = new win.DOMParser().parseFromString(
			data.html,
			'text/html'
		).body.firstElementChild;

		if ( ! next ) {
			return;
		}

		// A visitor who is using the block (the focus in a card, the quick buy open)
		// is not interrupted: the swap waits for the focus to leave, or does not
		// happen. The focus is never moved.
		if ( ! ( await untilFree( root, win ) ) || revoked ) {
			return;
		}

		state.carousel?.destroy();

		// What the page had, to put back if the visitor takes the consent back.
		before = root.cloneNode( true );
		before.style.minHeight = '';

		if ( ! before.getAttribute( 'style' ) ) {
			before.removeAttribute( 'style' );
		}

		swap( root, next );

		// A hidden block shows only if it is wholly below the part of the page in
		// view: showing it above would push what the visitor reads. Measured with
		// the cards in, before anything is painted.
		if ( wasHidden ) {
			root.removeAttribute( 'hidden' );

			if ( root.getBoundingClientRect().top < win.innerHeight ) {
				root.setAttribute( 'hidden', '' );

				return;
			}
		}

		state.carousel = createCarousel( root, options );
	} catch {
		// No route, no network: the page keeps what it has.
	} finally {
		root.style.minHeight = '';
	}
}
