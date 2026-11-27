/**
 * Visitor script of the Product Hero: the one thing it does is add the product
 * to the cart without reloading, when the main button buys (decision 0008).
 *
 * Without it the button is the WooCommerce link that adds the product and
 * reloads the page; the page is complete and the same for everyone. The server
 * only puts this script on a page whose Hero has such a button, and marks the
 * button with data-product-id; every other button keeps its link.
 *
 * A variable product is bought through the quick buy dialog: the server marks
 * the button with data-quick-buy and puts the words of the dialog in the root.
 * The dialog is a piece shared with the other blocks that sell, loaded by import()
 * at the first click and by no other code (the editor never reaches it).
 *
 * It is also what starts the countdown, which waits for the page to load: a
 * piece of its own, loaded by import() only for a page that has one.
 */
import { createCart } from '../../view/cart';

const ROOT = '.wpdefcs-product-hero';
const BUTTON = `${ ROOT }__button[data-product-id]`;
const QUICK_BUTTON = `${ ROOT }__button[data-quick-buy]`;

// How long a message stays under the buttons. Screen readers have heard it by then.
const MESSAGE_TIME = 8000;

// One client for the page: the nonce belongs to the visitor's session, not to a block.
let cart = null;
const timers = new WeakMap();

/**
 * Says a message in the live region of the block and, after a purchase, offers
 * the link to the cart.
 *
 * @param {Element} root    The block's element.
 * @param {string}  text    The message.
 * @param {boolean} hasLink Whether the link to the cart follows it.
 */
function say( root, text, hasLink ) {
	const region = root.querySelector( '[data-wpdefcs-cart-status]' );

	if ( ! region ) {
		return;
	}

	clearTimeout( timers.get( region ) );
	timers.set(
		region,
		setTimeout( () => region.replaceChildren(), MESSAGE_TIME )
	);
	// The words go in a note of their own: the region is the line under the
	// buttons, and the note is the box drawn in it.
	const note = document.createElement( 'span' );

	note.className = 'wpdefcs-product-hero__note';
	note.append( text );
	// What the note is about, for its drawing: a purchase has a check.
	region.dataset.state = hasLink ? 'added' : 'error';

	if ( hasLink && root.dataset.cartUrl ) {
		const anchor = document.createElement( 'a' );

		anchor.href = root.dataset.cartUrl;
		anchor.textContent = root.dataset.cartView;
		note.append( ' ', anchor );
	}

	region.replaceChildren( note );
}

// What the rest of the page listens to: the Cart and Mini-Cart blocks, and a
// classic theme's cart fragments.
function announceToPage() {
	document.body.dispatchEvent(
		new window.CustomEvent( 'wc-blocks_added_to_cart', {
			bubbles: true,
			cancelable: true,
			detail: { preserveCartData: false },
		} )
	);

	window.jQuery?.( document.body ).trigger( 'wc_fragment_refresh' );
}

function getCart( root ) {
	cart ??= createCart( {
		api: root.dataset.cartApi,
		fetch: window.fetch.bind( window ),
	} );

	return cart;
}

/**
 * The dialog of a variable product. Anything that goes wrong lets the button do
 * what it always did: take the visitor to the product.
 *
 * @param {Element} button The button that was clicked.
 * @param {Element} root   The block's element.
 * @param {Object}  texts  The words of the dialog, from the root.
 */
async function openQuickBuy( button, root, texts ) {
	if ( 'true' === button.getAttribute( 'aria-busy' ) ) {
		return;
	}

	button.setAttribute( 'aria-busy', 'true' );

	try {
		const quick = await import( '../../view/quick-buy' );
		const data = await quick.loadProduct( {
			api: root.dataset.cartApi,
			productId: Number( button.dataset.quickBuy ),
			fetch: window.fetch.bind( window ),
		} );

		if ( ! data ) {
			window.location.href = button.href;

			return;
		}

		quick.openQuickBuy( {
			root,
			prefix: ROOT.slice( 1 ),
			win: window,
			opener: button,
			data,
			texts,
			cart: getCart( root ),
			error: root.dataset.cartError,
			onAdded: () => {
				say( root, root.dataset.cartAdded, true );
				announceToPage();
			},
		} );
	} catch {
		window.location.href = button.href;
	} finally {
		button.removeAttribute( 'aria-busy' );
	}
}

async function buy( button, root ) {
	// Never the link: it would add the product and reload. A second click while
	// one is on its way is ignored.
	if ( 'true' === button.getAttribute( 'aria-busy' ) ) {
		return;
	}

	button.setAttribute( 'aria-busy', 'true' );
	button.setAttribute( 'aria-disabled', 'true' );

	const result = await getCart( root ).addItem(
		Number( button.dataset.productId )
	);

	button.removeAttribute( 'aria-busy' );
	button.removeAttribute( 'aria-disabled' );

	if ( result.ok ) {
		say( root, root.dataset.cartAdded, true );
		announceToPage();
	} else {
		say( root, result.message || root.dataset.cartError, false );
	}
}

document.addEventListener( 'click', ( event ) => {
	const button = event.target.closest?.( `${ BUTTON }, ${ QUICK_BUTTON }` );
	const root = button?.closest( ROOT );

	// A click with a key held or another button opens the link as the visitor asked.
	if (
		! root?.dataset.cartApi ||
		! window.fetch ||
		event.defaultPrevented ||
		0 !== event.button ||
		event.metaKey ||
		event.ctrlKey ||
		event.shiftKey ||
		event.altKey
	) {
		return;
	}

	if ( button.matches( QUICK_BUTTON ) ) {
		let texts = null;

		try {
			texts = JSON.parse( root.dataset.quickTexts );
		} catch {}

		// Without the words of the dialog the button keeps its link.
		if ( texts ) {
			event.preventDefault();
			openQuickBuy( button, root, texts );
		}

		return;
	}

	event.preventDefault();
	buy( button, root );
} );

// The piece that comes after the page has loaded (decision 0015): the countdown,
// for any page that has one. Nothing is asked of the network before the load.
function route() {
	if ( document.querySelector( '[data-sale-end]' ) ) {
		import( './view/countdown' )
			.then( ( piece ) => piece.start() )
			.catch( () => {} );
	}
}

if ( 'complete' === document.readyState ) {
	route();
} else {
	window.addEventListener( 'load', route, { once: true } );
}
