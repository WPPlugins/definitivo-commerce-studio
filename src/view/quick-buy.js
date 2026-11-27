/**
 * Quick buy: the dialog where the visitor chooses the options of a variable
 * product and adds it to the cart without leaving the page.
 *
 * This module is a piece of its own, shared by the blocks that sell: each one's
 * visitor script loads it by import() at the first click on such a button, and
 * the editor never reaches it. The data are public reads of the
 * Store API, made when a product is opened for the first time and kept for the
 * page: the product (its attributes and their terms, and which options each
 * variation is for) and its variations (price, stock and image of each).
 * Nothing reads the cart before the purchase, which is the same one the simple
 * products make (cart.js). A product with more than 100 variations, or an
 * answer that is not what is expected, is not handled here: the caller goes on
 * to the product's page.
 */
import { toPlainText } from './cart';

// The class of the block's root, which the dialog's classes are named after.
// The Product Scrolling's is the default; a block that shares the dialog gives
// its own (the Product Hero, decisions 0007 and 0008).
const DEFAULT_PREFIX = 'wpdefcs-product-scrolling';

// The Store API's collection cannot be asked for more than this at once.
export const MAX_VARIATIONS = 100;

/**
 * A price from the Store API, in the store's own format.
 *
 * @param {Object} prices Price object of a product.
 * @param {string} value  The amount in minor units, such as "1999".
 * @return {string} Plain text, such as "$19.99".
 */
export function formatPrice( prices, value ) {
	const minor = Number( prices.currency_minor_unit ?? 2 );
	const amount = ( Number( value ) / 10 ** minor ).toFixed( minor );
	const [ whole, fraction ] = amount.split( '.' );
	const grouped = whole.replace(
		/\B(?=(\d{3})+(?!\d))/g,
		prices.currency_thousand_separator ?? ','
	);
	const number = fraction
		? grouped + ( prices.currency_decimal_separator ?? '.' ) + fraction
		: grouped;

	return `${ prices.currency_prefix ?? '' }${ number }${
		prices.currency_suffix ?? ''
	}`;
}

/**
 * Whether a variation can be bought: in stock, purchasable and with a price.
 *
 * @param {Object} variation Variation from the Store API.
 * @return {boolean} True when it can be.
 */
export function isBuyable( variation ) {
	return (
		!! variation.is_in_stock &&
		false !== variation.is_purchasable &&
		'' !== ( variation.prices?.price ?? '' )
	);
}

/**
 * Puts the price of a product or a variation in an element: the sale price
 * with the regular one struck out before it, each told apart in words for a
 * screen reader (not only by the strike), or a range.
 *
 * @param {Element} element Where the price goes.
 * @param {Object}  prices  Price object.
 * @param {Object}  texts   Words of the dialog.
 */
export function fillPrice( element, prices, texts ) {
	const doc = element.ownerDocument;

	element.replaceChildren();

	if ( ! prices || '' === ( prices.price ?? '' ) ) {
		return;
	}

	if ( prices.price_range ) {
		element.textContent = `${ formatPrice(
			prices,
			prices.price_range.min_amount
		) } – ${ formatPrice( prices, prices.price_range.max_amount ) }`;

		return;
	}

	const add = ( tag, label, amount ) => {
		const node = doc.createElement( tag );
		const hidden = doc.createElement( 'span' );

		hidden.className = 'screen-reader-text';
		hidden.textContent = `${ label } `;
		node.append( hidden, formatPrice( prices, amount ) );
		element.append( node );
	};

	if (
		prices.regular_price &&
		prices.sale_price !== prices.regular_price &&
		Number( prices.sale_price ) < Number( prices.regular_price )
	) {
		add( 'del', texts.originalPrice, prices.regular_price );
		element.append( ' ' );
		add( 'ins', texts.currentPrice, prices.price );

		return;
	}

	element.textContent = formatPrice( prices, prices.price );
}

