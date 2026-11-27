/**
 * The "Add to cart" buttons of one row: adds the product without reloading,
 * says so, and tells the rest of the page the cart changed.
 *
 * Only buttons the server marked with data-product-id (simple products that
 * can be bought and are in stock) are taken over; the rest keep their link.
 * After an error the link is never followed on its own, so a product is
 * never added twice.
 */
import { createCart } from '../../../view/cart';

const ROOT = 'wpdefcs-product-scrolling';
const BUTTON = `.${ ROOT }__button[data-product-id]`;
const QUICK_BUTTON = `.${ ROOT }__button[data-quick-buy]`;
// A card of the row, or the large card of the featured layout, which is not one
// of the row's slides but has its own button and message.
const CARD = `.${ ROOT }__item, .${ ROOT }__featured-item`;
const ANY_BUTTON = `.${ ROOT }__button`;

// How long a message stays over the card. Screen readers have heard it by then.
const MESSAGE_TIME = 8000;

/**
 * @param {Element} root          The block's element.
 * @param {Window}  win           Its window.
 * @param {Object}  options
 * @param {Object}  options.texts Words of the quick buy dialog, from the page;
 *                                without them a variable product keeps its link.
 * @return {(() => void)|null} Cleanup, or null when the block does not add to
 * the cart here.
 */
export function attachPurchase( root, win, { texts = null } = {} ) {
	const { cartApi, cartUrl, cartAdded, cartView, cartError } = root.dataset;

	if ( ! cartApi || ! win.fetch ) {
		return null;
	}

	const cart = createCart( {
		api: cartApi,
		fetch: win.fetch.bind( win ),
	} );

	// The message of each card, and when it goes away.
	const timers = new Map();

	// Says a message over the card of a button and, when the click came from a
	// copy of the card (the loop), over the copy too: the original may be out of
	// view. The copy's place is not a live region.
	const say = ( button, text, { link = false, copy = null } = {} ) => {
		const regions = [ button.closest( CARD ), copy ].flatMap( ( card ) => {
			const region = card?.querySelector( '[data-wpdefcs-cart-status]' );

			return region ? [ region ] : [];
		} );

		regions.forEach( ( region ) => {
			win.clearTimeout( timers.get( region ) );
			timers.set(
				region,
				win.setTimeout( () => region.replaceChildren(), MESSAGE_TIME )
			);
			region.replaceChildren( text );

			if ( link && cartUrl ) {
				const anchor = root.ownerDocument.createElement( 'a' );

				anchor.href = cartUrl;
				anchor.textContent = cartView;
				region.append( ' ', anchor );
			}
		} );
	};

	// What the rest of the page listens to: the Cart and Mini-Cart blocks, and
	// a classic theme's cart fragments.
	const announceToPage = () => {
		const body = root.ownerDocument.body;

		body.dispatchEvent(
			new win.CustomEvent( 'wc-blocks_added_to_cart', {
				bubbles: true,
				cancelable: true,
				detail: { preserveCartData: false },
			} )
		);

		win.jQuery?.( body ).trigger( 'wc_fragment_refresh' );
	};

	// A variable product opens the dialog, whose module comes at the first click.
	// Anything that goes wrong lets the button do what it always did: take the
	// visitor to the product.
	const openQuickBuy = async ( button, copy = null ) => {
		button.setAttribute( 'aria-busy', 'true' );

		try {
			const quick = await import( '../../../view/quick-buy' );
			const data = await quick.loadProduct( {
				api: cartApi,
				productId: Number( button.dataset.quickBuy ),
				fetch: win.fetch.bind( win ),
			} );

			if ( ! data ) {
				win.location.href = button.href;

				return;
			}

			quick.openQuickBuy( {
				root,
				win,
				opener: button,
				data,
				texts,
				cart,
				error: cartError,
				onAdded: ( opener ) => {
					say( opener, cartAdded, { link: true, copy } );
					announceToPage();
				},
			} );
		} catch {
			win.location.href = button.href;
		} finally {
			button.removeAttribute( 'aria-busy' );
		}
	};

	// The card a click was on, when it is a copy of the loop, and the button of
	// the original card that stands for the one clicked. A copy keeps its links;
	// only the purchase goes to the original, found by the product's index.
	const originalOf = ( target ) => {
		const copy = target.closest?.( '[data-wpdefcs-clone]' );
		const clicked = target.closest?.( ANY_BUTTON );

		if ( ! copy || ! clicked || ! copy.contains( clicked ) ) {
			return null;
		}

		const button = root.querySelector(
			`.${ ROOT }__item:not([data-wpdefcs-clone])[data-index="${ copy.dataset.index }"] .${ ROOT }__button`
		);

		return button?.matches( `${ BUTTON }, ${ QUICK_BUTTON }` )
			? { copy, button }
			: null;
	};

	const isPlainClick = ( event ) =>
		! event.defaultPrevented &&
		0 === event.button &&
		! ( event.metaKey || event.ctrlKey || event.shiftKey || event.altKey );

	const buy = async ( button, copy = null ) => {
		// Never the link: it would add the product and reload.
		if ( 'true' === button.getAttribute( 'aria-busy' ) ) {
			return;
		}

		button.setAttribute( 'aria-busy', 'true' );
		button.setAttribute( 'aria-disabled', 'true' );

		const result = await cart.addItem( Number( button.dataset.productId ) );

		button.removeAttribute( 'aria-busy' );
		button.removeAttribute( 'aria-disabled' );

		if ( result.ok ) {
			say( button, cartAdded, { link: true, copy } );
			announceToPage();
		} else {
			say( button, result.message || cartError, { copy } );
		}
	};

	const onClick = ( event ) => {
		if ( ! isPlainClick( event ) ) {
			return;
		}

		// A copy of the loop hands its purchase to the original card.
		const relayed = originalOf( event.target );
		const target = relayed
			? relayed.button
			: event.target.closest?.( `${ BUTTON }, ${ QUICK_BUTTON }` );

		if ( ! target ) {
			return;
		}

		if ( target.matches( QUICK_BUTTON ) ) {
			// Without the words of the dialog the button keeps its link.
			if ( ! texts ) {
				return;
			}

			event.preventDefault();
			openQuickBuy( target, relayed?.copy ?? null );

			return;
		}

		event.preventDefault();
		buy( target, relayed?.copy ?? null );
	};

	root.addEventListener( 'click', onClick );

	return () => {
		root.removeEventListener( 'click', onClick );
		timers.forEach( ( timer ) => win.clearTimeout( timer ) );
	};
}
