/**
 * The landing pages of the library, read from the patterns the plugin
 * registers: there is one copy of each, the file of its pattern.
 */
import { getPicture } from './showcase';

/**
 * What the server gives the window (PatternLibrary::enqueue).
 *
 * @return {Object} The settings: the category of the plugin and the one of
 * the paid tier, the topics, the paid pages this site does not have, where
 * the paid plugin is sold, and the addresses of the preview and of the editor.
 */
export function getSettings() {
	return {
		category: 'definitivo-commerce-studio',
		paid: 'wpdefcs-pro',
		topics: {},
		showcase: [],
		proUrl: '',
		previewUrl: '',
		editUrl: '',
		...( window.wpdefcsLibrary ?? {} ),
	};
}

// The categories that say what a landing page is for start like this.
const TOPIC_PREFIX = 'wpdefcs-';

/**
 * The landing pages the window shows: the patterns of the plugin among all the
 * patterns of the site and, after them, the pages of the paid tier this site
 * does not have, which are only shown.
 *
 * @param {Object[]} patterns   Patterns, as the REST API gives them.
 * @param {Object}   [settings] The settings of the window.
 * @return {Object[]} The landing pages: slug, title, description, content,
 * keywords, topics, whether it is of the paid tier and, for one this site does
 * not have, that it is locked and the address of its picture.
 */
export function getLandingPages( patterns, settings = getSettings() ) {
	// A landing page is a pattern of the plugin for the content of a page; the
	// plugin has other patterns (the header of a page), which are parts.
	const owned = ( patterns ?? [] )
		.filter(
			( pattern ) =>
				( pattern.categories ?? [] ).includes( settings.category ) &&
				( pattern.blockTypes ?? [] ).includes( 'core/post-content' )
		)
		.map( ( pattern ) => {
			const categories = pattern.categories ?? [];

			return {
				slug: String( pattern.name ).split( '/' ).pop(),
				title: pattern.title ?? '',
				description: pattern.description ?? '',
				content: pattern.content ?? '',
				keywords: pattern.keywords ?? [],
				isPaid: categories.includes( settings.paid ),
				isLocked: false,
				image: '',
				topics: categories.filter(
					( name ) =>
						name.startsWith( TOPIC_PREFIX ) &&
						name !== settings.paid
				),
			};
		} );
	const slugs = new Set( owned.map( ( page ) => page.slug ) );
	const locked = ( settings.showcase ?? [] )
		.filter( ( entry ) => ! slugs.has( entry.slug ) )
		.map( ( entry ) => ( {
			slug: entry.slug,
			title: entry.title ?? '',
			description: entry.description ?? '',
			content: '',
			keywords: entry.keywords ?? [],
			isPaid: true,
			isLocked: true,
			image: getPicture( entry.slug ),
			topics: entry.topics ?? [],
		} ) );

	return [ ...owned, ...locked ];
}

/**
 * The topics the landing pages have, with the label of each, in the order the
 * server lists them.
 *
 * @param {Object[]} pages      Landing pages.
 * @param {Object}   [settings] The settings of the window.
 * @return {Object[]} Topics: name and label.
 */
export function getTopics( pages, settings = getSettings() ) {
	const used = new Set( pages.flatMap( ( page ) => page.topics ) );

	return Object.entries( settings.topics ?? {} )
		.filter( ( [ name ] ) => used.has( name ) )
		.map( ( [ name, label ] ) => ( { name, label } ) );
}

/**
 * The landing pages of a topic that have the words of a search in their
 * title, description or keywords.
 *
 * @param {Object[]} pages    Landing pages.
 * @param {string}   topic    Name of a topic; empty is every topic.
 * @param {string}   search   What was typed.
 * @param {boolean}  onlyFree Whether the pages of the paid tier are left out.
 * @return {Object[]} The ones that match.
 */
export function filterPages( pages, topic, search, onlyFree = false ) {
	const words = String( search ?? '' )
		.toLowerCase()
		.split( /\s+/ )
		.filter( Boolean );

	return pages.filter( ( page ) => {
		if ( onlyFree && page.isPaid ) {
			return false;
		}

		if ( topic && ! page.topics.includes( topic ) ) {
			return false;
		}

		const text = [ page.title, page.description, ...page.keywords ]
			.join( ' ' )
			.toLowerCase();

		return words.every( ( word ) => text.includes( word ) );
	} );
}

/**
 * The address of the live preview of a landing page.
 *
 * @param {string} slug       Slug of the pattern.
 * @param {Object} [settings] The settings of the window.
 * @return {string} The address, or an empty string when there is none.
 */
export function getPreviewUrl( slug, settings = getSettings() ) {
	return settings.previewUrl
		? settings.previewUrl.replace( '%s', encodeURIComponent( slug ) )
		: '';
}

// A block of the plugin as it is written in the content of a page: its name
// and its attributes, which are JSON. The blocks of the plugin have nothing
// else: the server draws them.
const BLOCK = /<!-- wp:(wpdefcs\/[a-z0-9-]+) (\{.*?\}) \/-->/gs;

// The sources of a block that shows a product: one it names, or one the store
// chooses for it (the featured product, the one on sale).
const PRODUCT_SOURCES = [ 'manual', 'auto' ];

/**
 * The attributes of a block as WordPress writes them in a comment: JSON, with
 * what could end the comment or be read as markup written as escapes.
 *
 * @param {Object} attributes Block attributes.
 * @return {string} The JSON.
 */
function serializeAttributes( attributes ) {
	return JSON.stringify( attributes )
		.replace( /--/g, '\\u002d\\u002d' )
		.replace( /</g, '\\u003c' )
		.replace( />/g, '\\u003e' )
		.replace( /&/g, '\\u0026' )
		.replace( /\\"/g, '\\u0022' );
}

/**
 * Whether a landing page has blocks that show a product, which the owner may
 * choose when the page is used.
 *
 * @param {string} content The content of the pattern.
 * @return {boolean} True when it has.
 */
export function hasProductBlocks( content ) {
	return [ ...String( content ?? '' ).matchAll( BLOCK ) ].some(
		( [ , , json ] ) => {
			try {
				return PRODUCT_SOURCES.includes(
					JSON.parse( json ).productSource
				);
			} catch {
				return false;
			}
		}
	);
}

/**
 * The content of a landing page with a product chosen for it: every block
 * that shows a product (the one the store chooses, or one to be named) shows
 * that product. The blocks whose content is written by hand, and the lists of
 * products, stay as they are.
 *
 * @param {string} content   The content of the pattern.
 * @param {number} productId The ID of the product; 0 leaves the content as it
 *                           is.
 * @return {string} The content.
 */
export function applyProduct( content, productId ) {
	if ( ! ( productId > 0 ) ) {
		return String( content ?? '' );
	}

	return String( content ?? '' ).replace( BLOCK, ( block, name, json ) => {
		let attributes;

		try {
			attributes = JSON.parse( json );
		} catch {
			return block;
		}

		if ( ! PRODUCT_SOURCES.includes( attributes.productSource ) ) {
			return block;
		}

		return `<!-- wp:${ name } ${ serializeAttributes( {
			...attributes,
			productSource: 'manual',
			productId,
		} ) } /-->`;
	} );
}
