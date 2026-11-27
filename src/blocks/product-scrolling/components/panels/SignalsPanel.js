/**
 * "Arrows" and "Indicators" panels: the signs that tell visitors the row
 * continues, set for each screen size, with a warning in both when a size has
 * none.
 */
import { Notice, SelectControl, ToggleControl } from '@wordpress/components';
import { __, sprintf } from '@wordpress/i18n';

import ResponsiveControl from '../../../../editor/ResponsiveControl';
import { DEFAULT } from '../../../../editor/labels';
import { getSizesWithoutSignals } from '../../signals';

const ARROW_OPTIONS = [
	{
		value: 'header',
		label: __( 'Above the row', 'definitivo-commerce-studio' ),
	},
	{
		value: 'sides',
		label: __( 'Over the sides of the row', 'definitivo-commerce-studio' ),
	},
	{
		value: 'outside',
		label: __( 'Outside the row', 'definitivo-commerce-studio' ),
	},
	{
		value: 'below',
		label: __( 'Below the row', 'definitivo-commerce-studio' ),
	},
	{
		value: 'none',
		label: __( 'No arrows', 'definitivo-commerce-studio' ),
	},
];

const ARROW_ICON_OPTIONS = [
	{
		value: 'chevron',
		label: __( 'Chevron', 'definitivo-commerce-studio' ),
	},
	{ value: 'arrow', label: __( 'Arrow', 'definitivo-commerce-studio' ) },
	{
		value: 'caret',
		label: __( 'Triangle', 'definitivo-commerce-studio' ),
	},
	{ value: 'angle', label: __( 'Angle', 'definitivo-commerce-studio' ) },
];

const INDICATOR_OPTIONS = [
	{
		value: 'bar',
		label: __( 'Progress bar', 'definitivo-commerce-studio' ),
	},
	{ value: 'dots', label: __( 'Dots', 'definitivo-commerce-studio' ) },
	{ value: 'none', label: __( 'None', 'definitivo-commerce-studio' ) },
];

const ARROW_SHAPE_OPTIONS = [
	{
		value: 'circle',
		label: __( 'Circle', 'definitivo-commerce-studio' ),
	},
	{
		value: 'rounded',
		label: __( 'Rounded square', 'definitivo-commerce-studio' ),
	},
	{
		value: 'square',
		label: __( 'Square', 'definitivo-commerce-studio' ),
	},
];

const INDICATOR_SHAPE_OPTIONS = [
	{ value: 'round', label: __( 'Round', 'definitivo-commerce-studio' ) },
	{
		value: 'square',
		label: __( 'Square', 'definitivo-commerce-studio' ),
	},
];

const INDICATOR_POSITION_OPTIONS = [
	{
		value: 'center',
		label: __( 'Centered', 'definitivo-commerce-studio' ),
	},
	{
		value: 'start',
		label: __( 'At the start', 'definitivo-commerce-studio' ),
	},
	{
		value: 'end',
		label: __( 'At the end', 'definitivo-commerce-studio' ),
	},
];

const DEVICE_LABELS = {
	Desktop: __( 'Desktop', 'definitivo-commerce-studio' ),
	Tablet: __( 'Tablet', 'definitivo-commerce-studio' ),
	Mobile: __( 'Mobile', 'definitivo-commerce-studio' ),
};

/**
 * The warning shown in both panels when a screen size has no sign that the row
 * continues.
 *
 * @param {Object} props
 * @param {Object} props.attributes Block attributes.
 */
function ContinuityNotice( { attributes } ) {
	const missing = getSizesWithoutSignals( attributes );

	return missing.length > 0 ? (
		<Notice status="warning" isDismissible={ false }>
			{ sprintf(
				/* translators: %s: screen sizes, such as "Mobile". */
				__(
					'On %s, there is no arrow, indicator or part of the next card. Visitors may not notice there are more products.',
					'definitivo-commerce-studio'
				),
				missing.map( ( name ) => DEVICE_LABELS[ name ] ).join( ', ' )
			) }
		</Notice>
	) : null;
}

/**
 * @param {Object}                       props
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Block attribute setter.
 * @param {Object}                       props.controls      From useDesignControls().
 * @param {string}                       props.device        Device being previewed.
 * @param {(device: string) => void}     props.onDevice      Changes the preview device.
 */
