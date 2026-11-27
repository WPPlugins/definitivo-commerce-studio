/**
 * The colors a merchant chose for the block, read for the contrast warning.
 *
 * A color of the block is a palette slug (`textColor`), a stored preset or a
 * custom value (`style.color`); the colors of the Hero's own panels are stored
 * the same way. Empty is the theme's.
 */
import { toColorValue } from '../../editor/colors';

/**
 * @param {Object}   attributes Block attributes.
 * @param {Object[]} palette    Palette entries: slug and color.
 * @return {{text: string, secondary: string, background: string}}
 * The colors as the editor can read them; background is "gradient" when the
 * block has a gradient, which cannot be read.
 */
export function getBlockColors( attributes, palette ) {
	const fromSlug = ( slug ) =>
		palette.find( ( entry ) => entry.slug === slug )?.color ?? '';
	const color = attributes.style?.color ?? {};
	const stored = ( value ) => ( value ? toColorValue( value, palette ) : '' );
	const hasGradient = !! ( attributes.gradient || color.gradient );

	return {
		text: stored( color.text ) || fromSlug( attributes.textColor ),
		secondary: stored( attributes.secondaryColor ),
		background: hasGradient
			? 'gradient'
			: stored( color.background ) ||
				fromSlug( attributes.backgroundColor ),
	};
}
