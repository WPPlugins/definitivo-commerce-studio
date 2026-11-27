/**
 * Editor styles for a block's width, as the server render applies it
 * (includes/Design/BlockWidth.php).
 */
import {
	BLOCK_RADIUS,
	getBlockRadiusName,
	getBlockWidth,
	getRadiusChoice,
} from './widths';

/**
 * Convert a spacing value such as "var:preset|spacing|60" to CSS.
 *
 * @param {string|undefined} value Stored spacing value.
 * @return {string} CSS length.
 */
function toCssLength( value ) {
	// The editor stores "no margin" as a zero without a unit, and
	// calc(100% - 0) is not valid CSS: the whole max-width would be dropped.
	if ( ! value || /^-?0*\.?0+$/.test( value ) ) {
		return '0px';
	}

	return value.startsWith( 'var:' )
		? `var(--wp--${ value.slice( 4 ).replaceAll( '|', '--' ) })`
		: value;
}

/**
 * The style of the wrapper of a block that is a card: its width, centered,
 * with its side margins as the minimum space to the edges, and the rounding of
 * its corners. The server writes the same on the site
 * (BlockWidth::get_wrapper_attributes).
 *
 * @param {Object} attributes Block attributes.
 * @return {Object|undefined} The style, or nothing for a block of the full width.
 */
export function getBlockWidthStyle( attributes ) {
	const width = getBlockWidth( attributes.blockWidth );

	if ( ! width ) {
		return undefined;
	}

	const margin = attributes.style?.spacing?.margin;
	const left = toCssLength(
		typeof margin === 'string' ? margin : margin?.left
	);
	const right = toCssLength(
		typeof margin === 'string' ? margin : margin?.right
	);

	return {
		width: `${ width }px`,
		maxWidth: `calc(100% - ${ left } - ${ right })`,
		marginLeft: 'auto',
		marginRight: 'auto',
		'--wpdefcs-block-width': `${ width }px`,
		'--wpdefcs-block-radius': `${
			BLOCK_RADIUS[ getBlockRadiusName( attributes.blockRadius ) ]
		}px`,
	};
}

/**
 * The corners of a block of the full width, when its owner chose them: the
 * server writes the same on the site (BlockWidth::get_wrapper_attributes).
 *
 * @param {Object} attributes Block attributes.
 * @return {Object|undefined} The style, or nothing for a card and for square corners.
 */
export function getFullRadiusStyle( attributes ) {
	const radius = getBlockWidth( attributes.blockWidth )
		? 0
		: BLOCK_RADIUS[ getRadiusChoice( attributes ) ];

	return radius ? { '--wpdefcs-block-radius': `${ radius }px` } : undefined;
}
