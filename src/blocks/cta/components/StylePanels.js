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
const FIELDS = 'wpdefcs-cta-fields';

/**
 * The Styles tab of the Call to Action block: the color scheme, how wide the
 * block and its content are, the photo (its frame and its side), the general
 * colors, the background image and, for each element, a panel with its own
 * colors, the size of its text, the rounding of its corners when it is a box
 * and where it sits.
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
				title={ __( 'Layout', 'definitivo-commerce-studio' ) }
				initialOpen
			>
				<SelectControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __(
						'How the call is laid out',
						'definitivo-commerce-studio'
					) }
					help={ __(
						'Statement is words alone, large and centered. Cover puts the photo behind everything. Split gives the photo one half of the band, from edge to edge.',
						'definitivo-commerce-studio'
					) }
					value={ attributes.layoutName }
					options={ [
						{
							value: 'framed',
							label: __(
								'Framed: the photo in a frame beside the text',
								'definitivo-commerce-studio'
							),
						},
						{
							value: 'statement',
							label: __(
								'Statement: large words, centered',
								'definitivo-commerce-studio'
							),
						},
						{
							value: 'cover',
							label: __(
								'Cover: the photo behind the text',
								'definitivo-commerce-studio'
							),
						},
						{
							value: 'split',
							label: __(
								'Split: the photo in one half',
								'definitivo-commerce-studio'
							),
						},
					] }
					onChange={ ( layoutName ) =>
						setAttributes( { layoutName } )
					}
				/>
				{ 'cover' === attributes.layoutName && (
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Height of the band',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'A taller band shows more of the photo above the text.',
							'definitivo-commerce-studio'
						) }
						value={ attributes.coverHeight }
						options={ [
							{
								value: 'short',
								label: __(
									'Short',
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
						] }
						onChange={ ( coverHeight ) =>
							setAttributes( { coverHeight } )
						}
					/>
				) }
			</PanelBody>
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
				title={ __( 'General colors', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				{ colorList( [
					[ 'surfaceColor', BACKGROUND ],
					[ 'inkColor', TEXT ],
				] ) }
				{ help(
					__(
						'With no background chosen, the band takes the accent color of the theme. With no text color chosen, the text is the light or the dark one, whichever is read better over the background.',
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
				font: 'descriptionFont',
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
			{ element( __( 'Notes', 'definitivo-commerce-studio' ), {
				colors: [ [ 'noteColor', COLOR ] ],
				size: 'noteSize',
				font: 'noteFont',
			} ) }
			{ element( __( 'Photo', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'frameColor',
						__( 'Frame', 'definitivo-commerce-studio' ),
					],
					[
						'captionColor',
						__( 'Caption', 'definitivo-commerce-studio' ),
					],
				],
				size: 'captionSize',
				font: 'captionFont',
				radius: 'photoRadius',
				more: (
					<div className={ FIELDS }>
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'How the photo is shown',
								'definitivo-commerce-studio'
							) }
							value={ attributes.photoStyle }
							options={ [
								{
									value: 'tilted',
									label: __(
										'In a tilted frame',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'frame',
									label: __(
										'In a straight frame',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'plain',
									label: __(
										'With no frame',
										'definitivo-commerce-studio'
									),
								},
							] }
							onChange={ ( photoStyle ) =>
								setAttributes( { photoStyle } )
							}
						/>
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Size of the photo',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'A larger photo takes room from the text beside it.',
								'definitivo-commerce-studio'
							) }
							value={ attributes.photoSize }
							options={ [
								{
									value: 'medium',
									label: __(
										'Medium',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'large',
									label: __(
										'Large',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'xlarge',
									label: __(
										'Extra large',
										'definitivo-commerce-studio'
									),
								},
							] }
							onChange={ ( photoSize ) =>
								setAttributes( { photoSize } )
							}
						/>
						<SelectControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							label={ __(
								'Side of the photo',
								'definitivo-commerce-studio'
							) }
							help={ __(
								'On a narrow screen the photo is always under the text.',
								'definitivo-commerce-studio'
							) }
							value={ attributes.photoSide }
							options={ [
								{
									value: 'end',
									label: __(
										'After the text',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'start',
									label: __(
										'Before the text',
										'definitivo-commerce-studio'
									),
								},
							] }
							onChange={ ( photoSide ) =>
								setAttributes( { photoSide } )
							}
						/>
					</div>
				),
			} ) }
		</>
	);
}
