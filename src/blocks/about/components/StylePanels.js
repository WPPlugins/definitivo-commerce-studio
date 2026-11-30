import {
	PanelBody,
	RangeControl,
	SelectControl,
	ToggleControl,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';

import BackdropPanel from '../../../editor/BackdropPanel';
import FontField from '../../../editor/FontField';
import SchemePanel from '../../../editor/SchemePanel';
import SpacingPanel from '../../../editor/SpacingPanel';
import { useDesignControls } from '../../../editor/design-controls';
import {
	BlockWidthField,
	ContentWidthField,
} from '../../../editor/WidthFields';

// Where an element sits in the column of the content.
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
 * The Styles tab of the About block: how wide the block and its content are,
 * where the photo is, how tall the block is, its colors and, for each element
 * (the label, the title, the text, the highlights, the card and the buttons),
 * a panel with its own colors, text size and alignment, and the rounding of
 * its corners when the element is a box.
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
	const select = ( name, label, options, text ) => (
		<SelectControl
			__next40pxDefaultSize
			__nextHasNoMarginBottom
			label={ label }
			help={ text }
			value={ attributes[ name ] }
			options={ options }
			onChange={ ( value ) => setAttributes( { [ name ]: value } ) }
		/>
	);

	// The panel of an element: its colors, the size of its text, where it sits
	// in the column and, for an element that is a box, how round its corners
	// are (any value, or one of the theme's).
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
				<div className="wpdefcs-about-fields">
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
				<div className="wpdefcs-about-fields">
					{ select(
						'imageSide',
						__( 'Photo side', 'definitivo-commerce-studio' ),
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
						'minHeight',
						__( 'Height', 'definitivo-commerce-studio' ),
						[
							{
								value: 'content',
								label: __(
									'Fit the content',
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
								value: 'large',
								label: __(
									'Tall',
									'definitivo-commerce-studio'
								),
							},
						]
					) }
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Lines between the highlights',
							'definitivo-commerce-studio'
						) }
						checked={ attributes.featureDividers }
						onChange={ ( featureDividers ) =>
							setAttributes( { featureDividers } )
						}
					/>
				</div>
			</PanelBody>

			<PanelBody
				title={ __( 'Photo overlay', 'definitivo-commerce-studio' ) }
				initialOpen={ false }
			>
				{ colorList( [ [ 'overlayColor', COLOR ] ] ) }
				<RangeControl
					__next40pxDefaultSize
					__nextHasNoMarginBottom
					label={ __( 'Intensity', 'definitivo-commerce-studio' ) }
					value={ attributes.overlayStrength ?? 50 }
					min={ 0 }
					max={ 100 }
					step={ 5 }
					onChange={ ( overlayStrength ) =>
						setAttributes( {
							overlayStrength: overlayStrength ?? 50,
						} )
					}
				/>
				{ help(
					__(
						'The color that covers the photo under the text, so the text stays readable. It is the background of the block until you choose another. At zero the photo shows whole.',
						'definitivo-commerce-studio'
					)
				) }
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
						'A color left empty follows the theme. The accent colors the label, the icons and the main button, until an element has a color of its own in its panel below.',
						'definitivo-commerce-studio'
					)
				) }
			</PanelBody>
			<SpacingPanel
				attributes={ attributes }
				setAttributes={ setAttributes }
			/>
			{ ! attributes.imageId && (
				<BackdropPanel
					attributes={ attributes }
					setAttributes={ setAttributes }
				/>
			) }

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
			{ element(
				__( 'Highlights', 'definitivo-commerce-studio' ),
				[
					[ 'featureTextColor', TEXT ],
					[ 'featureIconColor', ICON ],
				],
				'featureSize',
				'featuresAlign'
			) }
			{ element(
				__( 'Fact card', 'definitivo-commerce-studio' ),
				[
					[ 'highlightTextColor', TEXT ],
					[ 'highlightBackgroundColor', BACKGROUND ],
					[ 'highlightIconColor', ICON ],
				],
				'highlightSize',
				'highlightAlign',
				'highlightRadius'
			) }
			{ element(
				__( 'Buttons', 'definitivo-commerce-studio' ),
				[
					[
						'buttonTextColor',
						__( 'Main button text', 'definitivo-commerce-studio' ),
					],
					[
						'buttonBackgroundColor',
						__(
							'Main button background',
							'definitivo-commerce-studio'
						),
					],
					[
						'secondButtonTextColor',
						__(
							'Second button text',
							'definitivo-commerce-studio'
						),
					],
					[
						'secondButtonBorderColor',
						__(
							'Second button border',
							'definitivo-commerce-studio'
						),
					],
				],
				'buttonSize',
				'buttonsAlign',
				'buttonRadius'
			) }
		</>
	);
}
