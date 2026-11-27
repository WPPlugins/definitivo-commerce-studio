/**
 * The "Add to cart" buttons of the Product Grid: adds the product without
 * reloading, says so over the card, and tells the rest of the page the cart
 * changed.
 *
 * Only buttons the server marked are taken over: data-product-id on simple
 * products that can be bought and are in stock, and data-quick-buy on variable
 * ones when the grid has the quick buy on. The rest keep their link, and so
 * does every button for a visitor without this script. After an error the link
 * is never followed on its own, so a product is never added twice.
 *
 * A variable product is bought through the quick buy dialog, a piece shared
 * with the other blocks that sell: it is loaded by import() at the first click
 * and by no other code (the editor never reaches it).
 *
 * One listener serves every grid of the page, and the cards a tab or "Load
 * more" brings later: it is on the document, not on the cards.
 */
import { createCart } from '../../view/cart';

const ROOT = '.wpdefcs-product-grid';
const BUTTON = `${ ROOT }__button[data-product-id]`;
const QUICK_BUTTON = `${ ROOT }__button[data-quick-buy]`;
const CARD = `${ ROOT }__item`;

// How long a message stays over the card. Screen readers have heard it by then.
const MESSAGE_TIME = 8000;

/**
 * The words of the quick buy dialog, which the server puts on the grid's root.
 *
 * @param {Element} root The grid.
 * @return {Object|null} The words, or null when the grid has none.
 */
function getQuickTexts( root ) {
	try {
		return JSON.parse( root.dataset.quickTexts ) || null;
	} catch {
		return null;
	}
}

/**
 * @param {Document} doc The page.
 * @param {Window}   win Its window.
 * @return {(() => void)|null} Cleanup, or null when the browser cannot buy here.
 */
export function attachPurchase( doc, win ) {
	if ( ! win.fetch ) {
		return null;
	}

	// One client for the page: the nonce belongs to the visitor's session, not
	// to a grid.
	let cart = null;
	const timers = new Map();

	const getCart = ( root ) => {
		cart ??= createCart( {
			api: root.dataset.cartApi,
			fetch: win.fetch.bind( win ),
		} );

		return cart;
	};

	// Says a message in the live region of the button's card and, after a
	// purchase, offers the link to the cart.
	const say = ( button, root, text, hasLink ) => {
		const region = button
			.closest( CARD )
			?.querySelector( '[data-wpdefcs-cart-status]' );

		if ( ! region ) {
			return;
		}

		win.clearTimeout( timers.get( region ) );
		timers.set(
			region,
			win.setTimeout( () => {
				region.replaceChildren();
				timers.delete( region );
			}, MESSAGE_TIME )
		);
		region.replaceChildren( text );

		if ( hasLink && root.dataset.cartUrl ) {
			const anchor = doc.createElement( 'a' );

			anchor.href = root.dataset.cartUrl;
			anchor.textContent = root.dataset.cartView;
			region.append( ' ', anchor );
		}
	};

	// What the rest of the page listens to: the Cart and Mini-Cart blocks, and
	// a classic theme's cart fragments.
	const announceToPage = () => {
		doc.body.dispatchEvent(
			new win.CustomEvent( 'wc-blocks_added_to_cart', {
				bubbles: true,
				cancelable: true,
				detail: { preserveCartData: false },
			} )
		);

		win.jQuery?.( doc.body ).trigger( 'wc_fragment_refresh' );
	};

	const buy = async ( button, root ) => {
		// A second click while one is on its way is ignored.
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
			say( button, root, root.dataset.cartAdded, true );
			announceToPage();
		} else {
			say(
				button,
				root,
				result.message || root.dataset.cartError,
				false
			);
		}
	};

	// The dialog of a variable product. Anything that goes wrong lets the button
	// do what it always did: take the visitor to the product.
	const openQuickBuy = async ( button, root, texts ) => {
		if ( 'true' === button.getAttribute( 'aria-busy' ) ) {
			return;
		}

		button.setAttribute( 'aria-busy', 'true' );

		try {
			const quick = await import( '../../view/quick-buy' );
			const data = await quick.loadProduct( {
				api: root.dataset.cartApi,
				productId: Number( button.dataset.quickBuy ),
				fetch: win.fetch.bind( win ),
			} );

			if ( ! data ) {
				win.location.href = button.href;

				return;
			}

			quick.openQuickBuy( {
				root,
				prefix: ROOT.slice( 1 ),
				win,
				opener: button,
				data,
				texts,
				cart: getCart( root ),
				error: root.dataset.cartError,
				onAdded: ( opener ) => {
					say( opener, root, root.dataset.cartAdded, true );
					announceToPage();
				},
			} );
		} catch {
			win.location.href = button.href;
		} finally {
			button.removeAttribute( 'aria-busy' );
		}
	};

	const onClick = ( event ) => {
		const button = event.target.closest?.(
			`${ BUTTON }, ${ QUICK_BUTTON }`
		);
		const root = button?.closest( ROOT );

		// A click with a key held or another button opens the link as the
		// visitor asked.
		if (
			! root?.dataset.cartApi ||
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
			const texts = getQuickTexts( root );

			// Without the words of the dialog the button keeps its link.
			if ( texts ) {
				event.preventDefault();
				openQuickBuy( button, root, texts );
			}

			return;
		}

		event.preventDefault();
		buy( button, root );
	};

	doc.addEventListener( 'click', onClick );

	return () => {
		doc.removeEventListener( 'click', onClick );
		timers.forEach( ( timer ) => win.clearTimeout( timer ) );
		timers.clear();
	};
}
