/**
 * Size control: a scale of presets on a slider, or a typed value with unit.
 *
 * Works like the editor's own spacing controls, which are still
 * experimental, using only stable components.
 */
import { Button, RangeControl, SelectControl } from '@wordpress/components';
import { useInstanceId } from '@wordpress/compose';
import { useState } from '@wordpress/element';
import { __ } from '@wordpress/i18n';

import { parseLength } from './sizes';
import './length-control.scss';

// Slider range per unit; the number field accepts the same range.
const UNIT_RANGES = {
	px: { max: 200, step: 1 },
	em: { max: 12, step: 0.05 },
	rem: { max: 12, step: 0.05 },
	'%': { max: 100, step: 1 },
	vw: { max: 20, step: 0.5 },
};

// Same drawing as the editor's "Set custom size" button.
const customSizeIcon = (
	<svg
		xmlns="http://www.w3.org/2000/svg"
		viewBox="0 0 24 24"
		width="24"
		height="24"
		aria-hidden="true"
		focusable="false"
	>
		<path d="m19 7.5h-7.628c-.3089-.87389-1.1423-1.5-2.122-1.5-.97966 0-1.81309.62611-2.12197 1.5h-2.12803v1.5h2.12803c.30888.87389 1.14231 1.5 2.12197 1.5.9797 0 1.8131-.62611 2.122-1.5h7.628z" />
		<path d="m19 15h-2.128c-.3089-.8739-1.1423-1.5-2.122-1.5s-1.8131.6261-2.122 1.5h-7.628v1.5h7.628c.3089.8739 1.1423 1.5 2.122 1.5s1.8131-.6261 2.122-1.5h2.128z" />
	</svg>
);

/**
 * @param {Object}                  props
 * @param {string}                  props.label        Control label.
 * @param {string}                  props.value        Stored size; empty for the default.
 * @param {(value: string) => void} props.onChange     Called with the size to store.
 * @param {Object[]}                props.presets      Scale: name, value to store, CSS size.
 * @param {string[]}                props.units        Units for typed values.
 * @param {string}                  props.emptyLabel   Shown when the value is empty.
 * @param {string}                  props.defaultValue Preset the default matches, for
 *                                                     the slider's resting position.
 * @param {Object}                  props.ranges       Slider range per unit ({ max, step }),
 *                                                     over the defaults.
 */
export default function LengthControl( {
	label,
	value,
	onChange,
	presets = [],
	units = [ 'px', 'em', 'rem' ],
	emptyLabel,
	defaultValue,
	ranges,
} ) {
	const labelId = useInstanceId( LengthControl, 'wpdefcs-length-control' );
	const presetIndex = presets.findIndex(
		( preset ) => preset.value === value
	);
	const [ isCustom, setIsCustom ] = useState(
		!! value && -1 === presetIndex
	);
	const [ chosenUnit, setChosenUnit ] = useState( units[ 0 ] );
	const showCustom = isCustom || ! presets.length;

	// A preset shows its own size in the typed field, until it is edited.
	const length =
		parseLength( value ) ?? parseLength( presets[ presetIndex ]?.size );
	const unit = length?.unit ?? chosenUnit;
	const range = ranges?.[ unit ] ?? UNIT_RANGES[ unit ] ?? UNIT_RANGES.px;
	const unitOptions = [ ...new Set( [ ...units, unit ] ) ].map(
		( item ) => ( {
			label: item,
			value: item,
		} )
	);

	let current = emptyLabel;

	if ( presetIndex > -1 ) {
		current = presets[ presetIndex ].name;
	} else if ( value ) {
		current = value;
	}

	return (
		<div
			className="wpdefcs-length-control"
			role="group"
			aria-labelledby={ labelId }
		>
			<div className="wpdefcs-length-control__header">
				<span className="wpdefcs-length-control__titles">
					<span
						id={ labelId }
						className="wpdefcs-length-control__label"
					>
						{ label }
					</span>
					<span className="wpdefcs-length-control__current">
						{ current }
					</span>
				</span>
				{ !! value && (
					<Button
						variant="tertiary"
						size="small"
						onClick={ () => onChange( '' ) }
					>
						{ __( 'Reset', 'definitivo-commerce-studio' ) }
					</Button>
				) }
				{ presets.length > 0 && (
					<Button
						size="small"
						icon={ customSizeIcon }
						label={
							isCustom
								? __(
										'Use size preset',
										'definitivo-commerce-studio'
									)
								: __(
										'Set custom size',
										'definitivo-commerce-studio'
									)
						}
						isPressed={ isCustom }
						onClick={ () => setIsCustom( ! isCustom ) }
					/>
				) }
			</div>

			{ showCustom ? (
				<div className="wpdefcs-length-control__custom">
					<RangeControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-length-control__range"
						label={ label }
						hideLabelFromVision
						value={ length?.quantity }
						min={ 0 }
						max={ range.max }
						step={ range.step }
						onChange={ ( quantity ) =>
							onChange(
								undefined === quantity ||
									Number.isNaN( quantity )
									? ''
									: `${ quantity }${ unit }`
							)
						}
					/>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-length-control__unit"
						label={ __( 'Unit', 'definitivo-commerce-studio' ) }
						hideLabelFromVision
						value={ unit }
						options={ unitOptions }
						onChange={ ( newUnit ) => {
							setChosenUnit( newUnit );

							if ( length ) {
								onChange( `${ length.quantity }${ newUnit }` );
							}
						} }
					/>
				</div>
			) : (
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ label }
					hideLabelFromVision
					value={ presetIndex > -1 ? presetIndex : undefined }
					initialPosition={ Math.max(
						0,
						presets.findIndex(
							( preset ) => preset.value === defaultValue
						)
					) }
					min={ 0 }
					max={ presets.length - 1 }
					step={ 1 }
					marks
					withInputField={ false }
					renderTooltipContent={ ( index ) => presets[ index ]?.name }
					onChange={ ( index ) =>
						onChange( presets[ index ]?.value ?? '' )
					}
				/>
			) }
		</div>
	);
}
