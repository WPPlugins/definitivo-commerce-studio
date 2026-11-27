/**
 * Weight, line height, case and letter spacing of one text of the card.
 * Empty is the default: the layout's and the theme's.
 */
import { RangeControl, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

// The limits are the server's: a value outside them is never applied.
export const LINE_HEIGHT = { min: 0.8, max: 3, step: 0.05 };
export const LETTER_SPACING = { min: -0.1, max: 0.5, step: 0.01 };

const WEIGHT_OPTIONS = [
	{ value: '', label: __( 'Default', 'definitivo-commerce-studio' ) },
	...[ 100, 200, 300, 400, 500, 600, 700, 800, 900 ].map( ( weight ) => ( {
		value: String( weight ),
		label: String( weight ),
	} ) ),
];

const TRANSFORM_OPTIONS = [
	{ value: '', label: __( 'Default', 'definitivo-commerce-studio' ) },
	{ value: 'none', label: __( 'None', 'definitivo-commerce-studio' ) },
	{
		value: 'uppercase',
		label: __( 'UPPERCASE', 'definitivo-commerce-studio' ),
	},
	{
		value: 'lowercase',
		label: __( 'lowercase', 'definitivo-commerce-studio' ),
	},
	{
		value: 'capitalize',
		label: __( 'Capitalize', 'definitivo-commerce-studio' ),
	},
];

/**
 * @param {Object}                    props
 * @param {string}                    props.element       "title", "description" or "price".
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Sets block attributes.
 */
export default function TypographyControls( {
	element,
	attributes,
	setAttributes,
} ) {
	const lineHeight = parseFloat( attributes[ `${ element }LineHeight` ] );
	const letterSpacing = parseFloat(
		attributes[ `${ element }LetterSpacing` ]
	);
	const setNumber = ( name ) => ( value ) =>
		setAttributes( {
			[ `${ element }${ name }` ]:
				undefined === value || Number.isNaN( value )
					? ''
					: String( value ),
		} );

	return (
		<>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Font weight', 'definitivo-commerce-studio' ) }
				value={ attributes[ `${ element }Weight` ] }
				options={ WEIGHT_OPTIONS }
				onChange={ ( value ) =>
					setAttributes( { [ `${ element }Weight` ]: value } )
				}
			/>
			<RangeControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Line height', 'definitivo-commerce-studio' ) }
				value={ Number.isNaN( lineHeight ) ? undefined : lineHeight }
				{ ...LINE_HEIGHT }
				allowReset
				initialPosition={ 1.4 }
				onChange={ setNumber( 'LineHeight' ) }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Letter case', 'definitivo-commerce-studio' ) }
				value={ attributes[ `${ element }Transform` ] }
				options={ TRANSFORM_OPTIONS }
				onChange={ ( value ) =>
					setAttributes( { [ `${ element }Transform` ]: value } )
				}
			/>
			<RangeControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Letter spacing (em)',
					'definitivo-commerce-studio'
				) }
				value={
					Number.isNaN( letterSpacing ) ? undefined : letterSpacing
				}
				{ ...LETTER_SPACING }
				allowReset
				initialPosition={ 0 }
				onChange={ setNumber( 'LetterSpacing' ) }
			/>
		</>
	);
}
