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
		kinds: {},
		showcase: [],
		proUrl: '',
		catalog: {},
		locked: null,
		preparePath: '',
		previewUrl: '',
		editUrl: '',
		sections: [],
		blocks: [],
		variants: {},
		storeTopic: 'wpdefcs-store',
		campaignTopic: 'wpdefcs-campaign',
		templates: { theme: '', isOn: false, canEdit: false, editUrl: '' },
		...( window.wpdefcsLibrary ?? {} ),
	};
}

// The categories that say what a landing page is for start like this.
const TOPIC_PREFIX = 'wpdefcs-';

// The topic of the landing pages that read a product of the store.
const PRODUCT_TOPIC = 'wpdefcs-product';

/**
 * The landing pages the window shows: the patterns of the plugin among all the
 * patterns of the site and, after them, the pages of the paid tier this site
 * does not have, which are only shown.
 *
 * @param {Object[]} patterns   Patterns, as the REST API gives them.
 * @param {Object}   [settings] The settings of the window.
 * @return {Object[]} The landing pages: slug, title, description, content,
 * keywords, topics, whether it is of the paid tier, whether it is a page or a
 * template of the site (and of which template) and, for one this site does
 * not have, that it is locked and the address of its picture; for one of
 * the templates server not brought yet, that it is remote.
 */
export function getLandingPages( patterns, settings = getSettings() ) {
	// A landing page is a pattern of the plugin for the content of a page; the
	// plugin has other patterns (the header of a page), which are parts. A
	// template is a pattern that says the template of the site it is for.
	const owned = ( patterns ?? [] )
		.filter(
			( pattern ) =>
				( pattern.categories ?? [] ).includes( settings.category ) &&
				( ( pattern.blockTypes ?? [] ).includes(
					'core/post-content'
				) ||
					( pattern.templateTypes ?? [] ).length > 0 )
		)
		.map( ( pattern ) => {
			const categories = pattern.categories ?? [];
			const templateType = ( pattern.templateTypes ?? [] )[ 0 ] ?? '';
			const topics = categories.filter(
				( name ) =>
					name.startsWith( TOPIC_PREFIX ) && name !== settings.paid
			);

			const slug = String( pattern.name ).split( '/' ).pop();

			return {
				slug,
				title: pattern.title ?? '',
				description: pattern.description ?? '',
				content: pattern.content ?? '',
				keywords: pattern.keywords ?? [],
				isPaid: categories.includes( settings.paid ),
				isLocked: false,
				// The picture of the page as it was designed, when it has one.
				image: ( settings.pictures ?? {} )[ slug ] ?? '',
				// A page that reads a product is drawn with one of this store:
				// its picture shows it as it was made.
				readsProduct:
					!! templateType || hasProductBlocks( pattern.content ),
				// A template of the site is listed with the ones of the store.
				kind: templateType ? 'template' : 'page',
				templateType,
				// A page of a campaign is written by hand and has blocks that
				// show products: it is used as it is, with those blocks
				// empty, for the owner to choose the products in the editor.
				isCampaign:
					! templateType && topics.includes( settings.campaignTopic ),
				topics: templateType
					? [ ...new Set( [ ...topics, settings.storeTopic ] ) ]
					: topics,
			};
		} );
	const slugs = new Set( owned.map( ( page ) => page.slug ) );
	// The pages of the templates server this site may use and has not brought
	// yet: shown by their picture, and brought when one is used. What the
	// library reads in the content of a page (whether it shows a product),
	// it reads for these in their topics.
	const remote = ( settings.remote ?? [] )
		.filter( ( entry ) => ! slugs.has( entry.slug ) )
		.map( ( entry ) => {
			const topics = entry.topics ?? [];

			return {
				slug: entry.slug,
				title: entry.title ?? '',
				description: entry.description ?? '',
				content: '',
				keywords: entry.keywords ?? [],
				isPaid: !! entry.isPaid,
				isLocked: false,
				isRemote: true,
				readsProduct: topics.includes( PRODUCT_TOPIC ),
				kind: 'page',
				templateType: '',
				isCampaign: topics.includes( settings.campaignTopic ),
				image: entry.image ?? '',
				topics,
			};
		} );

	remote.forEach( ( page ) => slugs.add( page.slug ) );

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
			readsProduct: false,
			kind: 'page',
			templateType: '',
			isCampaign: ( entry.topics ?? [] ).includes(
				settings.campaignTopic
			),
			image: entry.image || getPicture( entry.slug ),
			topics: entry.topics ?? [],
		} ) );

	return [ ...owned, ...remote, ...locked ];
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
 * What kind of entry a landing page is, as the library says it on its
 * picture: the name of one entry of the first of its filters.
 *
 * @param {Object} page       A landing page.
 * @param {Object} [settings] The settings of the window.
 * @return {string} The name, or an empty string for a page of no filter.
 */
