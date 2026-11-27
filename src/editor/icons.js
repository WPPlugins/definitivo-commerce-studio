/**
 * The icons of the blocks in the editor: the same table the server reads
 * (includes/assets/icons/icons.json, a subset of Lucide), with a name in the
 * language of the editor for the search. What the content keeps is the name.
 *
 * The table is not in the script of the editor, to keep it light: the server
 * gives it before the script (Icons::expose_table), as it does for the presets.
 */
import { __ } from '@wordpress/i18n';

const data = {
	viewBox: '0 0 24 24',
	icons: {},
	...( 'undefined' === typeof window ? {} : window.wpdefcsIcons ),
};

// The English name of each icon, which is also what the search finds in English.
// A translation of it is what the search finds in the language of the site.
const LABELS = {
	zap: 'Lightning',
	star: 'Star',
	'shopping-cart': 'Cart',
	'shopping-bag': 'Bag',
	'arrow-right': 'Arrow right',
	play: 'Play',
	'shield-check': 'Shield with check',
	lock: 'Padlock',
	truck: 'Truck',
	repeat: 'Repeat',
	'refresh-cw': 'Refresh',
	'arrow-left-right': 'Exchange',
	gift: 'Gift',
	tag: 'Tag',
	clock: 'Clock',
	calendar: 'Calendar',
	'battery-charging': 'Battery',
	'audio-lines': 'Sound waves',
	feather: 'Feather',
	leaf: 'Leaf',
	heart: 'Heart',
	check: 'Check',
	'circle-check': 'Check in a circle',
	medal: 'Medal',
	trophy: 'Trophy',
	phone: 'Phone',
	'message-circle': 'Chat',
	mail: 'Email',
	'credit-card': 'Credit card',
	'qr-code': 'QR code',
	banknote: 'Cash',
	percent: 'Percent',
	rocket: 'Rocket',
	sparkles: 'Sparkles',
	droplet: 'Drop',
	sun: 'Sun',
	moon: 'Moon',
	globe: 'Globe',
	package: 'Box',
	'thumbs-up': 'Thumbs up',
	award: 'Award',
	'badge-check': 'Verified badge',
	'circle-dollar-sign': 'Money',
	pause: 'Pause',
	timer: 'Timer',
	headphones: 'Headphones',
	'ear-off': 'Silence',
};

/**
 * @return {Object} The name of each icon in the language of the editor. Each is
 * written out, for the translation to find it.
 */
