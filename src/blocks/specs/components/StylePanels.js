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

const ALIGNMENT = __( 'Alignment', 'definitivo-commerce-studio' );
const COLOR = __( 'Color', 'definitivo-commerce-studio' );
const TEXT = __( 'Text', 'definitivo-commerce-studio' );
const BACKGROUND = __( 'Background', 'definitivo-commerce-studio' );
const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );
const FIELDS = 'wpdefcs-specs-fields';

/**
 * The Styles tab of the Product Specs block: the color scheme, how wide the
 * block and its content are, the layout, the general colors, the background
 * image and, for each element, a panel with its own colors, the size of its
 * text, the rounding of its corners when it is a box and where it sits.
 *
 * @param {Object}                    props
 * @param {Object}                    props.attributes    Block attributes.
 * @param {(changes: Object) => void} props.setAttributes Updates the attributes.
 */
export default function StylePanels( { attributes, setAttributes } ) {
	const { colorList, fontSize, help, length, option, panel, presets } =
		useDesignControls( attributes, setAttributes );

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
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'Where the specifications are',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'On a narrow screen they are always under the heading.',
						'definitivo-commerce-studio'
					) }
					value={ attributes.columns }
					options={ [
						{
							value: '2',
							label: __(
								'Beside the heading',
								'definitivo-commerce-studio'
							),
						},
						{
							value: '1',
							label: __(
								'Under the heading',
								'definitivo-commerce-studio'
							),
						},
					] }
					onChange={ ( columns ) => setAttributes( { columns } ) }
				/>
			</PanelBody>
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
					__(
						'A color left empty follows the theme. The accent colors the label and the highlighted words, until an element has a color of its own.',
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
				font: 'labelFont',
				radius: 'labelRadius',
				more: (
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						className="wpdefcs-panel-field"
						label={ __(
							'How the label is written',
							'definitivo-commerce-studio'
						) }
						value={ attributes.labelStyle }
						options={ [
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
						] }
						onChange={ ( labelStyle ) =>
							setAttributes( { labelStyle } )
						}
					/>
				),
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
				size: 'titleSize',
				font: 'titleFont',
				more: (
					<>
						<ToggleControl
							__nextHasNoMarginBottom
							className="wpdefcs-panel-field"
							label={ __(
								'Capital letters',
								'definitivo-commerce-studio'
							) }
							checked={ !! attributes.titleUppercase }
							onChange={ ( titleUppercase ) =>
								setAttributes( { titleUppercase } )
							}
						/>
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							className="wpdefcs-panel-field"
							label={ __(
								'Weight',
								'definitivo-commerce-studio'
							) }
							value={ attributes.titleWeight }
							options={ [
								{
									value: '',
									label: __(
										'The one of the block',
										'definitivo-commerce-studio'
									),
								},
								...[
									'400',
									'500',
									'600',
									'700',
									'800',
									'900',
								].map( ( weight ) => ( {
									value: weight,
									label: weight,
								} ) ),
							] }
							onChange={ ( titleWeight ) =>
								setAttributes( { titleWeight } )
							}
						/>
					</>
				),
				align: 'titleAlign',
			} ) }
			{ element( TEXT, {
				colors: [ [ 'descriptionColor', COLOR ] ],
				size: 'descriptionSize',
				align: 'descriptionAlign',
			} ) }
			{ element( __( 'Options', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'chipColor', TEXT ],
					[ 'chipBackgroundColor', BACKGROUND ],
					[
						'chipLineColor',
						__( 'Border', 'definitivo-commerce-studio' ),
					],
				],
				size: 'chipSize',
				font: 'chipFont',
				radius: 'chipRadius',
				align: 'chipsAlign',
			} ) }
			{ element( __( 'Specifications', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'nameColor', __( 'Name', 'definitivo-commerce-studio' ) ],
					[
						'valueColor',
						__( 'Value', 'definitivo-commerce-studio' ),
					],
					[ 'lineColor', __( 'Line', 'definitivo-commerce-studio' ) ],
				],
				font: 'nameFont',
				more: (
					<>
						{ help(
							__(
								'The font is the one of the names. The first size is the one of the names, the second the one of the values.',
								'definitivo-commerce-studio'
							)
						) }
						{ fontSize( 'nameSize' ) }
						{ fontSize( 'valueSize' ) }
						{ length(
							'rowGap',
							__(
								'Space above and under each one',
								'definitivo-commerce-studio'
							),
							presets.spacing
						) }
					</>
				),
			} ) }
		</>
	);
}