export function ArrowsPanel( {
	attributes,
	setAttributes,
	controls,
	device,
	onDevice,
} ) {
	const { panel, colorList, help, length, set } = controls;
	const atTheSides = [ 'sides', 'outside' ].includes(
		attributes.arrowsPosition
	);

	return panel(
		__( 'Arrows', 'definitivo-commerce-studio' ),
		<>
			<ContinuityNotice attributes={ attributes } />
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Arrow position', 'definitivo-commerce-studio' ) }
				value={ attributes.arrowsPosition }
				options={ ARROW_OPTIONS }
				onChange={ ( value ) =>
					setAttributes( { arrowsPosition: value } )
				}
			/>
			<div className="wpdefcs-panel-field">
				<ResponsiveControl
					label={ __( 'Arrows', 'definitivo-commerce-studio' ) }
					values={ {
						Desktop: attributes.showArrowsDesktop,
						Tablet: attributes.showArrowsTablet,
						Mobile: attributes.showArrowsMobile,
					} }
					device={ device }
					onDevice={ onDevice }
				>
					{ ( current ) => (
						<ToggleControl
							__nextHasNoMarginBottom
							label={ __(
								'Show arrows',
								'definitivo-commerce-studio'
							) }
							checked={ attributes[ `showArrows${ current }` ] }
							onChange={ ( value ) =>
								setAttributes( {
									[ `showArrows${ current }` ]: value,
								} )
							}
						/>
					) }
				</ResponsiveControl>
			</div>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Icon of the arrows',
					'definitivo-commerce-studio'
				) }
				value={ attributes.arrowIcon }
				options={ ARROW_ICON_OPTIONS }
				onChange={ set( 'arrowIcon' ) }
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'When to show the arrows',
					'definitivo-commerce-studio'
				) }
				value={ attributes.arrowsOnHover ? 'hover' : 'always' }
				disabled={ ! atTheSides }
				options={ [
					{
						value: 'always',
						label: __( 'Always', 'definitivo-commerce-studio' ),
					},
					{
						value: 'hover',
						label: __(
							'Only on hover',
							'definitivo-commerce-studio'
						),
					},
				] }
				help={
					atTheSides
						? __(
								'With a mouse. On touch screens the arrows are always shown.',
								'definitivo-commerce-studio'
							)
						: __(
								'Only for the arrows over or beside the row.',
								'definitivo-commerce-studio'
							)
				}
				onChange={ ( value ) =>
					setAttributes( { arrowsOnHover: 'hover' === value } )
				}
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Arrow shape', 'definitivo-commerce-studio' ) }
				value={ attributes.arrowShape }
				options={ ARROW_SHAPE_OPTIONS }
				onChange={ set( 'arrowShape' ) }
			/>
			{ length(
				'arrowSize',
				__( 'Arrow size', 'definitivo-commerce-studio' ),
				[],
				{
					emptyLabel: DEFAULT,
					defaultValue: '2.25rem',
					units: [ 'px', 'rem' ],
				}
			) }
			{ help(
				__(
					'On touch screens, arrows are at least 44 px wide unless you set a size.',
					'definitivo-commerce-studio'
				)
			) }
			{ colorList( [
				[
					'arrowColor',
					__( 'Arrow icon', 'definitivo-commerce-studio' ),
				],
				[
					'arrowBackgroundColor',
					__( 'Arrow background', 'definitivo-commerce-studio' ),
				],
				[
					'arrowHoverColor',
					__( 'Arrow icon on hover', 'definitivo-commerce-studio' ),
				],
				[
					'arrowHoverBackgroundColor',
					__(
						'Arrow background on hover',
						'definitivo-commerce-studio'
					),
				],
				[
					'arrowDisabledColor',
					__( 'Disabled arrow icon', 'definitivo-commerce-studio' ),
				],
				[
					'arrowDisabledBackgroundColor',
					__(
						'Disabled arrow background',
						'definitivo-commerce-studio'
					),
				],
			] ) }
		</>
	);
}

/**
 * @param {Object}                       props
 * @param {Object}                       props.attributes    Block attributes.
 * @param {(attributes: Object) => void} props.setAttributes Block attribute setter.
 * @param {Object}                       props.controls      From useDesignControls().
 */
export function IndicatorsPanel( { attributes, setAttributes, controls } ) {
	const { panel, colorList, help, length, set } = controls;

	return panel(
		__( 'Indicators', 'definitivo-commerce-studio' ),
		<>
			<ContinuityNotice attributes={ attributes } />
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Indicator on desktop and tablet',
					'definitivo-commerce-studio'
				) }
				value={ attributes.indicatorDesktop }
				options={ INDICATOR_OPTIONS }
				onChange={ ( value ) =>
					setAttributes( { indicatorDesktop: value } )
				}
			/>
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Indicator on mobile',
					'definitivo-commerce-studio'
				) }
				value={ attributes.indicatorMobile }
				options={ INDICATOR_OPTIONS }
				onChange={ ( value ) =>
					setAttributes( { indicatorMobile: value } )
				}
			/>
			{ help(
				__(
					'Arrows and indicators only show where the products do not all fit.',
					'definitivo-commerce-studio'
				)
			) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __( 'Indicator shape', 'definitivo-commerce-studio' ) }
				value={ attributes.indicatorShape }
				options={ INDICATOR_SHAPE_OPTIONS }
				onChange={ set( 'indicatorShape' ) }
			/>
			{ length(
				'indicatorSize',
				__( 'Dot size', 'definitivo-commerce-studio' ),
				[],
				{
					emptyLabel: DEFAULT,
					defaultValue: '0.5rem',
					units: [ 'px', 'rem' ],
				}
			) }
			<SelectControl
				__next40pxDefaultSize
				__nextHasNoMarginBottom
				className="wpdefcs-panel-field"
				label={ __(
					'Indicator position',
					'definitivo-commerce-studio'
				) }
				value={ attributes.indicatorPosition }
				options={ INDICATOR_POSITION_OPTIONS }
				onChange={ set( 'indicatorPosition' ) }
			/>
			{ length(
				'barHeight',
				__( 'Progress bar height', 'definitivo-commerce-studio' ),
				[],
				{
					emptyLabel: DEFAULT,
					defaultValue: '4px',
					units: [ 'px', 'rem' ],
				}
			) }
			{ length(
				'barRadius',
				__(
					'Progress bar corner radius',
					'definitivo-commerce-studio'
				),
				[],
				{
					emptyLabel: DEFAULT,
					defaultValue: '2px',
					units: [ 'px', 'rem' ],
				}
			) }
			{ colorList( [
				[
					'indicatorColor',
					__( 'Indicator', 'definitivo-commerce-studio' ),
				],
				[
					'indicatorActiveColor',
					__( 'Current position', 'definitivo-commerce-studio' ),
				],
			] ) }
		</>
	);
}
