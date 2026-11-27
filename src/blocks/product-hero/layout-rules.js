/**
 * What the layouts of the Product Hero say about their elements: the table of
 * includes/assets/hero-layouts.json, which the server reads too
 * (includes/Blocks/ProductHero/LayoutRules.php).
 */
import elements from '../../../includes/assets/hero-elements.json';
import table from '../../../includes/assets/hero-layouts.json';

/**
 * @param {string} layout The layout.
 * @return {boolean} Whether its areas are no boxes (the stylesheet moves the lists).
 */
export const isGridLayout = ( layout ) => table.grid.includes( layout );

// The text of a title, with no markup.
const plain = ( html ) =>
	String( html ?? '' )
		.replace( /<[^>]*>/g, '' )
		.replace( /&nbsp;/g, ' ' )
		.trim();

/**
 * @param {string} layout The layout.
 * @return {{content: string[], zone: string[]}} The elements it shows, in the order of its drawing (decision 0017).
 */
export function getLayoutElements( layout ) {
	const found = table.elements[ layout ] ?? table.elements.split;

	return { content: found.content, zone: found.zone };
}

/**
 * @param {string} layout The layout.
 * @param {string} name   The element.
 * @return {boolean} Whether the layout shows it.
 */
export function showsElement( layout, name ) {
	const { content, zone } = getLayoutElements( layout );

	return content.includes( name ) || zone.includes( name );
}

/**
 * @param {string} layout    The layout.
 * @param {string} list      benefits or guarantees.
 * @param {string} placement Where the list is, in a layout that has a limit for each place.
 * @return {number} The most items the list has in the layout.
 */
export function getItemLimit( layout, list, placement = '' ) {
	const found = table.itemLimits?.[ layout ]?.[ list ];
	const limit =
		found && 'object' === typeof found ? found[ placement ] : found;

	return Math.min( elements.limits.items, limit ?? elements.limits.items );
}

/**
 * @param {string} layout The layout.
 * @return {number} The most buttons its drawing has.
 */
export const getButtonLimit = ( layout ) =>
	Math.min(
		elements.limits.buttons,
		table.itemLimits?.[ layout ]?.buttons ?? elements.limits.buttons
	);

/**
 * @param {string} layout The layout.
 * @return {number} The most photos its social proof has.
 */
export const getPhotoLimit = ( layout ) =>
	Math.min(
		elements.limits.photos,
		table.itemLimits?.[ layout ]?.photos ?? elements.limits.photos
	);

/**
 * @param {string} layout The layout.
 * @param {string} list   benefits or guarantees.
 * @return {string[]} The places the list can have in the layout, the first
 * being the one of an empty value; none when the layout reads what is saved.
 */
export const getPlacements = ( layout, list ) =>
	table.placements?.[ layout ]?.[ list ] ?? [];

/**
 * @param {string} layout The layout.
 * @param {string} list   benefits or guarantees.
 * @param {string} saved  What the Hero has.
 * @return {string} Where the list is drawn.
 */
export function getPlacement( layout, list, saved ) {
	const places = getPlacements( layout, list );

	return ! places.length || places.includes( saved ) ? saved : places[ 0 ];
}

/**
 * @param {string} layout The layout.
 * @param {string} html   The title as the block has it.
 * @return {number} How many steps of the layout the title is past: each has a
 * smaller size (0 in a layout with no steps).
 */
export function getTitleStep( layout, html ) {
	const length = Array.from( plain( html ) ).length;

	return ( table.titleSteps?.[ layout ] ?? [] ).filter(
		( step ) => length > step
	).length;
}

/**
 * @param {string} layout The layout.
 * @param {string} name   The text: an element, or a field of one.
 * @return {number|undefined} How long it should be at most in the layout: a
 * guide for the panel, never a limit of the server.
 */
export const getTextLimit = ( layout, name ) =>
	table.textLimits?.[ layout ]?.[ name ];
