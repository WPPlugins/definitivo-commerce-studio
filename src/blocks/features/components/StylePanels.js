import { PanelBody, RangeControl, SelectControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';

import BackdropPanel from '../../../editor/BackdropPanel';
import GlowField from '../../../editor/GlowField';
import FontField from '../../../editor/FontField';
import SchemePanel from '../../../editor/SchemePanel';
import SpacingPanel from '../../../editor/SpacingPanel';
import { useDesignControls } from '../../../editor/design-controls';
import {
	BlockWidthField,
	ContentWidthField,
} from '../../../editor/WidthFields';

// Where an element sits in its column.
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

const ALIGNMENT = __( 'Alignment', 'definitivo-commerce-studio' );
const TEXT_SIZE = __( 'Text size', 'definitivo-commerce-studio' );
const COLOR = __( 'Color', 'definitivo-commerce-studio' );
const TEXT = __( 'Text', 'definitivo-commerce-studio' );
const BACKGROUND = __( 'Background', 'definitivo-commerce-studio' );
const ICON = __( 'Icon', 'definitivo-commerce-studio' );
const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );

/**
 * The Styles tab of the Features block: how wide the block and its content
 * are, how the cards are arranged, its colors and, for each element (of the
 * heading and of the cards), a panel with its own colors, text size and
 * alignment, and the rounding of its corners when the element is a box.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function StylePanels( { attributes, setAttributes } ) {
	const {
		colorList,
		fontSize,
		help,
		length,
		option,
		panel,
		presets,
		subheading,
	} = useDesignControls( attributes, setAttributes );
	const select = ( name, label, options ) => (
		<SelectControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			value={ attributes[ name ] }
			options={ options }
			onChange={ ( value ) => setAttributes( { [ name ]: value } ) }
		/>
	);

	// The panel of an element: its colors, the size of its text, where it sits
	// and, for an element that is a box, how round its corners are.
	const element = ( title, colors, size, align, radius, more ) =>
		panel(
			title,
			<>
				{ colorList( colors ) }
				{ subheading( TEXT_SIZE ) }
				{ fontSize( size ) }
				{ radius &&
					length( radius, CORNER_RADIUS, presets.fullRadius ) }
				{ more }
				{ option( align, ALIGNMENT, ALIGN_OPTIONS ) }
			</>
		);

	const isFeatured = 'grid' !== attributes.arrangement;

	return (
		<>
			<SchemePanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<PanelBody
				title={ __( 'Width', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<div className="wpdefcs-features-fields">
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

			<PanelBody
				title={ __( 'Layout', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className="wpdefcs-features-fields">
					{ select(
						'arrangement',
						__(
							'Arrangement of the cards',
							'definitivo-commerce-studio'
						),
						[
							{
								value: 'featured',
								label: __(
									'First card large',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'grid',
								label: __(
									'Equal columns',
									'definitivo-commerce-studio'
								),
							},
						]
					) }
					{ isFeatured &&
						select(
							'featuredSide',
							__(
								'Side of the large card',
								'definitivo-commerce-studio'
							),
							[
								{
									value: 'start',
									label: __(
										'Left',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'end',
									label: __(
										'Right',
										'definitivo-commerce-studio'
									),
								},
							]
						) }
					{ ! isFeatured && (
						<RangeControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Columns',
								'definitivo-commerce-studio'
							) }
							value={ attributes.columns ?? 3 }
							min={ 2 }
							max={ 4 }
							onChange={ ( columns ) =>
								setAttributes( { columns: columns ?? 3 } )
							}
						/>
					) }
					{ select(
						'cardHeight',
						__(
							'Height of the cards',
							'definitivo-commerce-studio'
						),
						[
							{
								value: 'compact',
								label: __(
									'Compact',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'medium',
								label: __(
									'Medium',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'tall',
								label: __(
									'Tall',
									'definitivo-commerce-studio'
								),
							},
						]
					) }
					{ length(
						'cardGap',
						__(
							'Space between the cards',
							'definitivo-commerce-studio'
						),
						presets.spacing
					) }
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'General colors', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<GlowField
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
				{ colorList( [
					[
						'accentColor',
						__( 'Accent', 'definitivo-commerce-studio' ),
					],
					[ 'surfaceColor', BACKGROUND ],
					[ 'inkColor', TEXT ],
				] ) }
				{ help(
					__(
						'A color left empty follows the theme. The colors of each card (its text and what goes over its photo) are in the panel of the card, in the settings tab.',
						'definitivo-commerce-studio'
					)
				) }
			</PanelBody>
			<SpacingPanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			<BackdropPanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>

			{ element(
				__( 'Label', 'definitivo-commerce-studio' ),
				[
					[ 'labelColor', TEXT ],
					[ 'labelBackgroundColor', BACKGROUND ],
				],
				'labelSize',
				'labelAlign',
				'labelRadius'
			) }
			{ element(
				__( 'Title', 'definitivo-commerce-studio' ),
				[ [ 'titleColor', COLOR ] ],
				'titleSize',
				'titleAlign',
				undefined,
				<FontField
					attributes={ attributes }
					setAttributes={ setAttributes }
					name="titleFont"
				/>
			) }
			{ element(
				TEXT,
				[ [ 'descriptionColor', COLOR ] ],
				'descriptionSize',
				'descriptionAlign'
			) }

			{ panel(
				__( 'Cards', 'definitivo-commerce-studio' ),
				<>
					{ length( 'cardRadius', CORNER_RADIUS, presets.radius ) }
					{ help(
						__(
							'The colors below apply to every card, and win over the light or dark text each card has.',
							'definitivo-commerce-studio'
						)
					) }
				</>
			) }
			{ panel(
				__( 'Card label and number', 'definitivo-commerce-studio' ),
				<>
					{ colorList( [
						[ 'cardIconColor', ICON ],
						[
							'cardLabelColor',
							__( 'Small label', 'definitivo-commerce-studio' ),
						],
						[
							'cardStatColor',
							__( 'Number', 'definitivo-commerce-studio' ),
						],
					] ) }
					{ subheading(
						__(
							'Size of the small label',
							'definitivo-commerce-studio'
						)
					) }
					{ fontSize( 'cardLabelSize' ) }
					{ subheading(
						__( 'Size of the number', 'definitivo-commerce-studio' )
					) }
					{ fontSize( 'cardStatSize' ) }
					{ option( 'cardTopAlign', ALIGNMENT, ALIGN_OPTIONS ) }
				</>
			) }
			{ element(
				__( 'Card title', 'definitivo-commerce-studio' ),
				[ [ 'cardTitleColor', COLOR ] ],
				'cardTitleSize',
				'cardTitleAlign'
			) }
			{ element(
				__( 'Card text', 'definitivo-commerce-studio' ),
				[ [ 'cardTextColor', COLOR ] ],
				'cardTextSize',
				'cardTextAlign'
			) }
		</>
	);
}
