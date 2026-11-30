import { PanelBody, SelectControl, ToggleControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { alignCenter, alignLeft, alignRight, Icon } from '@wordpress/icons';

import BackdropPanel from '../../../editor/BackdropPanel';
import GlowField from '../../../editor/GlowField';
import SchemePanel from '../../../editor/SchemePanel';
import SpacingPanel from '../../../editor/SpacingPanel';
import TitleFontFields from '../../../editor/TitleFontFields';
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
const FIELDS = 'wpdefcs-faq-fields';

/**
 * The Styles tab of the FAQ block: the color scheme, how wide the block and
 * its content are, how the questions are laid out, the general colors,
 * the background image and, for each element, a panel with its own colors,
 * the size of its text, the rounding of its corners when it is a box and
 * where it sits.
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
					<SelectControl
						__next40pxDefaultSize
						__nextHasNoMarginBottom
						label={ __(
							'Columns of questions',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'On a narrow screen the questions are always in one column.',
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
								value: '1',
								label: __(
									'One column',
									'definitivo-commerce-studio'
								),
							},
						] }
						onChange={ ( columns ) => setAttributes( { columns } ) }
					/>
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Keep one question open at a time',
							'definitivo-commerce-studio'
						) }
						help={ __(
							'Opening a question closes the one that was open.',
							'definitivo-commerce-studio'
						) }
						checked={ !! attributes.oneOpen }
						onChange={ ( oneOpen ) => setAttributes( { oneOpen } ) }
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
						'A color left empty follows the theme. The accent colors the label, the highlighted words, the signs of the questions and the icons of the facts, until an element has a color of its own.',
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
				size: 'titleSize',
				more: (
					<TitleFontFields
						attributes={ attributes }
						setAttributes={ setAttributes }
					/>
				),
				align: 'titleAlign',
			} ) }
			{ element( TEXT, {
				colors: [ [ 'descriptionColor', COLOR ] ],
				size: 'descriptionSize',
				align: 'descriptionAlign',
			} ) }
			{ element( __( 'Questions', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'itemBackgroundColor', BACKGROUND ],
					[
						'questionColor',
						__( 'Question', 'definitivo-commerce-studio' ),
					],
					[
						'toggleColor',
						__(
							'Sign that opens and closes',
							'definitivo-commerce-studio'
						),
					],
				],
				size: 'questionSize',
				radius: 'itemRadius',
				more: length(
					'itemGap',
					__(
						'Space between questions',
						'definitivo-commerce-studio'
					),
					presets.spacing
				),
			} ) }
			{ element( __( 'Answers', 'definitivo-commerce-studio' ), {
				colors: [ [ 'answerColor', COLOR ] ],
				size: 'answerSize',
			} ) }
			{ element( __( 'Facts', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'stripBackgroundColor', BACKGROUND ],
					[ 'stripIconColor', ICON ],
					[
						'stripTitleColor',
						__( 'Title', 'definitivo-commerce-studio' ),
					],
					[ 'stripTextColor', TEXT ],
				],
				size: 'stripSize',
				radius: 'stripRadius',
				align: 'stripAlign',
			} ) }
		</>
	);
}
