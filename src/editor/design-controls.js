/**
 * Controls for design attributes, shared by the blocks' design panels.
 *
 * useDesignControls() gives each panel the same building blocks: visual
 * options, switches, sizes with the theme's scale and a typed value, font
 * sizes, color lists and collapsed panels. Each one reads and writes one
 * attribute by name.
 */
import {
	FontSizePicker,
	PanelBody,
	ToggleControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import ColorDropdownList from './ColorDropdownList';
import { fromColorValue, toColorValue, useColorSettings } from './colors';
import LengthControl from './LengthControl';
import {
	useFontSizes,
	useRadiusPresets,
	useSpacingPresets,
	useWidthPresets,
} from './sizes';
import VisualOptionControl from './VisualOptionControl';
import './design-controls.scss';

export const SIZE_UNITS = [ 'px', 'em', 'rem', '%' ];

const FONT_SIZE_UNITS = [ 'px', 'em', 'rem' ];

const FONT_SIZE_PRESET = /^var:preset\|font-size\|(.+)$/;

// Buttons and tabs can also be fully rounded.
const FULL_RADIUS = [
	{
		name: __( 'Full', 'definitivo-commerce-studio' ),
		value: '9999px',
		size: '9999px',
	},
];

/**
 * Font size to store from the font size picker.
 *
 * @param {number|string|undefined} value        Picked size.
 * @param {Object|undefined}        selectedItem Picked preset, if any.
 * @return {string} Preset reference, typed size, or empty for the default.
 */
export function toStoredFontSize( value, selectedItem ) {
	if ( selectedItem?.slug ) {
		return `var:preset|font-size|${ selectedItem.slug }`;
	}

	if ( typeof value === 'number' ) {
		return `${ value }px`;
	}

	return value || '';
}

/**
 * Controls bound to a block's attributes.
 *
 * @param {Object}                       attributes    Block attributes.
 * @param {(attributes: Object) => void} setAttributes Block attribute setter.
 * @return {Object} Control builders, the theme's presets and colors.
 */
export function useDesignControls( attributes, setAttributes ) {
	const { colors, palette, allowCustom } = useColorSettings();
	const presets = {
		spacing: useSpacingPresets(),
		radius: useRadiusPresets(),
		fullRadius: useRadiusPresets( FULL_RADIUS ),
		width: useWidthPresets(),
		fontSizes: useFontSizes(),
	};

	const set = ( name ) => ( value ) => setAttributes( { [ name ]: value } );

	const option = ( name, label, options ) => (
		<VisualOptionControl
			className="wpdefcs-panel-field"
			label={ label }
			value={ attributes[ name ] }
			options={ options }
			onChange={ set( name ) }
		/>
	);

	const toggle = ( name, label, help ) => (
		<ToggleControl
			__nextHasNoMarginBottom
			className="wpdefcs-panel-field"
			label={ label }
			help={ help }
			checked={ attributes[ name ] }
			onChange={ set( name ) }
		/>
	);

	const length = ( name, label, sizePresets, props ) => (
		<div className="wpdefcs-panel-field">
			<LengthControl
				label={ label }
				value={ attributes[ name ] }
				presets={ sizePresets }
				units={ SIZE_UNITS }
				onChange={ set( name ) }
				{ ...props }
			/>
		</div>
	);

	const fontSize = ( name ) => {
		const preset = String( attributes[ name ] ?? '' ).match(
			FONT_SIZE_PRESET
		);

		return (
			<div className="wpdefcs-panel-field">
				<FontSizePicker
					__next40pxDefaultSize
					fontSizes={ presets.fontSizes }
					value={
						preset
							? presets.fontSizes.find(
									( item ) => item.slug === preset[ 1 ]
								)?.size
							: attributes[ name ] || undefined
					}
					units={ FONT_SIZE_UNITS }
					withSlider
					onChange={ ( value, selectedItem ) =>
						setAttributes( {
							[ name ]: toStoredFontSize( value, selectedItem ),
						} )
					}
				/>
			</div>
		);
	};

	// Fields: [ attribute, label ] pairs; falsy entries are skipped.
	const colorList = ( fields ) => (
		<div className="wpdefcs-panel-field">
			<ColorDropdownList
				colors={ colors }
				allowCustom={ allowCustom }
				settings={ fields
					.filter( Boolean )
					.map( ( [ name, label ] ) => ( {
						label,
						value: toColorValue( attributes[ name ], palette ),
						onChange: ( value ) =>
							setAttributes( {
								[ name ]: fromColorValue( value, palette ),
							} ),
					} ) ) }
			/>
		</div>
	);

	const subheading = ( text ) => (
		<p className="wpdefcs-panel-subheading">{ text }</p>
	);

	const help = ( text ) => <p className="wpdefcs-panel-help">{ text }</p>;

	// Panels start collapsed, so the Styles tab reads as a list of elements.
	const panel = ( title, children ) => (
		<PanelBody title={ title } initialOpen={ false }>
			{ children }
		</PanelBody>
	);

	return {
		set,
		option,
		toggle,
		length,
		fontSize,
		colorList,
		subheading,
		help,
		panel,
		presets,
		colors,
		palette,
		allowCustom,
	};
}
