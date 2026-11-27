/**
 * The icon of a block of the plugin: its drawing in the color of the plugin,
 * so that its blocks are told apart, in the inserter and in the list of
 * blocks, from the ones of WordPress and of other plugins.
 */

// The blue of the plugin, chosen by the owner. It is read on the white of the
// inserter (a contrast of 6 to 1, more than the 3 to 1 a drawing needs).
export const ICON_COLOR = '#3c4fd7';

/**
 * A drawing as the icon of a block, in the color of the plugin.
 *
 * @param {Object} src The drawing: an SVG element.
 * @return {{src: Object, foreground: string}} The icon.
 */
export function brandIcon( src ) {
	return { src, foreground: ICON_COLOR };
}
