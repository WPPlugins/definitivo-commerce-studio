import { PanelBody } from '@wordpress/components';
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
const CORNER_RADIUS = __( 'Corner radius', 'definitivo-commerce-studio' );
const FIELDS = 'wpdefcs-pricing-fields';

/**
 * The Styles tab of the Pricing Table block: the color scheme, how wide the
 * block and its content are, the general colors, the background image and,
 * for each element (of the heading and of the plans), a panel with its own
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
				{ align && option( align, ALIGNMENT, ALIGN_OPTIONS ) }
				{ more }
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
						'A color left empty follows the theme. The accent colors the label, the featured plan, the checks and the buttons, until an element has a color of its own.',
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
			{ element( __( 'Plans', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'planBackgroundColor', BACKGROUND ],
					[
						'planLineColor',
						__( 'Border', 'definitivo-commerce-studio' ),
					],
				],
				radius: 'planRadius',
				align: 'planAlign',
				more: length(
					'planGap',
					__(
						'Space between the plans',
						'definitivo-commerce-studio'
					),
					presets.spacing
				),
			} ) }
			{ element( __( 'Featured plan', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'featuredBackgroundColor', BACKGROUND ],
					[
						'featuredBackgroundEndColor',
						__(
							'Background, end of the gradient',
							'definitivo-commerce-studio'
						),
					],
					[ 'featuredTextColor', TEXT ],
				],
				more: help(
					__(
						'With two colors the background goes from the first to the second. The colors of the elements below, when chosen, apply to every plan.',
						'definitivo-commerce-studio'
					)
				),
			} ) }
			{ element( __( 'Name of the plan', 'definitivo-commerce-studio' ), {
				colors: [ [ 'planNameColor', COLOR ] ],
				size: 'planNameSize',
			} ) }
			{ element( __( 'Price', 'definitivo-commerce-studio' ), {
				colors: [ [ 'priceColor', COLOR ] ],
				size: 'priceSize',
			} ) }
			{ element( __( 'Text of the plan', 'definitivo-commerce-studio' ), {
				colors: [ [ 'planTextColor', COLOR ] ],
				size: 'planTextSize',
			} ) }
			{ element( __( 'List of the plan', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'featureColor', TEXT ],
					[
						'markColor',
						__( 'Check', 'definitivo-commerce-studio' ),
					],
				],
				size: 'featureSize',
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
			{ element( __( 'Note', 'definitivo-commerce-studio' ), {
				colors: [ [ 'noteColor', COLOR ] ],
				size: 'noteSize',
			} ) }
		</>
	);
}
