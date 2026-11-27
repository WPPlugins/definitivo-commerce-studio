/**
 * Layout helpers shared by every block.
 *
 * A block marks each attribute in block.json with its group:
 * `"wpdefcsGroup": "content"`, `"layout"` or `"color"`. Layouts only ever
 * write the "layout" group, so products, text, colors and the WordPress
 * features from the block supports are never touched when a layout is
 * applied or restored. The attribute that records the layout, `layoutName`,
 * has no group.
 */
import { isMissingPreset } from './theme-presets';

const LAYOUT_GROUP = 'layout';

/**
 * List the attribute names of the "layout" group declared in block.json.
 *
 * @param {Object} metadata Block metadata (block.json).
 * @return {string[]} Attribute names.
 */
export function getLayoutAttributeNames( metadata ) {
	return Object.keys( metadata.attributes ).filter(
		( name ) => LAYOUT_GROUP === metadata.attributes[ name ].wpdefcsGroup
	);
}

/**
 * Resolve every attribute of the "layout" group for a layout, using
 * block.json defaults for anything the layout leaves out.
 *
 * Given the theme's preset slugs, a value that points to a preset the theme
 * does not offer counts as the block.json default, so a layout never applies
 * a value the theme cannot display.
 *
 * @param {Object}      metadata Block metadata (block.json).
 * @param {Object}      layout   Layout definition.
 * @param {Object|null} slugs    Theme preset slugs, from getThemePresetSlugs();
 *                               without them, values stay as defined.
 * @return {Object} Layout attributes.
 */
export function getLayoutValues( metadata, layout, slugs = null ) {
	return getLayoutAttributeNames( metadata ).reduce( ( values, name ) => {
		const fallback = metadata.attributes[ name ].default;
		const value = name in layout.design ? layout.design[ name ] : fallback;

		values[ name ] =
			slugs && isMissingPreset( value, slugs ) ? fallback : value;

		return values;
	}, {} );
}

/**
 * Attributes to set when a layout is applied or restored: one update with
 * every value of the "layout" group and the layout's name.
 *
 * @param {Object}      metadata Block metadata (block.json).
 * @param {Object}      layout   Layout definition.
 * @param {Object|null} slugs    Theme preset slugs.
 * @return {Object} Attributes for setAttributes().
 */
export function getLayoutAttributes( metadata, layout, slugs = null ) {
	return {
		...getLayoutValues( metadata, layout, slugs ),
		layoutName: layout.name,
	};
}

/**
 * Whether the block's "layout" group differs from a layout.
 *
 * @param {Object}      metadata   Block metadata (block.json).
 * @param {Object}      attributes Current block attributes.
 * @param {Object}      layout     Layout definition.
 * @param {Object|null} slugs      Theme preset slugs.
 * @return {boolean} True when at least one layout attribute changed.
 */
export function isLayoutModified( metadata, attributes, layout, slugs = null ) {
	const values = getLayoutValues( metadata, layout, slugs );

	return Object.keys( values ).some(
		( name ) => attributes[ name ] !== values[ name ]
	);
}

/**
 * Describe the layout the block follows: always the one recorded in
 * `layoutName`, or the block.json default when that name is unknown.
 *
 * @param {Object}      metadata   Block metadata (block.json).
 * @param {Object}      attributes Current block attributes.
 * @param {Object[]}    layouts    The block's layouts.
 * @param {Object|null} slugs      Theme preset slugs.
 * @return {{layout: Object, isModified: boolean}} Active layout state.
 */
export function getActiveLayout( metadata, attributes, layouts, slugs = null ) {
	const layout =
		layouts.find( ( { name } ) => name === attributes.layoutName ) ||
		layouts.find(
			( { name } ) => name === metadata.attributes.layoutName.default
		);

	return {
		layout,
		isModified: isLayoutModified( metadata, attributes, layout, slugs ),
	};
}