/**
 * The attributes a variation is chosen by, with their terms.
 *
 * @param {Object} product A variable product from the Store API.
 * @return {Object[]} { name, terms: [{ name, slug, isDefault }] }
 */
export function getChoices( product ) {
	return ( product.attributes || [] )
		.filter( ( attribute ) => attribute.has_variations )
		.map( ( attribute ) => ( {
			name: attribute.name,
			terms: ( attribute.terms || [] ).map( ( term ) => ( {
				name: toPlainText( term.name ),
				slug: term.slug,
				isDefault: !! term.default,
			} ) ),
		} ) );
}

/**
 * Whether a variation fits the options chosen so far. A variation that takes
 * any value of an attribute (an empty value) fits whatever is chosen for it.
 *
 * @param {Object}                variation Variation from the Store API.
 * @param {Object<string,string>} selection Slug chosen for each attribute name.
 * @return {boolean} True when it fits.
 */
export function fits( variation, selection ) {
	return ( variation.attributes || [] ).every(
		( attribute ) =>
			! attribute.value ||
			undefined === selection[ attribute.name ] ||
			'' === selection[ attribute.name ] ||
			selection[ attribute.name ] === attribute.value
	);
}

/**
 * The variation that matches every option chosen, once all are chosen.
 *
 * @param {Object[]}              variations Variations from the Store API.
 * @param {Object[]}              choices    From getChoices().
 * @param {Object<string,string>} selection  Slug chosen for each attribute name.
 * @return {Object|null} The variation, or null while an option is missing or
 * when no variation has that combination.
 */
export function findVariation( variations, choices, selection ) {
	if ( choices.some( ( choice ) => ! selection[ choice.name ] ) ) {
		return null;
	}

	return (
		variations.find(
			( variation ) =>
				fits( variation, selection ) &&
				( variation.attributes || [] ).every(
					( attribute ) =>
						attribute.value ||
						choices.some(
							( choice ) => choice.name === attribute.name
						)
				)
		) || null
	);
}

/**
 * Whether a term can be chosen with what is chosen for the other attributes:
 * a variation in stock has it.
 *
 * @param {Object[]}              variations Variations from the Store API.
 * @param {string}                name       Attribute name.
 * @param {string}                slug       Term slug.
 * @param {Object<string,string>} selection  Slug chosen for each attribute name.
 * @return {boolean} True when it can be.
 */
export function isTermAvailable( variations, name, slug, selection ) {
	const others = { ...selection, [ name ]: slug };

	return variations.some(
		( variation ) => isBuyable( variation ) && fits( variation, others )
	);
}

/**
 * The attributes the Store API wants to add a variation: one for each chosen
 * option, by the attribute's name.
 *
 * @param {Object[]}              choices   From getChoices().
 * @param {Object<string,string>} selection Slug chosen for each attribute name.
 * @return {Object[]} { attribute, value }
 */
export function toCartVariation( choices, selection ) {
	return choices.map( ( choice ) => ( {
		attribute: choice.name,
		value: selection[ choice.name ],
	} ) );
}

// Data of the products already opened, for the whole page.
const cache = new Map();

/**
 * The product and its variations, or null when the dialog cannot handle it.
 *
 * @param {Object}                                          args
 * @param {string}                                          args.api       URL of the Store API.
 * @param {number}                                          args.productId Product ID.
 * @param {(url: string, init?: Object) => Promise<Object>} args.fetch     The fetch to use.
 * @return {Promise<{product: Object, variations: Object[]}|null>} Data.
 */
