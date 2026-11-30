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
const FIELDS = 'wpdefcs-gallery-grid-fields';

/**
 * The Styles tab of the Grid Gallery block: the color scheme, how wide the
 * block and its content are, how the photos are laid out, the general colors,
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
	const isMosaic = 'mosaic' === attributes.arrangement;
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
							'Arrangement',
							'definitivo-commerce-studio'
						) }
						help={
							isMosaic
								? __(
										'The mosaic is the photos alone, of different sizes, without captions. The plugin chooses the size of each photo by how many there are, so the mosaic has no hole.',
										'definitivo-commerce-studio'
									)
								: undefined
						}
						value={ attributes.arrangement }
						options={ [
							{
								value: 'grid',
								label: __(
									'Grid',
									'definitivo-commerce-studio'
								),
							},
							{
								value: 'mosaic',
								label: __(
									'Mosaic',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ ( arrangement ) =>
							setAttributes( { arrangement } )
						}
					/>
					{ ! isMosaic && (
						<>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Columns',
									'definitivo-commerce-studio'
								) }
								help={ __(
									'On a narrow screen the photos are in one or two columns.',
									'definitivo-commerce-studio'
								) }
								value={ attributes.columns }
								options={ [
									{
										value: '2',
										label: __(
											'Two columns',
											'definitivo-commerce-studio'
										),
									},
									{
										value: '3',
										label: __(
											'Three columns',
											'definitivo-commerce-studio'
										),
									},
									{
										value: '4',
										label: __(
											'Four columns',
											'definitivo-commerce-studio'
										),
									},
								] }
								onChange={ ( value ) =>
									setAttributes( { columns: value } )
								}
							/>
							<SelectControl
								__next40pxDefaultSize
								__nextHasNoMarginBottom
								label={ __(
									'Shape of the photos',
									'definitivo-commerce-studio'
								) }
								value={ attributes.ratio }
								options={ [
									{ value: '3:2', label: '3:2' },
									{ value: '4:3', label: '4:3' },
									{ value: '1:1', label: '1:1' },
									{ value: '16:9', label: '16:9' },
								] }
								onChange={ ( value ) =>
									setAttributes( { ratio: value } )
								}
							/>
						</>
					) }
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Image fit',
							'definitivo-commerce-studio'
						) }
						value={ attributes.imageFit }
						options={ [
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
						] }
						onChange={ ( value ) =>
							setAttributes( { imageFit: value } )
						}
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Enlarge a photo when it is clicked',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'The photo opens large over the page, with arrows to the other photos.',
							'definitivo-commerce-studio'
						) }
						checked={ !! attributes.zoom }
						onChange={ ( zoom ) => setAttributes( { zoom } ) }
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
						'A color left empty follows the theme. The accent colors the label, the highlighted words and the icons of the captions, until an element has a color of its own.',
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
			{ element( __( 'Photos', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'cardBackgroundColor',
						__(
							'Background of the card',
							'definitivo-commerce-studio'
						),
					],
					[
						'photoBackgroundColor',
						__( 'Behind the photo', 'definitivo-commerce-studio' ),
					],
				],
				radius: 'cardRadius',
				more: length(
					'photoGap',
					__( 'Space between photos', 'definitivo-commerce-studio' ),
					presets.spacing
				),
			} ) }
			{ ! isMosaic &&
				element( __( 'Captions', 'definitivo-commerce-studio' ), {
					colors: [
						[ 'captionIconColor', ICON ],
						[
							'captionTitleColor',
							__( 'Title', 'definitivo-commerce-studio' ),
						],
						[ 'captionTextColor', TEXT ],
					],
					more: (
						<>
							{ subheading(
								__(
									'Size of the title',
									'definitivo-commerce-studio'
								)
							) }
							{ fontSize( 'captionTitleSize' ) }
							{ subheading(
								__(
									'Size of the text',
									'definitivo-commerce-studio'
								)
							) }
							{ fontSize( 'captionTextSize' ) }
						</>
					),
					align: 'captionAlign',
				} ) }
		</>
	);
}