export function getKind( page, settings = getSettings() ) {
	const topic = ( page?.topics ?? [] ).find(
		( name ) => settings.kinds?.[ name ]
	);

	return topic ? settings.kinds[ topic ] : '';
}

/**
 * How light a color is, from 0 (black) to 1 (white): enough to tell the dark
 * color of a page from its light one.
 *
 * @param {string} color A color as "#rrggbb" or "#rgb".
 * @return {number} Its lightness; 0.5 when the color cannot be read.
 */
function getLightness( color ) {
	const hex = String( color ?? '' )
		.trim()
		.replace( /^#/, '' );
	const full =
		3 === hex.length ? hex.replace( /(.)/g, '$1$1' ) : hex.slice( 0, 6 );

	if ( ! /^[0-9a-f]{6}$/i.test( full ) ) {
		return 0.5;
	}

	const [ red, green, blue ] = [ 0, 2, 4 ].map(
		( at ) => parseInt( full.slice( at, at + 2 ), 16 ) / 255
	);

	return 0.2126 * red + 0.7152 * green + 0.0722 * blue;
}

// Which color the card of a design opens with, design after design: dark,
// light, light, dark. The card of the page that reads a product opens with
// the other one, so the two cards of a design show its two colors side by
// side. In a list of four columns (two designs a row) a row is then the
// opposite of the one above it, and no column has one color only.
const STARTS_DARK = [ true, false, false, true ];

/**
 * The landing pages as the list shows them: the colors of one page are one
 * entry, with the colors to choose from, and a page with one color only is
 * an entry by itself. An entry is where the first of its pages was.
 *
 * An entry with more than one color says, in "first", the slug of the one its
 * card opens with: a list where every card shows its dark color looks like
 * one page many times, so the dark and the light ones take turns.
 *
 * @param {Object[]} pages      Landing pages, in the order they are shown.
 * @param {Object}   [settings] The settings of the window: "variants" says,
 *                              by the slug of a page, the group it is of, the
 *                              name of the page without its color, the name
 *                              of the color and the two colors that show it.
 * @return {Object[]} The entries: key, name and the pages, each with its
 * "variant" when it is one of the colors of a page.
 */
export function groupVariants( pages, settings = getSettings() ) {
	const known = settings.variants ?? {};
	const groups = new Map();
	const entries = [];

	pages.forEach( ( page ) => {
		const variant = known[ page.slug ];

		if ( ! variant?.group ) {
			entries.push( {
				key: page.slug,
				name: page.title,
				pages: [ page ],
			} );
			return;
		}

		let entry = groups.get( variant.group );

		if ( ! entry ) {
			entry = {
				key: `group:${ variant.group }`,
				name: variant.name || page.title,
				pages: [],
			};
			groups.set( variant.group, entry );
			entries.push( entry );
		}

		entry.pages.push( { ...page, variant } );
	} );

	// The page written by hand and the one that reads a product are two cards
	// of one design ("lumea" and "lumea-product").
	const designs = [];

	entries.forEach( ( entry ) => {
		if ( entry.pages.length < 2 ) {
			return;
		}

		const group = entry.key.replace( /^group:/, '' );
		const isOfProduct = /-product$/.test( group );
		const design = group.replace( /-product$/, '' );

		if ( ! designs.includes( design ) ) {
			designs.push( design );
		}

		const startsDark =
			STARTS_DARK[ designs.indexOf( design ) % STARTS_DARK.length ];
		const byLightness = [ ...entry.pages ].sort(
			( one, other ) =>
				getLightness( one.variant.color ) -
				getLightness( other.variant.color )
		);

		entry.first = (
			startsDark !== isOfProduct
				? byLightness[ 0 ]
				: byLightness[ byLightness.length - 1 ]
		).slug;
	} );

	return entries;
}

/**
 * The landing pages of a topic that have the words of a search in their
 * title, description or keywords.
 *
 * @param {Object[]} pages  Landing pages.
 * @param {string}   topic  Name of a topic; empty is every topic.
 * @param {string}   search What was typed.
 * @param {string}   tier   The tier to keep: 'free', 'pro', or empty for both.
 * @return {Object[]} The ones that match.
 */
export function filterPages( pages, topic, search, tier = '' ) {
	const words = String( search ?? '' )
		.toLowerCase()
		.split( /\s+/ )
		.filter( Boolean );

	return pages.filter( ( page ) => {
		if (
			( 'free' === tier && page.isPaid ) ||
			( 'pro' === tier && ! page.isPaid )
		) {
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
 * @param {string} slug        Slug of the pattern.
 * @param {Object} [settings]  The settings of the window.
 * @param {number} [productId] The product chosen for the preview, or 0.
 * @return {string} The address, or an empty string when there is none.
 */
export function getPreviewUrl( slug, settings = getSettings(), productId = 0 ) {
	if ( ! settings.previewUrl ) {
		return '';
	}

	const url = settings.previewUrl.replace( '%s', encodeURIComponent( slug ) );

	// The product chosen for the preview, when there is one.
	return productId > 0
		? `${ url }&wpdefcs_preview_product=${ Number( productId ) }`
		: url;
}

// A block of the plugin as it is written in the content of a page: its name
// and its attributes, which are JSON. The blocks of the plugin have nothing
// else: the server draws them.
const BLOCK = /<!-- wp:(wpdefcs\/[a-z0-9-]+) (\{.*?\}) \/-->/gs;

// A block of WooCommerce that names a product (the single product, the
// featured product): its name, its attributes and how its comment ends, since
// it may have blocks inside.
const STORE_BLOCK = /<!-- wp:(woocommerce\/[a-z0-9-]+) (\{.*?\}) (\/?)-->/gs;

/**
 * @param {string} json The attributes of a block of WooCommerce, as written.
 * @return {Object|null} The attributes when the block names a product.
 */
function getStoreProduct( json ) {
	try {
		const attributes = JSON.parse( json );

		return Number.isInteger( attributes?.productId ) ? attributes : null;
	} catch {
		return null;
	}
}

// The sources of a block that shows a product: one it names, or one the store
// chooses for it (the featured product, the one on sale).
const PRODUCT_SOURCES = [ 'manual', 'auto' ];

// The blocks that show a product even when they do not say where it comes
// from: a product chosen by hand is what they start with, and WordPress does
// not write in the content an attribute that has the value it starts with.
const MANUAL_BY_DEFAULT = [
	'wpdefcs/product-title',
	'wpdefcs/product-hero',
	'wpdefcs/buy-bar',
];

/**
 * Where a block takes its product from.
 *
 * @param {string} name       The name of the block.
 * @param {Object} attributes Its attributes, as the content has them.
 * @return {string} The source, or an empty string when it names none.
 */
function getSource( name, attributes ) {
	if ( 'string' === typeof attributes.productSource ) {
		return attributes.productSource;
	}

	return MANUAL_BY_DEFAULT.includes( name ) ? 'manual' : '';
}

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
 * Whether the library asks for a product before a landing page is used: it
 * does for the page that reads a product, and never for the one of a
 * campaign, whose products are chosen in the editor, block by block.
 *
 * @param {Object} page A landing page.
 * @return {boolean} True when it asks.
 */
export function asksForProduct( page ) {
	// A page of the templates server not brought yet has no content to read:
	// its topic says whether it reads a product.
	return (
		! page?.isCampaign &&
		( hasProductBlocks( page?.content ) ||
			( !! page?.isRemote && !! page?.readsProduct ) )
	);
}

/**
 * Whether a landing page has blocks that show a product, which the owner may
 * choose when the page is used.
 *
 * @param {string} content The content of the pattern.
 * @return {boolean} True when it has.
 */
export function hasProductBlocks( content ) {
	const text = String( content ?? '' );

	if (
		[ ...text.matchAll( STORE_BLOCK ) ].some(
			( [ , , json ] ) => null !== getStoreProduct( json )
		)
	) {
		return true;
	}

	return [ ...text.matchAll( BLOCK ) ].some( ( [ , name, json ] ) => {
		try {
			return PRODUCT_SOURCES.includes(
				getSource( name, JSON.parse( json ) )
			);
		} catch {
			return false;
		}
	} );
}

/**
 * The content of a landing page with a product chosen for it: every block
 * that shows a product (the one the store chooses, or one to be named) shows
 * that product, and so does a block of WooCommerce that names a product. The
 * blocks whose content is written by hand, and the lists of products, stay as
 * they are.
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

	// The blocks of WooCommerce that name a product name the one chosen.
	const text = String( content ?? '' ).replace(
		STORE_BLOCK,
		( block, name, json, end ) => {
			const attributes = getStoreProduct( json );

			return attributes
				? `<!-- wp:${ name } ${ serializeAttributes( {
						...attributes,
						productId,
					} ) } ${ end }-->`
				: block;
		}
	);

	return text.replace( BLOCK, ( block, name, json ) => {
		let attributes;

		try {
			attributes = JSON.parse( json );
		} catch {
			return block;
		}

		if ( ! PRODUCT_SOURCES.includes( getSource( name, attributes ) ) ) {
			return block;
		}

		return `<!-- wp:${ name } ${ serializeAttributes( {
			...attributes,
			productSource: 'manual',
			productId,
		} ) } /-->`;
	} );
}

// What a block that shows a product needs the product to have, by the name
// of the block: the name of the part (as the summary of the product has it)
// and the fewest of it.
const PRODUCT_NEEDS = {
	'wpdefcs/highlights': [ 'highlights' ],
	'wpdefcs/marquee': [ 'highlights' ],
	'wpdefcs/faq': [ 'questions' ],
	'wpdefcs/testimonials': [ 'reviews' ],
	'wpdefcs/specs': [ 'specifications' ],
	'wpdefcs/gallery': [ 'gallery' ],
	'wpdefcs/gallery-grid': [ 'gallery' ],
};

/**
 * What a landing page asks of the product chosen for it: for each part of a
 * product one of its blocks shows, the fewest the product needs to have for
 * that block to be drawn.
 *
 * @param {string} content The content of the pattern.
 * @return {Object} The fewest by part: highlights, questions, reviews,
 *                  specifications, gallery.
 */
export function getProductNeeds( content ) {
	const needs = {};

	for ( const [ , name, json ] of String( content ?? '' ).matchAll(
		BLOCK
	) ) {
		let attributes;

		try {
			attributes = JSON.parse( json );
		} catch {
			continue;
		}

		if ( ! PRODUCT_SOURCES.includes( getSource( name, attributes ) ) ) {
			continue;
		}

		for ( const part of PRODUCT_NEEDS[ name ] ?? [] ) {
			// The technical sheet may ask for more than one specification.
			const fewest =
				'specifications' === part
					? Math.max( 1, Number( attributes.minRows ) || 1 )
					: 1;

			needs[ part ] = Math.max( needs[ part ] ?? 0, fewest );
		}
	}

	return needs;
}

/**
 * The parts a landing page shows that a product does not have enough of.
 *
 * @param {Object} needs   What the page asks (getProductNeeds()).
 * @param {Object} summary What the product has, as the server says it.
 * @return {string[]} The names of the parts that are missing.
 */
export function getMissingParts( needs, summary ) {
	return Object.entries( needs )
		.filter( ( [ part, fewest ] ) => ( summary?.[ part ] ?? 0 ) < fewest )
		.map( ( [ part ] ) => part );
}
