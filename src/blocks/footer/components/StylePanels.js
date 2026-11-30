import { PanelBody, ToggleControl } from '@wordpress/components';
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
const FIELDS = 'wpdefcs-footer-fields';

/**
 * The Styles tab of the Page Footer block: the color scheme, how wide the
 * footer and its content are, its lines, the general colors,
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
					<ToggleControl
						__nextHasNoMarginBottom
						label={ __(
							'Show lines between the columns and over the last line',
							'definitivo-commerce-studio'
						) }
						checked={ false !== attributes.showDividers }
						onChange={ ( showDividers ) =>
							setAttributes( { showDividers } )
						}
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
						'A color left empty follows the theme. The accent colors the icons, the link under the pointer and the button of the form, until an element has a color of its own.',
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
			{ element( __( 'Brand', 'definitivo-commerce-studio' ), {
				colors: [
					[
						'brandColor',
						__( 'Name', 'definitivo-commerce-studio' ),
					],
					[ 'brandIconColor', ICON ],
				],
				size: 'brandSize',
				more: (
					<>
						{ length(
							'logoHeight',
							__(
								'Height of the logo',
								'definitivo-commerce-studio'
							),
							[]
						) }
						<FontField
							attributes={ attributes }
							setAttributes={ setAttributes }
							name="brandFont"
						/>
					</>
				),
			} ) }
			{ element(
				__( 'Titles of the columns', 'definitivo-commerce-studio' ),
				{
					colors: [ [ 'headingColor', COLOR ] ],
					size: 'headingSize',
					more: (
						<FontField
							attributes={ attributes }
							setAttributes={ setAttributes }
							name="headingFont"
						/>
					),
				}
			) }
			{ element( __( 'Texts and links', 'definitivo-commerce-studio' ), {
				colors: [
					[ 'bodyColor', TEXT ],
					[
						'linkColor',
						__( 'Links', 'definitivo-commerce-studio' ),
					],
					[
						'linkHoverColor',
						__(
							'Link under the pointer',
							'definitivo-commerce-studio'
						),
					],
					[
						'iconColor',
						__( 'Icons', 'definitivo-commerce-studio' ),
					],
				],
				size: 'textSize',
			} ) }
			{ element(
				__( 'Button of the form', 'definitivo-commerce-studio' ),
				{
					colors: [
						[ 'buttonTextColor', ICON ],
						[ 'buttonBackgroundColor', BACKGROUND ],
					],
					radius: 'buttonRadius',
				}
			) }
			{ element( __( 'Facts', 'definitivo-commerce-studio' ), {
				colors: [ [ 'stripBackgroundColor', BACKGROUND ] ],
				size: 'stripSize',
				radius: 'stripRadius',
			} ) }
			{ element( __( 'Last line', 'definitivo-commerce-studio' ), {
				colors: [ [ 'bottomColor', TEXT ] ],
				size: 'bottomSize',
			} ) }
		</>
	);
}