export function loadProduct( { api, productId, fetch } ) {
	if ( ! cache.has( productId ) ) {
		const read = async ( path ) => {
			const response = await fetch( `${ api }${ path }`, {
				credentials: 'same-origin',
			} );

			if ( ! response.ok ) {
				throw new Error( 'Unexpected answer' );
			}

			return response.json();
		};

		cache.set(
			productId,
			Promise.all( [
				read( `products/${ productId }` ),
				read(
					`products?type=variation&parent=${ productId }&per_page=${ MAX_VARIATIONS }`
				),
			] )
				.then( ( [ product, variations ] ) => {
					if (
						! product ||
						! Array.isArray( product.attributes ) ||
						! Array.isArray( product.variations ) ||
						! Array.isArray( variations ) ||
						product.variations.length > MAX_VARIATIONS ||
						! getChoices( product ).length ||
						! variations.length
					) {
						return null;
					}

					// The collection of variations carries their price, stock and image,
					// but not the options each one is for: those are in the product's
					// own list of variations.
					const options = new Map(
						product.variations.map( ( item ) => [
							item.id,
							item.attributes || [],
						] )
					);
					const merged = variations.map( ( item ) => ( {
						...item,
						attributes:
							options.get( item.id ) || item.attributes || [],
					} ) );

					return merged.every( ( item ) => item.attributes.length )
						? { product, variations: merged }
						: null;
				} )
				.catch( () => null )
		);
	}

	return cache.get( productId ).then( ( data ) => {
		// What was not understood is asked again the next time.
		if ( ! data ) {
			cache.delete( productId );
		}

		return data;
	} );
}

/**
 * Forgets the products already read. For tests.
 */
export function forgetProducts() {
	cache.clear();
}

const makeElement = ( doc, prefix, tag, className, text ) => {
	const element = doc.createElement( tag );

	if ( className ) {
		element.className = `${ prefix }__${ className }`;
	}

	if ( undefined !== text ) {
		element.textContent = text;
	}

	return element;
};

let count = 0;

/**
 * Opens the dialog of a product.
 *
 * @param {Object}                    args
 * @param {Element}                   args.root    The block's element.
 * @param {string}                    args.prefix  The class of the block's root, which the dialog's classes follow.
 * @param {Window}                    args.win     Its window.
 * @param {Element}                   args.opener  The button that was clicked.
 * @param {Object}                    args.data    From loadProduct().
 * @param {Object}                    args.texts   Words of the dialog.
 * @param {Object}                    args.cart    The cart client (cart.js).
 * @param {string}                    args.error   Generic text for a purchase that failed.
 * @param {(opener: Element) => void} args.onAdded Called, with the opener, after a purchase.
 * @return {{close: () => void, element: Element}} The dialog.
 */