export function getTranslatedLabels() {
	return {
		zap: __( 'Lightning', 'definitivo-commerce-studio' ),
		star: __( 'Star', 'definitivo-commerce-studio' ),
		'shopping-cart': __( 'Cart', 'definitivo-commerce-studio' ),
		'shopping-bag': __( 'Bag', 'definitivo-commerce-studio' ),
		'arrow-right': __( 'Arrow right', 'definitivo-commerce-studio' ),
		play: __( 'Play', 'definitivo-commerce-studio' ),
		'shield-check': __( 'Shield with check', 'definitivo-commerce-studio' ),
		lock: __( 'Padlock', 'definitivo-commerce-studio' ),
		truck: __( 'Truck', 'definitivo-commerce-studio' ),
		repeat: __( 'Repeat', 'definitivo-commerce-studio' ),
		'refresh-cw': __( 'Refresh', 'definitivo-commerce-studio' ),
		'arrow-left-right': __( 'Exchange', 'definitivo-commerce-studio' ),
		gift: __( 'Gift', 'definitivo-commerce-studio' ),
		tag: __( 'Tag', 'definitivo-commerce-studio' ),
		clock: __( 'Clock', 'definitivo-commerce-studio' ),
		calendar: __( 'Calendar', 'definitivo-commerce-studio' ),
		'battery-charging': __( 'Battery', 'definitivo-commerce-studio' ),
		'audio-lines': __( 'Sound waves', 'definitivo-commerce-studio' ),
		feather: __( 'Feather', 'definitivo-commerce-studio' ),
		leaf: __( 'Leaf', 'definitivo-commerce-studio' ),
		heart: __( 'Heart', 'definitivo-commerce-studio' ),
		check: __( 'Check', 'definitivo-commerce-studio' ),
		'circle-check': __( 'Check in a circle', 'definitivo-commerce-studio' ),
		medal: __( 'Medal', 'definitivo-commerce-studio' ),
		trophy: __( 'Trophy', 'definitivo-commerce-studio' ),
		phone: __( 'Phone', 'definitivo-commerce-studio' ),
		'message-circle': __( 'Chat', 'definitivo-commerce-studio' ),
		mail: __( 'Email', 'definitivo-commerce-studio' ),
		'credit-card': __( 'Credit card', 'definitivo-commerce-studio' ),
		'qr-code': __( 'QR code', 'definitivo-commerce-studio' ),
		banknote: __( 'Cash', 'definitivo-commerce-studio' ),
		percent: __( 'Percent', 'definitivo-commerce-studio' ),
		rocket: __( 'Rocket', 'definitivo-commerce-studio' ),
		sparkles: __( 'Sparkles', 'definitivo-commerce-studio' ),
		droplet: __( 'Drop', 'definitivo-commerce-studio' ),
		sun: __( 'Sun', 'definitivo-commerce-studio' ),
		moon: __( 'Moon', 'definitivo-commerce-studio' ),
		globe: __( 'Globe', 'definitivo-commerce-studio' ),
		package: __( 'Box', 'definitivo-commerce-studio' ),
		'thumbs-up': __( 'Thumbs up', 'definitivo-commerce-studio' ),
		award: __( 'Award', 'definitivo-commerce-studio' ),
		'badge-check': __( 'Verified badge', 'definitivo-commerce-studio' ),
		'circle-dollar-sign': __( 'Money', 'definitivo-commerce-studio' ),
		pause: __( 'Pause', 'definitivo-commerce-studio' ),
		timer: __( 'Timer', 'definitivo-commerce-studio' ),
		headphones: __( 'Headphones', 'definitivo-commerce-studio' ),
		'ear-off': __( 'Silence', 'definitivo-commerce-studio' ),
	};
}

export const VIEW_BOX = data.viewBox;

/**
 * @return {string[]} Every icon name, in the order of the table.
 */
export function getIconNames() {
	return Object.keys( data.icons );
}

/**
 * @param {string|number|Object|null|undefined} name Name stored in the content.
 * @return {boolean} Whether the plugin has an icon by that name.
 */
export function hasIcon( name ) {
	return 'string' === typeof name && Object.hasOwn( data.icons, name );
}

/**
 * @param {string} name Icon name.
 * @return {string} The name of the icon in the language of the editor.
 */
export function getIconLabel( name ) {
	return hasIcon( name ) ? ( getTranslatedLabels()[ name ] ?? name ) : name;
}

/**
 * The icons that match a text: by their name, their English name or their name
 * in the language of the editor, ignoring case and accents.
 *
 * @param {string} query What the merchant typed.
 * @return {string[]} The matching names, all of them for an empty query.
 */
export function searchIcons( query ) {
	const fold = ( text ) =>
		String( text ).normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' ).toLowerCase();
	const wanted = fold( query ).trim();

	if ( ! wanted ) {
		return getIconNames();
	}

	const translated = getTranslatedLabels();

	return getIconNames().filter( ( name ) =>
		[ name.replace( /-/g, ' ' ), LABELS[ name ], translated[ name ] ].some(
			( text ) => text && fold( text ).includes( wanted )
		)
	);
}

/**
 * An icon as the site draws it: the markup inside a 24 x 24 drawing, with the
 * stroke in the color of the text, hidden from assistive technology.
 *
 * @param {Object} props
 * @param {string} props.name      Icon name.
 * @param {string} props.className Extra class.
 * @return {Object|null} The icon, or null for a name the plugin does not have.
 */
export function Icon( { name, className = '' } ) {
	if ( ! hasIcon( name ) ) {
		return null;
	}

	return (
		<svg
			className={ `wpdefcs-icon wpdefcs-icon--${ name } ${ className }`.trim() }
			xmlns="http://www.w3.org/2000/svg"
			width="1em"
			height="1em"
			viewBox={ VIEW_BOX }
			fill="none"
			stroke="currentColor"
			strokeWidth="2"
			strokeLinecap="round"
			strokeLinejoin="round"
			aria-hidden="true"
			focusable="false"
			dangerouslySetInnerHTML={ { __html: data.icons[ name ] } }
		/>
	);
}
