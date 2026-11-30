import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';

import { useDesignControls } from '../../../editor/design-controls';
import FontField from '../../../editor/FontField';

const FIELDS = 'wpdefcs-button-fields';

// Where the button sits in its place.
const ALIGN_OPTIONS = [
	{
		value: 'start',
		label: __( 'Start', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignLeft } />,
	},
	{
		value: 'center',
		label: __( 'Center', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignCenter } />,
	},
	{
		value: 'end',
		label: __( 'End', 'definitivo-commerce-studio' ),
		icon: <Icon icon={ alignRight } />,
	},
];

/**
 * A choice among a few named options.
 *
 * @param {Object}                  props
 * @param {string}                  props.label    What is chosen.
 * @param {string}                  props.value    The choice.
 * @param {Array}                   props.options  [ value, label ] of each option.
 * @param {(value: string) => void} props.onChange Called with the new choice.
 * @param {string}                  props.help     Explanation under the field.
 */
function Choice( { label, value, options, onChange, help } ) {
	return (
		<SelectControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ help }
			value={ value }
			options={ options.map( ( [ name, text ] ) => ( {
				value: name,
				label: text,
			} ) ) }
			onChange={ onChange }
		/>
	);
}

/**
 * The Styles tab of the Button block: how it looks (its kind, its size, its
 * width and where it sits), what it does under the pointer, its colors at
 * rest and under the pointer, its text and its shape.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function StylePanels( { attributes, setAttributes } ) {
	const { colorList, fontSize, help, length, option, panel, presets } =
		useDesignControls( attributes, setAttributes );
	const set = ( name ) => ( value ) => setAttributes( { [ name ]: value } );
	const toggle = ( name, label, text ) => (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ label }
			help={ text }
			checked={ !! attributes[ name ] }
			onChange={ set( name ) }
		/>
	);

	return (
		<>
			<PanelBody
				title={ __( 'Look', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className={ FIELDS }>
					<Choice
						label={ __( 'Kind', 'definitivo-commerce-studio' ) }
						value={ attributes.variant }
						onChange={ set( 'variant' ) }
						options={ [
							[
								'fill',
								__( 'Filled', 'definitivo-commerce-studio' ),
							],
							[
								'outline',
								__( 'Outlined', 'definitivo-commerce-studio' ),
							],
							[
								'ghost',
								__(
									'Text with a background under the pointer',
									'definitivo-commerce-studio'
								),
							],
							[
								'link',
								__(
									'Text with a line under it',
									'definitivo-commerce-studio'
								),
							],
						] }
					/>
					<Choice
						label={ __( 'Size', 'definitivo-commerce-studio' ) }
						value={ attributes.size }
						onChange={ set( 'size' ) }
						options={ [
							[
								'small',
								__( 'Small', 'definitivo-commerce-studio' ),
							],
							[
								'medium',
								__(
									'Medium (the one of the theme)',
									'definitivo-commerce-studio'
								),
							],
							[
								'large',
								__( 'Large', 'definitivo-commerce-studio' ),
							],
						] }
					/>
					{ toggle(
						'fullWidth',
						__(
							'As wide as its place',
							'definitivo-commerce-studio'
						)
					) }
					{ ! attributes.fullWidth &&
						option(
							'buttonAlign',
							__( 'Alignment', 'definitivo-commerce-studio' ),
							ALIGN_OPTIONS
						) }
				</div>
			</PanelBody>
			<PanelBody
				title={ __(
					'Under the pointer',
					'definitivo-commerce-studio'
				) }
				initialOpen
			>
				<div className={ FIELDS }>
					<Choice
						label={ __( 'Effect', 'definitivo-commerce-studio' ) }
						help={ __(
							'The focus of the keyboard gets the same. A visitor who asked for less motion gets the colors, without the move.',
							'definitivo-commerce-studio'
						) }
						value={ attributes.hoverEffect }
						onChange={ set( 'hoverEffect' ) }
						options={ [
							[
								'lift',
								__(
									'Rises, over a shadow',
									'definitivo-commerce-studio'
								),
							],
							[
								'grow',
								__(
									'Grows a little',
									'definitivo-commerce-studio'
								),
							],
							[
								'sweep',
								__(
									'The color comes in from the side',
									'definitivo-commerce-studio'
								),
							],
							[
								'icon',
								__(
									'The icon moves',
									'definitivo-commerce-studio'
								),
							],
							[
								'none',
								__(
									'Only the colors change',
									'definitivo-commerce-studio'
								),
							],
						] }
					/>
				</div>
				{ colorList( [
					[
						'hoverInkColor',
						__( 'Text', 'definitivo-commerce-studio' ),
					],
					[
						'hoverFillColor',
						__( 'Background', 'definitivo-commerce-studio' ),
					],
					[
						'hoverLineColor',
						__( 'Border', 'definitivo-commerce-studio' ),
					],
				] ) }
				{ help(
					__(
						'A color left empty is made from the colors of the button at rest: a filled button takes a step toward the color of its text, and an outlined one is filled.',
						'definitivo-commerce-studio'
					)
				) }
			</PanelBody>
			{ panel(
				__( 'Colors', 'definitivo-commerce-studio' ),
				<>
					{ colorList( [
						[
							'inkColor',
							__( 'Text', 'definitivo-commerce-studio' ),
						],
						[
							'fillColor',
							__( 'Background', 'definitivo-commerce-studio' ),
						],
						[
							'lineColor',
							__( 'Border', 'definitivo-commerce-studio' ),
						],
					] ) }
					{ help(
						__(
							'A color left empty follows the theme: a filled button takes its accent color, and the others the color of the text around them.',
							'definitivo-commerce-studio'
						)
					) }
				</>
			) }
			{ panel(
				__( 'Text', 'definitivo-commerce-studio' ),
				<div className={ FIELDS }>
					<FontField
						attributes={ attributes }
						setAttributes={ setAttributes }
						name="textFont"
					/>
					{ fontSize( 'textSize' ) }
					<Choice
						label={ __( 'Weight', 'definitivo-commerce-studio' ) }
						value={ attributes.fontWeight }
						onChange={ set( 'fontWeight' ) }
						options={ [
							[
								'',
								__(
									'The one of the theme',
									'definitivo-commerce-studio'
								),
							],
							[ '400', '400' ],
							[ '500', '500' ],
							[ '600', '600' ],
							[ '700', '700' ],
							[ '800', '800' ],
							[ '900', '900' ],
						] }
					/>
					{ toggle(
						'uppercase',
						__( 'Capital letters', 'definitivo-commerce-studio' )
					) }
					{ length(
						'letterSpacing',
						__(
							'Space between letters',
							'definitivo-commerce-studio'
						),
						[],
						{ units: [ 'em', 'px' ] }
					) }
					{ length(
						'iconSize',
						__( 'Size of the icon', 'definitivo-commerce-studio' ),
						[],
						{ units: [ 'em', 'px', 'rem' ] }
					) }
				</div>
			) }
			{ panel(
				__( 'Shape', 'definitivo-commerce-studio' ),
				<div className={ FIELDS }>
					{ length(
						'radius',
						__( 'Corner radius', 'definitivo-commerce-studio' ),
						presets.fullRadius
					) }
					{ length(
						'paddingY',
						__(
							'Room above and under the text',
							'definitivo-commerce-studio'
						),
						presets.spacing
					) }
					{ length(
						'paddingX',
						__(
							'Room at the sides of the text',
							'definitivo-commerce-studio'
						),
						presets.spacing
					) }
					{ length(
						'lineWidth',
						__(
							'Thickness of the border',
							'definitivo-commerce-studio'
						),
						[],
						{ units: [ 'px' ] }
					) }
					{ toggle(
						'shadow',
						__(
							'A shadow under the button',
							'definitivo-commerce-studio'
						)
					) }
				</div>
			) }
		</>
	);
}
