/**
 * Size helpers for design attributes.
 *
 * Sizes are stored like core block supports store them: a theme preset as
 * "var:preset|spacing|50" (so it follows the theme, and PresetGuard can drop
 * it when a theme lacks it), or a typed length such as "24px". An empty
 * value keeps the block's default.
 */
import { useSettings } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';

const PRESET = /^var:preset\|([a-z-]+)\|([a-z0-9-]+)$/;
const LENGTH = /^(\d*\.?\d+)([a-z%]*)$/;

/**
 * Turn a stored size into CSS.
 *
 * @param {string} value Stored size.
 * @return {string|undefined} CSS value, or undefined when empty.
 */
export function toCssSize( value ) {
	if ( ! value ) {
		return undefined;
	}

	const preset = value.match( PRESET );

	return preset
		? `var(--wp--preset--${ preset[ 1 ] }--${ preset[ 2 ] })`
		: value;
}

/**
 * Split a typed length into number and unit.
 *
 * @param {string} value Stored size.
 * @return {{quantity: number, unit: string}|null} Parts, or null when the
 * value is not a plain length.
 */
export function parseLength( value ) {
	const match = String( value ?? '' ).match( LENGTH );

	return match
		? { quantity: parseFloat( match[ 1 ] ), unit: match[ 2 ] || 'px' }
		: null;
}

/**
 * Merge preset origins the way the editor does: custom first, then theme,
 * then WordPress's defaults when the theme keeps them; a slug appears once.
 *
 * @param {Array[]} origins Preset lists, highest priority first.
 * @return {Object[]} Presets.
 */
function mergeOrigins( origins ) {
	const seen = new Set();

	return origins
		.flat()
		.filter( ( preset ) => preset?.slug && ! seen.has( preset.slug ) )
		.map( ( preset ) => {
			seen.add( preset.slug );
			return preset;
		} );
}

/**
 * The theme's spacing scale, smallest first, preceded by "None".
 *
 * @return {Object[]} Presets: name, value to store and CSS size.
 */
export function useSpacingPresets() {
	const [ custom, theme, defaults, showDefaults ] = useSettings(
		'spacing.spacingSizes.custom',
		'spacing.spacingSizes.theme',
		'spacing.spacingSizes.default',
		'spacing.defaultSpacingSizes'
	);
	const sizes = mergeOrigins( [
		custom || [],
		theme || [],
		false === showDefaults ? [] : defaults || [],
	] );

	// Core's scale uses numeric slugs ("20", "30"…) in size order.
	if ( sizes.every( ( size ) => /^\d+$/.test( size.slug ) ) ) {
		sizes.sort( ( a, b ) => Number( a.slug ) - Number( b.slug ) );
	}

	return [
		{
			name: __( 'None', 'definitivo-commerce-studio' ),
			value: '0',
			size: '0',
		},
		...sizes.map( ( size ) => ( {
			name: size.name || size.slug,
			value: `var:preset|spacing|${ size.slug }`,
			size: size.size,
		} ) ),
	];
}

/**
 * Corner radius presets: the theme's, or a small scale of our own.
 *
 * @param {Object[]} extra Presets added to the plugin's own scale.
 * @return {Object[]} Presets: name, value to store and CSS size.
 */
export function useRadiusPresets( extra = [] ) {
	const [ custom, theme, defaults ] = useSettings(
		'border.radiusSizes.custom',
		'border.radiusSizes.theme',
		'border.radiusSizes.default'
	);
	const sizes = mergeOrigins( [ custom || [], theme || [], defaults || [] ] );

	if ( sizes.length ) {
		return [
			{
				name: __( 'None', 'definitivo-commerce-studio' ),
				value: '0',
				size: '0',
			},
			...sizes.map( ( size ) => ( {
				name: size.name || size.slug,
				value: `var:preset|border-radius|${ size.slug }`,
				size: size.size,
			} ) ),
		];
	}

	return [
		{
			name: __( 'None', 'definitivo-commerce-studio' ),
			value: '0',
			size: '0',
		},
		{
			name: __( 'Small', 'definitivo-commerce-studio' ),
			value: '0.25rem',
			size: '0.25rem',
		},
		{
			name: __( 'Medium', 'definitivo-commerce-studio' ),
			value: '0.5rem',
			size: '0.5rem',
		},
		{
			name: __( 'Large', 'definitivo-commerce-studio' ),
			value: '1rem',
			size: '1rem',
		},
		...extra,
	];
}

/**
 * The theme's font sizes, as the editor's font size picker lists them.
 *
 * @return {Object[]} Font sizes: name, slug and size.
 */
export function useFontSizes() {
	const [ custom, theme, defaults, showDefaults ] = useSettings(
		'typography.fontSizes.custom',
		'typography.fontSizes.theme',
		'typography.fontSizes.default',
		'typography.defaultFontSizes'
	);

	return mergeOrigins( [
		custom || [],
		theme || [],
		false === showDefaults ? [] : defaults || [],
	] );
}

// Widths that follow the theme's layout settings.
const LAYOUT_WIDTHS = {
	content: 'var(--wp--style--global--content-size, 100%)',
	wide: 'var(--wp--style--global--wide-size, 100%)',
};

/**
 * Block width presets: the theme's dimension sizes, then its content and
 * wide widths, then the full width.
 *
 * @return {Object[]} Presets: name, value to store and CSS size.
 */
export function useWidthPresets() {
	const [ custom, theme, defaults, showDefaults, layout ] = useSettings(
		'dimensions.dimensionSizes.custom',
		'dimensions.dimensionSizes.theme',
		'dimensions.dimensionSizes.default',
		'dimensions.defaultDimensionSizes',
		'layout'
	);
	const sizes = mergeOrigins( [
		custom || [],
		theme || [],
		false === showDefaults ? [] : defaults || [],
	] );

	return [
		...sizes.map( ( size ) => ( {
			name: size.name || size.slug,
			value: `var:preset|dimension|${ size.slug }`,
			size: size.size,
		} ) ),
		layout?.contentSize && {
			name: __( 'Content width', 'definitivo-commerce-studio' ),
			value: 'content',
			size: layout.contentSize,
		},
		layout?.wideSize && {
			name: __( 'Wide width', 'definitivo-commerce-studio' ),
			value: 'wide',
			size: layout.wideSize,
		},
		{
			name: __( 'Full width', 'definitivo-commerce-studio' ),
			value: '100%',
			size: '100%',
		},
	].filter( Boolean );
}

/**
 * Turn a stored block width into CSS.
 *
 * @param {string} value Stored width.
 * @return {string|undefined} CSS value, or undefined when empty.
 */
export function toCssWidth( value ) {
	return LAYOUT_WIDTHS[ value ] ?? toCssSize( value );
}
