/**
 * The font of an element of a block: one of the fonts of the site (the ones
 * of the theme, the ones its owner installed and the ones that come with this
 * plugin), or the font the theme gives the element.
 */
import { useSettings } from '@wordpress/block-editor';
import { SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

/**
 * @param {Object[]|Object} value What the editor has for the fonts of the site: a list, or
 *                                a list for each origin (the defaults, the theme, the owner).
 * @return {Object[]} The fonts, each once, by its slug.
 */
export function toFontList( value ) {
	const groups = Array.isArray( value )
		? [ value ]
		: Object.values( value ?? {} );
	const seen = new Set();

	return groups
		.flat()
		.filter(
			( font ) =>
				font?.slug && ! seen.has( font.slug ) && seen.add( font.slug )
		);
}

/**
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 * @param {string}                    props.name          The attribute that keeps
 *                                                        the slug of the font.
 * @param {string}                    [props.label]       What the field is called,
 *                                                        when a panel has more
 *                                                        than one font.
 * @return {Object} The field.
 */
export default function FontField( {
	attributes,
	setAttributes,
	name,
	label,
} ) {
	const [ families ] = useSettings( 'typography.fontFamilies' );
	const fonts = toFontList( families );
	const value = attributes[ name ] ?? '';

	return (
		<SelectControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			className="wpdefcs-panel-field"
			label={ label ?? __( 'Font', 'definitivo-commerce-studio' ) }
			value={ value }
			options={ [
				{
					value: '',
					label: __(
						'The one of the theme',
						'definitivo-commerce-studio'
					),
				},
				...fonts.map( ( font ) => ( {
					value: font.slug,
					label: font.name || font.slug,
				} ) ),
				// A font the site no longer has is still shown, by its slug.
				...( value && ! fonts.some( ( font ) => font.slug === value )
					? [ { value, label: value } ]
					: [] ),
			] }
			onChange={ ( slug ) => setAttributes( { [ name ]: slug } ) }
		/>
	);
}
