/**
 * What the Page Footer block has to show, read from its attributes.
 */
import { __ } from '@wordpress/i18n';

// The most of each list (Footer on the server).
export const MAX_COLUMNS = 3;
export const MAX_LINKS = 8;
export const MAX_CONTACTS = 4;
export const MAX_FACTS = 4;
export const MAX_PAYMENTS = 8;

// The social networks a link may be of (Footer::NETWORKS on the server).
export const NETWORKS = {
	instagram: 'Instagram',
	facebook: 'Facebook',
	youtube: 'YouTube',
	tiktok: 'TikTok',
	x: 'X',
	linkedin: 'LinkedIn',
	whatsapp: 'WhatsApp',
	pinterest: 'Pinterest',
};

const has = ( text ) => 'string' === typeof text && '' !== text.trim();
const isOn = ( element ) => false !== element?.show;

/**
 * Whether a link is drawn: the server leaves out a link with no text or no
 * address.
 *
 * @param {Object} link A link.
 * @return {boolean} True when it has both.
 */
export function isShown( link ) {
	return has( link?.text ) && has( link?.url );
}

/**
 * A new column of links, with a title and no link yet.
 *
 * @return {Object} The column.
 */
export function toColumn() {
	return {
		title: __( 'Links', 'definitivo-commerce-studio' ),
		links: [],
	};
}

/**
 * The first network of the list that the block has no link of yet, for a new
 * link; the first of all when it has one of each.
 *
 * @param {Object[]} social The links of the block.
 * @return {string} The network.
 */
export function getNextNetwork( social ) {
	const used = new Set( ( social ?? [] ).map( ( link ) => link?.network ) );

	return (
		Object.keys( NETWORKS ).find( ( network ) => ! used.has( network ) ) ??
		Object.keys( NETWORKS )[ 0 ]
	);
}

/**
 * The ways to pay as the block keeps them, from what is typed in one field:
 * the names, between commas.
 *
 * @param {string} text What is typed.
 * @return {string[]} The names.
 */
export function toMethods( text ) {
	return String( text ?? '' )
		.split( ',' )
		.map( ( name ) => name.trim() )
		.filter( Boolean )
		.slice( 0, MAX_PAYMENTS );
}

/**
 * Whether the block has anything to draw. The server draws nothing for a
 * block that has nothing, and the editor then shows a drawing of the layout.
 *
 * @param {Object} attributes Block attributes.
 * @return {boolean} True when something would be drawn.
 */
export function hasContent( attributes ) {
	const {
		brand,
		description,
		newsletter,
		columns,
		contact,
		strip,
		copyright,
		payments,
		seal,
		social,
	} = attributes;
	const named = ( item ) => has( item?.title ) || has( item?.text );

	return (
		has( brand?.text ) ||
		brand?.imageId > 0 ||
		has( description ) ||
		( isOn( newsletter ) && has( newsletter?.action ) ) ||
		( columns ?? [] ).some( ( column ) =>
			( column?.links ?? [] ).some( isShown )
		) ||
		( isOn( contact ) && ( contact?.items ?? [] ).some( named ) ) ||
		( isOn( strip ) && ( strip?.items ?? [] ).some( named ) ) ||
		has( copyright ) ||
		( isOn( payments ) &&
			( payments?.imageId > 0 ||
				( payments?.methods ?? [] ).some( has ) ) ) ||
		( isOn( seal ) && named( seal ) ) ||
		( social ?? [] ).some(
			( link ) => link?.network in NETWORKS && has( link?.url )
		)
	);
}
