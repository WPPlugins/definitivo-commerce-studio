/**
 * List of colors, each opening a palette, for use inside a regular panel.
 *
 * Looks like the editor's own color panels, but PanelColorSettings renders a
 * tools panel that is always open; this one can live in a PanelBody that
 * starts collapsed.
 */
import {
	Button,
	ColorIndicator,
	ColorPalette,
	Dropdown,
} from '@wordpress/components';

import './color-dropdown-list.scss';

// Opens beside the sidebar, like the editor's color panels.
const POPOVER_PROPS = { placement: 'left-start', offset: 36, shift: true };

/**
 * @param {Object}   props
 * @param {Object[]} props.settings    Colors: label, value and onChange.
 * @param {Object[]} props.colors      Palettes grouped by origin.
 * @param {boolean}  props.allowCustom Whether custom colors can be picked.
 */
export default function ColorDropdownList( { settings, colors, allowCustom } ) {
	return (
		<div className="wpdefcs-color-list">
			{ settings.map( ( { label, value, onChange } ) => (
				<Dropdown
					key={ label }
					className="wpdefcs-color-list__item"
					contentClassName="wpdefcs-color-list__dropdown"
					popoverProps={ POPOVER_PROPS }
					renderToggle={ ( { isOpen, onToggle } ) => (
						<Button
							className="wpdefcs-color-list__toggle"
							onClick={ onToggle }
							aria-expanded={ isOpen }
						>
							<ColorIndicator
								className={ value ? undefined : 'is-empty' }
								colorValue={ value }
							/>
							<span>{ label }</span>
						</Button>
					) }
					renderContent={ () => (
						<div className="wpdefcs-color-list__palette">
							<ColorPalette
								colors={ colors }
								value={ value }
								onChange={ onChange }
								disableCustomColors={ ! allowCustom }
								enableAlpha
							/>
						</div>
					) }
				/>
			) ) }
		</div>
	);
}
