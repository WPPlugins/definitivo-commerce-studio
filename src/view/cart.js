/**
 * Adding a product to the cart without leaving the page, through the
 * WooCommerce Store API.
 *
 * The visitor's own session cookie is the cart; no cart token is used, so the
 * cart is the one the Mini-Cart and the Cart show. The Store API asks for a
 * nonce on writes. It is never in the page (a cached page would hand out a
 * stale one): the first purchase asks for it with a read of the cart, and
 * every response brings the next. The check is never turned off.
 *
 * Nothing here touches the page: the caller owns the DOM and the fetch. It is
 * shared by the blocks that buy (decision 0007), and knows nothing of any of
 * them.
 */

const NONCE_HEADER = 'Nonce';

// Answers that mean the nonce was refused.
const REFUSED = [ 401, 403 ];

/**
 * The words of a message that may hold markup, as plain text.
 *
 * @param {string} message Message from the Store API.
 * @return {string} Plain text.
 */
export function toPlainText( message ) {
	if ( 'string' !== typeof message || ! message ) {
		return '';
	}

	const doc = new window.DOMParser().parseFromString( message, 'text/html' );

	return ( doc.body.textContent || '' ).trim();
}

/**
 * @param {Object}                                          args
 * @param {string}                                          args.api   URL of the Store API, such as ".../wc/store/v1/".
 * @param {(url: string, init?: Object) => Promise<Object>} args.fetch The fetch to use.
 * @return {{addItem: (id: number, variation?: Object[]) => Promise<{ok: boolean, message: string}>}} Client.
 */
export function createCart( { api, fetch } ) {
	let nonce = null;

	const remember = ( response ) => {
		const next = response.headers?.get( NONCE_HEADER );

		if ( next ) {
			nonce = next;
		}
	};

	// A read of the cart: its answer carries the nonce.
	const refreshNonce = async () => {
		nonce = null;

		const response = await fetch( `${ api }cart`, {
			credentials: 'same-origin',
		} );

		remember( response );

		return !! nonce;
	};

	const post = async ( id, variation ) => {
		const response = await fetch( `${ api }cart/add-item`, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				[ NONCE_HEADER ]: nonce,
			},
			body: JSON.stringify(
				variation ? { id, quantity: 1, variation } : { id, quantity: 1 }
			),
		} );

		remember( response );

		return response;
	};

	const readMessage = async ( response ) => {
		try {
			return toPlainText( ( await response.json() )?.message );
		} catch {
			return '';
		}
	};

	return {
		/**
		 * Adds one unit of a product.
		 *
		 * A refused nonce is asked for again once, and the purchase repeated
		 * once. Anything else that fails is reported, never retried, so a
		 * product is never added twice.
		 *
		 * @param {number}   id        Product ID, or the ID of a variation.
		 * @param {Object[]} variation The attributes of a variation, as the Store
		 *                             API wants them: { attribute, value }.
		 * @return {Promise<{ok: boolean, message: string}>} Whether it was
		 * added and, when not, the Store API's message ("" when it gave none).
		 */
		async addItem( id, variation ) {
			try {
				if ( ! nonce && ! ( await refreshNonce() ) ) {
					return { ok: false, message: '' };
				}

				let response = await post( id, variation );

				if ( REFUSED.includes( response.status ) ) {
					if ( ! ( await refreshNonce() ) ) {
						return { ok: false, message: '' };
					}

					response = await post( id, variation );
				}

				if ( response.ok ) {
					return { ok: true, message: '' };
				}

				return { ok: false, message: await readMessage( response ) };
			} catch {
				return { ok: false, message: '' };
			}
		},
	};
}
