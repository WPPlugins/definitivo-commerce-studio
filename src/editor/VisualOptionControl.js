/**
 * Picker that shows each option as a small drawing with a label.
 *
 * Uses a fieldset with toggle buttons instead of the experimental
 * ToggleGroupControl, so it relies only on stable markup and styles.
 */
import './visual-option-control.scss';

// From this many options on, buttons get too narrow for regular labels.
const COMPACT_OPTION_COUNT = 5;

/**
 * @param {Object}                  props
 * @param {string}                  props.label     Group label.
 * @param {string}                  props.value     Selected value.
 * @param {Object[]}                props.options   Options: value, label, icon and an
 *                                                  optional shortLabel shown instead
 *                                                  of the label.
 * @param {(value: string) => void} props.onChange  Called with the chosen value.
 * @param {string}                  props.className Extra class names.
 */
export default function VisualOptionControl( {
	label,
	value,
	options,
	onChange,
	className,
} ) {
	const isCompact = options.length >= COMPACT_OPTION_COUNT;

	return (
		<fieldset
			className={ [
				'wpdefcs-visual-option',
				isCompact && 'wpdefcs-visual-option--compact',
				className,
			]
				.filter( Boolean )
				.join( ' ' ) }
		>
			<legend className="wpdefcs-visual-option__legend">{ label }</legend>
			<div
				className="wpdefcs-visual-option__options"
				style={ { '--wpdefcs-option-count': options.length } }
			>
				{ options.map( ( option ) => (
					<button
						key={ option.value }
						type="button"
						className="wpdefcs-visual-option__option"
						aria-pressed={ option.value === value }
						aria-label={
							option.shortLabel ? option.label : undefined
						}
						title={
							option.shortLabel || isCompact
								? option.label
								: undefined
						}
						onClick={ () => onChange( option.value ) }
					>
						{ option.icon }
						<span className="wpdefcs-visual-option__label">
							{ option.shortLabel || option.label }
						</span>
					</button>
				) ) }
			</div>
		</fieldset>
	);
}
