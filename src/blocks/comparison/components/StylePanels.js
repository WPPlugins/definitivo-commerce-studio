import { PanelBody, ToggleControl } from '@wordpress/components';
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
const FIELDS = 'wpdefcs-comparison-fields';

/**
 * The Styles tab of the Comparison Table block: the color scheme, how wide
 * the block and its content are, what the table shows, the general colors,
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
	const toggle = ( name, label ) => (
		<ToggleControl
			__nextHasNoMarginBottom
			label={ label }
			checked={ false !== attributes[ name ] }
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
						'showIcons',
						__(
							'Show the icons of the columns and of the features',
							'definitivo-commerce-studio'
						)
					) }
					{ toggle(
						'showMarks',
						__(
							'Show the checks and the crosses',
							'definitivo-commerce-studio'
						)
					) }
					{ toggle(
						'showLines',
						__(
							'Show a line between the features',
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
						'A color left empty follows the theme. The accent colors the label, the featured column, the checks and the button, until an element has a color of its own.',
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
			{ element( __( 'Table', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'tableBackgroundColor', BACKGROUND ],
					[
						'tableLineColor',
						__( 'Lines', 'definitivo-commerce-studio' ),
					],
				],
				radius: 'tableRadius',
			} ) }
			{ element(
				__( 'Names of the columns', 'definitivo-commerce-studio' ),
				{
					colors: [
						[ 'headColor', TEXT ],
						[ 'headBackgroundColor', BACKGROUND ],
					],
					size: 'headSize',
				}
			) }
			{ element(
				__( 'Names of the features', 'definitivo-commerce-studio' ),
				{
					colors: [
						[ 'featureColor', TEXT ],
						[ 'featureIconColor', ICON ],
					],
					size: 'featureSize',
				}
			) }
			{ element( __( 'Cells', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'cellColor', TEXT ],
					[
						'markYesColor',
						__( 'Check', 'definitivo-commerce-studio' ),
					],
					[
						'markNoColor',
						__( 'Cross', 'definitivo-commerce-studio' ),
					],
				],
				size: 'cellSize',
				align: 'cellAlign',
			} ) }
			{ element( __( 'Featured column', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'featuredHeadBackground',
						__(
							'Background of the name',
							'definitivo-commerce-studio'
						),
					],
					[
						'featuredHeadColor',
						__( 'Text of the name', 'definitivo-commerce-studio' ),
					],
					[
						'featuredBackgroundColor',
						__(
							'Background of the cells',
							'definitivo-commerce-studio'
						),
					],
					[
						'featuredCellColor',
						__( 'Text of the cells', 'definitivo-commerce-studio' ),
					],
				],
			} ) }
			{ element( __( 'Badge', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'badgeColor', TEXT ],
					[ 'badgeBackgroundColor', BACKGROUND ],
				],
				size: 'badgeSize',
				radius: 'badgeRadius',
			} ) }
			{ element( __( 'Button', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'buttonTextColor', TEXT ],
					[ 'buttonBackgroundColor', BACKGROUND ],
				],
				size: 'buttonSize',
				radius: 'buttonRadius',
				align: 'buttonAlign',
			} ) }
		</>
	);
}