export function openQuickBuy( {
	root,
	prefix = DEFAULT_PREFIX,
	win,
	opener,
	data,
	texts,
	cart,
	error,
	onAdded,
} ) {
	const doc = root.ownerDocument;
	const { product, variations } = data;
	const choices = getChoices( product );
	const selection = {};
	const id = `${ prefix }-dialog-${ ++count }`;
	const make = ( ...args ) => makeElement( doc, prefix, ...args );

	choices.forEach( ( choice ) => {
		selection[ choice.name ] =
			choice.terms.find( ( term ) => term.isDefault )?.slug || '';
	} );

	const dialog = make( 'dialog', 'dialog' );
	const body = make( 'div', 'dialog-body' );
	const close = make( 'button', 'dialog-close', '×' );
	const title = make( 'h2', 'dialog-title', toPlainText( product.name ) );
	const image = make( 'img', 'dialog-image' );
	const price = make( 'p', 'dialog-price' );
	const fields = make( 'div', 'dialog-fields' );
	const status = make( 'p', 'dialog-status' );
	const alert = make( 'p', 'dialog-error' );
	const add = make( 'button', 'dialog-add', texts.addToCart );
	const selects = new Map();

	title.id = `${ id }-title`;
	dialog.setAttribute( 'aria-labelledby', title.id );
	close.type = 'button';
	close.setAttribute( 'aria-label', texts.close );
	add.type = 'button';
	add.className += ' wp-element-button';
	image.alt = '';
	status.setAttribute( 'role', 'status' );
	status.setAttribute( 'aria-live', 'polite' );
	alert.setAttribute( 'role', 'alert' );

	choices.forEach( ( choice, index ) => {
		const label = make( 'label', 'dialog-field' );
		const select = make( 'select', 'dialog-select' );

		label.append( make( 'span', 'dialog-label', choice.name ), select );
		select.id = `${ id }-${ index }`;
		select.addEventListener( 'change', () => {
			selection[ choice.name ] = select.value;
			refresh();
		} );
		selects.set( choice.name, select );
		fields.append( label );
	} );

	body.append( close, title, image, price, fields, status, alert, add );
	dialog.append( body );

	// The small picture of the variation, or the product's: the thumbnail and its
	// own sizes, not the full image (the dialog shows it at a few hundred pixels).
	const showImage = ( variation ) => {
		const picture = variation?.images?.[ 0 ] || product.images?.[ 0 ];
		const source = picture?.thumbnail || picture?.src || '';

		image.src = source;
		image.hidden = ! source;

		if ( picture?.thumbnail_srcset && picture.thumbnail ) {
			image.srcset = picture.thumbnail_srcset;
			image.sizes = picture.thumbnail_sizes || '300px';
		} else {
			image.removeAttribute( 'srcset' );
			image.removeAttribute( 'sizes' );
		}
	};

	// The options, the price, the image and the button follow what is chosen.
	function refresh() {
		choices.forEach( ( choice ) => {
			const select = selects.get( choice.name );

			select.replaceChildren(
				Object.assign( doc.createElement( 'option' ), {
					value: '',
					textContent: texts.choose,
				} )
			);
			choice.terms.forEach( ( term ) => {
				const available = isTermAvailable(
					variations,
					choice.name,
					term.slug,
					selection
				);
				const option = doc.createElement( 'option' );

				option.value = term.slug;
				option.textContent = available
					? term.name
					: `${ term.name } (${ texts.unavailable })`;
				option.disabled = ! available;
				select.append( option );
			} );
			select.value = selection[ choice.name ] || '';
		} );

		const variation = findVariation( variations, choices, selection );
		const picked = choices.every( ( choice ) => selection[ choice.name ] );
		let message = '';

		if ( ! picked ) {
			message = texts.chooseAll;
		} else if ( ! variation ) {
			message = texts.missing;
		} else if ( ! variation.is_in_stock ) {
			message = texts.outOfStock;
		} else if ( ! isBuyable( variation ) ) {
			message = texts.missing;
		}

		fillPrice( price, variation?.prices || product.prices, texts );
		showImage( variation );
		status.textContent = message;
		add.disabled = !! message;
		add.dataset.variationId = variation ? String( variation.id ) : '';
	}

	let isBusy = false;

	add.addEventListener( 'click', async () => {
		const variationId = Number( add.dataset.variationId );

		if ( ! variationId || isBusy ) {
			return;
		}

		isBusy = true;
		alert.textContent = '';
		add.setAttribute( 'aria-busy', 'true' );
		add.disabled = true;

		const result = await cart.addItem(
			variationId,
			toCartVariation( choices, selection )
		);

		isBusy = false;
		add.removeAttribute( 'aria-busy' );
		add.disabled = false;

		if ( result.ok ) {
			shut();
			onAdded( opener );
		} else {
			alert.textContent = result.message || error;
		}
	} );

	const html = doc.documentElement;
	const overflow = html.style.overflow;

	// Closing: the dialog goes, the page scrolls again, the focus comes back.
	function shut() {
		if ( dialog.open ) {
			dialog.close();
		}
	}

	dialog.addEventListener( 'close', () => {
		html.style.overflow = overflow;
		dialog.remove();
		opener.focus?.();
	} );
	close.addEventListener( 'click', shut );
	// A click on the backdrop reaches the dialog itself, not what it holds.
	dialog.addEventListener( 'click', ( event ) => {
		if ( event.target === dialog ) {
			shut();
		}
	} );

	root.append( dialog );
	refresh();
	html.style.overflow = 'hidden';
	dialog.showModal();
	( selects.values().next().value || close ).focus();

	return { close: shut, element: dialog, win };
}
