import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';

import BackdropPanel from '../../../editor/BackdropPanel';
import GlowField from '../../../editor/GlowField';
import SchemePanel from '../../../editor/SchemePanel';
import SpacingPanel from '../../../editor/SpacingPanel';
import { useDesignControls } from '../../../editor/design-controls';
import FontField from '../../../editor/FontField';
import {
	BlockWidthField,
	ContentWidthField,
} from '../../../editor/WidthFields';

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

const ALIGNMENT = __( 'Alignment', 'definitivo-commerce-studio' );
const COLOR = __( 'Color', 'definitivo-commerce-studio' );
const TEXT = __( 'Text', 'definitivo-commerce-studio' );
const BACKGROUND = __( 'Background', 'definitivo-commerce-studio' );
const ICON = __( 'Icon', 'definitivo-commerce-studio' );
const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );
const FIELDS = 'wpdefcs-hotspots-fields';

/**
 * The Styles tab of the Product Hotspots block: the color scheme, how wide
 * the block and its content are, where the photo is, the general colors,
 * the background image and, for each element, a panel with its own colors,
 * the size of its text, the rounding of its corners when it is a box and
 * where it sits.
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
	const radiusField = ( name ) =>
		length( name, CORNER_RADIUS, presets.fullRadius );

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
				{ radius && radiusField( radius ) }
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
				title={ __( 'Width', 'definitivo-commerce-studio' ) }
				initialOpen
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
			<PanelBody
				title={ __( 'Layout', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				<div className={ FIELDS }>
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Photo side',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'On a narrow screen the photo is always on top.',
							'definitivo-commerce-studio'
						) }
						value={ attributes.photoSide }
						options={ [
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
						] }
						onChange={ ( photoSide ) =>
							setAttributes( { photoSide } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show the number before the name of each point',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showNumbers }
						onChange={ ( showNumbers ) =>
							setAttributes( { showNumbers } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Pulse around the points',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'A ring that grows and fades, to say a point can be pressed. It stops for a visitor who asks for less motion.',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showPulse }
						onChange={ ( showPulse ) =>
							setAttributes( { showPulse } )
						}
					/>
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
						'A color left empty follows the theme. The accent colors the label, the points of the photo, the icons and the name of the open point, until an element has a color of its own.',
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
			{ element( __( 'Label', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'labelColor', TEXT ],
					[ 'labelBackgroundColor', BACKGROUND ],
				],
				size: 'labelSize',
				radius: 'labelRadius',
				align: 'labelAlign',
			} ) }
			{ element( __( 'Title', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'titleColor', COLOR ],
					[
						'highlightColor',
						__( 'Highlighted words', 'definitivo-commerce-studio' ),
					],
				],
				font: 'titleFont',
				size: 'titleSize',
				align: 'titleAlign',
			} ) }
			{ element( TEXT, {
				colors: [ [ 'descriptionColor', COLOR ] ],
				size: 'descriptionSize',
				align: 'descriptionAlign',
			} ) }
			{ element( __( 'Photo', 'definitivo-commerce-studio' ), {
				radius: 'photoRadius',
				more: (
					<>
						{ length(
							'photoSize',
							__( 'Width', 'definitivo-commerce-studio' ),
							[]
						) }
						{ help(
							__(
								'Empty is the size the photo comes in. A width such as 480px or 100% makes it that wide, and never wider than its place.',
								'definitivo-commerce-studio'
							)
						) }
					</>
				),
			} ) }
			{ element(
				__( 'Points on the photo', 'definitivo-commerce-studio' ),
				{
					colors: [
						[ 'markerBackgroundColor', BACKGROUND ],
						[
							'markerColor',
							__( 'Number', 'definitivo-commerce-studio' ),
						],
					],
					more: length(
						'markerSize',
						__( 'Size', 'definitivo-commerce-studio' ),
						[]
					),
				}
			) }
			{ element( __( 'Panel of a point', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'panelBackgroundColor', BACKGROUND ],
					[ 'panelIconColor', ICON ],
					[
						'panelTitleColor',
						__( 'Title', 'definitivo-commerce-studio' ),
					],
					[
						'panelSubtitleColor',
						__(
							'Line under the title',
							'definitivo-commerce-studio'
						),
					],
					[ 'panelTextColor', TEXT ],
				],
				radius: 'panelRadius',
				more: (
					<>
						{ subheading(
							__(
								'Size of the title',
								'definitivo-commerce-studio'
							)
						) }
						{ fontSize( 'panelTitleSize' ) }
						{ subheading(
							__(
								'Size of the text',
								'definitivo-commerce-studio'
							)
						) }
						{ fontSize( 'panelTextSize' ) }
					</>
				),
			} ) }
			{ element(
				__( 'Names of the points', 'definitivo-commerce-studio' ),
				{
					colors: [
						[ 'tabColor', TEXT ],
						[ 'tabBackgroundColor', BACKGROUND ],
						[
							'tabActiveColor',
							__(
								'Text of the open one',
								'definitivo-commerce-studio'
							),
						],
						[
							'tabActiveBackgroundColor',
							__(
								'Background of the open one',
								'definitivo-commerce-studio'
							),
						],
					],
					size: 'tabSize',
					radius: 'tabRadius',
				}
			) }
		</>
	);
}
