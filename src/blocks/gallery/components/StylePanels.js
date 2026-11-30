import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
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
const FIELDS = 'wpdefcs-gallery-fields';

/**
 * The Styles tab of the Carousel Gallery block: how wide the block and its
 * content are, how the photos are laid out, the general colors, the background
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
	const radiusField = ( name ) =>
		length( name, CORNER_RADIUS, presets.fullRadius );
	const toggle = ( name, label, text ) => (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ label }
			help={ text }
			checked={ false !== attributes[ name ] }
			onChange={ ( value ) => setAttributes( { [ name ]: value } ) }
		/>
	);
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

	// The panel of an element; the corners come only for a box.
	const element = ( title, { colors, size, radius, align, more } ) =>
		panel(
			title,
			<>
				{ colors && colorList( colors ) }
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
					{ toggle(
						'showSide',
						__(
							'Show the next two photos beside the large one',
							'definitivo-commerce-studio'
						)
					) }
					{ false !== attributes.showSide &&
						select(
							'sideSide',
							__(
								'Side of the two photos',
								'definitivo-commerce-studio'
							),
							[
								{
									value: 'end',
									label: __(
										'Right',
										'definitivo-commerce-studio'
									),
								},
								{
									value: 'start',
									label: __(
										'Left',
										'definitivo-commerce-studio'
									),
								},
							]
						) }
					{ select(
						'ratio',
						__(
							'Shape of the large photo',
							'definitivo-commerce-studio'
						),
						[
							{ value: '3:2', label: '3:2' },
							{ value: '16:9', label: '16:9' },
							{ value: '4:3', label: '4:3' },
							{ value: '1:1', label: '1:1' },
						]
					) }
					{ select(
						'imageFit',
						__( 'Image fit', 'definitivo-commerce-studio' ),
						[
							{
								value: 'cover',
								label: __(
									'Fill the frame',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'contain',
								label: __(
									'Show the whole photo',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'blur',
								label: __(
									'Whole photo over a blurred copy',
									'definitivo-commerce-studio'
								),
							},
						]
					) }
					{ toggle(
						'showThumbs',
						__(
							'Show the thumbnails',
							'definitivo-commerce-studio'
						)
					) }
					{ toggle(
						'showArrows',
						__( 'Show the arrows', 'definitivo-commerce-studio' )
					) }
					{ toggle(
						'zoom',
						__(
							'Enlarge a photo when it is clicked',
							'definitivo-commerce-studio'
						),
						__(
							'The photo opens large over the page, with arrows to the other photos.',
							'definitivo-commerce-studio'
						)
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
				{ toggle(
					'showSurface',
					__(
						'Background of the block',
						'definitivo-commerce-studio'
					),
					__(
						'Turned off, the block has no background of its own: it is a piece of where it is, such as a column.',
						'definitivo-commerce-studio'
					)
				) }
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
						'A color left empty follows the theme. The accent colors the label, the arrows and the edge of the thumbnail in view, until an element has a color of its own.',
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
				colors: [ [ 'titleColor', COLOR ] ],
				size: 'titleSize',
				align: 'titleAlign',
				more: (
					<FontField
						attributes={ attributes }
						setAttributes={ setAttributes }
						name="titleFont"
					/>
				),
			} ) }
			{ element( TEXT, {
				colors: [ [ 'descriptionColor', COLOR ] ],
				size: 'descriptionSize',
				align: 'descriptionAlign',
			} ) }
			{ element( __( 'Photos', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'photoBackgroundColor',
						__( 'Behind the photo', 'definitivo-commerce-studio' ),
					],
				],
				radius: 'photoRadius',
				more: length(
					'photoGap',
					__( 'Space between photos', 'definitivo-commerce-studio' ),
					presets.spacing
				),
			} ) }
			{ element( __( 'Thumbnails', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'thumbActiveColor',
						__(
							'Edge of the photo in view',
							'definitivo-commerce-studio'
						),
					],
				],
				radius: 'thumbRadius',
				more: length(
					'thumbSize',
					__( 'Width of a thumbnail', 'definitivo-commerce-studio' ),
					[]
				),
				align: 'thumbsAlign',
			} ) }
			{ element( __( 'Arrows', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'arrowColor', ICON ],
					[ 'arrowBackgroundColor', BACKGROUND ],
				],
				radius: 'arrowRadius',
			} ) }
		</>
	);
}
