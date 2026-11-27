/**
 * The elements of the Product Hero as the editor reads them (decision 0017): each
 * element is an attribute of the Hero, an object of the content group, and what
 * the Hero has of it is read over the defaults of
 * includes/assets/hero-elements.json, field by field, as the server does
 * (includes/Blocks/ProductHero/Elements.php).
 */
import table from '../../../includes/assets/hero-elements.json';

export const LIMITS = table.limits;

/**
 * @param {string} name The element.
 * @return {Object|Object[]} Its defaults.
 */
export const getDefaults = ( name ) => table.elements[ name ];

/**
 * One object read over its defaults: the fields it has, of the type of the
 * default; the rest is dropped.
 *
 * @param {Object} saved    What the Hero has.
 * @param {Object} defaults The defaults.
 * @return {Object} The object.
 */
function merge( saved, defaults ) {
	const source = saved && 'object' === typeof saved ? saved : {};
	const out = { ...defaults };

	Object.keys( defaults ).forEach( ( field ) => {
		if (
			field in source &&
			typeof source[ field ] === typeof defaults[ field ] &&
			Array.isArray( source[ field ] ) ===
				Array.isArray( defaults[ field ] )
		) {
			out[ field ] = source[ field ];
		}
	} );

	return out;
}

/**
 * @param {Object} attributes Attributes of the Hero.
 * @param {string} name       The element (not buttons, benefits or guarantees).
 * @return {Object} Its fields.
 */
export function getElement( attributes, name ) {
	return merge( attributes[ name ], table.elements[ name ] );
}

/**
 * @param {Object} attributes Attributes of the Hero.
 * @return {Object[]} The buttons: the main one, then the second, up to the limit.
 */
export function getButtons( attributes ) {
	const defaults = table.elements.buttons;
	const saved = Array.isArray( attributes.buttons ) ? attributes.buttons : [];
	const count = Math.min(
		LIMITS.buttons,
		Math.max( defaults.length, saved.length )
	);

	return Array.from( { length: count }, ( unused, index ) => {
		const base = defaults[ index ] ?? defaults[ defaults.length - 1 ];

		return merge( saved[ index ], {
			...base,
			show: defaults[ index ] ? base.show : false,
		} );
	} );
}

/**
 * @param {Object} attributes Attributes of the Hero.
 * @param {string} name       benefits or guarantees.
 * @return {Object} The list: show, style, placement and its items (icon, title, line).
 */
export function getList( attributes, name ) {
	const list = merge( attributes[ name ], table.elements[ name ] );

	list.items = ( Array.isArray( list.items ) ? list.items : [] )
		.filter( ( item ) => item && 'object' === typeof item )
		.map( ( item ) => ( {
			icon: 'string' === typeof item.icon ? item.icon : '',
			title: 'string' === typeof item.title ? item.title : '',
			line: 'string' === typeof item.line ? item.line : '',
		} ) );

	return list;
}

/**
 * The change of attributes that sets some fields of an element; the whole object
 * is written, as the server reads the whole object.
 *
 * @param {Object} attributes Attributes of the Hero.
 * @param {string} name       The element.
 * @param {Object} patch      The fields to set.
 * @return {Object} What to give setAttributes().
 */
export function patchElement( attributes, name, patch ) {
	const current =
		'benefits' === name || 'guarantees' === name
			? getList( attributes, name )
			: getElement( attributes, name );

	return { [ name ]: { ...current, ...patch } };
}

/**
 * @param {Object} attributes Attributes of the Hero.
 * @param {number} index      The button (0 is the main one).
 * @param {Object} patch      The fields to set.
 * @return {Object} What to give setAttributes().
 */
export function patchButton( attributes, index, patch ) {
	const buttons = getButtons( attributes ).map( ( button, place ) =>
		place === index ? { ...button, ...patch } : button
	);

	return { buttons };
}

/**
 * @param {Object[]} items The items of a list.
 * @param {number}   from  Where the item is.
 * @param {number}   to    Where it goes.
 * @return {Object[]} The list with the item moved.
 */
export function moveItem( items, from, to ) {
	if ( to < 0 || to >= items.length ) {
		return items;
	}

	const next = [ ...items ];
	const [ item ] = next.splice( from, 1 );

	next.splice( to, 0, item );

	return next;
}

/**
 * How many elements of the groups are on (the number in the title of a group).
 * The price counts for its line below, and the lists for being on.
 *
 * @param {Object}   attributes Attributes of the Hero.
 * @param {string[]} names      The elements.
 * @return {number} How many are on.
 */
export function countOn( attributes, names ) {
	return names.reduce( ( total, name ) => {
		if ( 'buttons' === name ) {
			return (
				total +
				getButtons( attributes ).filter( ( button ) => button.show )
					.length
			);
		}

		if ( 'price' === name ) {
			return (
				total + ( getElement( attributes, 'price' ).showNote ? 1 : 0 )
			);
		}

		if ( 'benefits' === name || 'guarantees' === name ) {
			return total + ( getList( attributes, name ).show ? 1 : 0 );
		}

		return total + ( getElement( attributes, name ).show ? 1 : 0 );
	}, 0 );
}
