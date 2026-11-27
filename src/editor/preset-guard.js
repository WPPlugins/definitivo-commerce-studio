/**
 * Ignore presets the active theme no longer provides.
 *
 * Mirrors PresetGuard.php: when the editor reads a block of this plugin, any
 * color, gradient, spacing, font size, corner radius or dimension that points
 * to a slug missing from the theme is dropped, so the theme's own styles
 * apply instead of an undefined CSS variable (for example, button text
 * inheriting the same color as its background after a theme switch). The
 * cleaned attributes are saved with the next update.
 */
import { addFilter, hasFilter } from '@wordpress/hooks';

import { getThemePresetSlugs, isMissingPreset } from './theme-presets';

const NAMESPACE = 'wpdefcs/preset-guard';

const SLUG_ATTRIBUTES = {
	textColor: 'color',
	backgroundColor: 'color',
	borderColor: 'color',
	gradient: 'gradient',
};

/**
 * Drop references to missing presets, and any groups left empty.
 *
 * @param {Object} style Style attribute, or part of it.
 * @param {Object} slugs Available slugs: a Set per preset type.
 * @return {Object|undefined} Cleaned style, or undefined when nothing is left.
 */
function cleanStyle( style, slugs ) {
	const cleaned = {};

	Object.entries( style ).forEach( ( [ key, value ] ) => {
		if ( value && typeof value === 'object' ) {
			const nested = cleanStyle( value, slugs );

			if ( nested ) {
				cleaned[ key ] = nested;
			}

			return;
		}

		if ( ! isMissingPreset( value, slugs ) ) {
			cleaned[ key ] = value;
		}
	} );

	return Object.keys( cleaned ).length ? cleaned : undefined;
}

/**
 * Remove preset references that the active theme does not define.
 *
 * @param {Object} attributes Block attributes.
 * @param {Object} blockType  Block type, for attribute defaults.
 * @param {Object} slugs      Available slugs: a Set per preset type.
 * @return {Object} Attributes without missing presets.
 */
function removeMissingPresets( attributes, blockType, slugs ) {
	const cleaned = { ...attributes };

	Object.entries( SLUG_ATTRIBUTES ).forEach( ( [ name, type ] ) => {
		if (
			typeof cleaned[ name ] === 'string' &&
			! slugs[ type ].has( cleaned[ name ] )
		) {
			delete cleaned[ name ];
		}
	} );

	// The blocks' own color attributes go back to their default, such as a
	// card border color stored as "var:preset|color|…".
	Object.entries( cleaned ).forEach( ( [ name, value ] ) => {
		if ( isMissingPreset( value, slugs ) ) {
			cleaned[ name ] = blockType.attributes?.[ name ]?.default;
		}
	} );

	if ( cleaned.style && typeof cleaned.style === 'object' ) {
		const style = cleanStyle( cleaned.style, slugs );

		if ( style ) {
			cleaned.style = style;
		} else {
			delete cleaned.style;
		}
	}

	return cleaned;
}

// Each block bundle imports this module; register the filter only once.
if ( ! hasFilter( 'blocks.getBlockAttributes', NAMESPACE ) ) {
	addFilter(
		'blocks.getBlockAttributes',
		NAMESPACE,
		( attributes, blockType ) => {
			if ( ! blockType.name.startsWith( 'wpdefcs/' ) ) {
				return attributes;
			}

			const slugs = getThemePresetSlugs();

			return slugs
				? removeMissingPresets( attributes, blockType, slugs )
				: attributes;
		}
	);
}
