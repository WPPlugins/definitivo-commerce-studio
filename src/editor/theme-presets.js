/**
 * Presets the active theme provides, and the rule for references to them.
 *
 * Shared by the preset guard, which drops missing presets when the editor
 * reads a block, and by the layout helpers, which never apply a value the
 * theme does not offer. Importing this module has no side effects.
 */

export const PRESET_REFERENCE =
	/^var:preset\|(color|gradient|spacing|font-size|border-radius|dimension)\|(.+)$/;

/**
 * Whether a value references a preset that is missing.
 *
 * @param {unknown} value Stored value.
 * @param {Object}  slugs Available slugs: a Set per preset type.
 * @return {boolean} True for a reference to a missing preset.
 */
export function isMissingPreset( value, slugs ) {
	const match =
		typeof value === 'string' ? value.match( PRESET_REFERENCE ) : null;

	return (
		!! match &&
		!! slugs[ match[ 1 ] ] &&
		! slugs[ match[ 1 ] ].has( match[ 2 ] )
	);
}

/**
 * The preset slugs of the active theme, as listed by PresetGuard.php.
 *
 * @return {Object|null} A Set of slugs per preset type, or null while the
 *                       site has not listed its presets.
 */
export function getThemePresetSlugs() {
	const available = window.wpdefcsPresetSlugs;

	if ( ! available ) {
		return null;
	}

	return Object.fromEntries(
		Object.entries( available ).map( ( [ type, list ] ) => [
			type,
			new Set( list ),
		] )
	);
}
