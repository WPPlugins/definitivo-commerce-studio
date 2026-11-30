import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';

import BackdropPanel from '../../../editor/BackdropPanel';
import SchemePanel from '../../../editor/SchemePanel';
import SpacingPanel from '../../../editor/SpacingPanel';
import { useDesignControls } from '../../../editor/design-controls';
import {
	BlockWidthField,
	ContentWidthField,
} from '../../../editor/WidthFields';
import FontField from '../../../editor/FontField';

// Where an element sits in its place.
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

const WEIGHTS = [ '400', '500', '600', '700', '800', '900' ];
const ALIGNMENT = __( 'Alignment', 'definitivo-commerce-studio' );
const COLOR = __( 'Color', 'definitivo-commerce-studio' );
const TEXT = __( 'Text', 'definitivo-commerce-studio' );
const BACKGROUND = __( 'Background', 'definitivo-commerce-studio' );
const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );
const FIELDS = 'wpdefcs-countdown-fields';

/**
 * The Styles tab of the Countdown block: the color scheme, how wide the
 * block and its content are, the design of the count, the general colors,
 * the background image and, for each element, a panel with its own colors,
 * its font, the size of its text, the rounding of its corners when it is a
 * box and where it sits.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function StylePanels( { attributes, setAttributes } ) {
	const { colorList, fontSize, help, length, option, panel, presets } =
		useDesignControls( attributes, setAttributes );
	const { layoutName, timerOnly } = attributes;
	const hasBoxes = [ 'boxes', 'cards' ].includes( layoutName );
	const hasProgress = [ 'rings', 'bar' ].includes( layoutName );

	const select = ( name, label, options, more ) => (
		<SelectControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			value={ attributes[ name ] }
			options={ options }
			onChange={ ( value ) => setAttributes( { [ name ]: value } ) }
			{ ...more }
		/>
	);
	const toggle = ( name, label, more ) => (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ label }
			checked={ !! attributes[ name ] }
			onChange={ ( value ) => setAttributes( { [ name ]: value } ) }
			{ ...more }
		/>
	);
	const weight = ( name ) =>
		select( name, __( 'Weight', 'definitivo-commerce-studio' ), [
			{
				value: '',
				label: __(
					'The one of the block',
					'definitivo-commerce-studio'
				),
			},
			...WEIGHTS.map( ( value ) => ( { value, label: value } ) ),
		] );

	// The panel of an element; the corners come only for a box.
	const element = ( title, { colors, size, radius, align, more, font } ) =>
		panel(
			title,
			<>
				{ colors && colorList( colors ) }
				{ font && (
					<FontField
						attributes={ attributes }
						setAttributes={ setAttributes }
						name={ font }
					/>
				) }
				{ size && fontSize( size ) }
				{ radius &&
					length( radius, CORNER_RADIUS, presets.fullRadius ) }
				{ more }
				{ align && option( align, ALIGNMENT, ALIGN_OPTIONS ) }
			</>
		);

	return (
		<>
			<SchemePanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<PanelBody
				title={ __(
					'Design of the countdown',
					'definitivo-commerce-studio'
				) }
				initialOpen
			>
				<div className={ FIELDS }>
					{ select(
						'layoutName',
						__( 'Design', 'definitivo-commerce-studio' ),
						[
							{
								value: 'boxes',
								label: __(
									'Boxes',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'cards',
								label: __(
									'Flip cards',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'rings',
								label: __(
									'Rings',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'plain',
								label: __(
									'Numbers only',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'bar',
								label: __(
									'Numbers and a bar',
									'definitivo-commerce-studio'
								),
							},
						]
					) }
					{ ! timerOnly &&
						select(
							'timerPlace',
							__(
								'Where the countdown is',
								'definitivo-commerce-studio'
							),
							[
								{
									value: 'below',
									label: __(
										'Under the title and the text',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'side',
									label: __(
										'Beside the title and the text',
										'definitivo-commerce-studio'
									),
								},
							],
							{
								help: __(
									'On a narrow screen the countdown is always under the text.',
									'definitivo-commerce-studio'
								),
							}
						) }
					{ select(
						'separator',
						__( 'Between two units', 'definitivo-commerce-studio' ),
						[
							{
								value: 'none',
								label: __(
									'Nothing',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'colon',
								label: __(
									'Two dots',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'dot',
								label: __(
									'One dot',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'line',
								label: __(
									'A line',
									'definitivo-commerce-studio'
								),
							},
						]
					) }
					{ toggle(
						'showUnitLabels',
						__(
							'Show the name of each unit',
							'definitivo-commerce-studio'
						)
					) }
					{ attributes.showUnitLabels &&
						select(
							'unitLabelPlace',
							__(
								'Where the name of the unit is',
								'definitivo-commerce-studio'
							),
							[
								{
									value: 'below',
									label: __(
										'After the number',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'above',
									label: __(
										'Before the number',
										'definitivo-commerce-studio'
									),
								},
							]
						) }
					{ toggle(
						'leadingZeros',
						__(
							'Always two digits (05, not 5)',
							'definitivo-commerce-studio'
						)
					) }
					{ hasBoxes &&
						toggle(
							'unitShadow',
							__(
								'Shadow under each box',
								'definitivo-commerce-studio'
							)
						) }
					{ 'rings' === layoutName &&
						select(
							'ringWidth',
							__(
								'Thickness of the ring',
								'definitivo-commerce-studio'
							),
							[
								{
									value: 'thin',
									label: __(
										'Thin',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'regular',
									label: __(
										'Regular',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'thick',
									label: __(
										'Thick',
										'definitivo-commerce-studio'
									),
								},
							]
						) }
				</div>
			</PanelBody>
			{ ! timerOnly && (
				<PanelBody
					title={ __( 'Width', 'definitivo-commerce-studio' ) }
					initialOpen={ false }
				>
					<div className={ FIELDS }>
						<BlockWidthField
							attributes={ attributes }
							setAttributes={ setAttributes }
						/>
						<ContentWidthField
							attributes={ attributes }
							setAttributes={ setAttributes }
						/>
					</div>
				</PanelBody>
			) }
			<SpacingPanel
				attributes={ attributes }
				setAttributes={ setAttributes }
				help={
					timerOnly
						? __(
								'The countdown alone has room around it only when it has a background.',
								'definitivo-commerce-studio'
							)
						: undefined
				}
			/>
			<PanelBody
				title={ __( 'General colors', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				{ colorList( [
					[
						'accentColor',
						__( 'Accent', 'definitivo-commerce-studio' ),
					],
					[ 'surfaceColor', BACKGROUND ],
					[ 'inkColor', TEXT ],
				] ) }
				{ help(
					timerOnly
						? __(
								'The countdown alone has no background until one is chosen: it takes the one of where it is put.',
								'definitivo-commerce-studio'
							)
						: __(
								'The accent paints the label, the highlighted words, the ring, the bar and the button, until each one has a color of its own.',
								'definitivo-commerce-studio'
							)
				) }
			</PanelBody>
			{ ! timerOnly && (
				<BackdropPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			) }
			{ element( __( 'Numbers', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'numberColor', COLOR ],
					[
						'urgentColor',
						__(
							'In the minutes of hurry',
							'definitivo-commerce-studio'
						),
					],
				],
				size: 'numberSize',
				font: 'numberFont',
				more: (
					<div className={ FIELDS }>{ weight( 'numberWeight' ) }</div>
				),
				align: 'timerAlign',
			} ) }
			{ element(
				hasBoxes
					? __( 'Boxes', 'definitivo-commerce-studio' )
					: __( 'Space between units', 'definitivo-commerce-studio' ),
				{
					colors: hasBoxes && [
						[ 'unitBackgroundColor', BACKGROUND ],
						[
							'unitBorderColor',
							__( 'Border', 'definitivo-commerce-studio' ),
						],
					],
					radius:
						( hasBoxes || 'bar' === layoutName ) && 'unitRadius',
					more: (
						<>
							{ length(
								'unitGap',
								__(
									'Space between units',
									'definitivo-commerce-studio'
								),
								presets.spacing
							) }
							{ hasBoxes &&
								length(
									'unitPadding',
									__(
										'Space inside each box',
										'definitivo-commerce-studio'
									),
									presets.spacing
								) }
						</>
					),
				}
			) }
			{ attributes.showUnitLabels &&
				element(
					__( 'Names of the units', 'definitivo-commerce-studio' ),
					{
						colors: [ [ 'unitLabelColor', COLOR ] ],
						size: 'unitLabelSize',
						font: 'unitLabelFont',
					}
				) }
			{ 'none' !== attributes.separator &&
				element( __( 'Separator', 'definitivo-commerce-studio' ), {
					colors: [ [ 'separatorColor', COLOR ] ],
				} ) }
			{ hasProgress &&
				element(
					'rings' === layoutName
						? __( 'Rings', 'definitivo-commerce-studio' )
						: __( 'Bar', 'definitivo-commerce-studio' ),
					{
						colors: [
							[
								'progressColor',
								__(
									'Time that is left',
									'definitivo-commerce-studio'
								),
							],
							[
								'trackColor',
								__(
									'Time that went by',
									'definitivo-commerce-studio'
								),
							],
						],
					}
				) }
			{ 'message' === attributes.onEnd &&
				'recurring' !== attributes.mode &&
				element(
					__( 'Message of the end', 'definitivo-commerce-studio' ),
					{
						colors: [ [ 'messageColor', COLOR ] ],
						size: 'messageSize',
					}
				) }
			{ ! timerOnly && (
				<>
					{ element( __( 'Label', 'definitivo-commerce-studio' ), {
						colors: [
							[ 'labelColor', TEXT ],
							[ 'labelBackgroundColor', BACKGROUND ],
						],
						size: 'labelSize',
						font: 'labelFont',
						radius: 'labelRadius',
						more: (
							<div className={ FIELDS }>
								{ select(
									'labelStyle',
									__(
										'How the label is written',
										'definitivo-commerce-studio'
									),
									[
										{
											value: 'pill',
											label: __(
												'In a box',
												'definitivo-commerce-studio'
											),
										},
										{
											value: 'plain',
											label: __(
												'Plain text, in a monospace font',
												'definitivo-commerce-studio'
											),
										},
									]
								) }
							</div>
						),
						align: 'labelAlign',
					} ) }
					{ element( __( 'Title', 'definitivo-commerce-studio' ), {
						colors: [
							[ 'titleColor', COLOR ],
							[
								'highlightColor',
								__(
									'Highlighted words',
									'definitivo-commerce-studio'
								),
							],
						],
						size: 'titleSize',
						font: 'titleFont',
						more: (
							<div className={ FIELDS }>
								{ toggle(
									'titleUppercase',
									__(
										'Capital letters',
										'definitivo-commerce-studio'
									)
								) }
								{ weight( 'titleWeight' ) }
							</div>
						),
						align: 'titleAlign',
					} ) }
					{ element( TEXT, {
						colors: [ [ 'descriptionColor', COLOR ] ],
						size: 'descriptionSize',
						align: 'descriptionAlign',
					} ) }
					{ element( __( 'Button', 'definitivo-commerce-studio' ), {
						colors: [
							[ 'buttonTextColor', TEXT ],
							[ 'buttonBackgroundColor', BACKGROUND ],
						],
						size: 'buttonSize',
						font: 'buttonFont',
						radius: 'buttonRadius',
						align: 'buttonAlign',
					} ) }
				</>
			) }
		</>
	);
}
