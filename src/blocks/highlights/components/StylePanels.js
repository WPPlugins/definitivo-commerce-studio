import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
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
const FIELDS = 'wpdefcs-highlights-fields';

/**
 * The Styles tab of the Product Highlights block: the color scheme, how wide
 * the block and its content are, the general colors, the background image
 * and, for each element, a panel with its own colors, the size of its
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
			{ element( __( 'Cards', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'firstCardBackgroundColor',
						__(
							'Background of the dark card',
							'definitivo-commerce-studio'
						),
					],
					[
						'firstCardTextColor',
						__(
							'Text of the dark card',
							'definitivo-commerce-studio'
						),
					],
					[
						'cardBackgroundColor',
						__(
							'Background of the other cards',
							'definitivo-commerce-studio'
						),
					],
					[
						'cardTextColor',
						__(
							'Text of the other cards',
							'definitivo-commerce-studio'
						),
					],
					[
						'lineColor',
						__(
							'Border of the outlined card',
							'definitivo-commerce-studio'
						),
					],
				],
				font: 'itemTitleFont',
				radius: 'cardRadius',
				more: (
					<>
						{ help(
							__(
								'The cards take turns: a dark one, a soft one and an outlined one. The font is the one of their titles. The first size is the one of the titles, the second the one of the texts.',
								'definitivo-commerce-studio'
							)
						) }
						{ fontSize( 'itemTitleSize' ) }
						{ fontSize( 'itemTextSize' ) }
						<ToggleControl
							__nextHasNoMarginBottom
							className="wpdefcs-panel-field"
							label={ __(
								'Titles in capital letters',
								'definitivo-commerce-studio'
							) }
							checked={ !! attributes.itemTitleUppercase }
							onChange={ ( itemTitleUppercase ) =>
								setAttributes( { itemTitleUppercase } )
							}
						/>
						{ length(
							'cardGap',
							__(
								'Space between cards',
								'definitivo-commerce-studio'
							),
							presets.spacing
						) }
					</>
				),
			} ) }
			{ element( __( 'Numbers', 'definitivo-commerce-studio' ), {
				colors: [ [ 'numberColor', COLOR ] ],
				size: 'numberSize',
				font: 'numberFont',
			} ) }
			{ element( __( 'Figure', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'figureColor', TEXT ],
					[
						'overlayColor',
						__(
							'Color over the photo',
							'definitivo-commerce-studio'
						),
					],
				],
				font: 'figureFont',
				more: (
					<>
						<RangeControl
							__next40pxDefaultSize
							__nextHasNoMarginBottom
							className="wpdefcs-panel-field"
							label={ __(
								'Strength of the color over the photo',
								'definitivo-commerce-studio'
							) }
							value={ attributes.overlayStrength ?? 70 }
							min={ 0 }
							max={ 100 }
							step={ 5 }
							onChange={ ( overlayStrength ) =>
								setAttributes( {
									overlayStrength: overlayStrength ?? 70,
								} )
							}
						/>
						{ help(
							__(
								'The first size is the one of the value, the second the one of its text.',
								'definitivo-commerce-studio'
							)
						) }
						{ fontSize( 'figureSize' ) }
						{ fontSize( 'figureTextSize' ) }
					</>
				),
			} ) }
		</>
	);
}
