/**
 * What the editor knows about the product of a Hero, read once per product from
 * the server (includes/Blocks/ProductHero/ProductRoute.php): the name, the short
 * description cut as the site cuts it, the price and the percentage taken off,
 * the rating, the photo with its srcset and the notices about the product. The
 * title, the description, the price, the rating, the buttons and the image all
 * draw from it, so the editor and the site say the same.
 */
import apiFetch from '@wordpress/api-fetch';
import { createReduxStore, register, useSelect } from '@wordpress/data';

export const STORE = 'wpdefcs/hero-product';

export const SOURCES = [ 'manual', 'page', 'auto' ];
export const CRITERIA = [ 'featured', 'sale' ];

/**
 * What a Hero asks the server, as one key: where the product comes from (the
 * one chosen, the one of the page, or the store's pick by a criterion), the
 * criterion of the pick, and the product chosen. Two Heroes with different
 * sources never share an answer.
 *
 * @param {number} [id]        The product chosen.
 * @param {string} [source]    manual, page or auto.
 * @param {string} [criterion] featured or sale, for auto.
 * @return {string} The key.
 */
export function getKey( id = 0, source = 'manual', criterion = 'featured' ) {
	const kind = SOURCES.includes( source ) ? source : 'manual';

	return [
		kind,
		'auto' === kind && CRITERIA.includes( criterion ) ? criterion : '',
		'manual' === kind ? Number( id ) || 0 : 0,
	].join( ':' );
}

/**
 * @param {number} [id]        The product chosen.
 * @param {string} [source]    manual, page or auto.
 * @param {string} [criterion] featured or sale, for auto.
 * @return {boolean} Whether there is something to ask: a product chosen, or a
 * source that finds one.
 */
export function canAsk( id = 0, source = 'manual', criterion = 'featured' ) {
	return (
		'manual' !== getKey( id, source, criterion ).split( ':' )[ 0 ] || !! id
	);
}

/**
 * The query of the route for a key.
 *
 * @param {number} [id]        The product chosen.
 * @param {string} [source]    manual, page or auto.
 * @param {string} [criterion] featured or sale, for auto.
 * @return {string} The path.
 */
function getPath( id, source, criterion ) {
	const [ kind, picked, chosen ] = getKey( id, source, criterion ).split(
		':'
	);
	const query = [ `source=${ kind }` ];

	if ( picked ) {
		query.push( `criterion=${ picked }` );
	}

	if ( Number( chosen ) ) {
		query.push( `id=${ Number( chosen ) }` );
	}

	return `/wpdefcs/v1/hero-product?${ query.join( '&' ) }`;
}

const receive = ( key, data ) => ( { type: 'RECEIVE', key, data } );

export const store = createReduxStore( STORE, {
	reducer( state = {}, action ) {
		return 'RECEIVE' === action.type
			? { ...state, [ action.key ]: action.data }
			: state;
	},
	actions: { receive },
	selectors: {
		getHeroProduct( state, id, source, criterion ) {
			return state[ getKey( id, source, criterion ) ];
		},
	},
	resolvers: {
		getHeroProduct:
			( id, source, criterion ) =>
			async ( { dispatch } ) => {
				const key = getKey( id, source, criterion );

				try {
					dispatch.receive(
						key,
						await apiFetch( {
							path: getPath( id, source, criterion ),
						} )
					);
				} catch {
					// Not being able to read it is not an editor with a broken page.
					dispatch.receive( key, {
						shown: false,
						failed: true,
						notices: [],
					} );
				}
			},
	},
} );

register( store );

/**
 * @param {number} [id]        The product chosen.
 * @param {string} [source]    manual, page or auto.
 * @param {string} [criterion] featured or sale, for auto.
 * @return {Object|undefined} What the server says of it, or undefined while it is read.
 */
export function useHeroProduct( id, source, criterion ) {
	return useSelect(
		( select ) =>
			canAsk( id, source, criterion )
				? select( STORE ).getHeroProduct( id, source, criterion )
				: undefined,
		[ id, source, criterion ]
	);
}

/**
 * The product of what a Hero gives to its blocks (the context): the id, the
 * source and the criterion.
 *
 * @param {Object} context The context of a block inside a Hero.
 * @return {Object|undefined} What the server says of it.
 */
export function useContextProduct( context ) {
	return useHeroProduct(
		context?.[ 'wpdefcs/productId' ],
		context?.[ 'wpdefcs/productSource' ],
		context?.[ 'wpdefcs/autoCriterion' ]
	);
}

/**
 * @param {(store: string|Object) => Object} select      Registry select.
 * @param {number}                           [id]        The product chosen.
 * @param {string}                           [source]    manual, page or auto.
 * @param {string}                           [criterion] featured or sale, for auto.
 * @return {Object|undefined} The same, for code that is not a hook.
 */
export function selectHeroProduct( select, id, source, criterion ) {
	return canAsk( id, source, criterion )
		? select( STORE ).getHeroProduct( id, source, criterion )
		: undefined;
}
