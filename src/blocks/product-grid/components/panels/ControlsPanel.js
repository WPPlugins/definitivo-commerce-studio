import { __ } from '@wordpress/i18n';

import {
	BACKGROUND,
	BORDER,
	CORNER_RADIUS,
	DEFAULT,
	TEXT,
} from '../../../../editor/labels';
import {
	CONTROLS_ALIGN_OPTIONS,
	TAB_STYLE_OPTIONS,
} from '../../design-options';

/**
 * The category tabs and the sort menu, once turned on in Settings.
 *
 * @param {Object} props
 * @param {Object} props.attributes Block attributes.
 * @param {Object} props.controls   From useDesignControls().
 */
export default function ControlsPanel( { attributes, controls } ) {
	const {
		panel,
		option,
		toggle,
		length,
		fontSize,
		colorList,
		subheading,
		help,
		presets,
	} = controls;
	const hasTabs = attributes.showCategoryTabs;
	const hasSort = attributes.showSortControl;

	return panel(
		__( 'Filter and sort', 'definitivo-commerce-studio' ),
		<>
			{ ! hasTabs &&
				! hasSort &&
				help(
					__(
						'Turn on category tabs or the sort menu in Settings → Shopper controls to style them here.',
						'definitivo-commerce-studio'
					)
				) }
			{ ( hasTabs || hasSort ) && (
				<>
					{ option(
						'controlsAlign',
						__( 'Arrangement', 'definitivo-commerce-studio' ),
						CONTROLS_ALIGN_OPTIONS
					) }
					{ fontSize( 'controlsFontSize' ) }
				</>
			) }
			{ hasTabs && (
				<>
					{ subheading(
						__( 'Category tabs', 'definitivo-commerce-studio' )
					) }
					{ option(
						'tabStyle',
						__( 'Tab style', 'definitivo-commerce-studio' ),
						TAB_STYLE_OPTIONS
					) }
					{ 'underline' !== attributes.tabStyle &&
						length(
							'tabRadius',
							CORNER_RADIUS,
							presets.fullRadius,
							{
								emptyLabel: DEFAULT,
							}
						) }
					{ length(
						'tabGap',
						__(
							'Space between tabs',
							'definitivo-commerce-studio'
						),
						presets.spacing,
						{ emptyLabel: DEFAULT }
					) }
					{ colorList( [
						[ 'tabTextColor', TEXT ],
						[ 'tabBackgroundColor', BACKGROUND ],
						[ 'tabBorderColor', BORDER ],
						[
							'tabActiveTextColor',
							__(
								'Current tab text',
								'definitivo-commerce-studio'
							),
						],
						[
							'tabActiveColor',
							__(
								'Current tab highlight',
								'definitivo-commerce-studio'
							),
						],
					] ) }
				</>
			) }
			{ hasSort && (
				<>
					{ subheading(
						__( 'Sort menu', 'definitivo-commerce-studio' )
					) }
					{ toggle(
						'showSortLabel',
						__(
							'Show the “Sort by” label',
							'definitivo-commerce-studio'
						)
					) }
					{ length( 'sortRadius', CORNER_RADIUS, presets.radius, {
						emptyLabel: __(
							'Same as cards',
							'definitivo-commerce-studio'
						),
					} ) }
					{ colorList( [
						[ 'sortTextColor', TEXT ],
						[ 'sortBackgroundColor', BACKGROUND ],
						[ 'sortBorderColor', BORDER ],
					] ) }
				</>
			) }
		</>
	);
}
