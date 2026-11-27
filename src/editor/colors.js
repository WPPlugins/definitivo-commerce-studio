/**
 * Color helpers for design attributes.
 *
 * Palette colors are stored as "var:preset|color|slug", like core block
 * supports do, so they follow the theme and PresetGuard can drop them when a
 * theme no longer has that color. Custom colors are stored as their value.
 */
import {
	getColorObjectByColorValue,
	useSettings,
} from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';

const PRESET = /^var:preset\|color\|(.+)$/;

/**
 * The color choices of the blocks' panels: the palettes of the theme, grouped
 * by origin as the editor's own color panels show them (without WordPress's
 * default palette when the theme turns it off), and the picker of an exact
 * color.
 *
 * The picker is always there, also in a theme that turns custom colors off
 * for the core blocks: the blocks of the plugin are sold by their design, and
 * the owner asked to choose any color in them. A color picked there is kept
 * as its value, which follows no theme.
 *
 * @return {{colors: Object[], palette: Object[], allowCustom: boolean}}
 * Palettes grouped by origin for the pickers, every palette entry for
 * reading stored values, and whether an exact color can be picked (always).
 */
export function useColorSettings() {
	const [ custom, theme, defaults, showDefaults ] = useSettings(
		'color.palette.custom',
		'color.palette.theme',
		'color.palette.default',
		'color.defaultPalette'
	);

	const origins = [
		{
			name: __( 'Theme', 'definitivo-commerce-studio' ),
			colors: theme,
		},
		{
			name: __( 'Default', 'definitivo-commerce-studio' ),
			colors: showDefaults ? defaults : [],
		},
		{
			name: __( 'Custom', 'definitivo-commerce-studio' ),
			colors: custom,
		},
	];

	return {
		colors: origins.filter( ( origin ) => origin.colors?.length ),
		// Includes hidden defaults, so colors saved before still display.
		palette: [
			...( custom || [] ),
			...( theme || [] ),
			...( defaults || [] ),
		],
		allowCustom: true,
	};
}

/**
 * Turn a stored color into the value color pickers expect.
 *
 * @param {string}   stored  Stored color.
 * @param {Object[]} palette Palette entries.
 * @return {string|undefined} Color value, or undefined when unset.
 */
export function toColorValue( stored, palette ) {
	if ( ! stored ) {
		return undefined;
	}

	const match = stored.match( PRESET );

	return match
		? palette.find( ( entry ) => entry.slug === match[ 1 ] )?.color
		: stored;
}

/**
 * Turn a picked color into the value to store.
 *
 * @param {string|undefined} value   Picked color value.
 * @param {Object[]}         palette Palette entries.
 * @return {string} Stored color, or an empty string when cleared.
 */
export function fromColorValue( value, palette ) {
	if ( ! value ) {
		return '';
	}

	const preset = getColorObjectByColorValue( palette, value );

	return preset?.slug ? `var:preset|color|${ preset.slug }` : value;
}
